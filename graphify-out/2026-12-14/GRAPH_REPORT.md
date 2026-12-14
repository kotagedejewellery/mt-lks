# Graph Report - lks-mantee  (2026-12-14)

## Corpus Check
- 211 files · ~133,150 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 30 file(s) not represented in the graph (top: (none) 18, .css 6, .example 2)

## Summary
- 1901 nodes · 4173 edges · 162 communities (83 shown, 79 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 43 edges (avg confidence: 0.9)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `d4345cb5`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- LksCoreTest
- frontend/app.js
- package.json
- LksScoreCalculator.php
- 4. Tabel master identitas dan organisasi
- Product Requirements Document
- DepartmentLogoTest
- Illuminate\Http\JsonResponse
- Illuminate\Support\Carbon
- escapeHtml
- task
- spreadsheet-preview.browser.test.cjs
- spin
- leader-report.test.cjs
- multiselect
- Database Design — LKS Santri Karya
- PeriodActivationService
- User.php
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
- PeriodActivity
- Illuminate\Support\Collection
- Controller
- settings-setup.test.cjs
- Tech Stack — LKS Santri Karya
- artisan
- applyViewerIdentity
- updateBulkChecklistSelection
- 2026_12_10_000000_add_logo_path_to_departments_table.php
- LksExportController
- scripts
- loadRecap
- Illuminate\Database\Eloquent\Relations\HasMany
- FortifyServiceProvider
- FortifyServiceProvider.php
- composer.json
- require-dev
- web.php
- Illuminate\Foundation\Testing\RefreshDatabase
- require
- AppServiceProvider.php
- Panduan Kerja Proyek LKS Santri Karya
- UniqueEmailAddress
- PasswordValidationRules
- PeriodSpreadsheetController.php
- Illuminate\Support\Facades\Schema
- Referensi Rumus LKS
- report-pdf-controls.test.cjs
- 2026_10_15_000000_add_magang_targets_to_lks_rules.php
- ⚡security.blade.php
- ProfileUpdateTest
- 2026_10_08_010000_add_recommendation_snapshot_to_period_participant_snapshots.php
- config
- personal-ledger.test.cjs
- 2025_08_14_170933_add_two_factor_columns_to_users_table.php
- Illuminate\Database\Eloquent\Concerns\HasUuids
- applyDashboard
- UserFactory.php
- PasswordResetTest
- Illuminate\Support\Str
- LksPeriod
- 2026_09_29_000000_create_lks_identity_and_organization_tables.php
- SecurityTest
- 2026_09_29_000002_create_lks_records_and_audit_tables.php
- Frontend Design — LKS Santri Karya
- Frontend Design — MT LKS
- TestCase
- psr-4
- laravel
- logging.php
- 2026_09_29_000003_apply_approved_lks_policy_schema.php
- ref_node_assert
- bootstrap/app.php
- GenericFailedPasswordResetLinkResponse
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
- 2026_09_29_000001_create_lks_configuration_tables.php
- persistChecklist
- PeriodController
- TestCase.php
- 2026_10_09_000000_add_must_change_password_to_users_table.php
- 2026_10_15_000002_remove_legacy_signature_uploads.php
- DepartmentLogoController.php
- 2026_12_02_000001_add_summary_verification_scope.php
- 2026_10_29_000001_add_target_proration_enabled_to_lks_periods_table.php
- 2026_12_02_000002_add_weekly_target_capacity_to_lks_periods.php
- .reportRow
- sidebar-nav.test.cjs
- .syncActivePeriodParticipantsToTeamLeader
- LksParticipantRankingTest.php

## God Nodes (most connected - your core abstractions)
1. `LksPeriod` - 115 edges
2. `User` - 114 edges
3. `LksCoreTest` - 113 edges
4. `PeriodParticipantSnapshot` - 96 edges
5. `PeriodActivity` - 76 edges
6. `escapeHtml()` - 56 edges
7. `TestCase` - 49 edges
8. `LksScoreCalculator` - 47 edges
9. `SantriProfile` - 45 edges
10. `Department` - 43 edges

## Surprising Connections (you probably didn't know these)
- `2. Prinsip arsitektur` --references--> `LksScoreCalculator`  [INFERRED]
  docs/Architecture System.md → backend/app/Services/LksScoreCalculator.php
- `4.4 Reporting` --references--> `LksScoreCalculator`  [INFERRED]
  docs/Architecture System.md → backend/app/Services/LksScoreCalculator.php
- `7. Rumus perhitungan` --references--> `LksScoreCalculator`  [INFERRED]
  docs/Database Design.md → backend/app/Services/LksScoreCalculator.php
- `Supporting Evidence` --references--> `todayIso()`  [INFERRED]
  .impeccable/critique/2026-09-29T06-52-35Z__frontend-index-html.md → frontend/app.js
- `3. Paket dan kemampuan platform` --references--> `PeriodSpreadsheetController`  [INFERRED]
  docs/Tech Stack.md → backend/app/Http/Controllers/Lks/PeriodSpreadsheetController.php

## Import Cycles
- None detected.

## Communities (162 total, 79 thin omitted)

### Community 0 - "LksCoreTest"
Cohesion: 0.06
Nodes (6): Department, LksActivity, SantriProfile, Team, LksCoreTest, SantriProfileCategoryTest

### Community 1 - "frontend/app.js"
Cohesion: 0.04
Nodes (69): Visual foundation: Buku Mutaba'ah, activePeriodActivities, activityAudience(), activityRuleLabel(), activityScheduleLabel(), adminAnnualDefaultRange, adminAnnualRange, adminAnnualYears (+61 more)

### Community 2 - "package.json"
Cohesion: 0.06
Nodes (30): dependencies, concurrently, @laravel/passkeys, laravel-vite-plugin, tailwindcss, @tailwindcss/vite, vite, vite-plus (+22 more)

### Community 4 - "4. Tabel master identitas dan organisasi"
Cohesion: 0.15
Nodes (8): 4.1 `users`, 4.2 `roles`, 4.3 `user_roles`, 4.4 `departments`, 4.6 `santri_profiles`, 4. Tabel master identitas dan organisasi, Illuminate\Database\Eloquent\Casts\Attribute, Illuminate\Database\Eloquent\Relations\BelongsToMany

### Community 5 - "Product Requirements Document"
Cohesion: 0.04
Nodes (44): 10. Halaman LKS individu, 11. Rekap, 12. Alur utama, 13. Functional requirements, 14. Business rules, 15. Halaman minimum, 16. Dashboard, 17. Non-functional requirements (+36 more)

### Community 8 - "Illuminate\Support\Carbon"
Cohesion: 0.10
Nodes (12): ChecklistRecordingService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+4 more)

