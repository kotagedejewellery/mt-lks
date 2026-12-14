<?php

namespace Tests\Feature\Lks;

use App\Models\Department;
use App\Models\LksPeriod;
use App\Models\PeriodActivity;
use App\Models\PeriodParticipantSnapshot;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class DepartmentLogoTest extends TestCase
{
    use RefreshDatabase;

    /** JPEG 1x1 yang valid; GD di container tidak membawa imagejpeg sehingga fake()->image('.jpg') tidak dapat dipakai. */
    private const TINY_JPEG = '/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////wgALCAABAAEBAREA/8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPxA=';

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_admin_uploads_a_brand_logo_that_signed_in_users_can_fetch(): void
    {
        $admin = $this->userWithRole('admin');
        $department = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);

        $response = $this->actingAs($admin)->post(route('api.lks.admin.departments.logo.store', $department), [
            'logo' => UploadedFile::fake()->image('logo.png', 120, 120),
        ], ['Accept' => 'application/json'])->assertOk();

        $logoUrl = $response->json('data.logo_url');
        $this->assertNotNull($logoUrl);
        $this->get($logoUrl)->assertOk()->assertHeader('Content-Type', 'image/png');
    }

    public function test_only_admin_can_change_logo_and_only_png_or_jpg_is_accepted(): void
    {
        $admin = $this->userWithRole('admin');
        $mentee = $this->userWithRole('santri');
        $department = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $url = route('api.lks.admin.departments.logo.store', $department);

        $this->actingAs($mentee)->post($url, ['logo' => UploadedFile::fake()->image('logo.png')], ['Accept' => 'application/json'])->assertForbidden();
        $this->actingAs($mentee)->deleteJson(route('api.lks.admin.departments.logo.destroy', $department))->assertForbidden();
        $svg = UploadedFile::fake()->createWithContent('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');
        $this->actingAs($admin)->post($url, ['logo' => $svg], ['Accept' => 'application/json'])->assertUnprocessable()->assertJsonValidationErrors('logo');
        $this->actingAs($admin)->post($url, ['logo' => UploadedFile::fake()->image('besar.png')->size(1500)], ['Accept' => 'application/json'])->assertUnprocessable();
        $this->assertNull($department->refresh()->logo_url);
    }

    public function test_logo_resolution_is_capped_at_3000_pixels_to_protect_pdf_memory(): void
    {
        $admin = $this->userWithRole('admin');
        $department = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $url = route('api.lks.admin.departments.logo.store', $department);

        $this->actingAs($admin)->post($url, ['logo' => UploadedFile::fake()->image('lebar.png', 3001, 10)], ['Accept' => 'application/json'])
            ->assertUnprocessable()->assertJsonPath('errors.logo.0', 'Resolusi logo maksimal 3000 x 3000 piksel.');
        $this->actingAs($admin)->post($url, ['logo' => UploadedFile::fake()->image('tinggi.png', 10, 3001)], ['Accept' => 'application/json'])
            ->assertUnprocessable();
        $this->assertNull($department->refresh()->logo_url);

        $this->actingAs($admin)->post($url, ['logo' => UploadedFile::fake()->image('batas.png', 3000, 3000)], ['Accept' => 'application/json'])->assertOk();
    }

    public function test_guests_cannot_fetch_a_brand_logo(): void
    {
        $admin = $this->userWithRole('admin');
        $department = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $logoUrl = $this->actingAs($admin)->post(route('api.lks.admin.departments.logo.store', $department), [
            'logo' => UploadedFile::fake()->image('logo.png'),
        ], ['Accept' => 'application/json'])->json('data.logo_url');

        auth()->logout();
        $this->getJson($logoUrl)->assertUnauthorized();
    }

    public function test_replacing_and_removing_a_logo_keeps_one_file_and_is_audited(): void
    {
        $admin = $this->userWithRole('admin');
        $department = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $url = route('api.lks.admin.departments.logo.store', $department);

        $first = $this->actingAs($admin)->post($url, ['logo' => UploadedFile::fake()->image('a.png')], ['Accept' => 'application/json'])->json('data.logo_url');
        $second = $this->actingAs($admin)->post($url, ['logo' => UploadedFile::fake()->createWithContent('b.jpg', base64_decode(self::TINY_JPEG))], ['Accept' => 'application/json'])->json('data.logo_url');
        $this->assertNotSame($first, $second);
        $this->assertCount(1, Storage::disk('local')->allFiles('department-logos'));
        $this->get($second)->assertOk()->assertHeader('Content-Type', 'image/jpeg');

        $this->actingAs($admin)->deleteJson(route('api.lks.admin.departments.logo.destroy', $department))
            ->assertOk()->assertJsonPath('data.logo_url', null);
        $this->get($second)->assertNotFound();
        $this->assertCount(0, Storage::disk('local')->allFiles('department-logos'));
        $this->assertSame(['department.logo_updated', 'department.logo_updated', 'department.logo_removed'],
            \App\Models\AuditLog::query()->where('auditable_id', $department->id)->orderBy('created_at')->orderBy('id')->pluck('event')->all());
    }

    public function test_deleting_a_brand_also_removes_its_logo_file(): void
    {
        $admin = $this->userWithRole('admin');
        $department = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $this->actingAs($admin)->post(route('api.lks.admin.departments.logo.store', $department), [
            'logo' => UploadedFile::fake()->image('logo.png'),
        ], ['Accept' => 'application/json'])->assertOk();
        $this->assertCount(1, Storage::disk('local')->allFiles('department-logos'));

        $this->actingAs($admin)->deleteJson(route('api.lks.admin.departments.destroy', $department))->assertNoContent();

        $this->assertCount(0, Storage::disk('local')->allFiles('department-logos'));
    }

    public function test_mentee_dashboard_identity_carries_brand_name_and_logo(): void
    {
        $admin = $this->userWithRole('admin');
        $mentee = $this->userWithRole('santri');
        $department = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        \App\Models\SantriProfile::query()->create(['user_id' => $mentee->id, 'gender' => 'ikhwan', 'level' => 'staff', 'status' => 'active', 'department_id' => $department->id]);

        $this->actingAs($mentee)->getJson(route('api.lks.dashboard'))->assertOk()
            ->assertJsonPath('data.viewer.identity.department', 'Brand A')
            ->assertJsonPath('data.viewer.identity.department_logo_url', null);

        $logoUrl = $this->actingAs($admin)->post(route('api.lks.admin.departments.logo.store', $department), [
            'logo' => UploadedFile::fake()->image('logo.png'),
        ], ['Accept' => 'application/json'])->json('data.logo_url');

        $this->actingAs($mentee)->getJson(route('api.lks.dashboard'))->assertOk()
            ->assertJsonPath('data.viewer.identity.department_logo_url', $logoUrl);
        $this->get($logoUrl)->assertOk();
    }

    public function test_individual_pdf_header_shows_brand_name_and_logo_next_to_foundation_and_kgj(): void
    {
        $admin = $this->userWithRole('admin');
        $mentee = $this->userWithRole('santri');
        $department = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $this->actingAs($admin)->post(route('api.lks.admin.departments.logo.store', $department), [
            'logo' => UploadedFile::fake()->image('logo.png'),
        ], ['Accept' => 'application/json'])->assertOk();
        $period = $this->exportablePeriod($admin, [[$mentee, $department]]);

        $captured = [];
        View::composer('pdf.lks-individual', function ($view) use (&$captured): void { $captured = $view->getData(); });
        $this->actingAs($mentee)->get(route('api.lks.exports.personal', $period))->assertOk()->assertHeader('content-type', 'application/pdf');

        $this->assertFileExists($captured['departmentLogoPath']);
        $html = view('pdf.lks-individual', $captured)->render();
        $this->assertMatchesRegularExpression('/class="document-brand".*?Brand A/s', $html);
        $this->assertStringContainsString('src="'.$captured['departmentLogoPath'].'"', $html);
        $this->assertStringContainsString('Lembar Kendali Spiritual', $html);
        $this->assertArrayHasKey('logoPath', $captured);
        $this->assertArrayHasKey('kotagedeJewelleryLogoPath', $captured);
    }

    public function test_brand_summary_pdf_shows_the_brand_logo_and_reissues_verification_when_it_changes(): void
    {
        $admin = $this->userWithRole('admin');
        $mentee = $this->userWithRole('santri');
        $department = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $period = $this->exportablePeriod($admin, [[$mentee, $department]]);
        $period->update(['status' => 'closed']);
        $url = route('api.lks.admin.exports.periods.summary', $period).'?report=department&department_id='.$department->id;
        $captured = [];
        View::composer('pdf.lks-scoped-summary', function ($view) use (&$captured): void { $captured = $view->getData(); });

        $this->actingAs($admin)->get($url)->assertOk();
        $this->assertNull($captured['departmentLogoPath']);
        $this->actingAs($admin)->get($url)->assertOk();
        $this->assertSame(1, \App\Models\LksSummaryVerification::query()->count());

        $this->actingAs($admin)->post(route('api.lks.admin.departments.logo.store', $department), [
            'logo' => UploadedFile::fake()->image('logo.png'),
        ], ['Accept' => 'application/json'])->assertOk();
        $this->actingAs($admin)->get($url)->assertOk();

        $this->assertFileExists($captured['departmentLogoPath']);
        $this->assertStringContainsString('src="'.$captured['departmentLogoPath'].'" alt="Logo Brand A"', view('pdf.lks-scoped-summary', $captured)->render());
        $this->assertSame(2, \App\Models\LksSummaryVerification::query()->count());
        $this->actingAs($admin)->get(route('api.lks.admin.exports.periods.summary', $period).'?report=leaders')->assertOk();
        $this->assertNull($captured['departmentLogoPath']);
    }

    /** @param list<array{0: User, 1: Department|null}> $members */
    private function exportablePeriod(User $admin, array $members): LksPeriod
    {
        $period = LksPeriod::query()->create([
            'name' => 'Uji Brand', 'start_date' => '2026-11-01', 'end_date' => '2026-11-30',
            'status' => 'active', 'final_passing_threshold' => 85, 'created_by' => $admin->id,
        ]);
        PeriodActivity::query()->create([
            'period_id' => $period->id, 'activity_code_snapshot' => 'ACT1', 'activity_name_snapshot' => 'Aktivitas 1',
            'target_count' => 1, 'minimum_target_count' => 1, 'weight' => 1, 'is_active' => true, 'sort_order' => 1,
        ]);
        foreach ($members as [$user, $department]) {
            PeriodParticipantSnapshot::query()->create([
                'period_id' => $period->id, 'user_id' => $user->id, 'participant_name_snapshot' => $user->name,
                'gender_snapshot' => 'ikhwan', 'level_snapshot' => 'staff', 'category_snapshot' => 'regular',
                'department_id_snapshot' => $department?->id, 'department_name_snapshot' => $department?->name,
                'participation_start_date' => '2026-11-01',
            ]);
        }

        return $period;
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::query()->firstOrCreate(['code' => $role], ['name' => ucfirst($role)]));

        return $user;
    }
}
