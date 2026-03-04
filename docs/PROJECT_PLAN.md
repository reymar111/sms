# SLCB Sports Management System — Project Plan
**Saint Louis College of Bulanao**
**Capstone Project | Bachelor of Science in Information Technology**

---

## 1. Tech Stack & Architecture

### Technology Decisions

| Layer | Technology | Purpose |
|---|---|---|
| Backend Framework | Laravel 12 | Routing, business logic, auth, ORM |
| Frontend Framework | Vue 3 + Inertia.js | Reactive UI, SPA-like experience |
| Styling | Tailwind CSS + shadcn/vue | Utility-first, component library |
| Database | MySQL 8 | Relational data storage |
| Authentication | Laravel Breeze (Inertia + Vue) | Role-based auth scaffolding |
| PDF Export | barryvdh/laravel-dompdf | Report generation |
| Excel Export | maatwebsite/excel | Spreadsheet export |
| Charts | Chart.js via vue-chartjs | Dashboard analytics |
| Bracket Logic | Custom PHP Service Classes | Single Elimination + Round Robin |
| Web Server | Apache 2.4+ on Ubuntu | Matches thesis system requirements |

### System Architecture

```
┌─────────────────────────────────────────────┐
│            Browser (Vue 3 + Inertia)        │
│   Pages / Components / Layouts per Role     │
└──────────────────┬──────────────────────────┘
                   │  Inertia HTTP Requests
┌──────────────────▼──────────────────────────┐
│                Laravel 12                   │
│   Routes → Middleware → Controllers         │
│   Form Requests → Services → Models        │
│   Policies (Role Authorization)            │
└──────────────────┬──────────────────────────┘
                   │  Eloquent ORM
┌──────────────────▼──────────────────────────┐
│                 MySQL 8                     │
│          Normalized Relational DB           │
└─────────────────────────────────────────────┘
```

### User Roles

| Role | Description |
|---|---|
| **Admin / Sports Coordinator** | Full system access — manages all modules |
| **Coach** | Manages own team roster, enters scores, views reports |
| **Athlete / Student** | Views own profile, schedules, and standings |
| **Public / Viewer** | Read-only access — no login required |

---

## 2. Role-Feature Matrix

| Feature | Admin | Coach | Athlete | Public |
|---|:---:|:---:|:---:|:---:|
| Manage users & roles | ✅ | ❌ | ❌ | ❌ |
| Approve athlete registration | ✅ | ❌ | ❌ | ❌ |
| Register as athlete | ✅ | ❌ | ✅ | ❌ |
| Manage sports & teams | ✅ | ❌ | ❌ | ❌ |
| View own team roster | ✅ | ✅ | ❌ | ❌ |
| Create events & schedules | ✅ | ❌ | ❌ | ❌ |
| Generate brackets | ✅ | ❌ | ❌ | ❌ |
| Enter game scores | ✅ | ✅ | ❌ | ❌ |
| View schedules | ✅ | ✅ | ✅ | ✅ |
| View standings | ✅ | ✅ | ✅ | ✅ |
| Manage equipment inventory | ✅ | ❌ | ❌ | ❌ |
| Generate & export reports | ✅ | ✅ | ❌ | ❌ |
| Post announcements | ✅ | ❌ | ❌ | ❌ |
| View announcements | ✅ | ✅ | ✅ | ✅ |
| View public team rosters | ✅ | ✅ | ✅ | ✅ |

---

## 3. Database Schema

### Tables Overview

```
users
├── id, name, email, password
├── role ENUM('admin','coach','athlete')
└── status ENUM('active','inactive')

athlete_profiles
├── id, user_id → users.id
├── department, year_level ENUM('1st','2nd','3rd','4th')
├── photo (file path), sport_id → sports.id
└── status ENUM('pending','approved','rejected','inactive','disqualified')

sports
└── id, name, description

teams
├── id, name, sport_id → sports.id
└── coach_id → users.id

team_athletes  [pivot]
└── id, team_id → teams.id, athlete_id → users.id

events
├── id, name, sport_id → sports.id
├── format ENUM('single_elimination','round_robin')
├── start_date, end_date, venue
└── status ENUM('upcoming','ongoing','completed')

games
├── id, event_id → events.id
├── team_home_id → teams.id, team_away_id → teams.id
├── round (int), scheduled_at, venue
└── status ENUM('scheduled','ongoing','completed','cancelled')

game_results
├── id, game_id → games.id  [unique]
├── score_home, score_away (int)
├── winner_team_id → teams.id  [nullable = draw]
└── recorded_by → users.id

standings
├── id, event_id → events.id, team_id → teams.id
├── played, wins, losses, draws, points (int)
└── goals_for, goals_against (int)

equipment
├── id, name, sport_id → sports.id
├── quantity (int), condition ENUM('good','fair','damaged')
└── description

announcements
├── id, title, body (longText)
├── created_by → users.id
└── published_at

notifications  [Laravel default]
└── id, type, notifiable_type, notifiable_id, data (JSON), read_at
```

