# ChakriBazar

### A full-stack job board connecting talent and employers across Bangladesh

[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind-v4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Vite](https://img.shields.io/badge/Vite-8-646CFF?style=flat-square&logo=vite&logoColor=white)](https://vitejs.dev)
[![Pest](https://img.shields.io/badge/Pest-4-18B6B0?style=flat-square)](https://pestphp.com)
[![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)](LICENSE)

**ChakriBazar** is a role-based career platform where job seekers discover opportunities, employers hire with a clear applicant pipeline, and admins keep the marketplace healthy — all built with modern Laravel practices.

> *Chakri* (চাকরি) means *job* in Bengali — this project is purpose-built around the Bangladesh job market, with BDT salaries, local cities, and real hiring workflows.

---

## Why this project?

Most portfolio apps stop at CRUD. ChakriBazar goes further:

| Capability | What it demonstrates |
|------------|----------------------|
| **Three distinct portals** | Applicants, employers, and admins — each with role-gated routes and tailored dashboards |
| **Hiring pipeline** | Employers move candidates through Applied → Shortlisted → Rejected → Hired |
| **Production-minded auth** | Session auth, roles, password reset, change-password, required email verification |
| **Real uploads** | Resume files and company logos with storage linking |
| **Search & discovery** | Filterable public job board with SEO-friendly slugs |
| **Modern frontend craft** | Blade + Tailwind v4 + Vite 8 + TinyMCE for rich job posts |

---

## Features

### For job seekers
- Browse and filter jobs by keyword, location, type, experience, and category
- Build a profile with skills, education, experience, and resume upload
- Apply in one step using the saved resume (duplicate applications blocked)
- Track application history and save jobs for later
- Reset or change password; verify email before applying
- Email alert when application status changes

### For employers
- Create and manage a company profile with logo branding
- Post, edit, and close job listings with rich-text descriptions (new posts start as `pending` for admin approval)
- Review applicants and update hiring status in a clear pipeline
- Dashboard overview of listings, active jobs, and applicant volume
- Reset or change password; verify email before posting jobs
- Email alert when someone applies to a listing

### For administrators
- Platform-wide stats: users, companies, jobs, and applications
- User management with role filtering and role updates
- Dynamic job category CRUD
- Job moderation queue (approve / reject pending listings)
- Reports: jobs by status, users by role, top companies and jobs

### Public experience
- Marketing landing page tailored for Bangladesh careers
- Job listing and detail pages with slug-based URLs
- Role-aware registration (applicant or employer)
- Forgot-password recovery via email

---

## Tech stack

| Layer | Technology |
|-------|------------|
| Backend | Laravel 13, PHP 8.3 |
| Database | Eloquent ORM · SQLite (default) / MySQL-ready |
| Frontend | Blade templates, Tailwind CSS v4, Vite 8 |
| Editor | TinyMCE 8 (job descriptions) |
| Auth | Custom session-based authentication + role middleware |
| Validation | Form Request classes |
| Testing | Pest 4 |
| Code quality | Laravel Pint, Commitlint + Husky |
| Dev tooling | Concurrently (serve + queue + Vite), Laravel Boost |

---

## Architecture at a glance

```text
┌─────────────┐     ┌──────────────┐     ┌────────────┐
│  Applicant  │     │   Employer   │     │   Admin    │
│  Dashboard  │     │  Dashboard   │     │ Dashboard  │
└──────┬──────┘     └──────┬───────┘     └─────┬──────┘
       │                   │                   │
       └─────────────┬─────┴───────────────────┘
                     │  RoleMiddleware
                     ▼
              ┌─────────────┐
              │   Laravel   │
              │ Controllers │
              │   + Models  │
              └──────┬──────┘
                     │
         JobList · Application · Company
         Category · Profile · SavedJob
```

**Domain models:** `User`, `Company`, `Category`, `JobList`, `JobApplication`, `ApplicantProfile`, `SavedJob`

---

## Screenshots

| Landing | Job board | Employer dashboard |
|---------|-----------|--------------------|
| <img width="1920" height="1032" alt="Screenshot 2026-07-14 051557" src="https://github.com/user-attachments/assets/21f89641-3574-4159-bcb4-18b2280ce2b7" /> | <img width="1920" height="1032" alt="Screenshot 2026-07-14 051628" src="https://github.com/user-attachments/assets/91ead40d-bf52-4ae4-abe1-9ddca6d5fd61" /> | <img width="1920" height="1032" alt="Screenshot 2026-07-14 051702" src="https://github.com/user-attachments/assets/2fb582fe-4bd2-4891-807d-c2542f1f7aed" /> |

---

## Getting started

### Requirements

- PHP 8.3+
- Composer
- Node.js 18+ & npm
- SQLite (default) or MySQL / MariaDB

### Installation

```bash
# Clone the repository
git clone https://github.com/asaduzzaman-anik/chakri-bazar.git
cd chakri-bazar

# Install PHP dependencies & prepare the app
composer install
cp .env.example .env
php artisan key:generate

# Database (SQLite is ready out of the box)
# For MySQL, update DB_* in .env then:
php artisan migrate --seed

# Storage link for resumes & company logos
php artisan storage:link

# Frontend assets
npm install
npm run build
```

Or use the project setup script:

```bash
composer setup
php artisan db:seed
php artisan storage:link
```

### Run locally

```bash
# Recommended: app server + queue worker + Vite in one command
composer dev
```

Then visit **http://127.0.0.1:8000**

Alternatively:

```bash
php artisan serve
npm run dev
```

### Tests

```bash
composer test
# or
php artisan test
```

### Commit convention

Commit messages are validated automatically with **Commitlint** and **Husky** on every `git commit` (via the `commit-msg` hook). Husky is enabled by `npm install` through the `prepare` script.

Use [Conventional Commits](https://www.conventionalcommits.org/):

```text
type: short summary
```

Allowed types: `feat`, `fix`, `refactor`, `docs`, `style`, `test`, `chore`, `build`, `ci`, `perf`, `revert`

Rules:
- Type must be lowercase
- Subject required (no empty messages)
- No trailing period on the subject
- Header max length: 100 characters

Examples:

```text
feat: add employer applicant pipeline status updates
fix: prevent duplicate job applications
docs: add commit convention section to README
chore: configure commitlint and husky
```

Invalid messages (e.g. `Added some stuff.`) are rejected before the commit is created.

---

## Demo credentials

After seeding:

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@chakribazar.com` | `password123` |
| Employer | `employer@chakribazar.com` | `password123` |
| Applicant | `applicant@chakribazar.com` | `password123` |

Additional demo employers: `employer2@chakribazar.com`, `employer3@chakribazar.com`.  
Additional demo applicants: `applicant2@chakribazar.com`, `applicant3@chakribazar.com` (same password).

Seed data includes sample categories, one company per employer (Dhaka / Chattogram / Remote), applicant profiles with resumes, and job posts (active + pending for moderation) with BDT salary ranges.

---

## Auth & email delivery

ChakriBazar uses custom session auth (not a Breeze/Jetstream starter alone) with role middleware and policies.

### Account flows

| Flow | Who | How |
|------|-----|-----|
| Register / login / logout | Guest / any role | `/register`, `/login`, `POST /logout` |
| Forgot password | Guest | `/forgot-password` → email link → `/reset-password/{token}` |
| Change password | Authenticated | `/account/password` (sidebar in every portal) |
| Verify email | Authenticated | Link in email, or `/email/verify` + resend |

**Email verification is required** before:

- Applicants can apply (`POST /applicant/jobs/{job}/apply`)
- Employers can open or submit the post-job form (`/employer/jobs/create`, `POST /employer/jobs`)

Unverified users are redirected to the verification notice page. Dashboards and browsing still work without verification.

### Configure real email (required for verification & password reset)

By default local apps often use `MAIL_MAILER=log`, which only writes messages to `storage/logs/laravel.log`. For real inbox delivery, set SMTP in `.env`:

```env
MAIL_MAILER=smtp
MAIL_SCHEME=tls
MAIL_HOST=smtp-relay.brevo.com
MAIL_PORT=587
MAIL_USERNAME=your-smtp-login
MAIL_PASSWORD=your-smtp-key
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"
```

Common providers:

| Provider | Host | Notes |
|----------|------|--------|
| **Brevo** (free tier) | `smtp-relay.brevo.com` | SMTP key from Brevo → SMTP & API |
| **Gmail** | `smtp.gmail.com` | Use a [Google App Password](https://myaccount.google.com/apppasswords); port `587` |
| **Resend** | set `MAIL_MAILER=resend` + `RESEND_API_KEY` | Requires `composer require resend/resend-php` |

Then clear config cache if needed:

```bash
php artisan config:clear
```

Register a user with a real address you control — the verification email should arrive in that inbox. Links use `APP_URL` (e.g. `http://chakri_bazar.test`), so that host must resolve on the machine where you open the link.

### Queue worker (application emails)

Application notifications (`ApplicationSubmitted`, `ApplicationStatusUpdated`) are queued. With `QUEUE_CONNECTION=database` in `.env`, run a worker so mail actually leaves the queue:

```bash
php artisan queue:work
```

Or use the project dev script (includes `queue:listen`):

```bash
composer dev
```

Tests use `QUEUE_CONNECTION=sync` and `MAIL_MAILER=array` (see `phpunit.xml`).

### Notification feature tests

```bash
php artisan test --compact tests/Feature/ApplicationSubmittedNotificationTest.php tests/Feature/ApplicationStatusUpdatedNotificationTest.php
```

These suites use `Notification::fake()` / `Event::fake()` to assert employer apply alerts and applicant status updates without hitting SMTP or the database queue.

### Auth feature tests

```bash
php artisan test --compact tests/Feature/PasswordResetTest.php tests/Feature/ChangePasswordTest.php tests/Feature/EmailVerificationTest.php
```

Automated tests use `MAIL_MAILER=array` (see `phpunit.xml`) and never hit a real SMTP server.

---

## Project structure

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          # Users, categories, reports
│   │   ├── Applicant/      # Profile, applications, saved jobs
│   │   ├── Employer/       # Company profile, job CRUD, pipeline
│   │   ├── Frontend/       # Public home & job board
│   │   └── Auth/           # Login, register, password reset/change, email verify
│   ├── Middleware/         # RoleMiddleware
│   └── Requests/           # Form validation
├── Models/                 # Domain Eloquent models
resources/
├── views/
│   ├── frontend/           # Public site
│   ├── backend/            # Role dashboards
│   └── components/         # Reusable UI (stat cards, icons, modals)
database/
├── migrations/
└── seeders/                # Admin, categories, demo companies & jobs
```

---

## Roadmap

Ideas for the next iteration:

- [x] Email notifications on new applications and status changes
- [ ] Dynamic featured jobs on the homepage (fully DB-driven)
- [ ] Deeper feature-test coverage for auth, jobs, and hiring flows
- [ ] Application messaging between employers and candidates
- [ ] Optional job promotions / subscription plans

---

## Author

**Asaduzzaman Anik**

- GitHub: [@asaduzzaman-anik](https://github.com/asaduzzaman-anik)
- Repository: [chakri-bazar](https://github.com/asaduzzaman-anik/chakri-bazar)

Built as a portfolio project to showcase Laravel architecture, multi-role authorization, thoughtful UI, and end-to-end product thinking — not just “another todo app.”

---

## License

This project is open-sourced under the [MIT license](https://opensource.org/licenses/MIT).
