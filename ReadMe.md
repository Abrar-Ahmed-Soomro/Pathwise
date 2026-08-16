# Pathwise

A learning-path generator that turns real job postings into personalized, prioritized pathwise. Built with **Laravel** (API + AI orchestration) and **VueJS** (interactive frontend), using an existing Laravel AI communication package to talk to the AI agent.

## Problem

People want to learn the right skills in the right order, but job markets are noisy. This project helps them by analyzing job descriptions and producing a structured, demand-weighted learning plan.

## Concept

- A user enters **job details** (title, description, requirements) into the app.
- An **AI agent** reads the prompt, parses the job description, and builds a **pathwise** of skills to learn.
- The system tracks **5 jobs** as a sample dataset. Each job requires a different mix of skills:
  - **One skill is common** to all jobs (foundational — learn first).
  - **One skill is mostly required** (high demand — learn early).
  - **Some skills are rare** (learn later / optional).
- Skills are **categorized by classification** (e.g. Frontend, Backend, DevOps, Data, Soft Skills) so the pathwise is well organized.
- The pathwise is **prioritized by demand**: highly required skills are learned first because they appear across the most jobs.

## How It Works

1. **Input** — VueJS form collects job details from the user.
2. **AI Agent** — Laravel uses an existing AI connectivity/communication package to send the job description to the AI, which extracts required skills and classifies them.
3. **Scoring** — Skills are scored by frequency across the 5 jobs (common > mostly required > rare).
4. **pathwise** — The agent returns an ordered, categorized learning plan rendered in VueJS.

## Tech Stack

### Backend — Laravel

- **Framework:** Laravel 11 (PHP 8.2+)
- **Web server:** Nginx or Apache (local: `php artisan serve`)
- **Database:** MySQL (or PostgreSQL) — stores jobs, skills, classifications, and generated pathwise
- **ORM:** Eloquent
- **API:** Laravel Sanctum (token auth, if user accounts are needed) or stateless JSON API
- **AI integration:** Existing Laravel AI communication package (e.g. `openai-php/laravel`, `prism-php/prism`, or a custom agent package) for prompting the AI agent
- **Validation:** Laravel Form Requests for job input
- **Queues (optional):** Laravel Queue + Redis for async AI calls
- **Testing:** PHPUnit / Pest

### Frontend — VueJS

- **Framework:** Vue 3 (Composition API, `<script setup>`)
- **Build tool:** Vite
- **State management:** Pinia
- **HTTP client:** Axios (or `fetch`)
- **Routing:** Vue Router
- **UI:** Tailwind CSS (or a component library like Element Plus / PrimeVue)
- **Visualization:** Render pathwise as ordered, categorized lists/cards (optional: a timeline or tree component)

### DevOps / Tooling

- **Version control:** Git + GitHub
- **Environment:** `.env` for API keys and DB config
- **Package managers:** Composer (PHP), npm (JS)
- **Code quality:** Laravel Pint (PHP), ESLint + Prettier (JS)
- **Local dev:** Laravel Sail or Docker (optional)

## Data Model

- `Job` — id, title, description, requirements (text), created_at
- `Classification` — id, name (e.g. Frontend, Backend, DevOps, Data, Soft Skills)
- `Skill` — id, name, classification_id, description
- `JobSkill` — job_id, skill_id (pivot; frequency across jobs = demand weight)
- `Pathwise` — id, user_input (job details), generated_plan (JSON: ordered + categorized skills), created_at

### Sample Dataset (5 Jobs)

| Job | Common Skill | Mostly Required | Rare Skills |
|-----|--------------|-----------------|-------------|
| Job 1 | Skill X | Skill Y | A, B |
| Job 2 | Skill X | Skill Y | C |
| Job 3 | Skill X | Skill Y | D, E |
| Job 4 | Skill X | Skill Y | F |
| Job 5 | Skill X | Skill Y | G, H |

