# How to ComSci — UI/UX Design System Specification
**Design Style:** Dark Terminal / Precision Engineering Architecture
**Framework:** Tailwind CSS + Blade + Alpine.js (Laravel 11)
**Design Philosophy:** High-contrast brutalist engineering interface with subtle technical grid lines, sharp geometric edges (`rounded-none` / `rounded-sm`), monospace metadata labels, and emerald-green telemetry accents.

---

## 1. Visual Identity & Design Tokens

### A. Color Palette
* **Canvas Background:** `#08090A` (`bg-[#08090A]`) — Deep obsidian black.
* **Grid Line Pattern:** `rgba(255, 255, 255, 0.03)` — Subtle `48px x 48px` architectural graph grid overlaid across the main body.
* **Surface / Card Background:** `#0E1012` (`bg-[#0E1012]`) with `#14171A` (`hover:bg-[#14171A]`) on interactive hover.
* **Border Lines:** `#1F2428` (`border-[#1F2428]`) default `1px solid`, transitioning to `#10B981` (`hover:border-emerald-500/60`) on active/hover states.
* **Primary Typography:** `#FFFFFF` (`text-white`) for bold uppercase headings, `#9CA3AF` (`text-gray-400`) for body copy, `#6B7280` (`text-gray-500`) for secondary metadata.
* **Brand Accent (Telemetry Green):** `#10B981` (`text-emerald-400` / `bg-emerald-500`) for system statuses, section numbering (`01 //`), active badges, and terminal highlights.
* **Primary CTA Button:** Solid high-contrast white (`bg-white text-black font-mono uppercase tracking-wider hover:bg-gray-200`) with sharp corners (`rounded-none`).
* **Secondary CTA Button:** Transparent dark (`bg-transparent border border-[#2A3036] text-gray-300 font-mono uppercase tracking-wider hover:border-white hover:text-white`).

### B. Typography System
Include **Inter** (or **Space Grotesk**) for geometric headings and **JetBrains Mono** for all technical labels, navigation links, badges, and terminal blocks in `resources/views/layouts/app.blade.php`:
```html
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
```
* **Section Kicker (`01 // MODULE NAME`):** `font-mono text-xs uppercase tracking-[0.2em] text-emerald-400`
* **Hero & Section Titles:** `font-sans font-extrabold uppercase tracking-tight text-white` (`text-4xl md:text-5xl` for Hero, `text-2xl md:text-3xl` for Section Headers)
* **Card Titles:** `font-sans font-bold uppercase tracking-wide text-white text-lg`
* **Metadata / Tags / Pill Chips:** `font-mono text-[11px] uppercase tracking-wider px-2.5 py-1 bg-[#131619] border border-[#23282E] text-gray-300`

### C. Background Architectural Grid CSS
Add this utility class inside `resources/css/app.css` and apply `bg-engineering-grid` to the `<body>`:
```css
@tailwind base;
@tailwind components;
@tailwind utilities;

@layer utilities {
    .bg-engineering-grid {
        background-color: #08090A;
        background-image: 
            linear-gradient(to right, rgba(255, 255, 255, 0.03) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
        background-size: 48px 48px;
    }
}
```

---

## 2. Core Layout & Navigation (`layouts/app.blade.php`)

### Sticky Top Navbar
* **Container:** `sticky top-0 z-50 bg-[#08090A]/90 backdrop-blur-md border-b border-[#1F2428]`
* **Left (Brand Logo):**
  * Square monogram box: `w-7 h-7 border border-white/80 flex items-center justify-center font-mono text-xs font-bold text-white` containing `HC`
  * Brand Name: `font-sans font-bold text-sm tracking-wide text-white` (`HowToComSci`)
* **Center (Navigation Links):**
  * `font-mono text-xs uppercase tracking-[0.15em]`
  * Links: `CURRICULUM`, `STUDENT PERKS`, `POCKET GUIDES`, `NOTES THREAD`
  * Active link state: `text-emerald-400` with bottom indicator or bracket `[ CURRICULUM ]`
