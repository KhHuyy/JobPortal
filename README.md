# JobConnect — Online Recruitment Platform & Applicant Tracking System (ATS)

> **CT466 — Specialized Project in Information Technology**  
> **College of Information and Communication Technology, Can Tho University**  
> **Student:** Huynh Khanh Huy (`B2306666` — K49)  
> **Academic Supervisor:** Dr. Thai Minh Tuan

---

## Live Deployments

- **Frontend SPA (Vercel):** https://job-portal-jade-iota-88.vercel.app
- **Backend REST API (Render):** https://jobconnect-api-8stu.onrender.com/api
- **Repository:** https://github.com/KhHuyy/JobPortal.git

---

## Overview

**JobConnect** is a decoupled full-stack recruitment platform and Applicant Tracking System (ATS) engineered with a **Laravel 12 RESTful API** backend and a **Vue.js 3 Single Page Application (SPA)** frontend. It connects job seekers, employers, and platform administrators through structured hiring pipelines, private resume storage, and strict Role-Based Access Control (RBAC).

### Key Features by Role

- **Public & Discovery (Guest)**
  - Search and filter active, non-expired job postings by keyword, industry category (10 categories including *Software Engineering*, *Data & AI*, *DevOps & Cloud*, and *HR & Operations*), city, employment type, minimum salary, and skill tag.
  - Explore verified employer profiles and open positions across technology and executive search firms.

- **Candidate Portal (`/candidate/*`)**
  - Manage personal career profile, education history, years of experience, avatar, and profile strength meter.
  - Upload default PDF resumes stored on Laravel's **private `local` disk** and preview them securely in-browser via authenticated **Axios Blob URLs**.
  - Submit job applications with duplicate prevention (application check + database unique constraint returning HTTP `409`), track 5-stage application progress (`Pending` → `Reviewed` → `Interview` → `Offered` / `Rejected`), bookmark saved jobs, and permanently delete own account inside a database transaction.

- **Recruiter ATS Workspace (`/recruiter/*`)**
  - Manage company profile, corporate details, and logo.
  - Create, update (with salary range and future deadline validation), and delete company-scoped job listings tagged with skills.
  - Review job applicants, stream private candidate PDF CVs in-browser, record internal HR evaluation notes, and advance pipeline statuses.

- **Administrator Control Center (`/admin/dashboard`)**
  - Monitor platform KPI statistics (candidates, recruiters, jobs, active/pending postings, total applications).
  - Moderate job submissions (approve to `active` or mark `rejected`).
  - Manage user accounts (search, ban/unban, delete non-admin accounts) and administer Categories & Skills taxonomies.

---

## Technology Stack

| Layer | Technologies |
|---|---|
| **Backend** | PHP `8.2+`, Laravel Framework `12.x`, Laravel Sanctum `4.x` (Bearer Token Auth), Eloquent ORM |
| **Frontend** | Vue.js `3.5` (Composition API, `<script setup>`), Vite `8.x`, Pinia `4.x`, Vue Router `4.x`, Axios, Bootstrap `5.3`, Bootstrap Icons |
| **Database & Storage** | MySQL `8.0` / SQLite (`3NF`, 9 relational tables), segregated `local` (private CVs) and `public` (avatars/logos) storage disks |
| **Testing & QA** | PHPUnit `11.5` (`73 tests`, `164 assertions`, 100% PASS), Vite production bundler |
| **Deployment** | Render (Dockerized PHP `8.2-cli` API) + Vercel (Static SPA with `vercel.json` rewrites) |

---

## Security & Architecture Highlights

