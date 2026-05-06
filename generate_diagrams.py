#!/usr/bin/env python3
"""
SLCB Sports Management System
Menu Diagrams & Wireframes Generator — Black & White, No Captions
Sidebar layout style — every element contained within its group box.
"""

import matplotlib
matplotlib.use('Agg')
import matplotlib.pyplot as plt
from matplotlib.patches import FancyBboxPatch, Circle
import os

OUTPUT_DIR = "/Users/reymarpanoy/Documents/Sites/sms/public/diagrams"
os.makedirs(OUTPUT_DIR, exist_ok=True)

BLACK  = "#000000"
DKGRAY = "#333333"
MDGRAY = "#666666"
LTGRAY = "#AAAAAA"
WHITE  = "#FFFFFF"

# ── Primitives ────────────────────────────────────────────────────────────────

def box(ax, x, y, w, h, fc=WHITE, ec=BLACK, lw=1.0, radius=0.04, zorder=2):
    """Rounded rectangle. `radius` is BOTH the corner radius AND the visual
    padding that FancyBboxPatch adds OUTSIDE the given (x,y,w,h) rect.
    Keep small (0.04) so boxes don't visually bleed into neighboring text."""
    ax.add_patch(FancyBboxPatch(
        (x, y), w, h,
        boxstyle=f"round,pad={radius}",
        facecolor=fc, edgecolor=ec, linewidth=lw,
        zorder=zorder, clip_on=False,
    ))

def sq(ax, x, y, w, h, fc=WHITE, ec=BLACK, lw=1.0, zorder=2):
    """Pure rectangle (no rounded corners)."""
    from matplotlib.patches import Rectangle
    ax.add_patch(Rectangle(
        (x, y), w, h,
        facecolor=fc, edgecolor=ec, linewidth=lw,
        zorder=zorder, clip_on=False,
    ))

def txt(ax, x, y, s, size=8, weight="normal", color=BLACK,
        ha="center", va="center", z=4):
    ax.text(x, y, s, fontsize=size, fontweight=weight, color=color,
            ha=ha, va=va, zorder=z, fontfamily="monospace", clip_on=False)

def hln(ax, x1, x2, y, lw=0.9, color=BLACK):
    ax.plot([x1, x2], [y, y], color=color, lw=lw, zorder=3)

def vln(ax, x, y1, y2, lw=0.9, color=BLACK):
    ax.plot([x, x], [y1, y2], color=color, lw=lw, zorder=3)

def x_placeholder(ax, x, y, w, h, lw=0.7):
    """Diagonal-cross placeholder (used for empty data regions)."""
    pad = 0.05
    ax.plot([x + pad, x + w - pad], [y + pad, y + h - pad],
            color=BLACK, lw=lw, zorder=3)
    ax.plot([x + pad, x + w - pad], [y + h - pad, y + pad],
            color=BLACK, lw=lw, zorder=3)


# ══════════════════════════════════════════════════════════════════════════════
# MENU DIAGRAMS  (unchanged — already clean)
# ══════════════════════════════════════════════════════════════════════════════

def menu_diagram(role_label, items, filename):
    FW, FH = 15, 11
    fig, ax = plt.subplots(figsize=(FW, FH), dpi=150)
    ax.set_xlim(0, FW); ax.set_ylim(0, FH); ax.axis("off")
    fig.patch.set_facecolor(WHITE)

    RBX, RBY = 5.5, 9.8
    RBW, RBH = 4.0, 0.85
    box(ax, RBX, RBY, RBW, RBH, fc=BLACK, ec=BLACK, lw=0, radius=0.2, zorder=3)
    txt(ax, RBX + RBW / 2, RBY + RBH / 2, role_label,
        size=12, weight="bold", color=WHITE, z=5)

    n         = len(items)
    STEM_X    = RBX + RBW / 2
    BRKT_X    = 1.2
    COL1_X    = BRKT_X + 0.15
    COL1_W    = 3.2
    COL2_X    = COL1_X + COL1_W + 0.6
    COL2_W    = FW - COL2_X - 0.5
    BOX_H     = 0.48

    AVAIL_Y   = RBY - 0.6
    BOTTOM_Y  = 0.5
    row_h     = (AVAIL_Y - BOTTOM_Y - BOX_H) / max(n - 1, 1)
    row_h     = min(row_h, 1.0)

    START_Y   = AVAIL_Y - BOX_H / 2
    END_Y     = START_Y - (n - 1) * row_h

    vln(ax, STEM_X, RBY, START_Y + BOX_H / 2, lw=1.2)
    vln(ax, BRKT_X, START_Y, END_Y, lw=1.2)

    for i, (item_label, sub_actions) in enumerate(items):
        cy = START_Y - i * row_h
        by = cy - BOX_H / 2
        hln(ax, BRKT_X, COL1_X, cy, lw=1.0)
        box(ax, COL1_X, by, COL1_W, BOX_H, lw=1.0, radius=0.12)
        txt(ax, COL1_X + COL1_W / 2, cy, item_label, size=8.5, weight="bold")
        if sub_actions:
            ax.annotate("", xy=(COL2_X, cy), xytext=(COL1_X + COL1_W, cy),
                        arrowprops=dict(arrowstyle="-|>", color=BLACK, lw=0.9),
                        zorder=2)
            box(ax, COL2_X, by, COL2_W, BOX_H, lw=0.7, radius=0.12)
            txt(ax, COL2_X + COL2_W / 2, cy,
                ",   ".join(sub_actions), size=7.5, color=DKGRAY)

    plt.tight_layout(pad=0.3)
    out = os.path.join(OUTPUT_DIR, filename)
    plt.savefig(out, dpi=150, bbox_inches="tight", facecolor=WHITE)
    plt.close()
    print(f"Saved: {out}")


