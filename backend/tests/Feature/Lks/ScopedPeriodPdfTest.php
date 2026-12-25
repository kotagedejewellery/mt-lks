<?php

namespace Tests\Feature\Lks;

use App\Models\LksPeriod;
use App\Models\LksSummaryVerification;
use App\Models\LksChecklist;
use App\Models\PeriodParticipantSnapshot;
use App\Models\PeriodActivity;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Tests\TestCase;

class ScopedPeriodPdfTest extends TestCase
{
    use DatabaseTransactions;

    public function test_pdf_scopes_use_period_snapshots_and_only_admin_can_export(): void
    {
        $admin = User::factory()->create();
        $admin->roles()->attach(Role::query()->where('code', 'admin')->firstOrFail());
        $leader = User::factory()->create(['name' => 'Mentor']);
        $otherLeader = User::factory()->create(['name' => 'Alpha']);
        $staff = User::factory()->create(['name' => 'Mentee']);
        $other = User::factory()->create(['name' => 'Brand lain']);
        $excluded = User::factory()->create(['name' => 'Dikecualikan']);
        $period = LksPeriod::query()->create([
            'name' => 'Uji', 'start_date' => '2026-11-01', 'end_date' => '2026-11-30',
            'status' => 'closed', 'final_passing_threshold' => 90, 'created_by' => $admin->id,
        ]);
        foreach (range(1, 7) as $number) {
            $activity = PeriodActivity::query()->create([
                'period_id' => $period->id, 'activity_code_snapshot' => 'ACT'.$number, 'activity_name_snapshot' => 'Aktivitas '.$number,
                'target_count' => 1, 'minimum_target_count' => 1, 'weight' => 1, 'is_active' => true, 'sort_order' => $number,
            ]);
        }
        $department = (string) Str::uuid();
        foreach ([[$leader, 'leader', $department], [$otherLeader, 'leader', $department], [$staff, 'staff', $department], [$other, 'staff', (string) Str::uuid()]] as [$user, $level, $departmentId]) {
            $participant = PeriodParticipantSnapshot::query()->create([
                'period_id' => $period->id, 'user_id' => $user->id, 'participant_name_snapshot' => $user->name,
                'gender_snapshot' => $user->id === $other->id ? 'akhwat' : 'ikhwan', 'level_snapshot' => $level, 'category_snapshot' => $user->id === $other->id ? 'magang' : 'regular',
                'department_id_snapshot' => $departmentId, 'department_name_snapshot' => $departmentId === $department ? 'Selling' : 'Operation',
                'leader_user_id_snapshot' => $user->id === $staff->id ? $leader->id : null,
                'participation_start_date' => '2026-11-01',
            ]);
            if ($user->id === $leader->id) {
                LksChecklist::query()->create(['period_participant_id' => $participant->id, 'period_activity_id' => $activity->id, 'checklist_date' => '2026-11-02', 'is_completed' => true, 'recorded_by_user_id' => $user->id]);
            }
        }
        PeriodParticipantSnapshot::query()->create([
            'period_id' => $period->id, 'user_id' => $excluded->id, 'participant_name_snapshot' => $excluded->name,
            'gender_snapshot' => 'ikhwan', 'level_snapshot' => 'staff', 'category_snapshot' => 'regular',
            'department_id_snapshot' => $department, 'department_name_snapshot' => 'Selling',
            'participation_start_date' => '2026-11-01', 'excluded_from_reports' => true,
        ]);
        $captured = [];
        View::composer('pdf.lks-scoped-summary', function ($view) use (&$captured): void { $captured = $view->getData(); });
        $url = '/api/lks/admin/exports/periods/'.$period->id;
        $this->actingAs($admin)->get($url.'?report=department&department_id='.$department)->assertOk()->assertHeader('content-type', 'application/pdf');
        $verification = LksSummaryVerification::query()->sole();
        $this->assertStringStartsWith('data:image/svg+xml;base64,', $captured['verificationQrDataUri']);
        $this->get(route('lks.verification.summary', $verification))->assertOk()
            ->assertSee('Rekap Brand: Selling')->assertSee('Uji')->assertSee($verification->document_code)
            ->assertDontSee('Mentor')->assertDontSee('Mentee');
        $this->actingAs($admin)->get($url.'?report=department&department_id='.$department)->assertOk();
        $this->assertSame(1, LksSummaryVerification::query()->count());
        $this->assertEqualsCanonicalizing(['Mentor', 'Alpha', 'Mentee'], $captured['rows']->pluck('name')->all());
        $this->assertSame('Aktivitas 7', $captured['activityColumns']->last()['name']);
        $html = view('pdf.lks-scoped-summary', $captured)->render();
        $this->assertSame(2, substr_count($html, 'alt="QR verifikasi rekap"'));
        $this->assertStringContainsString($verification->document_code, $html);
        $this->assertStringContainsString('Predikat', $html);
        $this->assertStringContainsString('Rekomendasi', $html);
        $this->assertStringContainsString('Aktivitas 7', $html);
        $this->assertMatchesRegularExpression('/Aktivitas 7.*?Mentor.*?100%/s', $html);
        $this->actingAs($admin)->get($url.'?report=leaders')->assertOk();
        $this->assertSame(['Mentor', 'Alpha'], $captured['rows']->pluck('name')->all());
        $this->assertTrue($captured['teamAverages']->has($leader->id));
        $this->actingAs($admin)->get($url.'?report=leaders&sort=name')->assertOk();
        $this->assertSame(['Alpha', 'Mentor'], $captured['rows']->pluck('name')->all());
        $this->actingAs($admin)->get($url.'?report=leaders&sort=team')->assertOk();
        $this->assertSame(['Mentor', 'Alpha'], $captured['rows']->pluck('name')->all());
        $this->actingAs($admin)->get($url.'?report=staff')->assertOk();
        // Peserta berasal dari dua brand, sehingga peringkat Mentee dipisah per brand.
        $groups = collect($captured['rankingGroups'])->keyBy('department');
        $this->assertSame(['Operation', 'Selling'], $groups->keys()->all());
        $this->assertSame(['Mentee'], array_column($groups['Selling']['rankings']['ikhwan']['highest'], 'name'));
        $this->assertSame([], $groups['Selling']['rankings']['akhwat']['highest']);
        $this->assertSame(['Brand lain'], array_column($groups['Operation']['rankings']['akhwat']['highest'], 'name'));
        $this->assertSame([], $groups['Selling']['rankings']['ikhwan']['lowest']);
        $html = view('pdf.lks-scoped-summary', $captured)->render();
        $this->assertStringContainsString('Mentee Ikhwan, Selling', $html);
        $this->assertStringContainsString('Mentee Akhwat, Operation', $html);
        $this->actingAs($admin)->get($url.'?report=department&department_id='.Str::uuid())->assertNotFound();
        $this->actingAs($admin)->getJson($url.'?report=unknown')->assertUnprocessable()->assertJsonValidationErrors('report');
        $this->actingAs($admin)->getJson($url.'?report=leaders&sort=unknown')->assertUnprocessable()->assertJsonValidationErrors('sort');
        $this->actingAs($admin)->get($url)->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertSame(6, LksSummaryVerification::query()->count());
        $staffSnapshot = PeriodParticipantSnapshot::query()->where('period_id', $period->id)->where('user_id', $staff->id)->firstOrFail();
        $staffSnapshot->update(['participant_name_snapshot' => 'Mentee berubah']);
        $this->actingAs($admin)->get($url.'?report=department&department_id='.$department)->assertOk();
        $this->assertSame(7, LksSummaryVerification::query()->count());
        $staffSnapshot->update(['participant_name_snapshot' => 'Mentee']);
        $staffSnapshot->delete();
        $this->actingAs($admin)->get($url.'?report=department&department_id='.$department)->assertOk();
        $this->assertSame(8, LksSummaryVerification::query()->count());
        $this->get(route('lks.verification.summary', $verification))->assertOk()->assertSee($verification->document_code);
        $this->actingAs($staff)->get($url.'?report=leaders')->assertForbidden();
        foreach (User::factory()->count(30)->create() as $member) {
            PeriodParticipantSnapshot::query()->create([
                'period_id' => $period->id, 'user_id' => $member->id, 'participant_name_snapshot' => $member->name,
                'gender_snapshot' => 'ikhwan', 'level_snapshot' => 'staff', 'category_snapshot' => 'regular',
                'department_id_snapshot' => $department, 'department_name_snapshot' => 'Selling', 'participation_start_date' => '2026-11-01',
            ]);
        }
        $largePdf = $this->actingAs($admin)->get($url.'?report=department&department_id='.$department)->assertOk();
        $this->assertGreaterThan(1, preg_match_all('/\/Type\s*\/Page\b/', $largePdf->getContent()));
        $period->update(['status' => 'active']);
        $beforeActive = LksSummaryVerification::query()->count();
        $this->actingAs($admin)->get($url.'?report=leaders')->assertOk();
        $this->assertSame('active', $captured['period']->status);
        $this->assertNull($captured['verification']);
        $this->assertStringContainsString('QR tersedia setelah periode ditutup', view('pdf.lks-scoped-summary', $captured)->render());
        $this->assertSame($beforeActive, LksSummaryVerification::query()->count());
        $this->get(route('lks.verification.summary', $verification))->assertNotFound();
    }
}
