<?php

namespace Tests\Feature\Lks;

use App\Models\AuditLog;
use App\Models\Department;
use App\Models\DocumentLogo;
use App\Models\LksPeriod;
use App\Models\LksSummaryVerification;
use App\Models\PeriodActivity;
use App\Models\PeriodParticipantSnapshot;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class DocumentLogoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_document_settings_list_both_slots_with_their_default_logos(): void
    {
        $admin = $this->userWithRole('admin');

        $logos = $this->actingAs($admin)->getJson(route('api.lks.admin.document-signatories.index'))->assertOk()->json('logos');

        $this->assertSame(['institution', 'partner'], array_column($logos, 'slot'));
        $this->assertSame([false, false], array_column($logos, 'custom'));
        $this->assertStringEndsWith('/brand/yayasan-riyadhul-jannah.png', $logos[0]['url']);
        $this->assertStringEndsWith('/brand/kotagede-jewellery.png', $logos[1]['url']);
        $this->assertSame(public_path('brand/yayasan-riyadhul-jannah.png'), DocumentLogo::pdfPath('institution'));
    }

    public function test_only_admin_can_change_document_logos_and_only_png_or_jpg_within_limits(): void
    {
        $admin = $this->userWithRole('admin');
        $mentee = $this->userWithRole('santri');
        $url = route('api.lks.admin.document-logos.store', 'institution');

        $this->actingAs($mentee)->post($url, ['logo' => UploadedFile::fake()->image('logo.png')], ['Accept' => 'application/json'])->assertForbidden();
        $this->actingAs($mentee)->deleteJson(route('api.lks.admin.document-logos.destroy', 'institution'))->assertForbidden();
        $svg = UploadedFile::fake()->createWithContent('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');
        $this->actingAs($admin)->post($url, ['logo' => $svg], ['Accept' => 'application/json'])->assertUnprocessable()->assertJsonValidationErrors('logo');
        $this->actingAs($admin)->post($url, ['logo' => UploadedFile::fake()->image('besar.png')->size(1500)], ['Accept' => 'application/json'])->assertUnprocessable();
        $this->actingAs($admin)->post($url, ['logo' => UploadedFile::fake()->image('lebar.png', 3001, 10)], ['Accept' => 'application/json'])
            ->assertUnprocessable()->assertJsonPath('errors.logo.0', 'Resolusi logo maksimal 3000 x 3000 piksel.');
        $this->actingAs($admin)->post(route('api.lks.admin.document-logos.store', 'lainnya'), ['logo' => UploadedFile::fake()->image('logo.png')], ['Accept' => 'application/json'])->assertNotFound();

        $this->assertSame(0, DocumentLogo::query()->count());
        $this->assertCount(0, Storage::disk('local')->allFiles('document-logos'));
    }

    public function test_admin_replaces_and_restores_a_logo_with_one_file_and_an_audit_trail(): void
    {
        $admin = $this->userWithRole('admin');
        $url = route('api.lks.admin.document-logos.store', 'partner');

        $first = $this->actingAs($admin)->post($url, ['logo' => UploadedFile::fake()->image('a.png')], ['Accept' => 'application/json'])
            ->assertOk()->assertJsonPath('data.1.custom', true)->json('data.1.url');
        $second = $this->actingAs($admin)->post($url, ['logo' => UploadedFile::fake()->image('b.png')], ['Accept' => 'application/json'])->json('data.1.url');
        $this->assertNotSame($first, $second);
        $this->assertCount(1, Storage::disk('local')->allFiles('document-logos'));
        $this->get($second)->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->assertStringStartsWith(Storage::disk('local')->path('document-logos'), DocumentLogo::pdfPath('partner'));
        // Slot lain tidak ikut berubah.
        $this->assertSame(public_path('brand/yayasan-riyadhul-jannah.png'), DocumentLogo::pdfPath('institution'));

        $this->actingAs($admin)->deleteJson(route('api.lks.admin.document-logos.destroy', 'partner'))
            ->assertOk()->assertJsonPath('data.1.custom', false);
        $this->get($second)->assertNotFound();
        $this->assertCount(0, Storage::disk('local')->allFiles('document-logos'));
        $this->assertSame(public_path('brand/kotagede-jewellery.png'), DocumentLogo::pdfPath('partner'));
        $this->assertSame(['document_logo.updated', 'document_logo.updated', 'document_logo.removed'],
            AuditLog::query()->where('auditable_type', (new DocumentLogo)->getMorphClass())->orderBy('created_at')->orderBy('id')->pluck('event')->all());
    }

    public function test_non_admin_cannot_fetch_an_uploaded_document_logo(): void
    {
        $admin = $this->userWithRole('admin');
        $mentee = $this->userWithRole('santri');
        $url = $this->actingAs($admin)->post(route('api.lks.admin.document-logos.store', 'institution'), [
            'logo' => UploadedFile::fake()->image('logo.png'),
        ], ['Accept' => 'application/json'])->json('data.0.url');

        $this->actingAs($mentee)->getJson($url)->assertForbidden();
    }

    public function test_individual_pdf_uses_the_latest_uploaded_left_and_right_logos(): void
    {
        $admin = $this->userWithRole('admin');
        $mentee = $this->userWithRole('santri');
        $period = $this->exportablePeriod($admin, $mentee);
        $captured = [];
        View::composer('pdf.lks-individual', function ($view) use (&$captured): void {
            $captured = $view->getData();
        });

        $this->actingAs($mentee)->get(route('api.lks.exports.personal', $period))->assertOk();
        $this->assertSame(public_path('brand/yayasan-riyadhul-jannah.png'), $captured['logoPath']);
        $this->assertSame(public_path('brand/kotagede-jewellery.png'), $captured['kotagedeJewelleryLogoPath']);

        foreach (['institution', 'partner'] as $slot) {
            $this->actingAs($admin)->post(route('api.lks.admin.document-logos.store', $slot), [
                'logo' => UploadedFile::fake()->image("{$slot}.png"),
            ], ['Accept' => 'application/json'])->assertOk();
        }
        $this->actingAs($mentee)->get(route('api.lks.exports.personal', $period))->assertOk()->assertHeader('content-type', 'application/pdf');

        $this->assertSame(DocumentLogo::pdfPath('institution'), $captured['logoPath']);
        $this->assertSame(DocumentLogo::pdfPath('partner'), $captured['kotagedeJewelleryLogoPath']);
        $this->assertStringStartsWith(Storage::disk('local')->path('document-logos'), $captured['logoPath']);
        $html = view('pdf.lks-individual', $captured)->render();
        $this->assertStringContainsString('src="'.$captured['logoPath'].'"', $html);
        $this->assertStringContainsString('src="'.$captured['kotagedeJewelleryLogoPath'].'"', $html);
    }

    public function test_closed_period_recap_uses_the_new_left_logo_and_reissues_verification(): void
    {
        $admin = $this->userWithRole('admin');
        $mentee = $this->userWithRole('santri');
        $period = $this->exportablePeriod($admin, $mentee);
        $period->update(['status' => 'closed']);
        $url = route('api.lks.admin.exports.periods.summary', $period);
        $captured = [];
        View::composer('pdf.lks-period-summary', function ($view) use (&$captured): void {
            $captured = $view->getData();
        });

        $this->actingAs($admin)->get($url)->assertOk();
        $this->assertSame(1, LksSummaryVerification::query()->count());

        $this->actingAs($admin)->post(route('api.lks.admin.document-logos.store', 'institution'), [
            'logo' => UploadedFile::fake()->image('lembaga.png'),
        ], ['Accept' => 'application/json'])->assertOk();
        $this->actingAs($admin)->get($url)->assertOk();

        $this->assertSame(DocumentLogo::pdfPath('institution'), $captured['logoPath']);
        $this->assertSame(2, LksSummaryVerification::query()->count());
    }

    public function test_brand_follows_the_central_partner_logo_until_admin_sets_its_own(): void
    {
        $admin = $this->userWithRole('admin');
        $brandA = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $brandB = Department::query()->create(['code' => 'BRAND_B', 'name' => 'Brand B']);
        $index = route('api.lks.admin.document-signatories.index');

        $departments = collect($this->actingAs($admin)->getJson($index)->assertOk()->json('departments'))->keyBy('id');
        $this->assertFalse($departments[$brandA->id]['partner_logo']['custom']);
        $this->assertStringEndsWith('/brand/kotagede-jewellery.png', $departments[$brandA->id]['partner_logo']['url']);

        $url = $this->actingAs($admin)->post(route('api.lks.admin.departments.partner-logo.store', $brandA), [
            'logo' => UploadedFile::fake()->image('mitra-a.png'),
        ], ['Accept' => 'application/json'])->assertOk()->assertJsonPath('data.custom', true)->json('data.url');
        $this->get($url)->assertOk()->assertHeader('Content-Type', 'image/png');

        $departments = collect($this->actingAs($admin)->getJson($index)->json('departments'))->keyBy('id');
        $this->assertTrue($departments[$brandA->id]['partner_logo']['custom']);
        $this->assertFalse($departments[$brandB->id]['partner_logo']['custom']);
        $this->assertStringStartsWith(Storage::disk('local')->path('document-logos'), DocumentLogo::partnerPdfPath($brandA->id));
        $this->assertSame(public_path('brand/kotagede-jewellery.png'), DocumentLogo::partnerPdfPath($brandB->id));
        $this->assertSame(public_path('brand/kotagede-jewellery.png'), DocumentLogo::partnerPdfPath(null));

        // Logo mitra pusat yang diganti tetap menjadi cadangan brand tanpa logo khusus.
        $this->actingAs($admin)->post(route('api.lks.admin.document-logos.store', 'partner'), [
            'logo' => UploadedFile::fake()->image('mitra-pusat.png'),
        ], ['Accept' => 'application/json'])->assertOk();
        $this->assertSame(DocumentLogo::pdfPath('partner'), DocumentLogo::partnerPdfPath($brandB->id));
        $this->assertNotSame(DocumentLogo::pdfPath('partner'), DocumentLogo::partnerPdfPath($brandA->id));
    }

    public function test_following_central_again_removes_the_brand_file_and_is_audited(): void
    {
        $admin = $this->userWithRole('admin');
        $brand = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $store = route('api.lks.admin.departments.partner-logo.store', $brand);

        $this->actingAs($admin)->post($store, ['logo' => UploadedFile::fake()->image('a.png')], ['Accept' => 'application/json'])->assertOk();
        $url = $this->actingAs($admin)->post($store, ['logo' => UploadedFile::fake()->image('b.png')], ['Accept' => 'application/json'])->json('data.url');
        $this->assertCount(1, Storage::disk('local')->allFiles('document-logos'));

        $this->actingAs($admin)->deleteJson(route('api.lks.admin.departments.partner-logo.destroy', $brand))
            ->assertOk()->assertJsonPath('data.custom', false);
        $this->get($url)->assertNotFound();
        $this->assertCount(0, Storage::disk('local')->allFiles('document-logos'));
        $this->assertNull($brand->refresh()->partner_logo_path);
        $this->assertSame(['department.partner_logo_updated', 'department.partner_logo_updated', 'department.partner_logo_removed'],
            AuditLog::query()->where('auditable_id', $brand->id)->orderBy('created_at')->orderBy('id')->pluck('event')->all());
    }

    public function test_only_admin_can_manage_a_brand_partner_logo_with_the_same_file_rules(): void
    {
        $admin = $this->userWithRole('admin');
        $mentee = $this->userWithRole('santri');
        $brand = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $store = route('api.lks.admin.departments.partner-logo.store', $brand);

        $this->actingAs($mentee)->post($store, ['logo' => UploadedFile::fake()->image('a.png')], ['Accept' => 'application/json'])->assertForbidden();
        $this->actingAs($mentee)->deleteJson(route('api.lks.admin.departments.partner-logo.destroy', $brand))->assertForbidden();
        $this->actingAs($mentee)->getJson(route('api.lks.admin.departments.partner-logo.show', $brand))->assertForbidden();
        $svg = UploadedFile::fake()->createWithContent('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');
        $this->actingAs($admin)->post($store, ['logo' => $svg], ['Accept' => 'application/json'])->assertUnprocessable()->assertJsonValidationErrors('logo');
        $this->actingAs($admin)->post($store, ['logo' => UploadedFile::fake()->image('lebar.png', 3001, 10)], ['Accept' => 'application/json'])->assertUnprocessable();

        $this->assertNull($brand->refresh()->partner_logo_path);
    }

    public function test_individual_pdf_uses_each_brand_partner_logo_or_the_central_fallback(): void
    {
        $admin = $this->userWithRole('admin');
        $menteeA = $this->userWithRole('santri');
        $menteeB = $this->userWithRole('santri');
        $brandA = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $brandB = Department::query()->create(['code' => 'BRAND_B', 'name' => 'Brand B']);
        $period = $this->exportablePeriod($admin, $menteeA, $brandA);
        $this->addParticipant($period, $menteeB, $brandB);
        $this->actingAs($admin)->post(route('api.lks.admin.departments.partner-logo.store', $brandA), [
            'logo' => UploadedFile::fake()->image('mitra-a.png'),
        ], ['Accept' => 'application/json'])->assertOk();
        $captured = [];
        View::composer('pdf.lks-individual', function ($view) use (&$captured): void {
            $captured = $view->getData();
        });

        $this->actingAs($menteeA)->get(route('api.lks.exports.personal', $period))->assertOk();
        $this->assertSame(DocumentLogo::partnerPdfPath($brandA->id), $captured['kotagedeJewelleryLogoPath']);
        $this->assertStringStartsWith(Storage::disk('local')->path('document-logos'), $captured['kotagedeJewelleryLogoPath']);
        $this->assertStringContainsString('src="'.$captured['kotagedeJewelleryLogoPath'].'"', view('pdf.lks-individual', $captured)->render());

        $this->actingAs($menteeB)->get(route('api.lks.exports.personal', $period))->assertOk();
        $this->assertSame(public_path('brand/kotagede-jewellery.png'), $captured['kotagedeJewelleryLogoPath']);
    }

    public function test_deleting_a_brand_also_removes_its_partner_logo_file(): void
    {
        $admin = $this->userWithRole('admin');
        $brand = Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $this->actingAs($admin)->post(route('api.lks.admin.departments.partner-logo.store', $brand), [
            'logo' => UploadedFile::fake()->image('mitra.png'),
        ], ['Accept' => 'application/json'])->assertOk();

        $this->actingAs($admin)->deleteJson(route('api.lks.admin.departments.destroy', $brand))->assertNoContent();

        $this->assertCount(0, Storage::disk('local')->allFiles('document-logos'));
    }

    private function exportablePeriod(User $admin, User $mentee, ?Department $department = null): LksPeriod
    {
        $department ??= Department::query()->create(['code' => 'BRAND_A', 'name' => 'Brand A']);
        $period = LksPeriod::query()->create([
            'name' => 'Uji Logo', 'start_date' => '2026-11-01', 'end_date' => '2026-11-30',
            'status' => 'active', 'final_passing_threshold' => 85, 'created_by' => $admin->id,
        ]);
        PeriodActivity::query()->create([
            'period_id' => $period->id, 'activity_code_snapshot' => 'ACT1', 'activity_name_snapshot' => 'Aktivitas 1',
            'target_count' => 1, 'minimum_target_count' => 1, 'weight' => 1, 'is_active' => true, 'sort_order' => 1,
        ]);
        PeriodParticipantSnapshot::query()->create([
            'period_id' => $period->id, 'user_id' => $mentee->id, 'participant_name_snapshot' => $mentee->name,
            'gender_snapshot' => 'ikhwan', 'level_snapshot' => 'staff', 'category_snapshot' => 'regular',
            'department_id_snapshot' => $department->id, 'department_name_snapshot' => $department->name,
            'participation_start_date' => '2026-11-01',
        ]);

        return $period;
    }

    private function addParticipant(LksPeriod $period, User $mentee, Department $department): void
    {
        PeriodParticipantSnapshot::query()->create([
            'period_id' => $period->id, 'user_id' => $mentee->id, 'participant_name_snapshot' => $mentee->name,
            'gender_snapshot' => 'ikhwan', 'level_snapshot' => 'staff', 'category_snapshot' => 'regular',
            'department_id_snapshot' => $department->id, 'department_name_snapshot' => $department->name,
            'participation_start_date' => '2026-11-01',
        ]);
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::query()->firstOrCreate(['code' => $role], ['name' => ucfirst($role)]));

        return $user;
    }
}
