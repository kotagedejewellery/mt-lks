# Agent Instructions — Cross-Project Defaults

At the start of every session and after context compaction or recovery, read this file and all applicable `AGENTS.md` files, including `E:/AI Engineer/AGENTS.md`, before continuing work. Apply the latest cross-project SOP together with the project rules below. If the cross-project file cannot be read, report the limitation and do not claim its SOP was applied.

## Workflow

1. Read all applicable `AGENTS.md` files before working on the project.
2. Select the most relevant Matt Pocock skill, read its entire `SKILL.md`, and follow its workflow.
3. For coding work, use Ponytail as the standard for dependency and blast-radius analysis. Use level `full` for changes to behavior, business logic, data flow, permissions, shared code, bugs, or refactoring. Analysis for trivial changes may be proportional.
4. Use Graphify before understanding or changing non-trivial code or architecture. Read source directly only when Graphify context is insufficient.
5. After completing a logical change, update Graphify before handoff.
6. For UI/UX work, run `impeccable context` once per session and use Impeccable.

## Additional skills and tools

- [Superpowers](https://github.com/obra/superpowers): use relevant skills to plan non-trivial changes, investigate root causes, and verify results before handoff. Combine overlapping steps with the Matt Pocock and Ponytail workflows so analysis and validation are performed only once.
- [Andrej Karpathy Skills](https://github.com/multica-ai/andrej-karpathy-skills): apply these to coding work. State assumptions that affect the outcome, choose the simplest solution, limit changes to the scope, and use verifiable acceptance criteria.
- [Agent Browser](https://github.com/vercel-labs/agent-browser): use `agent-browser` for all browser testing and web screenshots, as set out in [Browser testing and screenshots](#browser-testing-and-screenshots). Check the result after each action and take a new snapshot after navigation or DOM changes before reusing element references.
- [Agent Desktop](https://github.com/vercel-labs/agent-desktop): use `agent-desktop` for testing or E2E work involving desktop applications, OS dialogs, or cross-application flows. Before use, check `agent-desktop status` and read the guides with `agent-desktop skills get desktop` and `agent-desktop skills get platform`. Verify with a snapshot → action → new snapshot workflow and use element references from the latest snapshot. Report the scenarios tested, actual versus expected results, and any blockers.

Read each relevant `SKILL.md` in full when available before using an additional skill. If a required skill or tool is unavailable, report the limitation and follow the tool failure rules below.

## UI/UX design workflow

1. Read `DESIGN.md`, the user requirements, and existing UI patterns. Run `impeccable context` once per session as specified in the workflow.
2. Use [Inspo](https://github.com/Nutlope/inspo) through MCP to find references when creating a new design, redesigning, or when the visual direction is unclear. Select references relevant to the product type and page purpose, and study their layout, typography, color, spacing, and desktop and mobile versions. Briefly include the reference sources and reasons for adapting them.
3. Use Impeccable together with [Hallmark](https://github.com/Nutlope/hallmark) as needed for the task. Impeccable guides UI/UX quality and implementation consistency. Hallmark helps establish visual character and audit generic design patterns. Read the relevant `SKILL.md` files and combine overlapping steps so they are performed only once.
4. Adapt references and Hallmark guidance to the project's brand, design system, components, and stack. Small changes follow the existing design. Redesign only the requested pages or components. Skill theme and output format choices must follow project requirements and architecture.
5. Validate rendering, responsive layout, contrast, keyboard focus, and affected interactions. Use Agent Browser for the web and Agent Desktop when a flow involves desktop applications or OS dialogs. Run relevant Hallmark checks when available, report actual results, and stop when acceptance criteria are met.

If required Inspo, Hallmark, or Impeccable tools are unavailable or fail, follow the tool failure rules below.

## Browser testing and screenshots

For every browser testing task (E2E, QA, UI verification, smoke tests) and every screenshot of a web page or web app, always use the `agent-browser` skill and the `agent-browser` CLI. Load its guide with `agent-browser skills get core` before running any other `agent-browser` command.

Do not use Claude in Chrome, the built-in browser, or computer use for these tasks unless the user explicitly asks for it.

## Change boundaries

1. Choose the simplest solution that fully satisfies the requirements.
2. Keep to scope. Do not perform unrequested refactoring, cleanup, improvements, or other initiatives.
3. Preserve existing behavior. Do not change API contracts, URLs, schemas, permissions, UX flows, default values, or behavior beyond the task requirements.
4. Follow existing patterns. Use existing architecture, conventions, components, utilities, and dependencies before introducing new patterns.
5. Do not add a dependency if the existing stack can meet the need.
6. Stop when acceptance criteria are met. Do not continue improving after the task is complete.

## Bug fixes

When fixing a bug:

1. Find the root cause, not just the symptom.
2. Trace callers, shared components, handlers, utilities, queries, tests, and other flows using the same pattern.
3. Fix all cases with the same root cause.
4. Report cases that look similar but have different behavior; do not change them automatically.
5. Add or run a test proving the bug does not recur.

## Data and database protection

Existing data must not be treated as disposable, including local databases.

Without explicit user approval, do not:

- reset or recreate a database;
- run `migrate:fresh`, database reset, `DROP DATABASE`, or `DROP SCHEMA`;
- truncate or delete data in bulk;
- delete a database Docker volume;
- run a destructive seed;
- create a destructive migration; or
- change an old migration already used in a shared, staging, or production environment.

Use forward-only, non-destructive migrations by default. Before a migration, seed, or risky data mutation:

1. Verify the environment and target database.
2. Understand the impact on existing data.
3. Choose a non-destructive solution.

If the only solution risks data loss, stop, explain the risk, and request explicit approval.

Deploy, build, startup, CI/CD, Dockerfile, entrypoint, and post-deploy processes must not contain database resets.

## Docker rules

1. **Use existing containers when they are sufficient.** Run app commands, formatters, lint, unit tests, and simple validation in the project's existing services or containers. Do not create temporary containers or images unless isolation is clearly needed. In this project, `compose.yml` (project `mt-lks`) runs `app` (PHP-FPM/Laravel: `php artisan`, Pint, PHPStan), `nginx` (port `127.0.0.1:8010`), `postgres` (development database `mt_lks`, port `127.0.0.1:5442`), and `node` (Vite: npm). Use `docker compose exec` on those services.
2. **Use an isolated test environment when needed.** Integration tests, migration tests, and disposable database operations must use a separate test container or test database. Never use development, staging, or production databases for destructive tests.
   - The Pest suite uses `RefreshDatabase`, and the `app` service carries `DB_CONNECTION=pgsql` and `DB_DATABASE=mt_lks`. `phpunit.xml` does not force an override, so running the suite inside `app` resets the development database.
   - The migrations are PostgreSQL-specific, so SQLite in-memory cannot run the suite. Run tests against a disposable `postgres:18-alpine` container on a temporary network, using the `mt-lks-app:latest` image with `--rm` and explicit `DB_*` overrides. `scripts/test-personal-history.sh` is the reference pattern.
   - Run Pest as `php -d memory_limit=1G vendor/bin/pest`. Image-upload tests exceed the 128 MB default, and `php artisan test` does not pass `-d` to its child process.
   - For browser validation, serve the app from the disposable database. `php artisan serve` drops `DB_*` overrides in its child process, so use `php -S` with Laravel's `server.php` from `public/`. Create any test account in that disposable database only; never add accounts to `mt_lks`.
   - Before any test or migration, verify the connection and database actually targeted.
3. **Clean up temporary resources.** Use `--rm` where possible for containers, networks, images, or volumes created for testing or validation, or remove them when the task is complete. Give them names that clearly mark them as temporary (for example `mt-lks-test-*`) and distinct from `mt-lks` and production resources. Remove session files or uploads a temporary server wrote into the mounted `backend/storage`.
4. **Protect persistent data.** Without explicit user approval, do not run `docker compose down -v` or `docker system prune --volumes`, delete a persistent volume such as `postgres_data` or `node_modules`, or take any other action that can delete project data.
5. **Do not disturb existing services.** Do not stop, recreate, remove, or modify project containers or services that are not directly related to the task. Do not change `compose.production.yml` services unless the task requires it.

```text
Existing command        → existing container/service
Isolated test           → disposable test container
Destructive DB test     → isolated test database
Task complete           → clean up temporary resources
Persistent project data → never delete without approval
```

## Validation and performance

Test in proportion to the risk of the change. Prioritize tests for:

- business logic;
- permissions and access control;
- calculations;
- data mutations;
- database migrations;
- shared behavior; and
- bug regressions.

Do not claim something was validated unless it was actually run or inspected.

Optimize only when relevant to the task or a bottleneck, in this order:

1. Remove unnecessary work, queries, requests, or renders.
2. Optimize queries and avoid N+1.
3. Use pagination for large datasets.
4. Minimize API payloads and deduplicate requests.
5. Use caching when data is read frequently and invalidation is clear.
6. Lazy-load heavy components or media and optimize images.
7. Add database indexes based on actual access patterns.
8. Use code splitting, memoization, a CDN, or background jobs when needed.

Do not sacrifice simplicity for micro-optimization.

## Documentation updates

Keep the project documents in step with each change:

- Product or business rule changes: update `PRODUCT.md` and `docs/PRD.md`.
- Architecture, dependency, integration, data, or deployment changes: update `docs/Tech Stack.md` and `docs/Architecture System.md`.
- UI/UX changes: update `DESIGN.md`.
- Database changes: update `docs/Database Design.md` and the relevant migration and deployment documentation.
- `README.md` is for people opening the repository: describe the system, its users, and its features in plain language, and keep setup and internals in `docs/`.

## Clarification and project context

Ask for clarification only when ambiguity could materially change the outcome, such as business rules, permissions, destructive operations, data interpretation, scope, or behavior with multiple valid choices. Determine other details from the codebase, tests, documentation, design system, or existing conventions.

- Product or business rule changes: read `PRODUCT.md` and `docs/PRD.md`.
- Architecture, dependencies, integrations, data, or deployment: read `docs/Tech Stack.md` and `docs/Architecture System.md`.
- UI/UX: read `DESIGN.md`.
- Database: read `docs/Database Design.md`, the relevant migrations, and deployment documentation.

Do not read all documentation without a reason.

If Graphify, Impeccable, a test, build, or required tool fails:

1. Report the relevant command and error.
2. Do not claim the process succeeded.
3. Do not create substitutes or fabricated results.
4. Do not install another tool without a need or approval.

If two rules conflict, use this priority order:

```text
1. Data safety
2. Security and permissions
3. Correctness
4. Scope / acceptance criteria
5. Existing behavior
6. Existing architecture
7. Regression prevention
8. Testing
9. Performance
10. Cleanup / improvement
```

## Final principle

```text
Understand
→ Trace
→ Change minimally
→ Protect data
→ Test
→ Validate
→ Stop
```

## Project layout

MT LKS is a Laravel application in `backend/` (routes, controllers, services, Blade views for auth and PDF, migrations, Pest tests). The signed-in web UI is vanilla JavaScript and CSS in `frontend/` (`app.js`, `theme.css`, `overrides.css`), served by Laravel, with Node tests in `frontend/tests/`. Product and technical documents are in `docs/`; default document logos and favicons live in `backend/public/brand/`; Impeccable mocks and surface briefs live in `.impeccable/`; Docker configuration is in `docker/`, `compose.yml`, and `compose.production.yml`.

## Graphify

This project has a knowledge graph at `graphify-out/` (graph.json, GRAPH_REPORT.md, communities, and cross-file relationships).

When the user types `/graphify`, use the installed Graphify skill before doing anything else.

- For codebase questions, first run `graphify query "<question>"` when `graphify-out/graph.json` exists. Add `--budget N` to limit tokens.
- Use `graphify path "A" "B"` for relationships, `graphify explain "<concept>"` for a focused node or community, `graphify affected "<X>"` for the impact of changing X, and `graphify god-nodes` for architectural hubs.
- Dirty `graphify-out/` files are expected after hooks or incremental updates and are not a reason to skip Graphify. Skip it only when the task is about stale or incorrect graph output, or the user explicitly says not to use it.
- If `graphify-out/wiki/index.md` exists, use it for broad navigation instead of raw source browsing.
- Read `graphify-out/GRAPH_REPORT.md` only for broad architecture review or when query, path, and explain do not surface enough context.
- After modifying code, run `graphify update .` (AST-only, no API cost).
- Optionally, record useful or dead-end query results with `graphify save-result`, then compile LESSONS.md with `graphify reflect`.
