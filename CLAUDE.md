# CLAUDE.md — SLCB Sports Management System
**Execution Guide for AI-Assisted Development**
**Laravel 12 + Vue 3 + Inertia.js**

---

## MASTER CONTEXT BLOCK
> Prepend this block to every module prompt before executing.

```
You are a senior full-stack developer building a Web-Based Sports Management
System for Saint Louis College of Bulanao (SLCB).

TECH STACK:
- Backend:    Laravel 12
- Frontend:   Vue 3 + Inertia.js
- Styling:    Tailwind CSS + shadcn/vue
- Database:   MySQL 8
- Auth:       Laravel Breeze (Inertia + Vue stack)
- PDF:        barryvdh/laravel-dompdf
- Excel:      maatwebsite/excel
- Charts:     Chart.js via vue-chartjs

USER ROLES: admin, coach, public (unauthenticated)
NOTE: No athlete user accounts. Athletes are registration records only.
      All users (including athletes) access event/game schedules as public.

TOURNAMENT FORMATS: Single Elimination, Round Robin
SCORE MODE: Final scores only (no real-time/live scoring)
EVENT WINNER: Automatic from standings + manual override/confirmation by admin/coach
EQUIPMENT MODULE: Basic inventory tracking only (no borrowing system)
```

---

## Code Standards & Conventions

### Laravel (Backend)
- Always use **Resource Controllers** (`php artisan make:controller --resource`)
- Always use **Form Request classes** for all validation — never validate in controllers
- Always use **Laravel Policies** for role-based authorization — never check roles inline
- Use `Inertia::render('PageName', [...])` in all controllers — no JSON/API responses
- Keep business logic in **Service classes** under `app/Services/` — keep controllers thin
- Use **Eloquent relationships** for all model associations — no raw joins
- Use **database transactions** (`DB::transaction()`) when multiple tables are written together
- Name migrations as: `create_{table}_table.php` and `add_{column}_to_{table}_table.php`
- Use **soft deletes** (`SoftDeletes` trait) on: `users`, `teams`, `events`
- Always define `$fillable` on every model — never use `$guarded = []`

### Vue 3 (Frontend)
- Always use **Composition API** with `<script setup>` syntax — no Options API
- Use **Tailwind utility classes only** — no custom CSS files or `<style>` blocks
- All form submissions use `useForm()` from `@inertiajs/vue3`
- Use `router.visit()` or `<Link>` from Inertia for all navigation — no `<a href>`
- Props must always be **typed and defaulted** using `defineProps` with TypeScript-style hints
- All pages must declare their **layout** via `defineOptions({ layout: AdminLayout })`
- Loading states must be handled using `form.processing` from `useForm()`
- Reusable components live in `resources/js/Components/` — never inline repeated UI
- **Vue Compiler Macros** (`defineProps`, `defineOptions`, etc.) are globally declared in `resources/js/types/vue-shims.d.ts`
  — do NOT import them from 'vue'. Use the Ziggy route helper via `const route = (name, ...params) => (window as any).route(name, ...params)`

### Database
- All foreign keys must have `onDelete('cascade')` or `onDelete('set null')` explicitly set
- All ENUM columns must have a **default value** defined in migration
- Pivot tables use the format: `{singular_a}_{singular_b}` alphabetically (e.g., `team_athletes`)
- Unique constraints must be added for: `[event_id, team_id]` in standings, `[team_id, athlete_id]` in team_athletes
- Always add `timestamps()` to every migration

### File Naming Conventions
| Type | Convention | Example |
|---|---|---|
| Controllers | PascalCase + Controller | `AthleteController.php` |
| Models | PascalCase singular | `AthleteProfile.php` |
| Migrations | snake_case | `create_athlete_profiles_table.php` |
| Vue Pages | PascalCase | `AthleteIndex.vue` |
| Vue Components | PascalCase | `StatusBadge.vue` |
| Service Classes | PascalCase + Service | `BracketService.php` |
| Form Requests | Verb + Model + Request | `StoreAthleteRequest.php` |

---

## Database Schema Reference

```
users               id, name, email, password, role ENUM(admin,coach), status ENUM(active,inactive)
departments         id, name VARCHAR(100) UNIQUE, timestamps
programs            id, name VARCHAR(100), department_id→departments, timestamps  [UNIQUE: name+department_id]
athletes            id, name, email UNIQUE, photo, program_id→programs nullable, year_level ENUM(1st–4th), sport_id→sports, status ENUM(pending,approved,rejected,inactive,disqualified), timestamps
sports              id, name, description
teams               id, name, sport_id→sports, coach_id→users
team_athletes       id, team_id→teams, athlete_id→athletes  [UNIQUE: team_id+athlete_id]
events              id, name, sport_id→sports, format ENUM(single_elimination,round_robin), start_date, end_date, venue, status ENUM(upcoming,ongoing,completed), created_by→users, winner_team_id→teams nullable, winner_declared_at TIMESTAMP nullable
games               id, event_id→events, team_home_id→teams, team_away_id→teams, round INT, scheduled_at DATETIME, venue, status ENUM(scheduled,ongoing,completed,cancelled)
game_results        id, game_id→games [UNIQUE], score_home INT, score_away INT, winner_team_id→teams [NULLABLE=draw], recorded_by→users
standings           id, event_id→events, team_id→teams, played, wins, losses, draws, points, goals_for, goals_against  [UNIQUE: event_id+team_id]
equipment           id, name, sport_id→sports, quantity INT, condition ENUM(good,fair,damaged), description
announcements       id, title, body LONGTEXT, created_by→users, published_at TIMESTAMP
notifications       id, type, notifiable_type, notifiable_id, data JSON, read_at  [Laravel default]
```

---

## File & Folder Structure Reference

```
app/
├── Http/Controllers/
│   ├── Admin/               AthleteController, AnnouncementController, DashboardController,
│   │                        DepartmentController, EquipmentController, EventController,
│   │                        GameController, ProgramController, ReportController,
│   │                        SportController, TeamController, UserController
│   ├── Coach/               DashboardController, GameController, TeamController
│   ├── Public/              PublicController
│   ├── NotificationController (admin/coach only)
│   ├── ProfileController    (admin/coach only — shared)
│   └── StandingsController
├── Http/Middleware/
│   └── RoleMiddleware.php   (role.admin | role.coach)
├── Http/Requests/
│   └── [StoreX / UpdateX / EnrollX Request files per module]
├── Models/
│   └── User (admin/coach), Athlete, Department, Program, Sport, Team, Event,
│       Game, GameResult, Standing, Equipment, Announcement
├── Policies/
│   └── GameResultPolicy, EquipmentPolicy, EventPolicy, TeamPolicy, UserPolicy
├── Services/
│   └── BracketService, RoundRobinService, StandingsService
├── Exports/
│   └── AthletesExport, EquipmentExport
└── Notifications/
    └── GameScheduledNotification, ScorePostedNotification, NewAnnouncementNotification

resources/js/
├── types/
│   └── vue-shims.d.ts       (global Vue compiler macro declarations)
├── Layouts/
│   └── AdminLayout, CoachLayout, PublicLayout
│       (all use top navbar + content area — NO sidebars)
├── Components/
│   ├── UI/          StatusBadge, SportBadge, ConditionBadge, EventStatusBadge,
│   │                FormatBadge, StatCard, ConfirmModal, PhotoUpload
│   ├── Charts/      BarChart, LineChart, PieChart
│   ├── Tables/      StandingsTable, RosterCard
│   ├── Events/      BracketTree, RoundRobinTable, GameRow, EventCard
│   └── Notifications/ NotificationBell
└── Pages/
    ├── Auth/        Login (admin/coach only), Register (disabled)
    ├── Profile/     Edit (admin/coach only)
    ├── Admin/       Dashboard, Athletes/, Departments/, Equipment/, Events/,
    │                Games/, Programs/, Reports/, Sports/, Teams/,
    │                Settings/ (Users/)
    ├── Coach/       Dashboard, Games/, Team/
    ├── Events/      Standings.vue (shared, auth users only)
    ├── Shared/      Notifications/ (admin/coach only)
    └── Public/      Home, Schedule, Standings, Teams/ (no auth required)

resources/views/reports/
    athletes.blade.php, results.blade.php, equipment.blade.php
```

---

## MODULE 1 — Project Setup & Authentication