def generate_admin_menu():
    menu_diagram("ADMIN", [
        ("Log In",        ["Authenticate as Admin"]),
        ("Dashboard",     ["View Stats", "Charts", "Quick Links"]),
        ("Athletes",      ["Register", "Approve", "Reject", "View Profile"]),
        ("Departments",   ["Add", "Edit", "Delete"]),
        ("Programs",      ["Add", "Edit", "Delete"]),
        ("Sports",        ["Add", "Edit", "Delete"]),
        ("Teams",         ["Create", "Assign Coach", "Manage Roster"]),
        ("Events",        ["Create", "Enroll Teams", "Generate Schedule"]),
        ("Games",         ["View", "Enter Score", "View Results"]),
        ("Equipment",     ["Add", "Edit", "View Inventory"]),
        ("Announcements", ["Post", "Edit", "Delete"]),
        ("Reports",       ["View", "Export PDF", "Export Excel"]),
        ("Settings",      ["Manage Users", "Create / Edit / Delete"]),
        ("Log Out",       []),
    ], "admin_menu_diagram.png")


def generate_coach_menu():
    menu_diagram("COACH", [
        ("Log In",       ["Authenticate as Coach"]),
        ("Dashboard",    ["View Stats", "Upcoming Games"]),
        ("My Team",      ["View Roster", "Athlete Details"]),
        ("Schedule",     ["View Games", "View Scores"]),
        ("Score Entry",  ["Record Score", "Confirm Result"]),
        ("Standings",    ["View Rankings", "View Bracket"]),
        ("Notifications",["View Alerts", "Mark as Read"]),
        ("Profile",      ["Edit Name", "Change Password"]),
        ("Log Out",      []),
    ], "coach_menu_diagram.png")


def generate_public_menu():
    menu_diagram("PUBLIC USER", [
        ("Home",      ["View Announcements", "Ongoing Events", "Stats"]),
        ("Schedule",  ["View Games", "Filter by Event", "View Scores"]),
        ("Standings", ["Select Event", "View Rankings", "View Bracket"]),
        ("Teams",     ["Browse Teams", "View Roster"]),
        ("Login",     ["Redirect to Admin / Coach Login"]),
    ], "public_menu_diagram.png")


# ══════════════════════════════════════════════════════════════════════════════
# WIREFRAMES  (sidebar layout — matches reference style)
# ══════════════════════════════════════════════════════════════════════════════

W, H     = 17, 10          # canvas
OUTER_PAD = 0.15           # page border padding
SB_W      = 2.8            # sidebar width
CONTENT_X = SB_W + 0.35    # content area left edge
CONTENT_R = W - 0.35       # content area right edge
CONTENT_W = CONTENT_R - CONTENT_X


def page_frame():
    fig, ax = plt.subplots(figsize=(W, H), dpi=150)
    ax.set_xlim(0, W); ax.set_ylim(0, H); ax.axis("off")
    fig.patch.set_facecolor(WHITE)
    # Outer page border
    box(ax, OUTER_PAD, OUTER_PAD, W - 2 * OUTER_PAD, H - 2 * OUTER_PAD,
        fc=WHITE, ec=LTGRAY, lw=1.2, radius=0.08, zorder=1)
    # Sidebar separator
    vln(ax, SB_W, OUTER_PAD, H - OUTER_PAD, lw=1.2)
    return fig, ax


