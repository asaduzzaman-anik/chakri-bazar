# ChakriBazar — Implementation TODO

Track progress here. **Complete one task at a time** unless explicitly told otherwise.

Full analysis and phase specs: [`ROADMAP.md`](./ROADMAP.md)

**Process**
- Work **only on `main`** — do not create feature/phase branches
- Implement **one atomic task at a time** on `main`
- Agent never commits — suggests a Conventional Commit message when a chunk is commit-worthy
- User reviews and commits on `main`

**Branch:** `main`  
**Next task:** `P7-T00` — Break messaging into atomic tasks when Phase 7 starts

---



## Phase 1 — Stabilize core

- [x] **P1-T01** — Unique constraint on `job_applications (user_id, job_list_id)`
  - Files: `database/migrations/2026_07_23_224318_add_unique_user_job_to_job_applications_table.php`
  - Depends: —
  - AC: Migration clean; duplicates impossible at DB layer
  - Difficulty: S

- [x] **P1-T02** — Indexes for job listing filters / status queries
  - Files: `database/migrations/2026_07_23_225127_add_job_list_and_application_indexes.php`
  - Depends: —
  - AC: Useful indexes on `job_lists` (and applications if needed)
  - Difficulty: S

- [x] **P1-T03** — Complete `User` relations + fillable consistency
  - Files: `app/Models/User.php`
  - Depends: —
  - AC: `company`, `jobApplications`, `savedJobs`; fillable styles aligned
  - Difficulty: S

- [x] **P1-T04** — Add `Role`, `JobStatus`, `ApplicationStatus` enums
  - Files: `app/Enums/*.php` (+ wire into at least one request/controller)
  - Depends: —
  - AC: Enums match DB values; usable in validation
  - Difficulty: M

- [x] **P1-T05** — `JobListPolicy` + employer ownership via authorize
  - Files: `app/Policies/JobListPolicy.php`, `Employer/JobController.php`
  - Depends: P1-T03
  - AC: Cross-company edit/delete → 403
  - Difficulty: M

- [x] **P1-T06** — `JobApplicationPolicy`
  - Files: `app/Policies/JobApplicationPolicy.php`, related controllers
  - Depends: P1-T03, P1-T05
  - AC: Cross-company status update → 403
  - Difficulty: M

- [x] **P1-T07** — Form Request for application status update
  - Files: `app/Http/Requests/Employer/UpdateApplicationStatusRequest.php`, `Employer/JobController.php`
  - Depends: P1-T04 (preferred)
  - AC: Inline validate removed; uses validated data
  - Difficulty: S

- [x] **P1-T08** — Form Request for admin user role update
  - Files: `app/Http/Requests/Admin/UpdateUserRoleRequest.php`, `Admin/UserController.php`
  - Depends: P1-T04 (preferred)
  - AC: Same behavior; admin-only authorize
  - Difficulty: S

- [x] **P1-T09** — Throttle login/register POST routes
  - Files: `routes/web.php` / rate limiter config
  - Depends: —
  - AC: Excess attempts → 429; normal login works
  - Difficulty: S

- [x] **P1-T10** — Normalize password hashing (register / seeder / factory)
  - Files: `AuthController.php`, `AdminUserSeeder.php`, `UserFactory.php`
  - Depends: —
  - AC: Documented passwords still log in; single hashing approach
  - Difficulty: S

- [x] **P1-T11** — Phase 1 Pest feature tests
  - Files: `tests/Feature/*.php`
  - Depends: P1-T01, P1-T05, P1-T06, P1-T09
  - AC: `php artisan test` green with new coverage
  - Difficulty: M

---



## Phase 2 — Job lifecycle

- [x] **P2-T01** — Decide: new jobs `pending` (moderation) vs `active` (immediate)
  - **DECIDED:** new jobs → `pending`; admin approve → `active`
  - Files: `ROADMAP.md` Product decisions
  - AC: Decision recorded ✓
  - Difficulty: S

- [x] **P2-T02** — Employer close-job action + UI
  - Files: `routes/web.php`, `Employer/JobController.php`, employer job views
  - Depends: P1-T05
  - AC: Owner closes job; leaves public board
  - Difficulty: M

- [x] **P2-T03** — Employer reopen-job action + UI
  - Files: same as P2-T02
  - Depends: P2-T01, P2-T02
  - AC: Reopen respects moderation decision
  - Difficulty: S