* **Right (Auth & Status Actions):**
  * **Guest:**
    * Secondary button: `LOGIN` (`border border-[#2A3036] px-3.5 py-1.5 font-mono text-xs uppercase tracking-wider text-gray-300 hover:border-white`)
    * Primary button: `GITHUB OAUTH` (`bg-white text-black px-3.5 py-1.5 font-mono text-xs font-semibold uppercase tracking-wider hover:bg-gray-200`)
  * **Authenticated User:**
    * Reputation Pill: `border border-emerald-500/40 bg-emerald-500/10 text-emerald-400 font-mono text-xs px-2.5 py-1` showing `[ {{ auth()->user()->reputation_points }} PTS • {{ strtoupper(auth()->user()->tier_badge) }} ]`
    * Dashboard Link: `DASHBOARD` (`border border-[#2A3036] px-3 py-1.5 font-mono text-xs uppercase`)
    * Admin Link (if `role === 'admin'`): `ADMIN PANEL` (`bg-white text-black px-3 py-1.5 font-mono text-xs font-semibold uppercase`)

### Footer Architecture
* **Top Divider:** `border-t border-[#1F2428] mt-24 pt-16 pb-12`
* **CTA Row (2 Columns):**
  * Left: Kicker `NEXT STEP` (`text-emerald-400 font-mono text-xs uppercase tracking-widest`), Headline `READY TO INITIALIZE YOUR COMSCI ENVIRONMENT.` (`text-2xl md:text-3xl font-extrabold uppercase text-white`), Subtitle `Curated for BINUS University Computer Science Freshmen (Sem 1 – 3).`
  * Right: Action buttons (`CURRICULUM SETUP ↓`, `BROWSE NOTES ↗`, `CLAIM STUDENT PERKS ↗`)
* **Bottom Bar:** `border-t border-[#1F2428] mt-12 pt-6 flex justify-between font-mono text-xs text-gray-500`
  * Left: `© 2026 HowToComSci • COMP6821001 Web Programming`
  * Right: `Built with Precision • Dark Terminal Architecture`

---

## 3. Page-by-Page Component Specifications

### A. Landing Page (`welcome.blade.php`)
1. **Hero Section (Split 12-Column Grid):**
   * **Left Column (7 cols):**
     * **Telemetry Spec Box** (`max-w-md border border-[#1F2428] bg-[#0E1012] p-4 mb-8 font-mono text-xs`):
       * Header row: `SYSTEM SPECIFICATION` (left, gray-400) | `● LIVE REGISTRY` (right, `text-emerald-400`)
       * Key-Value rows (`border-t border-[#1F2428] pt-2 mt-2 space-y-1.5`):
         * `TARGET TRACK` $\rightarrow$ `BINUS CS // SEM 1 – 3` (`text-emerald-400`)
         * `CORE STACK` $\rightarrow$ `C • C++ • JAVA • PYTHON • SQL` (`text-emerald-400`)
         * `TOTAL TOOLS` $\rightarrow$ `{{ $totalTools }} VERIFIED PACKAGES` (`text-emerald-400`)
         * `NOTES ARCHIVE` $\rightarrow$ `{{ $totalNotes }} UTS/UAS REPOSITORIES` (`text-emerald-400`)
         * Footer row: `BINUS UNIVERSITY • FRESHMAN HUB` | `STATUS: READY` (`text-emerald-400`)
     * **Hero Headline:** `HOW TO COMSCI` (`text-5xl md:text-6xl font-extrabold uppercase tracking-tight text-white mb-4`)
     * **Description:** `Automated environment setup, curated student developer perks, pocket survival guides, and verified UTS/UAS notes archive for Computer Science freshmen.` (`text-gray-400 text-base max-w-xl leading-relaxed mb-8`)
     * **CTA Row:**
       * Primary: `INITIALIZE SETUP ↓` (`bg-white text-black px-5 py-3 font-mono text-xs font-bold uppercase tracking-wider`)
       * Secondary: `EXPLORE NOTES ARCHIVE` (`border border-[#2A3036] text-white px-5 py-3 font-mono text-xs uppercase tracking-wider hover:border-white`)
   * **Right Column (5 cols):**
     * Interactive Terminal Preview Window (`border border-[#1F2428] bg-[#0E1012] p-5 font-mono text-xs`): displays a live mock CLI session showing `winget install MSYS2.MSYS2` and `gcc --version` success output in emerald green.