```
[MASTER CONTEXT BLOCK]

Task: Scaffold the entire base project for the SLCB Sports Management System.

---
EXACT PROMPT:
"You are a senior full-stack developer. Using the tech stack and conventions
defined above, scaffold the complete base project for the SLCB Sports
Management System. A fresh Laravel 12 project is already installed — do NOT
re-create it. Start from package installation. This includes:
- Install and configure Laravel Breeze with the Inertia + Vue 3 stack
- Install all required packages: tailwindcss, @tailwindcss/forms,
  shadcn-vue, barryvdh/laravel-dompdf, maatwebsite/excel, vue-chartjs,
  chart.js
- A role column (ENUM: admin, coach, athlete) and status column added to
  the users migration
- A RoleMiddleware that enforces role-based access, registered as
  role.admin, role.coach, and role.athlete in bootstrap/app.php
- All route groups defined in routes/web.php: public, authenticated,
  admin, coach, and athlete
- Four layouts using a simple top navbar + content area design — NO
  sidebar, NO split layout: AdminLayout.vue, CoachLayout.vue,
  AthleteLayout.vue, PublicLayout.vue
- Each layout must have: a full-width top navbar with the system name on
  the left, role-specific nav links in the center, and user name +
  NotificationBell (authenticated only) + logout button on the right
- The content area below the navbar is a full-width <main> wrapper with
  consistent padding — no sidebars, no drawers, no panels
- Login page with role-based redirect and Register page defaulting to
  athlete role
- Shared Profile edit page for all authenticated users
- Stub dashboard pages for admin, coach, and athlete roles
- A DatabaseSeeder with UserSeeder creating 1 admin, 2 coaches, and
  3 athletes with the credentials defined in the seeder spec
Generate all files with complete, working code. No placeholders."
---

=== STEP 1: PACKAGE INSTALLATION ===
NOTE: Laravel 12 is already installed. Skip project creation entirely.
1. Install and configure Laravel Breeze with the Inertia + Vue 3 stack:
   composer require laravel/breeze --dev
   php artisan breeze:install vue --ssr (or without --ssr based on preference)
2. Install and configure the following packages:
   - tailwindcss, @tailwindcss/forms
   - shadcn-vue (Vue + Tailwind component library)
   - barryvdh/laravel-dompdf
   - maatwebsite/excel
   - vue-chartjs + chart.js

=== STEP 2: ROLE SYSTEM ===
1. Add `role` ENUM('admin','coach','athlete') column to users migration. Default: 'athlete'.
2. Add `status` ENUM('active','inactive') column to users migration. Default: 'active'.
3. Create RoleMiddleware at app/Http/Middleware/RoleMiddleware.php.
   - Reads required role from middleware parameter
   - Aborts with 403 if user's role does not match
   - admin passes all role checks (superuser)
4. Register in bootstrap/app.php:
   - 'role.admin'   → admin only
   - 'role.coach'   → coach and admin
   - 'role.athlete' → athlete, coach, and admin

=== STEP 3: ROUTE GROUPS (routes/web.php) ===
Group 1 — Public (no auth):
  GET  /                     → Public/PublicController@home
  GET  /schedule             → Public/PublicController@schedule
  GET  /standings            → Public/PublicController@standings
  GET  /teams                → Public/PublicController@teams
  GET  /teams/{team}         → Public/PublicController@teamShow

Group 2 — Authenticated (all roles):
  GET  /profile              → ProfileController@edit
  PUT  /profile              → ProfileController@update
  GET  /notifications        → NotificationController@index
  POST /notifications/read-all → NotificationController@markAllRead
  PUT  /notifications/{id}   → NotificationController@markRead
  GET  /notifications/count  → NotificationController@unreadCount

Group 3 — Admin only (prefix: /admin, middleware: role.admin):
  Resource routes for: athletes, sports, teams, events, games,
  equipment, reports, announcements, users, dashboard

Group 4 — Coach (prefix: /coach, middleware: role.coach):
  Resource routes for: team (view only), games (score entry)

Group 5 — Athlete (prefix: /athlete, middleware: role.athlete):
  GET  /athlete/dashboard    → Athlete/DashboardController@index
  GET  /athlete/profile      → Athlete/ProfileController@show
  PUT  /athlete/profile      → Athlete/ProfileController@update

=== STEP 4: LAYOUTS ===
All four layouts use a simple top navbar + content area structure.
NO sidebars. NO split panels. NO drawers.

Layout structure for every layout:
  <div class="min-h-screen bg-gray-50">
    <nav class="bg-white border-b shadow-sm">  ← full-width top navbar
      LEFT:   System name "SLCB Sports"
      CENTER: Role-specific nav links (horizontal)
      RIGHT:  User name + role badge | NotificationBell | Logout
    </nav>
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
      <slot />   ← all page content renders here
    </main>
  </div>

AdminLayout.vue — center nav links:
  Dashboard | Events | Announcements | Reports | Settings
  Settings submenu (dropdown/nested):
    - Departments
    - Programs
    - Teams
    - Athletes
    - Equipments
    - Users

CoachLayout.vue — center nav links:
  Dashboard | My Team | Schedule | Score Entry | Reports

AthleteLayout.vue — center nav links:
  Dashboard | My Profile | Schedule | Standings

PublicLayout.vue — center nav links:
  Home | Schedule | Standings | Teams
  RIGHT: Login button only (no NotificationBell, no user name)

=== STEP 5: AUTH PAGES ===
Login.vue (resources/js/Pages/Auth/Login.vue):
  - Centered card layout
  - Email + password inputs
  - "Forgot password?" link
  - After login redirect by role:
    admin   → /admin/dashboard
    coach   → /coach/dashboard
    athlete → /athlete/dashboard

Register.vue (resources/js/Pages/Auth/Register.vue):
  - Fields: name, email, password, confirm password
  - Role defaults to 'athlete' — not selectable on this form
  - Success: redirect to athlete/dashboard with pending profile notice

=== STEP 6: PROFILE PAGE ===
ProfileController@edit — renders Pages/Profile/Edit.vue
  - View: name, email, role badge, status badge
  - Edit: name, email
  - Password change: current password, new password, confirm new password
  - Uses Laravel's built-in ProfileUpdateRequest

=== STEP 7: DASHBOARD STUBS ===
Create placeholder dashboard pages for each role:
  - Pages/Admin/Dashboard.vue     → "Welcome, Admin" (filled in Module 7)
  - Pages/Coach/Dashboard.vue     → "Welcome, Coach" (filled in Module 7)
  - Pages/Athlete/Dashboard.vue   → "Welcome, Athlete" (filled in Module 7)

=== STEP 8: DATABASE SEEDER ===
UserSeeder seeds:
  - 1 admin:   admin@slcb.edu    / admin1234
  - 2 coaches: coach1@slcb.edu   / coach1234
  - 3 athletes: athlete1@slcb.edu / athlete1234

Deliverables:
- Fully working auth with role-based redirects after login
- Four distinct layouts rendering correctly per role
- All route groups defined and protected by RoleMiddleware
- Seeders producing test users for all roles
```

---

## MODULE 1.5 — User Account Management

```
[MASTER CONTEXT BLOCK]

Task: Build the User Account Management module for admin to manage user accounts
(create, update, delete admin and coach user accounts).

---
EXACT PROMPT:
"You are a senior full-stack developer. Using the tech stack and conventions
defined above, build the complete User Account Management module for the SLCB
Sports Management System. This includes:
- Admin/UserController as a full resource controller with index, create, store,
  edit, update, and destroy methods
- StoreUserRequest and UpdateUserRequest with full validation including unique
  email constraints and role validation (admin/coach only)
- UserPolicy restricting all user management actions to admin only
- Pages/Admin/Settings/Users/Index.vue with search by name/email, role filter
  dropdown, status filter dropdown, paginated table showing name, email, role
  badge, status badge, and edit/delete actions
- Pages/Admin/Settings/Users/Create.vue with fields: name, email, password,
  confirm password, role selector (admin/coach only), status selector
- Pages/Admin/Settings/Users/Edit.vue with fields: name, email, role, status,
  and optional password change (leave blank to keep current password)
- Password reset functionality: if admin provides new password during edit,
  update it; otherwise keep existing hashed password
- Reusable component: RoleBadge.vue and StatusBadge.vue for role/status display
- Routes: GET /admin/users, POST /admin/users, GET /admin/users/{user}/edit,
  PUT /admin/users/{user}, DELETE /admin/users/{user}
Generate all files with complete, working code. No placeholders."
---

=== DATABASE ===
No new migrations needed. Uses existing users table:
  - id, name, email, password, role ENUM(admin,coach), status ENUM(active,inactive)

=== CONTROLLERS ===
Admin/UserController (resource):
  index()   → paginated users list, filterable by role and status
              Inertia render Pages/Admin/Settings/Users/Index
  create()  → Inertia render Pages/Admin/Settings/Users/Create
  store()   → validate via StoreUserRequest (name, email, password, role, status)
              Create User record with bcrypt hashed password
  edit()    → Inertia render Pages/Admin/Settings/Users/Edit with user data
  update()  → validate via UpdateUserRequest
              If password provided, bcrypt and update; else keep existing password
              Update name, email, role, status
  destroy() → soft delete user (prevents cascade deletion of related data)
              Redirect with flash message

=== FORM REQUESTS ===
StoreUserRequest:
  - name:     required|string|max:255
  - email:    required|email|unique:users,email
  - password: required|string|min:8|confirmed
  - role:     required|in:admin,coach
  - status:   required|in:active,inactive

UpdateUserRequest:
  - name:     required|string|max:255
  - email:    required|email|unique:users,email,{id}
  - password: nullable|string|min:8|confirmed (only update if provided)
  - role:     required|in:admin,coach
  - status:   required|in:active,inactive

=== POLICY ===
UserPolicy:
  create: admin only
  update: admin only
  delete: admin only
  view:   admin only

=== VUE PAGES ===
Pages/Admin/Settings/Users/Index.vue:
  - Filter bar: search by name, role dropdown, status dropdown
  - Table columns: name, email, role badge, status badge, created date
  - Per-row actions: Edit, Delete (with ConfirmModal)
  - "+ Create User" button at top
  - Pagination component
  - Empty state message

Pages/Admin/Settings/Users/Create.vue:
  - Form fields: name (text), email (text), password (password),
    password confirm (password), role (radio: Admin / Coach),
    status (radio: Active / Inactive)
  - Cancel + Create buttons
  - Error message display

Pages/Admin/Settings/Users/Edit.vue:
  - Same fields as Create, pre-filled with existing user data
  - Password field: optional (leave blank to keep current password)
  - Cancel + Update buttons

=== REUSABLE COMPONENTS ===
RoleBadge.vue:  props: role → admin=blue, coach=green
StatusBadge.vue: props: status → active=green, inactive=gray

=== ROUTES ===
Admin user management:
  GET  /admin/users              → Admin/UserController@index
  GET  /admin/users/create       → Admin/UserController@create
  POST /admin/users              → Admin/UserController@store
  GET  /admin/users/{user}/edit  → Admin/UserController@edit
  PUT  /admin/users/{user}       → Admin/UserController@update
  DELETE /admin/users/{user}     → Admin/UserController@destroy

=== IMPLEMENTATION NOTES ===
- Admin cannot delete their own account (add validation check)
- Cannot change last admin account's role to coach (prevent lock-out)
- Email must be unique across all user accounts
- Password change during edit is optional (leave blank to preserve current password)
- All users (admin and coach) soft deleted, not permanently removed (audit trail)
- Use bcrypt hashing for all passwords (Laravel auth default)

Deliverables:
- Admin can create, view, edit, and delete user accounts (admin/coach only)
- User email addresses must be unique
- Password changes optional during edit (preserve existing if blank)
- Role-based access: admin/coach roles selectable
- Status control: activate/deactivate users without deletion
- Soft delete preserves audit trail
```

