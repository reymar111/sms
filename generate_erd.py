#!/usr/bin/env python3
"""
SLCB Sports Management System - Entity Relationship Diagram Generator
Generates a PNG ERD from the actual database schema.
"""

import matplotlib
matplotlib.use('Agg')
import matplotlib.pyplot as plt
import matplotlib.patches as mpatches
from matplotlib.patches import FancyArrowPatch
import numpy as np

# ─── Schema Definition ────────────────────────────────────────────────────────

TABLES = {
    "users": {
        "columns": [
            ("id", "PK"),
            ("name", "VARCHAR(255)"),
            ("email", "VARCHAR UNIQUE"),
            ("password", "VARCHAR"),
            ("role", "ENUM(admin,coach)"),
            ("status", "ENUM(active,inactive)"),
            ("email_verified_at", "TIMESTAMP NULL"),
            ("remember_token", "VARCHAR NULL"),
            ("created_at / updated_at", "TIMESTAMPS"),
        ],
        "color": "#2563EB",  # blue - auth
    },
    "school_years": {
        "columns": [
            ("id", "PK"),
            ("name", "VARCHAR(20) UNIQUE"),
            ("start_year", "SMALLINT"),
            ("end_year", "SMALLINT"),
            ("is_active", "BOOLEAN"),
            ("created_at / updated_at", "TIMESTAMPS"),
        ],
        "color": "#7C3AED",  # purple - academic
    },
    "departments": {
        "columns": [
            ("id", "PK"),
            ("name", "VARCHAR(150) UNIQUE"),
            ("created_at / updated_at", "TIMESTAMPS"),
        ],
        "color": "#059669",  # green - org
    },
    "programs": {
        "columns": [
            ("id", "PK"),
            ("name", "VARCHAR(150)"),
            ("department_id", "FK → departments"),
            ("created_at / updated_at", "TIMESTAMPS"),
        ],
        "color": "#059669",
    },
    "sports": {
        "columns": [
            ("id", "PK"),
            ("name", "VARCHAR(100) UNIQUE"),
            ("description", "TEXT NULL"),
            ("max_athletes", "INT NULL"),
            ("created_at / updated_at", "TIMESTAMPS"),
        ],
        "color": "#D97706",  # amber - sports
    },
    "athletes": {
        "columns": [
            ("id", "PK"),
            ("name", "VARCHAR(255)"),
            ("photo", "VARCHAR NULL"),
            ("program_id", "FK → programs NULL"),
            ("year_level", "ENUM(1st–4th)"),
            ("school_year_id", "FK → school_years NULL"),
            ("created_at / updated_at", "TIMESTAMPS"),
        ],
        "color": "#DC2626",  # red - athletes
    },
    "athlete_sport": {
        "columns": [
            ("id", "PK"),
            ("athlete_id", "FK → athletes"),
            ("sport_id", "FK → sports"),
            ("created_at / updated_at", "TIMESTAMPS"),
            ("UNIQUE", "(athlete_id, sport_id)"),
        ],
        "color": "#9CA3AF",  # pivot - gray
    },
    "teams": {
        "columns": [
            ("id", "PK"),
            ("name", "VARCHAR(100)"),
            ("sport_id", "FK → sports"),
            ("coach_id", "FK → users NULL"),
            ("department_id", "FK → departments NULL"),
            ("description", "TEXT NULL"),
            ("school_year_id", "FK → school_years NULL"),
            ("created_at / updated_at", "TIMESTAMPS"),
        ],
        "color": "#D97706",
    },
    "team_athletes": {
        "columns": [
            ("id", "PK"),
            ("team_id", "FK → teams"),
            ("athlete_id", "FK → athletes"),
            ("created_at / updated_at", "TIMESTAMPS"),
            ("UNIQUE", "(team_id, athlete_id)"),
        ],
        "color": "#9CA3AF",  # pivot
    },
    "games": {
        "columns": [
            ("id", "PK"),
            ("name", "VARCHAR(150)"),
            ("sport_id", "FK → sports"),
            ("event_type", "VARCHAR"),
            ("status", "ENUM(upcoming,ongoing,completed)"),
            ("start_date", "DATETIME"),
            ("end_date", "DATETIME"),
            ("venue", "VARCHAR(150)"),
            ("created_by", "FK → users NULL"),
            ("winner_team_id", "FK → teams NULL"),
            ("winner_declared_at", "TIMESTAMP NULL"),
            ("school_year_id", "FK → school_years NULL"),
            ("created_at / updated_at", "TIMESTAMPS"),
        ],
        "color": "#0891B2",  # cyan - events
    },
    "matches": {
        "columns": [
            ("id", "PK"),
            ("game_id", "FK → games"),
            ("team_home_id", "FK → teams NULL"),
            ("team_away_id", "FK → teams NULL"),
            ("round", "INT NULL"),
            ("bracket", "ENUM(winners,losers,grand_final)"),
            ("match_number", "INT NULL"),
            ("scheduled_at", "DATETIME NULL"),
            ("venue", "VARCHAR(150) NULL"),
            ("status", "ENUM(scheduled,pending,completed,…)"),
            ("created_at / updated_at", "TIMESTAMPS"),
        ],
        "color": "#0891B2",
    },
    "match_results": {
        "columns": [
            ("id", "PK"),
            ("match_id", "FK → matches UNIQUE"),
            ("score_home", "TINYINT"),
            ("score_away", "TINYINT"),
            ("winner_team_id", "FK → teams NULL"),
            ("recorded_by", "FK → users NULL"),
            ("notes", "TEXT NULL"),
            ("created_at / updated_at", "TIMESTAMPS"),
        ],
        "color": "#0891B2",
    },
    "standings": {
        "columns": [
            ("id", "PK"),
            ("game_id", "FK → games"),
            ("team_id", "FK → teams"),
            ("played", "INT"),
            ("wins / losses / draws", "INT"),
            ("points", "INT"),
            ("goals_for / goals_against", "INT"),
            ("created_at / updated_at", "TIMESTAMPS"),
            ("UNIQUE", "(game_id, team_id)"),
        ],
        "color": "#0891B2",
    },
    "equipment": {
        "columns": [
            ("id", "PK"),
            ("name", "VARCHAR(100)"),
            ("sport_id", "FK → sports NULL"),
            ("quantity", "INT UNSIGNED"),
            ("condition", "ENUM(good,fair,damaged)"),
            ("description", "TEXT NULL"),
            ("school_year_id", "FK → school_years NULL"),
            ("created_at / updated_at", "TIMESTAMPS"),
        ],
        "color": "#6D28D9",  # violet - equipment
    },
    "announcements": {
        "columns": [
            ("id", "PK"),
            ("title", "VARCHAR(255)"),
            ("body", "LONGTEXT"),
            ("created_by", "FK → users NULL"),
            ("published_at", "TIMESTAMP NULL"),
            ("created_at / updated_at", "TIMESTAMPS"),
        ],
        "color": "#BE185D",  # pink - announcements
    },
    "notifications": {
        "columns": [
            ("id", "UUID PK"),
            ("type", "VARCHAR"),
            ("notifiable_type", "VARCHAR"),
            ("notifiable_id", "BIGINT"),
            ("data", "TEXT (JSON)"),
            ("read_at", "TIMESTAMP NULL"),
            ("created_at / updated_at", "TIMESTAMPS"),
        ],
        "color": "#BE185D",
    },
    "department_placements": {
        "columns": [
            ("id", "PK"),
            ("game_id", "FK → games"),
            ("department_id", "FK → departments"),
            ("placement", "TINYINT (1–4)"),
            ("points", "TINYINT"),
            ("school_year_id", "FK → school_years NULL"),
            ("created_at / updated_at", "TIMESTAMPS"),
            ("UNIQUE", "(game_id, department_id)"),
        ],
        "color": "#059669",
    },
    "coach_sport": {
        "columns": [
            ("id", "PK"),
            ("coach_id", "FK → users"),
            ("sport_id", "FK → sports"),
            ("created_at / updated_at", "TIMESTAMPS"),
            ("UNIQUE", "(coach_id, sport_id)"),
        ],
        "color": "#9CA3AF",
    },
    "coach_program": {
        "columns": [
            ("id", "PK"),
            ("coach_id", "FK → users"),
            ("program_id", "FK → programs"),
            ("created_at / updated_at", "TIMESTAMPS"),
            ("UNIQUE", "(coach_id, program_id)"),
        ],
        "color": "#9CA3AF",
    },
}

