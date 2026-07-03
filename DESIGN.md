# DESIGN.md — Financial Report Website

> Konteks desain ini digunakan sebagai panduan utama Claude Code saat membangun, memodifikasi, atau mereview UI/UX website laporan keuangan. Seluruh keputusan visual harus mengacu ke dokumen ini.

---

## 1. Design Intent

**Produk:** Website laporan keuangan internal/publik — dashboard, tabel transaksi, ringkasan anggaran, grafik arus kas.

**Audiens:** Finance team, stakeholder, atau admin yang butuh membaca data dengan cepat dan tepat.

**Satu kalimat visi:** Serius seperti Bloomberg Terminal, tapi terasa seperti produk tech modern — bukan Excel yang di-upload ke browser.

**Karakter visual:** Dark-first, data-dense, accent hijau neon yang fungsional (bukan dekoratif), dengan kesan bahwa setiap pixel punya alasan.

---

## 2. Color Tokens

Gunakan variabel CSS ini secara konsisten di seluruh codebase. Jangan hardcode hex langsung di komponen.

```css
:root {
  /* Background */
  --color-bg-base:        #0a0a0a;   /* Near-black, lebih dalam dari #000 */
  --color-bg-surface:     #111111;   /* Card, panel, sidebar */
  --color-bg-elevated:    #1a1a1a;   /* Dropdown, modal, tooltip */
  --color-bg-subtle:      #222222;   /* Hover state, input field */

  /* Border */
  --color-border-default: #2a2a2a;   /* Divider, card border */
  --color-border-muted:   #1e1e1e;   /* Subtle separator */
  --color-border-focus:   #3ecf8e;   /* Focus ring — pakai accent utama */

  /* Primary Accent — Supabase Green */
  --color-accent-primary:       #3ecf8e;   /* CTA, link aktif, badge positif */
  --color-accent-primary-hover: #2db87a;   /* Hover state */
  --color-accent-primary-muted: #1a3d2e;   /* Background highlight tipis */

  /* Neon Glow — dipakai sparingly */
  --color-neon-green:     #39ff9a;   /* Angka penting, status positif, glow effect */
  --color-neon-glow:      rgba(57, 255, 154, 0.15); /* Box-shadow glow */

  /* Semantic Colors */
  --color-positive:       #3ecf8e;   /* Profit, surplus, naik */
  --color-negative:       #f87171;   /* Loss, defisit, turun */
  --color-warning:        #fbbf24;   /* Mendekati batas, perlu perhatian */
  --color-neutral:        #6b7280;   /* Data netral, label sekunder */
  --color-info:           #60a5fa;   /* Highlight informatif */

  /* Text */
  --color-text-primary:   #f1f5f9;   /* Body teks utama */
  --color-text-secondary: #94a3b8;   /* Label, sublabel, placeholder */
  --color-text-muted:     #475569;   /* Disabled, timestamp, deemphasized */
  --color-text-accent:    #3ecf8e;   /* Link, angka highlight */
  --color-text-inverse:   #0a0a0a;   /* Teks di atas accent button */
}
```

---

## 3. Typography

**Prinsip:** Data financial butuh teks yang sangat mudah dibaca dalam kondisi dense. Monospace untuk angka, sans untuk label.

### Font Families

```css
:root {
  /* Display & UI — clean, modern geometric */
  --font-sans: 'Inter', 'DM Sans', system-ui, sans-serif;

  /* Angka & kode — tabular figures, alignment kritis */
  --font-mono: 'JetBrains Mono', 'Fira Code', 'Roboto Mono', monospace;
}
```

> **Import:** Gunakan Google Fonts atau self-host. Inter + JetBrains Mono adalah pasangan utama.

### Type Scale

```css
:root {
  --text-xs:   0.75rem;    /* 12px — timestamp, footnote */
  --text-sm:   0.875rem;   /* 14px — label, badge, tabel cell */
  --text-base: 1rem;       /* 16px — body default */
  --text-lg:   1.125rem;   /* 18px — subheading ringan */
  --text-xl:   1.25rem;    /* 20px — section title */
  --text-2xl:  1.5rem;     /* 24px — card metric utama */
  --text-3xl:  1.875rem;   /* 30px — page header */
  --text-4xl:  2.25rem;    /* 36px — hero number / KPI besar */
  --text-5xl:  3rem;       /* 48px — angka dramatis (dipakai sparingly) */
}
```

### Penggunaan