2. **Horizontal Stack Ticker Strip:**
   * Full-width bordered strip (`border-y border-[#1F2428] bg-[#0B0D0F] py-3 font-mono text-xs uppercase tracking-widest text-gray-400 overflow-x-auto whitespace-nowrap`):
   * Items separated by `•`: `MINGW-W64 (C/C++ Compiler)` • `ECLIPSE TEMURIN (JDK 21 LTS)` • `PYTHON 3.12 (AI & Data)` • `DBEAVER (MySQL Client)` • `KIRO AI STUDENT (1 Yr Free)` • `NOTION EDUCATION`
3. **Section `01 // CORE MODULES` (4-Card Architectural Grid):**
   * Header: Kicker `01 // SYSTEM ARCHITECTURE`, Title `THE FRESHMAN ENGINEERING FRAMEWORK`
   * 2x2 Grid (`grid-cols-1 md:grid-cols-2 border border-[#1F2428]` with internal `divide-y md:divide-y-0` and `1px` borders):
     * `MODULE 01`: **SEMESTER 1–3 ENVIRONMENT SETUP** (Auto-install `.bat`/`.sh` scripts & progress checklist)
     * `MODULE 02`: **BINUS STUDENT DEVELOPER PERKS** (Kiro AI, Notion Plus, GitHub Pack, JetBrains)
     * `MODULE 03`: **SURVIVAL POCKET GUIDES** (Git workflow, OS folder hygiene, optional LeetCode mental test)
     * `MODULE 04`: **VERIFIED UTS/UAS NOTES THREAD** (Crowd-sourced Notion/GDrive archive with Aslab verification & leaderboard)
4. **Section `02 // TOP CONTRIBUTORS & FEATURED NOTES`:**
   * 3-Column Card Grid (`grid-cols-1 md:grid-cols-3 gap-6`) displaying `$featuredNotes` styled like project proof cards:
     * Top Meta: `{{ $note->exam_period }}` (left, gray-500) | `{{ strtoupper($note->platform) }} • {{ $note->course->code }}` (right, `text-emerald-400 font-mono text-xs`)
     * Title: `{{ $note->title }}` (`font-bold uppercase text-white text-lg mt-2`)
     * Description + Author Tier Badge tag (`[ {{ $note->author->tier_badge }} ]`)
     * Card Footer (`border-t border-[#1F2428] pt-3 mt-4 flex justify-between font-mono text-xs`): `↗ OPEN REPOSITORY` | `▲ {{ $note->upvotes_count }}`

---

### B. Curriculum & Setup Tracker (`curriculum/index.blade.php`)
* **Header:** Kicker `01 // ENVIRONMENT PROVISIONING`, Title `CURRICULUM & SETUP TOOLS`
* **Semester Selector Tabs + Auto-Installer Control Bar:**
  * Left: Sharp rectangular tabs for `SEMESTER 01`, `SEMESTER 02`, `SEMESTER 03`. Active tab uses `bg-white text-black font-bold`, inactive uses `border border-[#1F2428] text-gray-400 hover:text-white`.
  * Right (Batch Script Generator Box): `border border-[#1F2428] bg-[#0E1012] p-3 flex items-center gap-3`:
    * Label: `AUTO-INSTALLER SCRIPT:` (`font-mono text-xs text-gray-400`)
    * Button 1: `DOWNLOAD .BAT (WIN)` (`bg-white text-black px-3 py-1.5 font-mono text-xs font-bold uppercase`)
    * Button 2: `DOWNLOAD .SH (MACOS)` (`border border-[#2A3036] text-white px-3 py-1.5 font-mono text-xs uppercase hover:border-emerald-400`)
