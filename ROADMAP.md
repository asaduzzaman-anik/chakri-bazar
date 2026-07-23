# ChakriBazar — Software Development Roadmap

> Generated from a full codebase inspection. This document is the source of truth for planning. Execution is tracked in `TODO.md` — **one atomic task at a time**.

---

## Product decisions (locked)

| Topic | Decision | Affects |
|-------|----------|---------|
| New job status | **`pending`** — admin must approve before public | Phase 2 (P2-T01 done as decision) |
| Email verification | **Required** before apply (applicant) and post job (employer) | Phase 3 |
| Authorization | **Policies + `users.role` only** — no Spatie Permission | Phase 1+ |
| Promotions | **Manual boost** (admin/employer feature flag) — no Stripe/billing | Phase 8 |
| Messaging vs notifications | **Notifications first (Phase 4), messaging after (Phase 7)** | Phase order |
| Public API | **Out of scope** this iteration | Phase 9 deferred |

**Rationale — messaging after notifications:** Mail/queue plumbing, events, and notification patterns should exist first; messaging can reuse the same mail/queue stack for “new message” alerts without building async infrastructure twice.

---

## 1. Current project overview

**ChakriBazar** is a Bangladesh-focused, role-based job board built as a Laravel 13 MVC monolith.

| Aspect | Current state |
|--------|----------------|
| Stack | Laravel 13.11 · PHP 8.3 · Blade · Tailwind CSS v4 · Vite 8 · TinyMCE 8 · Pest 4 |
| Auth | Custom session auth + `RoleMiddleware` (`admin` / `employer` / `applicant`) |
| Data | Eloquent · SQLite default / MySQL-ready · public-disk uploads (resumes, logos) |
| Surface | Public job board + three role portals |
| API | None (`routes/api.php` not registered) |
| Async | Queue tables + `queue:listen` in `composer dev`, but **no Job/Notification classes** |
| Maturity | Feature-complete portfolio MVP for core hiring flows; weak authz depth, tests, and lifecycle edges |

**Architecture today**

```text
Browser (Blade + Tailwind + TinyMCE)
        │
routes/web.php ── RoleMiddleware(role string)
        │
 Controllers (Frontend / Auth / Applicant / Employer / Admin)
        │
 Eloquent models (thin) — logic mostly in controllers
        │
 SQLite/MySQL + storage/app/public
```

---

## 2. Existing modules

| Module | Status | Key paths |
|--------|--------|-----------|
| Public home & discovery | Done | `Frontend/HomeController`, `frontend/home` |
| Public job board + filters | Done | `Frontend/JobController`, slug URLs |
| Auth (login / register / logout) | Partial | `Auth/AuthController` — no password reset / verify |
| Applicant dashboard | Done | `Applicant/DashboardController` |
| Applicant profile + resume | Done | `Applicant/ProfileController` |
| Apply + track applications | Partial | Apply works; no cover letter; weak guards |
| Saved jobs | Done | `Applicant/SavedJobController` |
| Employer company profile | Done | `Employer/CompanyProfileController` |
| Employer job CRUD | Partial | Create/edit/delete; posts as `active`; no close |
| Applicant pipeline | Done | Status: applied → shortlisted → rejected → hired |
| Admin dashboard + reports | Done | Stats, jobs-by-status, top companies/jobs |
| Admin user management | Done | Search, role change, delete |
| Admin categories | Done | Modal CRUD |
| Admin job moderation | **Stub** | Empty `backend/admin/jobs/moderation/` |
| Email notifications | Missing | README only |
| Messaging | Missing | README only |
| Promotions / subscriptions | Missing | README only |
| REST / Sanctum API | Missing | — |

---

## 3. Missing modules

1. **Job moderation** (admin approve / reject pending listings)
2. **Job close / reopen** lifecycle actions
3. **Password reset & email verification**
4. **Notifications / mail** (apply + status change)
5. **Cover letter** on apply (column exists, unused)
6. **Policies / Gates** (or Spatie Permission if roles grow)
7. **Domain services / actions / enums** (optional but needed as complexity grows)
8. **Queued jobs** (even though queue infra exists)
9. **Messaging** (employer ↔ applicant)
10. **Featured / promoted jobs** as a first-class flag (homepage is “latest active”, not curated)
11. **Subscription / billing** for promotions
12. **Public API** (if mobile/partners become a goal)
13. **Factories** for Company, JobList, Application, Profile, SavedJob
14. **Meaningful Pest coverage** beyond homepage