# ─── Layout positions (x, y) in data coordinates ─────────────────────────────
# Canvas: 0–100 wide, 0–80 tall

POSITIONS = {
    # Left column - Academic
    "school_years":         (1,  62),
    "departments":          (1,  44),
    "programs":             (1,  28),

    # Second column - People
    "users":                (19, 62),
    "athletes":             (19, 38),
    "coach_sport":          (19, 22),
    "coach_program":        (19, 10),

    # Third column - Sports & Teams
    "sports":               (38, 65),
    "athlete_sport":        (38, 50),
    "teams":                (38, 32),
    "team_athletes":        (38, 16),

    # Fourth column - Games
    "games":                (57, 60),
    "matches":              (57, 38),
    "match_results":        (57, 18),

    # Right column - Standings & More
    "standings":            (76, 54),
    "equipment":            (76, 37),
    "announcements":        (76, 20),
    "notifications":        (76, 6),
    "department_placements":(76, 68),
}

# ─── Relationships (FK connections) ───────────────────────────────────────────
# Format: (from_table, to_table, label, style)
# style: 'many-to-one', 'one-to-many', 'many-to-many'

RELATIONSHIPS = [
    ("programs",             "departments",   "department_id",  "many-to-one"),
    ("athletes",             "programs",      "program_id",     "many-to-one"),
    ("athletes",             "school_years",  "school_year_id", "many-to-one"),
    ("athlete_sport",        "athletes",      "athlete_id",     "many-to-one"),
    ("athlete_sport",        "sports",        "sport_id",       "many-to-one"),
    ("teams",                "sports",        "sport_id",       "many-to-one"),
    ("teams",                "users",         "coach_id",       "many-to-one"),
    ("teams",                "departments",   "department_id",  "many-to-one"),
    ("teams",                "school_years",  "school_year_id", "many-to-one"),
    ("team_athletes",        "teams",         "team_id",        "many-to-one"),
    ("team_athletes",        "athletes",      "athlete_id",     "many-to-one"),
    ("games",                "sports",        "sport_id",       "many-to-one"),
    ("games",                "users",         "created_by",     "many-to-one"),
    ("games",                "teams",         "winner_team_id", "many-to-one"),
    ("games",                "school_years",  "school_year_id", "many-to-one"),
    ("matches",              "games",         "game_id",        "many-to-one"),
    ("matches",              "teams",         "home/away",      "many-to-one"),
    ("match_results",        "matches",       "match_id",       "one-to-one"),
    ("match_results",        "teams",         "winner_team_id", "many-to-one"),
    ("match_results",        "users",         "recorded_by",    "many-to-one"),
    ("standings",            "games",         "game_id",        "many-to-one"),
    ("standings",            "teams",         "team_id",        "many-to-one"),
    ("equipment",            "sports",        "sport_id",       "many-to-one"),
    ("equipment",            "school_years",  "school_year_id", "many-to-one"),
    ("announcements",        "users",         "created_by",     "many-to-one"),
    ("department_placements","games",         "game_id",        "many-to-one"),
    ("department_placements","departments",   "department_id",  "many-to-one"),
    ("department_placements","school_years",  "school_year_id", "many-to-one"),
    ("coach_sport",          "users",         "coach_id",       "many-to-one"),
    ("coach_sport",          "sports",        "sport_id",       "many-to-one"),
    ("coach_program",        "users",         "coach_id",       "many-to-one"),
    ("coach_program",        "programs",      "program_id",     "many-to-one"),
]