---

## MODULE 2 — Athlete Registration & Profiles

```
[MASTER CONTEXT BLOCK]

Task: Build the full Athlete Registration and Profile Management module with
dynamic Department and Program selection. NO ATHLETE USER ACCOUNTS.

---
EXACT PROMPT:
"You are a senior full-stack developer. Using the tech stack and conventions
defined above, build the complete Athlete Registration and Profile Management
module for the SLCB Sports Management System. This includes:
- Migrations for departments, programs, and athletes tables (NOT athlete_profiles)
- Department model hasMany Programs, Program model belongsTo Department
- Athlete model (standalone, no user account) with program_id, year_level, photo, sport_id, status
- Admin/AthleteController with index, show, create, store, approve, reject, destroy
  — admin registers athletes directly (no user account created)
- Admin/DepartmentController and Admin/ProgramController for CRUD (inline forms)
- StoreAthleteRequest and UpdateAthleteRequest validated with program_id
- Photo file upload stored in storage/app/public/athletes/
- Pages/Admin/Athletes/Create.vue with full athlete registration (no user account fields)
- Pages/Admin/Athletes/Index.vue with search, sport filter, status filter
- Pages/Admin/Athletes/Show.vue showing full profile with program/department
- Pages/Admin/Departments/Index.vue with inline CRUD
- Pages/Admin/Programs/Index.vue with department filter and inline CRUD
- AdminLayout nav updated with Departments and Programs links
- No Athlete routes. Athletes view schedules as PUBLIC (unauthenticated)
- Seeder creates 3 departments, 4 programs, sample athletes with profiles
Generate all files with complete, working code. No placeholders."
---

=== DATABASE ===
Migration: create_departments_table
Columns:
  - id
  - name VARCHAR(100) UNIQUE
  - timestamps

Migration: create_programs_table
Columns:
  - id
  - name VARCHAR(100)
  - department_id BIGINT UNSIGNED FK → departments.id onDelete cascade
  - timestamps
  - UNIQUE constraint: [name, department_id]

Migration: create_athletes_table
Columns:
  - id
  - name VARCHAR(255)
  - email VARCHAR(255) UNIQUE
  - photo VARCHAR(255) nullable
  - program_id BIGINT UNSIGNED FK → programs.id nullable onDelete set null
  - year_level ENUM('1st','2nd','3rd','4th')
  - sport_id BIGINT UNSIGNED FK → sports.id nullable onDelete set null
  - status ENUM('pending','approved','rejected','inactive','disqualified') default 'pending'
  - timestamps

=== MODELS ===
Department:
  - $fillable: [name]
  - hasMany: Program

Program:
  - $fillable: [name, department_id]
  - belongsTo: Department
  - hasMany: Athlete

Athlete:
  - $fillable: [name, email, program_id, year_level, photo, sport_id, status]
  - belongsTo: Program, Sport
  - belongsToMany: Team (via team_athletes, foreignPivotKey: athlete_id)
  - Accessor: getPhotoUrlAttribute() → returns Storage::url($this->photo)

Team (update):
  - belongsToMany: Athlete (via team_athletes, relatedPivotKey: athlete_id)

=== CONTROLLERS ===
Admin/AthleteController:
  index()   → paginated athletes (with program.department + sport)
              filterable by sport_id and status
              Inertia render Pages/Admin/Athletes/Index
  create()  → Inertia render Pages/Admin/Athletes/Create with departments + programs + sports
  store()   → validate via StoreAthleteRequest (name, email, program_id, year_level,
              sport_id, photo, status)
              Create Athlete record (NO user account created)
  show()    → single athlete full profile with program.department eager loaded
              Inertia render Pages/Admin/Athletes/Show
  approve() → set status = 'approved', redirect with flash
  reject()  → set status = 'rejected', redirect with flash
  destroy() → set status = 'inactive', redirect with flash

Admin/DepartmentController:
  index()   → paginated departments with program count
              Inertia render Pages/Admin/Departments/Index
  store()   → create department via form validation
  update()  → update department name
  destroy() → delete only if no linked programs

Admin/ProgramController:
  index()   → paginated programs filterable by department_id
              Inertia render Pages/Admin/Programs/Index
  store()   → create program with department_id validation
  update()  → update program
  destroy() → delete only if no linked athlete profiles

=== FORM REQUESTS ===
StoreAthleteRequest (for admin athlete registration):
  - name: required|string|max:255
  - email: required|email|unique:athletes,email
  - program_id: required|exists:programs,id
  - year_level: required|in:1st,2nd,3rd,4th
  - sport_id: required|exists:sports,id
  - status: required|in:pending,approved,rejected,inactive
  - photo: nullable|image|mimes:jpg,jpeg,png|max:2048

UpdateAthleteRequest (admin edit of athlete):
  - name: required|string|max:255
  - email: required|email|unique:athletes,email,{id}
  - program_id: required|exists:programs,id
  - year_level: required|in:1st,2nd,3rd,4th
  - sport_id: required|exists:sports,id
  - status: required|in:pending,approved,rejected,inactive
  - photo: nullable|image|mimes:jpg,jpeg,png|max:2048

=== POLICIES ===
No AthletePolicy needed (athletes are not users, they have no authorization)

=== FILE HANDLING ===
- Store photo: Storage::disk('public')->store('athletes', $file)
- Display:     asset(Storage::url($athlete->photo))
- Run: php artisan storage:link

=== VUE PAGES ===
Pages/Admin/Athletes/Create.vue:
  - Form fields: name, email
  - Cascading dropdowns: department → program (filtered by department)
  - Year level selector (1st/2nd/3rd/4th)
  - Sport dropdown
  - Status selector (pending/approved/rejected/inactive)
  - Photo upload with preview
  - Submit button

Pages/Admin/Athletes/Index.vue:
  - Filter bar: search (name), sport dropdown, status dropdown
  - Table columns: name, email, program (shows program.name),
    year_level, sport badge, status badge
  - Per row actions: View, Approve (if pending), Reject (if pending)
  - "+ Register Athlete" button at top
  - Pagination component

Pages/Admin/Athletes/Show.vue:
  - Photo display, name, email
  - Department: {{ athlete.program?.department?.name ?? '—' }}
  - Program: {{ athlete.program?.name ?? '—' }}
  - Year level, sport, status badge
  - Action buttons: Approve, Reject, Deactivate (with ConfirmModal)

Pages/Admin/Departments/Index.vue:
  - Inline add form: department name
  - Table: department name, program count, edit + delete buttons
  - ConfirmModal for delete (blocks if programs exist)

Pages/Admin/Programs/Index.vue:
  - Filter dropdown: department selector
  - Inline add form: program name (for selected department)
  - Table: program name, department name, athlete count, edit + delete buttons
  - ConfirmModal for delete (blocks if athletes exist)

=== REUSABLE COMPONENTS ===
StatusBadge.vue     props: status (string) → returns color-coded badge
PhotoUpload.vue     props: modelValue → emits file, shows preview
ConfirmModal.vue    props: title, message, confirmLabel → emits confirmed

=== ROUTES ===
Admin athlete management:
  GET  /admin/athletes                → AthleteController@index
  GET  /admin/athletes/create         → AthleteController@create
  POST /admin/athletes                → AthleteController@store
  GET  /admin/athletes/{athlete}      → AthleteController@show
  POST /admin/athletes/{athlete}/approve → AthleteController@approve
  POST /admin/athletes/{athlete}/reject  → AthleteController@reject
  DELETE /admin/athletes/{athlete}       → AthleteController@destroy

Department/Program CRUD:
  GET  /admin/departments      → DepartmentController@index
  POST /admin/departments      → DepartmentController@store
  PUT  /admin/departments/{id} → DepartmentController@update
  DELETE /admin/departments/{id} → DepartmentController@destroy

  GET  /admin/programs         → ProgramController@index
  POST /admin/programs         → ProgramController@store
  PUT  /admin/programs/{id}    → ProgramController@update
  DELETE /admin/programs/{id}  → ProgramController@destroy

=== DATABASE SEEDING ===
Seeder creates:
  - 3 departments: College of Information and Computing Sciences (CICS),
    College of Business Administration (CBA), College of Nursing (CON)
  - 4 programs (distributed across departments):
    BSIT (CICS), BSCS (CICS), BSBA (CBA), BSN (CON)
  - 3 sample sports: Basketball, Volleyball, Football
  - 1 admin user: admin@slcb.edu / admin1234
  - 2 coach users: coach1@slcb.edu / coach1234, coach2@slcb.edu / coach1234
  - Sample athletes (registered only, NO user accounts):
    Athlete One (BSIT, 2nd year, Basketball, approved)
    Athlete Two (BSBA, 3rd year, Volleyball, approved)
    Athlete Three (BSN, 1st year, Football, pending)

Deliverables:
- Admin can register athletes (creates Athlete record only, no user account)
- Cascading dropdowns prevent invalid program selections
- Admin manages departments and programs with no orphaned data
- Department/Program admin pages with inline forms and confirmation modals
- Photo stored in public disk and displayed correctly in all views
- Athletes access event schedules as public (unauthenticated)
- Athlete registrations tied to teams but no user login capability
```

---

## MODULE 3 — Team & Coach Management