---

## 4. Feature gap analysis

| Area | Claimed / intended | Actual gap |
|------|--------------------|------------|
| Employer can “close” jobs | README + UI status badges | No route/action sets `status = closed` |
| Moderation (`pending` / `rejected`) | Schema + empty view dirs + update path reactivates pending/rejected | Create always sets `active`; data migration auto-approved pending |
| Apply only when ready | Implicit product need | Can apply without resume; can apply to non-`active` jobs via slug; no deadline check |
| Cover letter | DB column | Never collected or stored |
| Job detail privacy | Public board | `jobs.show` loads any status (pending/closed/rejected visible by slug) |
| Featured jobs | README roadmap | Homepage = latest 6 active — not admin-curated / promoted |
| Auth completeness | Session auth present | No forgot-password, no email verify, no change-password |
| Duplicate applications | Controller check | No unique index → race can create duplicates |
| Company ownership graph | Employers own companies | `User` has no `company()`; seeder attaches demo companies to **admin** |
| Notifications | README | None |
| Messaging / promotions | README | None |
| API | Future | None |

---

## 5. Database analysis

### Tables in use

| Table | Notes |
|-------|--------|
| `users` | `role` string default `applicant` — no DB enum/check |
| `companies` | `user_id` FK; slug unique |
| `categories` | name + slug unique |
| `job_lists` | status enum `pending\|active\|rejected\|closed`; default **`active`** |
| `job_applications` | status enum; `cover_letter` nullable; **no unique(user_id, job_list_id)** |
| `saved_jobs` | unique `(job_list_id, user_id)` ✓ |
| `applicant_profiles` | 1:1 with user |
| Queue/cache/session | Present; unused for domain events |

### Recommended schema work

1. Unique index on `job_applications (user_id, job_list_id)`
2. Indexes for common filters: `job_lists(status, created_at)`, `job_lists(location)`, `job_lists(job_type)`, `job_applications(status)`
3. Optional `is_featured` / `featured_until` on `job_lists` (or separate promotions table later)
4. Consider `users.role` as enum or constrained string
5. Soft deletes for users/jobs if audit/history matters
6. Messaging tables (Phase 7): `conversations`, `messages`
7. Promotions tables (Phase 8): `plans`, `subscriptions`, `job_promotions`

### Seeder issues

- `CompanySeeder` uses `User::first()` → demo companies owned by admin, not employer accounts
- No employer/applicant demo users seeded
- Only `UserFactory` exists

---

## 6. Code quality review

| Finding | Severity | Detail |
|---------|----------|--------|
| Fat controllers | Medium | Business logic in controllers; no Actions/Services |
| Dual `$fillable` styles on `User` | Low | Attribute `#[Fillable]` omits `role`; property includes it |
| Manual `Hash::make` + `hashed` cast | Low | Redundant (Laravel usually detects already-hashed); inconsistent |
| Incomplete model graph | Medium | `User` missing `company()`, `jobApplications()`, `savedJobs()` |
| `JobList` uses `$casts` property | Low | Prefer `casts()` method for consistency with `User` |
| Inline validation | Medium | `UserController::updateRole`, `JobController::updateApplicationStatus` skip Form Requests |
| Empty Pest helper | Low | `tests/Pest.php` stub `something()` |
| Skeleton `composer.json` identity | Low | Still `laravel/laravel` |
| Empty moderation view dirs | Low | Dead structure |
| No Policies | High (as product grows) | Ownership via repeated `abort_if` |
| No Enums for statuses/roles | Medium | Magic strings everywhere |
| Thin test suite | High | Homepage only meaningfully tested |

**Style to preserve:** Controllers by role folder, Form Requests under matching namespaces, Blade frontend/backend split, Tailwind utilities, Conventional Commits + Pint.

---

## 7. Security review

