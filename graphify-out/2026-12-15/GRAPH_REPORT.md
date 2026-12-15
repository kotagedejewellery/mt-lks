# Graph Report - lks-mantee  (2026-12-14)

## Corpus Check
- 215 files · ~136,905 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 30 file(s) not represented in the graph (top: (none) 18, .css 6, .example 2)

## Summary
- 1961 nodes · 4337 edges · 153 communities (83 shown, 70 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 43 edges (avg confidence: 0.9)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `dc7db382`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- LksCoreTest
- frontend/app.js
- package.json
- LksChecklist
- 4. Tabel master identitas dan organisasi
- Product Requirements Document
- Department
- Illuminate\Http\JsonResponse
- PeriodParticipantSnapshot
- escapeHtml
- task
- spreadsheet-preview.browser.test.cjs
- spin
- leader-report.test.cjs
- multiselect
- Database Design — LKS Santri Karya
- LksPeriod
- openAdminFormModal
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
- LksSpreadsheetWriter
- artisan
- LksExportController
- showToast
- 2026_12_10_000000_add_logo_path_to_departments_table.php
- Illuminate\Http\Response
- scripts
- applyViewerIdentity
- department-logo.test.cjs
- AppServiceProvider.php
- FortifyServiceProvider.php
- composer.json
- require-dev
- settings.php
- Illuminate\Foundation\Testing\RefreshDatabase
- require
- Tech Stack — LKS Santri Karya
- Panduan Kerja Proyek LKS Santri Karya
- PasswordValidationRules
- CreateNewUser.php
- PeriodSpreadsheetController.php
- Illuminate\Support\Facades\Schema
- Referensi Rumus LKS
- report-pdf-controls.test.cjs
- 2026_10_15_000000_add_magang_targets_to_lks_rules.php
- ⚡security.blade.php
- bootstrap/app.php
- 2026_10_08_010000_add_recommendation_snapshot_to_period_participant_snapshots.php
- config
- personal-ledger.test.cjs
- 2025_08_14_170933_add_two_factor_columns_to_users_table.php
- Illuminate\Database\Eloquent\Concerns\HasUuids
- applyDashboard
- UserFactory.php
- PasswordResetTest
- 2026_10_08_000000_create_document_signatories_table.php
- EmailVerificationTest
- PeriodController
- 2026_09_29_000000_create_lks_identity_and_organization_tables.php
- DepartmentLogoController.php
- Frontend Design — LKS Santri Karya
- Frontend Design — MT LKS
- TestCase
- psr-4
- laravel
- logging.php
- 2026_09_29_000003_apply_approved_lks_policy_schema.php
- 2026_12_14_000000_add_department_scope_to_document_signatories.php
- 2026_11_30_000000_add_report_exclusion_to_period_participants.php
- 0001_01_01_000002_create_jobs_table.php
- test-personal-history.sh
- Illuminate\Http\Request
- User
- Panduan Brevo untuk Email Reset Password
- Ekspor PDF LKS
- PeriodMenstruationDispensation
- ⚡two-factor-setup-modal.blade.php
- console.php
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
- 2026_11_06_010000_separate_magang_rules_and_add_employment_start_dates.php
- persistChecklist
- 2026_10_09_000000_add_must_change_password_to_users_table.php
- 2026_10_15_000002_remove_legacy_signature_uploads.php
- 2026_10_07_010000_assign_leader_to_teams.php
- 2026_12_02_000001_add_summary_verification_scope.php
- 2026_10_07_030000_add_lks_work_calendar.php
- Illuminate\Support\Str
- sidebar-nav.test.cjs

## God Nodes (most connected - your core abstractions)
1. `LksPeriod` - 120 edges
2. `User` - 118 edges
3. `LksCoreTest` - 113 edges
4. `PeriodParticipantSnapshot` - 96 edges
5. `PeriodActivity` - 78 edges
6. `Department` - 58 edges
7. `escapeHtml()` - 56 edges
8. `TestCase` - 51 edges
9. `SantriProfile` - 47 edges
10. `LksScoreCalculator` - 47 edges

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

## Communities (153 total, 70 thin omitted)

### Community 0 - "LksCoreTest"
Cohesion: 0.06
Nodes (5): LksActivity, SantriProfile, Team, LksCoreTest, SantriProfileCategoryTest

### Community 1 - "frontend/app.js"
Cohesion: 0.04
Nodes (51): accountPasswordField(), activePeriodActivities, adminAnnualDefaultRange, adminAnnualRange, adminAnnualYears, adminFormDialog, adminFormDialogContent, adminListState (+43 more)

### Community 2 - "package.json"
Cohesion: 0.06
Nodes (30): dependencies, concurrently, @laravel/passkeys, laravel-vite-plugin, tailwindcss, @tailwindcss/vite, vite, vite-plus (+22 more)

### Community 3 - "LksChecklist"
Cohesion: 0.07
Nodes (7): {closure#35}(), LksChecklist, PeriodHolidaySnapshot, {closure#12}(), {closure#6}(), {closure#7}(), PersonalChecklistHistoryTest

### Community 4 - "4. Tabel master identitas dan organisasi"
Cohesion: 0.15
Nodes (8): 4.1 `users`, 4.2 `roles`, 4.3 `user_roles`, 4.4 `departments`, 4.6 `santri_profiles`, 4. Tabel master identitas dan organisasi, Illuminate\Database\Eloquent\Casts\Attribute, Illuminate\Database\Eloquent\Relations\BelongsToMany

### Community 5 - "Product Requirements Document"
Cohesion: 0.04
Nodes (44): 10. Halaman LKS individu, 11. Rekap, 12. Alur utama, 13. Functional requirements, 14. Business rules, 15. Halaman minimum, 16. Dashboard, 17. Non-functional requirements (+36 more)

### Community 6 - "Department"
Cohesion: 0.07
Nodes (14): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), DocumentSignatoryController, Department, DocumentSignatory (+6 more)

### Community 8 - "PeriodParticipantSnapshot"
Cohesion: 0.15
Nodes (12): ChecklistController, PeriodParticipantSnapshot, ChecklistRecordingService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}() (+4 more)

