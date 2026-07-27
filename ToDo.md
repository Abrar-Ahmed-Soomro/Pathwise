# ToDo — Pathwise Project

Tasks to complete the Pathwise codebase (Laravel + VueJS + AI agent).

## 1. Project Setup
- [x] Initialize Git repo and folder structure (`backend/`, `frontend/`)
- [x] Scaffold Laravel 11 project (PHP 8.2+)
- [x] Configure `.env` (DB, app key, AI API key)
- [x] Install and configure the Laravel AI communication package
- [x] Scaffold Vue 3 + Vite frontend project
- [x] Install frontend deps (Pinia, Vue Router, Axios, Tailwind)

## 2. Database & Models
- [x] Create migration: `classifications` (id, name)
- [x] Create migration: `job_postings` (id, title, description, requirements, user_id)
- [x] Create migration: `skills` (id, name, classification_id, description)
- [x] Create migration: `job_posting_skill` pivot (job_posting_id, skill_id)
- [x] Create migration: `pathwise` (id, user_input JSON, generated_plan JSON, user_id)
- [x] Create migration: `user_skills` pivot (user_id, skill_id)
- [x] Add `career_role` to users table
- [x] Install Laravel Sanctum for API token auth
- [x] Define Eloquent models: User, JobPosting, Skill, Classification, Pathwise
- [x] Define relationships: User↔JobPosting, User↔Pathwise, User↔Skill, JobPosting↔Skill, Skill→Classification

## 3. Sample Dataset
- [x] Write seeder for 5 jobs
- [x] Seed classifications (Frontend, Backend, DevOps, Data, Soft Skills)
- [x] Seed skills with one common skill (all 5 jobs)
- [x] Seed one mostly-required skill (most jobs)
- [x] Seed rare skills (few jobs)
- [x] Attach skills to jobs via pivot

## 4. AI Agent Integration
- [x] Create `AiAgentService` to send job description to AI package
- [x] Define prompt: extract required skills + classification from job text
- [x] Parse AI response into structured skill list
- [x] Handle errors / fallbacks when AI unavailable

## 5. Scoring & Pathwise Logic
- [x] Create `PathwiseService` to compute skill frequency across 5 jobs
- [x] Classify demand: common / mostly_required / rare
- [x] Order pathwise: common → mostly_required → rare, grouped by classification
- [x] Merge AI output with dataset scoring
- [x] Store generated pathwise in `pathwise` table (scoped to user)

## 6. Backend API
- [x] `POST /api/register` — user registration with validation
- [x] `POST /api/login` — user login, returns token
- [x] `POST /api/logout` — revoke auth token
- [x] `GET /api/user` — get authenticated user profile with skills
- [x] `PUT /api/user/profile` — update user profile and skills
- [x] `GET /api/skills` — list all skills with classifications
- [x] `POST /api/jobs` — submit job details (user-scoped, Form Request validation)
- [x] `POST /api/pathwise/generate` — run agent + scoring, return pathwise (user-scoped)
- [x] `GET /api/pathwise` — list user's past pathwise
- [x] `GET /api/pathwise/{id}` — show one pathwise (user-scoped)
- [x] `GET /api/jobs` — list user's seeded jobs
- [x] Add CORS config for Vue frontend
- [x] All data routes protected by `auth:sanctum` middleware

## 7. Frontend — VueJS
- [x] Set up router with auth guards, Pinia stores, Axios with token interceptor
- [x] Build `LoginView` component (email + password form)
- [x] Build `RegisterView` component (name, email, password, career role)
- [x] Build `ProfileView` component (update name, career role, select skills)
- [x] Build `JobInput` component (form: title, description, requirements)
- [x] Build API service layer with auth token injection
- [x] Build `PathwiseView` component (ordered, categorized skill cards)
- [x] Add loading / error states for all API calls
- [x] Style with Tailwind (clean, readable UI)
- [x] Update App.vue nav: show auth state, user name, logout button
- [x] Auto-redirect unauthenticated users to login

## 8. End-to-End Wiring
- [x] Connect Vue form → Laravel API → AI agent → scoring → pathwise response
- [x] All data scoped to authenticated user
- [x] Verify full flow with the 5 seeded jobs
- [x] Test priority ordering (common first, rare last)

## 9. Testing & Quality
- [x] Pest tests: models, auth API, seeder, scoring logic, user-scoped API endpoints
- [x] Vitest tests: Vue components / store
- [x] Run Laravel Pint + Prettier
- [x] 38 backend tests passing, 7 frontend tests passing

## 10. Docs & Polish
- [x] Finalize ReadMe setup instructions
- [x] Add usage examples, API docs, auth flow
- [x] Verify local run (backend serve + frontend dev)