| Elemen | Font | Size | Weight | Color |
|---|---|---|---|---|
| Page title | `--font-sans` | `--text-3xl` | 700 | `--color-text-primary` |
| Section heading | `--font-sans` | `--text-xl` | 600 | `--color-text-primary` |
| Card label | `--font-sans` | `--text-sm` | 500 | `--color-text-secondary` |
| KPI angka besar | `--font-mono` | `--text-4xl` | 700 | `--color-neon-green` |
| Tabel angka | `--font-mono` | `--text-sm` | 400 | `--color-text-primary` |
| Tabel header | `--font-sans` | `--text-xs` | 600 | `--color-text-muted` (uppercase, letter-spacing: 0.08em) |
| Timestamp / meta | `--font-mono` | `--text-xs` | 400 | `--color-text-muted` |
| Badge / chip | `--font-sans` | `--text-xs` | 600 | sesuai semantic color |

> **Aturan angka:** Semua angka keuangan (Rp, %, jumlah) WAJIB menggunakan `--font-mono` agar alignment di tabel rapi. Set `font-variant-numeric: tabular-nums`.

---

## 4. Spacing & Layout

```css
:root {
  --space-1:  0.25rem;   /* 4px */
  --space-2:  0.5rem;    /* 8px */
  --space-3:  0.75rem;   /* 12px */
  --space-4:  1rem;      /* 16px */
  --space-5:  1.25rem;   /* 20px */
  --space-6:  1.5rem;    /* 24px */
  --space-8:  2rem;      /* 32px */
  --space-10: 2.5rem;    /* 40px */
  --space-12: 3rem;      /* 48px */
  --space-16: 4rem;      /* 64px */
}
```

### Grid Layout Utama

```
┌─────────────────────────────────────────────────────┐
│  TOPBAR (full-width, sticky)                        │
│  logo | breadcrumb              notif | avatar      │
├──────────────┬──────────────────────────────────────┤
│              │                                      │
│   SIDEBAR    │   MAIN CONTENT AREA                  │
│   240px      │                                      │
│   (collapsible│  ┌──────┐ ┌──────┐ ┌──────┐        │
│   to 64px)   │  │ KPI  │ │ KPI  │ │ KPI  │        │
│              │  └──────┘ └──────┘ └──────┘        │
│   nav items  │                                      │
│   dengan     │  ┌────────────────┐ ┌──────────┐    │
│   accent     │  │   CHART        │ │ SUMMARY  │    │
│   aktif      │  │                │ │          │    │
│              │  └────────────────┘ └──────────┘    │
│              │                                      │
│              │  ┌──────────────────────────────┐    │
│              │  │   DATA TABLE                 │    │
│              │  └──────────────────────────────┘    │
└──────────────┴──────────────────────────────────────┘
```

- **Sidebar width:** 240px expanded, 64px collapsed (icon-only)
- **Content max-width:** 1280px, centered
- **Content padding:** `--space-8` horizontal, `--space-6` vertical
- **Card gap:** `--space-6`

---

## 5. Component Specifications

### 5.1 Cards (Surface Container)

```css
.card {
  background: var(--color-bg-surface);
  border: 1px solid var(--color-border-default);
  border-radius: 8px;
  padding: var(--space-6);
}

.card:hover {
  border-color: var(--color-border-focus);
}
```

**Variasi:**
- `.card--elevated` — gunakan `--color-bg-elevated` + subtle drop shadow
- `.card--glow` — tambahkan `box-shadow: 0 0 20px var(--color-neon-glow)` untuk KPI card penting

### 5.2 KPI Metric Card

Struktur wajib:
```
┌─────────────────────────────────┐
│  LABEL                 [icon]   │
│                                 │
│  Rp 4.250.000.000               │ ← --font-mono, --text-4xl, --color-neon-green
│                                 │
│  ↑ 12.4% vs bulan lalu          │ ← --text-sm, --color-positive
└─────────────────────────────────┘
```

- Angka utama: `--color-neon-green` + subtle `text-shadow: 0 0 20px rgba(57,255,154,0.4)`
- Delta positif: `--color-positive` dengan prefix `↑`
- Delta negatif: `--color-negative` dengan prefix `↓`
- Label: uppercase, letter-spacing, `--color-text-muted`

### 5.3 Data Table

```css
table {
  width: 100%;
  border-collapse: collapse;
  font-family: var(--font-mono);
  font-size: var(--text-sm);
}

thead th {
  font-family: var(--font-sans);
  font-size: var(--text-xs);
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  color: var(--color-text-muted);
  padding: var(--space-3) var(--space-4);
  border-bottom: 1px solid var(--color-border-default);
  text-align: left;
}

tbody tr {
  border-bottom: 1px solid var(--color-border-muted);
  transition: background 0.15s ease;
}

tbody tr:hover {
  background: var(--color-bg-subtle);
}

td {
  padding: var(--space-3) var(--space-4);
  color: var(--color-text-primary);
}

/* Kolom angka selalu right-align */
td.numeric, th.numeric {
  text-align: right;
}

/* Highlight row negatif */
tr.row--negative td {
  color: var(--color-negative);
}
```

### 5.4 Buttons