# ─── Drawing helpers ───────────────────────────────────────────────────────────

TABLE_WIDTH  = 17.5
ROW_HEIGHT   = 1.05
HEADER_H     = 1.4
FONT_SIZE_H  = 7.5
FONT_SIZE_R  = 5.8

def table_height(table_name):
    return HEADER_H + len(TABLES[table_name]["columns"]) * ROW_HEIGHT + 0.3

def table_bbox(name):
    x, y = POSITIONS[name]
    h = table_height(name)
    return x, y, TABLE_WIDTH, h   # left, top, width, height

def table_center(name):
    x, y, w, h = table_bbox(name)
    return x + w / 2, y - h / 2

def draw_table(ax, name):
    x, y, w, h = table_bbox(name)
    color = TABLES[name]["color"]
    columns = TABLES[name]["columns"]

    # Shadow
    shadow = mpatches.FancyBboxPatch(
        (x + 0.15, y - h - 0.15), w, h,
        boxstyle="round,pad=0.1",
        linewidth=0,
        facecolor="#00000022",
        zorder=1,
    )
    ax.add_patch(shadow)

    # Background
    bg = mpatches.FancyBboxPatch(
        (x, y - h), w, h,
        boxstyle="round,pad=0.1",
        linewidth=1.2,
        edgecolor=color,
        facecolor="white",
        zorder=2,
    )
    ax.add_patch(bg)

    # Header
    hdr = mpatches.FancyBboxPatch(
        (x, y - HEADER_H), w, HEADER_H,
        boxstyle="round,pad=0.1",
        linewidth=0,
        facecolor=color,
        zorder=3,
    )
    ax.add_patch(hdr)

    ax.text(
        x + w / 2, y - HEADER_H / 2,
        name.upper(),
        ha="center", va="center",
        fontsize=FONT_SIZE_H, fontweight="bold",
        color="white", zorder=4,
        fontfamily="monospace",
    )

    # Divider line
    ax.plot([x, x + w], [y - HEADER_H, y - HEADER_H], color=color, lw=0.8, zorder=4)

    # Rows
    for i, (col_name, col_type) in enumerate(columns):
        row_y = y - HEADER_H - (i + 0.5) * ROW_HEIGHT
        bg_color = "#F8FAFC" if i % 2 == 0 else "white"

        row_bg = mpatches.Rectangle(
            (x + 0.1, row_y - ROW_HEIGHT / 2), w - 0.2, ROW_HEIGHT,
            facecolor=bg_color, edgecolor="none", zorder=2.5,
        )
        ax.add_patch(row_bg)

        # PK / FK indicator
        indicator = ""
        is_pk = col_type.startswith("PK")
        is_fk = "FK" in col_type
        is_uniq = col_name == "UNIQUE"

        if is_pk:
            indicator = "PK"
            col_color = "#1D4ED8"
            weight = "bold"
        elif is_fk:
            indicator = "FK"
            col_color = "#6B7280"
            weight = "normal"
        elif is_uniq:
            indicator = "UQ"
            col_color = "#9CA3AF"
            weight = "normal"
        else:
            indicator = "  "
            col_color = "#374151"
            weight = "normal"

        ax.text(
            x + 0.5, row_y,
            f"{indicator} {col_name}",
            ha="left", va="center",
            fontsize=FONT_SIZE_R, color=col_color,
            fontweight=weight, zorder=4,
        )
        ax.text(
            x + w - 0.3, row_y,
            col_type,
            ha="right", va="center",
            fontsize=FONT_SIZE_R - 0.5, color="#9CA3AF",
            style="italic", zorder=4,
        )

        # Row separator
        if i < len(columns) - 1:
            ax.plot(
                [x + 0.3, x + w - 0.3],
                [row_y - ROW_HEIGHT / 2, row_y - ROW_HEIGHT / 2],
                color="#E5E7EB", lw=0.4, zorder=3,
            )


