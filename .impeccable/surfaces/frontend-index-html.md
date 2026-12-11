---
version: 1
slug: "frontend-index-html"
primary_target: "frontend/index.html"
related_targets: ["backend/resources/views/dashboard.blade.php"]
---

# Frontend Design — MT LKS

## Direction contract

**THESIS:** MT LKS is a mentee's mutaba'ah book that a mentor reads, not a productivity game or an admin spreadsheet. Every mentee visit centres on today's column of one honest sheet; every mentor visit centres on whose sheet needs a look.

**OWN-WORLD:** "Buku Mutaba'ah" (decision round `7d1eaaef`, pick `model-pick`, seed `0e9d629b4a13e831`): indigo ink on cool white paper, ruled ledger lines, amalan down the side and days across, today's column washed and its boxes large enough to tap, ticks drawn in ink. The sketch's red mentor paraf row is **not built**: the product has no weekly review record, and the UI never shows a review that did not happen; `--paraf` stays reserved should that feature be added. Amber only warns, red only errs. Public Sans throughout. Replaces the original LKS teal/cream/evergreen world entirely.

**STORY:** A Mentee opens the phone in a bright place between activities, sees today's column, ticks what was done, and leaves. A Mentor sees which members' sheets need attention, then opens their detail. The Admin sees programme health across the three brands, then configuration.

**FIRST VIEWPORT:** On a 390 px phone the indigo bar names MT LKS and the brand; the sheet title (month, week, today) sits on indigo, then the ledger with today's column and its tap boxes, and the period score with its threshold, all above the bottom navigation.

**FORM:** a personal mutaba'ah yaumiyah ledger (rows of amalan, columns of days) adapted to an Operate surface: tables before cards, one accent with real jobs.

**FINISH:** unreviewed and undocumented is unfinished; each stage ends with render checks at 390/860/1280, Hallmark sloplint, DESIGN.md, and at the end the finish review against the decision sketch.

## App shell and navigation

- Fixed desktop sidebar; compact mobile header with a bottom task navigation for Beranda, LKS, Rekap, Riwayat, and Akun; the desktop sidebar and the phone top bar are indigo (Stage 1, `frontend/theme.css`).
- Role switch in the prototype demonstrates Santri, Leader, and Admin views without simulating authentication.
- Period selection remains visible in every reporting context.
- Secondary admin configuration remains grouped under Pengaturan, never mixed with daily checklist tasks.

## Screen inventory

| Screen | Primary task | Essential content |
|---|---|---|
| Dashboard Santri | Understand today and continue LKS | Active period, progress, today's action, activity summaries |
| LKS Saya | Record daily activities | Date selector, checklist, saving feedback, score summary |
| Riwayat | Review a closed period | Period list, score, completion status |
| Dashboard Leader | Identify members needing attention | Member count, tuntas/belum tuntas, priority rows |
| Rekap | Compare filtered results | Search, role-aware filters, status-first table, detail drawer |
| Departemen | Read organization trend | Department comparison table and chart |
| Pengaturan | Configure master data | Plain administrative lists and actions |

## Responsive and state rules

- At 390 px, checklists use one column with full-width touch targets. Tables become grouped result cards; key status remains above the fold.
- At tablet and desktop widths, summary/ringkasan remains adjacent to the work area while the action order is unchanged.
- Saved, saving, offline/error, empty, closed-period, denied-access, and loading states must have explicit copy and a recovery action where appropriate.
- Charts supplement tabular values and never become the only presentation of a department result.