```
[MASTER CONTEXT BLOCK]

Task: Build the Team and Coach Management module.

---
EXACT PROMPT:
"You are a senior full-stack developer. Using the tech stack and conventions
defined above, build the complete Team and Coach Management module for the
SLCB Sports Management System. This includes:
- Migrations for the sports table, teams table, and team_athletes pivot
  table — with all foreign keys, constraints, and a unique constraint on
  [team_id, athlete_id] in the pivot
- Sport, Team, and User models with correct $fillable and all relationships
  defined (hasMany, belongsTo, belongsToMany via team_athletes)
- Admin/SportController as a full resource controller for sport CRUD
- Admin/TeamController with index, create, store, edit, update, destroy,
  addAthlete, and removeAthlete methods
- Coach/TeamController with index method showing only the coach's team
- StoreTeamRequest, UpdateTeamRequest, and AddAthleteToTeamRequest with
  full validation including role checks and duplicate prevention
- TeamPolicy enforcing admin full access and coach view-own-team only
- Pages/Admin/Sports/Index.vue with inline add/edit and team count
- Pages/Admin/Teams/Index.vue with sport filter and team table
- Pages/Admin/Teams/Create.vue and Edit.vue — Edit includes roster
  management with add/remove athlete functionality
- Pages/Coach/Team/Index.vue — read-only team and roster view
- Pages/Public/Teams/Show.vue — no sensitive data exposed
- Reusable components: RosterCard.vue, SportBadge.vue
Generate all files with complete, working code. No placeholders."
---

=== DATABASE ===
Migration: create_sports_table
  - id, name VARCHAR(100) UNIQUE, description TEXT nullable, timestamps

Migration: create_teams_table
  - id, name VARCHAR(100), sport_id FK→sports onDelete cascade,
    coach_id FK→users nullable onDelete set null,
    description TEXT nullable, timestamps

Migration: create_team_athletes_table (pivot)
  - id, team_id FK→teams onDelete cascade,
    athlete_id FK→users onDelete cascade, timestamps
  - UNIQUE constraint: [team_id, athlete_id]

=== MODELS ===
Sport:
  - $fillable: [name, description]
  - hasMany: Team, AthleteProfile

Team:
  - $fillable: [name, sport_id, coach_id, description]
  - belongsTo: Sport, User (as coach)
  - belongsToMany: User (as athletes) via team_athletes, foreignPivotKey: athlete_id

User (append):
  - hasMany: Team, foreignKey: coach_id  (teams coached)
  - belongsToMany: Team via team_athletes (teams as athlete)

=== CONTROLLERS ===
Admin/SportController (resource):
  index()   → all sports with team count
  store()   → create sport
  update()  → update sport
  destroy() → delete only if no teams linked

Admin/TeamController (resource):
  index()   → all teams with sport + coach + athlete count
  create()  → form with sport and coach dropdowns
  store()   → create team, validate via StoreTeamRequest
  edit()    → form pre-filled + current roster list
  update()  → update team details
  destroy() → delete only if no completed games
  addAthlete()    → POST /admin/teams/{team}/athletes
                    validates athlete is approved, not on this team
                    attaches to team_athletes
  removeAthlete() → DELETE /admin/teams/{team}/athletes/{athlete}
                    detaches from pivot

Coach/TeamController:
  index() → returns coach's assigned team + athletes
            Inertia render Pages/Coach/Team/Index

=== FORM REQUESTS ===
StoreTeamRequest:
  - name: required|string|max:100|unique:teams,name
  - sport_id: required|exists:sports,id
  - coach_id: required|exists:users,id|where role=coach

AddAthleteToTeamRequest:
  - athlete_id: required|exists:users,id
  - Validate: athlete status = 'approved'
  - Validate: athlete not already on this team

=== VUE PAGES ===
Pages/Admin/Sports/Index.vue:
  - Inline add/edit form at top
  - Table: sport name, description, team count, edit + delete buttons

Pages/Admin/Teams/Index.vue:
  - Filter: by sport
  - Table: team name, sport badge, coach name, athlete count, actions
  - "Create Team" button

Pages/Admin/Teams/Create.vue:
  - Fields: name, sport dropdown, coach dropdown (users with role=coach), description

Pages/Admin/Teams/Edit.vue:
  - Same fields as Create, pre-filled
  - Roster section below form:
    - Current athletes list with RosterCard + Remove button per athlete
    - "Add Athlete" dropdown: shows approved athletes not yet on any team

Pages/Coach/Team/Index.vue:
  - Read-only team card: name, sport, description
  - Roster list using RosterCard component (no remove button)

Pages/Public/Teams/Show.vue:
  - Team name, sport badge, coach name
  - Roster: photo, name, year level, department only (no email/contact)

=== REUSABLE COMPONENTS ===
RosterCard.vue:   props: athlete, showRemove (bool)
                  Displays photo, name, year level, department
                  Emits remove event if showRemove=true
SportBadge.vue:   props: name → colored pill badge

Deliverables:
- Admin manages sports, creates teams, assigns coaches and athletes to teams
- Coach views own assigned team and roster (read-only)
- Public views team profile without sensitive data
- Pivot table correctly handles athlete ↔ team many-to-many
```

---

## MODULE 4 — Event & Schedule Management

```
[MASTER CONTEXT BLOCK]

Task: Build the Event Scheduling module with Single Elimination
and Round Robin bracket generation.

---
EXACT PROMPT:
"You are a senior full-stack developer. Using the tech stack and conventions
defined above, build the complete Event Scheduling module for the SLCB
Sports Management System. This includes:
- Migrations for the events table and games table with all columns,
  foreign keys, and ENUM statuses defined
- Event and Game models with $fillable and all relationships defined
- BracketService.php with a generate() method that creates Single
  Elimination matchups from an array of team IDs, handles BYE for odd
  team counts, and an advanceWinner() method that promotes winners to the
  next round game slot
- RoundRobinService.php with a generate() method that produces all unique
  round-based matchups using the round-robin rotation algorithm
- Admin/EventController with index, create, store, show, edit, update,
  destroy, enrollTeams, and generateSchedule methods — generateSchedule
  calls the correct service based on event.format
- Public/EventController for read-only event listing and detail view
- StoreEventRequest and EnrollTeamsRequest with full validation
- Pages/Admin/Events/Index.vue with sport and status filters
- Pages/Admin/Events/Create.vue with format radio buttons
- Pages/Admin/Events/EnrollTeams.vue with team checkboxes and generate button
- Pages/Admin/Events/Show.vue showing bracket or schedule with score entry links
- Pages/Public/Schedule.vue showing all games read-only
- Reusable components: BracketTree.vue (CSS flexbox bracket with BYE support),
  RoundRobinTable.vue, GameRow.vue, EventCard.vue, EventStatusBadge.vue,
  FormatBadge.vue
Generate all files with complete, working code. No placeholders."
---

=== DATABASE ===
Migration: create_events_table
  - id, name, sport_id FK→sports, format ENUM(single_elimination,round_robin)
  - start_date DATE, end_date DATE, venue VARCHAR(150)
  - status ENUM(upcoming,ongoing,completed) default 'upcoming'
  - created_by FK→users, timestamps

Migration: create_games_table
  - id, event_id FK→events onDelete cascade
  - team_home_id FK→teams nullable, team_away_id FK→teams nullable
  - round INT nullable, scheduled_at DATETIME nullable, venue VARCHAR(150) nullable
  - status ENUM(scheduled,ongoing,completed,cancelled) default 'scheduled'
  - timestamps

=== MODELS ===
Event:
  - $fillable: [name, sport_id, format, start_date, end_date, venue, status]
  - belongsTo: Sport, User (creator)
  - hasMany: Game
  - belongsToManyTeams: via games (helper method)

Game:
  - $fillable: [event_id, team_home_id, team_away_id, round, scheduled_at, venue, status]
  - belongsTo: Event, HomeTeam (Team), AwayTeam (Team)
  - hasOne: GameResult

=== SERVICE CLASSES ===
BracketService::generate(Event $event, array $teamIds): void
  Logic:
  1. Shuffle team IDs for random seeding
  2. If odd count → add null (BYE) to array
  3. Pair teams: [0 vs 1], [2 vs 3], etc.
  4. For BYE pairs → set game status = 'completed', winner = non-null team
  5. Insert all Round 1 games into games table
  6. Do NOT generate future rounds — they are created in StandingsService

BracketService::advanceWinner(Game $game): void
  Logic:
  1. Find the bracket position of this game (based on round + game index)
  2. Calculate the next round game slot for this position
  3. Assign winner as home or away team in the next round game record
  4. If next round game doesn't exist yet → create it

RoundRobinService::generate(Event $event, array $teamIds): void
  Logic:
  1. Use round-robin algorithm: fix first team, rotate the rest
  2. For N teams → N-1 rounds, each round has N/2 games
  3. Insert all games with correct round number into games table

=== CONTROLLERS ===
Admin/EventController:
  index()          → list events with sport, format, status, game count
  create()         → form page
  store()          → create event, redirect to enrollTeams step
  show()           → event + all games (for bracket/schedule view)
  edit/update()    → update only if no completed games
  destroy()        → delete only if no completed games
  enrollTeams()    → GET: team selection page for the event
  generateSchedule() → POST: validate teams, call BracketService or
                       RoundRobinService based on event.format,
                       redirect to event show page

Public/EventController:
  index() → upcoming and ongoing events
  show()  → event schedule/bracket read-only

=== FORM REQUESTS ===
StoreEventRequest:
  - name: required|string|max:150
  - sport_id: required|exists:sports,id
  - format: required|in:single_elimination,round_robin
  - start_date: required|date|after_or_equal:today
  - end_date: required|date|after_or_equal:start_date
  - venue: required|string|max:150

EnrollTeamsRequest:
  - teams: required|array|min:2
  - teams.*: exists:teams,id
  - All teams must share the same sport_id as the event

=== VUE PAGES ===
Pages/Admin/Events/Index.vue:
  - Filter: by sport, by status
  - Table: name, sport, format badge, start/end dates, status badge,
    game count, actions (show, edit, delete)

Pages/Admin/Events/Create.vue:
  - Fields: name, sport dropdown, format radio buttons, start/end date pickers, venue

Pages/Admin/Events/EnrollTeams.vue:
  - Shows teams belonging to the selected sport
  - Checkbox per team (min 2 required)
  - "Generate Schedule" button → confirm modal warning format cannot change
  - Disabled if games already exist for this event

Pages/Admin/Events/Show.vue:
  - Event header: name, sport, format, dates, venue, status badge
  - Round Robin: RoundRobinTable component (grouped by round)
  - Single Elimination: BracketTree component (visual bracket)
  - Each game row has "Enter Score" link (to ScoreEntry page)

Pages/Public/Schedule.vue:
  - Event filter tabs at top
  - Games list using GameRow component (read-only, no score entry link)

=== REUSABLE COMPONENTS ===
BracketTree.vue:
  - Props: games (array grouped by round)
  - Renders elimination bracket using CSS flexbox
  - Each matchup box: home team name vs away team name, winner highlighted
  - BYE slots rendered with "BYE" label

RoundRobinTable.vue:
  - Props: games (array), showScoreLink (bool)
  - Groups games by round, renders as table rows
  - Columns: Round, Home Team, Score, Away Team, Date, Venue, Status

GameRow.vue:
  - Props: game object
  - Renders: home team | score or status badge | away team | date | venue
  - If completed: shows "3 - 1" format
  - If scheduled: shows "Upcoming" badge

Deliverables:
- Admin creates events, enrolls teams, generates brackets
- BracketService handles Single Elimination with BYE for odd teams
- RoundRobinService generates all matchups automatically
- Bracket and schedule visible to admin and public
```