- **Decoupled RESTful API:** Standardized JSON contract `{ success, message, data, errors }` across 14 API controllers.
- **Role-Based Access Control:** Custom `RoleMiddleware` enforcing authenticated status, ban checks (`status === 'banned'`), and strict role boundaries (`candidate`, `recruiter`, `admin`).
- **Private CV Streaming & IDOR Prevention:** Resumes are saved on `Storage::disk('local')` (`cvs/*.pdf`) and served only through ownership- or company-scoped endpoints (`/api/candidate/profile/cv`, `/api/candidate/applications/{id}/cv`, `/api/recruiter/applications/{id}/cv`).
- **Race-Condition Duplicate Protection:** Composite unique indexes on `applications(job_id, candidate_id)` and `saved_jobs(user_id, job_id)` backed by `SQLSTATE 23000` exception handling.
- **Clean JSON Error Handling & Rate Limiting:** Unified JSON responses for `401`, `403`, `404`, `409`, and `422` errors in `bootstrap/app.php`; authentication endpoints protected with `throttle:20,1`; strict CORS origin whitelisting in `config/cors.php`.

---

## Project Structure

```text
JobPortal_CT466/
├── backend/                    # Laravel 12 RESTful API
│   ├── app/
│   │   ├── Http/Controllers/Api/   # 14 API controllers (Auth, Public, Candidate, Recruiter, Admin)
│   │   ├── Http/Middleware/        # RoleMiddleware
│   │   └── Models/                 # User, CandidateProfile, Company, Category, Skill, Job, Application, SavedJob
│   ├── bootstrap/app.php           # Middleware aliases & API JSON exception renderers
│   ├── config/cors.php             # CORS origin whitelist
│   ├── database/
│   │   ├── migrations/             # 3NF schema & unique/foreign constraints
│   │   └── seeders/                # DatabaseSeeder (11 companies, 10 categories, 44 skills, jobs & ATS apps)
│   ├── routes/api.php              # API route definitions
│   ├── tests/                      # 8 PHPUnit suites (73 tests, 164 assertions)
│   └── Dockerfile                  # Container image for Render deployment
└── frontend/                   # Vue 3 + Vite SPA
    ├── src/
    │   ├── router/                 # Route definitions & auth/role navigation guards
    │   ├── services/api.js         # Axios instance with Bearer interceptor & 401 handler
    │   ├── stores/                 # Pinia stores (authStore, masterStore)
    │   └── views/                  # Public, Auth, Candidate, Recruiter, and Admin views
    ├── .env.production             # Production VITE_API_URL pointing to Render API
    └── vercel.json                 # Vercel SPA rewrite configuration
```

---

## Local Development Setup

### Prerequisites
- PHP `8.2+` (with `pdo_mysql`, `pdo_sqlite`, `mbstring`, `openssl`, `gd`, `zip`, `fileinfo`) & Composer
- Node.js `20+` & npm
- MySQL `8.0+` or SQLite

### 1. Clone the Repository
```bash
git clone https://github.com/KhHuyy/JobPortal.git
cd JobPortal
```

### 2. Backend Setup (Laravel API)
```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
```

Configure database credentials in `backend/.env` (or use SQLite), then migrate and seed:
```bash
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve --port=8000
```

### 3. Frontend Setup (Vue 3 SPA)
```bash
cd ../frontend
npm install
npm run dev
```

Open http://localhost:5173 in your browser.

---

## Testing & Build Verification

### Backend Automated Tests (PHPUnit)
```bash
cd backend
php artisan test
```
Verified test results: **`73 passed (164 assertions)`** across `AdminManagementTest`, `AuthTest`, `CandidateWorkflowTest`, `RecruiterAtsTest`, `RoleAuthorizationTest`, `SecurityAuditTest`, and baseline `ExampleTest` suites.

### Frontend Production Build
```bash
cd frontend
npm run build
```
Verified clean Vite bundle output (`215 modules transformed`, `0 errors`).

---

## Seeded Demonstration Accounts

All seeded accounts share the default password: **`password123`**

| Role | Email | Description |
|---|---|---|
| **Administrator** | `admin@jobconnect.com` | Full platform governance, job approval, user moderation, taxonomy CRUD |
| **Recruiter (Tech)** | `hr@techcorp.com` | TechCorp Solutions workspace, engineering jobs & ATS pipeline |
| **Recruiter (HR)** | `hr@navigossearch.vn` | Navigos Search Vietnam workspace, HR & Operations positions |
| **Candidate** | `john.doe@gmail.com` | Candidate profile, saved jobs, and active applications |
