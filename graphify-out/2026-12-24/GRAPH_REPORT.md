# Graph Report - lks-mantee  (2026-12-24)

## Corpus Check
- 225 files · ~142,796 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 30 file(s) not represented in the graph (top: (none) 18, .css 6, .example 2)

## Summary
- 2058 nodes · 4584 edges · 171 communities (92 shown, 79 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 49 edges (avg confidence: 0.89)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `013314d6`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- LksCoreTest
- frontend/app.js
- package.json
- LksChecklist
- 4. Tabel master identitas dan organisasi
- Product Requirements Document
- AuditLog
- Illuminate\Http\Request
- Illuminate\Support\Carbon
- escapeHtml
- task
- spreadsheet-preview.browser.test.cjs
- spin
- leader-report.test.cjs
- multiselect
- Database Design — LKS Santri Karya
- PeriodMenstruationDispensation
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
- LksCoreTest.php
- personal-checklist-dialog.browser.test.cjs
- LksExportController.php
- PasswordResetTest.php
- RecapController.php
- LksPeriod
- Agent Instructions — Cross-Project Defaults
- web.php
- settings-setup.test.cjs
- Tech Stack — LKS Santri Karya
- artisan
- applyViewerIdentity
- showToast
- 2026_12_10_000000_add_logo_path_to_departments_table.php
- PeriodActivationService
- scripts
- DepartmentLogoTest
- ref_node_assert
- AuthenticationTest
- FortifyServiceProvider.php
- composer.json
- require-dev
- settings.php
- TestCase
- require
- UniqueEmailAddress
- Illuminate\Support\Collection
- Closure
- PasswordValidationRules
- document-logo.test.cjs
- Illuminate\Support\Facades\Schema
- Referensi Rumus LKS
- report-pdf-controls.test.cjs
- GenericFailedPasswordResetLinkResponse
- ⚡security.blade.php
- bootstrap/app.php
- 2026_10_08_010000_add_recommendation_snapshot_to_period_participant_snapshots.php
- config
- personal-ledger.test.cjs
- PeriodActivity
- Illuminate\Database\Eloquent\Concerns\HasUuids
- applyDashboard
- UserFactory.php
- PasswordResetTest
- Illuminate\Support\Str
- 2026_09_29_000001_create_lks_configuration_tables.php
- Illuminate\Http\JsonResponse
- 2026_09_29_000000_create_lks_identity_and_organization_tables.php
- Controller
- Frontend Design — LKS Santri Karya
- Frontend Design — MT LKS
- DocumentLogoTest.php
- psr-4
- laravel
- logging.php
- 2026_09_29_000003_apply_approved_lks_policy_schema.php
- 2026_12_14_000000_add_department_scope_to_document_signatories.php
- 0001_01_01_000000_create_users_table.php
- 2026_10_08_000000_create_document_signatories_table.php
- 0001_01_01_000001_create_cache_table.php
- test-personal-history.sh
- OrganizationController
- User
- Panduan Resend untuk Email Reset Password
- Ekspor PDF LKS
- MenstruationDispensationController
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
- README.md
- 2026_11_06_010000_separate_magang_rules_and_add_employment_start_dates.php
- 2025_08_14_170933_add_two_factor_columns_to_users_table.php
- persistChecklist
- 2026_12_24_000000_create_document_logos_table.php
- Product
- LksExportController
- DocumentSignatories
- 2026_10_07_010000_assign_leader_to_teams.php
- 2026_12_02_000001_add_summary_verification_scope.php
- 2026_10_07_030000_add_lks_work_calendar.php
- 2026_10_09_000000_add_must_change_password_to_users_table.php
- Fitur utama
- sidebar-nav.test.cjs
- PeriodSpreadsheetController.php
- 2026_11_30_000000_add_report_exclusion_to_period_participants.php
- DocumentLogoController
- DocumentSignatoryController
- ResetPasswordNotification
- FortifyServiceProvider
- Logout.php
- AppServiceProvider.php
- 11. Rekap
- 4. Pengguna dan hak akses

## God Nodes (most connected - your core abstractions)
1. `User` - 124 edges
2. `LksPeriod` - 123 edges
3. `LksCoreTest` - 113 edges
4. `PeriodParticipantSnapshot` - 99 edges
5. `PeriodActivity` - 80 edges
6. `Department` - 68 edges
7. `escapeHtml()` - 56 edges
8. `TestCase` - 53 edges
9. `AuditLog` - 51 edges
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

## Communities (171 total, 79 thin omitted)

### Community 0 - "LksCoreTest"
Cohesion: 0.06
Nodes (6): Department, LksActivity, SantriProfile, Team, LksCoreTest, SantriProfileCategoryTest

### Community 1 - "frontend/app.js"
Cohesion: 0.04
Nodes (61): accountPasswordField(), activePeriodActivities, adminAnnualDefaultRange, adminAnnualRange, adminAnnualYears, adminFormDialog, adminFormDialogContent, adminFormSnapshot() (+53 more)

### Community 2 - "package.json"
Cohesion: 0.06
Nodes (30): dependencies, concurrently, @laravel/passkeys, laravel-vite-plugin, tailwindcss, @tailwindcss/vite, vite, vite-plus (+22 more)

### Community 3 - "LksChecklist"
Cohesion: 0.09
Nodes (4): LksChecklist, {closure#6}(), {closure#7}(), PeriodSpreadsheetTest

### Community 4 - "4. Tabel master identitas dan organisasi"
Cohesion: 0.15
Nodes (8): 4.1 `users`, 4.2 `roles`, 4.3 `user_roles`, 4.4 `departments`, 4.6 `santri_profiles`, 4. Tabel master identitas dan organisasi, Illuminate\Database\Eloquent\Casts\Attribute, Illuminate\Database\Eloquent\Relations\BelongsToMany

### Community 5 - "Product Requirements Document"
Cohesion: 0.11
Nodes (19): 10. Halaman LKS individu, 12. Alur utama, 13. Functional requirements, 14. Business rules, 15. Halaman minimum, 16. Dashboard, 17. Non-functional requirements, 18. Acceptance criteria (+11 more)

### Community 6 - "AuditLog"
Cohesion: 0.05
Nodes (23): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#38}(), {closure#40}(), AuditLog (+15 more)

### Community 8 - "Illuminate\Support\Carbon"
Cohesion: 0.09
Nodes (13): DashboardController, ChecklistRecordingService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+5 more)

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
Nodes (20): 10. Kebijakan integritas dan penghapusan, 11. Keputusan kebijakan yang disetujui, 1. Tujuan desain, 2. ERD, 3. Aturan relasi dan snapshot, 5.1 `lks_periods`, 5.2 `lks_activities`, 5.3 `period_activities` (+12 more)

### Community 16 - "PeriodMenstruationDispensation"
Cohesion: 0.13
Nodes (5): {closure#35}(), {closure#25}(), PeriodHolidaySnapshot, PeriodMenstruationDispensation, PersonalChecklistHistoryTest

### Community 17 - "openAdminFormModal"
Cohesion: 0.12
Nodes (24): Visual foundation: Buku Mutaba'ah, activityAudience(), adminListQuery(), adminOptions(), adminPanel(), audiencePicker(), documentLogoTargets(), formatDateTime() (+16 more)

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
Nodes (11): {closure#11}(), {closure#13}(), {closure#14}(), {closure#16}(), {closure#23}(), {closure#24}(), {closure#5}(), {closure#7}() (+3 more)

### Community 23 - "Panduan Admin Menyiapkan LKS"
Cohesion: 0.11
Nodes (18): 10. Uji siap pakai dari database bersih, 1. Buka Pengaturan, 2. Isi Struktur Organisasi, 3. Buat akun Santri Karya, 4. Atur Aktivitas LKS dan aturan default, 5. Isi Kalender Kerja, 6. Kelola Dokumen dan Tanda Tangan, 7. Buat dan lengkapi periode Draft (+10 more)

### Community 24 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.11
Nodes (17): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}() (+9 more)

### Community 25 - "2026_11_06_000000_add_menstruation_dispensations_to_lks.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 26 - "PeriodController.php"
Cohesion: 0.05
Nodes (8): {closure#10}(), {closure#11}(), {closure#19}(), ActivatePeriodRequest, AddPeriodParticipantRequest, StoreBulkChecklistRequest, StoreChecklistRequest, Illuminate\Foundation\Http\FormRequest

### Community 27 - "personal-checklist-history.test.cjs"
Cohesion: 0.09
Nodes (19): assert, beforeStart, context, controls, dateInput, dialog, fs, history (+11 more)

### Community 28 - "LksCoreTest.php"
Cohesion: 0.14
Nodes (3): ProfileUpdateTest, Illuminate\Support\Facades\Hash, Livewire\Livewire

### Community 29 - "personal-checklist-dialog.browser.test.cjs"
Cohesion: 0.11
Nodes (18): assert, browser, code, context, css, directory, fixture, fs (+10 more)

### Community 30 - "LksExportController.php"
Cohesion: 0.11
Nodes (7): {closure#10}(), {closure#4}(), BaconQrCode\Renderer\Image\SvgImageBackEnd, BaconQrCode\Renderer\ImageRenderer, BaconQrCode\Renderer\RendererStyle\RendererStyle, BaconQrCode\Writer, Barryvdh\DomPDF\Facade\Pdf

### Community 31 - "PasswordResetTest.php"
Cohesion: 0.15
Nodes (6): doSend(), Illuminate\Support\Facades\Mail, Illuminate\Support\Facades\Notification, Symfony\Component\Mailer\Exception\TransportException, Symfony\Component\Mailer\SentMessage, Symfony\Component\Mailer\Transport\AbstractTransport

### Community 32 - "RecapController.php"
Cohesion: 0.09
Nodes (4): {closure#10}(), {closure#20}(), {closure#3}(), {closure#7}()

### Community 33 - "LksPeriod"
Cohesion: 0.14
Nodes (7): ChecklistController, LksPeriod, PeriodParticipantSnapshot, {closure#11}(), {closure#2}(), LksScoreCalculator, EffectiveActivityTargetTest

### Community 34 - "Agent Instructions — Cross-Project Defaults"
Cohesion: 0.13
Nodes (15): Additional skills and tools, Agent Instructions — Cross-Project Defaults, Browser testing and screenshots, Bug fixes, Change boundaries, Clarification and project context, Data and database protection, Docker rules (+7 more)

### Community 35 - "web.php"
Cohesion: 0.13
Nodes (7): DocumentVerificationController, PrototypeDashboardController, {closure#1}(), {closure#1}(), 1. Keputusan utama, Illuminate\Http\Response, Illuminate\Support\Facades\File

### Community 36 - "settings-setup.test.cjs"
Cohesion: 0.17
Nodes (10): assert, context, empty, filtered, fs, query, setup, slice() (+2 more)

### Community 37 - "Tech Stack — LKS Santri Karya"
Cohesion: 0.08
Nodes (20): PeriodSpreadsheetController, LksSpreadsheetWriter, ExampleTest, LksSpreadsheetWriterTest, 2. Mengapa stack ini, 3. Paket dan kemampuan platform, 4. Standar engineering, 5. Lingkungan lokal (+12 more)

### Community 39 - "applyViewerIdentity"
Cohesion: 0.11
Nodes (34): apiError(), applyViewerIdentity(), canOpenView(), canUsePersonalLks(), canView(), dashboardNotice(), displayRole(), hasConfiguredRole() (+26 more)

### Community 40 - "showToast"
Cohesion: 0.17
Nodes (23): apiFormError(), confirmAction(), csvPercentageNumber(), departmentLogoPlan(), downloadAdminAnnualStatement(), downloadCsv(), downloadHistoryStatement(), downloadPdfPreview() (+15 more)

### Community 43 - "scripts"
Cohesion: 0.15
Nodes (13): scripts, ci:check, dev, lint, lint:check, post-autoload-dump, post-create-project-cmd, post-root-package-install (+5 more)

### Community 45 - "ref_node_assert"
Cohesion: 0.14
Nodes (12): assert, context, fs, slice(), source, vm, assert, fs (+4 more)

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
Cohesion: 0.08
Nodes (14): PasswordConfirmationTest, RegistrationTest, TwoFactorChallengeTest, DashboardTest, DatabaseSeederTest, ExampleTest, TestCase, Illuminate\Auth\Events\Verified (+6 more)

### Community 52 - "require"
Cohesion: 0.20
Nodes (10): require, barryvdh/laravel-dompdf, laravel/chisel, laravel/fortify, laravel/framework, laravel/tinker, livewire/blaze, livewire/flux (+2 more)

### Community 53 - "UniqueEmailAddress"
Cohesion: 0.31
Nodes (3): ProfileValidationRules, UniqueEmailAddress, Illuminate\Contracts\Validation\ValidationRule

### Community 54 - "Illuminate\Support\Collection"
Cohesion: 0.14
Nodes (8): {closure#6}(), {closure#15}(), {closure#22}(), {closure#24}(), LksParticipantRanking, {closure#12}(), LksParticipantRankingTest, Illuminate\Support\Collection

### Community 55 - "Closure"
Cohesion: 0.17
Nodes (7): EnsurePasswordChanged, EnsureUserIsActive, ThrottlePasswordResetRequests, Closure, Illuminate\Support\Facades\Auth, Illuminate\Support\Facades\RateLimiter, Symfony\Component\HttpFoundation\Response

### Community 56 - "PasswordValidationRules"
Cohesion: 0.22
Nodes (6): CreateNewUser, ResetUserPassword, PasswordValidationRules, Illuminate\Support\Facades\Validator, Laravel\Fortify\Contracts\CreatesNewUsers, Laravel\Fortify\Contracts\ResetsUserPasswords

### Community 57 - "document-logo.test.cjs"
Cohesion: 0.22
Nodes (7): assert, code, fs, source, start, vm, ref_node_vm

### Community 58 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.11
Nodes (6): {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}(), {closure#2}(), Illuminate\Support\Facades\Schema

### Community 59 - "Referensi Rumus LKS"
Cohesion: 0.20
Nodes (9): Aktivitas dan rumus matriks, Aturan tambahan sistem, Catatan validasi spreadsheet, Parameter aktivitas dan cakupan kelompok, Penerapan pada sistem, Referensi Rumus LKS, Rumus lembar kendali individu, Rumus rekap organisasi (+1 more)

### Community 60 - "report-pdf-controls.test.cjs"
Cohesion: 0.12
Nodes (15): assert, container, context, department, elements, empty, fs, html (+7 more)

### Community 61 - "GenericFailedPasswordResetLinkResponse"
Cohesion: 0.40
Nodes (3): GenericFailedPasswordResetLinkResponse, Illuminate\Support\Facades\Password, Laravel\Fortify\Contracts\FailedPasswordResetLinkRequestResponse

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

### Community 67 - "PeriodActivity"
Cohesion: 0.11
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), PeriodActivity, PeriodActivityRuleTest

### Community 68 - "Illuminate\Database\Eloquent\Concerns\HasUuids"
Cohesion: 0.07
Nodes (8): {closure#1}(), Role, 4.5 `teams`, Illuminate\Database\Eloquent\Concerns\HasUuids, Illuminate\Database\Eloquent\Model, Illuminate\Database\Eloquent\Relations\BelongsTo, Illuminate\Database\Eloquent\Relations\HasMany, self

### Community 69 - "applyDashboard"
Cohesion: 0.14
Nodes (25): applyDashboard(), bulkChecklistMonths(), dateInputValue(), finishInitialBoot(), formatDate(), hidePageProgress(), ledgerDays(), ledgerDispensedDates() (+17 more)

### Community 70 - "UserFactory.php"
Cohesion: 0.31
Nodes (3): UserFactory, Illuminate\Database\Eloquent\Factories\Factory, static

### Community 72 - "Illuminate\Support\Str"
Cohesion: 0.24
Nodes (5): DatabaseSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Seeder, Illuminate\Support\Str, Pdo\Mysql

### Community 73 - "2026_09_29_000001_create_lks_configuration_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 74 - "Illuminate\Http\JsonResponse"
Cohesion: 0.16
Nodes (4): AccountController, PeriodController, RecapController, Illuminate\Http\JsonResponse

### Community 75 - "2026_09_29_000000_create_lks_identity_and_organization_tables.php"
Cohesion: 0.25
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 76 - "Controller"
Cohesion: 0.29
Nodes (4): Controller, DepartmentLogoController, Illuminate\Support\Facades\Storage, Symfony\Component\HttpFoundation\StreamedResponse

### Community 77 - "Frontend Design — LKS Santri Karya"
Cohesion: 0.33
Nodes (5): App shell and navigation, Direction contract, Frontend Design — LKS Santri Karya, Responsive and state rules, Screen inventory

### Community 78 - "Frontend Design — MT LKS"
Cohesion: 0.33
Nodes (5): App shell and navigation, Direction contract, Frontend Design — MT LKS, Responsive and state rules, Screen inventory

### Community 79 - "DocumentLogoTest.php"
Cohesion: 0.09
Nodes (9): LksDocumentVerification, LksSummaryVerification, ScopedPeriodPdfTest, {closure#1}(), SummaryVerificationTest, IndividualPdfTemplateTest, Illuminate\Foundation\Testing\DatabaseTransactions, Illuminate\Http\UploadedFile (+1 more)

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

### Community 86 - "2026_10_08_000000_create_document_signatories_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 90 - "User"
Cohesion: 0.07
Nodes (16): User, LksPeriodPolicy, PeriodParticipantSnapshotPolicy, EmailVerificationTest, SecurityTest, Illuminate\Database\Eloquent\Attributes\Fillable, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Database\Eloquent\Builder (+8 more)

### Community 91 - "Panduan Resend untuk Email Reset Password"
Cohesion: 0.40
Nodes (4): Konfigurasi production, Panduan Resend untuk Email Reset Password, Persiapan di Resend, Terapkan dan verifikasi

### Community 92 - "Ekspor PDF LKS"
Cohesion: 0.40
Nodes (4): Akses dan preview, Dokumen dan verifikasi QR, Ekspor PDF LKS, Rekomendasi otomatis

### Community 93 - "MenstruationDispensationController"
Cohesion: 0.29
Nodes (3): {closure#1}(), {closure#2}(), MenstruationDispensationController

### Community 94 - "⚡two-factor-setup-modal.blade.php"
Cohesion: 0.50
Nodes (3): confirmTwoFactor, resetVerification, showVerificationIfNecessary

### Community 106 - "README.md"
Cohesion: 0.15
Nodes (7): Authentication, Dashboard reporting, MT LKS terminology, Rincian target capaian, Typography and product identity, Penjelasan target pada rekap, Penjelasan target pada rekap

### Community 145 - "2026_11_06_010000_separate_magang_rules_and_add_employment_start_dates.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 148 - "persistChecklist"
Cohesion: 0.15
Nodes (17): activityRuleLabel(), activityScheduleLabel(), checkIcon(), checklistSaveErrorKey(), periodCategoryRules(), persistChecklist(), recordingUnavailableLabel(), recordingUnavailableReason() (+9 more)

### Community 150 - "Product"
Cohesion: 0.13
Nodes (14): Sistem LKS Santri Karya, Accessibility & Inclusion, Brand Commitments, Capabilities and Constraints, Evidence on Hand, MT LKS Terminology, Operating Context, Platform (+6 more)

### Community 152 - "DocumentSignatories"
Cohesion: 0.21
Nodes (3): {closure#2}(), {closure#3}(), DocumentSignatories

### Community 157 - "Fitur utama"
Cohesion: 0.15
Nodes (13): Akun dan keamanan, Cara kerja singkat, Di luar cakupan, Dokumen resmi, Dokumentasi, Fitur utama, Istilah, MT LKS — Mentoring Spiritual (+5 more)

### Community 158 - "sidebar-nav.test.cjs"
Cohesion: 0.22
Nodes (8): assert, context, fs, period, slice(), source, summary, vm

### Community 163 - "ResetPasswordNotification"
Cohesion: 0.38
Nodes (3): ResetPasswordNotification, Illuminate\Auth\Notifications\ResetPassword, Illuminate\Notifications\Messages\MailMessage

### Community 165 - "Logout.php"
Cohesion: 0.47
Nodes (4): Logout, Illuminate\Http\RedirectResponse, Illuminate\Support\Facades\Session, Livewire\Features\SupportRedirects\Redirector

### Community 166 - "AppServiceProvider.php"
Cohesion: 0.15
Nodes (9): ActiveUserProvider, AppServiceProvider, {closure#1}(), {closure#2}(), Carbon\CarbonImmutable, Illuminate\Auth\EloquentUserProvider, Illuminate\Support\Facades\Date, Illuminate\Support\ServiceProvider (+1 more)

### Community 168 - "11. Rekap"
Cohesion: 0.40
Nodes (5): 11. Rekap, Grafik departemen, Rekap departemen, Rekap Ikhwan dan Akhwat, Rekap leader

### Community 170 - "4. Pengguna dan hak akses"
Cohesion: 0.50
Nodes (4): 4.1 Santri Karya, 4.2 Leader, 4.3 Admin, 4. Pengguna dan hak akses

## Knowledge Gaps
- **409 isolated node(s):** `$schema`, `name`, `type`, `description`, `keywords` (+404 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 849 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **79 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Dashboard reporting` connect `README.md` to `openAdminFormModal`?**
  _High betweenness centrality (0.173) - this node is a cross-community bridge._
- **Why does `Visual foundation: Buku Mutaba'ah` connect `openAdminFormModal` to `README.md`?**
  _High betweenness centrality (0.171) - this node is a cross-community bridge._
- **Why does `PeriodParticipantSnapshot` connect `LksPeriod` to `LksCoreTest`, `LksChecklist`, `AuditLog`, `Illuminate\Support\Carbon`, `PeriodMenstruationDispensation`, `OrganizationController.php`, `LksExportController`, `PeriodController.php`, `LksCoreTest.php`, `LksExportController.php`, `PeriodActivationService`, `DepartmentLogoTest`, `FortifyServiceProvider.php`, `PeriodActivity`, `Illuminate\Database\Eloquent\Concerns\HasUuids`, `DocumentLogoTest.php`, `OrganizationController`, `User`, `MenstruationDispensationController`?**
  _High betweenness centrality (0.139) - this node is a cross-community bridge._
- **What connects `$schema`, `name`, `type` to the rest of the system?**
  _409 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `LksCoreTest` be split into smaller, more focused modules?**
  _Cohesion score 0.06425396825396826 - nodes in this community are weakly interconnected._
- **Should `frontend/app.js` be split into smaller, more focused modules?**
  _Cohesion score 0.03942307692307692 - nodes in this community are weakly interconnected._
- **Should `package.json` be split into smaller, more focused modules?**
  _Cohesion score 0.06439393939393939 - nodes in this community are weakly interconnected._