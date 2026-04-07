# UI Modernization Tasks

**Project:** Sistem Informasi Gudang
**Plan:** MIND/PLAN/ui-modernization.md

---

## Task 1: CSS/JS Foundation
**Status:** pending
**File:** `assets/css/style.css`, `assets/js/main.js`
**Description:**
- Define modern color palette as CSS custom properties
- Add glassmorphism card styles, gradient backgrounds
- Add sidebar CSS (250px/80px states)
- Add modern table styles, hover effects
- Add toast notification styles
- Add animated counter styles
- Add loading skeleton styles
- Add mobile responsive table styles
- JS: Implement working `showToast()` with Bootstrap Toast
- JS: Add `animateCounter()` function
- JS: Add SweetAlert2 integration
- JS: Improve search with debounce
- JS: Add smooth sidebar toggle
**Dependencies:** None
---

## Task 2: Layout Overhaul — Sidebar + Navbar
**Status:** pending
**File:** `views/layouts/main.php`
**Description:**
- Replace top-only navbar with sidebar + top navbar combo
- Sidebar: dark bg, icon + text nav items, collapsible
- Top navbar: breadcrumb, user dropdown, notifications bell
- Responsive: sidebar becomes off-canvas on mobile
- Keep flash messages but style as toasts
- Add footer to sidebar bottom
**Dependencies:** Task 1 (CSS foundation)
---

## Task 3: Auth Layout + Login Page
**Status:** pending
**File:** `views/layouts/auth.php`, `views/auth/login.php`
**Description:**
- Auth layout: full-screen split layout (left: illustration/brand, right: form)
- Left side: gradient background, app branding, feature highlights
- Right side: clean login form with modern styling
- Replace demo accounts box with collapsible details
- Add subtle animations (fade-in, slide-up)
- Keep existing PHP logic intact
**Dependencies:** Task 1 (CSS foundation)
---

## Task 4: Error Page (403)
**Status:** pending
**File:** `views/error/403.php`
**Description:**
- Modern error card with large icon
- Gradient background or illustration
- Smooth animation on load
- Clear message + back to login button
**Dependencies:** Task 1 (CSS foundation)
---

## Task 5: Admin Dashboard — Real Data + Charts
**Status:** pending
**File:** `views/admin/dashboard.php`
**Description:**
- Replace hardcoded values with real database queries
- Query: total barang, today's stok masuk/keluar, pending permintaan
- Add Chart.js: bar chart (stok masuk vs keluar last 7 days)
- Add Chart.js: doughnut chart (permintaan by status)
- Animated number counters on load
- Better stat card design with icons and trends
- Add "Recent Activity" section (last 5 transactions)
**Dependencies:** Task 2 (Layout), Task 1 (CSS/JS)
---

## Task 6: Admin Pages — Modern Tables & Modals
**Status:** pending
**Files:**
- `views/admin/barang.php`
- `views/admin/stok-masuk.php`
- `views/admin/stok-keluar.php`
- `views/admin/permintaan.php`
- `views/admin/laporan.php`
- All `*-handler.php` files (CSRF)

**Description:**
- Add search input above every table
- Add pagination (client-side for now)
- Improve modal styling (gradient headers, animations)
- Add empty state illustrations
- Add SweetAlert2 for delete/approve/reject confirmations
- Add CSRF tokens to all forms
- Improve status badges with icons
- Add "Export" button placeholder (visual only)
**Dependencies:** Task 2 (Layout), Task 1 (CSS/JS)
---

## Task 7: Karyawan Dashboard + Pages
**Status:** pending
**Files:**
- `views/karyawan/dashboard.php`
- `views/karyawan/stok.php`
- `views/karyawan/permintaan.php`
- `views/karyawan/permintaan-handler.php` (CSRF)

**Description:**
- Improve dashboard stat cards with real data + icons
- Add search to stock table
- Modern modal for new permintaan
- Add SweetAlert2 confirmations
- Add CSRF tokens
- Improve empty states
- Add animated counters
**Dependencies:** Task 2 (Layout), Task 1 (CSS/JS)
---

## Task 8: Owner Dashboard + Reports
**Status:** pending
**Files:**
- `views/owner/dashboard.php`
- `views/owner/laporan-stok.php`
- `views/owner/laporan-transaksi.php`

**Description:**
- Improve stat cards with real data + icons
- Add Chart.js: stock trend line chart
- Add search + better table styling
- Add animated counters
- Improve date filter UI
- Add export buttons (visual placeholder)
- Mobile responsive tables
**Dependencies:** Task 2 (Layout), Task 1 (CSS/JS)
---

## Task 9: Security — CSRF Protection
**Status:** pending
**Files:** All `*-handler.php` + form views
**Description:**
- Add `generateCSRFToken()` to every form
- Add `verifyCSRFToken()` check in every handler
- Include hidden input: `<input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">`
- Reject requests with invalid/missing tokens
**Dependencies:** None (can be done in parallel)
---

## Task 10: Polish & Responsive
**Status:** pending
**Files:** All views + CSS + JS
**Description:**
- Test all pages on mobile (375px width)
- Tables collapse to card layout on small screens
- Sidebar becomes hamburger menu on mobile
- Smooth transitions everywhere
- Add page load animations
- Ensure consistent spacing (use CSS gap/margin utilities)
- Cross-browser testing (Chrome, Safari, Firefox)
- Remove any remaining inline styles
**Dependencies:** All other tasks completed