### Community 9 - "escapeHtml"
Cohesion: 0.16
Nodes (36): dashboardSummaryData(), departmentReportGroups(), escapeHtml(), initials(), lksCategory(), lksCategoryLabel(), openRecapDetail(), participantStatus() (+28 more)

### Community 11 - "spreadsheet-preview.browser.test.cjs"
Cohesion: 0.11
Nodes (18): assert, browser, css, directory, fixture, fs, handler, handlerEnd (+10 more)

### Community 13 - "leader-report.test.cjs"
Cohesion: 0.09
Nodes (21): assert, context, fs, genderTrend, grid, html, leaders, missingLeader (+13 more)

### Community 15 - "Database Design — LKS Santri Karya"
Cohesion: 0.10
Nodes (19): 10. Kebijakan integritas dan penghapusan, 11. Keputusan kebijakan yang disetujui, 1. Tujuan desain, 2. ERD, 3. Aturan relasi dan snapshot, 5.1 `lks_periods`, 5.2 `lks_activities`, 5.3 `period_activities` (+11 more)

### Community 16 - "LksPeriod"
Cohesion: 0.16
Nodes (5): LksPeriod, {closure#11}(), {closure#2}(), LksScoreCalculator, EffectiveActivityTargetTest

### Community 17 - "openAdminFormModal"
Cohesion: 0.10
Nodes (31): Visual foundation: Buku Mutaba'ah, activityAudience(), activityRuleLabel(), activityScheduleLabel(), adminFormSnapshot(), adminListQuery(), adminOptions(), adminPanel() (+23 more)

### Community 18 - "Architecture System — LKS Santri Karya"
Cohesion: 0.09
Nodes (21): 10. Batas evolusi, 1. Ringkasan arsitektur, 2. Prinsip arsitektur, 3. Batas modul, 4.1 Identity & Access, 4.2 Organization, 4.3 LKS Domain, 4.4 Reporting (+13 more)

### Community 19 - "OrganizationController.php"
Cohesion: 0.05
Nodes (5): {closure#19}(), {closure#32}(), {closure#33}(), {closure#38}(), {closure#40}()

### Community 20 - "2026-09-29T06-52-35Z__frontend-index-html.md"
Cohesion: 0.29
Nodes (6): Design Health Score, Design Specificity Verdict, Persona Red Flags, Priority Issues, Proposed Direction, Supporting Evidence

### Community 21 - "Illuminate\Support\Facades\DB"
Cohesion: 0.08
Nodes (6): {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}(), Illuminate\Database\Migrations\Migration, Illuminate\Support\Facades\DB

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
Cohesion: 0.09
Nodes (13): AuditLog, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#7}() (+5 more)

### Community 29 - "personal-checklist-dialog.browser.test.cjs"
Cohesion: 0.11
Nodes (18): assert, browser, code, context, css, directory, fixture, fs (+10 more)

### Community 30 - "LksExportController.php"
Cohesion: 0.11
Nodes (7): {closure#10}(), {closure#4}(), BaconQrCode\Renderer\Image\SvgImageBackEnd, BaconQrCode\Renderer\ImageRenderer, BaconQrCode\Renderer\RendererStyle\RendererStyle, BaconQrCode\Writer, Barryvdh\DomPDF\Facade\Pdf

### Community 31 - "PasswordResetTest.php"
Cohesion: 0.17
Nodes (5): ResetUserPassword, Illuminate\Auth\Notifications\ResetPassword, Illuminate\Support\Facades\Notification, Illuminate\Support\Facades\Validator, Laravel\Fortify\Contracts\ResetsUserPasswords

### Community 32 - "RecapController.php"
Cohesion: 0.09
Nodes (4): {closure#10}(), {closure#20}(), {closure#3}(), {closure#7}()

### Community 33 - "PeriodActivity"
Cohesion: 0.11
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), PeriodActivity, PeriodActivityRuleTest

### Community 34 - "Illuminate\Support\Collection"
Cohesion: 0.14
Nodes (8): {closure#6}(), {closure#4}(), {closure#15}(), {closure#22}(), {closure#24}(), LksParticipantRanking, LksParticipantRankingTest, Illuminate\Support\Collection

### Community 35 - "Controller"
Cohesion: 0.08
Nodes (7): Controller, DashboardController, DocumentVerificationController, PeriodSpreadsheetController, RecapController, {closure#1}(), 3. Paket dan kemampuan platform

### Community 36 - "settings-setup.test.cjs"
Cohesion: 0.17
Nodes (10): assert, context, empty, filtered, fs, query, setup, slice() (+2 more)

### Community 37 - "LksSpreadsheetWriter"
Cohesion: 0.21
Nodes (6): LksSpreadsheetWriter, ExampleTest, LksSpreadsheetWriterTest, PHPUnit\Framework\TestCase, RuntimeException, ZipArchive

### Community 40 - "showToast"
Cohesion: 0.12
Nodes (28): apiFormError(), confirmAction(), csvPercentageNumber(), downloadAdminAnnualStatement(), downloadCsv(), downloadHistoryStatement(), downloadPdfPreview(), loadDepartmentTrendWindow() (+20 more)

### Community 42 - "Illuminate\Http\Response"
Cohesion: 0.18
Nodes (4): PrototypeDashboardController, 1. Keputusan utama, Illuminate\Http\Response, Illuminate\Support\Facades\File

### Community 43 - "scripts"
Cohesion: 0.15
Nodes (13): scripts, ci:check, dev, lint, lint:check, post-autoload-dump, post-create-project-cmd, post-root-package-install (+5 more)

### Community 44 - "applyViewerIdentity"
Cohesion: 0.11
Nodes (36): apiError(), applyViewerIdentity(), canOpenView(), canUsePersonalLks(), canView(), dashboardNotice(), displayRole(), finishInitialBoot() (+28 more)

### Community 45 - "department-logo.test.cjs"
Cohesion: 0.22
Nodes (7): assert, context, fs, slice(), source, vm, ref_node_vm

### Community 46 - "AppServiceProvider.php"
Cohesion: 0.12
Nodes (10): ActiveUserProvider, AppServiceProvider, {closure#1}(), {closure#2}(), FortifyServiceProvider, Carbon\CarbonImmutable, Illuminate\Auth\EloquentUserProvider, Illuminate\Support\Facades\Date (+2 more)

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
Cohesion: 0.08
Nodes (9): PasswordConfirmationTest, RegistrationTest, TwoFactorChallengeTest, DashboardTest, ExampleTest, Illuminate\Foundation\Http\Middleware\PreventRequestForgery, Illuminate\Foundation\Testing\RefreshDatabase, Laravel\Fortify\Features (+1 more)

### Community 52 - "require"
Cohesion: 0.20
Nodes (10): require, barryvdh/laravel-dompdf, laravel/chisel, laravel/fortify, laravel/framework, laravel/tinker, livewire/blaze, livewire/flux (+2 more)

### Community 53 - "Tech Stack — LKS Santri Karya"
Cohesion: 0.15
Nodes (12): 2. Mengapa stack ini, 4. Standar engineering, 5. Lingkungan lokal, 6. Deployment awal, 7. Batas evolusi, Backend, CSS kustom + grafik HTML, Frontend dan UX (+4 more)

### Community 54 - "Panduan Kerja Proyek LKS Santri Karya"
Cohesion: 0.18
Nodes (10): Aturan Docker, Detail guardrail implementasi, Keselamatan data, Panduan Kerja Proyek LKS Santri Karya, Performa, Prioritas ketika aturan bertentangan, Prosedur minimum, Skill dan alat tambahan (+2 more)

### Community 55 - "PasswordValidationRules"
Cohesion: 0.09
Nodes (9): PasswordValidationRules, AccountController, ThrottlePasswordResetRequests, UniqueEmailAddress, Closure, Illuminate\Contracts\Validation\UncompromisedVerifier, Illuminate\Contracts\Validation\ValidationRule, Illuminate\Foundation\Testing\TestCase (+1 more)

### Community 56 - "CreateNewUser.php"
Cohesion: 0.39
Nodes (3): CreateNewUser, ProfileValidationRules, Laravel\Fortify\Contracts\CreatesNewUsers

### Community 58 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.09
Nodes (8): {closure#1}(), {closure#2}(), {closure#1}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#1}(), Illuminate\Support\Facades\Schema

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

### Community 63 - "bootstrap/app.php"
Cohesion: 0.12
Nodes (14): EnsurePasswordChanged, EnsureUserIsActive, Logout, {closure#1}(), {closure#2}(), {closure#3}(), Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions (+6 more)

### Community 65 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 66 - "personal-ledger.test.cjs"
Cohesion: 0.13
Nodes (13): assert, cells, context, days, exempt, fs, head, notExempt (+5 more)

### Community 68 - "Illuminate\Database\Eloquent\Concerns\HasUuids"
Cohesion: 0.08
Nodes (8): {closure#1}(), Role, 4.5 `teams`, Illuminate\Database\Eloquent\Concerns\HasUuids, Illuminate\Database\Eloquent\Model, Illuminate\Database\Eloquent\Relations\BelongsTo, Illuminate\Database\Eloquent\Relations\HasMany, self

### Community 69 - "applyDashboard"
Cohesion: 0.14
Nodes (24): applyDashboard(), bulkChecklistMonths(), dateInputValue(), formatDate(), ledgerDays(), ledgerDispensedDates(), loadChecklistCorrectionContext(), localDateValue() (+16 more)

### Community 70 - "UserFactory.php"
Cohesion: 0.27
Nodes (4): UserFactory, Illuminate\Database\Eloquent\Factories\Factory, Illuminate\Support\Facades\Hash, static

### Community 72 - "2026_10_08_000000_create_document_signatories_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 73 - "EmailVerificationTest"
Cohesion: 0.18
Nodes (4): EmailVerificationTest, Illuminate\Auth\Events\Verified, Illuminate\Support\Facades\Event, Illuminate\Support\Facades\URL

### Community 75 - "2026_09_29_000000_create_lks_identity_and_organization_tables.php"
Cohesion: 0.25
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 77 - "Frontend Design — LKS Santri Karya"
Cohesion: 0.33
Nodes (5): App shell and navigation, Direction contract, Frontend Design — LKS Santri Karya, Responsive and state rules, Screen inventory

### Community 78 - "Frontend Design — MT LKS"
Cohesion: 0.33
Nodes (5): App shell and navigation, Direction contract, Frontend Design — MT LKS, Responsive and state rules, Screen inventory

### Community 79 - "TestCase"
Cohesion: 0.08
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

### Community 84 - "2026_12_14_000000_add_department_scope_to_document_signatories.php"
Cohesion: 0.29
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}()

### Community 86 - "0001_01_01_000002_create_jobs_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 89 - "Illuminate\Http\Request"
Cohesion: 0.22
Nodes (3): {closure#29}(), OrganizationController, Illuminate\Http\Request

### Community 90 - "User"
Cohesion: 0.07
Nodes (15): User, LksPeriodPolicy, AuthenticationTest, ProfileUpdateTest, SecurityTest, Illuminate\Database\Eloquent\Attributes\Fillable, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Database\Eloquent\Builder (+7 more)

### Community 91 - "Panduan Brevo untuk Email Reset Password"
Cohesion: 0.40
Nodes (4): Konfigurasi production, Panduan Brevo untuk Email Reset Password, Persiapan di Brevo, Terapkan dan verifikasi

### Community 92 - "Ekspor PDF LKS"
Cohesion: 0.40
Nodes (4): Akses dan preview, Dokumen dan verifikasi QR, Ekspor PDF LKS, Rekomendasi otomatis

### Community 93 - "PeriodMenstruationDispensation"
Cohesion: 0.17
Nodes (6): {closure#1}(), {closure#2}(), MenstruationDispensationController, {closure#25}(), PeriodMenstruationDispensation, Illuminate\Validation\ValidationException

### Community 94 - "⚡two-factor-setup-modal.blade.php"
Cohesion: 0.50
Nodes (3): confirmTwoFactor, resetVerification, showVerificationIfNecessary

### Community 106 - "Dashboard reporting"
Cohesion: 0.33
Nodes (5): Authentication, Dashboard reporting, MT LKS terminology, Rincian target capaian, Typography and product identity

### Community 145 - "2026_11_06_010000_separate_magang_rules_and_add_employment_start_dates.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 148 - "persistChecklist"
Cohesion: 0.25
Nodes (11): checkIcon(), checklistSaveErrorKey(), persistChecklist(), recordingUnavailableLabel(), recordingUnavailableReason(), renderFullCheck(), renderLedgerPast(), renderQuickCheck() (+3 more)

### Community 156 - "Illuminate\Support\Str"
Cohesion: 0.18
Nodes (6): DatabaseSeeder, DatabaseSeederTest, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Seeder, Illuminate\Support\Str, Pdo\Mysql

### Community 158 - "sidebar-nav.test.cjs"
Cohesion: 0.13
Nodes (14): assert, fs, path, assert, context, fs, period, slice() (+6 more)

## Knowledge Gaps
- **387 isolated node(s):** `$schema`, `name`, `type`, `description`, `keywords` (+382 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 810 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **70 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `LksPeriod` connect `LksPeriod` to `LksCoreTest`, `LksChecklist`, `Department`, `Illuminate\Http\JsonResponse`, `PeriodParticipantSnapshot`, `PeriodConfigurationController.php`, `PeriodController.php`, `AuditLog`, `LksExportController.php`, `RecapController.php`, `PeriodActivity`, `Illuminate\Support\Collection`, `Controller`, `LksExportController`, `Illuminate\Http\Response`, `PeriodSpreadsheetController.php`, `Illuminate\Database\Eloquent\Concerns\HasUuids`, `PeriodController`, `TestCase`, `User`, `PeriodMenstruationDispensation`?**
  _High betweenness centrality (0.061) - this node is a cross-community bridge._
- **Why does `PeriodParticipantSnapshot` connect `PeriodParticipantSnapshot` to `LksCoreTest`, `PeriodActivity`, `LksChecklist`, `Illuminate\Database\Eloquent\Concerns\HasUuids`, `Department`, `LksExportController`, `PeriodController`, `Illuminate\Http\Response`, `FortifyServiceProvider.php`, `LksPeriod`, `TestCase`, `OrganizationController.php`, `Illuminate\Http\Request`, `PeriodController.php`, `AuditLog`, `PeriodMenstruationDispensation`, `LksExportController.php`?**
  _High betweenness centrality (0.049) - this node is a cross-community bridge._
- **Why does `User` connect `User` to `LksCoreTest`, `LksChecklist`, `4. Tabel master identitas dan organisasi`, `Illuminate\Database\Eloquent\Concerns\HasUuids`, `UserFactory.php`, `PasswordResetTest`, `PeriodParticipantSnapshot`, `EmailVerificationTest`, `Department`, `FortifyServiceProvider.php`, `TestCase`, `OrganizationController.php`, `Illuminate\Foundation\Testing\RefreshDatabase`, `PasswordValidationRules`, `CreateNewUser.php`, `Illuminate\Http\Request`, `AuditLog`, `PasswordResetTest.php`?**
  _High betweenness centrality (0.047) - this node is a cross-community bridge._
- **What connects `$schema`, `name`, `type` to the rest of the system?**
  _387 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `LksCoreTest` be split into smaller, more focused modules?**
  _Cohesion score 0.06348387096774194 - nodes in this community are weakly interconnected._
- **Should `frontend/app.js` be split into smaller, more focused modules?**
  _Cohesion score 0.04242424242424243 - nodes in this community are weakly interconnected._
- **Should `package.json` be split into smaller, more focused modules?**
  _Cohesion score 0.06439393939393939 - nodes in this community are weakly interconnected._