def edge_point(name, direction="right"):
    x, y, w, h = table_bbox(name)
    cx = x + w / 2
    cy = y - h / 2
    if direction == "right":
        return x + w, cy
    elif direction == "left":
        return x, cy
    elif direction == "top":
        return cx, y
    elif direction == "bottom":
        return cx, y - h


def draw_relationship(ax, from_t, to_t):
    fx, fy, fw, fh = table_bbox(from_t)
    tx, ty, tw, th = table_bbox(to_t)

    # Choose connection sides
    fc_x = fx + fw / 2
    fc_y = fy - fh / 2
    tc_x = tx + tw / 2
    tc_y = ty - th / 2

    # Determine which sides to connect from/to
    if fc_x < tc_x - fw * 0.4:
        p1 = (fx + fw, fc_y)
        p2 = (tx,      tc_y)
    elif fc_x > tc_x + fw * 0.4:
        p1 = (fx,      fc_y)
        p2 = (tx + tw, tc_y)
    elif fc_y > tc_y + fh * 0.3:
        p1 = (fc_x, fy - fh)
        p2 = (tc_x, ty)
    else:
        p1 = (fc_x, fy)
        p2 = (tc_x, ty - th)

    ax.annotate(
        "",
        xy=p2, xytext=p1,
        arrowprops=dict(
            arrowstyle="-|>",
            color="#94A3B8",
            lw=0.8,
            connectionstyle="arc3,rad=0.05",
        ),
        zorder=1,
    )


