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

USER ROLES: admin, coach, athlete, public (unauthenticated)

TOURNAMENT FORMATS: Single Elimination, Round Robin
SCORE MODE: Final scores only (no real-time/live scoring)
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
users               id, name, email, password, role ENUM(admin,coach,athlete), status ENUM(active,inactive)
athlete_profiles    id, user_id→users, department, year_level ENUM(1st–4th), photo, sport_id→sports, status ENUM(pending,approved,rejected,inactive,disqualified)
sports              id, name, description
teams               id, name, sport_id→sports, coach_id→users
team_athletes       id, team_id→teams, athlete_id→users  [UNIQUE: team_id+athlete_id]
events              id, name, sport_id→sports, format ENUM(single_elimination,round_robin), start_date, end_date, venue, status ENUM(upcoming,ongoing,completed), created_by→users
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
│   │                        EquipmentController, EventController, GameController,
│   │                        ReportController, SportController, StandingsController,
│   │                        TeamController, UserController
│   ├── Coach/               DashboardController, GameController, TeamController
│   ├── Athlete/             DashboardController, ProfileController
│   ├── Public/              PublicController
│   ├── NotificationController
│   └── ProfileController    (shared, all roles)
├── Http/Middleware/
│   └── RoleMiddleware.php   (role.admin | role.coach | role.athlete)
├── Http/Requests/
│   └── [StoreX / UpdateX / EnrollX Request files per module]
├── Models/
│   └── User, AthleteProfile, Sport, Team, Event, Game, GameResult,
│       Standing, Equipment, Announcement
├── Policies/
│   └── AthletePolicy, TeamPolicy, GameResultPolicy, EquipmentPolicy
├── Services/
│   └── BracketService, RoundRobinService, StandingsService
├── Exports/
│   └── AthletesExport, EquipmentExport
└── Notifications/
    └── GameScheduledNotification, ScorePostedNotification, NewAnnouncementNotification

resources/js/
├── Layouts/
│   └── AdminLayout, CoachLayout, AthleteLayout, PublicLayout
│       (all use top navbar + content area — NO sidebars)
├── Components/
│   ├── UI/          StatusBadge, SportBadge, ConditionBadge, EventStatusBadge,
│   │                FormatBadge, StatCard, ConfirmModal, PhotoUpload
│   ├── Charts/      BarChart, LineChart, PieChart
│   ├── Tables/      StandingsTable, RosterCard
│   ├── Events/      BracketTree, RoundRobinTable, GameRow, EventCard
│   └── Notifications/ NotificationBell
└── Pages/
    ├── Auth/        Login, Register
    ├── Profile/     Edit
    ├── Admin/       Dashboard, Athletes/, Sports/, Teams/, Events/,
    │                Games/, Equipment/, Reports/, Announcements/
    ├── Coach/       Dashboard, Team/, Games/
    ├── Athlete/     Dashboard, Profile
    ├── Shared/      Notifications/
    └── Public/      Home, Schedule, Standings, Teams/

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
  Dashboard | Athletes | Teams | Events | Equipment | Reports |
  Announcements | Users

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

## MODULE 2 — Athlete Registration & Profiles