* **Course Grouping & 2-Column Tool Cards:**
  * For each Course: Section divider showing `{{ $course->code }} // {{ strtoupper($course->name) }}` in `font-mono text-xs text-emerald-400`.
  * Grid (`grid-cols-1 md:grid-cols-2 gap-6`):
    * Card (`border border-[#1F2428] bg-[#0E1012] p-6 flex flex-col justify-between`):
      * Top Row: Category badge (`COMPILER` / `IDE`) + Locked Version Pill (`VER: {{ $tool->recommended_version }}` in `text-emerald-400 font-mono text-xs border border-emerald-500/30 px-2 py-0.5`).
      * Tool Name (`text-xl font-bold uppercase text-white mt-3`) + Short Description (`text-sm text-gray-400 mt-1`).
      * VS Code Extension Chip (if present in pivot): `EXT: {{ $tool->pivot->vscode_extension_id }}` (`font-mono text-xs bg-[#14171A] border border-[#23282E] px-2.5 py-1 inline-block mt-3 text-gray-300`).
      * **Terminal Command Block (Alpine.js OS Switcher `win` / `mac` + Copy Button):**
        * Dark box (`bg-[#060708] border border-[#1F2428] p-3 mt-4 font-mono text-xs flex justify-between items-center`):
        * Code text (`text-emerald-400 truncate`): `$ winget install ...`
        * Copy button (`text-gray-400 hover:text-white uppercase text-[11px] border border-[#2A3036] px-2 py-1`): `COPY` $\rightarrow$ `COPIED ✓`
      * **Card Footer Actions (`border-t border-[#1F2428] pt-4 mt-5 flex justify-between items-center`):**
        * Left: `OFFICIAL PORTAL ↗` (`font-mono text-xs text-gray-400 hover:text-white`)
        * Right (Authenticated Toggle Form):
          * If installed: `✓ INSTALLED` (`bg-emerald-500/15 border border-emerald-500 text-emerald-400 font-mono text-xs px-3 py-1.5`)
          * If pending: `MARK AS INSTALLED` (`border border-[#2A3036] text-gray-300 hover:border-white font-mono text-xs px-3 py-1.5`)

---

### C. BINUS Student Perks Hub (`perks/index.blade.php`)
* **Header:** Kicker `02 // EDUCATIONAL LICENSES`, Title `BINUS STUDENT DEVELOPER PERKS`
* **3-Column Card Grid (`grid-cols-1 md:grid-cols-3 gap-6`):**
  * Card (`border border-[#1F2428] bg-[#0E1012] p-6 flex flex-col justify-between`):
    * Header: Provider (`AWS / KIRO`, `NOTION`, `GITHUB`) in `font-mono text-xs text-emerald-400` + Requirement tag `@BINUS.AC.ID`.
    * Title: `{{ $perk->title }}` (`text-lg font-bold uppercase text-white mt-2`).
    * Benefit Summary (`text-sm text-gray-400 mt-2`).
    * Claim Steps Box (`bg-[#08090A] border border-[#1F2428] p-3 mt-4 font-mono text-xs text-gray-300 whitespace-pre-line`).
    * Footer (`border-t border-[#1F2428] pt-4 mt-5 flex justify-between items-center`):
      * `CLAIM PORTAL ↗` (`bg-white text-black px-3 py-1.5 font-mono text-xs font-bold uppercase`)
      * Authenticated Toggle: `✓ CLAIMED` (`text-emerald-400 font-mono text-xs`) or `MARK CLAIMED` (`text-gray-400 hover:text-white font-mono text-xs`).

---

### D. Pocket Guides (`guides/index.blade.php` & `guides/show.blade.php`)
* **Interactive Timeline / Category Layout (Inspired by "The Journey" Split View):**
  * Left Column (4 cols): Category Selector Cards (`01 // GITHUB WORKFLOW`, `02 // OS & PATH HYGIENE`, `03 // OPTIONAL: LEETCODE MENTAL TEST`) with active white border highlight (`border-white bg-[#121518]`).
  * Right Column (8 cols): Guide Cards (`border border-[#1F2428] bg-[#0E1012] p-6`) displaying `reading_time`, `OPTIONAL CHALLENGE` badge (if `is_optional`), Title, Summary, and `READ SPECIFICATION →` link to `guides.show`.
* **Article Reader (`guides/show.blade.php`):**
  * Centered terminal document container (`max-w-3xl mx-auto border border-[#1F2428] bg-[#0E1012] p-8 md:p-10`).
  * Style `<pre><code>` blocks with `bg-[#060708] border border-[#1F2428] p-4 font-mono text-xs text-emerald-400 overflow-x-auto`.

---

