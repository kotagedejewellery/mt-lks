# Graph Report - lks-mantee  (2026-12-24)

## Corpus Check
- 224 files · ~141,303 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 30 file(s) not represented in the graph (top: (none) 18, .css 6, .example 2)

## Summary
- 2038 nodes · 4517 edges · 173 communities (96 shown, 77 thin omitted)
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
- LksScoreCalculator.php
- 4. Tabel master identitas dan organisasi
- Product Requirements Document
- DocumentSignatory
- Illuminate\Http\Request
- Illuminate\Support\Carbon
- escapeHtml
- task
- spreadsheet-preview.browser.test.cjs
- spin
- leader-report.test.cjs
- multiselect
- Database Design — LKS Santri Karya
- User.php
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
- LksPeriod
- Agent Instructions — Cross-Project Defaults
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
- ActiveUserProvider
- FortifyServiceProvider.php
- composer.json
- require-dev
- web.php
- Illuminate\Foundation\Testing\RefreshDatabase
- require
- openBulkChecklist
- Illuminate\Support\Collection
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
- UserFactory.php
- PasswordResetTest
- Illuminate\Support\Str
- EmailVerificationTest
- Illuminate\Http\JsonResponse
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
- 0001_01_01_000000_create_users_table.php
- 2026_09_29_000002_create_lks_records_and_audit_tables.php
- .snapshot
- test-personal-history.sh
- OrganizationController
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
- README.md
- 2026_11_06_010000_separate_magang_rules_and_add_employment_start_dates.php
- 2026_12_02_000000_create_lks_summary_verifications_table.php
- persistChecklist
- 2026_12_24_000000_create_document_logos_table.php
- Product
- LksExportController
- DocumentSignatories
- 2026_10_07_010000_assign_leader_to_teams.php
- 2026_12_02_000001_add_summary_verification_scope.php
- 2026_10_07_030000_add_lks_work_calendar.php
- DocumentLogo
- Fitur utama
- sidebar-nav.test.cjs
- PeriodSpreadsheetController.php
- DocumentLogoController
- DocumentSignatoryController
- ResetPasswordNotification
- FortifyServiceProvider
- Logout.php
- AppServiceProvider.php
- TestCase.php
- 11. Rekap
- 7. Buat dan lengkapi periode Draft
- 4. Pengguna dan hak akses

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

## Communities (173 total, 77 thin omitted)

### Community 0 - "LksCoreTest"
Cohesion: 0.05
Nodes (7): Department, LksActivity, SantriProfile, Team, DepartmentLogoTest, LksCoreTest, SantriProfileCategoryTest

### Community 1 - "frontend/app.js"
Cohesion: 0.04
Nodes (53): accountPasswordField(), activePeriodActivities, adminAnnualDefaultRange, adminAnnualRange, adminAnnualYears, adminFormDialog, adminFormDialogContent, adminListState (+45 more)

### Community 2 - "package.json"
Cohesion: 0.06
Nodes (30): dependencies, concurrently, @laravel/passkeys, laravel-vite-plugin, tailwindcss, @tailwindcss/vite, vite, vite-plus (+22 more)

