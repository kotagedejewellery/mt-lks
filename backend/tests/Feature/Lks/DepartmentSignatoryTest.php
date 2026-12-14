<?php

namespace Tests\Feature\Lks;

use App\Models\AuditLog;
use App\Models\Department;
use App\Models\DocumentSignatory;
use App\Models\LksActivity;
use App\Models\LksPeriod;
use App\Models\PeriodActivity;
use App\Models\Role;
use App\Models\SantriProfile;
use App\Models\Team;
use App\Models\User;
use App\Services\DocumentSignatories;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

/** Pejabat dokumen per brand: nama dan jabatan khusus brand, selain itu mengikuti pejabat pusat. */
class DepartmentSignatoryTest extends TestCase
{
    use RefreshDatabase;

    private const GM = 'general_manager';

    private const KABID = 'kabid_pengembangan_spiritual';

    protected function setUp(): void
    {
        parent::setUp();
        $this->withSession(['_token' => 'test-token'])->withHeader('X-CSRF-TOKEN', 'test-token');
        DocumentSignatory::query()->whereNull('department_id')->where('role', self::GM)->update(['name' => 'Pak GM Pusat']);
        DocumentSignatory::query()->whereNull('department_id')->where('role', self::KABID)->update(['name' => 'Bu Kabid Pusat']);
    }

    public function test_index_keeps_central_officials_and_lists_each_brand_following_central_by_default(): void
    {
        $admin = $this->userWithRole('admin');
        $brand = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);