### Community 9 - "escapeHtml"
Cohesion: 0.11
Nodes (46): canUsePersonalLks(), dashboardSummaryData(), departmentFollowUpActivityNames(), departmentReportGroups(), escapeHtml(), initials(), lksCategory(), lksCategoryLabel() (+38 more)

### Community 11 - "spreadsheet-preview.browser.test.cjs"
Cohesion: 0.11
Nodes (18): assert, browser, css, directory, fixture, fs, handler, handlerEnd (+10 more)

### Community 13 - "leader-report.test.cjs"
Cohesion: 0.09
Nodes (21): assert, context, fs, genderTrend, grid, html, leaders, missingLeader (+13 more)

### Community 15 - "Database Design — LKS Santri Karya"
Cohesion: 0.11
Nodes (18): 10. Kebijakan integritas dan penghapusan, 11. Keputusan kebijakan yang disetujui, 1. Tujuan desain, 2. ERD, 3. Aturan relasi dan snapshot, 5.1 `lks_periods`, 5.2 `lks_activities`, 5.3 `period_activities` (+10 more)

### Community 17 - "User.php"
Cohesion: 0.14
Nodes (10): Illuminate\Database\Eloquent\Attributes\Fillable, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Database\Eloquent\Builder, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Database\Eloquent\Relations\HasOne, Illuminate\Foundation\Auth\User, Illuminate\Notifications\Notifiable, Laravel\Fortify\Contracts\PasskeyUser (+2 more)

### Community 18 - "Architecture System — LKS Santri Karya"
Cohesion: 0.09
Nodes (21): 10. Batas evolusi, 1. Ringkasan arsitektur, 2. Prinsip arsitektur, 3. Batas modul, 4.1 Identity & Access, 4.2 Organization, 4.3 LKS Domain, 4.4 Reporting (+13 more)