| Finding | Risk | Recommendation |
|---------|------|----------------|
| No login/register rate limiting | High | `throttle` middleware on auth POSTs |
| No password reset | Medium | Account recovery missing |
| Role = string column only | Medium | Policies + avoid mass-assign surprises; keep admin creation controlled |
| Apply without resume | Medium | Block apply if no `resume_path` |
| Apply to inactive jobs | Medium | Guard `status === active` (+ deadline) |
| Job show leaks non-public statuses | Medium | 404 unless active (or owner/admin) |
| File uploads | OK-ish | MIME + size on resume/logo; confirm no executable types |
| HTML from TinyMCE | Medium | Ensure output is escaped or sanitized; XSS if `{!! !!}` used unsafely |
| CSRF | OK | Web middleware stack |
| Authorization depth | Medium | Policies for JobList, JobApplication, Company, SavedJob |
| Admin can delete any user | Low/OK | Already blocks self-delete; consider soft-delete |
| No email verification | Low–Med | Spoofable emails until verified |

---

## 8. Performance review

| Finding | Impact | Recommendation |
|---------|--------|----------------|
| Eager loading mostly present | Good | Keep `with()` patterns |
| Filter `LIKE '%term%'` | Scales poorly | Later: full-text / Scout; for now add indexes where possible |
| `whereHas` category filter | OK at small scale | Prefer join / where category_id when filtering by known category |
| Homepage + board load all categories | Fine now | Cache category list if volume grows |
| No query caching | Low now | Cache popular categories / featured jobs |
| Reports run multiple count queries | Low | Acceptable; can combine later |
| `preventLazyLoading` not enabled in local | DX | Enable in non-production |
| N+1 risk in Blade | Watch | Avoid relation access without eager load |
| Queue unused | Missed win | Move mail/notifications to queue |

---

## 9. UX improvement suggestions

1. **Close job** control on employer job list/edit with confirmation
2. **Apply gate messaging** — clear CTA when resume missing (“Upload resume to apply”)
3. **Cover letter** optional textarea on apply
4. **Application status timeline** for applicants (visual pipeline)
5. **Deadline countdown** / “Expired” badge on job cards
6. **Empty states** with next-action CTAs (no company profile, no applications)
7. **Flash consistency** already present — extend to moderation decisions
8. **Forgot password** flow on login
9. **Admin moderation queue** with approve/reject and reason
10. **Saved vs applied** clarity on job detail
11. **Bengali / locale** optional later — product is BD-focused
12. Reduce friction: after register as employer, force company profile wizard

---

## 10. Technical debt

1. Job lifecycle incomplete vs schema (`pending`, `closed`, moderation UI stub)
2. Data migration that neuters moderation (`auto_approve_existing_pending_jobs`)
3. Missing unique constraint on applications
4. Ad-hoc authorization instead of Policies
5. Magic status/role strings (no Enums)
6. Fat controllers / no domain layer
7. Double password hashing style inconsistency
8. `User` fillable attribute/property mismatch
9. Company seeder ownership wrong for demos
10. Near-zero automated tests outside homepage
11. No factories for domain models
12. Queue worker running with nothing to process
13. README features slightly oversell close/moderation
14. `composer.json` still skeleton metadata
15. Unused `cover_letter` column
16. Empty directories under admin jobs/moderation

---

# Implementation roadmap

Principles:

- Preserve existing folder structure, naming, Blade + Form Request patterns
- Use Policies + `users.role` only (Spatie out of scope)
- Prefer Enums for roles/statuses before string sprawl grows
- New jobs start as `pending`; admin moderation required for `active`
- Email must be verified before apply / post job
- Promotions = manual boost only
- Notifications (Phase 4) before messaging (Phase 7)
- One atomic task from `TODO.md` at a time
- Public API deferred (not this iteration)
- Ask before assuming any new product scope

---

## Phase 1 — Stabilize core (integrity, authz, security)

**Objective:** Make existing features correct, safe, and consistent with the schema before adding product surface.

**User stories**
- As an applicant, I cannot create duplicate applications even under double-submit
- As an employer, only my company’s jobs/applications are accessible (policy-enforced)
- As a visitor, I cannot brute-force login easily
- As a developer, models expose the full relationship graph

**Backend tasks**
- Add Policies for `JobList`, `JobApplication`, `Company`, `SavedJob`, `Category` (admin)
- Register policies; replace repeated `abort_if` where natural
- Auth route throttling
- Normalize password assignment (rely on `hashed` cast)
- Complete `User` relations; align fillable