```css
/* Primary */
.btn-primary {
  background: var(--color-accent-primary);
  color: var(--color-text-inverse);
  font-family: var(--font-sans);
  font-weight: 600;
  font-size: var(--text-sm);
  padding: var(--space-2) var(--space-5);
  border-radius: 6px;
  border: none;
  cursor: pointer;
  transition: background 0.15s ease, box-shadow 0.15s ease;
}

.btn-primary:hover {
  background: var(--color-accent-primary-hover);
  box-shadow: 0 0 16px var(--color-neon-glow);
}

/* Ghost */
.btn-ghost {
  background: transparent;
  color: var(--color-text-secondary);
  border: 1px solid var(--color-border-default);
  /* ... same sizing as primary */
}

.btn-ghost:hover {
  border-color: var(--color-accent-primary);
  color: var(--color-accent-primary);
}
```

### 5.5 Badges / Status Chip

```css
.badge {
  display: inline-flex;
  align-items: center;
  gap: var(--space-1);
  font-family: var(--font-sans);
  font-size: var(--text-xs);
  font-weight: 600;
  padding: 2px var(--space-2);
  border-radius: 4px;
}

.badge--positive { background: rgba(62,207,142,0.12); color: var(--color-positive); }
.badge--negative { background: rgba(248,113,113,0.12); color: var(--color-negative); }
.badge--warning  { background: rgba(251,191,36,0.12);  color: var(--color-warning);  }
.badge--neutral  { background: rgba(107,114,128,0.12); color: var(--color-neutral);  }
```

### 5.6 Sidebar Navigation

```css
.sidebar {
  width: 240px;
  height: 100vh;
  background: var(--color-bg-surface);
  border-right: 1px solid var(--color-border-default);
  padding: var(--space-6) var(--space-4);
}

.nav-item {
  display: flex;
  align-items: center;
  gap: var(--space-3);
  padding: var(--space-2) var(--space-3);
  border-radius: 6px;
  font-size: var(--text-sm);
  font-weight: 500;
  color: var(--color-text-secondary);
  cursor: pointer;
  transition: all 0.15s ease;
}

.nav-item:hover {
  background: var(--color-bg-subtle);
  color: var(--color-text-primary);
}

.nav-item.active {
  background: var(--color-accent-primary-muted);
  color: var(--color-accent-primary);
  /* Icon juga berubah warna ke accent */
}

/* Garis accent kiri untuk item aktif */
.nav-item.active::before {
  content: '';
  position: absolute;
  left: 0;
  width: 3px;
  height: 100%;
  background: var(--color-accent-primary);
  border-radius: 0 2px 2px 0;
}
```

### 5.7 Input Fields

```css
.input {
  background: var(--color-bg-subtle);
  border: 1px solid var(--color-border-default);
  border-radius: 6px;
  padding: var(--space-2) var(--space-3);
  font-family: var(--font-sans);
  font-size: var(--text-sm);
  color: var(--color-text-primary);
  width: 100%;
  transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.input:focus {
  outline: none;
  border-color: var(--color-accent-primary);
  box-shadow: 0 0 0 3px rgba(62, 207, 142, 0.1);
}

.input::placeholder {
  color: var(--color-text-muted);
}
```

---

## 6. Chart Styling

Untuk chart library (Recharts, Chart.js, ApexCharts, dll), gunakan palette ini:

```js
// chartColors.js — import ini di semua komponen chart
export const chartColors = {
  primary:    '#3ecf8e',   // Line/bar utama
  secondary:  '#60a5fa',   // Perbandingan / secondary series
  tertiary:   '#fbbf24',   // Tertiary / warning series
  negative:   '#f87171',   // Loss / expense
  grid:       '#1e1e1e',   // Grid lines
  axis:       '#475569',   // Axis labels
  tooltip: {
    bg:     '#1a1a1a',
    border: '#2a2a2a',
    text:   '#f1f5f9',
  }
};

// Area chart fill — gradient dari accent ke transparan
export const areaGradient = {
  start: 'rgba(62, 207, 142, 0.2)',
  end:   'rgba(62, 207, 142, 0)',
};
```

**Aturan chart:**
- Background chart: `--color-bg-surface` (bukan putih)
- Grid lines: sangat subtle, `--color-border-muted`
- Tooltip: dark, pakai `--color-bg-elevated`
- Tidak ada border pada chart container — biarkan menyatu dengan card
- Animasi enter: fade + slide up, duration 400ms, ease-out

---

## 7. Motion & Animation

```css
:root {
  --transition-fast:   100ms ease;
  --transition-base:   150ms ease;
  --transition-slow:   300ms ease;
  --transition-chart:  400ms ease-out;
}

/* Reduced motion — WAJIB direspect */
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after {
    animation-duration: 0.01ms !important;
    transition-duration: 0.01ms !important;
  }
}
```