---

## MODULE 5 — Score Recording & Standings

```
[MASTER CONTEXT BLOCK]

Task: Build the Score Recording and Standings computation module.

---
EXACT PROMPT:
"You are a senior full-stack developer. Using the tech stack and conventions
defined above, build the complete Score Recording and Standings module for
the SLCB Sports Management System. This includes:
- Migrations for game_results and standings tables with all columns,
  foreign keys, and unique constraints defined
- GameResult and Standing models with $fillable and relationships
- Game model updated with hasOne GameResult relationship
- StandingsService.php with a recalculate(Event) method that resets and
  recomputes all standings from completed game results (W=3pts, D=1pt,
  L=0pts), and an advanceWinner(Game) method for single elimination
  bracket progression
- Admin/GameController appended with scoreForm() and storeScore() methods
  — storeScore calls recalculate() and advanceWinner() when applicable
- Coach/GameController with the same scoreForm and storeScore methods,
  restricted by GameResultPolicy to only the coach's own games
- StandingsController with a show(Event) method
- StoreGameResultRequest validating score_home and score_away as
  integers min 0, with winner_team_id auto-computed in the controller
- GameResultPolicy: admin can record any game, coach only their own
- Pages/Admin/Games/ScoreEntry.vue with live winner preview as scores
  are typed, ConfirmModal before submission, and view mode if result exists
- Pages/Events/Standings.vue showing full standings table for round robin
  or BracketTree for single elimination, accessible by all auth roles
- Pages/Public/Standings.vue with event selector dropdown, read-only
- Reusable components: ScoreDisplay.vue, StandingsTable.vue, WinnerBadge.vue
Generate all files with complete, working code. No placeholders."
---

=== DATABASE ===
Migration: create_game_results_table
  - id
  - game_id       BIGINT UNSIGNED FK→games UNIQUE onDelete cascade
  - score_home    TINYINT UNSIGNED
  - score_away    TINYINT UNSIGNED
  - winner_team_id BIGINT UNSIGNED FK→teams nullable onDelete set null
    (NULL = draw)
  - recorded_by   BIGINT UNSIGNED FK→users onDelete set null
  - notes         TEXT nullable
  - timestamps

Migration: create_standings_table
  - id, event_id FK→events, team_id FK→teams
  - played INT default 0, wins INT default 0, losses INT default 0
  - draws INT default 0, points INT default 0
  - goals_for INT default 0, goals_against INT default 0
  - timestamps
  - UNIQUE constraint: [event_id, team_id]

=== MODELS ===
GameResult:
  - $fillable: [game_id, score_home, score_away, winner_team_id, recorded_by, notes]
  - belongsTo: Game, WinnerTeam (Team), Recorder (User)

Standing:
  - $fillable: [event_id, team_id, played, wins, losses, draws, points,
    goals_for, goals_against]
  - belongsTo: Event, Team

Game (append):
  - hasOne: GameResult

=== SERVICE CLASSES ===
StandingsService::recalculate(Event $event): void
  1. Reset all standings rows for event to 0
  2. Load all completed games with results for the event
  3. For each result:
     - Increment played for both teams
     - If winner_team_id:
         winner → wins+1, points+3
         loser  → losses+1, points+0
     - Else (draw):
         both   → draws+1, points+1
     - Track goals_for and goals_against per team
  4. Sort teams by: points DESC, goal_difference DESC, goals_for DESC
  5. Save all Standing records via upsert

StandingsService::advanceWinner(Game $game): void
  (Only called for single_elimination format)
  1. Determine this game's round and position within the round
  2. Calculate target slot in next round (position // 2)
  3. Find or create the next round game record
  4. Assign winner_team_id to home or away based on position (even=home, odd=away)
  5. If both slots filled in next round game → set status to 'scheduled'

=== CONTROLLERS ===
Admin/EventController (append):
  show(Event $event) → Load event with games eager loading: games.homeTeam, games.awayTeam,
                       games.result. Group games by round and pass to Pages/Admin/Events/Show
                       where GameRow components render "Enter Score" / "View Score" links

Admin/GameController:
  scoreForm($game)  → Authorize policy check
                      Load game with homeTeam, awayTeam, event, result
                      Inertia render Pages/Admin/Games/ScoreEntry
  storeScore($game) → Authorize policy check
                      Validate StoreGameResultRequest
                      Auto-compute winner_team_id from score comparison
                      Create or update GameResult record
                      Update game status to 'completed'
                      Call StandingsService::recalculate($game->event)
                      If event.format = single_elimination:
                        Call StandingsService::advanceWinner($game)
                      Notify all athletes of both teams via ScorePostedNotification
                      Redirect to event show with success flash

Coach/GameController:
  scoreForm($game)  → Authorize via GameResultPolicy::view (coach can view any game)
                      Load game with homeTeam, awayTeam, event, result
                      Inertia render Pages/Coach/Games/ScoreEntry
  storeScore($game) → Authorize via GameResultPolicy::create (coach can only score their team games)
                      Same flow as admin GameController::storeScore()
                      Redirect to coach.dashboard with success flash

StandingsController:
  show(Event $event) → Load event with standings eager loaded and sorted by points
                       Inertia render Pages/Events/Standings

=== FORM REQUESTS ===
StoreGameResultRequest:
  - score_home: required|integer|min:0|max:999
  - score_away: required|integer|min:0|max:999
  - notes: nullable|string|max:500
  Auto-compute winner_team_id in controller:
    score_home > score_away → winner = home team
    score_home < score_away → winner = away team
    score_home = score_away → winner = null (draw)

=== POLICIES ===
GameResultPolicy:
  create: admin always allowed
          coach allowed only if game involves their team
  update: same as create
  view:   all authenticated users

=== VUE PAGES ===
Pages/Admin/Games/ScoreEntry.vue:
  - Game header: Home Team vs Away Team, event name, round, scheduled date
  - Two large number inputs: Home Score, Away Score (min 0, max 999)
  - Live winner preview: highlights team name in green as user types
  - Draw indicator when scores are equal
  - Notes textarea (optional, max 500 chars)
  - Submit button with ConfirmModal: "Confirm score: Home 3 - Away 1?"
  - View mode if result already exists: shows recorded score in green box
  - "Edit Score" button in view mode to allow re-entry

Pages/Coach/Games/ScoreEntry.vue:
  - Identical UI to Admin score entry but:
    - Renders from CoachLayout
    - Restricted by GameResultPolicy (coach can only score games involving their team)
    - Redirects back to /coach/dashboard after score submission

Pages/Events/Standings.vue (shared, role-aware):
  - For round_robin: full standings table
    Columns: #, Team, P, W, L, D, GF, GA, GD, Pts
    Top ranked row highlighted in gold
  - For single_elimination: show BracketTree (read-only)
  - Accessible by admin, coach, athlete (via their layouts)

Pages/Public/Standings.vue:
  - Event selector dropdown at top
  - Same standings table/bracket, no edit controls

=== REUSABLE COMPONENTS ===
GameRow.vue:         props: game (with result), showScoreLink (bool)
                     Displays: Home Team | Score/Status | Away Team | Date | Venue | [Score Link]
                     Links to /admin/games/{id}/score or /coach/games/{id}/score
ScoreDisplay.vue:    props: scoreHome, scoreAway, homeTeam, awayTeam
                     Shows "Home 3 - 1 Away" with winner in bold
StandingsTable.vue:  props: standings (array), showGoldRow (bool)
                     Reusable across public and authenticated views
WinnerBadge.vue:     props: teamName → gold badge (for single elim champion)

=== ROUTES ===
Admin score entry:
  GET  /admin/games/{game}/score       → Admin/GameController@scoreForm
  POST /admin/games/{game}/score       → Admin/GameController@storeScore

Coach score entry:
  GET  /coach/games/{game}/score       → Coach/GameController@scoreForm
  POST /coach/games/{game}/score       → Coach/GameController@storeScore

Standings view:
  GET  /admin/events/{event}/standings → StandingsController@show
  GET  /coach/events/{event}/standings → StandingsController@show
  GET  /athlete/events/{event}/standings → StandingsController@show
  GET  /public/standings               → Public/PublicController@standings (read-only)

=== IMPLEMENTATION STATUS ===
✅ FULLY IMPLEMENTED AND PRODUCTION-READY

Complete Score Recording Workflow:
1. Admin/Coach views event schedule at /admin/events/{id} or /coach/games
2. GameRow component displays "Enter Score" links for scheduled games
   or "View Score" links for completed games
3. Click link → navigate to score entry form
4. Enter scores for both teams → live winner preview updates
5. Click "Submit Score" → confirmation modal
6. System automatically:
   - Determines winner (home > away | away > home | draw)
   - Creates/updates GameResult record
   - Updates game status to 'completed'
   - Recalculates all standings (W/L/D/Pts)
   - (Single Elim only) Advances winner to next round game
   - Notifies all athletes of score update
7. Redirect back to event/dashboard with success message

All components are eager loaded correctly:
  - EventController::show() loads games.result
  - GameRow component has Ziggy route helper access
  - Admin and Coach have separate score entry pages but identical UI
  - GameResultPolicy enforces authorization correctly

Deliverables:
- ✅ Admin can record scores for any game
- ✅ Coach can record scores only for their team's games
- ✅ Winner auto-determined from score comparison
- ✅ Standings fully recomputed after every score submission
- ✅ Single elimination bracket advances winner to next round automatically
- ✅ Standings accessible to all roles and public viewers
- ✅ Live winner preview while entering scores
- ✅ Confirmation modal before submitting score
- ✅ View/Edit modes for already-recorded scores
- ✅ Athletes notified of game results
```