### Community 19 - "OrganizationController.php"
Cohesion: 0.05
Nodes (3): {closure#19}(), {closure#32}(), {closure#33}()

### Community 20 - "2026-09-29T06-52-35Z__frontend-index-html.md"
Cohesion: 0.29
Nodes (6): Design Health Score, Design Specificity Verdict, Persona Red Flags, Priority Issues, Proposed Direction, Supporting Evidence

### Community 21 - "Illuminate\Support\Facades\DB"
Cohesion: 0.12
Nodes (5): {closure#1}(), {closure#2}(), {closure#1}(), {closure#1}(), Illuminate\Support\Facades\DB

### Community 22 - "PeriodConfigurationController.php"
Cohesion: 0.08
Nodes (10): {closure#11}(), {closure#13}(), {closure#14}(), {closure#16}(), {closure#23}(), {closure#5}(), {closure#7}(), {closure#8}() (+2 more)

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
Nodes (14): {closure#38}(), {closure#40}(), {closure#24}(), AuditLog, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}() (+6 more)

### Community 29 - "personal-checklist-dialog.browser.test.cjs"
Cohesion: 0.11
Nodes (18): assert, browser, code, context, css, directory, fixture, fs (+10 more)

### Community 30 - "LksExportController.php"
Cohesion: 0.11
Nodes (6): {closure#14}(), BaconQrCode\Renderer\Image\SvgImageBackEnd, BaconQrCode\Renderer\ImageRenderer, BaconQrCode\Renderer\RendererStyle\RendererStyle, BaconQrCode\Writer, Barryvdh\DomPDF\Facade\Pdf

### Community 31 - "PasswordResetTest.php"
Cohesion: 0.10
Nodes (8): TwoFactorChallengeTest, Illuminate\Auth\Events\Verified, Illuminate\Auth\Notifications\ResetPassword, Illuminate\Foundation\Http\Middleware\PreventRequestForgery, Illuminate\Support\Facades\Event, Illuminate\Support\Facades\Notification, Illuminate\Support\Facades\URL, Laravel\Fortify\Features

### Community 32 - "RecapController.php"
Cohesion: 0.09
Nodes (4): {closure#10}(), {closure#20}(), {closure#3}(), {closure#7}()

### Community 33 - "PeriodActivity"
Cohesion: 0.11
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), PeriodActivity, PeriodActivityRuleTest

### Community 34 - "Illuminate\Support\Collection"
Cohesion: 0.20
Nodes (7): {closure#6}(), {closure#8}(), {closure#15}(), {closure#22}(), {closure#24}(), {closure#12}(), Illuminate\Support\Collection

### Community 35 - "Controller"
Cohesion: 0.14
Nodes (6): Controller, DocumentVerificationController, PrototypeDashboardController, 1. Keputusan utama, Illuminate\Http\Response, Illuminate\Support\Facades\File

### Community 36 - "settings-setup.test.cjs"
Cohesion: 0.17
Nodes (10): assert, context, empty, filtered, fs, query, setup, slice() (+2 more)

### Community 37 - "Tech Stack — LKS Santri Karya"
Cohesion: 0.09
Nodes (19): LksSpreadsheetWriter, ExampleTest, LksSpreadsheetWriterTest, 2. Mengapa stack ini, 3. Paket dan kemampuan platform, 4. Standar engineering, 5. Lingkungan lokal, 6. Deployment awal (+11 more)

### Community 39 - "applyViewerIdentity"
Cohesion: 0.25
Nodes (14): applyViewerIdentity(), canOpenView(), canView(), hasConfiguredRole(), navTargetView(), openLocationView(), openView(), refreshPageTitle() (+6 more)

### Community 40 - "updateBulkChecklistSelection"
Cohesion: 0.33
Nodes (7): markBulkChecklistInvalidDates(), renderBulkChecklistCalendar(), selectedBulkDates(), setAllBulkChecklistDates(), showBulkChecklistMonth(), syncBulkChecklistSelections(), updateBulkChecklistSelection()

### Community 43 - "scripts"
Cohesion: 0.15
Nodes (13): scripts, ci:check, dev, lint, lint:check, post-autoload-dump, post-create-project-cmd, post-root-package-install (+5 more)

### Community 44 - "loadRecap"
Cohesion: 0.10
Nodes (42): accountPasswordField(), apiError(), apiFormError(), clearPdfPreview(), confirmAction(), csvPercentageNumber(), dashboardNotice(), displayRole() (+34 more)

### Community 46 - "FortifyServiceProvider"
Cohesion: 0.24
Nodes (3): AppServiceProvider, FortifyServiceProvider, Illuminate\Support\ServiceProvider

### Community 47 - "FortifyServiceProvider.php"
Cohesion: 0.19
Nodes (13): {closure#1}(), {closure#10}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+5 more)

### Community 48 - "composer.json"
Cohesion: 0.17
Nodes (11): autoload-dev, psr-4, description, keywords, license, minimum-stability, name, prefer-stable (+3 more)

### Community 49 - "require-dev"
Cohesion: 0.17
Nodes (12): require-dev, fakerphp/faker, larastan/larastan, laravel/pail, laravel/pao, laravel/pint, laravel/sail, mockery/mockery (+4 more)

### Community 50 - "web.php"
Cohesion: 0.12
Nodes (4): ChecklistController, DashboardController, {closure#1}(), Illuminate\Support\Facades\Route

### Community 51 - "Illuminate\Foundation\Testing\RefreshDatabase"
Cohesion: 0.11
Nodes (6): PasswordConfirmationTest, RegistrationTest, DashboardTest, DatabaseSeederTest, ExampleTest, Illuminate\Foundation\Testing\RefreshDatabase

### Community 52 - "require"
Cohesion: 0.20
Nodes (10): require, barryvdh/laravel-dompdf, laravel/chisel, laravel/fortify, laravel/framework, laravel/tinker, livewire/blaze, livewire/flux (+2 more)

### Community 53 - "AppServiceProvider.php"
Cohesion: 0.13
Nodes (12): ActiveUserProvider, Logout, {closure#1}(), {closure#2}(), Carbon\CarbonImmutable, Illuminate\Auth\EloquentUserProvider, Illuminate\Http\RedirectResponse, Illuminate\Support\Facades\Auth (+4 more)

### Community 54 - "Panduan Kerja Proyek LKS Santri Karya"
Cohesion: 0.18
Nodes (10): Aturan Docker, Detail guardrail implementasi, Keselamatan data, Panduan Kerja Proyek LKS Santri Karya, Performa, Prioritas ketika aturan bertentangan, Prosedur minimum, Skill dan alat tambahan (+2 more)

### Community 55 - "UniqueEmailAddress"
Cohesion: 0.27
Nodes (3): ProfileValidationRules, UniqueEmailAddress, Illuminate\Contracts\Validation\ValidationRule

### Community 56 - "PasswordValidationRules"
Cohesion: 0.24
Nodes (6): CreateNewUser, ResetUserPassword, PasswordValidationRules, Illuminate\Support\Facades\Validator, Laravel\Fortify\Contracts\CreatesNewUsers, Laravel\Fortify\Contracts\ResetsUserPasswords

### Community 57 - "PeriodSpreadsheetController.php"
Cohesion: 0.12
Nodes (4): {closure#4}(), PeriodSpreadsheetController, RecapController, LksParticipantRanking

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

### Community 65 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 66 - "personal-ledger.test.cjs"
Cohesion: 0.13
Nodes (13): assert, cells, context, days, exempt, fs, head, notExempt (+5 more)

### Community 68 - "Illuminate\Database\Eloquent\Concerns\HasUuids"
Cohesion: 0.07
Nodes (11): {closure#35}(), {closure#25}(), LksChecklist, PeriodHolidaySnapshot, {closure#1}(), PeriodMenstruationDispensation, Role, Illuminate\Database\Eloquent\Concerns\HasUuids (+3 more)

### Community 69 - "applyDashboard"
Cohesion: 0.14
Nodes (24): applyDashboard(), bulkChecklistMonths(), dateInputValue(), formatDate(), ledgerDays(), ledgerDispensedDates(), loadChecklistCorrectionContext(), localDateValue() (+16 more)

### Community 70 - "UserFactory.php"
Cohesion: 0.27
Nodes (4): UserFactory, Illuminate\Database\Eloquent\Factories\Factory, Illuminate\Support\Facades\Hash, static

### Community 72 - "Illuminate\Support\Str"
Cohesion: 0.12
Nodes (8): {closure#1}(), {closure#2}(), {closure#3}(), DatabaseSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Seeder, Illuminate\Support\Str, Pdo\Mysql

### Community 73 - "LksPeriod"
Cohesion: 0.14
Nodes (7): LksPeriod, PeriodParticipantSnapshot, {closure#11}(), {closure#2}(), LksScoreCalculator, PersonalChecklistHistoryTest, EffectiveActivityTargetTest

### Community 74 - "2026_09_29_000000_create_lks_identity_and_organization_tables.php"
Cohesion: 0.25
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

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
Nodes (11): LksDocumentVerification, LksSummaryVerification, PeriodSpreadsheetTest, ScopedPeriodPdfTest, {closure#1}(), SummaryVerificationTest, TestCase, IndividualPdfTemplateTest (+3 more)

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

### Community 85 - "bootstrap/app.php"
Cohesion: 0.13
Nodes (12): EnsurePasswordChanged, EnsureUserIsActive, ThrottlePasswordResetRequests, {closure#1}(), {closure#2}(), {closure#3}(), Closure, Illuminate\Foundation\Application (+4 more)

### Community 86 - "GenericFailedPasswordResetLinkResponse"
Cohesion: 0.40
Nodes (3): GenericFailedPasswordResetLinkResponse, Illuminate\Support\Facades\Password, Laravel\Fortify\Contracts\FailedPasswordResetLinkRequestResponse

### Community 87 - "DocumentSignatory"
Cohesion: 0.28
Nodes (6): {closure#1}(), {closure#2}(), DocumentSignatoryController, {closure#12}(), DocumentSignatory, {closure#6}()

### Community 89 - "Illuminate\Http\Request"
Cohesion: 0.20
Nodes (3): AccountController, OrganizationController, Illuminate\Http\Request

### Community 90 - "User"
Cohesion: 0.10
Nodes (5): User, LksPeriodPolicy, PeriodParticipantSnapshotPolicy, AuthenticationTest, EmailVerificationTest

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

### Community 146 - "2026_09_29_000001_create_lks_configuration_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 148 - "persistChecklist"
Cohesion: 0.25
Nodes (11): checkIcon(), checklistSaveErrorKey(), persistChecklist(), recordingUnavailableLabel(), recordingUnavailableReason(), renderFullCheck(), renderLedgerPast(), renderQuickCheck() (+3 more)

### Community 158 - "sidebar-nav.test.cjs"
Cohesion: 0.20
Nodes (9): assert, context, fs, period, slice(), source, summary, vm (+1 more)

## Knowledge Gaps
- **379 isolated node(s):** `$schema`, `name`, `type`, `description`, `keywords` (+374 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 791 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **79 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `LksPeriod` connect `LksPeriod` to `LksCoreTest`, `LksScoreCalculator.php`, `DepartmentLogoTest`, `Illuminate\Http\JsonResponse`, `Illuminate\Support\Carbon`, `PeriodActivationService`, `PeriodController`, `PeriodConfigurationController.php`, `PeriodController.php`, `AuditLog`, `LksExportController.php`, `RecapController.php`, `PeriodActivity`, `Illuminate\Support\Collection`, `Controller`, `LksExportController`, `Illuminate\Database\Eloquent\Relations\HasMany`, `web.php`, `PeriodSpreadsheetController.php`, `Illuminate\Database\Eloquent\Concerns\HasUuids`, `TestCase`, `User`, `MenstruationDispensationController.php`?**
  _High betweenness centrality (0.061) - this node is a cross-community bridge._
- **Why does `PeriodParticipantSnapshot` connect `LksPeriod` to `LksCoreTest`, `LksScoreCalculator.php`, `DepartmentLogoTest`, `Illuminate\Support\Carbon`, `PeriodActivationService`, `OrganizationController.php`, `PeriodController`, `PeriodController.php`, `AuditLog`, `LksExportController.php`, `.syncActivePeriodParticipantsToTeamLeader`, `PeriodActivity`, `Controller`, `LksExportController`, `Illuminate\Database\Eloquent\Relations\HasMany`, `FortifyServiceProvider.php`, `Illuminate\Database\Eloquent\Concerns\HasUuids`, `TestCase`, `Illuminate\Http\Request`, `User`, `MenstruationDispensationController.php`?**
  _High betweenness centrality (0.059) - this node is a cross-community bridge._
- **Why does `User` connect `User` to `LksCoreTest`, `4. Tabel master identitas dan organisasi`, `DepartmentLogoTest`, `Illuminate\Support\Carbon`, `PeriodActivationService`, `User.php`, `OrganizationController.php`, `AuditLog`, `PasswordResetTest.php`, `FortifyServiceProvider.php`, `Illuminate\Foundation\Testing\RefreshDatabase`, `UniqueEmailAddress`, `PasswordValidationRules`, `ProfileUpdateTest`, `Illuminate\Database\Eloquent\Concerns\HasUuids`, `UserFactory.php`, `PasswordResetTest`, `LksPeriod`, `SecurityTest`, `TestCase`, `Illuminate\Http\Request`?**
  _High betweenness centrality (0.056) - this node is a cross-community bridge._
- **What connects `$schema`, `name`, `type` to the rest of the system?**
  _379 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `LksCoreTest` be split into smaller, more focused modules?**
  _Cohesion score 0.06425396825396826 - nodes in this community are weakly interconnected._
- **Should `frontend/app.js` be split into smaller, more focused modules?**
  _Cohesion score 0.04490106544901065 - nodes in this community are weakly interconnected._
- **Should `package.json` be split into smaller, more focused modules?**
  _Cohesion score 0.06439393939393939 - nodes in this community are weakly interconnected._