# ─── Main ──────────────────────────────────────────────────────────────────────

def main():
    fig_w, fig_h = 110, 90
    fig, ax = plt.subplots(figsize=(fig_w / 8, fig_h / 8), dpi=200)
    ax.set_xlim(0, fig_w)
    ax.set_ylim(-fig_h + 10, 10)
    ax.axis("off")
    fig.patch.set_facecolor("#F1F5F9")
    ax.set_facecolor("#F1F5F9")

    # Title
    ax.text(
        fig_w / 2, 8,
        "SLCB Sports Management System — Entity Relationship Diagram",
        ha="center", va="center",
        fontsize=11, fontweight="bold", color="#1E293B",
    )
    ax.text(
        fig_w / 2, 5.5,
        "Database Schema · Laravel 12 + MySQL 8",
        ha="center", va="center",
        fontsize=7, color="#64748B",
    )

    # Draw relationships first (under tables)
    for from_t, to_t, label, style in RELATIONSHIPS:
        if from_t in POSITIONS and to_t in POSITIONS:
            draw_relationship(ax, from_t, to_t)

    # Draw tables
    for name in TABLES:
        if name in POSITIONS:
            draw_table(ax, name)

    # ─── Legend ───────────────────────────────────────────────────────────────
    legend_items = [
        (mpatches.Patch(color="#2563EB"), "Authentication (users)"),
        (mpatches.Patch(color="#7C3AED"), "Academic Year"),
        (mpatches.Patch(color="#059669"), "Academic Structure"),
        (mpatches.Patch(color="#D97706"), "Sports & Teams"),
        (mpatches.Patch(color="#DC2626"), "Athletes"),
        (mpatches.Patch(color="#0891B2"), "Games & Matches"),
        (mpatches.Patch(color="#6D28D9"), "Equipment"),
        (mpatches.Patch(color="#BE185D"), "Announcements & Notifications"),
        (mpatches.Patch(color="#9CA3AF"), "Pivot / Junction Tables"),
    ]
    handles = [h for h, _ in legend_items]
    labels  = [l for _, l in legend_items]
    ax.legend(
        handles, labels,
        loc="lower left",
        bbox_to_anchor=(0.0, 0.0),
        fontsize=5.5,
        ncol=3,
        framealpha=0.9,
        edgecolor="#CBD5E1",
        facecolor="white",
    )

    plt.tight_layout(pad=0.5)
    output_path = "/Users/reymarpanoy/Documents/Sites/sms/public/erd.png"
    plt.savefig(output_path, dpi=200, bbox_inches="tight", facecolor=fig.get_facecolor())
    plt.close()
    print(f"ERD saved to: {output_path}")


if __name__ == "__main__":
    main()
