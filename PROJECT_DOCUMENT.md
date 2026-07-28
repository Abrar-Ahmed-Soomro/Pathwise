# Pathwise — Project Documentation

> A learning-path generator that turns real job postings into personalized, prioritized learning plans. Built with **Laravel** (API + AI orchestration) and **Vue 3** (interactive frontend).

---

## Table of Contents

1. [Project Purpose](#1-project-purpose)
2. [Tech Stack](#2-tech-stack)
3. [Architecture Overview](#3-architecture-overview)
4. [Backend Structure](#4-backend-structure)
5. [Frontend Structure](#5-frontend-structure)
6. [Database Schema (ERD)](#6-database-schema-erd)
7. [API Endpoints](#7-api-endpoints)
8. [Complete Flowchart](#8-complete-flowchart)
9. [Features](#9-features)
10. [Data Flow & Scoring Logic](#10-data-flow--scoring-logic)
11. [Directory Structure](#11-directory-structure)

---

## 1. Project Purpose

**Problem:** Job markets are noisy and constantly evolving. People want to learn the right skills in the right order but struggle to identify which skills are truly in demand and how to prioritize their learning.

**Solution:** Pathwise allows users to paste real job descriptions, extracts skills using AI, and generates a structured, demand-weighted learning plan. Skills are categorized by type (Frontend, Backend, DevOps, Data, Soft Skills) and prioritized by how frequently they appear across all analyzed jobs.

---

## 2. Tech Stack

### Backend — Laravel 11

| Component | Technology |
|---|---|
| Framework | Laravel 11 (PHP 8.2+) |
| Database | SQLite (default), MySQL/PostgreSQL supported |
| ORM | Eloquent |
| API Auth | Laravel Sanctum (token-based) |
| AI Integration | `openai-php/laravel` |
| Validation | Form Request classes |
| Testing | Pest / PHPUnit |

### Frontend — Vue 3

| Component | Technology |
|---|---|
| Framework | Vue 3 (Composition API, `<script setup>`) |
| Build Tool | Vite |
| State Management | Pinia |
| HTTP Client | Axios |
| Routing | Vue Router |
| Styling | Tailwind CSS |
| Testing | Vitest |

---

## 3. Architecture Overview

```
┌──────────────────────────────────────────────────────────────────┐
│                        Browser (Vue 3 SPA)                       │
│  ┌──────────┐  ┌──────────┐  ┌──────────┐  ┌──────────────────┐ │
│  │Dashboard │  │  Create  │  │  History │  │    Profile       │ │
│  │   View   │  │   View   │  │   View   │  │     View         │ │
│  └────┬─────┘  └────┬─────┘  └────┬─────┘  └───────┬──────────┘ │
│       │              │             │                 │            │
│  ┌────┴──────────────┴─────────────┴─────────────────┴──────────┐ │
│  │                    Pinia Stores (Auth + Pathwise)             │ │
│  └────────────────────────────┬──────────────────────────────────┘ │
│  ┌────────────────────────────┴──────────────────────────────────┐ │
│  │              Axios API Client (services/api.js)               │ │
│  └────────────────────────────┬──────────────────────────────────┘ │
└───────────────────────────────┼──────────────────────────────────┘
                                │ HTTP (JSON)
┌───────────────────────────────┼──────────────────────────────────┐
│               Laravel Backend (http://localhost:8000/api)         │
│  ┌────────────────────────────┴────────────────────────────────┐  │
│  │                    Routes (routes/api.php)                   │  │
│  └──┬──────────┬──────────┬──────────┬───────────┬────────────┘  │
│     │          │          │          │           │                │
│  ┌──┴──┐  ┌────┴────┐ ┌──┴───┐ ┌───┴────┐ ┌────┴─────┐         │
│  │Auth │  │  User   │ │Jobs  │ │Pathwise│ │ Skills   │         │
│  │Controller│Controller│ │Ctrl  │ │Ctrl    │ │(inline)  │         │
│  └──┬──┘  └────┬────┘ └──┬───┘ └───┬────┘ └────┬─────┘         │
│     │          │          │         │           │                │
│  ┌──┴──────────┴──────────┴─────────┴───────────┴────────────┐  │
│  │                    Services Layer                          │  │
│  │  ┌───────────────────┐  ┌──────────────────────────────┐  │  │
│  │  │ PathwiseService   │  │ AiAgentService               │  │  │
│  │  │ • generate()      │  │ • extractSkills()            │  │  │
│  │  │ • computeScores() │  │ • extractFromText() (regex)  │  │  │
│  │  │ • refreshStats()  │  │ • extractViaAI() (OpenAI)    │  │  │
│  │  │ • mergeWithDataset│  │ • mergeResults()             │  │  │
│  │  └────────┬──────────┘  └──────────────────────────────┘  │  │
│  └───────────┼───────────────────────────────────────────────┘  │
│              │                                                   │
│  ┌───────────┴───────────────────────────────────────────────┐  │
│  │                    Eloquent Models                         │  │
│  │  User │ JobPosting │ Skill │ Classification │ Pathwise    │  │
│  └───────────┬───────────────────────────────────────────────┘  │
│              │                                                   │
│  ┌───────────┴───────────────────────────────────────────────┐  │
│  │                    SQLite Database                         │  │
│  └───────────────────────────────────────────────────────────┘  │
└──────────────────────────────────────────────────────────────────┘
```

---

## 4. Backend Structure

### Models & Relationships

```
User (1) ────< (N) JobPosting
User (1) ────< (N) Pathwise
User (N) >───< (N) Skill  [via user_skills pivot]
Classification (1) ────< (N) Skill
Skill (N) >───< (N) JobPosting  [via job_posting_skill pivot]
```

### Services

#### PathwiseService

| Method | Description |
|---|---|
| `generate(input, ?user)` | Full pipeline: AI extract → score → merge → order → save |
| `computeDatasetScores(?userId)` | Count skill frequency across pathwise plans |
| `refreshSkillStats(plan, ?userId)` | Recalculate frequency/demand for an existing plan |
| `mergeWithDataset(aiSkills, datasetScores)` | Combine AI skills with dataset frequency data |
| `orderPathwise(skills)` | Sort by demand → classification → frequency |

#### AiAgentService

| Method | Description |
|---|---|
| `extractSkills(title, description)` | Entry point: regex extract + AI extract + merge |
| `extractFromText(description)` | Regex-based extraction from 130+ curated tech keywords |
| `extractViaAI(title, description)` | OpenAI API call with structured JSON output |
| `verifySkills(skills, description)` | Cross-check AI results against text to prevent hallucinations |
| `mergeResults(textSkills, aiSkills, description)` | Deduplicate and combine results |

### Controllers

| Controller | Endpoints | Description |
|---|---|---|
| `AuthController` | `POST /register`, `POST /login`, `POST /logout`, `GET /user` | Sanctum token-based auth |
| `UserController` | `PUT /user/profile` | Update name, career_role, skill_ids |
| `JobPostingController` | `GET /jobs`, `POST /jobs` | CRUD for job postings |
| `PathwiseController` | `GET /pathwise`, `POST /pathwise/generate`, `GET /pathwise/{id}`, `DELETE /pathwise/{id}` | Pathwise plan management |

---

## 5. Frontend Structure

### Views & Routes

| Route | View | Purpose |
|---|---|---|
| `/` (home) | `DashboardView.vue` | Analytics dashboard summary |
| `/create` | `HomeView.vue` | Job input form to generate pathwise |
| `/pathwise` | `PathwiseView.vue` | Job history list with slide-out detail panel |
| `/profile` | `ProfileView.vue` | User profile & skill selection |
| `/login` | `LoginView.vue` | Login form |
| `/register` | `RegisterView.vue` | Registration form |

### Components

| Component | Used In | Purpose |
|---|---|---|
| `JobInput.vue` | HomeView | Title + description form with loading state |
| `SkillCard.vue` | PathwiseView (panel) | Displays skill name, classification, frequency |

### Stores (Pinia)

| Store | State | Actions |
|---|---|---|
| `auth` | user, token, loading, error | login, register, logout, fetchUser, updateProfile |
| `pathwise` | currentPlan, pastPlans, jobs, loading, error | generatePathwise, fetchPastPlans, fetchPlanById, deletePlan |

### API Client (`services/api.js`)

| Service | Methods |
|---|---|
| `authService` | register, login, logout, getUser, updateProfile |
| `jobService` | getAll, create |
| `pathwiseService` | generate, getAll, getById, remove |
| `skillService` | getAll |

The Axios client automatically attaches the Bearer token from `localStorage` and handles 401 responses by redirecting to `/login`.

---

## 6. Database Schema (ERD)

### Entity Relationship Diagram

```mermaid
erDiagram
    users ||--o{ job_postings : "has many"
    users ||--o{ pathwise : "has many"
    users ||--o{ user_skills : "has many"
    classifications ||--o{ skills : "has many"
    skills ||--o{ job_posting_skill : "has"
    skills ||--o{ user_skills : "has"
    job_postings ||--o{ job_posting_skill : "has"

    users {
        bigint id PK
        string name
        string career_role "nullable"
        string email UK
        timestamp email_verified_at "nullable"
        string password
        remember_token "nullable"
        timestamps
    }

    classifications {
        bigint id PK
        string name "Frontend, Backend, DevOps, Data, Soft Skills"
        timestamps
    }

    skills {
        bigint id PK
        string name
        bigint classification_id FK
        text description "nullable"
        timestamps
    }

    job_postings {
        bigint id PK
        string title
        text description
        bigint user_id FK "nullable"
        timestamps
    }

    job_posting_skill {
        bigint id PK
        bigint job_posting_id FK
        bigint skill_id FK
        timestamps
    }

    pathwise {
        bigint id PK
        json user_input "title + description given by user"
        json generated_plan "skills, grouped, summary"
        bigint user_id FK "nullable"
        timestamps
    }

    user_skills {
        bigint id PK
        bigint user_id FK
        bigint skill_id FK
        timestamps
    }
```

### Table Details

| Table | Columns | Description |
|---|---|---|
| **users** | id, name, career_role, email, email_verified_at, password, remember_token, timestamps | Registered users |
| **classifications** | id, name, timestamps | Skill categories: Frontend, Backend, DevOps, Data, Soft Skills |
| **skills** | id, name, classification_id (FK), description, timestamps | Curated skills/technologies database |
| **job_postings** | id, title, description, user_id (FK), timestamps | Saved job descriptions with skill associations |
| **job_posting_skill** | id, job_posting_id (FK), skill_id (FK), timestamps | Many-to-many pivot: which skills appear in which jobs |
| **pathwise** | id, user_input (JSON), generated_plan (JSON), user_id (FK), timestamps | Generated learning plans with full skill breakdown |
| **user_skills** | id, user_id (FK), skill_id (FK), timestamps | Many-to-many pivot: skills selected/endorsed by user |

### Pathwise JSON Structure

The `generated_plan` column stores the complete plan:

```json
{
  "skills": [
    {
      "name": "JavaScript",
      "description": "Required for this role",
      "classification": "Frontend",
      "frequency": 3,
      "total_jobs": 5,
      "demand": "mostly_required",
      "source": "dataset+ai"
    }
  ],
  "grouped": {
    "common": {
      "Frontend": [ "...skills..." ]
    },
    "mostly_required": {
      "Backend": [ "...skills..." ]
    },
    "rare": {
      "Data": [ "...skills..." ],
      "DevOps": [ "...skills..." ]
    }
  },
  "summary": {
    "common": 1,
    "mostly_required": 2,
    "rare": 5
  }
}
```

---

## 7. API Endpoints

### Authentication (Public)

| Method | Endpoint | Request Body | Response |
|---|---|---|---|
| `POST` | `/api/register` | `{ name, email, password, password_confirmation, career_role? }` | `{ user, token }` (201) |
| `POST` | `/api/login` | `{ email, password }` | `{ user, token }` |

### Authenticated (Requires `Authorization: Bearer {token}`)

| Method | Endpoint | Request Body | Response |
|---|---|---|---|
| `POST` | `/api/logout` | — | `{ message }` (200) |
| `GET` | `/api/user` | — | `{ user with skills }` |
| `PUT` | `/api/user/profile` | `{ name?, career_role?, skill_ids? }` | `{ user with skills }` |
| `GET` | `/api/skills` | — | `[ Skill with classification ]` |
| `GET` | `/api/jobs` | — | `[ JobPosting with skills ]` |
| `POST` | `/api/jobs` | `{ title, description, skill_ids? }` | `{ JobPosting with skills }` (201) |
| `GET` | `/api/pathwise` | — | `[ Pathwise with refreshed stats ]` |
| `POST` | `/api/pathwise/generate` | `{ title, description }` | `{ pathwise: generated_plan }` |
| `GET` | `/api/pathwise/{id}` | — | `{ Pathwise with refreshed stats }` |
| `DELETE` | `/api/pathwise/{id}` | — | 204 No Content |

---

## 8. Complete Flowchart

### User Journey

```mermaid
flowchart TB
    subgraph Auth["1. Authentication"]
        direction TB
        A[Landing Page] --> B{Has Token?}
        B -->|No| C[Login / Register Page]
        C --> D[POST /api/login or /api/register]
        D -->|Token Stored| E[Dashboard]
        B -->|Yes| E
    end

    subgraph Create["2. Generate Pathwise"]
        direction TB
        F[Click 'New Pathwise'] --> G[Fill Job Title + Description]
        G --> H[Click 'Generate Learning Path']
        H --> I[POST /api/pathwise/generate]

        subgraph Backend["Backend Processing"]
            direction TB
            J[PathwiseService.generate] --> K[AiAgentService.extractSkills]
            K --> L[Regex Extraction - 130+ tech keywords]
            K --> M[OpenAI API - JSON structured output]
            L & M --> N[Merge & Deduplicate]
            N --> O[PathwiseService.computeDatasetScores]
            O --> P[Count skill frequency across ALL user's plans]
            P --> Q[Merge AI skills with dataset scores]
            Q --> R[Order by demand: common > mostly_required > rare]
            R --> S[Group by classification]
            S --> T[Save to pathwise table as JSON]
        end

        I --> Backend
        T --> U[Redirect to Dashboard]
    end

    subgraph Dashboard["3. Dashboard Analytics"]
        direction TB
        V[Dashboard] --> W[Jobs Analyzed - total plans count]
        V --> X[Unique Skills - all distinct skills]
        V --> Y[Demand Breakdown - common/mostly_required/rare counts]
        V --> Z[Top Skills by Category - bar chart per classification]
        V --> AA[Recent Activity - last 5 plans]
    end

    subgraph History["4. Job History"]
        direction TB
        AB[Click 'Job History'] --> AC[GET /api/pathwise]
        AC --> AD[List all plans with refreshed stats]
        AD --> AE[Click any plan]
        AE --> AF[Slide-out panel appears]

        subgraph Panel["Slide-out Detail Panel"]
            direction TB
            AG[Demand summary badges] --> AH[Skills grouped by demand level]
            AH --> AI[Each skill shown as SkillCard]
            AI --> AJ["Found in X/Y jobs"]
        end

        AD --> AK[Click delete icon]
        AK --> AL[Confirm deletion]
        AL --> AM[DELETE /api/pathwise/{id}]
        AM --> AN[Plan removed from list]
    end

    subgraph Profile["5. Profile Management"]
        direction TB
        AO[Click 'Profile'] --> AP[View current info]
        AP --> AQ[Edit name / career role]
        AP --> AR[Toggle skills selection]
        AQ & AR --> AS[Save - PUT /api/user/profile]
    end

    subgraph Navigation["Navigation Bar"]
        BT[Dashboard] & BU[New Pathwise] & BV[Job History] & BW[Profile] & BX[Logout]
    end

    Auth --> Navigation
    Navigation --> Dashboard
    Navigation --> Create
    Navigation --> History
    Navigation --> Profile
```

### Complete Data Flow (Sequence Diagram)

```mermaid
sequenceDiagram
    actor User
    participant Browser as Vue SPA
    participant API as Laravel API
    participant AI as OpenAI

    Note over User, AI: Authentication
    User->>Browser: Enter credentials
    Browser->>API: POST /api/login
    API->>API: Validate & create token
    API-->>Browser: { user, token }
    Browser->>Browser: Store token in localStorage

    Note over User, AI: Generate Pathwise
    User->>Browser: Paste job description
    Browser->>API: POST /api/pathwise/generate { title, description }
    API->>AI: Extract skills from description
    AI-->>API: Structured skill list (JSON)
    API->>API: Regex extract (fallback)
    API->>API: Merge AI + regex results
    API->>API: Compute frequency from existing plans
    API->>API: Classify demand (common/mostly_required/rare)
    API->>API: Group by classification & order
    API->>API: Save to pathwise table
    API-->>Browser: { pathwise: generated_plan }
    Browser->>Browser: Redirect to Dashboard

    Note over User, AI: View Analytics
    Browser->>API: GET /api/pathwise
    API->>API: Refresh skill stats for each plan
    API-->>Browser: [ plans with updated frequency ]
    Browser->>Browser: Aggregate skills across plans
    Browser->>Browser: Render charts & breakdowns

    Note over User, AI: View Job History
    Browser->>API: GET /api/pathwise
    API-->>Browser: [ plans ]
    User->>Browser: Click a plan
    Browser->>Browser: Open slide-out panel
    Browser->>Browser: Display skills grouped by demand
```

---

## 9. Features

### 9.1 User Authentication
- Register with name, email, password
- Login with email/password → receives Sanctum token
- Token-based auth for all API requests
- Automatic 401 redirect to login
- Logout clears token on server and client

### 9.2 AI-Powered Skill Extraction
- **Two-tier extraction:**
  - **Regex-based:** 130+ curated tech keywords with patterns, always works offline
  - **AI-based:** OpenAI GPT-4o-mini for intelligent extraction of non-obvious skills
- **Hallucination protection:** AI results cross-checked against job text via regex verification
- **Alias normalization:** `react.js` → `React`, `golang` → `Go`, `k8s` → `Kubernetes` (80+ aliases)
- **Fallback:** If no API key, pure regex extraction with a default "Communication" skill

### 9.3 Demand Scoring & Prioritization
- Skills are scored by frequency across all analyzed jobs
- Three demand levels:
  - **Common** (appears in 100% of jobs) — Learn First
  - **Mostly Required** (appears in 60%+ of jobs) — Learn Early
  - **Rare** (< 60% of jobs) — Learn Later
- Skills ordered: demand → classification → frequency
- Grouped by demand level for easy navigation

### 9.4 Dashboard Analytics
- **Jobs Analyzed:** Total number of generated pathwise plans
- **Unique Skills:** Distinct skills across all plans
- **Demand Breakdown:** Count of common/mostly_required/rare skills
- **Top Skills by Category:** Visual bar chart per classification
- **Recent Activity:** Last 5 plans with skill counts
- **Demand Distribution:** Percentage-based breakdown chart

### 9.5 Job History with Detail Panel
- List of all generated plans with title, date, skill counts
- Slide-out detail panel on plan click
- Skills grouped by demand: Common → Mostly Required → Rare
- Each classification shown as a sub-section
- Each skill card shows name, classification badge, description, frequency
- Delete plans with confirmation dialog

### 9.6 Profile Management
- Update name and career role
- Browse all skills in the database
- Multi-select skills to associate with your profile
- Skills displayed with classification-colored badges

### 9.7 Offline-First Extraction
- Regex-based skill extraction works without any API key
- Covers 130+ technologies across 5 classifications
- Word-boundary matching for accuracy
- Works purely on the server — no external dependency

---

## 10. Data Flow & Scoring Logic

### Pathwise Generation Pipeline

```
User Input (title + description)
        │
        ▼
┌─────────────────────────────────────────────────────┐
│              AiAgentService.extractSkills()          │
│                                                      │
│  ┌──────────────────┐    ┌──────────────────────┐   │
│  │ extractFromText() │    │  extractViaAI()      │   │
│  │ (regex matching)  │    │  (OpenAI API call)   │   │
│  └────────┬─────────┘    └──────────┬───────────┘   │
│           │                         │                │
│           └──────────┬──────────────┘                │
│                      ▼                               │
│              mergeResults()                          │
│           (dedup + combine)                          │
└──────────────────────┬──────────────────────────────┘
                       │
                       ▼
┌──────────────────────────────────────────────────────┐
│              PathwiseService.generate()               │
│                                                       │
│  computeDatasetScores(userId)                         │
│    └─ Count total pathwise plans for user             │
│    └─ For each skill in DB:                           │
│         count plans containing that skill             │
│    └─ Return: { skillName: { frequency, total_jobs }} │
│                                                       │
│  mergeWithDataset(aiSkills, datasetScores)            │
│    └─ For each AI skill: use dataset frequency if     │
│         exists, else mark as ai_only with freq 0      │
│    └─ For dataset-only skills: include as dataset_only│
│                                                       │
│  orderPathwise(mergedSkills)                          │
│    └─ Sort: demand (common first)                     │
│           → classification                            │
│           → frequency (desc)                          │
│    └─ Group: { demand: { classification: [skills] } } │
│    └─ Build summary counts                            │
│                                                       │
│  Save to DB as new Pathwise record                    │
└──────────────────────┬──────────────────────────────┘
                       │
                       ▼
            Return ordered plan to frontend
```

### Demand Classification Formula

```
ratio = frequency / total_jobs

ratio >= 1.0       → "common"            (Learn First)
ratio >= 0.6       → "mostly_required"   (Learn Early)
ratio < 0.6        → "rare"              (Learn Later)
total_jobs == 0    → "rare"              (No data)
```

### Frequency Refresh Logic

When viewing plans (index/show), `refreshSkillStats` recalculates:
- `total_jobs` = number of pathwise plans for the current user
- `frequency` = number of pathwise plans (for the user) where the skill appears in `generated_plan->skills`
- `demand` = reclassified based on the new ratio

This ensures analytics always reflect the latest state of the user's data.

---

## 11. Directory Structure

```
Pathwise/
├── backend/                          # Laravel 11 API
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/Api/
│   │   │   │   ├── AuthController.php
│   │   │   │   ├── JobPostingController.php
│   │   │   │   ├── PathwiseController.php
│   │   │   │   └── UserController.php
│   │   │   └── Requests/Api/
│   │   │       ├── LoginRequest.php
│   │   │       ├── RegisterRequest.php
│   │   │       ├── StoreJobRequest.php
│   │   │       └── UpdateProfileRequest.php
│   │   ├── Models/
│   │   │   ├── Classification.php
│   │   │   ├── JobPosting.php
│   │   │   ├── Pathwise.php
│   │   │   ├── Skill.php
│   │   │   └── User.php
│   │   └── Services/
│   │       ├── AiAgentService.php
│   │       └── PathwiseService.php
│   ├── config/
│   ├── database/
│   │   └── migrations/
│   │       ├── 0001_01_01_000000_create_users_table.php
│   │       ├── 2026_07_27_174458_create_classifications_table.php
│   │       ├── 2026_07_27_174459_create_job_postings_table.php
│   │       ├── 2026_07_27_174500_create_skills_table.php
│   │       ├── 2026_07_27_174501_create_job_posting_skill_table.php
│   │       ├── 2026_07_27_174502_create_pathwise_table.php
│   │       ├── 2026_07_27_180742_create_personal_access_tokens_table.php
│   │       ├── 2026_07_27_180801_add_user_id_to_job_postings_table.php
│   │       ├── 2026_07_27_180802_add_user_id_to_pathwise_table.php
│   │       ├── 2026_07_27_180803_create_user_skills_table.php
│   │       ├── 2026_07_27_180903_add_career_role_to_users_table.php
│   │       └── 2026_07_27_183448_drop_requirements_from_job_postings_table.php
│   ├── routes/
│   │   ├── api.php
│   │   └── web.php
│   ├── .env
│   ├── artisan
│   └── composer.json
│
├── frontend/                         # Vue 3 SPA
│   ├── src/
│   │   ├── components/
│   │   │   ├── JobInput.vue
│   │   │   └── SkillCard.vue
│   │   ├── layouts/
│   │   │   ├── AuthLayout.vue
│   │   │   └── MainLayout.vue
│   │   ├── router/
│   │   │   └── index.js
│   │   ├── services/
│   │   │   └── api.js
│   │   ├── stores/
│   │   │   ├── auth.js
│   │   │   └── pathwise.js
│   │   ├── views/
│   │   │   ├── DashboardView.vue
│   │   │   ├── HomeView.vue
│   │   │   ├── LoginView.vue
│   │   │   ├── PathwiseView.vue
│   │   │   ├── ProfileView.vue
│   │   │   └── RegisterView.vue
│   │   ├── __tests__/
│   │   ├── App.vue
│   │   ├── main.js
│   │   └── style.css
│   ├── index.html
│   ├── vite.config.js
│   └── package.json
│
├── ERD.md
├── FLOWCHART.md
├── PROJECT_DOCUMENT.md
├── ReadMe.md
├── test.md
└── ToDo.md
```

---

## Getting Started

```bash
# Backend
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve    # http://localhost:8000

# Frontend
cd frontend
npm install
npm run dev         # http://localhost:5173
```

To enable AI extraction, add to `backend/.env`:
```
OPENAI_API_KEY=sk-your-key-here
OPENAI_MODEL=gpt-4o-mini
```

Without an AI key, the system falls back to regex-based extraction for 130+ technologies.