---

## 4. Detailed Code Structure

```
slcb-sports-management/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/                          # Breeze auth controllers
│   │   │   ├── Admin/
│   │   │   │   ├── AthleteController.php      # Approve/reject/manage athletes
│   │   │   │   ├── AnnouncementController.php # CRUD announcements
│   │   │   │   ├── DashboardController.php    # Stats + chart data
│   │   │   │   ├── EquipmentController.php    # Equipment CRUD
│   │   │   │   ├── EventController.php        # Create events, enroll teams
│   │   │   │   ├── GameController.php         # Schedule + score entry (admin)
│   │   │   │   ├── ReportController.php       # PDF/Excel export
│   │   │   │   ├── SportController.php        # Sports CRUD
│   │   │   │   ├── StandingsController.php    # View standings per event
│   │   │   │   ├── TeamController.php         # Team + roster management
│   │   │   │   └── UserController.php         # User role management
│   │   │   ├── Coach/
│   │   │   │   ├── DashboardController.php    # Coach home, team summary
│   │   │   │   ├── GameController.php         # Score entry for coach's games
│   │   │   │   └── TeamController.php         # View own team roster
│   │   │   ├── Athlete/
│   │   │   │   ├── DashboardController.php    # Athlete home
│   │   │   │   └── ProfileController.php      # View/edit own athlete profile
│   │   │   ├── Public/
│   │   │   │   └── PublicController.php       # Home, schedule, standings, teams
│   │   │   ├── NotificationController.php     # Mark read, list, unread count
│   │   │   └── ProfileController.php          # Shared profile edit (all roles)
│   │   │
│   │   ├── Middleware/
│   │   │   └── RoleMiddleware.php             # Checks user role, aborts 403
│   │   │
│   │   └── Requests/
│   │       ├── StoreAthleteRequest.php        # Athlete registration validation
│   │       ├── UpdateAthleteRequest.php       # Athlete profile update
│   │       ├── StoreTeamRequest.php           # Team creation validation
│   │       ├── UpdateTeamRequest.php
│   │       ├── AddAthleteToTeamRequest.php    # Must be approved, not on team
│   │       ├── StoreEventRequest.php          # Event creation validation
│   │       ├── EnrollTeamsRequest.php         # Min 2 teams, same sport
│   │       ├── StoreGameResultRequest.php     # Score validation, min 0
│   │       ├── StoreEquipmentRequest.php      # Equipment form validation
│   │       └── StoreAnnouncementRequest.php   # Title + body required
│   │
│   ├── Models/
│   │   ├── User.php                           # Role, status, relationships
│   │   ├── AthleteProfile.php                 # BelongsTo User, Sport
│   │   ├── Sport.php                          # HasMany Teams, AthleteProfiles
│   │   ├── Team.php                           # BelongsTo Sport, Coach
│   │   ├── Event.php                          # BelongsTo Sport, HasMany Games
│   │   ├── Game.php                           # BelongsTo Event, Teams
│   │   ├── GameResult.php                     # BelongsTo Game, Winner Team
│   │   ├── Standing.php                       # BelongsTo Event, Team
│   │   ├── Equipment.php                      # BelongsTo Sport
│   │   └── Announcement.php                   # BelongsTo User (creator)
│   │
│   ├── Policies/
│   │   ├── AthletePolicy.php                  # View own or admin only
│   │   ├── TeamPolicy.php                     # Admin full, coach view own
│   │   ├── GameResultPolicy.php               # Admin any, coach own games
│   │   └── EquipmentPolicy.php                # Admin only
│   │
│   ├── Services/
│   │   ├── BracketService.php                 # Single elimination generator
│   │   ├── RoundRobinService.php              # Round robin matchup generator
│   │   └── StandingsService.php               # Auto-compute standings + advance winner
│   │
│   ├── Exports/
│   │   ├── AthletesExport.php                 # Maatwebsite Excel export
│   │   └── EquipmentExport.php                # Maatwebsite Excel export
│   │
│   └── Notifications/
│       ├── GameScheduledNotification.php      # Triggered on bracket generation
│       ├── ScorePostedNotification.php        # Triggered on score submission
│       └── NewAnnouncementNotification.php    # Triggered on announcement post
│
├── database/
│   ├── migrations/
│   │   ├── create_users_table.php             # + role, status columns
│   │   ├── create_athlete_profiles_table.php
│   │   ├── create_sports_table.php
│   │   ├── create_teams_table.php
│   │   ├── create_team_athletes_table.php     # Pivot
│   │   ├── create_events_table.php
│   │   ├── create_games_table.php
│   │   ├── create_game_results_table.php
│   │   ├── create_standings_table.php
│   │   ├── create_equipment_table.php
│   │   ├── create_announcements_table.php
│   │   └── create_notifications_table.php     # Laravel default
│   │
│   └── seeders/
│       ├── DatabaseSeeder.php                 # Orchestrates all seeders
│       ├── UserSeeder.php                     # Admin, coaches, athletes
│       ├── SportSeeder.php                    # Basketball, Volleyball, etc.
│       ├── TeamSeeder.php                     # Sample teams per sport
│       └── EquipmentSeeder.php                # Sample equipment records
│
├── resources/
│   ├── js/
│   │   ├── app.js                             # Inertia app bootstrap
│   │   │
│   │   ├── Layouts/
│   │   │   ├── AdminLayout.vue                # Top navbar + content area for admin
│   │   │   ├── CoachLayout.vue                # Top navbar + content area for coach
│   │   │   ├── AthleteLayout.vue              # Top navbar + content area for athlete
│   │   │   └── PublicLayout.vue               # Top navbar + content area, no auth
│   │   │
│   │   ├── Components/
│   │   │   ├── UI/
│   │   │   │   ├── StatusBadge.vue            # Colored badge by status string
│   │   │   │   ├── SportBadge.vue             # Sport name with color
│   │   │   │   ├── ConditionBadge.vue         # good/fair/damaged badge
│   │   │   │   ├── EventStatusBadge.vue       # upcoming/ongoing/completed
│   │   │   │   ├── FormatBadge.vue            # Single Elim / Round Robin
│   │   │   │   ├── StatCard.vue               # Icon + label + value card
│   │   │   │   ├── ConfirmModal.vue           # Reusable confirmation dialog
│   │   │   │   └── PhotoUpload.vue            # File input with image preview
│   │   │   │
│   │   │   ├── Charts/
│   │   │   │   ├── BarChart.vue               # Wraps vue-chartjs BarChart
│   │   │   │   ├── LineChart.vue              # Wraps vue-chartjs LineChart
│   │   │   │   └── PieChart.vue               # Wraps vue-chartjs PieChart
│   │   │   │
│   │   │   ├── Tables/
│   │   │   │   ├── StandingsTable.vue         # Reusable standings, accepts props
│   │   │   │   └── RosterCard.vue             # Athlete row with photo + details
│   │   │   │
│   │   │   ├── Events/
│   │   │   │   ├── BracketTree.vue            # CSS flexbox bracket visualizer
│   │   │   │   ├── RoundRobinTable.vue        # Schedule grouped by round
│   │   │   │   ├── GameRow.vue                # Single game row with score/status
│   │   │   │   └── EventCard.vue             # Event summary card
│   │   │   │
│   │   │   └── Notifications/
│   │   │       └── NotificationBell.vue       # Bell icon, dropdown, unread badge
│   │   │
│   │   └── Pages/
│   │       ├── Auth/
│   │       │   ├── Login.vue                  # Email + password, role redirect
│   │       │   └── Register.vue               # Public registration form
│   │       │
│   │       ├── Profile/
│   │       │   └── Edit.vue                   # Shared profile edit, all roles
│   │       │
│   │       ├── Admin/
│   │       │   ├── Dashboard.vue              # Stats cards + 3 charts
│   │       │   ├── Athletes/
│   │       │   │   ├── Index.vue              # Paginated athlete list + filters
│   │       │   │   └── Show.vue               # Full profile + approve/reject
│   │       │   ├── Sports/
│   │       │   │   └── Index.vue              # Sports CRUD table
│   │       │   ├── Teams/
│   │       │   │   ├── Index.vue              # Team list with sport + coach
│   │       │   │   ├── Create.vue             # New team form
│   │       │   │   └── Edit.vue               # Edit team + roster management
│   │       │   ├── Events/
│   │       │   │   ├── Index.vue              # Events list with filters
│   │       │   │   ├── Create.vue             # New event form
│   │       │   │   ├── EnrollTeams.vue        # Team selection + generate button
│   │       │   │   └── Show.vue               # Bracket/schedule + score links
│   │       │   ├── Games/
│   │       │   │   └── ScoreEntry.vue         # Score input form per game
│   │       │   ├── Equipment/
│   │       │   │   ├── Index.vue              # Equipment list + filters
│   │       │   │   ├── Create.vue             # Add equipment form
│   │       │   │   └── Edit.vue               # Edit equipment form
│   │       │   ├── Reports/
│   │       │   │   └── Index.vue              # 3 report sections + export buttons
│   │       │   └── Announcements/
│   │       │       ├── Index.vue              # Announcements list
│   │       │       ├── Create.vue             # New announcement form
│   │       │       └── Edit.vue               # Edit announcement form
│   │       │
│   │       ├── Coach/
│   │       │   ├── Dashboard.vue              # Team summary + upcoming games
│   │       │   ├── Team/
│   │       │   │   └── Index.vue              # View assigned team roster
│   │       │   └── Games/
│   │       │       └── ScoreEntry.vue         # Score entry for coach's games
│   │       │
│   │       ├── Athlete/
│   │       │   ├── Dashboard.vue              # Upcoming games + standings
│   │       │   └── Profile.vue                # Own profile with status badge
│   │       │
│   │       ├── Shared/
│   │       │   └── Notifications/
│   │       │       └── Index.vue              # Full notifications list
│   │       │
│   │       └── Public/
│   │           ├── Home.vue                   # Hero + events + announcements
│   │           ├── Schedule.vue               # All games grouped by event
│   │           ├── Standings.vue              # Event selector + standings view
│   │           └── Teams/
│   │               ├── Index.vue              # Team grid per sport
│   │               └── Show.vue               # Team detail + public roster
│   │
│   └── views/
│       └── reports/                           # Blade views for DomPDF
│           ├── athletes.blade.php             # Athlete report PDF layout
│           ├── results.blade.php              # Game results PDF layout
│           └── equipment.blade.php            # Equipment inventory PDF layout
│
└── routes/
    └── web.php                                # All route groups defined here
```

