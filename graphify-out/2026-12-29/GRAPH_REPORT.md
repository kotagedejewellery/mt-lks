# Graph Report - lks-mantee  (2026-12-29)

## Corpus Check
- 231 files · ~147,771 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 30 file(s) not represented in the graph (top: (none) 18, .css 6, .example 2)

## Summary
- 2165 nodes · 4880 edges · 183 communities (100 shown, 83 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 51 edges (avg confidence: 0.9)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `fb24dde1`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- LksCoreTest
- frontend/app.js
- package.json
- LksChecklist
- User.php
- Product Requirements Document
- AuditLog.php
- PeriodConfigurationController
- Illuminate\Support\Carbon
- escapeHtml
- task
- spreadsheet-preview.browser.test.cjs
- spin
- leader-report.test.cjs
- multiselect
- MentorAccessTest
- Illuminate\Database\Eloquent\Relations\BelongsTo
- openAdminFormModal
- Architecture System — LKS Santri Karya
- OrganizationController.php
- apiError
- Illuminate\Database\Migrations\Migration
- PeriodConfigurationController.php
- Panduan Admin Menyiapkan LKS
- DocumentLogoTest.php
- 2026_11_06_000000_add_menstruation_dispensations_to_lks.php
- PeriodController.php
- personal-checklist-history.test.cjs
- mentor-access.test.cjs
- personal-checklist-dialog.browser.test.cjs
- LksExportController.php
- PasswordResetTest.php
- RecapController.php
- PeriodActivity
- Agent Instructions — Cross-Project Defaults
- Illuminate\Http\Response
- settings-setup.test.cjs
- Tech Stack — LKS Santri Karya
- artisan
- applyViewerIdentity
- showToast
- BrandScopeTest
- LksPeriod
- scripts
- .calculate
- department-logo.test.cjs
- brand-scope.test.cjs
- FortifyServiceProvider.php
- composer.json
- require-dev
- 2026_09_29_000000_create_lks_identity_and_organization_tables.php
- TestCase
- require
- PeriodParticipantSnapshot
- Illuminate\Support\Collection
- UniqueEmailAddress
- PasswordValidationRules
- ref_node_assert
- Illuminate\Support\Facades\Schema
- Referensi Rumus LKS
- report-pdf-controls.test.cjs
- Department
- ⚡security.blade.php
- bootstrap/app.php
- 2026_10_08_010000_add_recommendation_snapshot_to_period_participant_snapshots.php
- config
- personal-ledger.test.cjs
- Illuminate\Database\Eloquent\Relations\HasMany
- Illuminate\Database\Eloquent\Concerns\HasUuids
- applyDashboard
- UserFactory.php
- PasswordResetTest
- Illuminate\Support\Facades\DB
- 2026_09_29_000001_create_lks_configuration_tables.php
- Illuminate\Http\JsonResponse
- Illuminate\Database\Schema\Blueprint
- Controller
- Frontend Design — LKS Santri Karya
- Frontend Design — MT LKS
- Role
- psr-4
- laravel
- logging.php
- 2026_09_29_000003_apply_approved_lks_policy_schema.php
- openBulkChecklist
- 2026_10_08_000000_create_document_signatories_table.php
- 0001_01_01_000001_create_cache_table.php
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
- README.md
- 2026_10_15_000000_add_magang_targets_to_lks_rules.php
- 2025_08_14_170933_add_two_factor_columns_to_users_table.php
- EmailVerificationTest
- ChecklistController.php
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
- LksDocumentVerification
- DocumentLogoController
- DocumentSignatoryController
- GenericFailedPasswordResetLinkResponse
- FortifyServiceProvider
- Logout.php
- AppServiceProvider.php
- 2026-09-29T06-52-35Z__frontend-index-html.md
- 11. Rekap
- 2026_12_24_000001_add_partner_logo_path_to_departments_table.php
- 4. Pengguna dan hak akses
- PeriodParticipantSnapshot.php
- 2026_10_29_000001_add_target_proration_enabled_to_lks_periods_table.php
- 0001_01_01_000000_create_users_table.php
- 2026_11_06_010000_separate_magang_rules_and_add_employment_start_dates.php
- LksSummaryVerification
- 2026_12_10_000000_add_logo_path_to_departments_table.php
- 2026_12_29_000000_add_oversees_department_to_santri_profiles.php
- downloadHistoryStatement
- 2026_11_30_000000_add_report_exclusion_to_period_participants.php
- 2026_12_02_000002_add_weekly_target_capacity_to_lks_periods.php

## God Nodes (most connected - your core abstractions)
1. `User` - 136 edges
2. `LksPeriod` - 135 edges
3. `LksCoreTest` - 110 edges
4. `PeriodParticipantSnapshot` - 105 edges
5. `PeriodActivity` - 88 edges
6. `Department` - 71 edges
7. `escapeHtml()` - 60 edges
8. `TestCase` - 57 edges
9. `AuditLog` - 51 edges
10. `LksScoreCalculator` - 49 edges

## Surprising Connections (you probably didn't know these)
- `4.2 Organization` --references--> `LksExportController`  [INFERRED]
  docs/Architecture System.md → backend/app/Http/Controllers/Lks/LksExportController.php
- `6. Deployment awal` --references--> `ResetPasswordNotification`  [INFERRED]
  docs/Tech Stack.md → backend/app/Notifications/ResetPasswordNotification.php
- `4.4 Reporting` --references--> `LksScoreCalculator`  [INFERRED]
  docs/Architecture System.md → backend/app/Services/LksScoreCalculator.php
- `7. Rumus perhitungan` --references--> `LksScoreCalculator`  [INFERRED]
  docs/Database Design.md → backend/app/Services/LksScoreCalculator.php
- `Supporting Evidence` --references--> `todayIso()`  [INFERRED]
  .impeccable/critique/2026-09-29T06-52-35Z__frontend-index-html.md → frontend/app.js

## Import Cycles
- None detected.

## Communities (183 total, 83 thin omitted)

### Community 0 - "LksCoreTest"
Cohesion: 0.06
Nodes (6): {closure#26}(), LksActivity, SantriProfile, Team, LksCoreTest, SantriProfileCategoryTest

### Community 1 - "frontend/app.js"
Cohesion: 0.04
Nodes (61): Visual foundation: Buku Mutaba'ah, activePeriodActivities, adminAnnualDefaultRange, adminAnnualRange, adminAnnualYears, adminFormDialog, adminFormDialogContent, adminFormSnapshot() (+53 more)

### Community 2 - "package.json"
Cohesion: 0.06
Nodes (30): dependencies, concurrently, @laravel/passkeys, laravel-vite-plugin, tailwindcss, @tailwindcss/vite, vite, vite-plus (+22 more)

### Community 3 - "LksChecklist"
Cohesion: 0.13
Nodes (3): LksChecklist, {closure#6}(), {closure#7}()

### Community 4 - "User.php"
Cohesion: 0.11
Nodes (13): 4.1 `users`, Illuminate\Database\Eloquent\Attributes\Fillable, Illuminate\Database\Eloquent\Attributes\Hidden, Illuminate\Database\Eloquent\Casts\Attribute, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Database\Eloquent\Relations\BelongsToMany, Illuminate\Database\Eloquent\Relations\HasOne, Illuminate\Foundation\Auth\User (+5 more)

### Community 5 - "Product Requirements Document"
Cohesion: 0.10
Nodes (20): 10. Halaman LKS individu, 12. Alur utama, 13. Functional requirements, 14. Business rules, 15. Halaman minimum, 16. Dashboard, 17. Non-functional requirements, 18. Acceptance criteria (+12 more)

### Community 8 - "Illuminate\Support\Carbon"
Cohesion: 0.18
Nodes (11): ChecklistRecordingService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+3 more)

### Community 9 - "escapeHtml"
Cohesion: 0.11
Nodes (46): canUsePersonalLks(), dashboardSummaryData(), departmentFollowUpActivityNames(), departmentReportGroups(), escapeHtml(), initials(), lksCategory(), lksCategoryLabel() (+38 more)

### Community 11 - "spreadsheet-preview.browser.test.cjs"
Cohesion: 0.11
Nodes (18): assert, browser, css, directory, fixture, fs, handler, handlerEnd (+10 more)

### Community 13 - "leader-report.test.cjs"
Cohesion: 0.09
Nodes (21): assert, context, fs, genderTrend, grid, html, leaders, missingLeader (+13 more)

### Community 15 - "MentorAccessTest"
Cohesion: 0.08
Nodes (26): MentorAccessTest, 10. Kebijakan integritas dan penghapusan, 11. Keputusan kebijakan yang disetujui, 1. Tujuan desain, 2. ERD, 3. Aturan relasi dan snapshot, 4.3 `user_roles`, 4.4 `departments` (+18 more)

### Community 16 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.13
Nodes (3): {closure#1}(), Illuminate\Database\Eloquent\Relations\BelongsTo, self

### Community 17 - "openAdminFormModal"
Cohesion: 0.12
Nodes (29): activityAudience(), activityRuleLabel(), activityScheduleLabel(), adminOptions(), adminPanel(), audiencePicker(), brandOversightField(), brandPicker() (+21 more)

### Community 18 - "Architecture System — LKS Santri Karya"
Cohesion: 0.09
Nodes (21): 10. Batas evolusi, 1. Ringkasan arsitektur, 2. Prinsip arsitektur, 3. Batas modul, 4.1 Identity & Access, 4.2 Organization, 4.3 LKS Domain, 4.4 Reporting (+13 more)

### Community 19 - "OrganizationController.php"
Cohesion: 0.05
Nodes (5): {closure#19}(), {closure#29}(), {closure#30}(), {closure#35}(), {closure#37}()

### Community 20 - "apiError"
Cohesion: 0.19
Nodes (15): apiError(), clearPdfPreview(), dashboardNotice(), loadDepartmentTrendWindow(), loadHistory(), loadHistoryRecap(), loadPersonalChecklistHistory(), openPdfPreview() (+7 more)

### Community 21 - "Illuminate\Database\Migrations\Migration"
Cohesion: 0.09
Nodes (4): {closure#1}(), {closure#1}(), {closure#1}(), Illuminate\Database\Migrations\Migration

### Community 22 - "PeriodConfigurationController.php"
Cohesion: 0.07
Nodes (13): {closure#11}(), {closure#14}(), {closure#15}(), {closure#17}(), {closure#24}(), {closure#25}(), {closure#26}(), {closure#5}() (+5 more)

### Community 23 - "Panduan Admin Menyiapkan LKS"
Cohesion: 0.11
Nodes (18): 10. Uji siap pakai dari database bersih, 1. Buka Pengaturan, 2. Isi Struktur Organisasi, 3. Buat akun Santri Karya, 4. Atur Aktivitas LKS dan aturan default, 5. Isi Kalender Kerja, 6. Kelola Dokumen dan Tanda Tangan, 7. Buat dan lengkapi periode Draft (+10 more)

### Community 24 - "DocumentLogoTest.php"
Cohesion: 0.18
Nodes (3): Illuminate\Http\UploadedFile, Illuminate\Support\Facades\Storage, Illuminate\Support\Facades\View

### Community 25 - "2026_11_06_000000_add_menstruation_dispensations_to_lks.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 26 - "PeriodController.php"
Cohesion: 0.05
Nodes (9): {closure#10}(), {closure#11}(), {closure#19}(), {closure#23}(), ActivatePeriodRequest, AddPeriodParticipantRequest, StoreBulkChecklistRequest, StoreChecklistRequest (+1 more)

### Community 27 - "personal-checklist-history.test.cjs"
Cohesion: 0.09
Nodes (19): assert, beforeStart, context, controls, dateInput, dialog, fs, history (+11 more)

### Community 28 - "mentor-access.test.cjs"
Cohesion: 0.20
Nodes (8): assert, context, early, fs, mentee, slice(), source, vm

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

### Community 33 - "PeriodActivity"
Cohesion: 0.12
Nodes (3): PeriodActivity, LksScoreCalculator, EffectiveActivityTargetTest

### Community 34 - "Agent Instructions — Cross-Project Defaults"
Cohesion: 0.13
Nodes (15): Additional skills and tools, Agent Instructions — Cross-Project Defaults, Browser testing and screenshots, Bug fixes, Change boundaries, Clarification and project context, Data and database protection, Docker rules (+7 more)

### Community 35 - "Illuminate\Http\Response"
Cohesion: 0.16
Nodes (6): DocumentVerificationController, PrototypeDashboardController, {closure#1}(), 1. Keputusan utama, Illuminate\Http\Response, Illuminate\Support\Facades\File

### Community 36 - "settings-setup.test.cjs"
Cohesion: 0.17
Nodes (10): assert, context, empty, filtered, fs, query, setup, slice() (+2 more)

### Community 37 - "Tech Stack — LKS Santri Karya"
Cohesion: 0.09
Nodes (19): LksSpreadsheetWriter, ExampleTest, LksSpreadsheetWriterTest, 2. Mengapa stack ini, 3. Paket dan kemampuan platform, 4. Standar engineering, 5. Lingkungan lokal, 6. Deployment awal (+11 more)

### Community 39 - "applyViewerIdentity"
Cohesion: 0.17
Nodes (16): applyViewerIdentity(), canOpenView(), canView(), displayRole(), hasConfiguredRole(), openLocationView(), refreshPageTitle(), renderUnavailableDashboard() (+8 more)

### Community 40 - "showToast"
Cohesion: 0.15
Nodes (29): accountPasswordField(), apiFormError(), brandPickerValue(), brandThresholdPayload(), confirmAction(), departmentLogoPlan(), downloadPdfPreview(), finishInitialBoot() (+21 more)

### Community 42 - "LksPeriod"
Cohesion: 0.21
Nodes (4): LksPeriod, {closure#1}(), {closure#7}(), PeriodActivationService

### Community 43 - "scripts"
Cohesion: 0.15
Nodes (13): scripts, ci:check, dev, lint, lint:check, post-autoload-dump, post-create-project-cmd, post-root-package-install (+5 more)

### Community 45 - "department-logo.test.cjs"
Cohesion: 0.22
Nodes (7): assert, context, fs, slice(), source, vm, ref_node_vm

### Community 46 - "brand-scope.test.cjs"
Cohesion: 0.11
Nodes (17): assert, brandCode, brands, context, form, fs, input(), matrixCode (+9 more)

### Community 47 - "FortifyServiceProvider.php"
Cohesion: 0.19
Nodes (13): {closure#1}(), {closure#10}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+5 more)

### Community 48 - "composer.json"
Cohesion: 0.17
Nodes (11): autoload-dev, psr-4, description, keywords, license, minimum-stability, name, prefer-stable (+3 more)

### Community 49 - "require-dev"
Cohesion: 0.17
Nodes (12): require-dev, fakerphp/faker, larastan/larastan, laravel/pail, laravel/pao, laravel/pint, laravel/sail, mockery/mockery (+4 more)

### Community 50 - "2026_09_29_000000_create_lks_identity_and_organization_tables.php"
Cohesion: 0.25
Nodes (5): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 51 - "TestCase"
Cohesion: 0.07
Nodes (13): PasswordConfirmationTest, RegistrationTest, TwoFactorChallengeTest, DashboardTest, DatabaseSeederTest, ExampleTest, TestCase, Illuminate\Contracts\Validation\UncompromisedVerifier (+5 more)

### Community 52 - "require"
Cohesion: 0.20
Nodes (10): require, barryvdh/laravel-dompdf, laravel/chisel, laravel/fortify, laravel/framework, laravel/tinker, livewire/blaze, livewire/flux (+2 more)

### Community 53 - "PeriodParticipantSnapshot"
Cohesion: 0.13
Nodes (6): {closure#32}(), {closure#27}(), PeriodMenstruationDispensation, PeriodParticipantSnapshot, PersonalChecklistHistoryTest, PeriodActivityRuleTest

### Community 54 - "Illuminate\Support\Collection"
Cohesion: 0.13
Nodes (9): {closure#6}(), {closure#15}(), {closure#22}(), {closure#24}(), {closure#4}(), LksParticipantRanking, {closure#12}(), LksParticipantRankingTest (+1 more)

### Community 55 - "UniqueEmailAddress"
Cohesion: 0.31
Nodes (3): ProfileValidationRules, UniqueEmailAddress, Illuminate\Contracts\Validation\ValidationRule

### Community 56 - "PasswordValidationRules"
Cohesion: 0.24
Nodes (6): CreateNewUser, ResetUserPassword, PasswordValidationRules, Illuminate\Support\Facades\Validator, Laravel\Fortify\Contracts\CreatesNewUsers, Laravel\Fortify\Contracts\ResetsUserPasswords

### Community 57 - "ref_node_assert"
Cohesion: 0.14
Nodes (12): assert, code, fs, source, start, vm, assert, fs (+4 more)

### Community 58 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.12
Nodes (5): {closure#1}(), {closure#1}(), {closure#1}(), {closure#1}(), Illuminate\Support\Facades\Schema

### Community 59 - "Referensi Rumus LKS"
Cohesion: 0.20
Nodes (9): Aktivitas dan rumus matriks, Aturan tambahan sistem, Catatan validasi spreadsheet, Parameter aktivitas dan cakupan kelompok, Penerapan pada sistem, Referensi Rumus LKS, Rumus lembar kendali individu, Rumus rekap organisasi (+1 more)

### Community 60 - "report-pdf-controls.test.cjs"
Cohesion: 0.12
Nodes (15): assert, container, context, department, elements, empty, fs, html (+7 more)

### Community 61 - "Department"
Cohesion: 0.05
Nodes (20): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), AuditLog, Department, DocumentLogo (+12 more)

### Community 62 - "⚡security.blade.php"
Cohesion: 0.25
Nodes (7): pages, partials.settings-heading, closeDeleteModal, confirmDelete({{ $passkey[, deletePasskey, disable, $dispatch(

### Community 63 - "bootstrap/app.php"
Cohesion: 0.12
Nodes (13): EnsurePasswordChanged, EnsureUserIsActive, ThrottlePasswordResetRequests, {closure#1}(), {closure#2}(), {closure#3}(), Closure, Illuminate\Foundation\Application (+5 more)

### Community 65 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 66 - "personal-ledger.test.cjs"
Cohesion: 0.13
Nodes (13): assert, cells, context, days, exempt, fs, head, notExempt (+5 more)

### Community 68 - "Illuminate\Database\Eloquent\Concerns\HasUuids"
Cohesion: 0.18
Nodes (3): PeriodHolidaySnapshot, Illuminate\Database\Eloquent\Concerns\HasUuids, Illuminate\Database\Eloquent\Model

### Community 69 - "applyDashboard"
Cohesion: 0.16
Nodes (22): applyDashboard(), bulkChecklistMonths(), dateInputValue(), formatDate(), ledgerDays(), ledgerDispensedDates(), loadChecklistCorrectionContext(), localDateValue() (+14 more)

### Community 70 - "UserFactory.php"
Cohesion: 0.31
Nodes (3): UserFactory, Illuminate\Database\Eloquent\Factories\Factory, static

### Community 71 - "PasswordResetTest"
Cohesion: 0.10
Nodes (4): ResetPasswordNotification, PasswordResetTest, Illuminate\Auth\Notifications\ResetPassword, Illuminate\Notifications\Messages\MailMessage

### Community 72 - "Illuminate\Support\Facades\DB"
Cohesion: 0.16
Nodes (5): DatabaseSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Seeder, Illuminate\Foundation\Http\Middleware\PreventRequestForgery, Illuminate\Support\Facades\DB

### Community 73 - "2026_09_29_000001_create_lks_configuration_tables.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 74 - "Illuminate\Http\JsonResponse"
Cohesion: 0.15
Nodes (5): AccountController, PeriodController, RecapController, Illuminate\Http\JsonResponse, Illuminate\Validation\ValidationException

### Community 75 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.08
Nodes (23): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}() (+15 more)

### Community 76 - "Controller"
Cohesion: 0.10
Nodes (7): Controller, DashboardController, DepartmentLogoController, PeriodSpreadsheetController, {closure#1}(), Illuminate\Support\Facades\Route, Symfony\Component\HttpFoundation\StreamedResponse

### Community 77 - "Frontend Design — LKS Santri Karya"
Cohesion: 0.33
Nodes (5): App shell and navigation, Direction contract, Frontend Design — LKS Santri Karya, Responsive and state rules, Screen inventory

### Community 78 - "Frontend Design — MT LKS"
Cohesion: 0.33
Nodes (5): App shell and navigation, Direction contract, Frontend Design — MT LKS, Responsive and state rules, Screen inventory

### Community 79 - "Role"
Cohesion: 0.11
Nodes (7): Role, PeriodSpreadsheetTest, ScopedPeriodPdfTest, SummaryVerificationTest, Illuminate\Foundation\Testing\DatabaseTransactions, Illuminate\Support\Str, Pdo\Mysql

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

### Community 84 - "openBulkChecklist"
Cohesion: 0.32
Nodes (8): markBulkChecklistInvalidDates(), openBulkChecklist(), renderBulkChecklistCalendar(), selectedBulkDates(), setAllBulkChecklistDates(), showBulkChecklistMonth(), syncBulkChecklistSelections(), updateBulkChecklistSelection()

### Community 86 - "2026_10_08_000000_create_document_signatories_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 90 - "User"
Cohesion: 0.07
Nodes (7): User, LksPeriodPolicy, PeriodParticipantSnapshotPolicy, AuthenticationTest, ProfileUpdateTest, SecurityTest, 4.2 `roles`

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

### Community 106 - "README.md"
Cohesion: 0.18
Nodes (6): Authentication, Dashboard reporting, MT LKS terminology, Rincian target capaian, Typography and product identity, Penjelasan target pada rekap

### Community 145 - "2026_10_15_000000_add_magang_targets_to_lks_rules.php"
Cohesion: 0.29
Nodes (4): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}()

### Community 148 - "EmailVerificationTest"
Cohesion: 0.18
Nodes (4): EmailVerificationTest, Illuminate\Auth\Events\Verified, Illuminate\Support\Facades\Event, Illuminate\Support\Facades\URL

### Community 149 - "ChecklistController.php"
Cohesion: 0.20
Nodes (6): ChecklistController, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}()

### Community 150 - "Product"
Cohesion: 0.13
Nodes (14): Accessibility & Inclusion, Brand Commitments, Capabilities and Constraints, Evidence on Hand, MT LKS Terminology, Operating Context, Penjelasan target pada rekap, Platform (+6 more)

### Community 152 - "DocumentSignatories"
Cohesion: 0.21
Nodes (3): {closure#2}(), {closure#3}(), DocumentSignatories

### Community 157 - "Fitur utama"
Cohesion: 0.15
Nodes (13): Akun dan keamanan, Cara kerja singkat, Di luar cakupan, Dokumen resmi, Dokumentasi, Fitur utama, Istilah, MT LKS — Mentoring Spiritual (+5 more)

### Community 158 - "sidebar-nav.test.cjs"
Cohesion: 0.22
Nodes (8): assert, context, fs, period, slice(), source, summary, vm

### Community 163 - "GenericFailedPasswordResetLinkResponse"
Cohesion: 0.40
Nodes (3): GenericFailedPasswordResetLinkResponse, Illuminate\Support\Facades\Password, Laravel\Fortify\Contracts\FailedPasswordResetLinkRequestResponse

### Community 164 - "FortifyServiceProvider"
Cohesion: 0.24
Nodes (3): AppServiceProvider, FortifyServiceProvider, Illuminate\Support\ServiceProvider

### Community 165 - "Logout.php"
Cohesion: 0.47
Nodes (4): Logout, Illuminate\Http\RedirectResponse, Illuminate\Support\Facades\Session, Livewire\Features\SupportRedirects\Redirector

### Community 166 - "AppServiceProvider.php"
Cohesion: 0.21
Nodes (7): ActiveUserProvider, {closure#1}(), {closure#2}(), Carbon\CarbonImmutable, Illuminate\Auth\EloquentUserProvider, Illuminate\Support\Facades\Date, Illuminate\Validation\Rules\Password

### Community 167 - "2026-09-29T06-52-35Z__frontend-index-html.md"
Cohesion: 0.29
Nodes (6): Design Health Score, Design Specificity Verdict, Persona Red Flags, Priority Issues, Proposed Direction, Supporting Evidence

### Community 168 - "11. Rekap"
Cohesion: 0.40
Nodes (5): 11. Rekap, Grafik departemen, Rekap departemen, Rekap Ikhwan dan Akhwat, Rekap leader

### Community 170 - "4. Pengguna dan hak akses"
Cohesion: 0.50
Nodes (4): 4.1 Santri Karya, 4.2 Leader, 4.3 Admin, 4. Pengguna dan hak akses

### Community 173 - "PeriodParticipantSnapshot.php"
Cohesion: 0.47
Nodes (3): {closure#1}(), {closure#2}(), Illuminate\Database\Eloquent\Builder

### Community 175 - "0001_01_01_000000_create_users_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 176 - "2026_11_06_010000_separate_magang_rules_and_add_employment_start_dates.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 180 - "downloadHistoryStatement"
Cohesion: 0.50
Nodes (5): annualMatrixHasSeveralBrands(), csvPercentageNumber(), downloadAdminAnnualStatement(), downloadCsv(), downloadHistoryStatement()

## Knowledge Gaps
- **428 isolated node(s):** `$schema`, `name`, `type`, `description`, `keywords` (+423 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 881 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **83 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Dashboard reporting` connect `README.md` to `frontend/app.js`?**
  _High betweenness centrality (0.188) - this node is a cross-community bridge._
- **Why does `Visual foundation: Buku Mutaba'ah` connect `frontend/app.js` to `README.md`?**
  _High betweenness centrality (0.181) - this node is a cross-community bridge._
- **Why does `PeriodParticipantSnapshot` connect `PeriodParticipantSnapshot` to `LksCoreTest`, `LksChecklist`, `Illuminate\Support\Carbon`, `MentorAccessTest`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `OrganizationController.php`, `ChecklistController.php`, `LksExportController`, `DocumentLogoTest.php`, `PeriodController.php`, `LksExportController.php`, `PeriodActivity`, `Illuminate\Http\Response`, `BrandScopeTest`, `LksPeriod`, `.calculate`, `PeriodParticipantSnapshot.php`, `FortifyServiceProvider.php`, `TestCase`, `Department`, `Illuminate\Database\Eloquent\Relations\HasMany`, `Illuminate\Database\Eloquent\Concerns\HasUuids`, `Illuminate\Support\Facades\DB`, `Role`, `Illuminate\Http\Request`, `User`, `MenstruationDispensationController.php`?**
  _High betweenness centrality (0.179) - this node is a cross-community bridge._
- **What connects `$schema`, `name`, `type` to the rest of the system?**
  _428 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `LksCoreTest` be split into smaller, more focused modules?**
  _Cohesion score 0.06346708628376606 - nodes in this community are weakly interconnected._
- **Should `frontend/app.js` be split into smaller, more focused modules?**
  _Cohesion score 0.041826923076923074 - nodes in this community are weakly interconnected._
- **Should `package.json` be split into smaller, more focused modules?**
  _Cohesion score 0.06439393939393939 - nodes in this community are weakly interconnected._