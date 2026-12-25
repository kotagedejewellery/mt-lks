<?php

namespace Tests\Feature\Lks;

use App\Models\Department;
use App\Models\LksActivity;
use App\Models\LksChecklist;
use App\Models\LksPeriod;
use App\Models\PeriodActivity;
use App\Models\PeriodParticipantSnapshot;
use App\Models\Role;
use App\Models\User;
use App\Services\LksScoreCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class BrandScopeTest extends TestCase
{
    use RefreshDatabase;

    public function test_master_activity_brand_audience_is_copied_into_new_draft_period(): void
    {
        $admin = $this->userWithRole('admin');
        $brandA = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);

        $this->actingAs($admin)->postJson(route('api.lks.admin.activities.store'), $this->masterPayload('KHUSUS', [$brandA->id]))
            ->assertCreated()
            ->assertJsonPath('data.default_applicable_department_ids', [$brandA->id]);
        $this->actingAs($admin)->postJson(route('api.lks.admin.activities.store'), $this->masterPayload('UMUM', []))
            ->assertCreated()
            ->assertJsonPath('data.default_applicable_department_ids', null);

        $period = $this->actingAs($admin)->postJson(route('api.lks.admin.periods.store'), [
            'name' => 'Januari 2027', 'start_date' => '2026-11-01', 'end_date' => '2026-11-30', 'final_passing_threshold' => 90,
        ])->assertCreated()->json('data');

        $activities = collect($period['period_activities'])->keyBy('activity_code_snapshot');
        $this->assertSame([$brandA->id], $activities['KHUSUS']['applicable_department_ids']);
        $this->assertNull($activities['UMUM']['applicable_department_ids']);
    }

    public function test_master_activity_rejects_unknown_brand(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)->postJson(route('api.lks.admin.activities.store'), $this->masterPayload('KHUSUS', ['00000000-0000-0000-0000-000000000000']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('default_applicable_department_ids.0');
    }

    public function test_activity_brand_can_be_changed_on_master_and_draft_period_only(): void
    {
        $admin = $this->userWithRole('admin');
        $brandA = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $activity = $this->masterActivity('ACT');

        $this->actingAs($admin)->patchJson(route('api.lks.admin.activities.identity.update', $activity), [
            'code' => 'ACT', 'name' => 'Aktivitas', 'default_applicable_department_ids' => [$brandA->id],
        ])->assertOk()->assertJsonPath('data.default_applicable_department_ids', [$brandA->id]);

        $draft = $this->period($admin, 'draft');
        $draftActivity = $this->periodActivity($draft, 'ACT');
        $this->actingAs($admin)->patchJson(route('api.lks.admin.periods.activities.update', $draft), [
            'activities' => [$this->periodActivityPayload($draftActivity, [$brandA->id])],
        ])->assertOk();
        $this->assertSame([$brandA->id], $draftActivity->refresh()->applicable_department_ids);

        $active = $this->period($admin, 'active');
        $activeActivity = $this->periodActivity($active, 'ACT');
        $this->actingAs($admin)->patchJson(route('api.lks.admin.periods.activities.update', $active), [
            'activities' => [$this->periodActivityPayload($activeActivity, [$brandA->id])],
        ])->assertUnprocessable();
        $this->assertNull($activeActivity->refresh()->applicable_department_ids);
    }

    public function test_draft_activities_sharing_days_audience_and_brand_can_be_saved_together(): void
    {
        $admin = $this->userWithRole('admin');
        $brandA = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $draft = $this->period($admin, 'draft');
        $first = $this->periodActivity($draft, 'SATU');
        $second = $this->periodActivity($draft, 'DUA');
        $payload = fn (PeriodActivity $activity, array $weekdays): array => [
            ...$this->periodActivityPayload($activity, [$brandA->id]),
            'allowed_weekdays' => $weekdays, 'magang_applicable_genders' => ['ikhwan', 'akhwat'],
        ];

        // Nilai yang sama pada aktivitas berbeda tetap sah; pengulangan hanya dicek di dalam satu aktivitas.
        $this->actingAs($admin)->patchJson(route('api.lks.admin.periods.activities.update', $draft), [
            'activities' => [$payload($first, [1, 2, 3]), $payload($second, [1, 2, 3])],
        ])->assertOk();
        $this->assertSame([$brandA->id], $second->refresh()->applicable_department_ids);

        $this->actingAs($admin)->patchJson(route('api.lks.admin.periods.activities.update', $draft), [
            'activities' => [$payload($first, [1, 1]), $payload($second, [1, 2, 3])],
        ])->assertUnprocessable()->assertJsonValidationErrors('activities.0.allowed_weekdays');
    }

    public function test_brand_specific_activity_is_scored_only_for_participants_of_that_brand(): void
    {
        $admin = $this->userWithRole('admin');
        $brandA = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $brandB = Department::query()->create(['code' => 'BRAND_B', 'name' => 'Brand B']);
        $period = $this->period($admin, 'active');
        $shared = $this->periodActivity($period, 'UMUM');
        $onlyA = $this->periodActivity($period, 'KHUSUS_A', [$brandA->id]);
        $menteeA = $this->participant($period, $brandA, 'Mentee A');
        $menteeB = $this->participant($period, $brandB, 'Mentee B');
        $this->complete($menteeA, $shared);
        $this->complete($menteeB, $shared);

        $scores = app(LksScoreCalculator::class)->calculatePeriod($period)->keyBy('name');

        $this->assertSame(['UMUM', 'KHUSUS_A'], collect($scores['Mentee A']['activities'])->pluck('name')->all());
        $this->assertSame(['UMUM'], collect($scores['Mentee B']['activities'])->pluck('name')->all());
        $this->assertSame(100.0, (float) $scores['Mentee B']['final_percentage']);
        $this->assertSame(50.0, (float) $scores['Mentee A']['final_percentage']);
        $this->assertFalse($onlyA->appliesTo($menteeB));
        $this->assertTrue($onlyA->appliesTo($menteeA));
    }

    public function test_draft_period_stores_brand_thresholds_and_scores_use_them(): void
    {
        $admin = $this->userWithRole('admin');
        $brandA = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $brandB = Department::query()->create(['code' => 'BRAND_B', 'name' => 'Brand B']);
        $period = $this->period($admin, 'draft');

        $this->actingAs($admin)->patchJson(route('api.lks.admin.periods.update', $period), [
            'name' => $period->name, 'start_date' => '2026-11-01', 'end_date' => '2026-11-30',
            'final_passing_threshold' => 90, 'staff_passing_threshold' => 85, 'magang_passing_threshold' => 75,
            'department_passing_thresholds' => [[
                'department_id' => $brandA->id, 'final_passing_threshold' => 80, 'staff_passing_threshold' => 60, 'magang_passing_threshold' => 50,
            ]],
        ])->assertOk()->assertJsonPath('data.department_passing_thresholds.0.staff_passing_threshold', 60);

        $period->refresh()->update(['status' => 'active']);
        $activity = $this->periodActivity($period, 'ACT', null, 3);
        $menteeA = $this->participant($period, $brandA, 'Mentee A');
        $menteeB = $this->participant($period, $brandB, 'Mentee B');
        $this->complete($menteeA, $activity, 2);
        $this->complete($menteeB, $activity, 2);

        $scores = app(LksScoreCalculator::class)->calculatePeriod($period)->keyBy('name');

        $this->assertSame(60.0, (float) $scores['Mentee A']['passing_threshold']);
        $this->assertSame('tuntas', $scores['Mentee A']['final_status']);
        $this->assertSame(85.0, (float) $scores['Mentee B']['passing_threshold']);
        $this->assertSame('belum_tuntas', $scores['Mentee B']['final_status']);
    }

    public function test_brand_thresholds_cannot_repeat_a_brand(): void
    {
        $admin = $this->userWithRole('admin');
        $brandA = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $period = $this->period($admin, 'draft');
        $row = ['department_id' => $brandA->id, 'final_passing_threshold' => 80, 'staff_passing_threshold' => 60, 'magang_passing_threshold' => 50];

        $this->actingAs($admin)->patchJson(route('api.lks.admin.periods.update', $period), [
            'name' => $period->name, 'start_date' => '2026-11-01', 'end_date' => '2026-11-30',
            'final_passing_threshold' => 90, 'staff_passing_threshold' => 85,
            'department_passing_thresholds' => [$row, $row],
        ])->assertUnprocessable()->assertJsonValidationErrors('department_passing_thresholds.1.department_id');
    }

    public function test_recap_ranks_mentees_within_each_brand(): void
    {
        $admin = $this->userWithRole('admin');
        $brandA = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $brandB = Department::query()->create(['code' => 'BRAND_B', 'name' => 'Brand B']);
        $period = $this->period($admin, 'active');
        $activity = $this->periodActivity($period, 'ACT', null, 2);
        $this->complete($this->participant($period, $brandA, 'Ali'), $activity, 1);
        $this->complete($this->participant($period, $brandA, 'Budi'), $activity, 2);
        $this->complete($this->participant($period, $brandB, 'Citra'), $activity, 2);

        $rankings = collect($this->actingAs($admin)->getJson(route('api.lks.recap', ['period_id' => $period->id]))
            ->assertOk()->json('data.rankings_by_department'))->keyBy('department');

        $this->assertSame(['Brand A', 'Brand B'], $rankings->keys()->all());
        $this->assertSame(['Budi', 'Ali'], collect($rankings['Brand A']['rankings']['ikhwan']['highest'])->pluck('name')->all());
        $this->assertSame(['Citra'], collect($rankings['Brand B']['rankings']['ikhwan']['highest'])->pluck('name')->all());
        $this->assertSame(1, $rankings['Brand B']['rankings']['ikhwan']['participant_count']);
    }

    public function test_organization_pdf_splits_rankings_only_when_several_brands_take_part(): void
    {
        $admin = $this->userWithRole('admin');
        $brandA = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $brandB = Department::query()->create(['code' => 'BRAND_B', 'name' => 'Brand B']);
        $period = $this->period($admin, 'active');
        $activity = $this->periodActivity($period, 'ACT');
        $this->complete($this->participant($period, $brandA, 'Ali'), $activity);
        $captured = [];
        View::composer('pdf.lks-period-summary', function ($view) use (&$captured): void {
            $captured = $view->getData();
        });

        $this->actingAs($admin)->get(route('api.lks.admin.exports.periods.summary', $period))->assertOk();
        $this->assertCount(1, $captured['rankingGroups']);
        $this->assertNull($captured['rankingGroups'][0]['department']);
        $this->assertStringNotContainsString('Peringkat Mentee, Brand A', view('pdf.lks-period-summary', $captured)->render());

        $this->complete($this->participant($period, $brandB, 'Citra'), $activity);
        $this->actingAs($admin)->get(route('api.lks.admin.exports.periods.summary', $period))->assertOk();
        $this->assertSame(['Brand A', 'Brand B'], array_column($captured['rankingGroups'], 'department'));
        $html = view('pdf.lks-period-summary', $captured)->render();
        $this->assertStringContainsString('Peringkat Mentee, Brand A', $html);
        $this->assertStringContainsString('Peringkat Mentee, Brand B', $html);
    }

    public function test_annual_matrix_ranks_participants_within_their_latest_brand(): void
    {
        $admin = $this->userWithRole('admin');
        $brandA = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $brandB = Department::query()->create(['code' => 'BRAND_B', 'name' => 'Brand B']);
        $period = $this->period($admin, 'closed');
        $activity = $this->periodActivity($period, 'ACT', null, 2);
        $this->complete($this->participant($period, $brandA, 'Ali'), $activity, 2);
        $this->complete($this->participant($period, $brandA, 'Budi'), $activity, 1);
        $this->complete($this->participant($period, $brandB, 'Citra'), $activity, 1);
        $this->complete($this->participant($period, $brandB, 'Dodi'), $activity, 1);

        $matrix = $this->actingAs($admin)
            ->getJson(route('api.lks.periods.history', ['from' => '2026-11-01', 'to' => '2026-11-30', 'matrix' => 1]))
            ->assertOk()->json('meta.annual_matrix.groups');

        $rows = collect($matrix['ikhwan'])->map(fn (array $row): string => "{$row['department']}:{$row['name']}:{$row['rank']}")->all();
        $this->assertSame(['Brand A:Ali:1', 'Brand A:Budi:2', 'Brand B:Citra:1', 'Brand B:Dodi:1'], $rows);
        $this->assertSame(['Brand A', 'Brand B'], array_column($matrix['department'], 'name'));
        $this->assertSame([1, 2], array_column($matrix['department'], 'rank'));
    }

    /** @param list<string> $departmentIds */
    private function masterPayload(string $code, array $departmentIds): array
    {
        return [
            'code' => $code, 'name' => "Aktivitas {$code}", 'default_target_count' => 4, 'default_minimum_target_count' => 4,
            'default_applicable_genders' => ['ikhwan', 'akhwat'], 'default_applicable_levels' => ['leader', 'staff'],
            'default_applicable_department_ids' => $departmentIds,
        ];
    }

    /** @param list<string> $departmentIds */
    private function periodActivityPayload(PeriodActivity $activity, array $departmentIds): array
    {
        return [
            'id' => $activity->id, 'target_count' => 1, 'minimum_target_count' => 1, 'is_active' => true,
            'applicable_genders' => ['ikhwan', 'akhwat'], 'applicable_levels' => ['leader', 'staff'],
            'applicable_department_ids' => $departmentIds,
        ];
    }

    private function masterActivity(string $code): LksActivity
    {
        return LksActivity::query()->create(['code' => $code, 'name' => 'Aktivitas', 'is_active' => true, 'sort_order' => 1]);
    }

    private function period(User $admin, string $status): LksPeriod
    {
        return LksPeriod::query()->create([
            'name' => "Periode {$status}", 'start_date' => '2026-11-01', 'end_date' => '2026-11-30', 'status' => $status,
            'recording_enabled' => $status === 'active', 'final_passing_threshold' => 90, 'staff_passing_threshold' => 85,
            'magang_passing_threshold' => 75, 'created_by' => $admin->id,
        ]);
    }

    /** @param list<string>|null $departmentIds */
    private function periodActivity(LksPeriod $period, string $code, ?array $departmentIds = null, int $target = 1): PeriodActivity
    {
        $sort = $period->periodActivities()->count() + 1;

        return PeriodActivity::query()->create([
            'period_id' => $period->id, 'activity_code_snapshot' => $code, 'activity_name_snapshot' => $code,
            'target_count' => $target, 'minimum_target_count' => $target, 'weight' => 1, 'is_active' => true,
            'sort_order' => $sort, 'applicable_department_ids' => $departmentIds,
        ]);
    }

    private function participant(LksPeriod $period, Department $department, string $name): PeriodParticipantSnapshot
    {
        $user = User::factory()->create(['name' => $name]);

        return PeriodParticipantSnapshot::query()->create([
            'period_id' => $period->id, 'user_id' => $user->id, 'participant_name_snapshot' => $name,
            'gender_snapshot' => 'ikhwan', 'level_snapshot' => 'staff', 'category_snapshot' => 'regular',
            'department_id_snapshot' => $department->id, 'department_name_snapshot' => $department->name,
            'participation_start_date' => '2026-11-01',
        ]);
    }

    private function complete(PeriodParticipantSnapshot $participant, PeriodActivity $activity, int $days = 1): void
    {
        for ($day = 1; $day <= $days; $day++) {
            LksChecklist::query()->create([
                'period_participant_id' => $participant->id, 'period_activity_id' => $activity->id,
                'checklist_date' => sprintf('2026-11-%02d', $day + 3), 'is_completed' => true, 'recorded_by_user_id' => $participant->user_id,
            ]);
        }
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::query()->firstOrCreate(['code' => $role], ['name' => ucfirst($role)]));

        return $user;
    }
}
