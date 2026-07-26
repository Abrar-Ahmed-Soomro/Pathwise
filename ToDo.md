# ToDo — RoadMap Project

Tasks to complete the RoadMap codebase (Laravel + VueJS + AI agent).

## 1. Project Setup
- [ ] Initialize Git repo and folder structure (`backend/`, `frontend/`)
- [ ] Scaffold Laravel 11 project (PHP 8.2+)
- [ ] Configure `.env` (DB, app key, AI API key)
- [ ] Install and configure the Laravel AI communication package
- [ ] Scaffold Vue 3 + Vite frontend project
- [ ] Install frontend deps (Pinia, Vue Router, Axios, Tailwind)

## 2. Database & Models
- [ ] Create migration: `classifications` (id, name)
- [ ] Create migration: `jobs` (id, title, description, requirements)
- [ ] Create migration: `skills` (id, name, classification_id, description)
- [ ] Create migration: `job_skill` pivot (job_id, skill_id)
- [ ] Create migration: `roadmaps` (id, user_input JSON, generated_plan JSON)
- [ ] Define Eloquent models: Job, Skill, Classification, Roadmap
- [ ] Define relationships: Job↔Skill (many-to-many), Skill→Classification (belongsTo)

## 3. Sample Dataset
- [ ] Write seeder for 5 jobs
- [ ] Seed classifications (Frontend, Backend, DevOps, Data, Soft Skills)
- [ ] Seed skills with one common skill (all 5 jobs)
- [ ] Seed one mostly-required skill (most jobs)
- [ ] Seed rare skills (few jobs)
- [ ] Attach skills to jobs via pivot

## 4. AI Agent Integration
- [ ] Create `AiAgentService` to send job description to AI package
- [ ] Define prompt: extract required skills + classification from job text
- [ ] Parse AI response into structured skill list
- [ ] Handle errors / fallbacks when AI unavailable

## 5. Scoring & Roadmap Logic
- [ ] Create `RoadmapService` to compute skill frequency across 5 jobs
- [ ] Classify demand: common / mostly_required / rare
- [ ] Order roadmap: common → mostly_required → rare, grouped by classification
- [ ] Merge AI output with dataset scoring
- [ ] Store generated roadmap in `roadmaps` table

## 6. Backend API
- [ ] `POST /api/jobs` — submit job details (Form Request validation)
- [ ] `POST /api/roadmap/generate` — run agent + scoring, return roadmap
- [ ] `GET /api/roadmaps` — list past roadmaps
- [ ] `GET /api/roadmaps/{id}` — show one roadmap
- [ ] `GET /api/jobs` — list seeded jobs
- [ ] Add CORS config for Vue frontend

## 7. Frontend — VueJS
- [ ] Set up router, Pinia store, Axios base URL
- [ ] Build `JobInput` component (form: title, description, requirements)
- [ ] Build API service layer (calls Laravel endpoints)
- [ ] Build `RoadmapView` component (ordered, categorized skill cards)
- [ ] Add loading / error states for AI calls
- [ ] Style with Tailwind (clean, readable roadmap UI)

## 8. End-to-End Wiring
- [ ] Connect Vue form → Laravel API → AI agent → scoring → roadmap response
- [ ] Verify full flow with the 5 seeded jobs
- [ ] Test priority ordering (common first, rare last)

## 9. Testing & Quality
- [ ] Pest tests: models, seeder, scoring logic, API endpoints
- [ ] Vitest tests: Vue components / store
- [ ] Run Laravel Pint + ESLint/Prettier
- [ ] Manual smoke test of full user flow

## 10. Docs & Polish
- [ ] Finalize ReadMe setup instructions
- [ ] Add screenshots / usage example
- [ ] Verify local run (backend serve + frontend dev)