## MODULE 5B — Manual Event Winner Declaration

```
[MASTER CONTEXT BLOCK]

Task: Add manual winner declaration and override capability to events.

---
EXACT PROMPT:
"Add functionality for admin and coach to manually declare or override the
event winner. Events table has winner_team_id and winner_declared_at columns.
Admin/coach can:
1. View the automatic standings leader
2. Confirm/declare the standings leader as official winner (declare button)
3. Override and select any other team as the event winner (override dropdown)
Provide a button/form in the event show page for winner declaration."
---

=== DATABASE CHANGES ===
Migration: add_winner_to_events_table
Columns added to events:
  - winner_team_id: BIGINT UNSIGNED FK→teams nullable onDelete set null
  - winner_declared_at: TIMESTAMP nullable

=== MODEL UPDATES ===
Event (append):
  - belongsTo: WinnerTeam (Team, foreign_key: winner_team_id)
  - Method: getStandingsLeader() → returns the top-standing team
  - Method: declareWinner(Team $team) → sets winner_team_id + winner_declared_at

=== CONTROLLERS ===
Admin/EventController (append):
  declareWinner($event) → GET form to declare/override winner
                         Inertia render Pages/Admin/Events/DeclareWinner
                         Show standings leader + override dropdown with all event teams

Coach/EventController (append, if exists):
  declareWinner($event) → Same as admin but Policy checks coach's team in event
                         GET form to declare/override winner

Admin/EventController (append):
  storeWinner($event)   → POST to set winner
                        Validate: winner_team_id exists:teams,id AND team is in event
                        Update event: winner_team_id, winner_declared_at = now()
                        Redirect to event show with "Winner declared: {Team Name}"

=== FORM REQUESTS ===
DeclareWinnerRequest:
  - winner_team_id: required|exists:teams,id|in_event_teams

=== VUE PAGES ===
Pages/Admin/Events/DeclareWinner.vue:
  - Section 1: Current Standings
    Shows top 3 teams from standings table
    "Confirm as Winner" button for top team (only if not already declared)
  - Section 2: Override Winner
    Dropdown: all teams in event
    "Declare Winner" button
  - Section 3: Current Winner (if declared)
    Shows declared winner with timestamp
    "Clear Winner" button (admin only)

Pages/Admin/Events/Show.vue (append):
  - New section at bottom: "Event Winner"
    If winner_declared:
      - Display: "Winner: {Team Name} (declared {timestamp})"
      - "Change Winner" button → links to declareWinner form
    Else:
      - Display: "No winner declared yet"
      - "Declare Winner" button → links to declareWinner form
      - Shows current standings leader with "Confirm as Winner" shortcut

=== ROUTES ===
Admin event winner:
  GET  /admin/events/{event}/declare-winner   → Admin/EventController@declareWinner
  POST /admin/events/{event}/winner           → Admin/EventController@storeWinner
  DELETE /admin/events/{event}/winner         → Admin/EventController@clearWinner

=== IMPLEMENTATION ===
✅ Manual winner declaration with automatic standings leader suggestion
✅ Override capability to select any team as winner
✅ Winner timestamp tracking for audit trail
✅ Both admin and coach can declare winners (coach restricted by policy)
✅ View declared winner in event show page
✅ Clear winner if needed
```

---

## MODULE 6 — Equipment Inventory

```
[MASTER CONTEXT BLOCK]

Task: Build the basic Equipment Inventory tracking module.

---
EXACT PROMPT:
"You are a senior full-stack developer. Using the tech stack and conventions
defined above, build the complete Equipment Inventory module for the SLCB
Sports Management System. This includes:
- A migration for the equipment table with columns: name, sport_id,
  quantity, condition (ENUM: good, fair, damaged), description — with
  sport_id as nullable FK to sports with onDelete set null
- An Equipment model with $fillable and belongsTo Sport relationship
- Admin/EquipmentController as a full resource controller with index,
  create, store, edit, update, and destroy — all with Inertia::render()
  and paginated filtering by sport_id and condition
- StoreEquipmentRequest with full validation rules
- EquipmentPolicy restricting all actions to admin only
- Pages/Admin/Equipment/Index.vue with search by name, sport dropdown
  filter, condition dropdown filter, paginated table showing name, sport
  badge, quantity, condition badge, description, and edit/delete actions
- Pages/Admin/Equipment/Create.vue with all fields and a
  'General / All Sports' option in the sport dropdown
- Pages/Admin/Equipment/Edit.vue pre-filled with existing record data
- Reusable component: ConditionBadge.vue with good=green, fair=yellow,
  damaged=red color mapping
Generate all files with complete, working code. No placeholders."
---

=== DATABASE ===
Migration: create_equipment_table
  - id
  - name        VARCHAR(100)
  - sport_id    BIGINT UNSIGNED FK→sports nullable onDelete set null
  - quantity    INT UNSIGNED default 0
  - condition   ENUM('good','fair','damaged') default 'good'
  - description TEXT nullable
  - timestamps

=== MODEL: Equipment ===
  - $fillable: [name, sport_id, quantity, condition, description]
  - belongsTo: Sport

=== CONTROLLER: Admin/EquipmentController (resource) ===
  index()   → paginated equipment list, filterable by sport_id and condition
              Inertia render Pages/Admin/Equipment/Index
  create()  → Inertia render Pages/Admin/Equipment/Create
  store()   → validate StoreEquipmentRequest, create, redirect with flash
  edit()    → Inertia render Pages/Admin/Equipment/Edit with equipment data
  update()  → validate UpdateEquipmentRequest, save, redirect with flash
  destroy() → delete record, redirect with flash

=== FORM REQUESTS ===
StoreEquipmentRequest:
  - name:        required|string|max:100
  - sport_id:    nullable|exists:sports,id
  - quantity:    required|integer|min:0
  - condition:   required|in:good,fair,damaged
  - description: nullable|string|max:500

=== POLICY ===
EquipmentPolicy: all actions admin only

=== VUE PAGES ===
Pages/Admin/Equipment/Index.vue:
  - Filter bar: search by name, sport dropdown, condition dropdown
  - Table columns: name, sport badge (or "General"), quantity,
    condition badge, description (truncated), edit + delete buttons
  - "Add Equipment" button → links to Create page
  - Pagination at bottom

Pages/Admin/Equipment/Create.vue:
  - Fields: name (text), sport (dropdown + "General/All Sports" option),
    quantity (number), condition (radio: Good / Fair / Damaged),
    description (textarea)
  - Cancel + Save buttons

Pages/Admin/Equipment/Edit.vue:
  - Same as Create, pre-filled with existing record data

=== REUSABLE COMPONENTS ===
ConditionBadge.vue: props: condition → good=green, fair=yellow, damaged=red

Deliverables:
- Admin can add, edit, delete, and filter equipment records
- Equipment linked to sport or marked as general
- Condition and quantity clearly visible in list view
```

---

## MODULE 7 — Reports & Analytics