**Panduan penggunaan motion:**
- Hover state: `--transition-base` (150ms) — cepat, responsif
- Modal/dropdown masuk: fade + translate Y(8px→0), `--transition-slow`
- Chart render: `--transition-chart`, easing ease-out
- KPI counter: count-up animation saat pertama load (opsional, disable jika reduced-motion)
- **Hindari:** animasi yang looping terus-terusan, bounce berlebihan, parallax berat

---

## 8. Neon Effect — Panduan Penggunaan

Neon adalah **elemen signature**, bukan dekorasi massal. Gunakan dengan kontrol ketat:

### Boleh pakai neon:
- Angka KPI utama (satu per halaman / per section)
- Status indicator dot (online, live, processing)
- CTA button primary saat di-hover
- Garis pembatas section penting (border-top dengan gradient)
- Chart line aktif saat di-hover

### Jangan pakai neon di:
- Semua teks body
- Setiap card
- Icon navigasi biasa
- Error state (gunakan `--color-negative` biasa)

### CSS Helper untuk neon:

```css
/* Text glow — hanya angka KPI */
.text-neon {
  color: var(--color-neon-green);
  text-shadow: 0 0 20px rgba(57, 255, 154, 0.5),
               0 0 40px rgba(57, 255, 154, 0.2);
}

/* Card glow — hanya card featured/penting */
.card-neon {
  border-color: rgba(62, 207, 142, 0.3);
  box-shadow: 0 0 24px rgba(57, 255, 154, 0.08),
              inset 0 1px 0 rgba(62, 207, 142, 0.05);
}

/* Dot indicator — live/active status */
.dot-live {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: var(--color-neon-green);
  box-shadow: 0 0 6px var(--color-neon-green);
  animation: pulse-neon 2s infinite;
}

@keyframes pulse-neon {
  0%, 100% { opacity: 1; }
  50%       { opacity: 0.4; }
}
```

---

## 9. Responsive Breakpoints

```css
/* Mobile-first breakpoints */
--bp-sm:  640px;    /* Landscape phone */
--bp-md:  768px;    /* Tablet */
--bp-lg:  1024px;   /* Desktop kecil */
--bp-xl:  1280px;   /* Desktop standar */
--bp-2xl: 1536px;   /* Wide screen */
```

**Behavior responsif:**
- `< md`: Sidebar collapse ke bottom nav atau hamburger drawer
- `md - lg`: Sidebar icon-only (64px)
- `>= lg`: Sidebar full (240px)
- KPI cards: 1 kolom di mobile, 2 di tablet, 3-4 di desktop
- Table: horizontal scroll di mobile, semua kolom visible di desktop

---

## 10. Do & Don't

### ✅ DO
- Gunakan `--font-mono` untuk semua angka keuangan
- Align kanan semua kolom angka di tabel
- Format angka IDR: `Rp 4.250.000.000` (titik sebagai pemisah ribuan)
- Gunakan semantic colors konsisten (hijau = baik, merah = buruk)
- Beri empty state yang jelas dengan CTA
- Loading state dengan skeleton, bukan spinner penuh

### ❌ DON'T
- Jangan pakai background putih / light mode — produk ini dark-only
- Jangan hardcode hex di komponen — selalu pakai CSS variable
- Jangan pakai neon di lebih dari 2-3 elemen per halaman
- Jangan mix font-sans dan font-mono di satu teks inline
- Jangan pakai border-radius > 12px di komponen data
- Jangan pakai shadow besar (drop shadow) — ini dark theme, shadow tidak terlihat bagus
- Jangan tampilkan angka tanpa format — selalu gunakan `Intl.NumberFormat` atau equivalent

---

## 11. Accessibility

- Contrast ratio minimum: 4.5:1 untuk teks normal, 3:1 untuk teks besar/UI components
- Focus ring: `box-shadow: 0 0 0 3px rgba(62,207,142,0.4)` — visible di dark background
- Jangan andalkan warna saja untuk menyampaikan informasi (selalu tambahkan icon atau label)
- Tabel wajib punya `<caption>` atau `aria-label`
- Semua icon decorative: `aria-hidden="true"`
- Semua icon fungsional: punya `aria-label`

---

## 12. Referensi Visual

Produk yang dijadikan referensi untuk vibe dan keputusan desain:

| Referensi | Yang diambil |
|---|---|
| **Supabase Dashboard** | Warna accent, sidebar style, dark surface |
| **Linear** | Kepadatan informasi, tipografi bersih |
| **Vercel Analytics** | Chart aesthetic, metric card layout |
| **Bloomberg Terminal** | Filosofi data-dense, mono font untuk angka |
| **Raycast** | Micro-interaction quality, focus ring |

---

*Dokumen ini adalah source of truth untuk semua keputusan visual. Jika ada ambiguitas, tanya ke dokumen ini dulu sebelum improvisasi.*