- **Skill X** = common (all 5) → learn first
- **Skill Y** = mostly required (most jobs) → learn second
- **A–H** = rare → learn later

## Priority / Scoring Logic

1. Count how many of the 5 jobs require each skill (frequency).
2. Classify demand:
   - `common` — appears in all jobs
   - `mostly_required` — appears in most jobs
   - `rare` — appears in few jobs
3. Order pathwise: common → mostly_required → rare, grouped by `Classification`.
4. AI agent refines ordering and adds learning resources/notes per skill.

## Work Required (Build Plan)

1. **Scaffold Laravel** project, configure DB, install AI package.
2. **Design & run migrations** for Job, Classification, Skill, JobSkill, Pathwise.
3. **Seed 5 jobs** with their skills and classifications (sample dataset).
4. **Build Eloquent models & relationships** (Job↔Skill many-to-many, Skill→Classification).
5. **Create AI service** that sends job description to the agent and parses returned skills + classifications.
6. **Implement scoring service** to compute demand weight and order the pathwise.
7. **Build REST API endpoints**: submit job details, get generated pathwise.
8. **Scaffold VueJS** app (Vite), set up router, Pinia, Axios, Tailwind.
9. **Build job input form** (Vue) posting to Laravel API.
10. **Build pathwise view** (Vue) rendering ordered, categorized skills from API.
11. **Wire AI agent flow** end-to-end (input → agent → scoring → pathwise).
12. **Add tests** (Pest for backend, Vitest for frontend).
13. **Polish UI**, write docs, deploy/run locally.

## Getting Started

### Prerequisites

- PHP 8.2+
- Composer
- Node.js 18+
- SQLite (default) or MySQL/PostgreSQL

### Local Testing (Development)

Run the backend and frontend dev servers side by side.

#### Backend

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The API will be available at `http://localhost:8000`.

#### Frontend

```bash
cd frontend
npm install
npm run dev
```

The frontend will be available at `http://localhost:5173` with API proxy to the backend.

#### Running Tests

```bash
# Backend (Pest)
cd backend && php artisan test

# Frontend (Vitest)
cd frontend && npm test
```

### Deployment (Production)

Build the Vue app into Laravel's `public/` directory so the whole app (SPA + `/api`)
is served from **one origin** on **any port**:

```bash
# 1. Build the frontend
cd frontend
npm install
npm run build                          # outputs to frontend/dist

# 2. Deploy the build into Laravel's public dir
cd ../backend
mkdir -p public
rsync -a --delete \
    --exclude index.php \
    --exclude .htaccess \
    --exclude robots.txt \
    --exclude favicon.ico \
    ../frontend/dist/ public/

# 3. Run
php artisan serve                     # or: php artisan serve --port=8080
```

Open `http://localhost:8080` (or whatever port you chose) — no port-8000/proxy dependency.

If you want to host the frontend separately, build with a custom API URL:

```bash
cd frontend
VITE_API_BASE_URL=https://api.example.com npm run build
# serve the frontend/dist directory with any static host
```

#### Nginx (PHP-FPM)

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /path/to/Pathwise/backend/public;
    index index.php;

    location /api/ {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location / {
        try_files $uri /index.html;   # SPA fallback
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
    }
}
```

### AI Configuration

To enable AI-powered skill extraction, add your OpenAI API key to `backend/.env`:

```
OPENAI_API_KEY=sk-your-key-here
OPENAI_MODEL=gpt-4o-mini
```

Without an API key, the system uses a fallback keyword-based skill extractor.

### API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/api/jobs` | List all seeded jobs with skills |
| `POST` | `/api/jobs` | Create a new job posting |
| `POST` | `/api/pathwise/generate` | Generate a learning path from job input |
| `GET` | `/api/pathwise` | List past generated learning paths |
| `GET` | `/api/pathwise/{id}` | Get a specific learning path |

## Goals

- Help people build a **well-structured learning plan** based on real job demand.
- Make skill prioritization transparent and data-driven.
- Keep skills cleanly classified for easy navigation.