**Frontend tasks**
- None required beyond flash/error messages if authorization messages change

**Database work**
- Unique index on applications
- Useful indexes on `job_lists` / `job_applications`

**Permissions**
- Map actions: view/update/delete own jobs; update own applications’ status; admin manages users/categories

**API endpoints**
- N/A (web only)

**Validation**
- Extract Form Requests for admin role update & application status update

**Testing**
- Feature tests: duplicate apply, throttle smoke, policy ownership, role middleware

**Documentation**
- Update README “Architecture” if Policies introduced; note auth throttling

---

## Phase 2 — Complete job lifecycle

**Objective:** Align product with `pending|active|rejected|closed` and employer/admin workflows.

**User stories**
- As an employer, I can close a live job and reopen if allowed
- As an admin, I can approve or reject pending jobs
- As an applicant, I only see/apply to active, non-expired jobs
- As an applicant, I can optionally add a cover letter

**Backend tasks**
- Config/flag or default: new jobs `pending` vs `active` (product decision)
- Employer close/reopen actions
- Admin moderation controller + routes
- Harden apply: active + deadline + resume required
- Cover letter on apply
- Restrict public `show` for non-active jobs

**Frontend tasks**
- Employer close button + status badges
- Admin moderation index UI (fill empty dirs)
- Apply form: cover letter; resume-required messaging
- Job detail: expired / closed handling

**Database work**
- Possibly change default status to `pending` if moderation on
- Optional `rejection_reason` / `moderated_at` columns

**Permissions**
- Admin: moderate jobs; Employer: close own jobs; Public: view active only

**API endpoints (web routes)**
- `PATCH employer/jobs/{job}/close`
- `PATCH employer/jobs/{job}/reopen` (optional)
- `GET admin/jobs/moderation`
- `PATCH admin/jobs/{job}/approve|reject`

**Validation**
- Cover letter max length; moderation reject reason rules

**Testing**
- Lifecycle transitions; apply guards; moderation authorization

**Documentation**
- README: document moderation mode and close flow

---

## Phase 3 — Account & auth completeness

**Objective:** Production-minded account recovery and **required** email verification before apply/post.

**User stories**
- As a user, I can reset my password via email
- As a user, I must verify my email before applying or posting jobs
- As a user, I can change password while logged in

**Backend / frontend / DB / permissions / validation / testing / docs**
- Laravel password reset routes + Blade views
- `MustVerifyEmail` + middleware on apply and job create/store (and related sensitive actions)
- Change-password Form Request + UI in each portal profile settings
- Mail config docs in README
- Feature tests for reset tokens, verification gate, and change password

**API:** N/A

---

## Phase 4 — Notifications & async

**Objective:** Use the existing queue worker for real domain events.

**User stories**
- As an employer, I am emailed when someone applies
- As an applicant, I am emailed when my status changes

**Backend**
- Notifications (mail channel) + optionally queue them
- Dispatch on apply / status update
- Prefer Events/Listeners to keep controllers thin

**Frontend**
- Flash copy confirming “you’ll be notified” where useful

**Database**
- None (or `notifications` table if database channel added)

**Testing**
- `Notification::fake()` feature tests

**Documentation**
- README: mail + queue setup

---

## Phase 5 — Test & data foundations

**Objective:** Safe refactoring and credible demo data.

**User stories**
- As a developer, I can seed a realistic BD demo in one command
- As a developer, regressions are caught by Pest

**Work**
- Factories for all domain models
- Fix CompanySeeder ownership (dedicated employer users)
- Feature tests: auth, apply, save, employer CRUD, admin categories/users, reports smoke
- Remove Pest stub helper
- Enable `Model::preventLazyLoading()` in local/testing

---

## Phase 6 — Discovery & UX polish

**Objective:** Better job discovery without new major domains.

**User stories**
- As an admin/employer, I can feature a job on the homepage
- As a seeker, I understand deadlines, saved vs applied state clearly

**Work**
- `is_featured` (or admin pin) + homepage query
- Deadline badges / expired state
- Applicant status timeline UI
- Employer onboarding nudge after register
- Cache popular categories (optional)

---