def draw_sidebar(ax, sys_name, nav_items, bottom_items):
    cx = SB_W / 2

    # Logo circle
    logo_cy = H - 1.2
    ax.add_patch(Circle((cx, logo_cy), 0.45,
                         fc=WHITE, ec=BLACK, lw=1.0, zorder=2))
    txt(ax, cx, logo_cy, "LOGO", size=6.5)

    # System name
    txt(ax, cx, logo_cy - 0.85, sys_name,
        size=9, weight="bold")

    # Top nav buttons
    BTN_W = 2.2
    BTN_H = 0.42
    BTN_G = 0.14
    top_y = logo_cy - 1.5
    for i, (lbl, active) in enumerate(nav_items):
        by = top_y - i * (BTN_H + BTN_G) - BTN_H
        fc = BLACK if active else WHITE
        tc = WHITE if active else BLACK
        box(ax, cx - BTN_W / 2, by, BTN_W, BTN_H,
            fc=fc, ec=BLACK, lw=0.8, radius=0.1)
        txt(ax, cx, by + BTN_H / 2, lbl, size=7.5, color=tc)

    # Bottom buttons stacked up from bottom
    bot_y0 = 0.55
    for i, lbl in enumerate(bottom_items):
        by = bot_y0 + i * (BTN_H + BTN_G)
        box(ax, cx - BTN_W / 2, by, BTN_W, BTN_H,
            fc=WHITE, ec=BLACK, lw=0.8, radius=0.1)
        txt(ax, cx, by + BTN_H / 2, lbl, size=7.5)


def section_card(ax, x, y_top, w, h, title=None):
    """Outlined card with optional uppercase title + divider."""
    box(ax, x, y_top - h, w, h, fc=WHITE, ec=BLACK, lw=1.0, radius=0.12)
    if title:
        txt(ax, x + 0.3, y_top - 0.3, title,
            size=8, weight="bold", ha="left")
        hln(ax, x + 0.25, x + w - 0.25, y_top - 0.5, lw=0.6)
        return y_top - 0.6   # inner content top
    return y_top - 0.15


def page_title(ax, title, y):
    txt(ax, CONTENT_X + 0.1, y, title,
        size=13, weight="bold", ha="left")
    hln(ax, CONTENT_X + 0.1, CONTENT_R - 0.1, y - 0.35, lw=1.0)


# ── Wireframe 1: Admin Dashboard ──────────────────────────────────────────────
def generate_admin_dashboard_wireframe():
    fig, ax = page_frame()
    draw_sidebar(ax, "SLCB SPORTS", [
        ("Dashboard", True), ("Events",   False),
        ("Athletes",  False), ("Teams",   False),
        ("Equipment", False), ("Reports", False),
        ("Settings",  False),
    ], ["Logout"])

    # Title
    title_y = H - 0.7
    page_title(ax, "Dashboard", title_y)

    # Layout math — ensure everything fits with explicit gaps
    TOP       = title_y - 0.55
    GAP       = 0.25
    STATS_H   = 1.5
    CHARTS_H  = 3.3
    QL_H      = 1.0
    BOTTOM    = OUTER_PAD + 0.25

    assert STATS_H + CHARTS_H + QL_H + 2 * GAP + (TOP - BOTTOM - (STATS_H + CHARTS_H + QL_H + 2 * GAP)) <= TOP - BOTTOM

    # ── STATS CARD ─────────────────────────────────────────────────────────
    stats_inner_top = section_card(ax, CONTENT_X, TOP, CONTENT_W, STATS_H,
                                    title="OVERVIEW STATS")
    stats_inner_bot = TOP - STATS_H + 0.15
    # 4 stat cards inside the container, fully contained
    PAD = 0.3
    inner_left  = CONTENT_X + PAD
    inner_right = CONTENT_X + CONTENT_W - PAD
    inner_w     = inner_right - inner_left
    card_gap    = 0.2
    card_w      = (inner_w - 3 * card_gap) / 4
    card_h      = stats_inner_top - stats_inner_bot
    for i, (val, lbl) in enumerate([("128", "Total Athletes"),
                                      ("12",  "Total Teams"),
                                      ("4",   "Active Events"),
                                      ("36",  "Games Played")]):
        sx = inner_left + i * (card_w + card_gap)
        sy = stats_inner_bot
        box(ax, sx, sy, card_w, card_h, fc=WHITE, ec=BLACK, lw=0.6, radius=0.1)
        txt(ax, sx + card_w / 2, sy + card_h * 0.65, val,
            size=16, weight="bold")
        txt(ax, sx + card_w / 2, sy + card_h * 0.25, lbl,
            size=7, color=MDGRAY)

    # ── CHARTS CARD ────────────────────────────────────────────────────────
    charts_top = TOP - STATS_H - GAP
    charts_inner_top = section_card(ax, CONTENT_X, charts_top, CONTENT_W,
                                     CHARTS_H, title="DASHBOARD CHARTS")
    charts_inner_bot = charts_top - CHARTS_H + 0.25
    chart_gap = 0.2
    chart_w = (inner_w - 2 * chart_gap) / 3
    chart_h = charts_inner_top - charts_inner_bot
    for i, lbl in enumerate(["Athletes per Sport",
                              "Events per Month",
                              "Games by Status"]):
        cxx = inner_left + i * (chart_w + chart_gap)
        cyy = charts_inner_bot
        box(ax, cxx, cyy, chart_w, chart_h,
            fc=WHITE, ec=BLACK, lw=0.7, radius=0.08)
        txt(ax, cxx + chart_w / 2, cyy + chart_h - 0.25, lbl,
            size=7, weight="bold")
        hln(ax, cxx + 0.15, cxx + chart_w - 0.15,
            cyy + chart_h - 0.45, lw=0.4)
        x_placeholder(ax, cxx + 0.25, cyy + 0.25,
                      chart_w - 0.5, chart_h - 0.75)

    # ── QUICK LINKS CARD ───────────────────────────────────────────────────
    ql_top = charts_top - CHARTS_H - GAP
    ql_inner_top = section_card(ax, CONTENT_X, ql_top, CONTENT_W, QL_H,
                                 title="QUICK LINKS")
    ql_inner_bot = ql_top - QL_H + 0.2
    btn_gap = 0.2
    btn_w = (inner_w - 3 * btn_gap) / 4
    btn_h = ql_inner_top - ql_inner_bot - 0.1
    for i, lbl in enumerate(["Manage Athletes", "View Events",
                              "Equipment", "Reports"]):
        bx = inner_left + i * (btn_w + btn_gap)
        by = ql_inner_bot
        box(ax, bx, by, btn_w, btn_h,
            fc=WHITE, ec=BLACK, lw=0.8, radius=0.1)
        txt(ax, bx + btn_w / 2, by + btn_h / 2, lbl, size=7.5)

    _save("wireframe_admin_dashboard.png")


