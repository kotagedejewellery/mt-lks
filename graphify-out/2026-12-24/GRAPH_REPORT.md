# Graph Report - lks-mantee  (2026-12-24)

## Corpus Check
- 223 files · ~140,035 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 30 file(s) not represented in the graph (top: (none) 18, .css 6, .example 2)

## Summary
- 2019 nodes · 4494 edges · 164 communities (92 shown, 72 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 48 edges (avg confidence: 0.9)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `bcdbc314`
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
- Illuminate\Support\Carbon
- escapeHtml
- task
- spreadsheet-preview.browser.test.cjs
- spin
- leader-report.test.cjs
- multiselect
- Database Design — LKS Santri Karya
- .calculate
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
- PeriodParticipantSnapshot
- PeriodMenstruationDispensation
- Controller
- settings-setup.test.cjs
- Tech Stack — LKS Santri Karya
- artisan
- applyViewerIdentity
- showToast
- 2026_12_10_000000_add_logo_path_to_departments_table.php
- PeriodActivationService
- scripts
- loadRecap
- ref_node_assert
- AppServiceProvider.php
- FortifyServiceProvider.php
- composer.json
- require-dev
- settings.php
- TestCase
- require
- openBulkChecklist
- Panduan Kerja Proyek LKS Santri Karya
- Closure
- PasswordValidationRules
- document-logo.test.cjs
- Illuminate\Support\Facades\Schema
- Referensi Rumus LKS
- report-pdf-controls.test.cjs
- 2026_10_15_000000_add_magang_targets_to_lks_rules.php
- ⚡security.blade.php
- bootstrap/app.php
- 2026_10_08_010000_add_recommendation_snapshot_to_period_participant_snapshots.php
- config
- personal-ledger.test.cjs
- ChecklistController.php
- Illuminate\Database\Eloquent\Concerns\HasUuids
- applyDashboard
- LksCoreTest.php
- PasswordResetTest
- Illuminate\Support\Str
- EmailVerificationTest
- LksPeriod
- 2026_09_29_000000_create_lks_identity_and_organization_tables.php
- DocumentLogoController
- Frontend Design — LKS Santri Karya
- Frontend Design — MT LKS
- LksSummaryVerification
- psr-4
- laravel
- logging.php
- 2026_09_29_000003_apply_approved_lks_policy_schema.php
- 2026_12_14_000000_add_department_scope_to_document_signatories.php
- 0001_01_01_000000_create_users_table.php
- 2026_09_29_000002_create_lks_records_and_audit_tables.php
- .snapshot
- test-personal-history.sh
- Illuminate\Http\Request
- User
- Panduan Resend untuk Email Reset Password
- Ekspor PDF LKS
- MenstruationDispensationController.php
- ⚡two-factor-setup-modal.blade.php
- console.php
- 2026_10_07_030000_add_staff_passing_threshold_to_lks_periods.php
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
- 2026_12_02_000000_create_lks_summary_verifications_table.php
- persistChecklist
- 2026_12_24_000000_create_document_logos_table.php
- Product
- 2026_10_07_010000_assign_leader_to_teams.php
- 2026_12_02_000001_add_summary_verification_scope.php
- 2026_10_07_030000_add_lks_work_calendar.php
- sidebar-nav.test.cjs
- UniqueEmailAddress
- SecurityTest
- ResetPasswordNotification
- GenericFailedPasswordResetLinkResponse
- Logout.php
- FortifyServiceProvider

## God Nodes (most connected - your core abstractions)
1. `User` - 123 edges
2. `LksPeriod` - 122 edges
3. `LksCoreTest` - 113 edges
4. `PeriodParticipantSnapshot` - 98 edges
5. `PeriodActivity` - 80 edges
6. `Department` - 60 edges
7. `escapeHtml()` - 56 edges
8. `TestCase` - 53 edges
9. `AuditLog` - 49 edges
10. `SantriProfile` - 47 edges

## Surprising Connections (you probably didn't know these)
- `4.2 Organization` --references--> `LksExportController`  [INFERRED]
  docs/Architecture System.md → backend/app/Http/Controllers/Lks/LksExportController.php
- `6. Deployment awal` --references--> `ResetPasswordNotification`  [INFERRED]
  docs/Tech Stack.md → backend/app/Notifications/ResetPasswordNotification.php
- `2. Prinsip arsitektur` --references--> `LksScoreCalculator`  [INFERRED]
  docs/Architecture System.md → backend/app/Services/LksScoreCalculator.php
- `4.4 Reporting` --references--> `LksScoreCalculator`  [INFERRED]
  docs/Architecture System.md → backend/app/Services/LksScoreCalculator.php
- `7. Rumus perhitungan` --references--> `LksScoreCalculator`  [INFERRED]
  docs/Database Design.md → backend/app/Services/LksScoreCalculator.php

## Import Cycles
- None detected.

## Communities (164 total, 72 thin omitted)

### Community 0 - "LksCoreTest"
Cohesion: 0.06
Nodes (6): {closure#29}(), LksActivity, SantriProfile, Team, LksCoreTest, SantriProfileCategoryTest

### Community 1 - "frontend/app.js"
Cohesion: 0.04
Nodes (53): accountPasswordField(), activePeriodActivities, adminAnnualDefaultRange, adminAnnualRange, adminAnnualYears, adminFormDialog, adminFormDialogContent, adminListState (+45 more)

### Community 2 - "package.json"
Cohesion: 0.06
Nodes (30): dependencies, concurrently, @laravel/passkeys, laravel-vite-plugin, tailwindcss, @tailwindcss/vite, vite, vite-plus (+22 more)

### Community 3 - "LksChecklist"
Cohesion: 0.13
Nodes (3): LksChecklist, {closure#6}(), {closure#7}()

### Community 4 - "4. Tabel master identitas dan organisasi"
Cohesion: 0.15
Nodes (8): 4.1 `users`, 4.2 `roles`, 4.3 `user_roles`, 4.4 `departments`, 4.6 `santri_profiles`, 4. Tabel master identitas dan organisasi, Illuminate\Database\Eloquent\Casts\Attribute, Illuminate\Database\Eloquent\Relations\BelongsToMany

### Community 5 - "Product Requirements Document"
Cohesion: 0.07
Nodes (29): 10. Halaman LKS individu, 11. Rekap, 12. Alur utama, 13. Functional requirements, 14. Business rules, 15. Halaman minimum, 16. Dashboard, 17. Non-functional requirements (+21 more)

### Community 6 - "Department"
Cohesion: 0.06
Nodes (16): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), DocumentSignatoryController, Department, DocumentSignatory (+8 more)

### Community 8 - "Illuminate\Support\Carbon"
Cohesion: 0.18
Nodes (11): ChecklistRecordingService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+3 more)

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
Cohesion: 0.10
Nodes (20): 10. Kebijakan integritas dan penghapusan, 11. Keputusan kebijakan yang disetujui, 1. Tujuan desain, 2. ERD, 3. Aturan relasi dan snapshot, 5.1 `lks_periods`, 5.2 `lks_activities`, 5.3 `period_activities` (+12 more)

### Community 16 - ".calculate"
Cohesion: 0.15
Nodes (4): {closure#11}(), {closure#2}(), Sistem LKS Santri Karya, MT LKS Terminology

### Community 17 - "openAdminFormModal"
Cohesion: 0.11
Nodes (27): Visual foundation: Buku Mutaba'ah, activityAudience(), adminFormSnapshot(), adminListQuery(), adminOptions(), adminPanel(), audiencePicker(), employmentCategoryForDate() (+19 more)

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
Cohesion: 0.07
Nodes (7): {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}(), Illuminate\Database\Migrations\Migration, Illuminate\Support\Facades\DB

### Community 22 - "PeriodConfigurationController.php"
Cohesion: 0.08
Nodes (10): {closure#11}(), {closure#13}(), {closure#14}(), {closure#16}(), {closure#23}(), {closure#5}(), {closure#7}(), {closure#8}() (+2 more)

### Community 23 - "Panduan Admin Menyiapkan LKS"
Cohesion: 0.11
Nodes (18): 10. Uji siap pakai dari database bersih, 1. Buka Pengaturan, 2. Isi Struktur Organisasi, 3. Buat akun Santri Karya, 4. Atur Aktivitas LKS dan aturan default, 5. Isi Kalender Kerja, 6. Kelola Dokumen dan Tanda Tangan, 7. Buat dan lengkapi periode Draft (+10 more)

### Community 24 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.09
Nodes (17): {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}() (+9 more)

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
Cohesion: 0.13
Nodes (12): {closure#38}(), {closure#40}(), {closure#24}(), AuditLog, {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}() (+4 more)

### Community 29 - "personal-checklist-dialog.browser.test.cjs"
Cohesion: 0.11
Nodes (18): assert, browser, code, context, css, directory, fixture, fs (+10 more)

### Community 30 - "LksExportController.php"
Cohesion: 0.08
Nodes (10): {closure#10}(), {closure#4}(), LksExportController, DocumentLogo, DocumentLogoTest, BaconQrCode\Renderer\Image\SvgImageBackEnd, BaconQrCode\Renderer\ImageRenderer, BaconQrCode\Renderer\RendererStyle\RendererStyle (+2 more)

### Community 31 - "PasswordResetTest.php"
Cohesion: 0.15
Nodes (6): doSend(), Illuminate\Support\Facades\Mail, Illuminate\Support\Facades\Notification, Symfony\Component\Mailer\Exception\TransportException, Symfony\Component\Mailer\SentMessage, Symfony\Component\Mailer\Transport\AbstractTransport

### Community 32 - "RecapController.php"
Cohesion: 0.05
Nodes (14): {closure#6}(), {closure#4}(), {closure#8}(), {closure#10}(), {closure#15}(), {closure#20}(), {closure#22}(), {closure#24}() (+6 more)

### Community 33 - "PeriodParticipantSnapshot"
Cohesion: 0.12
Nodes (5): PeriodActivity, PeriodParticipantSnapshot, LksScoreCalculator, EffectiveActivityTargetTest, PeriodActivityRuleTest

### Community 34 - "PeriodMenstruationDispensation"
Cohesion: 0.13
Nodes (5): {closure#35}(), {closure#25}(), PeriodHolidaySnapshot, PeriodMenstruationDispensation, PersonalChecklistHistoryTest

### Community 35 - "Controller"
Cohesion: 0.09
Nodes (12): Controller, AccountController, DashboardController, DocumentVerificationController, PeriodSpreadsheetController, PrototypeDashboardController, {closure#1}(), {closure#1}() (+4 more)

### Community 36 - "settings-setup.test.cjs"
Cohesion: 0.17
Nodes (10): assert, context, empty, filtered, fs, query, setup, slice() (+2 more)

### Community 37 - "Tech Stack — LKS Santri Karya"
Cohesion: 0.09
Nodes (19): LksSpreadsheetWriter, ExampleTest, LksSpreadsheetWriterTest, 2. Mengapa stack ini, 3. Paket dan kemampuan platform, 4. Standar engineering, 5. Lingkungan lokal, 6. Deployment awal (+11 more)

### Community 39 - "applyViewerIdentity"
Cohesion: 0.19
Nodes (17): applyViewerIdentity(), canOpenView(), canView(), hasConfiguredRole(), navTargetView(), openLocationView(), openView(), refreshPageTitle() (+9 more)

### Community 40 - "showToast"
Cohesion: 0.19
Nodes (22): apiFormError(), confirmAction(), departmentLogoPlan(), downloadPdfPreview(), finishInitialBoot(), hidePageProgress(), loadAdminView(), loadDashboard() (+14 more)

### Community 43 - "scripts"
Cohesion: 0.15
Nodes (13): scripts, ci:check, dev, lint, lint:check, post-autoload-dump, post-create-project-cmd, post-root-package-install (+5 more)

### Community 44 - "loadRecap"
Cohesion: 0.18
Nodes (18): apiError(), canUsePersonalLks(), dashboardNotice(), displayRole(), loadAccount(), loadAdminAnnualHistory(), loadHistory(), loadHistoryRecap() (+10 more)

### Community 45 - "ref_node_assert"
Cohesion: 0.14
Nodes (12): assert, context, fs, slice(), source, vm, assert, fs (+4 more)

### Community 46 - "AppServiceProvider.php"
Cohesion: 0.24
Nodes (7): ActiveUserProvider, {closure#1}(), {closure#2}(), Carbon\CarbonImmutable, Illuminate\Auth\EloquentUserProvider, Illuminate\Support\Facades\Date, Illuminate\Validation\Rules\Password

### Community 47 - "FortifyServiceProvider.php"
Cohesion: 0.19
Nodes (13): {closure#1}(), {closure#10}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+5 more)

### Community 48 - "composer.json"
Cohesion: 0.17
Nodes (11): autoload-dev, psr-4, description, keywords, license, minimum-stability, name, prefer-stable (+3 more)

### Community 49 - "require-dev"
Cohesion: 0.17
Nodes (12): require-dev, fakerphp/faker, larastan/larastan, laravel/pail, laravel/pao, laravel/pint, laravel/sail, mockery/mockery (+4 more)

### Community 51 - "TestCase"
Cohesion: 0.07
Nodes (14): PasswordConfirmationTest, RegistrationTest, TwoFactorChallengeTest, DashboardTest, DatabaseSeederTest, ExampleTest, TestCase, IndividualPdfTemplateTest (+6 more)

### Community 52 - "require"
Cohesion: 0.20
Nodes (10): require, barryvdh/laravel-dompdf, laravel/chisel, laravel/fortify, laravel/framework, laravel/tinker, livewire/blaze, livewire/flux (+2 more)

### Community 53 - "openBulkChecklist"
Cohesion: 0.24
Nodes (10): activityRuleLabel(), activityScheduleLabel(), markBulkChecklistInvalidDates(), openBulkChecklist(), renderBulkChecklistCalendar(), selectedBulkDates(), setAllBulkChecklistDates(), showBulkChecklistMonth() (+2 more)

### Community 54 - "Panduan Kerja Proyek LKS Santri Karya"
Cohesion: 0.18
Nodes (10): Aturan Docker, Detail guardrail implementasi, Keselamatan data, Panduan Kerja Proyek LKS Santri Karya, Performa, Prioritas ketika aturan bertentangan, Prosedur minimum, Skill dan alat tambahan (+2 more)

### Community 55 - "Closure"
Cohesion: 0.19
Nodes (7): EnsurePasswordChanged, EnsureUserIsActive, ThrottlePasswordResetRequests, Closure, Illuminate\Support\Facades\Auth, Illuminate\Support\Facades\RateLimiter, Symfony\Component\HttpFoundation\Response

### Community 56 - "PasswordValidationRules"
Cohesion: 0.24
Nodes (6): CreateNewUser, ResetUserPassword, PasswordValidationRules, Illuminate\Support\Facades\Validator, Laravel\Fortify\Contracts\CreatesNewUsers, Laravel\Fortify\Contracts\ResetsUserPasswords

### Community 57 - "document-logo.test.cjs"
Cohesion: 0.22
Nodes (7): assert, code, fs, source, start, vm, ref_node_vm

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

### Community 63 - "bootstrap/app.php"
Cohesion: 0.32
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware

### Community 65 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 66 - "personal-ledger.test.cjs"
Cohesion: 0.13
Nodes (13): assert, cells, context, days, exempt, fs, head, notExempt (+5 more)

### Community 67 - "ChecklistController.php"
Cohesion: 0.25
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 68 - "Illuminate\Database\Eloquent\Concerns\HasUuids"
Cohesion: 0.07
Nodes (9): LksDocumentVerification, {closure#1}(), Role, 4.5 `teams`, Illuminate\Database\Eloquent\Concerns\HasUuids, Illuminate\Database\Eloquent\Model, Illuminate\Database\Eloquent\Relations\BelongsTo, Illuminate\Database\Eloquent\Relations\HasMany (+1 more)

### Community 69 - "applyDashboard"
Cohesion: 0.16
Nodes (22): applyDashboard(), bulkChecklistMonths(), dateInputValue(), formatDate(), ledgerDays(), ledgerDispensedDates(), loadChecklistCorrectionContext(), localDateValue() (+14 more)

### Community 70 - "LksCoreTest.php"
Cohesion: 0.16
Nodes (5): UserFactory, Illuminate\Database\Eloquent\Factories\Factory, Illuminate\Foundation\Http\Middleware\PreventRequestForgery, Illuminate\Support\Facades\Hash, static

### Community 72 - "Illuminate\Support\Str"
Cohesion: 0.14
Nodes (8): {closure#1}(), {closure#2}(), {closure#3}(), DatabaseSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Seeder, Illuminate\Support\Str, Pdo\Mysql

### Community 73 - "EmailVerificationTest"
Cohesion: 0.18
Nodes (4): EmailVerificationTest, Illuminate\Auth\Events\Verified, Illuminate\Support\Facades\Event, Illuminate\Support\Facades\URL

### Community 74 - "LksPeriod"
Cohesion: 0.16
Nodes (3): ChecklistController, PeriodController, LksPeriod

### Community 75 - "2026_09_29_000000_create_lks_identity_and_organization_tables.php"
Cohesion: 0.25
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 76 - "DocumentLogoController"
Cohesion: 0.22
Nodes (4): DepartmentLogoController, DocumentLogoController, Illuminate\Support\Facades\Storage, Symfony\Component\HttpFoundation\StreamedResponse

### Community 77 - "Frontend Design — LKS Santri Karya"
Cohesion: 0.33
Nodes (5): App shell and navigation, Direction contract, Frontend Design — LKS Santri Karya, Responsive and state rules, Screen inventory

### Community 78 - "Frontend Design — MT LKS"
Cohesion: 0.33
Nodes (5): App shell and navigation, Direction contract, Frontend Design — MT LKS, Responsive and state rules, Screen inventory

### Community 79 - "LksSummaryVerification"
Cohesion: 0.12
Nodes (6): LksSummaryVerification, PeriodSpreadsheetTest, ScopedPeriodPdfTest, {closure#1}(), SummaryVerificationTest, Illuminate\Foundation\Testing\DatabaseTransactions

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

### Community 85 - "0001_01_01_000000_create_users_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 86 - "2026_09_29_000002_create_lks_records_and_audit_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 90 - "User"
Cohesion: 0.07
Nodes (16): User, LksPeriodPolicy, PeriodParticipantSnapshotPolicy, AuthenticationTest, ProfileUpdateTest, Illuminate\Database\Eloquent\Attributes\Fillable, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Database\Eloquent\Builder (+8 more)

### Community 91 - "Panduan Resend untuk Email Reset Password"
Cohesion: 0.40
Nodes (4): Konfigurasi production, Panduan Resend untuk Email Reset Password, Persiapan di Resend, Terapkan dan verifikasi

### Community 92 - "Ekspor PDF LKS"
Cohesion: 0.40
Nodes (4): Akses dan preview, Dokumen dan verifikasi QR, Ekspor PDF LKS, Rekomendasi otomatis

### Community 93 - "MenstruationDispensationController.php"
Cohesion: 0.25
Nodes (3): {closure#1}(), {closure#2}(), MenstruationDispensationController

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
Cohesion: 0.21
Nodes (13): checkIcon(), checklistSaveErrorKey(), persistChecklist(), recordingUnavailableLabel(), recordingUnavailableReason(), renderFullCheck(), renderLedgerPast(), renderQuickCheck() (+5 more)

### Community 150 - "Product"
Cohesion: 0.14
Nodes (13): Accessibility & Inclusion, Brand Commitments, Capabilities and Constraints, Evidence on Hand, Operating Context, Penjelasan target pada rekap, Platform, Positioning (+5 more)

### Community 158 - "sidebar-nav.test.cjs"
Cohesion: 0.22
Nodes (8): assert, context, fs, period, slice(), source, summary, vm

### Community 159 - "UniqueEmailAddress"
Cohesion: 0.24
Nodes (3): ProfileValidationRules, UniqueEmailAddress, Illuminate\Contracts\Validation\ValidationRule

### Community 163 - "ResetPasswordNotification"
Cohesion: 0.38
Nodes (3): ResetPasswordNotification, Illuminate\Auth\Notifications\ResetPassword, Illuminate\Notifications\Messages\MailMessage

### Community 164 - "GenericFailedPasswordResetLinkResponse"
Cohesion: 0.40
Nodes (3): GenericFailedPasswordResetLinkResponse, Illuminate\Support\Facades\Password, Laravel\Fortify\Contracts\FailedPasswordResetLinkRequestResponse

### Community 165 - "Logout.php"
Cohesion: 0.47
Nodes (4): Logout, Illuminate\Http\RedirectResponse, Illuminate\Support\Facades\Session, Livewire\Features\SupportRedirects\Redirector

### Community 166 - "FortifyServiceProvider"
Cohesion: 0.24
Nodes (3): AppServiceProvider, FortifyServiceProvider, Illuminate\Support\ServiceProvider

## Knowledge Gaps
- **393 isolated node(s):** `$schema`, `name`, `type`, `description`, `keywords` (+388 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 831 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **72 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `User` connect `User` to `LksCoreTest`, `4. Tabel master identitas dan organisasi`, `Department`, `Illuminate\Support\Carbon`, `OrganizationController.php`, `AuditLog`, `LksExportController.php`, `PasswordResetTest.php`, `UniqueEmailAddress`, `SecurityTest`, `PeriodMenstruationDispensation`, `Controller`, `ResetPasswordNotification`, `PeriodActivationService`, `FortifyServiceProvider.php`, `TestCase`, `PasswordValidationRules`, `Illuminate\Database\Eloquent\Concerns\HasUuids`, `LksCoreTest.php`, `PasswordResetTest`, `EmailVerificationTest`, `LksSummaryVerification`, `Illuminate\Http\Request`?**
  _High betweenness centrality (0.074) - this node is a cross-community bridge._
- **Why does `PeriodParticipantSnapshot` connect `PeriodParticipantSnapshot` to `LksCoreTest`, `LksChecklist`, `Department`, `Illuminate\Support\Carbon`, `.calculate`, `OrganizationController.php`, `PeriodController.php`, `AuditLog`, `LksExportController.php`, `PeriodMenstruationDispensation`, `PeriodActivationService`, `FortifyServiceProvider.php`, `ChecklistController.php`, `Illuminate\Database\Eloquent\Concerns\HasUuids`, `LksCoreTest.php`, `LksPeriod`, `LksSummaryVerification`, `.snapshot`, `Illuminate\Http\Request`, `User`, `MenstruationDispensationController.php`?**
  _High betweenness centrality (0.059) - this node is a cross-community bridge._
- **Why does `LksPeriod` connect `LksPeriod` to `LksCoreTest`, `LksChecklist`, `Department`, `Illuminate\Http\JsonResponse`, `.calculate`, `PeriodConfigurationController.php`, `PeriodController.php`, `AuditLog`, `LksExportController.php`, `DashboardController.php`, `RecapController.php`, `PeriodMenstruationDispensation`, `Controller`, `PeriodParticipantSnapshot`, `PeriodActivationService`, `TestCase`, `ChecklistController.php`, `Illuminate\Database\Eloquent\Concerns\HasUuids`, `LksCoreTest.php`, `LksSummaryVerification`, `.snapshot`, `User`, `MenstruationDispensationController.php`?**
  _High betweenness centrality (0.054) - this node is a cross-community bridge._
- **What connects `$schema`, `name`, `type` to the rest of the system?**
  _393 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `LksCoreTest` be split into smaller, more focused modules?**
  _Cohesion score 0.06186726659167604 - nodes in this community are weakly interconnected._
- **Should `frontend/app.js` be split into smaller, more focused modules?**
  _Cohesion score 0.043233082706766915 - nodes in this community are weakly interconnected._
- **Should `package.json` be split into smaller, more focused modules?**
  _Cohesion score 0.06439393939393939 - nodes in this community are weakly interconnected._