        $this->actingAs($admin)->getJson(route('api.lks.admin.document-signatories.index'))->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.role', self::GM)
            ->assertJsonPath('data.0.name', 'Pak GM Pusat')
            ->assertJsonPath('departments.0.id', $brand->id)
            ->assertJsonPath('departments.0.signatories.0.role', self::GM)
            ->assertJsonPath('departments.0.signatories.0.title', 'General Manager')
            ->assertJsonPath('departments.0.signatories.0.name', 'Pak GM Pusat')
            ->assertJsonPath('departments.0.signatories.0.source', 'central')
            ->assertJsonPath('departments.0.signatories.1.source', 'central');
    }

    public function test_admin_sets_a_brand_title_and_name_then_returns_it_to_central_with_audit(): void
    {
        $admin = $this->userWithRole('admin');
        $brand = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $url = route('api.lks.admin.departments.signatories.update', [$brand, self::GM]);

        $this->actingAs($admin)->putJson($url, ['title' => 'Owner', 'name' => 'Bu Owner A'])->assertOk()
            ->assertJsonPath('data.title', 'Owner')->assertJsonPath('data.name', 'Bu Owner A')->assertJsonPath('data.source', 'department');
        $this->actingAs($admin)->putJson($url, ['title' => 'Owner', 'name' => 'Bu Owner A2'])->assertOk();
        $this->assertSame(1, DocumentSignatory::query()->where('department_id', $brand->id)->count());

        $this->actingAs($admin)->getJson(route('api.lks.admin.document-signatories.index'))
            ->assertJsonPath('departments.0.signatories.0.name', 'Bu Owner A2')
            ->assertJsonPath('departments.0.signatories.0.source', 'department')
            ->assertJsonPath('departments.0.signatories.1.name', 'Bu Kabid Pusat')
            ->assertJsonPath('departments.0.signatories.1.source', 'central')
            ->assertJsonPath('data.0.name', 'Pak GM Pusat');

        $this->actingAs($admin)->deleteJson($url)->assertOk()
            ->assertJsonPath('data.name', 'Pak GM Pusat')->assertJsonPath('data.source', 'central');
        $this->assertSame(0, DocumentSignatory::query()->where('department_id', $brand->id)->count());
        $this->assertSame(
            ['document_signatory.department_updated', 'document_signatory.department_updated', 'document_signatory.department_reset'],
            AuditLog::query()->where('event', 'like', 'document_signatory.department_%')->orderBy('created_at')->orderBy('id')->pluck('event')->all(),
        );
    }

    public function test_only_admin_may_change_brand_officials_and_input_is_validated(): void
    {
        $admin = $this->userWithRole('admin');
        $mentor = $this->userWithRole('santri');
        $brand = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $url = route('api.lks.admin.departments.signatories.update', [$brand, self::GM]);

        $this->actingAs($mentor)->putJson($url, ['title' => 'Owner', 'name' => 'X'])->assertForbidden();
        $this->actingAs($mentor)->deleteJson($url)->assertForbidden();
        $this->actingAs($admin)->putJson($url, ['title' => '', 'name' => ''])->assertUnprocessable()->assertJsonValidationErrors(['title', 'name']);
        $this->actingAs($admin)->putJson(route('api.lks.admin.departments.signatories.update', [$brand, 'direktur']), ['title' => 'Direktur', 'name' => 'X'])->assertNotFound();
        $this->assertSame(0, DocumentSignatory::query()->where('department_id', $brand->id)->count());
    }

    public function test_central_update_endpoint_never_edits_a_brand_row(): void
    {
        $admin = $this->userWithRole('admin');
        $brand = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $this->actingAs($admin)->putJson(route('api.lks.admin.departments.signatories.update', [$brand, self::GM]), ['title' => 'Owner', 'name' => 'Bu Owner A'])->assertOk();
        $brandRow = DocumentSignatory::query()->where('department_id', $brand->id)->firstOrFail();

        $this->actingAs($admin)->post(route('api.lks.admin.document-signatories.update', $brandRow), ['name' => 'Diubah'], ['Accept' => 'application/json'])->assertNotFound();
        $this->assertSame('Bu Owner A', $brandRow->refresh()->name);
    }

    public function test_activation_snapshots_each_brand_and_later_changes_wait_for_the_next_period(): void
    {
        $admin = $this->userWithRole('admin');
        [$brandA, $menteeA] = $this->brandWithMentee('BRAND_A', 'Brand A');
        [$brandB, $menteeB] = $this->brandWithMentee('BRAND_B', 'Brand B');
        $this->actingAs($admin)->putJson(route('api.lks.admin.departments.signatories.update', [$brandA, self::GM]), ['title' => 'Owner', 'name' => 'Bu Owner A'])->assertOk();
        $period = $this->draftPeriod($admin);

        $this->actingAs($admin)->postJson(route('api.lks.periods.activate', $period))->assertOk();

        $snapshot = $period->fresh()->department_signatories_snapshot;
        // jsonb PostgreSQL menyusun ulang urutan key, jadi isi dibandingkan tanpa memperhatikan urutan key.
        $this->assertEquals([['role' => self::GM, 'title' => 'Owner', 'name' => 'Bu Owner A'], ['role' => self::KABID, 'title' => 'Kabid. Pengembangan Spiritual', 'name' => 'Bu Kabid Pusat']], $snapshot[$brandA->id]);
        $this->assertSame('Pak GM Pusat', $snapshot[$brandB->id][0]['name']);
        $this->assertCount(2, $period->fresh()->signatories_snapshot);

        $this->actingAs($admin)->putJson(route('api.lks.admin.departments.signatories.update', [$brandA, self::GM]), ['title' => 'Direktur', 'name' => 'Pak Baru'])->assertOk();
        $this->assertSame(['Owner' => 'Bu Owner A', 'Kabid. Pengembangan Spiritual' => 'Bu Kabid Pusat'], $this->individualPdfSignatories($menteeA, $period));
        $this->assertSame(['General Manager' => 'Pak GM Pusat', 'Kabid. Pengembangan Spiritual' => 'Bu Kabid Pusat'], $this->individualPdfSignatories($menteeB, $period));
    }

    public function test_brand_documents_use_brand_officials_while_cross_brand_documents_use_central(): void
    {
        $admin = $this->userWithRole('admin');
        [$brandA, $menteeA] = $this->brandWithMentee('BRAND_A', 'Brand A');
        $this->actingAs($admin)->putJson(route('api.lks.admin.departments.signatories.update', [$brandA, self::GM]), ['title' => 'Owner', 'name' => 'Bu Owner A'])->assertOk();
        $period = $this->draftPeriod($admin);
        $this->actingAs($admin)->postJson(route('api.lks.periods.activate', $period))->assertOk();
        $summary = route('api.lks.admin.exports.periods.summary', $period);

        $this->assertSame('Owner', $this->summarySignatories("{$summary}?report=department&department_id={$brandA->id}")[0]['title']);
        foreach (["{$summary}?report=leaders", "{$summary}?report=staff"] as $url) {
            $this->assertSame('Pak GM Pusat', $this->summarySignatories($url)[0]['name']);
        }
        $captured = [];
        View::composer('pdf.lks-period-summary', function ($view) use (&$captured): void {
            $captured = $view->getData();
        });
        $this->actingAs($admin)->get($summary)->assertOk();
        $this->assertSame('Pak GM Pusat', $captured['signatories'][0]['name']);

        $sheet = route('api.lks.admin.exports.periods.spreadsheet', $period);
        $brandRows = $this->actingAs($admin)->getJson("{$sheet}?report=department&department_id={$brandA->id}")->assertOk()->json('data.rows');
        $this->assertContains(['Disetujui oleh', 'Owner', 'Bu Owner A'], $brandRows);
        $allRows = $this->actingAs($admin)->getJson("{$sheet}?report=all")->assertOk()->json('data.rows');
        $this->assertContains(['Disetujui oleh', 'General Manager', 'Pak GM Pusat'], $allRows);
    }

    public function test_periods_activated_before_brand_officials_keep_their_central_snapshot(): void
    {
        $admin = $this->userWithRole('admin');
        [$brandA, $menteeA] = $this->brandWithMentee('BRAND_A', 'Brand A');
        $period = $this->draftPeriod($admin);
        $this->actingAs($admin)->postJson(route('api.lks.periods.activate', $period))->assertOk();
        // Periode lama: belum memiliki snapshot per brand.
        $period->update(['department_signatories_snapshot' => null]);
        $this->actingAs($admin)->putJson(route('api.lks.admin.departments.signatories.update', [$brandA, self::GM]), ['title' => 'Owner', 'name' => 'Bu Owner A'])->assertOk();

        $this->assertSame(['General Manager' => 'Pak GM Pusat', 'Kabid. Pengembangan Spiritual' => 'Bu Kabid Pusat'], $this->individualPdfSignatories($menteeA, $period));
    }

    public function test_draft_period_documents_preview_the_current_brand_officials(): void
    {
        $admin = $this->userWithRole('admin');
        [$brandA] = $this->brandWithMentee('BRAND_A', 'Brand A');
        $period = $this->draftPeriod($admin);
        $this->actingAs($admin)->putJson(route('api.lks.admin.departments.signatories.update', [$brandA, self::KABID]), ['title' => 'Pembina Spiritual', 'name' => 'Ustadz A'])->assertOk();

        $service = app(DocumentSignatories::class);
        $this->assertSame(
            [['role' => self::GM, 'title' => 'General Manager', 'name' => 'Pak GM Pusat'], ['role' => self::KABID, 'title' => 'Pembina Spiritual', 'name' => 'Ustadz A']],
            $service->forPeriod($period, $brandA->id),
        );
        $this->assertSame('Bu Kabid Pusat', $service->forPeriod($period)[1]['name']);
    }

    public function test_deleting_a_brand_removes_its_official_overrides(): void
    {
        $admin = $this->userWithRole('admin');
        $brand = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $this->actingAs($admin)->putJson(route('api.lks.admin.departments.signatories.update', [$brand, self::GM]), ['title' => 'Owner', 'name' => 'Bu Owner A'])->assertOk();

        $this->actingAs($admin)->deleteJson(route('api.lks.admin.departments.destroy', $brand))->assertNoContent();

        $this->assertSame(0, DocumentSignatory::query()->whereNotNull('department_id')->count());
        $this->assertSame(2, DocumentSignatory::query()->whereNull('department_id')->count());
    }

    /** @return array<string, string> jabatan => nama pada PDF individu */
    private function individualPdfSignatories(User $mentee, LksPeriod $period): array
    {
        $captured = [];
        View::composer('pdf.lks-individual', function ($view) use (&$captured): void {
            $captured = $view->getData();
        });
        $this->actingAs($mentee)->get(route('api.lks.exports.personal', $period))->assertOk();

        return collect($captured['signatories'])->mapWithKeys(fn (array $signatory): array => [$signatory['title'] => $signatory['name']])->all();
    }

    /** @return list<array{role: string, title: string, name: string}> */
    private function summarySignatories(string $url): array
    {
        $captured = [];
        View::composer('pdf.lks-scoped-summary', function ($view) use (&$captured): void {
            $captured = $view->getData();
        });
        $this->actingAs(User::query()->whereHas('roles', fn ($query) => $query->where('code', 'admin'))->firstOrFail())->get($url)->assertOk();

        return $captured['signatories'];
    }

    /** @return array{0: Department, 1: User} */
    private function brandWithMentee(string $code, string $name): array
    {
        $brand = Department::query()->create(['code' => $code, 'name' => $name, 'is_active' => true]);
        $team = Team::query()->create(['department_id' => $brand->id, 'code' => "{$code}_K", 'name' => "Kelompok {$name}", 'is_active' => true]);
        $mentee = $this->userWithRole('santri');
        SantriProfile::query()->create(['user_id' => $mentee->id, 'gender' => 'ikhwan', 'department_id' => $brand->id, 'team_id' => $team->id, 'level' => 'staff', 'status' => 'active']);

        return [$brand, $mentee];
    }

    private function draftPeriod(User $admin): LksPeriod
    {
        $period = LksPeriod::query()->create([
            'name' => 'Periode Uji', 'start_date' => now()->subWeek()->toDateString(), 'end_date' => now()->addWeek()->toDateString(),
            'status' => 'draft', 'final_passing_threshold' => 90, 'created_by' => $admin->id,
        ]);
        $activity = LksActivity::query()->create(['code' => 'ACT-1', 'name' => 'Aktivitas 1', 'is_active' => true, 'sort_order' => 1]);
        PeriodActivity::query()->create([
            'period_id' => $period->id, 'activity_id' => $activity->id, 'activity_code_snapshot' => 'ACT-1', 'activity_name_snapshot' => 'Aktivitas 1',
            'target_count' => 1, 'minimum_target_count' => 1, 'weight' => 1, 'is_active' => true, 'sort_order' => 1,
        ]);

        return $period;
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::query()->firstOrCreate(['code' => $role], ['name' => ucfirst($role)]));

        return $user;
    }
}