# ── Wireframe 2: Admin Athletes Index ─────────────────────────────────────────
def generate_admin_athletes_wireframe():
    fig, ax = page_frame()
    draw_sidebar(ax, "SLCB SPORTS", [
        ("Dashboard", False), ("Events",   False),
        ("Athletes",  True),  ("Teams",    False),
        ("Equipment", False), ("Reports",  False),
        ("Settings",  False),
    ], ["Logout"])

    # Title + + Register button on same row (no overlap)
    title_y = H - 0.7
    txt(ax, CONTENT_X + 0.1, title_y, "Athletes",
        size=13, weight="bold", ha="left")
    BTN_W, BTN_H = 2.2, 0.4
    bx_r = CONTENT_R - 0.1 - BTN_W
    by_r = title_y - BTN_H / 2
    box(ax, bx_r, by_r, BTN_W, BTN_H,
        fc=BLACK, ec=BLACK, lw=0, radius=0.1)
    txt(ax, bx_r + BTN_W / 2, by_r + BTN_H / 2,
        "+ Register Athlete", size=7.5, color=WHITE)
    hln(ax, CONTENT_X + 0.1, CONTENT_R - 0.1, title_y - 0.35, lw=1.0)

    GAP = 0.25
    TOP = title_y - 0.55
    FILTER_H = 2.3
    BOTTOM   = OUTER_PAD + 0.25

    # ── FILTERS CARD ───────────────────────────────────────────────────────
    f_inner_top = section_card(ax, CONTENT_X, TOP, CONTENT_W, FILTER_H,
                                title="FILTERS")
    PAD = 0.3
    inner_left = CONTENT_X + PAD
    inner_w    = CONTENT_W - 2 * PAD

    # 3 filter fields in a row (labels + dropdown)
    field_gap = 0.25
    field_w = (inner_w - 2 * field_gap) / 3
    field_h = 0.4
    labels = ["FILTER BY SPORT", "FILTER BY STATUS", "FILTER BY PROGRAM"]
    placeholders = ["All Sports   v", "All Statuses   v", "All Programs   v"]
    # field labels row
    label_y = f_inner_top - 0.15
    for i, lb in enumerate(labels):
        fx = inner_left + i * (field_w + field_gap)
        txt(ax, fx, label_y, lb,
            size=6.5, weight="bold", color=DKGRAY, ha="left")
    # dropdown row (generous gap below labels so box top doesn't kiss text)
    drop_y = f_inner_top - 0.8
    for i, ph in enumerate(placeholders):
        fx = inner_left + i * (field_w + field_gap)
        box(ax, fx, drop_y, field_w, field_h,
            fc=WHITE, ec=BLACK, lw=0.7)
        txt(ax, fx + 0.15, drop_y + field_h / 2, ph,
            size=7, color=DKGRAY, ha="left")

    # Full-width search field
    sy = drop_y - 0.7
    box(ax, inner_left, sy, inner_w, 0.4,
        fc=WHITE, ec=BLACK, lw=0.7)
    txt(ax, inner_left + 0.15, sy + 0.2, "Search athletes by name...",
        size=7, color=LTGRAY, ha="left")

    # ── ATHLETES TABLE CARD ────────────────────────────────────────────────
    tbl_top = TOP - FILTER_H - GAP
    tbl_h = tbl_top - BOTTOM
    tbl_inner_top = section_card(ax, CONTENT_X, tbl_top, CONTENT_W, tbl_h,
                                  title="ATHLETES DIRECTORY")
    tbl_inner_bot = BOTTOM + 0.15
    x_placeholder(ax,
                  inner_left, tbl_inner_bot + 0.1,
                  inner_w, tbl_inner_top - tbl_inner_bot - 0.2)

    _save("wireframe_admin_athletes.png")