### Community 3 - "LksScoreCalculator.php"
Cohesion: 0.10
Nodes (6): {closure#11}(), {closure#2}(), {closure#6}(), {closure#7}(), Sistem LKS Santri Karya, MT LKS Terminology

### Community 4 - "4. Tabel master identitas dan organisasi"
Cohesion: 0.20
Nodes (6): 4.2 `roles`, 4.3 `user_roles`, 4.4 `departments`, 4.5 `teams`, 4.6 `santri_profiles`, 4. Tabel master identitas dan organisasi

### Community 5 - "Product Requirements Document"
Cohesion: 0.11
Nodes (19): 10. Halaman LKS individu, 12. Alur utama, 13. Functional requirements, 14. Business rules, 15. Halaman minimum, 16. Dashboard, 17. Non-functional requirements, 18. Acceptance criteria (+11 more)

### Community 6 - "DocumentSignatory"
Cohesion: 0.17
Nodes (3): DocumentSignatory, {closure#6}(), DepartmentSignatoryTest

### Community 8 - "Illuminate\Support\Carbon"
Cohesion: 0.20
Nodes (10): ChecklistRecordingService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+2 more)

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

### Community 16 - "User.php"
Cohesion: 0.10
Nodes (14): 4.1 `users`, Illuminate\Database\Eloquent\Attributes\Fillable, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Database\Eloquent\Builder, Illuminate\Database\Eloquent\Casts\Attribute, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Database\Eloquent\Relations\BelongsToMany, Illuminate\Database\Eloquent\Relations\HasOne (+6 more)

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
Nodes (11): {closure#11}(), {closure#13}(), {closure#14}(), {closure#16}(), {closure#23}(), {closure#24}(), {closure#5}(), {closure#7}() (+3 more)

### Community 23 - "Panduan Admin Menyiapkan LKS"
Cohesion: 0.14
Nodes (14): 10. Uji siap pakai dari database bersih, 1. Buka Pengaturan, 2. Isi Struktur Organisasi, 3. Buat akun Santri Karya, 4. Atur Aktivitas LKS dan aturan default, 5. Isi Kalender Kerja, 6. Kelola Dokumen dan Tanda Tangan, 8. Checklist sebelum klik Aktifkan (+6 more)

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
Cohesion: 0.10
Nodes (17): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#38}(), {closure#40}(), AuditLog (+9 more)

### Community 29 - "personal-checklist-dialog.browser.test.cjs"
Cohesion: 0.11
Nodes (18): assert, browser, code, context, css, directory, fixture, fs (+10 more)

### Community 30 - "LksExportController.php"
Cohesion: 0.11
Nodes (7): {closure#10}(), {closure#4}(), BaconQrCode\Renderer\Image\SvgImageBackEnd, BaconQrCode\Renderer\ImageRenderer, BaconQrCode\Renderer\RendererStyle\RendererStyle, BaconQrCode\Writer, Barryvdh\DomPDF\Facade\Pdf

### Community 31 - "PasswordResetTest.php"
Cohesion: 0.14
Nodes (7): doSend(), Illuminate\Foundation\Http\Middleware\PreventRequestForgery, Illuminate\Support\Facades\Mail, Illuminate\Support\Facades\Notification, Symfony\Component\Mailer\Exception\TransportException, Symfony\Component\Mailer\SentMessage, Symfony\Component\Mailer\Transport\AbstractTransport

### Community 32 - "RecapController.php"
Cohesion: 0.09
Nodes (4): {closure#10}(), {closure#20}(), {closure#3}(), {closure#7}()

### Community 33 - "LksPeriod"
Cohesion: 0.10
Nodes (6): LksPeriod, PeriodActivity, PeriodParticipantSnapshot, LksScoreCalculator, PersonalChecklistHistoryTest, EffectiveActivityTargetTest

### Community 34 - "Agent Instructions — Cross-Project Defaults"
Cohesion: 0.13
Nodes (15): Additional skills and tools, Agent Instructions — Cross-Project Defaults, Browser testing and screenshots, Bug fixes, Change boundaries, Clarification and project context, Data and database protection, Docker rules (+7 more)

### Community 35 - "Controller"
Cohesion: 0.15
Nodes (7): Controller, DocumentVerificationController, PrototypeDashboardController, {closure#1}(), 1. Keputusan utama, Illuminate\Http\Response, Illuminate\Support\Facades\File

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

### Community 46 - "ActiveUserProvider"
Cohesion: 0.40
Nodes (3): ActiveUserProvider, {closure#1}(), Illuminate\Auth\EloquentUserProvider

### Community 47 - "FortifyServiceProvider.php"
Cohesion: 0.11
Nodes (17): GenericFailedPasswordResetLinkResponse, PeriodParticipantSnapshotPolicy, {closure#1}(), {closure#10}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}() (+9 more)

### Community 48 - "composer.json"
Cohesion: 0.17
Nodes (11): autoload-dev, psr-4, description, keywords, license, minimum-stability, name, prefer-stable (+3 more)

### Community 49 - "require-dev"
Cohesion: 0.17
Nodes (12): require-dev, fakerphp/faker, larastan/larastan, laravel/pail, laravel/pao, laravel/pint, laravel/sail, mockery/mockery (+4 more)

### Community 50 - "web.php"
Cohesion: 0.15
Nodes (3): DashboardController, {closure#1}(), Illuminate\Support\Facades\Route

### Community 51 - "Illuminate\Foundation\Testing\RefreshDatabase"
Cohesion: 0.08
Nodes (10): PasswordConfirmationTest, RegistrationTest, TwoFactorChallengeTest, DashboardTest, DatabaseSeederTest, ExampleTest, Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Support\Facades\Hash (+2 more)

### Community 52 - "require"
Cohesion: 0.20
Nodes (10): require, barryvdh/laravel-dompdf, laravel/chisel, laravel/fortify, laravel/framework, laravel/tinker, livewire/blaze, livewire/flux (+2 more)

### Community 53 - "openBulkChecklist"
Cohesion: 0.24
Nodes (10): activityRuleLabel(), activityScheduleLabel(), markBulkChecklistInvalidDates(), openBulkChecklist(), renderBulkChecklistCalendar(), selectedBulkDates(), setAllBulkChecklistDates(), showBulkChecklistMonth() (+2 more)

### Community 54 - "Illuminate\Support\Collection"
Cohesion: 0.13
Nodes (7): {closure#6}(), {closure#15}(), {closure#22}(), {closure#24}(), {closure#12}(), LksParticipantRankingTest, Illuminate\Support\Collection

### Community 55 - "Closure"
Cohesion: 0.17
Nodes (7): EnsurePasswordChanged, EnsureUserIsActive, ThrottlePasswordResetRequests, Closure, Illuminate\Support\Facades\Auth, Illuminate\Support\Facades\RateLimiter, Symfony\Component\HttpFoundation\Response

### Community 56 - "PasswordValidationRules"
Cohesion: 0.13
Nodes (9): CreateNewUser, ResetUserPassword, PasswordValidationRules, ProfileValidationRules, UniqueEmailAddress, Illuminate\Contracts\Validation\ValidationRule, Illuminate\Support\Facades\Validator, Laravel\Fortify\Contracts\CreatesNewUsers (+1 more)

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
Cohesion: 0.22
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), Illuminate\Validation\ValidationException

### Community 68 - "Illuminate\Database\Eloquent\Concerns\HasUuids"
Cohesion: 0.07
Nodes (12): {closure#35}(), {closure#25}(), LksChecklist, PeriodHolidaySnapshot, {closure#1}(), PeriodMenstruationDispensation, Role, Illuminate\Database\Eloquent\Concerns\HasUuids (+4 more)

### Community 69 - "applyDashboard"
Cohesion: 0.16
Nodes (22): applyDashboard(), bulkChecklistMonths(), dateInputValue(), formatDate(), ledgerDays(), ledgerDispensedDates(), loadChecklistCorrectionContext(), localDateValue() (+14 more)

### Community 70 - "UserFactory.php"
Cohesion: 0.31
Nodes (3): UserFactory, Illuminate\Database\Eloquent\Factories\Factory, static

### Community 72 - "Illuminate\Support\Str"
Cohesion: 0.14
Nodes (8): {closure#1}(), {closure#2}(), {closure#3}(), DatabaseSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Seeder, Illuminate\Support\Str, Pdo\Mysql

### Community 73 - "EmailVerificationTest"
Cohesion: 0.18
Nodes (4): EmailVerificationTest, Illuminate\Auth\Events\Verified, Illuminate\Support\Facades\Event, Illuminate\Support\Facades\URL

### Community 74 - "Illuminate\Http\JsonResponse"
Cohesion: 0.12
Nodes (7): AccountController, ChecklistController, PeriodController, PeriodSpreadsheetController, RecapController, LksParticipantRanking, Illuminate\Http\JsonResponse

### Community 75 - "2026_09_29_000000_create_lks_identity_and_organization_tables.php"
Cohesion: 0.25
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 76 - "DepartmentLogoController.php"
Cohesion: 0.33
Nodes (3): DepartmentLogoController, Illuminate\Support\Facades\Storage, Symfony\Component\HttpFoundation\StreamedResponse

### Community 77 - "Frontend Design — LKS Santri Karya"
Cohesion: 0.33
Nodes (5): App shell and navigation, Direction contract, Frontend Design — LKS Santri Karya, Responsive and state rules, Screen inventory

### Community 78 - "Frontend Design — MT LKS"
Cohesion: 0.33
Nodes (5): App shell and navigation, Direction contract, Frontend Design — MT LKS, Responsive and state rules, Screen inventory

### Community 79 - "TestCase"
Cohesion: 0.06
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
Cohesion: 0.09
Nodes (5): User, LksPeriodPolicy, AuthenticationTest, ProfileUpdateTest, SecurityTest

### Community 91 - "Panduan Resend untuk Email Reset Password"
Cohesion: 0.40
Nodes (4): Konfigurasi production, Panduan Resend untuk Email Reset Password, Persiapan di Resend, Terapkan dan verifikasi

### Community 92 - "Ekspor PDF LKS"
Cohesion: 0.40
Nodes (4): Akses dan preview, Dokumen dan verifikasi QR, Ekspor PDF LKS, Rekomendasi otomatis

### Community 93 - "MenstruationDispensationController.php"
Cohesion: 0.27
Nodes (3): {closure#1}(), {closure#2}(), MenstruationDispensationController

### Community 94 - "⚡two-factor-setup-modal.blade.php"
Cohesion: 0.50
Nodes (3): confirmTwoFactor, resetVerification, showVerificationIfNecessary

### Community 106 - "README.md"
Cohesion: 0.18
Nodes (6): Authentication, Dashboard reporting, MT LKS terminology, Rincian target capaian, Typography and product identity, Penjelasan target pada rekap

### Community 145 - "2026_11_06_010000_separate_magang_rules_and_add_employment_start_dates.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 148 - "persistChecklist"
Cohesion: 0.21
Nodes (13): checkIcon(), checklistSaveErrorKey(), persistChecklist(), recordingUnavailableLabel(), recordingUnavailableReason(), renderFullCheck(), renderLedgerPast(), renderQuickCheck() (+5 more)

### Community 150 - "Product"
Cohesion: 0.14
Nodes (13): Accessibility & Inclusion, Brand Commitments, Capabilities and Constraints, Evidence on Hand, Operating Context, Penjelasan target pada rekap, Platform, Positioning (+5 more)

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
Cohesion: 0.24
Nodes (6): AppServiceProvider, {closure#2}(), Carbon\CarbonImmutable, Illuminate\Support\Facades\Date, Illuminate\Support\ServiceProvider, Illuminate\Validation\Rules\Password

### Community 168 - "11. Rekap"
Cohesion: 0.40
Nodes (5): 11. Rekap, Grafik departemen, Rekap departemen, Rekap Ikhwan dan Akhwat, Rekap leader

### Community 169 - "7. Buat dan lengkapi periode Draft"
Cohesion: 0.50
Nodes (4): 7. Buat dan lengkapi periode Draft, Periksa aktivitas periode, Periksa hari efektif dan libur periode, Peserta periode

### Community 170 - "4. Pengguna dan hak akses"
Cohesion: 0.50
Nodes (4): 4.1 Santri Karya, 4.2 Leader, 4.3 Admin, 4. Pengguna dan hak akses

## Knowledge Gaps
- **409 isolated node(s):** `$schema`, `name`, `type`, `description`, `keywords` (+404 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 845 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **77 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Dashboard reporting` connect `README.md` to `openAdminFormModal`?**
  _High betweenness centrality (0.183) - this node is a cross-community bridge._
- **Why does `Visual foundation: Buku Mutaba'ah` connect `openAdminFormModal` to `README.md`?**
  _High betweenness centrality (0.182) - this node is a cross-community bridge._
- **Why does `PeriodParticipantSnapshot` connect `LksPeriod` to `LksCoreTest`, `LksScoreCalculator.php`, `Illuminate\Support\Carbon`, `OrganizationController.php`, `LksExportController`, `PeriodController.php`, `DocumentLogo`, `AuditLog`, `LksExportController.php`, `Controller`, `PeriodActivationService`, `FortifyServiceProvider.php`, `ChecklistController.php`, `Illuminate\Database\Eloquent\Concerns\HasUuids`, `Illuminate\Http\JsonResponse`, `TestCase`, `.snapshot`, `OrganizationController`, `MenstruationDispensationController.php`?**
  _High betweenness centrality (0.166) - this node is a cross-community bridge._
- **What connects `$schema`, `name`, `type` to the rest of the system?**
  _409 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `LksCoreTest` be split into smaller, more focused modules?**
  _Cohesion score 0.05158242796410014 - nodes in this community are weakly interconnected._
- **Should `frontend/app.js` be split into smaller, more focused modules?**
  _Cohesion score 0.043233082706766915 - nodes in this community are weakly interconnected._
- **Should `package.json` be split into smaller, more focused modules?**
  _Cohesion score 0.06439393939393939 - nodes in this community are weakly interconnected._