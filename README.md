# ⚡ ProgRest — Solo Leveling Gym Progress Tracker

> Rise. Grind. Ascend.

A Laravel 11 gym progress tracker with a **Solo Leveling-inspired XP and ranking system**, dark purple/silver game UI, class paths, and weekly reports.

---

## Requirements

| Tool | Version |
|---|---|
| PHP | 8.2+ |
| Composer | 2.x |
| Node.js | 18+ |
| MySQL | 8.0+ |
| RapidAPI key | Free tier at [exercisedb](https://rapidapi.com/justin-WFnsXH_t6/api/exercisedb) |


## Running the App

Open **3 terminals**:

```bash
# Terminal 1 — Web server
php artisan serve

# Terminal 2 — Frontend (hot reload)
npm run dev

# Terminal 3 — Queue worker (emails, PDF generation)
php artisan queue:work
```

Visit: **http://localhost:8000**

---

## Default Admin

| Field | Value |
|---|---|
| Email | admin@progrеst.app |
| Password | Admin@12345 |

---

## Key Features

### 🏆 XP & Ranking System (Solo Leveling)
| Rank | XP Required |
|---|---|
| E | 0 |
| D | 500 |
| C | 1,500 |
| B | 3,500 |
| A | 7,000 |
| S | 12,000 |
| SS | 20,000 |
| SSS | 35,000 |

XP formula: `round((100 + sets×2 + early_bonus) × fitness_multiplier)`

### ⚔️ Class Paths
| Class | Program | Days |
|---|---|---|
| Warrior | Arnold Split | 6 |
| Mage | Push Pull Legs | 6 |
| Fighter | Upper/Lower | 4 |
| Assassin | Calisthenics | 3 |
| Healer | Mobility + Hypertrophy | 5 |

Class path routines are **read-only missions** — users cannot modify them.

### 🧪 Cultivator (Custom Path)
- Build multi-day routine programs
- Quick single sessions
- Live exercise search (local DB from ExerciseDB seed)
- Drag-and-drop reordering (SortableJS)

### 📊 Weekly Reports
- Auto-generated every Sunday at 23:59
- PDF with stats, session breakdown, workout photos, QR code
- QR code links to mobile-friendly web view (signed URL, 30-day expiry)
- Emailed with PDF attached

### 👤 User Roles
- **Admin** — full CRUD, all reports, user management
- **Regular User** — own sessions, reports, profile

---

## Architecture

```
app/
  Console/Commands/   SeedExercises.php
  Http/Controllers/   Auth, Onboarding, Dashboard, Session, Cultivator, Report, Profile
  Http/Controllers/Admin/  AdminController.php
  Http/Requests/      6 Form Request classes
  Jobs/               4 queued jobs
  Mail/               2 Mailables
  Models/             7 Eloquent models
  Observers/          3 Observers
  Policies/           2 Policies
  Providers/          AppServiceProvider (observer + policy registration)
database/
  migrations/         9 migration files
  seeders/            DatabaseSeeder (roles + admin)
resources/views/
  layouts/            app.blade.php, guest.blade.php
  auth/               login, register
  onboarding/         4-step wizard
  dashboard/          main dashboard
  routines/           session flow with timers
  cultivator/         routine builder + quick session
  reports/            index, show, mobile (QR), weekly-pdf (DomPDF)
  admin/              dashboard
  emails/             session-complete, weekly-report
  profile/            edit
  errors/             403
routes/
  web.php             all routes with middleware
```

---

## Capstone Requirements Checklist

| Requirement | Implementation |
|---|---|
| ✅ User Access Control | Spatie Laravel Permission — Admin + User roles |
| ✅ Image Uploads | Session photo (required) + profile photo via Laravel Storage |
| ✅ Email | Session completion email + weekly report email (both queued) |
| ✅ PDF | Weekly report PDF via barryvdh/laravel-dompdf |
| ✅ Observer | UserObserver, WorkoutSessionObserver, WeeklyReportObserver |
| ✅ Reporting (PDF + view) | `/reports/{id}` HTML view + `/reports/{id}/download` PDF |
| ✅ 3+ Main Entities | User, ClassPath, Routine, Exercise, WorkoutSession, WeeklyReport, SessionSetLog |
| ✅ Complex Queries | 5 query scopes/methods (topByXp, weeklyStats, inactive, withEngagementStats, pendingEmail) |
| ✅ QR Code (Bonus) | SimpleSoftwareIO/simple-qrcode — signed URL on every weekly report |

---

## Environment Variables

```env
APP_NAME=ProgRest
APP_URL=http://localhost:8000
DB_DATABASE=progrест
DB_USERNAME=root
DB_PASSWORD=
QUEUE_CONNECTION=database
MAIL_MAILER=smtp
MAIL_FROM_ADDRESS=noreply@progrест.app
RAPIDAPI_KEY=your_key_here
```

---

## Artisan Commands

```bash
# Seed exercises from ExerciseDB API
php artisan progrест:seed-exercises

# Manually trigger weekly report generation
php artisan schedule:run

# Process queued jobs (emails, PDFs)
php artisan queue:work

# Clear all caches
php artisan optimize:clear
```

---

## Design System

Dark Solo Leveling theme using Tailwind CSS:
- **Background**: `#0D0D1A` (deep navy-black)
- **Surface**: `#13132B` (card/panel)
- **Accent**: `#7C3AED` (violet-600)
- **Text accent**: `#A78BFA` (violet-400)
- **Gold/XP**: `#FBBF24`
- **Silver**: `#A1A1AA`
- **Font**: Rajdhani + Exo 2 (Google Fonts)