# ── Wireframe 3: Score Entry ───────────────────────────────────────────────────
def generate_score_entry_wireframe():
    fig, ax = page_frame()
    draw_sidebar(ax, "SLCB SPORTS", [
        ("Dashboard", False), ("Events",   True),
        ("Athletes",  False), ("Teams",    False),
        ("Equipment", False), ("Reports",  False),
        ("Settings",  False),
    ], ["Logout"])

    title_y = H - 0.7
    page_title(ax, "Score Entry", title_y)
    # Breadcrumb just below title
    txt(ax, CONTENT_X + 0.1, title_y - 0.6,
        "Events  /  SLCB Cup 2025  /  Quarter Final  /  Score Entry",
        size=7, color=MDGRAY, ha="left")

    TOP = title_y - 0.85
    GAP = 0.22
    INFO_H  = 1.25
    INPUT_H = 3.0
    NOTES_H = 0.9
    BTN_H   = 0.55
    BOTTOM  = OUTER_PAD + 0.25

    PAD = 0.3
    inner_left  = CONTENT_X + PAD
    inner_right = CONTENT_X + CONTENT_W - PAD
    inner_w     = inner_right - inner_left

    # ── GAME INFO CARD ─────────────────────────────────────────────────────
    info_inner_top = section_card(ax, CONTENT_X, TOP, CONTENT_W, INFO_H,
                                   title="GAME INFORMATION")
    info_inner_bot = TOP - INFO_H + 0.15
    # Three info columns
    cols = [("Event",    "SLCB Cup 2025"),
            ("Round",    "Quarter Final — Round 2"),
            ("Schedule", "Apr 25, 2025 — Gymnasium")]
    col_gap = 0.2
    col_w = (inner_w - 2 * col_gap) / 3
    for i, (lb, val) in enumerate(cols):
        cxx = inner_left + i * (col_w + col_gap)
        cy_top = info_inner_top - 0.1
        txt(ax, cxx, cy_top - 0.2, lb,
            size=6.5, weight="bold", color=DKGRAY, ha="left")
        txt(ax, cxx, cy_top - 0.5, val,
            size=8, color=BLACK, ha="left")

    # ── SCORE INPUT CARD ───────────────────────────────────────────────────
    input_top = TOP - INFO_H - GAP
    input_inner_top = section_card(ax, CONTENT_X, input_top, CONTENT_W,
                                    INPUT_H, title="ENTER FINAL SCORES")
    input_inner_bot = input_top - INPUT_H + 0.2

    # Two team panels inside, centered, with VS between
    PANEL_W   = 4.5
    PANEL_GAP = 1.2   # reserved for VS label
    total_panels_w = 2 * PANEL_W + PANEL_GAP
    panels_left = inner_left + (inner_w - total_panels_w) / 2
    panel_h = input_inner_top - input_inner_bot - 0.2
    panel_y = input_inner_bot + 0.1

    for idx, (tx, team) in enumerate([
        (panels_left, "Blue Eagles  (Home)"),
        (panels_left + PANEL_W + PANEL_GAP, "Red Lions  (Away)"),
    ]):
        box(ax, tx, panel_y, PANEL_W, panel_h,
            fc=WHITE, ec=BLACK, lw=0.8, radius=0.12)
        txt(ax, tx + PANEL_W / 2, panel_y + panel_h - 0.25, team,
            size=8, weight="bold")
        hln(ax, tx + 0.2, tx + PANEL_W - 0.2,
            panel_y + panel_h - 0.45, lw=0.4)
        # Score input
        SB_W2 = 1.6
        SB_H2 = panel_h - 1.0
        SB_X = tx + (PANEL_W - SB_W2) / 2
        SB_Y = panel_y + 0.25
        box(ax, SB_X, SB_Y, SB_W2, SB_H2,
            fc=WHITE, ec=BLACK, lw=1.3, radius=0.1)
        txt(ax, SB_X + SB_W2 / 2, SB_Y + SB_H2 / 2, "3",
            size=28, weight="bold")

    # VS label between panels
    vs_x = panels_left + PANEL_W + PANEL_GAP / 2
    vs_y = panel_y + panel_h / 2
    txt(ax, vs_x, vs_y, "VS", size=14, weight="bold", color=DKGRAY)

    # ── NOTES CARD ─────────────────────────────────────────────────────────
    notes_top = input_top - INPUT_H - GAP
    notes_inner_top = section_card(ax, CONTENT_X, notes_top, CONTENT_W,
                                    NOTES_H, title="NOTES (OPTIONAL)")
    notes_inner_bot = notes_top - NOTES_H + 0.15
    box(ax, inner_left, notes_inner_bot + 0.05,
        inner_w, notes_inner_top - notes_inner_bot - 0.1,
        fc=WHITE, ec=BLACK, lw=0.6, radius=0.08)
    txt(ax, inner_left + 0.2,
        notes_inner_bot + (notes_inner_top - notes_inner_bot) / 2,
        "e.g.  Extra time was played...",
        size=7, color=LTGRAY, ha="left")

    # ── BUTTONS ROW (bottom) ───────────────────────────────────────────────
    btn_y_top = notes_top - NOTES_H - GAP
    BW = 2.6
    bx_cancel = inner_right - BW * 2 - 0.2
    bx_submit = inner_right - BW
    box(ax, bx_cancel, btn_y_top - BTN_H, BW, BTN_H,
        fc=WHITE, ec=BLACK, lw=1.0, radius=0.12)
    txt(ax, bx_cancel + BW / 2, btn_y_top - BTN_H / 2, "Cancel",
        size=8, weight="bold")
    box(ax, bx_submit, btn_y_top - BTN_H, BW, BTN_H,
        fc=BLACK, ec=BLACK, lw=0, radius=0.12)
    txt(ax, bx_submit + BW / 2, btn_y_top - BTN_H / 2, "Submit Score",
        size=8, weight="bold", color=WHITE)

    _save("wireframe_score_entry.png")