---

## 5. Module Breakdown & Features

### Module 1 — Project Setup & Authentication
- Fresh Laravel 12 already installed — skip Laravel project creation
- Install and configure: Breeze (Inertia + Vue 3), Tailwind, shadcn/vue, dompdf, maatwebsite/excel, vue-chartjs
- Role system: `admin`, `coach`, `athlete` via `RoleMiddleware`
- Role-based route groups with middleware protection
- Four layouts using **top navbar + content area** design (no sidebar):
  AdminLayout, CoachLayout, AthleteLayout, PublicLayout
- Each layout has a top navbar with role-specific nav links, user name,
  notification bell (authenticated), and logout button
- Login with role-based redirect after authentication
- Registration defaults to `athlete` role — admin assigns other roles
- Shared profile edit page for all authenticated users
- Database seeders for test users across all roles

### Module 2 — Athlete Registration & Profiles
- Athlete registration form with photo upload
- Admin approval workflow: `pending → approved / rejected`
- Status tracking: Active, Inactive, Disqualified
- Admin list view with search and filter by sport/status
- Athlete views and edits own profile only
- Photo stored in `storage/app/public/athletes/`

### Module 3 — Team & Coach Management
- Sport category CRUD (Basketball, Volleyball, etc.)
- Team creation with sport and coach assignment
- Roster management: add/remove approved athletes
- Coach views assigned team and roster only
- Public team profile page (no sensitive data exposed)
- Many-to-many athlete-team relationship via `team_athletes` pivot