## Phase 7 — Messaging

**Objective:** Lightweight employer ↔ applicant conversation threaded per application.

**User stories**
- As an employer, I can message an applicant on an application
- As an applicant, I can reply and see history

**Work**
- Migrations: conversations/messages
- Controllers + policies + Blade UI
- Optional email on new message
- Feature tests

---

## Phase 8 — Promotions (manual boost)

**Objective:** Curated visibility via manual feature/boost — **no Stripe or subscription billing**.

**User stories**
- As an admin (and/or employer, if allowed), I can manually boost/feature a job
- As a seeker, boosted jobs rank higher on home/board

**Work**
- `is_featured` / boost fields (align with Phase 6 featured work — avoid duplicate schema)
- Admin UI to toggle boost; optional expiry date
- Homepage/board sort: boosted first, then latest
- No plans/subscriptions/payment tables unless product revisits billing later

---

## Phase 9 — Public API — DEFERRED

**Status:** **Out of scope for this iteration** (decision 2026-07-24).

Do not implement Sanctum / `routes/api.php` / API Resources unless scope is reopened later.

---

# Atomic implementation tasks

Difficulty: **S** = small · **M** = medium · **L** = large

Dependencies use task IDs. Execute in ID order unless a dependency says otherwise.

---

### Phase 1

#### P1-T01 — Unique constraint on job applications
- **Description:** Add migration for unique `(user_id, job_list_id)` on `job_applications`; handle existing duplicates if any.
- **Files:** `database/migrations/*_add_unique_to_job_applications_table.php`
- **Dependencies:** None
- **Acceptance criteria:** Migration runs; second apply attempt fails at DB or is caught cleanly; saved_jobs unique pattern mirrored.
- **Difficulty:** S

#### P1-T02 — Indexes for job listing filters
- **Description:** Add indexes supporting status/latest and common filters.
- **Files:** new migration under `database/migrations/`
- **Dependencies:** None
- **Acceptance criteria:** Indexes exist for `status`, and composite or single indexes justified in migration comments.
- **Difficulty:** S

#### P1-T03 — Complete User model relations & fillable consistency
- **Description:** Add `company`, `jobApplications`, `savedJobs`; align `#[Fillable]` with `$fillable` (include `role` or use one style only).
- **Files:** `app/Models/User.php`
- **Dependencies:** None
- **Acceptance criteria:** Relations typed/usable; no fillable attribute conflict; existing auth still works.
- **Difficulty:** S

#### P1-T04 — Introduce Role / JobStatus / ApplicationStatus enums
- **Description:** PHP enums for role and statuses; use in validation `Rule::enum` gradually starting with Form Requests touched next.
- **Files:** `app/Enums/*.php`; update key Form Requests/controllers in follow-up tasks
- **Dependencies:** None
- **Acceptance criteria:** Enums exist with cases matching DB; at least one Form Request uses them (or dedicated follow-up tasks wire them).
- **Difficulty:** M

#### P1-T05 — Create JobListPolicy and wire ownership
- **Description:** Policy for view/update/delete; use in employer job actions.
- **Files:** `app/Policies/JobListPolicy.php`, `Employer/JobController.php`, `AppServiceProvider` if needed
- **Dependencies:** P1-T03
- **Acceptance criteria:** Employer cannot edit another company’s job (403); owner can.
- **Difficulty:** M

#### P1-T06 — Create JobApplicationPolicy
- **Description:** Applicant owns their applications; employer can update status for applications on their jobs.
- **Files:** `app/Policies/JobApplicationPolicy.php`, related controllers
- **Dependencies:** P1-T03, P1-T05
- **Acceptance criteria:** Cross-company status update returns 403.
- **Difficulty:** M

#### P1-T07 — Form Request for application status update
- **Description:** Replace inline validation in `updateApplicationStatus`.
- **Files:** `app/Http/Requests/Employer/UpdateApplicationStatusRequest.php`, `Employer/JobController.php`
- **Dependencies:** P1-T04 (preferred)
- **Acceptance criteria:** Invalid status rejected; controller uses `$request->validated()`.
- **Difficulty:** S