- [x] **P2-T04** — Admin job moderation queue (list / approve / reject)
  - Files: Admin moderation controller + `backend/admin/jobs/moderation/*`, routes, sidebar
  - Depends: P2-T01
  - AC: Admin moderates pending; employer cannot access
  - Difficulty: L

- [x] **P2-T05** — Align `JobController@store` status + flash with P2-T01
  - Files: `Employer/JobController.php`
  - Depends: P2-T01
  - AC: Create status matches decision
  - Difficulty: S

- [x] **P2-T06** — Restrict public `jobs.show` to active (owner/admin preview OK)
  - Files: `Frontend/JobController.php`
  - Depends: P1-T05
  - AC: Non-active slugs 404 for public
  - Difficulty: M

- [x] **P2-T07** — Harden apply (active + deadline + resume required)
  - Files: `Applicant/JobApplicationController.php`, job show view
  - Depends: P2-T06
  - AC: Clear errors when blocked
  - Difficulty: M

- [x] **P2-T08** — Cover letter on apply
  - Files: Form Request, `JobApplicationController`, job show view
  - Depends: P2-T07
  - AC: Optional cover letter stored + validated
  - Difficulty: M

- [x] **P2-T09** — Phase 2 Pest tests
  - Files: `tests/Feature/*`
  - Depends: P2-T02–P2-T08
  - AC: Suite green
  - Difficulty: M

---



## Phase 3 — Account & auth

- [x] **P3-T01** — Password reset (forgot / email / reset form)
  - Files: auth views, routes, `PasswordResetLinkController` / `NewPasswordController`
  - Depends: mail configured (local: `log` / `array` driver OK)
  - AC: Forgot → email → reset → login works
  - Difficulty: M

- [x] **P3-T02** — Authenticated change-password
  - Files: `Auth/PasswordController`, `ChangePasswordRequest`, `backend/account/password`, portal sidebars
  - Depends: —
  - AC: Current password required; session stays valid
  - Difficulty: M

- [x] **P3-T03** — Email verification (**required** before apply / post job)
  - Files: `User` (`MustVerifyEmail`), verification routes/UI, `verified` on apply + job create/store
  - Depends: mail setup (with P3-T01)
  - AC: Unverified users blocked from apply and job post
  - Difficulty: M

- [x] **P3-T04** — Phase 3 tests + README auth docs
  - Files: `PasswordResetTest`, `ChangePasswordTest`, `EmailVerificationTest`, `README.md`
  - Difficulty: M

---



## Phase 4 — Notifications & async

- [x] **P4-T01** — Notify employer on new application
  - Files: `ApplicationSubmitted` notification, `Applicant/JobApplicationController`
  - AC: Employer receives mail when someone applies
  - Difficulty: M

- [x] **P4-T02** — Notify applicant on status change
  - Files: `ApplicationStatusUpdated` notification, `Employer/JobController`
  - AC: Applicant receives mail when status changes
  - Difficulty: M

- [x] **P4-T03** — Queue notifications + Events/Listeners
  - Files: `JobApplicationSubmitted` / `JobApplicationStatusChanged` events + listeners; queued notifications
  - AC: Controllers dispatch events; mail notifications implement `ShouldQueue`
  - Difficulty: M

- [x] **P4-T04** — Pest notification fakes
  - Files: `ApplicationSubmittedNotificationTest`, `ApplicationStatusUpdatedNotificationTest`, README
  - AC: `Notification::fake()` / `Event::fake()` cover apply + status flows
  - Difficulty: S

---



## Phase 5 — Tests & seed data

- [x] **P5-T01** — Factories for Company, Category, JobList, JobApplication, ApplicantProfile, SavedJob
  - Difficulty: M

- [x] **P5-T02** — Fix seeders (employer-owned companies + demo applicants)
  - Difficulty: M

- [x] **P5-T03** — Broad feature test suite
  - Depends: P5-T01
  - Difficulty: L

- [x] **P5-T04** — `Model::preventLazyLoading()` in local/testing
  - Difficulty: S

- [x] **P5-T05** — Remove Pest stub; fix `composer.json` package identity
  - Difficulty: S

---



## Phase 6 — Discovery & UX

- [x] **P6-T01** — Featured jobs flag + homepage curation
  - Difficulty: M

- [x] **P6-T02** — Deadline / expired UX
  - Difficulty: M

- [x] **P6-T03** — Applicant status timeline UI
  - Difficulty: M