```
[MASTER CONTEXT BLOCK]

Task: Build the Reports and Analytics module with dashboard charts
and PDF/Excel export.

---
EXACT PROMPT:
"You are a senior full-stack developer. Using the tech stack and conventions
defined above, build the complete Reports and Analytics module for the SLCB
Sports Management System. This includes:
- Admin/DashboardController::index() returning stats to the dashboard:
  total approved athletes, total teams, events by status, total completed
  games, athletes per sport array, events per month array, and games by
  status array — all passed via Inertia::render()
- Admin/ReportController with athleteReport(), exportAthletesPDF(),
  exportAthletesExcel(), resultsReport(Event), exportResultsPDF(Event),
  equipmentReport(), exportEquipmentPDF(), and exportEquipmentExcel()
- AthletesExport.php using Maatwebsite implementing FromCollection and
  WithHeadings with columns: Name, Email, Department, Year Level, Sport,
  Team, Status
- EquipmentExport.php using Maatwebsite with columns: Name, Sport,
  Quantity, Condition, Description
- Three Blade PDF views in resources/views/reports/ using inline CSS only
  (no Tailwind): athletes.blade.php, results.blade.php,
  equipment.blade.php — each with an SLCB header and generated date
- Pages/Admin/Dashboard.vue with four StatCard components in a top row,
  then a BarChart (athletes per sport), LineChart (events per month), and
  PieChart (games by status) using vue-chartjs, and quick link buttons
- Pages/Admin/Reports/Index.vue with three sections: Athlete Report with
  filters and Export PDF + Excel buttons, Game Results Report with event
  selector and Export PDF button, Equipment Inventory with condition filter
  and Export PDF + Excel buttons
- Reusable components: StatCard.vue, BarChart.vue, LineChart.vue, PieChart.vue
Generate all files with complete, working code. No placeholders."
---

=== CONTROLLERS ===
Admin/DashboardController::index():
  Return to Pages/Admin/Dashboard.vue:
  - totalAthletes:     AthleteProfile where status=approved count
  - totalTeams:        Team count
  - eventsByStatus:    Events grouped by status with counts
  - totalGamesPlayed:  Game where status=completed count
  - athletesPerSport:  Sport names + athlete count (for bar chart)
  - eventsPerMonth:    Events grouped by month for current year (for line chart)
  - gamesByStatus:     Games grouped by status (for pie chart)

Admin/ReportController:
  athleteReport()       → paginated athletes with sport + team data
                          Inertia render Pages/Admin/Reports/Index (section 1)
  exportAthletesPDF()   → return DomPDF download using views/reports/athletes.blade.php
  exportAthletesExcel() → return Maatwebsite Excel download via AthletesExport
  resultsReport(Event)  → game results for selected event
  exportResultsPDF(Event) → return DomPDF download using views/reports/results.blade.php
  equipmentReport()     → all equipment grouped by sport/condition
  exportEquipmentPDF()  → return DomPDF download using views/reports/equipment.blade.php
  exportEquipmentExcel() → Maatwebsite Excel download via EquipmentExport

=== EXPORTS (app/Exports/) ===
AthletesExport implements FromCollection, WithHeadings:
  headings(): [Name, Email, Department, Year Level, Sport, Team, Status]
  collection(): AthleteProfile with user + sport + team eager loaded

EquipmentExport implements FromCollection, WithHeadings:
  headings(): [Name, Sport, Quantity, Condition, Description]
  collection(): Equipment with sport eager loaded

=== PDF BLADE VIEWS (resources/views/reports/) ===
All views use inline CSS only — DomPDF does NOT support Tailwind.

athletes.blade.php:
  - Header: "SLCB Sports Management System — Athlete Report"
  - Generated date/time
  - Table: Name, Department, Year Level, Sport, Status

results.blade.php:
  - Header: event name + sport + format
  - Table: Round, Home Team, Score, Away Team, Date, Venue

equipment.blade.php:
  - Header: "Equipment Inventory Report"
  - Table: Name, Sport, Quantity, Condition

=== VUE PAGES ===
Pages/Admin/Dashboard.vue:
  Row 1 — Stat cards:
    - Total Athletes (approved), Total Teams, Active Events, Games Played
    - Use StatCard.vue component for each

  Row 2 — Charts:
    - BarChart: athletes per sport (labels=sport names, data=counts)
    - LineChart: events per month (current year)
    - PieChart: games by status (scheduled / completed / cancelled)

  Row 3 — Quick Links:
    - Buttons: Manage Athletes, View Events, Equipment, Reports

Pages/Admin/Reports/Index.vue — three card sections:

  Section 1 — Athlete Report:
    - Filters: sport dropdown, status dropdown
    - Preview table (10 rows, paginated)
    - Buttons: "Export PDF" (GET exportAthletesPDF), "Export Excel"

  Section 2 — Game Results Report:
    - Event selector: completed events only
    - Preview table of results for selected event
    - Button: "Export PDF"

  Section 3 — Equipment Inventory:
    - Filter: condition dropdown
    - Preview table
    - Buttons: "Export PDF", "Export Excel"

=== REUSABLE COMPONENTS ===
StatCard.vue:   props: icon, label, value, trend (optional)
                Clean card with large number display
BarChart.vue:   props: labels, data, title → wraps Chart.js BarChart
LineChart.vue:  props: labels, data, title → wraps Chart.js LineChart
PieChart.vue:   props: labels, data, title → wraps Chart.js PieChart

Deliverables:
- Admin dashboard with live summary stats + 3 chart types
- Athlete, results, and equipment reports with PDF download
- Athlete and equipment reports with Excel download
- All PDF reports include SLCB header and generation date
```

---

## MODULE 8 — Announcements & Notifications

```
[MASTER CONTEXT BLOCK]

Task: Build the Announcements posting and in-app Notifications module.

---
EXACT PROMPT:
"You are a senior full-stack developer. Using the tech stack and conventions
defined above, build the complete Announcements and Notifications module for
the SLCB Sports Management System. This includes:
- A migration for the announcements table with columns: title, body
  (LONGTEXT), created_by (FK users), published_at (nullable timestamp)
- Running php artisan notifications:table to create the notifications table
- An Announcement model with $fillable and belongsTo User relationship
- Three notification classes in app/Notifications/: GameScheduledNotification,
  ScorePostedNotification, and NewAnnouncementNotification — all using
  via(['database']) and returning structured toDatabase() arrays with type,
  message, and link fields
- Dispatch calls added to existing controllers: generateSchedule() in
  EventController, storeScore() in GameController, and store() in
  AnnouncementController — each notifying the correct set of users
- Admin/AnnouncementController as a full resource controller
- NotificationController with index(), markRead(), markAllRead(), and
  unreadCount() methods — unreadCount returns JSON for polling
- Pages/Admin/Announcements/Index.vue with announcement table and actions
- Pages/Admin/Announcements/Create.vue and Edit.vue with title and body fields
- Pages/Shared/Notifications/Index.vue with unread highlighting, per-row
  mark read button, and Mark All as Read button
- NotificationBell.vue component used in all authenticated layouts: bell
  icon with unread badge, 5-item dropdown, polls unreadCount every 30
  seconds via setInterval, navigates and marks read on item click
- AnnouncementCard.vue showing title, 100-char excerpt, and date
Generate all files with complete, working code. No placeholders."
---

=== DATABASE ===
Migration: create_announcements_table
  - id, title VARCHAR(255), body LONGTEXT
  - created_by FK→users onDelete set null
  - published_at TIMESTAMP nullable
  - timestamps

Run: php artisan notifications:table → creates notifications table

=== MODEL: Announcement ===
  - $fillable: [title, body, created_by, published_at]
  - belongsTo: User (creator)

=== NOTIFICATION CLASSES (app/Notifications/) ===

GameScheduledNotification:
  - via():        ['database']
  - toDatabase(): [type=>'game_scheduled', message=>'New games have been scheduled',
                   event_id=>..., link=>'/schedule']

ScorePostedNotification:
  - via():        ['database']
  - toDatabase(): [type=>'score_posted', message=>'Game result has been recorded',
                   game_id=>..., event_name=>..., link=>'/standings']

NewAnnouncementNotification:
  - via():        ['database']
  - toDatabase(): [type=>'announcement', title=>..., message=>...,
                   announcement_id=>..., link=>'/']

=== DISPATCH TRIGGER POINTS ===
In Admin/EventController::generateSchedule() (after games created):
  → Get all athletes and coaches enrolled in the event
  → Notify::send($users, new GameScheduledNotification($event))

In Admin/GameController::storeScore() (after result saved):
  → Get all athletes of both teams in the game
  → Notify::send($athletes, new ScorePostedNotification($game))

In Admin/AnnouncementController::store() (after announcement created):
  → Get all users (admin, coaches, athletes)
  → Notify::send($users, new NewAnnouncementNotification($announcement))

=== CONTROLLERS ===
Admin/AnnouncementController (resource):
  index()   → paginated announcements list
  create()  → render create form
  store()   → validate, create, dispatch notifications, redirect
  edit()    → render edit form with existing data
  update()  → validate, update, redirect
  destroy() → delete, redirect

NotificationController (all authenticated roles):
  index()      → auth user's notifications paginated, newest first
  markRead($id) → set read_at = now() for single notification
  markAllRead() → set read_at = now() for all unread of auth user
  unreadCount() → return JSON {count: N}  (used by polling in Bell)

=== VUE PAGES ===
Pages/Admin/Announcements/Index.vue:
  - Table: title, created by, published date, actions (edit, delete)
  - "New Announcement" button

Pages/Admin/Announcements/Create.vue & Edit.vue:
  - Fields: title (text input), body (textarea, min 3 rows)
  - Save + Cancel buttons

Pages/Shared/Notifications/Index.vue:
  - Full notifications list, paginated
  - Unread rows: bold text + light yellow background
  - Each row: icon (by type), message, timestamp, "Mark read" button
  - "Mark All as Read" button at top

=== REUSABLE COMPONENTS ===
NotificationBell.vue:
  - Bell icon in all authenticated Layout headers
  - Red badge showing unreadCount (hidden when 0)
  - Click → dropdown showing latest 5 notifications
  - Each item: message + time ago (e.g., "2 minutes ago")
  - "View all notifications" link at bottom of dropdown
  - Polls GET /notifications/count every 30 seconds via setInterval
  - On click of notification item → navigate to link + call markRead

AnnouncementCard.vue:
  props: title, excerpt, date
  Compact card with title, first 100 chars of body, date

Deliverables:
- Admin creates announcements visible to all roles and public
- Notifications dispatched to relevant users on key system events
- Bell shows live unread count via 30-second polling
- Users can mark individual or all notifications as read
```

---

## MODULE 9 — Public Dashboard