# ── Wireframe 4: Coach Dashboard ──────────────────────────────────────────────
def generate_coach_dashboard_wireframe():
    fig, ax = page_frame()
    draw_sidebar(ax, "SLCB SPORTS", [
        ("Dashboard",   True),  ("My Team",    False),
        ("Schedule",    False), ("Score Entry",False),
        ("Standings",   False),
    ], ["Logout"])

    title_y = H - 0.7
    page_title(ax, "Coach Dashboard", title_y)
    txt(ax, CONTENT_X + 0.1, title_y - 0.6,
        "Welcome back, Coach Juan.",
        size=8, color=MDGRAY, ha="left")

    TOP = title_y - 0.85
    GAP = 0.25
    STATS_H = 1.5
    BOTTOM  = OUTER_PAD + 0.25

    PAD = 0.3
    inner_left = CONTENT_X + PAD
    inner_w    = CONTENT_W - 2 * PAD

    # ── STATS CARD ─────────────────────────────────────────────────────────
    stats_inner_top = section_card(ax, CONTENT_X, TOP, CONTENT_W, STATS_H,
                                    title="TEAM OVERVIEW")
    stats_inner_bot = TOP - STATS_H + 0.15
    card_gap = 0.2
    card_w = (inner_w - 3 * card_gap) / 4
    card_h = stats_inner_top - stats_inner_bot
    cards = [("Blue Eagles", "My Team"),
             ("12",          "Roster Size"),
             ("3",           "Upcoming Games"),
             ("2",           "Score Pending")]
    for i, (val, lbl) in enumerate(cards):
        sx = inner_left + i * (card_w + card_gap)
        sy = stats_inner_bot
        box(ax, sx, sy, card_w, card_h,
            fc=WHITE, ec=BLACK, lw=0.6, radius=0.1)
        txt(ax, sx + card_w / 2, sy + card_h * 0.65, val,
            size=13, weight="bold")
        txt(ax, sx + card_w / 2, sy + card_h * 0.25, lbl,
            size=7, color=MDGRAY)

    # ── UPCOMING GAMES TABLE CARD ──────────────────────────────────────────
    games_top = TOP - STATS_H - GAP
    games_h   = games_top - BOTTOM
    games_inner_top = section_card(ax, CONTENT_X, games_top, CONTENT_W,
                                    games_h, title="UPCOMING GAMES")
    games_inner_bot = BOTTOM + 0.15
    x_placeholder(ax,
                  inner_left, games_inner_bot + 0.1,
                  inner_w, games_inner_top - games_inner_bot - 0.2)

    _save("wireframe_coach_dashboard.png")