### E. UTS/UAS Notes Thread & Leaderboard (`notes/index.blade.php`)
* **Header:** Kicker `04 // CROWD-SOURCED KNOWLEDGE BASE`, Title `UTS & UAS NOTES REPOSITORY`
* **12-Column Asymmetric Layout:**
  * **Main Feed (8 cols):**
    * **Filter Bar (`border border-[#1F2428] bg-[#0E1012] p-4 mb-6 flex flex-wrap gap-3`):** Course Dropdown, Exam Period Filter (`ALL`, `UTS`, `UAS`, `QUIZ`), and `+ SUBMIT NOTE LINK` button (toggles Alpine.js submission drawer/form).
    * **Submission Drawer (Authenticated):** Dark form with sharp inputs (`bg-[#08090A] border border-[#2A3036] text-white font-mono text-xs focus:border-emerald-500`) validating Notion / Google Drive URLs.
    * **Note Cards (`space-y-4`):**
      * Each card (`border border-[#1F2428] bg-[#0E1012] p-5 hover:border-[#2F373E] transition`):
        * Meta line: `{{ $note->course->code }}` • `{{ $note->exam_period }}` • Platform Pill (`NOTION` / `GDRIVE`) + Verified Stamp (`✓ VERIFIED BY ASLAB` in `bg-emerald-500/10 border border-emerald-500/40 text-emerald-400 font-mono text-[11px] px-2 py-0.5`).
        * Title (`text-lg font-bold text-white mt-2`) + Description (`text-sm text-gray-400 mt-1`).
        * Author line: `UPLOADED BY {{ strtoupper($note->author->name) }}` + Tier Badge `[ {{ $note->author->tier_badge }} ]`.
        * Action Footer (`border-t border-[#1F2428] pt-3 mt-4 flex justify-between items-center`):
          * Left: `OPEN EXTERNAL NOTE ↗` (`bg-white text-black px-3.5 py-1.5 font-mono text-xs font-bold uppercase`)
          * Right: Upvote Button (`▲ UPVOTE ({{ $note->upvotes_count }})` — highlighted in `border-emerald-500 text-emerald-400` if already upvoted) + Aslab `VERIFY (+50 PTS)` button.
  * **Sidebar Leaderboard (4 cols):**
    * Card (`border border-[#1F2428] bg-[#0E1012] p-5 sticky top-20`):
      * Kicker: `LIVE LEDGER // REPUTATION` (`font-mono text-xs text-emerald-400`)
      * Title: `TOP NOTE CONTRIBUTORS` (`font-bold uppercase text-white text-base mb-4`)
      * Ranked List (`divide-y divide-[#1F2428]`): Rank `#01` – `#05`, Contributor Name, Tier Badge (`Suhu Matkul`, `Lab Savior`), and Points (`{{ $user->reputation_points }} PTS` in `font-mono text-emerald-400`).

---

### F. Authenticated Dashboard (`dashboard.blade.php`) & Admin Panel (`admin/dashboard.blade.php`)
* **User Dashboard:**
  * Top 3 Telemetry Metric Cards (`grid-cols-1 md:grid-cols-3 gap-6 mb-8`):
    1. `ENVIRONMENT READINESS`: `{{ $progressPercent }}%` with sharp horizontal emerald progress bar (`h-2 bg-[#1A1F24]` + `bg-emerald-500`).
    2. `CLAIMED STUDENT PERKS`: `{{ $claimedPerksCount }} / {{ $totalPerksCount }}`
    3. `REPUTATION & TIER`: `{{ $user->reputation_points }} PTS` (`{{ $user->tier_badge }}`)
  * Below: Quick checklist of un-installed tools and table of user's uploaded notes.
* **Admin Panel:**
  * Clean tabbed interface (`COURSES`, `TOOLS`, `PERKS`, `GUIDES`, `UNVERIFIED NOTES`) with dark monospace forms to add/manage master records.

---

## 4. Agent Execution Instructions
1. Update `resources/css/app.css` with `.bg-engineering-grid` and configure `JetBrains Mono` in `tailwind.config.js` (`fontFamily.mono`).
2. Redesign `resources/views/layouts/app.blade.php` and `resources/views/layouts/guest.blade.php` using the `#08090A` obsidian grid background and sticky monospace navbar.
3. Update all Blade templates (`welcome.blade.php`, `dashboard.blade.php`, `curriculum/index.blade.php`, `perks/index.blade.php`, `guides/index.blade.php`, `guides/show.blade.php`, `notes/index.blade.php`, and `admin/dashboard.blade.php`) strictly adhering to the sharp-edged (`rounded-none`), dark-terminal aesthetic defined above.
4. Run `npm run build` after modifying the Blade files so all Tailwind classes compile properly.