```
[MASTER CONTEXT BLOCK]

Task: Build the full Athlete Registration and Profile Management module.

---
EXACT PROMPT:
"You are a senior full-stack developer. Using the tech stack and conventions
defined above, build the complete Athlete Registration and Profile Management
module for the SLCB Sports Management System. This includes:
- A migration for the athlete_profiles table with all columns defined
  (user_id, department, year_level, photo, sport_id, status)
- An AthleteProfile model with $fillable, relationships (belongsTo User,
  Sport), and a photo URL accessor
- An Athlete/ProfileController for athlete-facing profile view and edit
- An Admin/AthleteController with index, show, approve, reject, and
  destroy methods — all using Inertia::render()
- StoreAthleteRequest and UpdateAthleteRequest form request classes
  with full validation rules
- An AthletePolicy enforcing who can view, update, approve, and reject
- Photo file upload stored in storage/app/public/athletes/ with
  storage:link already accounted for
- Pages/Athlete/Profile.vue showing photo, profile details, and a
  color-coded status badge
- Pages/Admin/Athletes/Index.vue with search, sport filter, status
  filter, paginated table, and approve/reject action buttons
- Pages/Admin/Athletes/Show.vue with full profile, status badge, and
  action buttons wrapped in ConfirmModal
- Reusable components: StatusBadge.vue, PhotoUpload.vue, ConfirmModal.vue
Generate all files with complete, working code. No placeholders."
---

=== DATABASE ===
Migration: create_athlete_profiles_table
Columns:
  - id
  - user_id         BIGINT UNSIGNED FK → users.id  onDelete cascade
  - department      VARCHAR(100)
  - year_level      ENUM('1st','2nd','3rd','4th')
  - photo           VARCHAR(255) nullable
  - sport_id        BIGINT UNSIGNED FK → sports.id nullable  onDelete set null
  - status          ENUM('pending','approved','rejected','inactive','disqualified')
                    default 'pending'
  - timestamps

=== MODEL: AthleteProfile ===
- $fillable: [user_id, department, year_level, photo, sport_id, status]
- belongsTo: User, Sport
- Accessor: getPhotoUrlAttribute() → returns Storage::url($this->photo)

=== MODEL: User (add relationships) ===
- hasOne: AthleteProfile
- belongsToMany: Team (via team_athletes)

=== CONTROLLERS ===
Athlete/ProfileController:
  show()   → Inertia render Pages/Athlete/Profile with auth user + athlete profile
  edit()   → Inertia render edit form
  update() → validate via UpdateAthleteRequest, save, redirect with success flash

Admin/AthleteController:
  index()   → paginated athletes (with user + sport), filterable by sport_id and status
              Inertia render Pages/Admin/Athletes/Index
  show()    → single athlete full profile, Inertia render Pages/Admin/Athletes/Show
  approve() → set status = 'approved', redirect with flash
  reject()  → set status = 'rejected', redirect with flash
  destroy() → set status = 'inactive', soft approach (do not hard delete)

=== FORM REQUESTS ===
StoreAthleteRequest:
  - department: required|string|max:100
  - year_level: required|in:1st,2nd,3rd,4th
  - sport_id: required|exists:sports,id
  - photo: required|image|mimes:jpg,jpeg,png|max:2048

UpdateAthleteRequest:
  - Same as above, photo becomes nullable (only required on first registration)
  - email: unique:users,email,{auth user id}

=== POLICIES ===
AthletePolicy:
  view:    user owns the profile OR user is admin
  update:  user owns the profile OR user is admin
  approve: admin only
  reject:  admin only

=== FILE HANDLING ===
- Store photo: Storage::disk('public')->store('athletes', $file)
- Display:     asset(Storage::url($athlete->photo))
- Run: php artisan storage:link

=== VUE PAGES ===
Pages/Athlete/Profile.vue:
  - Photo display (circle avatar), name, email, department, year_level, sport
  - Status badge: pending=yellow, approved=green, rejected=red,
    disqualified=gray, inactive=gray
  - Edit button (visible only if approved)

Pages/Admin/Athletes/Index.vue:
  - Filter bar: search (name), sport dropdown, status dropdown
  - Table: thumbnail, name, department, year_level, sport badge, status badge
  - Per row actions: View, Approve, Reject
  - Pagination component at bottom

Pages/Admin/Athletes/Show.vue:
  - Large photo, full profile details
  - Status badge + status history (timestamps of changes)
  - Action buttons: Approve, Reject, Disqualify (with ConfirmModal)

=== REUSABLE COMPONENTS ===
StatusBadge.vue     props: status (string) → returns color-coded badge
PhotoUpload.vue     props: modelValue → emits file, shows preview
ConfirmModal.vue    props: title, message, confirmLabel → emits confirmed

Deliverables:
- Athlete can register, upload photo, view own profile and status
- Admin can list, filter, view, approve, reject, and deactivate athletes
- Photo stored in public disk and displayed correctly in all views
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
Admin/GameController (append):
  scoreForm($game)  → Inertia render Pages/Admin/Games/ScoreEntry
                      with game (+ home/away team, event, existing result)
  storeScore($game) → validate StoreGameResultRequest
                      create or update GameResult
                      update game status to 'completed'
                      call StandingsService::recalculate($game->event)
                      if event.format = single_elimination:
                        call StandingsService::advanceWinner($game)
                      redirect to event show with success flash

Coach/GameController:
  scoreForm($game)  → same as admin, Policy checks coach owns one of the teams
  storeScore($game) → same flow

StandingsController:
  show(Event $event) → standings array sorted by points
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
  - Two large number inputs: Home Score, Away Score
  - Live winner preview: highlights team name in green as user types
  - Notes textarea (optional)
  - Submit button with ConfirmModal: "Confirm score: Home 3 - Away 1?"
  - If result already exists: show in view mode with "Edit Score" button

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
ScoreDisplay.vue:    props: scoreHome, scoreAway, homeTeam, awayTeam
                     Shows "Home 3 - 1 Away" with winner in bold
StandingsTable.vue:  props: standings (array), showGoldRow (bool)
                     Reusable across public and authenticated views
WinnerBadge.vue:     props: teamName → gold badge (for single elim champion)

Deliverables:
- Admin and Coach enter final scores per game
- Winner auto-determined from score comparison
- Standings fully recomputed after every score submission
- Single elimination bracket advances winner to next round automatically
- Standings accessible to all roles and public viewers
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