# ── Wireframe 5: Public Home  (no sidebar — top navbar for public) ────────────
def generate_public_home_wireframe():
    # Public uses a different layout — wider content, top navbar only.
    W2, H2 = 17, 10
    fig, ax = plt.subplots(figsize=(W2, H2), dpi=150)
    ax.set_xlim(0, W2); ax.set_ylim(0, H2); ax.axis("off")
    fig.patch.set_facecolor(WHITE)
    box(ax, OUTER_PAD, OUTER_PAD, W2 - 2 * OUTER_PAD, H2 - 2 * OUTER_PAD,
        fc=WHITE, ec=LTGRAY, lw=1.2, radius=0.08, zorder=1)

    # Top navbar
    NAV_H = 0.7
    nav_top = H2 - OUTER_PAD
    box(ax, OUTER_PAD, nav_top - NAV_H, W2 - 2 * OUTER_PAD, NAV_H,
        fc=BLACK, ec=BLACK, lw=0, radius=0.0)
    txt(ax, 0.6, nav_top - NAV_H / 2, "SLCB SPORTS",
        size=10, weight="bold", color=WHITE, ha="left")
    links = ["Home", "Schedule", "Standings", "Teams"]
    cx_nav = W2 / 2
    gap = 1.5
    start = cx_nav - gap * (len(links) - 1) / 2
    for i, lk in enumerate(links):
        txt(ax, start + i * gap, nav_top - NAV_H / 2, lk,
            size=8, color=WHITE)
    # Login button on right inside nav
    btn_w, btn_h = 1.5, 0.4
    bx = W2 - OUTER_PAD - 0.3 - btn_w
    by = nav_top - NAV_H / 2 - btn_h / 2
    box(ax, bx, by, btn_w, btn_h,
        fc=WHITE, ec=WHITE, lw=0, radius=0.1)
    txt(ax, bx + btn_w / 2, by + btn_h / 2, "Login",
        size=8, weight="bold", color=BLACK)

    # Layout below navbar
    content_top = nav_top - NAV_H - 0.2
    inner_left  = OUTER_PAD + 0.35
    inner_right = W2 - OUTER_PAD - 0.35
    inner_w     = inner_right - inner_left

    GAP = 0.25
    HERO_H  = 2.4
    EV_H    = 2.5
    ANN_H   = 2.3
    BOTTOM  = OUTER_PAD + 0.25

    # ── HERO CARD ──────────────────────────────────────────────────────────
    hero_top = content_top
    box(ax, inner_left, hero_top - HERO_H, inner_w, HERO_H,
        fc=WHITE, ec=BLACK, lw=1.0, radius=0.12)
    txt(ax, inner_left + inner_w / 2, hero_top - 0.7,
        "SLCB SPORTS MANAGEMENT SYSTEM",
        size=14, weight="bold")
    txt(ax, inner_left + inner_w / 2, hero_top - 1.15,
        "Saint Louis College of Bulanao  —  Official Sports Portal",
        size=8.5, color=DKGRAY)
    txt(ax, inner_left + inner_w / 2, hero_top - 1.6,
        "[ 128 Athletes ]     [ 12 Teams ]     [ 4 Active Events ]",
        size=8, color=MDGRAY)
    # CTA button fully inside hero
    cta_w, cta_h = 2.6, 0.42
    cta_x = inner_left + (inner_w - cta_w) / 2
    cta_y = hero_top - HERO_H + 0.2
    box(ax, cta_x, cta_y, cta_w, cta_h,
        fc=BLACK, ec=BLACK, lw=0, radius=0.12)
    txt(ax, cta_x + cta_w / 2, cta_y + cta_h / 2,
        "View Schedule", size=8, weight="bold", color=WHITE)

    # ── ONGOING EVENTS CARD ────────────────────────────────────────────────
    ev_top = hero_top - HERO_H - GAP
    box(ax, inner_left, ev_top - EV_H, inner_w, EV_H,
        fc=WHITE, ec=BLACK, lw=1.0, radius=0.12)
    txt(ax, inner_left + 0.3, ev_top - 0.3, "ONGOING EVENTS",
        size=8, weight="bold", ha="left")
    hln(ax, inner_left + 0.25, inner_right - 0.25, ev_top - 0.5, lw=0.6)

    # 3 event cards
    card_gap = 0.25
    card_w = (inner_w - 0.6 - 2 * card_gap) / 3
    card_h = EV_H - 0.85
    card_y = ev_top - EV_H + 0.2
    for i, (ev, sport, status) in enumerate([
        ("SLCB Cup 2025",     "Basketball",  "Ongoing"),
        ("Volleyball Open",   "Volleyball",  "Ongoing"),
        ("Badminton Singles", "Badminton",   "Upcoming"),
    ]):
        ex = inner_left + 0.3 + i * (card_w + card_gap)
        box(ax, ex, card_y, card_w, card_h,
            fc=WHITE, ec=BLACK, lw=0.7, radius=0.1)
        txt(ax, ex + card_w / 2, card_y + card_h - 0.25, ev,
            size=8, weight="bold")
        txt(ax, ex + card_w / 2, card_y + card_h - 0.55, sport,
            size=7, color=DKGRAY)
        # status pill
        p_w, p_h = 1.2, 0.28
        px = ex + (card_w - p_w) / 2
        py = card_y + card_h - 0.95
        box(ax, px, py, p_w, p_h, fc=WHITE, ec=BLACK, lw=0.6, radius=0.15)
        txt(ax, px + p_w / 2, py + p_h / 2, status, size=6.5)
        # view link
        lk_w, lk_h = 1.8, 0.3
        lx = ex + (card_w - lk_w) / 2
        ly = card_y + 0.15
        box(ax, lx, ly, lk_w, lk_h, fc=BLACK, ec=BLACK, lw=0, radius=0.12)
        txt(ax, lx + lk_w / 2, ly + lk_h / 2,
            "View Schedule", size=6.5, color=WHITE, weight="bold")

    # ── ANNOUNCEMENTS CARD ─────────────────────────────────────────────────
    ann_top = ev_top - EV_H - GAP
    ann_h_actual = ann_top - BOTTOM
    box(ax, inner_left, ann_top - ann_h_actual, inner_w, ann_h_actual,
        fc=WHITE, ec=BLACK, lw=1.0, radius=0.12)
    txt(ax, inner_left + 0.3, ann_top - 0.3, "LATEST ANNOUNCEMENTS",
        size=8, weight="bold", ha="left")
    hln(ax, inner_left + 0.25, inner_right - 0.25, ann_top - 0.5, lw=0.6)
    # Announcement rows
    row_h = 0.45
    row_gap = 0.1
    ann_first_y = ann_top - 0.7
    anns = [
        "[ Apr 20 ]   SLCB Cup 2025 schedule is now available. See the schedule page.",
        "[ Apr 18 ]   Volleyball team registrations are open until April 30, 2025.",
        "[ Apr 15 ]   Congratulations to the Basketball team for winning the league!",
    ]
    for i, a in enumerate(anns):
        ry = ann_first_y - i * (row_h + row_gap) - row_h
        if ry < BOTTOM + 0.1:
            break
        box(ax, inner_left + 0.3, ry, inner_w - 0.6, row_h,
            fc=WHITE, ec=BLACK, lw=0.5, radius=0.1)
        txt(ax, inner_left + 0.5, ry + row_h / 2, a,
            size=7.5, ha="left")

    plt.tight_layout(pad=0.3)
    out = os.path.join(OUTPUT_DIR, "wireframe_public_home.png")
    plt.savefig(out, dpi=150, bbox_inches="tight", facecolor=WHITE)
    plt.close()
    print(f"Saved: {out}")


def _save(name):
    plt.tight_layout(pad=0.3)
    out = os.path.join(OUTPUT_DIR, name)
    plt.savefig(out, dpi=150, bbox_inches="tight", facecolor=WHITE)
    plt.close()
    print(f"Saved: {out}")


# ── Entry Point ────────────────────────────────────────────────────────────────
if __name__ == "__main__":
    print("Generating menu diagrams and wireframes (B&W, sidebar style)...\n")
    generate_admin_menu()
    generate_coach_menu()
    generate_public_menu()
    generate_admin_dashboard_wireframe()
    generate_admin_athletes_wireframe()
    generate_score_entry_wireframe()
    generate_coach_dashboard_wireframe()
    generate_public_home_wireframe()
    print(f"\nAll files saved to: {OUTPUT_DIR}")