- [x] **P6-T04** — Employer post-register company profile nudge/wizard
  - Difficulty: S

---



## Phase 7 — Messaging (epic)

- [ ] **P7-T00** — Break messaging into atomic tasks when Phase 7 starts
  - Depends: Phase 4 (notifications) complete first — **confirmed order**

---



## Phase 8 — Promotions (manual boost epic)

- [ ] **P8-T00** — Break manual-boost promotions into atomic tasks when Phase 8 starts
  - **DECIDED:** manual boost only — no Stripe/billing
  - Align with Phase 6 featured-job work to avoid duplicate schema

---



## Phase 9 — Public API — DEFERRED

- [x] **P9-T00** — Public API **not in this iteration** (2026-07-24)
  - Do not break into Sanctum/API tasks unless scope is reopened

---



## Open questions (remaining)

None.

### Decided

- [x] New jobs: `pending` (admin approve) → **P2-T01**
- [x] Email verification: **required** before apply/post → **P3-T03**
- [x] Authz: **Policies +** `users.role` **only** (no Spatie)
- [x] Promotions: **manual boost** (no billing)
- [x] Order: **notifications (Phase 4) → messaging (Phase 7)**
- [x] Public API: **out of scope** this iteration → **P9 deferred**
- [x] Git workflow: **work only on `main`** (no feature branches)

---



## Completed

- [x] **P2-T01** — Product decision: new jobs `pending` (2026-07-24)
- [x] **P9-T00** — Public API deferred / not this iteration (2026-07-24)
- [x] **P1-T01** — Unique constraint on job applications (2026-07-24)
- [x] **P1-T02** — Job list / application indexes (2026-07-24)
- [x] **P1-T03** — User relations + fillable consistency (2026-07-24)
- [x] **P1-T04** — Role / JobStatus / ApplicationStatus enums (2026-07-24)
- [x] **P1-T05** — JobListPolicy + employer ownership (2026-07-24)
- [x] **P1-T06** — JobApplicationPolicy (2026-07-24)
- [x] **P1-T07** — UpdateApplicationStatusRequest (2026-07-24)
- [x] **P1-T08** — UpdateUserRoleRequest (2026-07-24)
- [x] **P1-T09** — Throttle login/register POSTs (2026-07-24)
- [x] **P1-T10** — Normalize password hashing via model cast (2026-07-24)
- [x] **P1-T11** — Phase 1 Pest feature tests (2026-07-24)
- [x] **P2-T02** — Employer close-job action + UI (2026-07-24)
- [x] **P2-T03** — Employer reopen-job action + UI (2026-07-24)
- [x] **P2-T05** — New jobs start as pending (2026-07-24)
- [x] **P2-T06** — Public job show restricted to active (2026-07-24)
- [x] **P2-T04** — Admin job moderation queue (2026-07-24)
- [x] **P2-T07** — Harden apply rules (2026-07-24)
- [x] **P2-T08** — Optional cover letter on apply (2026-07-24)
- [x] **P2-T09** — Phase 2 Pest feature tests (2026-07-24)
- [x] **P3-T01** — Password reset flow (2026-08-07)
- [x] **P3-T02** — Authenticated change-password (2026-08-08)
- [x] **P3-T03** — Email verification before apply/post (2026-08-08)
- [x] **P3-T04** — Phase 3 tests + README auth docs (2026-08-08)
- [x] **P4-T01** — Notify employer on new application (2026-08-09)
- [x] **P4-T02** — Notify applicant on status change (2026-08-09)
- [x] **P4-T03** — Queue notifications + Events/Listeners (2026-08-09)
- [x] **P4-T04** — Pest notification fakes (2026-08-09)
- [x] **P5-T01** — Domain factories (2026-08-10)
- [x] **P5-T02** — Fix seeders for employers + applicants (2026-08-10)
- [x] **P5-T03** — Broad feature test suite (2026-08-10)
- [x] **P5-T04** — preventLazyLoading in non-production (2026-08-10)
- [x] **P5-T05** — Remove Pest stub; fix composer.json identity (2026-08-10)
- [x] **P6-T01** — Featured jobs flag + homepage curation (2026-08-17)
- [x] **P6-T02** — Deadline / expired UX (2026-08-17)
- [x] **P6-T03** — Applicant status timeline UI (2026-08-17)
- [x] **P6-T04** — Employer company profile nudge (2026-08-17)
