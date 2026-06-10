# FormCraft — Drag-and-Drop Form Builder

A polished, fully-functional drag-and-drop Form Builder built inside a Laravel project. Designed around a two-column layout with a live canvas, a field palette, and an inline field options panel.

---

## Setup Steps

### Prerequisites
- PHP 8.3+
- Composer
- (Optional) Node.js if you want to run Vite dev server — **not required** since the UI uses CDN assets

### Installation

```bash
# 1. Clone / unzip the project
cd form-builder

# 2. Install PHP dependencies
composer install

# 3. Copy environment file
cp .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Create the SQLite database file
touch database/database.sqlite

# 6. Run migrations (creates session/cache tables — optional since we use file driver)
php artisan migrate --force

# 7. Start the development server
php artisan serve
```

Open your browser at: **http://localhost:8000**

> No Node.js / npm / Vite step required. All frontend assets (Tailwind CDN, Alpine.js, SortableJS) are loaded from CDN at runtime.

---

## DnD Library Choice + Rationale

**Library: [SortableJS v1.15](https://sortablejs.github.io/Sortable/)**

### Why SortableJS?

| Criterion | SortableJS | Alternatives |
|---|---|---|
| Framework dependency | None — pure vanilla JS | react-beautiful-dnd (React only), Vue Draggable (Vue only) |
| Two-list DnD (palette → canvas) | ✅ Native `group` option with `pull: 'clone'` | Most libs require workarounds |
| Within-list reorder | ✅ Built-in | ✅ Most support this |
| Touch support | ✅ Built-in | Varies |
| Bundle size | ~30KB (CDN, no build step) | react-beautiful-dnd is 25KB but requires React runtime |
| Alpine.js integration | ✅ Clean — use `onAdd`/`onUpdate` callbacks to sync state | N/A |

The key design constraint is that the palette must **clone** tiles (not move them) when dragging to the canvas. SortableJS handles this natively via `group: { pull: 'clone', put: false }` on the palette and `group: { pull: false, put: true }` on the canvas.

Alpine.js manages all reactive state. SortableJS only handles the drag interaction and fires callbacks (`onAdd`, `onUpdate`) to sync the `fields[]` array in Alpine.

---

## Assumptions Made

1. **No Vite/NPM build step** — The assignment says "app runs with `php artisan serve` — no extra config steps." Therefore all JS/CSS assets are loaded via CDN. Tailwind is loaded via the Play CDN with a custom config.

2. **No backend submission** — The spec explicitly states "No API calls needed. No backend required for form submission." The Next button exports JSON to a modal (and `console.log`).

3. **Settings tab is non-functional** — The spec states "Only the Form Editor tab needs to be functional." The Settings tab renders a placeholder.

4. **LocalStorage persistence is implemented** — Classified as a bonus feature in the spec; included because it's high-value and trivial to add.

5. **Undo/Redo is implemented** — Bonus feature; supports up to 50 history snapshots. Ctrl+Z / Ctrl+Y.

6. **Delete confirmation** — Implemented as an inline overlay on the field card (not a toast).

7. **Preview Mode** — Implemented as a toggle in the header that renders the form as a real interactive HTML form with functioning inputs.

8. **Minimum width: 1024px** — The layout uses a fixed right panel width of 300px and a flexible left canvas, collapsing gracefully at 1024px.

9. **Blade components** — All field types have corresponding Blade components under `resources/views/components/form-fields/`. The canvas field preview and live preview mode are rendered via Alpine's `x-html` (since they are dynamically generated from reactive state), which is standard practice for Alpine + Blade projects.

---

## Sample JSON Output

This is what clicking **"Next — Export JSON"** produces for a sample form:

```json
{
  "title": "Customer Feedback Form",
  "submissionUrl": "/forms/submit",
  "createdAt": "2026-06-09T10:30:00.000Z",
  "fields": [
    {
      "id": "field_1749464200_a1b2c3",
      "type": "title",
      "label": "Customer Feedback Form",
      "required": false,
      "cssClass": ""
    },
    {
      "id": "field_1749464201_d4e5f6",
      "type": "text",
      "label": "Full Name",
      "required": true,
      "cssClass": "",
      "placeholder": "Enter your full name...",
      "maxChars": 100
    },
    {
      "id": "field_1749464202_g7h8i9",
      "type": "email",
      "label": "Email Address",
      "required": true,
      "cssClass": "",
      "placeholder": "you@example.com"
    },
    {
      "id": "field_1749464203_j1k2l3",
      "type": "phone",
      "label": "Phone Number",
      "required": false,
      "cssClass": "",
      "placeholder": "+91 00000 00000"
    },
    {
      "id": "field_1749464204_m4n5o6",
      "type": "dropdown",
      "label": "How did you hear about us?",
      "required": false,
      "cssClass": "",
      "options": ["Social Media", "Word of Mouth", "Google Search", "Advertisement"]
    },
    {
      "id": "field_1749464205_p7q8r9",
      "type": "radio",
      "label": "Overall Satisfaction",
      "required": true,
      "cssClass": "",
      "options": ["Very Satisfied", "Satisfied", "Neutral", "Dissatisfied"]
    },
    {
      "id": "field_1749464206_s1t2u3",
      "type": "checkbox",
      "label": "What features do you use?",
      "required": false,
      "cssClass": "",
      "options": ["Form Builder", "Analytics", "Integrations", "Templates"]
    },
    {
      "id": "field_1749464207_v4w5x6",
      "type": "textarea",
      "label": "Additional Comments",
      "required": false,
      "cssClass": "",
      "placeholder": "Tell us what you think..."
    },
    {
      "id": "field_1749464208_y7z8a9",
      "type": "state_city",
      "label": "Your Location",
      "required": false,
      "cssClass": ""
    },
    {
      "id": "field_1749464209_b1c2d3",
      "type": "date",
      "label": "Date of Experience",
      "required": false,
      "cssClass": ""
    }
  ]
}
```

---

## Features Implemented

### Core (Required)
- ✅ Two-column layout: canvas (left) + palette (right)
- ✅ Form title input with 200-char live counter
- ✅ Submission URL label below title
- ✅ Form Editor + Settings tabs (Form Editor fully functional)
- ✅ All 18 field types in palette (draggable tiles, 2-column grid)
- ✅ Drag from palette → canvas (SortableJS clone mode)
- ✅ Drop zone with dashed border + empty state hint
- ✅ Canvas field cards with drag handle, edit, duplicate, delete icons
- ✅ Drag-to-reorder within canvas
- ✅ Field Options panel: label, placeholder, min/max chars, options list, required toggle, CSS class, default value, remove element
- ✅ Live canvas preview updates as options are edited
- ✅ Next button exports JSON schema (modal + console.log)
- ✅ Cancel button with confirmation
- ✅ Add Fields / Field Options sub-tabs on right panel
- ✅ All Blade components under `resources/views/components/form-fields/`

### Bonus (Implemented)
- ✅ Undo / Redo (Ctrl+Z / Ctrl+Y, up to 50 snapshots)
- ✅ Form Preview Mode (toggle renders live interactive HTML form)
- ✅ LocalStorage Persistence (form survives page refresh)
- ✅ Delete Confirmation (inline overlay on field card)
- ✅ Drag-over visual feedback (blue border on canvas during drag)
- ✅ Toast notifications for all actions

---

## Project Structure

```
form-builder/
├── app/Http/Controllers/
│   └── FormBuilderController.php
├── resources/views/
│   ├── form-builder/
│   │   └── index.blade.php          ← Main UI (Alpine.js + SortableJS)
│   └── components/form-fields/      ← Blade components per field type
│       ├── text-input.blade.php
│       ├── textarea.blade.php
│       ├── number-input.blade.php
│       ├── email-input.blade.php
│       ├── phone-input.blade.php
│       ├── dropdown.blade.php
│       ├── radio.blade.php
│       ├── checkbox.blade.php
│       ├── date.blade.php
│       ├── file-upload.blade.php
│       ├── title.blade.php
│       ├── description.blade.php
│       ├── state.blade.php
│       ├── city.blade.php
│       └── state-city.blade.php
└── routes/web.php
```

---

## Tech Stack

| Layer | Choice |
|---|---|
| Backend | Laravel 13 (PHP 8.3) |
| Templates | Blade |
| Styling | Tailwind CSS (CDN Play version) |
| Reactivity | Alpine.js v3 |
| Drag & Drop | SortableJS v1.15 |
| Fonts | Syne (display) + DM Sans (body) via Google Fonts |
