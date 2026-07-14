# UI & Design System

Enterprise CRM uses a **premium minimalist** design inspired by Linear, Notion, Vercel, Stripe, and GitHub dashboards.

## Design principles

- Clean and minimal  
- Spacious layout with large whitespace  
- Professional enterprise look  
- No gradients or glassmorphism  
- Soft shadows only  
- 12–14px rounded corners  
- Inter font throughout  

## Color palette

| Token | Hex | Usage |
|-------|-----|-------|
| Primary | `#111827` | Headings, primary buttons |
| Secondary | `#374151` | Secondary text emphasis |
| Accent | `#2563EB` | Links, focus, active sidebar |
| Success | `#22C55E` | Won deals, active status |
| Warning | `#F59E0B` | Pending, negotiation |
| Danger | `#EF4444` | Delete, lost deals |
| Background | `#F8FAFC` | Page background |
| Card | `#FFFFFF` | Cards, sidebar, navbar |
| Border | `#E5E7EB` | Borders, dividers |
| Text primary | `#111827` | Main text |
| Text secondary | `#6B7280` | Subtitles, labels |
| Text muted | `#9CA3AF` | Hints, placeholders |

## Typography

| Element | Font | Weight |
|---------|------|--------|
| Headings | Inter | 600 |
| Body | Inter | 400 |
| Buttons | Inter | 500 |
| Table headers | Inter | 600 (uppercase, small) |

Font loaded from Google Fonts in `layouts/crm.blade.php`.

## Layout structure

```
┌─────────────┬──────────────────────────────────────┐
│             │  Navbar (70px) — search, bell, user  │
│  Sidebar    ├──────────────────────────────────────┤
│  (260px)    │                                      │
│  White bg   │  Page content                        │
│  Border-r   │  - Page header (title + actions)     │
│             │  - Alerts                            │
│  Nav links  │  - Cards / tables / forms            │
│             │                                      │
└─────────────┴──────────────────────────────────────┘
```

### Sidebar

- Fixed left, 260px wide  
- White background, right border only  
- Bootstrap Icons for menu items  
- Active item: blue left border + light gray background  

### Navbar

- 70px height  
- Search bar (desktop)  
- Notification bell with dot indicator  
- Profile dropdown  
- Bottom border only (no shadow)  

### Mobile

- Sidebar collapses off-screen  
- Hamburger toggle opens sidebar with backdrop overlay  

## Reusable Blade components

Located in `resources/views/components/ui/`:

| Component | Usage |
|-----------|-------|
| `<x-ui.card>` | Content card with title, subtitle, actions |
| `<x-ui.button>` | Primary, secondary, danger variants |
| `<x-ui.stat>` | Dashboard KPI stat card |
| `<x-ui.badge>` | Status badges (active, won, pending) |
| `<x-ui.table>` | White table panel with sticky header |
| `<x-ui.filter-bar>` | Search/filter form wrapper |
| `<x-ui.input>` | Floating label input |
| `<x-ui.select>` | Floating label select |
| `<x-ui.empty>` | Empty state placeholder |

### Example

```blade
<x-ui.card title="Customers" subtitle="Manage accounts">
    <x-slot:actions>
        <x-ui.button href="{{ route('customers.create') }}" icon="bi-plus-lg" size="sm">
            Add customer
        </x-ui.button>
    </x-slot:actions>

    {{-- table content --}}
</x-ui.card>
```

## CSS file

All styles live in:

```
public/css/crm.css
```

Uses CSS custom properties (`:root` variables) for colors, spacing, and radius. **No inline CSS** in views.

## JavaScript

```
public/js/crm.js
```

Handles:

- Sidebar toggle (desktop collapse + mobile overlay)  
- Form loading spinner  
- SweetAlert2 confirm dialogs on delete  
- Select2 initialization  

## Forms

- Floating labels (Bootstrap 5 `form-floating`)  
- 12px border radius  
- Blue focus ring (`#2563EB`)  
- Validation messages below inputs  

## Tables

- White background inside rounded panel  
- Sticky header  
- Hover row highlight (`#F9FAFB`)  
- Uppercase small column headers  

## Buttons

| Type | Style |
|------|-------|
| Primary | Dark `#111827` background, white text |
| Secondary | White background, gray border |
| Danger | Red `#EF4444` |
| Radius | 12px (not pill-shaped) |

## Charts

Dashboard uses **Chart.js** with minimal styling:

- Line chart for leads (last 6 months)  
- Doughnut chart for deals by stage  
- Inter font, muted grid lines  

## Auth pages

`layouts/guest-crm.blade.php` — centered card on `#F8FAFC` background, no gradients.

## Section spacing

32px gap between major page sections (`.section-gap`).

## Next

Back to [Documentation Index](README.md)
