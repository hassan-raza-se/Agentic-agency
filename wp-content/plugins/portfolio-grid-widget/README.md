# Portfolio Grid Widget
**Author:** Hafiz Burhan Ulhaq  
**Website:** https://hafizburhanulhaq.com  
**Version:** 1.0.0  
**Requires:** WordPress 5.0+, Elementor (Free or Pro)

---

## Installation

1. Upload the `portfolio-grid-widget` folder to `/wp-content/plugins/`
2. Go to **WordPress Admin → Plugins** and activate **Portfolio Grid Widget**
3. Open any page in **Elementor Editor**
4. Search for **"Portfolio Grid"** in the widget panel
5. Drag it onto your page

---

## How to Use

### Step 1 — Add the Widget
Drag the **Portfolio Grid** widget onto your page.

### Step 2 — Set Grid ID
In the widget settings under **"Grid Settings"**, set a unique Grid ID (default: `pgw-grid-1`).  
If you have multiple grids on one page, give each a different ID.

### Step 3 — Add Categories
Go to the **"Categories"** section.  
Add, remove, or rename categories using the repeater.  
The **"All"** filter is always added automatically.

### Step 4 — Add Projects
Go to the **"Projects"** section.  
Each project card has:
- **Image** — Upload from Media Library
- **Title** — Project name
- **Subtitle** — Short description
- **Category** — Must match one of your defined categories exactly
- **Year** — Displayed as a pill on the top-right of the card
- **Accent Color** — Card accent line + button background color
- **Button Label** — Customize per card (e.g. "View Case Study", "See More")
- **Link** — Internal page picker OR external URL, with optional "open in new tab" and "nofollow"

### Step 5 — Add the Filter Bar (Shortcode)
Place this shortcode **anywhere on the same page** (above, below, or even in a different section):

```
[pgw_filter grid_id="pgw-grid-1"]
```

Make sure `grid_id` matches the Grid ID you set in Step 2.

---

## Styling Options

In the Elementor panel, under the **Style** tab, you can customize:

| Section | Controls |
|---|---|
| **Grid Layout** | Gap between cards, section padding, section background |
| **Card** | Border radius, min height, box shadow, hover shadow color |
| **Card Overlay** | Gradient start color, overlay inner padding |
| **Card Title** | Color, typography (font, size, weight, etc.) |
| **Card Subtitle** | Color, typography |
| **Category Badge** | Background, text color, typography, border radius |
| **Card Button** | Text color, typography, padding, border radius |
| **Meta Bar** | Text colors, pill background/color/border, margin |

---

## Multiple Grids on One Page

You can have multiple independent grids on a single page:

**Grid 1:**
```
[pgw_filter grid_id="pgw-grid-1"]
... (Portfolio Grid widget with Grid ID = "pgw-grid-1")
```

**Grid 2:**
```
[pgw_filter grid_id="pgw-grid-2"]
... (Portfolio Grid widget with Grid ID = "pgw-grid-2")
```

Each filter bar only controls its linked grid.

---

## Masonry Layout

Cards are automatically distributed across 3 columns using the same algorithm as the original React component — the shortest column always receives the next card. Height sizes cycle through: `large (420px) → medium (300px) → small (220px) → small → medium → large → ...`

Responsive breakpoints:
- **≥ 900px** → 3 columns
- **600px–900px** → 2 columns  
- **< 600px** → 1 column

---

## Shortcode Reference

```
[pgw_filter grid_id="your-grid-id"]
```

| Attribute | Default | Description |
|---|---|---|
| `grid_id` | `pgw-grid-1` | ID of the Portfolio Grid widget to control |