#### P1-T08 — Form Request for admin role update
- **Description:** Extract validation from `UserController::updateRole`.
- **Files:** `app/Http/Requests/Admin/UpdateUserRoleRequest.php`, `Admin/UserController.php`
- **Dependencies:** P1-T04 (preferred)
- **Acceptance criteria:** Same behavior; Form Request authorize admin-only.
- **Difficulty:** S

#### P1-T09 — Throttle auth endpoints
- **Description:** Add rate limiting to login/register POSTs.
- **Files:** `routes/web.php` (and/or `bootstrap/app.php` rate limiters)
- **Dependencies:** None
- **Acceptance criteria:** Excess attempts receive 429; legitimate login still works.
- **Difficulty:** S

#### P1-T10 — Normalize password hashing on register/seeders/factory
- **Description:** Pass plain password into model and rely on `hashed` cast (or document single approach); align seeder/factory.
- **Files:** `AuthController.php`, `AdminUserSeeder.php`, `UserFactory.php`
- **Dependencies:** None
- **Acceptance criteria:** Register + seed admin can log in with documented password; no double-hash breakage.
- **Difficulty:** S

#### P1-T11 — Phase 1 Pest tests
- **Description:** Tests for unique apply, ownership 403, auth throttle (if practical), role middleware.
- **Files:** `tests/Feature/*.php`, factories as needed
- **Dependencies:** P1-T01, P1-T05, P1-T06, P1-T09
- **Acceptance criteria:** `php artisan test` green; new tests cover listed behaviors.
- **Difficulty:** M

---

### Phase 2

#### P2-T01 — Product decision: moderation default ✅ DECIDED
- **Decision:** New jobs start as **`pending`**; admin must approve → `active`.
- **Description:** Recorded in Product decisions; implement via P2-T04/P2-T05 (no further decision work).
- **Files:** `ROADMAP.md`, `TODO.md` (docs)
- **Dependencies:** None
- **Acceptance criteria:** Decision locked; create path uses `pending` in P2-T05.
- **Difficulty:** S

#### P2-T02 — Employer close job action
- **Description:** Route + controller method sets `closed`; authorize via policy.
- **Files:** `routes/web.php`, `Employer/JobController.php`, employer jobs views
- **Dependencies:** P1-T05
- **Acceptance criteria:** Owner can close active job; non-owner 403; closed jobs leave public board.
- **Difficulty:** M

#### P2-T03 — Employer reopen job action (optional path)
- **Description:** Reopen `closed` → `active` or `pending` per P2-T01.
- **Files:** same as P2-T02
- **Dependencies:** P2-T01, P2-T02
- **Acceptance criteria:** Reopen respects moderation decision.
- **Difficulty:** S

#### P2-T04 — Admin job moderation list + approve/reject
- **Description:** Implement controllers/views in admin jobs moderation; routes under admin.
- **Files:** `Admin/JobModerationController.php` (new), views under `backend/admin/jobs/moderation/`, `routes/web.php`, sidebar link
- **Dependencies:** P2-T01
- **Acceptance criteria:** Admin can list pending, approve→active, reject→rejected; employer cannot access.
- **Difficulty:** L

#### P2-T05 — Align job create status with moderation decision
- **Description:** `JobController@store` uses pending or active per P2-T01; flash message accurate.
- **Files:** `Employer/JobController.php`, create success copy
- **Dependencies:** P2-T01
- **Acceptance criteria:** Created status matches decision; tests updated.
- **Difficulty:** S

#### P2-T06 — Restrict public job show to active (with owner/admin exceptions)
- **Description:** 404 for non-active public view; employer owner and admin can preview.
- **Files:** `Frontend/JobController.php`, optional policy `view`
- **Dependencies:** P1-T05
- **Acceptance criteria:** Pending/closed/rejected not publicly viewable by slug.
- **Difficulty:** M

#### P2-T07 — Harden apply rules
- **Description:** Require active job, non-expired deadline, resume present; friendly errors.
- **Files:** `Applicant/JobApplicationController.php`, job show Blade
- **Dependencies:** P2-T06
- **Acceptance criteria:** Apply blocked with clear flash when rules fail.
- **Difficulty:** M

#### P2-T08 — Cover letter on apply
- **Description:** Optional cover letter field validated and stored.
- **Files:** Form Request (new), `JobApplicationController`, `frontend/jobs/show.blade.php`
- **Dependencies:** P2-T07
- **Acceptance criteria:** Cover letter saved when provided; max length enforced.
- **Difficulty:** M

