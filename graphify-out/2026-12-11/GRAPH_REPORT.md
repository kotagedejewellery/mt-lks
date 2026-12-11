# Graph Report - lks-mantee  (2026-12-11)

## Corpus Check
- 211 files · ~131,933 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 30 file(s) not represented in the graph (top: (none) 18, .css 6, .example 2)

## Summary
- 1894 nodes · 4157 edges · 160 communities (85 shown, 75 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 42 edges (avg confidence: 0.9)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `b7e93a88`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- LksCoreTest
- frontend/app.js
- package.json
- PeriodMenstruationDispensation
- 4. Tabel master identitas dan organisasi
- Product Requirements Document
- DepartmentLogoTest
- Illuminate\Http\JsonResponse
- LksChecklist
- escapeHtml
- task
- spreadsheet-preview.browser.test.cjs
- spin
- leader-report.test.cjs
- multiselect
- Database Design — LKS Santri Karya
- openAdminFormModal
- applyDashboard
- Architecture System — LKS Santri Karya
- OrganizationController.php
- 2026-09-29T06-52-35Z__frontend-index-html.md
- Illuminate\Support\Facades\DB
- PeriodConfigurationController.php
- Panduan Admin Menyiapkan LKS
- Illuminate\Database\Schema\Blueprint
- 2026_11_06_000000_add_menstruation_dispensations_to_lks.php
- PeriodController.php
- personal-checklist-history.test.cjs
- AuditLog
- personal-checklist-dialog.browser.test.cjs
- LksExportController.php
- PasswordResetTest.php
- RecapController.php
- 2026_09_29_000001_create_lks_configuration_tables.php
- Illuminate\Support\Collection
- Controller
- settings-setup.test.cjs
- LksSpreadsheetWriter
- artisan
- applyViewerIdentity
- UniqueEmailAddress
- 2026_12_10_000000_add_logo_path_to_departments_table.php
- LksExportController
- scripts
- showToast
- TestCase.php
- PeriodActivity
- FortifyServiceProvider.php
- composer.json
- require-dev
- settings.php
- Illuminate\Foundation\Testing\RefreshDatabase
- require
- FortifyServiceProvider
- Panduan Kerja Proyek LKS Santri Karya
- LksScoreCalculator.php
- PasswordValidationRules
- PeriodSpreadsheetController.php
- Illuminate\Support\Facades\Schema
- Referensi Rumus LKS
- report-pdf-controls.test.cjs
- 2026_10_15_000000_add_magang_targets_to_lks_rules.php
- ⚡security.blade.php
- 2026_09_29_000000_create_lks_identity_and_organization_tables.php
- 2026_10_08_010000_add_recommendation_snapshot_to_period_participant_snapshots.php
- config
- personal-ledger.test.cjs
- 2025_08_14_170933_add_two_factor_columns_to_users_table.php
- Illuminate\Database\Eloquent\Concerns\HasUuids
- formatDate
- UserFactory.php
- PasswordResetTest
- Illuminate\Support\Str
- LksPeriod
- Tech Stack — LKS Santri Karya
- AppServiceProvider.php
- 2026_09_29_000002_create_lks_records_and_audit_tables.php
- Frontend Design — LKS Santri Karya
- Frontend Design — MT LKS
- TestCase
- psr-4
- laravel
- logging.php
- 2026_09_29_000003_apply_approved_lks_policy_schema.php
- ref_node_assert
- Closure
- EmailVerificationTest
- DocumentSignatory
- test-personal-history.sh
- Illuminate\Http\Request
- User
- Panduan Brevo untuk Email Reset Password
- Ekspor PDF LKS
- MenstruationDispensationController.php
- ⚡two-factor-setup-modal.blade.php
- console.php
- Illuminate\Database\Migrations\Migration
- ⚡profile.blade.php
- header.blade.php
- sidebar.blade.php
- card.blade.php
- simple.blade.php
- split.blade.php
- ⚡appearance.blade.php
- ⚡delete-user-form.blade.php
- ⚡recovery-codes.blade.php
- Dashboard reporting
- 2026_10_07_030000_add_staff_passing_threshold_to_lks_periods.php
- 2026_10_09_000000_add_must_change_password_to_users_table.php
- persistChecklist
- PeriodController
- 2026_10_15_000002_remove_legacy_signature_uploads.php
- 2026_12_02_000001_add_summary_verification_scope.php
- 2026_10_29_000001_add_target_proration_enabled_to_lks_periods_table.php
- DepartmentLogoController.php
- 2026_12_02_000002_add_weekly_target_capacity_to_lks_periods.php
- AuthenticationTest
- RecapController
- sidebar-nav.test.cjs
- bootstrap/app.php
- Logout.php

## God Nodes (most connected - your core abstractions)
1. `LksPeriod` - 115 edges
2. `User` - 114 edges
3. `LksCoreTest` - 113 edges
4. `PeriodParticipantSnapshot` - 96 edges
5. `PeriodActivity` - 76 edges
6. `escapeHtml()` - 55 edges
7. `TestCase` - 49 edges
8. `LksScoreCalculator` - 47 edges
9. `SantriProfile` - 45 edges
10. `Department` - 42 edges

## Surprising Connections (you probably didn't know these)
- `2. Prinsip arsitektur` --references--> `LksScoreCalculator`  [INFERRED]
  docs/Architecture System.md → backend/app/Services/LksScoreCalculator.php
- `4.4 Reporting` --references--> `LksScoreCalculator`  [INFERRED]
  docs/Architecture System.md → backend/app/Services/LksScoreCalculator.php
- `7. Rumus perhitungan` --references--> `LksScoreCalculator`  [INFERRED]
  docs/Database Design.md → backend/app/Services/LksScoreCalculator.php
- `Supporting Evidence` --references--> `todayIso()`  [INFERRED]
  .impeccable/critique/2026-09-29T06-52-35Z__frontend-index-html.md → frontend/app.js
- `1. Keputusan utama` --references--> `PrototypeDashboardController`  [INFERRED]
  docs/Tech Stack.md → backend/app/Http/Controllers/PrototypeDashboardController.php

## Import Cycles
- None detected.

## Communities (160 total, 75 thin omitted)

### Community 0 - "LksCoreTest"
Cohesion: 0.06
Nodes (6): Department, LksActivity, SantriProfile, Team, LksCoreTest, SantriProfileCategoryTest

### Community 1 - "frontend/app.js"
Cohesion: 0.05
Nodes (52): activePeriodActivities, adminAnnualDefaultRange, adminAnnualRange, adminAnnualYears, adminFormDialog, adminFormDialogContent, adminFormSnapshot(), adminListState (+44 more)

### Community 2 - "package.json"
Cohesion: 0.06
Nodes (30): dependencies, concurrently, @laravel/passkeys, laravel-vite-plugin, tailwindcss, @tailwindcss/vite, vite, vite-plus (+22 more)

### Community 3 - "PeriodMenstruationDispensation"
Cohesion: 0.14
Nodes (5): {closure#35}(), {closure#25}(), PeriodHolidaySnapshot, PeriodMenstruationDispensation, PersonalChecklistHistoryTest

### Community 4 - "4. Tabel master identitas dan organisasi"
Cohesion: 0.15
Nodes (8): 4.1 `users`, 4.2 `roles`, 4.3 `user_roles`, 4.4 `departments`, 4.6 `santri_profiles`, 4. Tabel master identitas dan organisasi, Illuminate\Database\Eloquent\Casts\Attribute, Illuminate\Database\Eloquent\Relations\BelongsToMany

### Community 5 - "Product Requirements Document"
Cohesion: 0.04
Nodes (44): 10. Halaman LKS individu, 11. Rekap, 12. Alur utama, 13. Functional requirements, 14. Business rules, 15. Halaman minimum, 16. Dashboard, 17. Non-functional requirements (+36 more)

### Community 8 - "LksChecklist"
Cohesion: 0.12
Nodes (12): ChecklistController, LksChecklist, ChecklistRecordingService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}() (+4 more)

### Community 9 - "escapeHtml"
Cohesion: 0.15
Nodes (37): dashboardSummaryData(), departmentFollowUpActivityNames(), departmentReportGroups(), escapeHtml(), initials(), lksCategory(), lksCategoryLabel(), openRecapDetail() (+29 more)

### Community 11 - "spreadsheet-preview.browser.test.cjs"
Cohesion: 0.11
Nodes (18): assert, browser, css, directory, fixture, fs, handler, handlerEnd (+10 more)

### Community 13 - "leader-report.test.cjs"
Cohesion: 0.09
Nodes (21): assert, context, fs, genderTrend, grid, html, leaders, missingLeader (+13 more)

### Community 15 - "Database Design — LKS Santri Karya"
Cohesion: 0.11
Nodes (18): 10. Kebijakan integritas dan penghapusan, 11. Keputusan kebijakan yang disetujui, 1. Tujuan desain, 2. ERD, 3. Aturan relasi dan snapshot, 5.1 `lks_periods`, 5.2 `lks_activities`, 5.3 `period_activities` (+10 more)

### Community 16 - "openAdminFormModal"
Cohesion: 0.12
Nodes (25): Visual foundation: Buku Mutaba'ah, activityAudience(), activityRuleLabel(), activityScheduleLabel(), adminOptions(), adminPanel(), audiencePicker(), formatDateTime() (+17 more)

### Community 17 - "applyDashboard"
Cohesion: 0.17
Nodes (16): applyDashboard(), canUsePersonalLks(), displayRole(), loadAdminAnnualHistory(), loadRecap(), renderLedgerHead(), renderPersonalRecap(), renderPersonalSummary() (+8 more)

### Community 18 - "Architecture System — LKS Santri Karya"
Cohesion: 0.09
Nodes (21): 10. Batas evolusi, 1. Ringkasan arsitektur, 2. Prinsip arsitektur, 3. Batas modul, 4.1 Identity & Access, 4.2 Organization, 4.3 LKS Domain, 4.4 Reporting (+13 more)

### Community 19 - "OrganizationController.php"
Cohesion: 0.05
Nodes (4): {closure#19}(), {closure#29}(), {closure#32}(), {closure#33}()

### Community 20 - "2026-09-29T06-52-35Z__frontend-index-html.md"
Cohesion: 0.29
Nodes (6): Design Health Score, Design Specificity Verdict, Persona Red Flags, Priority Issues, Proposed Direction, Supporting Evidence

### Community 21 - "Illuminate\Support\Facades\DB"
Cohesion: 0.12
Nodes (5): {closure#1}(), {closure#2}(), {closure#1}(), {closure#1}(), Illuminate\Support\Facades\DB

### Community 22 - "PeriodConfigurationController.php"
Cohesion: 0.08
Nodes (11): {closure#11}(), {closure#13}(), {closure#14}(), {closure#16}(), {closure#23}(), {closure#24}(), {closure#5}(), {closure#7}() (+3 more)

### Community 23 - "Panduan Admin Menyiapkan LKS"
Cohesion: 0.11
Nodes (18): 10. Uji siap pakai dari database bersih, 1. Buka Pengaturan, 2. Isi Struktur Organisasi, 3. Buat akun Santri Karya, 4. Atur Aktivitas LKS dan aturan default, 5. Isi Kalender Kerja, 6. Kelola Dokumen dan Tanda Tangan, 7. Buat dan lengkapi periode Draft (+10 more)

### Community 24 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.11
Nodes (16): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}() (+8 more)

### Community 25 - "2026_11_06_000000_add_menstruation_dispensations_to_lks.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 26 - "PeriodController.php"
Cohesion: 0.05
Nodes (8): {closure#10}(), {closure#11}(), {closure#19}(), ActivatePeriodRequest, AddPeriodParticipantRequest, StoreBulkChecklistRequest, StoreChecklistRequest, Illuminate\Foundation\Http\FormRequest

### Community 27 - "personal-checklist-history.test.cjs"
Cohesion: 0.09
Nodes (19): assert, beforeStart, context, controls, dateInput, dialog, fs, history (+11 more)

### Community 28 - "AuditLog"
Cohesion: 0.11
Nodes (14): {closure#38}(), {closure#40}(), AuditLog, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}() (+6 more)

### Community 29 - "personal-checklist-dialog.browser.test.cjs"
Cohesion: 0.11
Nodes (18): assert, browser, code, context, css, directory, fixture, fs (+10 more)

### Community 30 - "LksExportController.php"
Cohesion: 0.10
Nodes (8): {closure#10}(), {closure#14}(), {closure#4}(), BaconQrCode\Renderer\Image\SvgImageBackEnd, BaconQrCode\Renderer\ImageRenderer, BaconQrCode\Renderer\RendererStyle\RendererStyle, BaconQrCode\Writer, Barryvdh\DomPDF\Facade\Pdf

### Community 31 - "PasswordResetTest.php"
Cohesion: 0.11
Nodes (7): TwoFactorChallengeTest, Illuminate\Auth\Notifications\ResetPassword, Illuminate\Foundation\Http\Middleware\PreventRequestForgery, Illuminate\Support\Facades\Hash, Illuminate\Support\Facades\Notification, Laravel\Fortify\Features, Livewire\Livewire

### Community 32 - "RecapController.php"
Cohesion: 0.09
Nodes (4): {closure#10}(), {closure#20}(), {closure#3}(), {closure#7}()

### Community 33 - "2026_09_29_000001_create_lks_configuration_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 34 - "Illuminate\Support\Collection"
Cohesion: 0.13
Nodes (9): {closure#6}(), {closure#4}(), {closure#15}(), {closure#22}(), {closure#24}(), LksParticipantRanking, {closure#12}(), LksParticipantRankingTest (+1 more)

### Community 35 - "Controller"
Cohesion: 0.07
Nodes (11): Controller, AccountController, DashboardController, DocumentVerificationController, PeriodSpreadsheetController, PrototypeDashboardController, {closure#1}(), 1. Keputusan utama (+3 more)

### Community 36 - "settings-setup.test.cjs"
Cohesion: 0.20
Nodes (8): assert, context, empty, fs, setup, slice(), source, vm

### Community 37 - "LksSpreadsheetWriter"
Cohesion: 0.21
Nodes (6): LksSpreadsheetWriter, ExampleTest, LksSpreadsheetWriterTest, PHPUnit\Framework\TestCase, RuntimeException, ZipArchive

### Community 39 - "applyViewerIdentity"
Cohesion: 0.15
Nodes (26): apiError(), applyViewerIdentity(), canOpenView(), canView(), dashboardNotice(), finishInitialBoot(), hasConfiguredRole(), hidePageProgress() (+18 more)

### Community 40 - "UniqueEmailAddress"
Cohesion: 0.24
Nodes (3): ProfileValidationRules, UniqueEmailAddress, Illuminate\Contracts\Validation\ValidationRule

### Community 43 - "scripts"
Cohesion: 0.15
Nodes (13): scripts, ci:check, dev, lint, lint:check, post-autoload-dump, post-create-project-cmd, post-root-package-install (+5 more)

### Community 44 - "showToast"
Cohesion: 0.16
Nodes (22): accountPasswordField(), apiFormError(), confirmAction(), csvPercentageNumber(), downloadAdminAnnualStatement(), downloadCsv(), downloadHistoryStatement(), downloadPdfPreview() (+14 more)

### Community 46 - "PeriodActivity"
Cohesion: 0.12
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), PeriodActivity, Illuminate\Validation\ValidationException

### Community 47 - "FortifyServiceProvider.php"
Cohesion: 0.11
Nodes (17): GenericFailedPasswordResetLinkResponse, PeriodParticipantSnapshotPolicy, {closure#1}(), {closure#10}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}() (+9 more)

### Community 48 - "composer.json"
Cohesion: 0.17
Nodes (11): autoload-dev, psr-4, description, keywords, license, minimum-stability, name, prefer-stable (+3 more)

### Community 49 - "require-dev"
Cohesion: 0.17
Nodes (12): require-dev, fakerphp/faker, larastan/larastan, laravel/pail, laravel/pao, laravel/pint, laravel/sail, mockery/mockery (+4 more)

### Community 51 - "Illuminate\Foundation\Testing\RefreshDatabase"
Cohesion: 0.11
Nodes (6): PasswordConfirmationTest, RegistrationTest, DashboardTest, DatabaseSeederTest, ExampleTest, Illuminate\Foundation\Testing\RefreshDatabase

### Community 52 - "require"
Cohesion: 0.20
Nodes (10): require, barryvdh/laravel-dompdf, laravel/chisel, laravel/fortify, laravel/framework, laravel/tinker, livewire/blaze, livewire/flux (+2 more)

### Community 53 - "FortifyServiceProvider"
Cohesion: 0.24
Nodes (3): AppServiceProvider, FortifyServiceProvider, Illuminate\Support\ServiceProvider

### Community 54 - "Panduan Kerja Proyek LKS Santri Karya"
Cohesion: 0.18
Nodes (10): Aturan Docker, Detail guardrail implementasi, Keselamatan data, Panduan Kerja Proyek LKS Santri Karya, Performa, Prioritas ketika aturan bertentangan, Prosedur minimum, Skill dan alat tambahan (+2 more)

### Community 55 - "LksScoreCalculator.php"
Cohesion: 0.15
Nodes (3): {closure#2}(), {closure#6}(), {closure#7}()

### Community 56 - "PasswordValidationRules"
Cohesion: 0.24
Nodes (6): CreateNewUser, ResetUserPassword, PasswordValidationRules, Illuminate\Support\Facades\Validator, Laravel\Fortify\Contracts\CreatesNewUsers, Laravel\Fortify\Contracts\ResetsUserPasswords

### Community 58 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.11
Nodes (6): {closure#1}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#1}(), Illuminate\Support\Facades\Schema

### Community 59 - "Referensi Rumus LKS"
Cohesion: 0.20
Nodes (9): Aktivitas dan rumus matriks, Aturan tambahan sistem, Catatan validasi spreadsheet, Parameter aktivitas dan cakupan kelompok, Penerapan pada sistem, Referensi Rumus LKS, Rumus lembar kendali individu, Rumus rekap organisasi (+1 more)

### Community 60 - "report-pdf-controls.test.cjs"
Cohesion: 0.12
Nodes (15): assert, container, context, department, elements, empty, fs, html (+7 more)

### Community 61 - "2026_10_15_000000_add_magang_targets_to_lks_rules.php"
Cohesion: 0.29
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}()

### Community 62 - "⚡security.blade.php"
Cohesion: 0.25
Nodes (7): pages, partials.settings-heading, closeDeleteModal, confirmDelete({{ $passkey[, deletePasskey, disable, $dispatch(

### Community 63 - "2026_09_29_000000_create_lks_identity_and_organization_tables.php"
Cohesion: 0.25
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 65 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 66 - "personal-ledger.test.cjs"
Cohesion: 0.13
Nodes (13): assert, cells, context, days, exempt, fs, head, notExempt (+5 more)

### Community 68 - "Illuminate\Database\Eloquent\Concerns\HasUuids"
Cohesion: 0.08
Nodes (8): {closure#1}(), Role, 4.5 `teams`, Illuminate\Database\Eloquent\Concerns\HasUuids, Illuminate\Database\Eloquent\Model, Illuminate\Database\Eloquent\Relations\BelongsTo, Illuminate\Database\Eloquent\Relations\HasMany, self

### Community 69 - "formatDate"
Cohesion: 0.15
Nodes (20): bulkChecklistMonths(), dateInputValue(), employmentCategoryForDate(), formatDate(), ledgerDays(), ledgerDispensedDates(), loadChecklistCorrectionContext(), loadPersonalChecklistHistory() (+12 more)

### Community 70 - "UserFactory.php"
Cohesion: 0.31
Nodes (3): UserFactory, Illuminate\Database\Eloquent\Factories\Factory, static

### Community 72 - "Illuminate\Support\Str"
Cohesion: 0.12
Nodes (8): {closure#1}(), {closure#2}(), {closure#3}(), DatabaseSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Seeder, Illuminate\Support\Str, Pdo\Mysql

### Community 73 - "LksPeriod"
Cohesion: 0.12
Nodes (6): LksPeriod, PeriodParticipantSnapshot, {closure#11}(), LksScoreCalculator, PeriodActivationService, EffectiveActivityTargetTest

### Community 74 - "Tech Stack — LKS Santri Karya"
Cohesion: 0.15
Nodes (12): 2. Mengapa stack ini, 4. Standar engineering, 5. Lingkungan lokal, 6. Deployment awal, 7. Batas evolusi, Backend, CSS kustom + grafik HTML, Frontend dan UX (+4 more)

### Community 75 - "AppServiceProvider.php"
Cohesion: 0.24
Nodes (7): ActiveUserProvider, {closure#1}(), {closure#2}(), Carbon\CarbonImmutable, Illuminate\Auth\EloquentUserProvider, Illuminate\Support\Facades\Date, Illuminate\Validation\Rules\Password

### Community 76 - "2026_09_29_000002_create_lks_records_and_audit_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 77 - "Frontend Design — LKS Santri Karya"
Cohesion: 0.33
Nodes (5): App shell and navigation, Direction contract, Frontend Design — LKS Santri Karya, Responsive and state rules, Screen inventory

### Community 78 - "Frontend Design — MT LKS"
Cohesion: 0.33
Nodes (5): App shell and navigation, Direction contract, Frontend Design — MT LKS, Responsive and state rules, Screen inventory

### Community 79 - "TestCase"
Cohesion: 0.07
Nodes (12): LksDocumentVerification, LksSummaryVerification, PeriodSpreadsheetTest, ScopedPeriodPdfTest, {closure#1}(), SummaryVerificationTest, TestCase, IndividualPdfTemplateTest (+4 more)

### Community 80 - "psr-4"
Cohesion: 0.40
Nodes (5): autoload, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 81 - "laravel"
Cohesion: 0.40
Nodes (5): extra, laravel, post-create-project, dont-discover, installer

### Community 82 - "logging.php"
Cohesion: 0.40
Nodes (4): Monolog\Handler\NullHandler, Monolog\Handler\StreamHandler, Monolog\Handler\SyslogUdpHandler, Monolog\Processor\PsrLogMessageProcessor

### Community 83 - "2026_09_29_000003_apply_approved_lks_policy_schema.php"
Cohesion: 0.29
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}()

### Community 84 - "ref_node_assert"
Cohesion: 0.29
Nodes (6): assert, fs, path, ref_node_assert, ref_node_fs, ref_node_path

### Community 85 - "Closure"
Cohesion: 0.19
Nodes (7): EnsurePasswordChanged, EnsureUserIsActive, ThrottlePasswordResetRequests, Closure, Illuminate\Support\Facades\Auth, Illuminate\Support\Facades\RateLimiter, Symfony\Component\HttpFoundation\Response

### Community 86 - "EmailVerificationTest"
Cohesion: 0.18
Nodes (4): EmailVerificationTest, Illuminate\Auth\Events\Verified, Illuminate\Support\Facades\Event, Illuminate\Support\Facades\URL

### Community 87 - "DocumentSignatory"
Cohesion: 0.32
Nodes (5): {closure#1}(), {closure#2}(), DocumentSignatoryController, DocumentSignatory, {closure#6}()

### Community 90 - "User"
Cohesion: 0.08
Nodes (14): User, LksPeriodPolicy, ProfileUpdateTest, SecurityTest, Illuminate\Database\Eloquent\Attributes\Fillable, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Database\Eloquent\Builder, Illuminate\Database\Eloquent\Factories\HasFactory (+6 more)

### Community 91 - "Panduan Brevo untuk Email Reset Password"
Cohesion: 0.40
Nodes (4): Konfigurasi production, Panduan Brevo untuk Email Reset Password, Persiapan di Brevo, Terapkan dan verifikasi

### Community 92 - "Ekspor PDF LKS"
Cohesion: 0.40
Nodes (4): Akses dan preview, Dokumen dan verifikasi QR, Ekspor PDF LKS, Rekomendasi otomatis

### Community 93 - "MenstruationDispensationController.php"
Cohesion: 0.25
Nodes (3): {closure#1}(), {closure#2}(), MenstruationDispensationController

### Community 94 - "⚡two-factor-setup-modal.blade.php"
Cohesion: 0.50
Nodes (3): confirmTwoFactor, resetVerification, showVerificationIfNecessary

### Community 96 - "Illuminate\Database\Migrations\Migration"
Cohesion: 0.12
Nodes (4): {closure#1}(), {closure#2}(), {closure#1}(), Illuminate\Database\Migrations\Migration

### Community 106 - "Dashboard reporting"
Cohesion: 0.33
Nodes (5): Authentication, Dashboard reporting, MT LKS terminology, Rincian target capaian, Typography and product identity

### Community 148 - "persistChecklist"
Cohesion: 0.25
Nodes (11): checkIcon(), checklistSaveErrorKey(), persistChecklist(), recordingUnavailableLabel(), recordingUnavailableReason(), renderFullCheck(), renderLedgerPast(), renderQuickCheck() (+3 more)

### Community 158 - "sidebar-nav.test.cjs"
Cohesion: 0.20
Nodes (9): assert, context, fs, period, slice(), source, summary, vm (+1 more)

### Community 160 - "bootstrap/app.php"
Cohesion: 0.32
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware

### Community 161 - "Logout.php"
Cohesion: 0.47
Nodes (4): Logout, Illuminate\Http\RedirectResponse, Illuminate\Support\Facades\Session, Livewire\Features\SupportRedirects\Redirector

## Knowledge Gaps
- **376 isolated node(s):** `$schema`, `name`, `type`, `description`, `keywords` (+371 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 788 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **75 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `LksPeriod` connect `LksPeriod` to `LksCoreTest`, `PeriodMenstruationDispensation`, `DepartmentLogoTest`, `Illuminate\Http\JsonResponse`, `LksChecklist`, `PeriodController`, `PeriodConfigurationController.php`, `PeriodController.php`, `AuditLog`, `LksExportController.php`, `RecapController.php`, `Illuminate\Support\Collection`, `Controller`, `LksExportController`, `PeriodActivity`, `LksScoreCalculator.php`, `PeriodSpreadsheetController.php`, `Illuminate\Database\Eloquent\Concerns\HasUuids`, `TestCase`, `User`, `MenstruationDispensationController.php`?**
  _High betweenness centrality (0.060) - this node is a cross-community bridge._
- **Why does `LksScoreCalculator` connect `LksPeriod` to `RecapController.php`, `Illuminate\Support\Collection`, `Controller`, `LksExportController`, `TestCase`, `Database Design — LKS Santri Karya`, `Architecture System — LKS Santri Karya`, `PeriodController`, `LksScoreCalculator.php`, `PeriodSpreadsheetController.php`, `PeriodController.php`, `RecapController`, `LksExportController.php`?**
  _High betweenness centrality (0.057) - this node is a cross-community bridge._
- **Why does `User` connect `User` to `LksCoreTest`, `PeriodMenstruationDispensation`, `4. Tabel master identitas dan organisasi`, `DepartmentLogoTest`, `LksChecklist`, `OrganizationController.php`, `AuthenticationTest`, `AuditLog`, `PasswordResetTest.php`, `Controller`, `UniqueEmailAddress`, `FortifyServiceProvider.php`, `Illuminate\Foundation\Testing\RefreshDatabase`, `PasswordValidationRules`, `Illuminate\Database\Eloquent\Concerns\HasUuids`, `UserFactory.php`, `PasswordResetTest`, `LksPeriod`, `TestCase`, `EmailVerificationTest`, `Illuminate\Http\Request`?**
  _High betweenness centrality (0.055) - this node is a cross-community bridge._
- **What connects `$schema`, `name`, `type` to the rest of the system?**
  _376 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `LksCoreTest` be split into smaller, more focused modules?**
  _Cohesion score 0.0625 - nodes in this community are weakly interconnected._
- **Should `frontend/app.js` be split into smaller, more focused modules?**
  _Cohesion score 0.046753246753246755 - nodes in this community are weakly interconnected._
- **Should `package.json` be split into smaller, more focused modules?**
  _Cohesion score 0.06439393939393939 - nodes in this community are weakly interconnected._