```
[MASTER CONTEXT BLOCK]

Task: Build the public-facing no-login dashboard.

---
EXACT PROMPT:
"You are a senior full-stack developer. Using the tech stack and conventions
defined above, build the complete Public Dashboard module for the SLCB
Sports Management System. This includes:
- Public/PublicController with five methods: home() returning latest 3
  announcements + ongoing events + stats, schedule() returning all
  scheduled and completed games grouped by event, standings(Request)
  accepting a selectedEventId query param and returning standings or
  bracket data, teams() returning all teams with sport + coach + athlete
  count, and teamShow(Team) returning team detail with roster limited to
  name, year_level, and department only — no emails or contact info
- All controller methods use Inertia::render() with PublicLayout
- Pages/Public/Home.vue with hero section, ongoing events using
  EventCard.vue, latest announcements using AnnouncementCard.vue,
  and a PublicStatsBar.vue showing athlete/team/event counts
- Pages/Public/Schedule.vue with event filter tabs, games list per tab
  using GameRow.vue in read-only mode showing score if completed or
  Upcoming badge if scheduled, fully mobile responsive
- Pages/Public/Standings.vue with event selector dropdown — renders
  StandingsTable.vue for round robin or BracketTree.vue (read-only) for
  single elimination
- Pages/Public/Teams/Index.vue with a 3-column grid of team cards
- Pages/Public/Teams/Show.vue showing team info and roster with no
  sensitive data exposed
- New reusable components: PublicStatsBar.vue — all other components
  reused from earlier modules (EventCard, GameRow, StandingsTable,
  BracketTree, AnnouncementCard)
- Inertia Head component on every public page for meta title (SEO)
- No sensitive user data (email, contact, user IDs) exposed anywhere
Generate all files with complete, working code. No placeholders."
---

=== CONTROLLER: Public/PublicController ===

home():
  Return to Pages/Public/Home.vue:
  - latestAnnouncements: 3 most recent announcements
  - ongoingEvents:       Events where status = 'ongoing' with sport
  - stats: [totalAthletes, totalTeams, totalActiveEvents]

schedule():
  Return to Pages/Public/Schedule.vue:
  - games: All scheduled + completed games, eager load event + home/away teams
  - Group by event in controller before passing
  - events: list of event names for filter tabs

standings(Request):
  - selectedEventId from query param (default: first ongoing event)
  - Return standings for selected event + event list for dropdown
  - Render Pages/Public/Standings.vue

teams():
  - All teams with sport + coach name + athlete count
  - Render Pages/Public/Teams/Index.vue

teamShow(Team $team):
  - Team with sport, coach (name only), athletes (name, year_level, department only)
  - Render Pages/Public/Teams/Show.vue

=== VUE PAGES ===
Pages/Public/Home.vue:
  - Hero: "SLCB Sports Management System" banner, tagline, "View Schedule" CTA
  - Ongoing Events section: EventCard.vue per event
  - Announcements section: AnnouncementCard.vue × 3
  - Quick Stats bar: PublicStatsBar.vue (athletes, teams, active events)

Pages/Public/Schedule.vue:
  - Event filter tabs at top (one tab per event)
  - Games list per selected event using GameRow.vue
  - If completed → shows score: "Home 3 - 1 Away"
  - If scheduled → shows date + "Upcoming" badge
  - Mobile responsive: single column stacking

Pages/Public/Standings.vue:
  - Event selector dropdown (ongoing events)
  - Round Robin → StandingsTable.vue (gold highlight for rank 1)
  - Single Elimination → BracketTree.vue (read-only, no score entry)

Pages/Public/Teams/Index.vue:
  - Grid layout (3 columns desktop, 1 column mobile)
  - TeamCard per team: name, sport badge, coach name, athlete count

Pages/Public/Teams/Show.vue:
  - Header: team name, sport badge, coach name (no email)
  - Roster table: photo, name, year level, department
  - No email, no contact info, no status shown

=== REUSABLE COMPONENTS ===
EventCard.vue:       props: event → name, sport, format, dates, CTA button
GameRow.vue:         (reused from Module 4) — read-only mode
StandingsTable.vue:  (reused from Module 5) — no edit controls
BracketTree.vue:     (reused from Module 4) — read-only mode
PublicStatsBar.vue:  props: athletes, teams, events → horizontal stat display
AnnouncementCard.vue: (reused from Module 8)

=== NOTES ===
- No sensitive data exposed: no emails, no phone numbers, no user IDs in URLs
- Use slugs or hashed IDs if needed for team URLs to prevent enumeration
- All pages use PublicLayout.vue (no auth headers, no notification bell)
- Add Inertia Head component for meta title per page (SEO)

Deliverables:
- Fully functional public site, zero login required
- Home, Schedule, Standings, and Teams all working
- Reuses BracketTree, StandingsTable, GameRow from earlier modules
- Mobile responsive across all public pages
- No sensitive user data exposed to unauthenticated visitors
```

---

## LATEST IMPLEMENTATION NOTES (March 2025)

### Key Updates & Architecture Decisions

#### 1. Vue 3 TypeScript Setup
- **Global Macro Declarations**: Added `resources/js/types/vue-shims.d.ts` to globally declare Vue compiler macros
  (`defineProps`, `defineOptions`, `defineEmits`, `defineExpose`)
- **Why**: Removes need to import from 'vue' and prevents TS2440 conflicts when using global declarations
- **Ziggy Route Helper**: All Vue components accessing routes use:
  ```typescript
  const routeFunc = (window as any).route || function() { return '#' }
  const route = (name: string, ...params: any[]) => routeFunc(name, ...params)
  ```

#### 2. Directory Naming (Case Sensitivity)
- **Changed**: `resources/js/layouts/` → `resources/js/Layouts/` (PascalCase)
- **Changed**: `resources/js/components/` → `resources/js/Components/` (PascalCase)
- **Why**: Matches import paths `@/Layouts/` and `@/Components/` for consistency with `forceConsistentCasingInFileNames: true`

#### 3. Department & Program Feature (Module 2)
- **New Models**: Department (hasMany Programs), Program (belongsTo Department, hasMany AthleteProfiles)
- **Athlete Profile Change**: Replaced varchar `department` field with `program_id` FK
- **Cascading Dropdowns**: Athlete profile forms (Create/Edit) use Vue `computed` + `watch` to filter programs by department
- **Admin CRUD**: Added DepartmentController and ProgramController with inline forms and confirmation modals
- **Seeding**: UserSeeder now creates departments, programs, and athlete profiles with proper relationships

#### 4. Score Recording System (Module 5) — FULLY IMPLEMENTED
- **Admin Score Entry**: `/admin/games/{game}/score` - admin can record any game score
- **Coach Score Entry**: `/coach/games/{game}/score` - coach restricted by GameResultPolicy (own team games only)
- **GameRow Component**: Displays "Enter Score" / "View Score" links from event schedule pages
- **EventController Fix**: Updated `show()` method to eager load `games.result` so GameRow displays scores correctly
- **Automatic Winner Determination**: score_home > score_away → home wins | score_away > score_home → away wins | equal → draw
- **Standings Recalculation**: After every score, StandingsService::recalculate() resets and recomputes all team standings
- **Single Elimination Progression**: For elimination events, StandingsService::advanceWinner() automatically promotes winners to next round
- **Athlete Notifications**: All athletes in both teams notified of game result via ScorePostedNotification

#### 5. Outstanding Known Issues
- **IDE TypeScript False Positives** (non-blocking):
  - TS2792: Cannot find module 'vue' or '@inertiajs/vue3' — Vite resolves correctly, works in build
  - TS1149: File name casing mismatch — Resolved via directory rename
  - TS2440: defineOptions conflict — Resolved via vue-shims.d.ts global declarations and import removal

### Testing Recommendations

1. **Score Recording Flow**:
   ```bash
   # 1. Create event and enroll teams
   # 2. Generate schedule (brackets or round robin)
   # 3. Navigate to event show page
   # 4. Click "Enter Score" link on any game
   # 5. Submit score with confirm modal
   # 6. Verify standings recalculated
   # 7. For single elim: verify winner advanced to next round
   # 8. Check athlete notifications sent
   ```

2. **Department/Program Flow**:
   ```bash
   # 1. Create department via admin
   # 2. Create program linked to department
   # 3. Create athlete profile selecting department → program
   # 4. Verify program shows in athlete details pages
   # 5. Edit athlete profile — verify cascading dropdowns work
   ```

3. **Database Seeding**:
   ```bash
   php artisan migrate:fresh --seed
   # Creates: 3 departments, 4 programs, 3 sports
   # Creates: 1 admin, 2 coaches, 3 athletes with full profiles
   # Test accounts: admin@slcb.edu (admin1234), athlete1@slcb.edu (athlete1234), etc.
   ```

### Latest Updates (March 2025 — Architecture Revision)

#### Removed Athlete User Accounts (BREAKING CHANGE)
- **Old**: Athletes registered → created User account → Athlete Profile → access to athlete dashboard
- **New**: Athletes registered → Athlete record (standalone) → NO user account → view public schedules only

#### New Database Structure
- **athletes** table: replaces athlete-to-user relationship
  - Fields: name, email, photo, program_id, year_level, sport_id, status
  - No FK to users table
  - Linked to teams via `team_athletes(athlete_id)`
- **users** table: now admin/coach only
  - Removed: role='athlete' — only admin/coach roles exist
- **events** table: new columns
  - winner_team_id: manually declared event winner
  - winner_declared_at: when winner was declared (audit trail)

#### Public Schedule Access
- Event schedules accessible to ALL users as public/unauthenticated
- Standings visible without login
- Athletes view their team/games same as public (no login required)
- Eliminates need for athlete authentication

#### Manual Event Winner Declaration (New Feature)
- Admin/Coach can declare official event winner
- Two modes:
  1. **Confirm**: Auto-declare the standings leader as official winner
  2. **Override**: Manually select any team as winner (for special cases)
- Winner timestamp tracks who declared and when
- Accessible from event show page with dedicated form/modal

#### Seeding Changes
- UserSeeder no longer creates athlete users
- Creates: 1 admin, 2 coaches (only users)
- Creates: 3 departments, 4 programs, sample athletes (no users)
- Sample athletes: name, email, program, year, sport, status (registration only)

### Testing Recommendations (Updated)

1. **Athlete Registration (No Login)**:
   ```bash
   # 1. Admin registers athlete via /admin/athletes/create
   # 2. Athlete has NO user account created
   # 3. Athlete views schedules at /public/schedule (public)
   # 4. Athlete NOT in coaches/admins list
   # 5. Verify athlete can be assigned to team
   ```

2. **Event Winner Declaration**:
   ```bash
   # 1. Create event and play all games (scores entered)
   # 2. View event at /admin/events/{id}
   # 3. Click "Declare Winner" button
   # 4. See standings leader with "Confirm" button
   # 5. Or use "Override" dropdown to select different winner
   # 6. Verify winner displays in event show page
   # 7. Verify winner_declared_at timestamp shows
   ```

3. **Public Access**:
   ```bash
   # 1. Open /schedule (no login)
   # 2. View all games and scores (if recorded)
   # 3. Open /standings (no login)
   # 4. View team standings
   # 5. Verify no athlete login/dashboard visible
   # 6. Verify admin/coach pages require login
   ```

### Next Steps (Future Modules)
- Module 6: Equipment Inventory (ready)
- Module 7: Reports & Analytics (ready)
- Module 8: Announcements & Notifications (admin/coach only now)
- Module 9: Public Dashboard (updated for public-first architecture)
```
