# HBH Pricing Widgets

**Author:** Hafiz Burhan Ul Haq  
**Website:** https://hafizburhanulhaq.com  
**Version:** 1.0.0  
**Requires:** WordPress 5.5+, Elementor (free) 3.0+

---

## Description

Professional Elementor Pricing Table & Comparison Table widgets with pixel-perfect design matching the Code Todo pricing page. Fully reusable, fully customizable — every color, font, size, shadow, border, animation, and content element is controllable from Elementor's panel.

---

## Included Widgets

### 1. HBH Pricing Table
- Monthly / Annual billing toggle with Save badge
- Add/remove unlimited pricing plans (cards)
- Mark any card as "Featured" (highlighted gradient style)
- Per-plan: Name, Price, Period, Subtitle, Badge text, Button text/URL
- Feature list via JSON (each item: included ✓ or excluded ✗)
- Full Layout / Style / Advanced controls

### 2. HBH Comparison Table
- Add/remove columns (mark one as "highlighted" = your brand)
- Add/remove rows
- Per-row values via JSON with type: "yes" (green), "no" (red), "neutral"
- Full Layout / Style / Advanced controls

---

## Installation

1. Upload the `hbh-pricing-widgets` folder to `/wp-content/plugins/`
2. Activate the plugin from **WordPress Admin → Plugins**
3. Make sure **Elementor** is installed and activated
4. Open any page in **Elementor Editor**
5. Search for **"HBH"** in the widget panel
6. Drag **HBH Pricing Table** or **HBH Comparison Table** onto your page

---

## How to Edit Features (JSON Format)

Features are stored as JSON in the repeater textarea. Format:

```json
[
  {"text": "Unlimited design requests", "included": "yes"},
  {"text": "Design + Development included", "included": "yes"},
  {"text": "Not Available Feature", "included": "no"}
]
```

- `"included": "yes"` → shows a blue ✓ checkmark
- `"included": "no"` → shows a red ✗ cross (dimmed)

---

## How to Edit Comparison Table Values (JSON Format)

Row values must match the number of columns. Format:

```json
[
  {"text": "✓ Included", "type": "yes"},
  {"text": "✗ Extra cost", "type": "no"},
  {"text": "$10,000+", "type": "neutral"}
]
```

- `"type": "yes"` → green color
- `"type": "no"` → red color  
- `"type": "neutral"` → default dark color

---

## Customizable Options (Style Tab)

### Pricing Table
- **Wrapper:** gap, padding
- **Billing Toggle:** colors, typography, margin, save badge
- **Card:** background (gradient/solid), border, shadow, border-radius, padding, hover effects, transition
- **Featured Card:** gradient, shadow, vertical offset
- **Badge:** background, text color, typography, border-radius
- **Plan Name & Price:** typography, colors (normal + featured variants)
- **Divider:** color, height
- **Feature List:** icon size, icon colors, opacity for excluded items, text typography & colors, item gap
- **Button:** background, text color, border, border-radius, height, typography, shadow, hover effects
- **Footer Note:** color, typography, margin

### Comparison Table
- **Wrapper:** shadow, border, border-radius
- **Header:** feature cell bg/color, column bg/color/typography, highlighted column bg/color
- **Data Rows:** odd/even row backgrounds, divider color, cell padding, typography, colors
- **Highlighted Column:** background, left border color/width, font weight
- **Value Colors:** yes (positive), no (negative), neutral — each fully customizable

---

## Advanced Tab

All standard Elementor Advanced options are available:
- Motion Effects (animations, scroll effects)
- Transform (rotate, scale, skew, offset)
- Background Overlay
- Border
- Mask
- Responsive Visibility
- Custom CSS
- Custom Attributes

---

## Changelog

### 1.0.0
- Initial release
- HBH Pricing Table widget with billing toggle
- HBH Comparison Table widget
- Full responsive design (desktop/tablet/mobile)
- Pixel-perfect match to original design

---

## License

GPL-2.0+ | https://www.gnu.org/licenses/gpl-2.0.html