#### P2-T09 — Phase 2 Pest tests
- **Description:** Close/moderate/apply-guard/cover-letter tests.
- **Files:** `tests/Feature/*`
- **Dependencies:** P2-T02–P2-T08
- **Acceptance criteria:** Suite green with lifecycle coverage.
- **Difficulty:** M

---

### Phase 3

#### P3-T01 — Password reset flow
- **Files:** auth views, routes, notification/mail
- **Dependencies:** Mail configured
- **Acceptance criteria:** Forgot → email → reset → login works
- **Difficulty:** M

#### P3-T02 — Change password (authenticated)
- **Files:** profile/settings controllers + requests + views per role or shared
- **Dependencies:** None
- **Acceptance criteria:** Current password required; session stays valid
- **Difficulty:** M

#### P3-T03 — Email verification (required before apply/post)
- **Files:** `User` model (`MustVerifyEmail`), routes, middleware on apply + job create/store
- **Dependencies:** Mail setup (with P3-T01)
- **Acceptance criteria:** Unverified applicants cannot apply; unverified employers cannot post jobs; verified users can
- **Difficulty:** M

#### P3-T04 — Phase 3 tests + README auth docs
- **Difficulty:** M

---

### Phase 4

#### P4-T01 — `ApplicationSubmitted` notification to employer
#### P4-T02 — `ApplicationStatusUpdated` notification to applicant
#### P4-T03 — Queue notifications + Events/Listeners refactor
#### P4-T04 — Notification fakes in Pest
**(Each: M; depends on prior in phase; files under `app/Notifications`, listeners, controllers)**

---

### Phase 5

#### P5-T01 — Domain factories (Company, Category, JobList, JobApplication, ApplicantProfile, SavedJob)
#### P5-T02 — Fix seeders: employer-owned companies + sample applicants
#### P5-T03 — Broad feature test suite (auth, employer CRUD, admin, saved jobs)
#### P5-T04 — `preventLazyLoading` in local/testing
#### P5-T05 — Remove Pest stub; fix `composer.json` package identity
**(S–L variously; P5-T03 depends on factories)**

---

### Phase 6

#### P6-T01 — Featured job flag + admin/employer controls + homepage query
#### P6-T02 — Deadline / expired UX on cards and detail
#### P6-T03 — Applicant application status timeline UI
#### P6-T04 — Post-register employer company wizard nudge
**(M each)**

---

### Phase 7–9

High-level epics (break into atomic tasks when phase starts):

- **P7:** Messaging schema, UI, policies, notifications, tests
- **P8:** Plans/promotions schema, boost sorting, admin plan UI
- **P9:** Deferred — not this iteration

---

## Open questions (remaining)

None — product decisions for this iteration are complete.

---

## Working agreement

1. **Branch per feature (not per atomic task):** Before coding a feature, create/checkout one branch from `main`. Keep related work on that branch — migrations, models, policies, views, tests, etc. — until the feature is ready. Open one PR and merge to `main`. Do not open a new branch for every small TODO item (e.g. a single migration).
2. **Atomic tasks still apply inside a feature:** Complete **one** `TODO.md` task at a time on the feature branch unless explicitly asked for more. Tasks are implementation units; the branch is the delivery unit.
3. **No agent commits:** The agent never runs `git commit` (or `git push` unless asked). After a commit-worthy task (or logical chunk), suggest a Conventional Commit message for the user to review and commit. Multiple commits on the same feature branch are fine.
4. Follow existing coding style, architecture, naming, and folder structure.
5. If requirements are unclear, **ask** before coding.
6. Prefer tests with each behavioral change (especially from Phase 1 onward).
7. Locked product decisions live in **Product decisions** above — do not reopen without asking.

**Suggested feature → branch mapping (Phase 1)**

| Feature branch (example) | Tasks |
|--------------------------|--------|
| `feat/phase-1-stabilize-core` | P1-T01 … P1-T11 (DB integrity, enums, policies, form requests, throttling, password hashing, tests) |

Later phases get their own feature branches (e.g. `feat/job-lifecycle`, `feat/auth-completeness`).