### Module 4 — Event & Schedule Management
- Event creation: name, sport, format, dates, venue
- Team enrollment before bracket generation
- `BracketService` — auto-generates Single Elimination matchups with BYE support
- `RoundRobinService` — auto-generates all unique matchups per round
- Visual bracket tree (Single Elim) and round table (Round Robin)
- Event status: Upcoming → Ongoing → Completed
- Public-facing event calendar and schedule

### Module 5 — Score Recording & Standings
- Final score submission form (Admin and Coach)
- Auto-determines winner from scores; null winner = draw
- `StandingsService::recalculate()` — recomputes all standings on every score save
- `StandingsService::advanceWinner()` — advances winner to next bracket round
- Standings columns: P, W, L, D, GF, GA, GD, Points
- Public standings board with top team highlighted

### Module 6 — Equipment Inventory
- Equipment CRUD: name, sport, quantity, condition, description
- Condition tracking: Good, Fair, Damaged
- Filter by sport and condition
- Admin-only access

### Module 7 — Reports & Analytics
- Admin dashboard: stats cards + bar/line/pie charts via Chart.js
- Athlete participation report — PDF + Excel export
- Game results report per event — PDF export
- Equipment inventory report — PDF export
- DomPDF Blade views with SLCB header, inline CSS styling

### Module 8 — Announcements & Notifications
- Admin CRUD for announcements visible to all roles and public
- Laravel database notifications triggered on: new schedule, score posted, announcement
- `NotificationBell.vue` — bell icon with unread count, polls every 30 seconds
- Mark single or all notifications as read
- Notifications link to relevant system page

### Module 9 — Public Dashboard
- No login required — uses `PublicLayout`
- Home: hero, active events, latest announcements, quick stats
- Schedule: all games grouped by event with scores if completed
- Standings: event selector + standings table or bracket view
- Teams: grid of all teams, click to view public roster
- No sensitive data (emails, contacts) exposed
