<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Guide;
use App\Models\Note;
use App\Models\Perk;
use App\Models\Tool;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin HowToComSci',
            'email' => 'admin@binus.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'reputation_points' => 600,
        ]);

        $aslab = User::create([
            'name' => 'Kak Aslab SLC',
            'email' => 'aslab@binus.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'aslab',
            'reputation_points' => 320,
        ]);

        $maba = User::create([
            'name' => 'Budi Maba B28',
            'email' => 'maba@binus.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'maba',
            'reputation_points' => 60,
        ]);

        /* ------------------------------------------------------------------ */
        /* Tools                                                              */
        /* ------------------------------------------------------------------ */

        $vscode = Tool::create([
            'name' => 'Visual Studio Code', 'slug' => 'vs-code', 'category' => 'ide',
            'recommended_version' => 'Latest Stable',
            'win_install_cmd' => 'winget install -e --id Microsoft.VisualStudioCode',
            'mac_install_cmd' => 'brew install --cask visual-studio-code',
            'official_url' => 'https://code.visualstudio.com/', 'install_type' => 'script',
            'short_description' => 'Code editor utama untuk C, C++, Python, Java, dan Web.',
        ]);

        $mingw = Tool::create([
            'name' => 'MinGW-w64 GCC (via MSYS2)', 'slug' => 'mingw-gcc', 'category' => 'compiler',
            'recommended_version' => 'GCC 13+',
            'win_install_cmd' => 'winget install -e --id MSYS2.MSYS2',
            'mac_install_cmd' => 'brew install gcc',
            'official_url' => 'https://www.msys2.org/', 'install_type' => 'script',
            'short_description' => 'Compiler C/C++ (GCC/G++) untuk Algorithm and Programming.',
        ]);

        $python = Tool::create([
            'name' => 'Python 3.12', 'slug' => 'python-312', 'category' => 'runtime',
            'recommended_version' => '3.12.x',
            'win_install_cmd' => 'winget install -e --id Python.Python.3.12',
            'mac_install_cmd' => 'brew install python@3.12',
            'official_url' => 'https://www.python.org/downloads/', 'install_type' => 'script',
            'short_description' => 'Runtime untuk Scientific Computing dan Computational Physics.',
        ]);

        $mysql = Tool::create([
            'name' => 'MySQL / XAMPP', 'slug' => 'mysql-xampp', 'category' => 'database',
            'recommended_version' => 'MySQL 8.x / XAMPP 8.2',
            'win_install_cmd' => 'winget install -e --id ApacheFriends.Xampp.8.2',
            'mac_install_cmd' => 'brew install mysql',
            'official_url' => 'https://www.apachefriends.org/download.html', 'install_type' => 'script',
            'short_description' => 'Database server lokal untuk praktikum SQL Database Technology.',
        ]);

        $dbeaver = Tool::create([
            'name' => 'DBeaver Community', 'slug' => 'dbeaver', 'category' => 'database',
            'recommended_version' => 'Latest',
            'win_install_cmd' => 'winget install -e --id dbeaver.dbeaver',
            'mac_install_cmd' => 'brew install --cask dbeaver-community',
            'official_url' => 'https://dbeaver.io/download/', 'install_type' => 'script',
            'short_description' => 'Database client GUI untuk manajemen schema dan query MySQL.',
        ]);

        $jdk = Tool::create([
            'name' => 'Java JDK 21', 'slug' => 'java-jdk-21', 'category' => 'runtime',
            'recommended_version' => '21 LTS',
            'win_install_cmd' => 'winget install -e --id Oracle.JDK.21',
            'mac_install_cmd' => 'brew install openjdk@21',
            'official_url' => 'https://www.oracle.com/java/technologies/downloads/#java21', 'install_type' => 'script',
            'short_description' => 'Java Development Kit untuk Object Oriented Programming.',
        ]);

        $eclipse = Tool::create([
            'name' => 'Eclipse IDE for Java Developers', 'slug' => 'eclipse-ide-java', 'category' => 'ide',
            'recommended_version' => 'Latest',
            'win_install_cmd' => 'winget install -e --id EclipseFoundation.EclipseIDEforJavaDevelopers',
            'mac_install_cmd' => 'brew install --cask eclipse-java',
            'official_url' => 'https://www.eclipse.org/downloads/packages/release/', 'install_type' => 'script',
            'short_description' => 'IDE utama untuk praktikum Java Object Oriented Programming.',
        ]);

        /* ------------------------------------------------------------------ */
        /* SEMESTER 1                                                         */
        /* ------------------------------------------------------------------ */

        $algo = Course::create([
            'code' => 'COMP6047001',
            'name' => 'Algorithm and Programming',
            'semester' => 1,
            'scu' => 6,
            'class_type' => 'LEC + LAB',
            'language' => 'C',
            'ide' => 'Visual Studio Code',
            'extensions' => [
                ['name' => 'C/C++ Extension Pack', 'id' => 'ms-vscode.cpptools-extension-pack'],
            ],
            'libraries' => ['stdio.h', 'stdlib.h', 'string.h', 'math.h'],
            'syllabus_topics' => [
                'Input/Output & Data Types',
                'Selection & Repetition',
                'Functions & Recursion',
                'Array, String & Pointer',
                'Struct & File Processing',
                'Sorting & Searching Algorithms',
            ],
            'description' => 'Fondasi logika pemrograman prosedural dari nol menggunakan bahasa C—mulai dari percabangan, perulangan, fungsi, array, pointer, struct, sorting/searching, hingga file processing.',
            'gradebook' => [
                ['component' => 'THEORY: ASSIGNMENT', 'weight' => '7%'],
                ['component' => 'THEORY: MID EXAM', 'weight' => '21%'],
                ['component' => 'THEORY: CASE STUDY AOL', 'weight' => '14%'],
                ['component' => 'THEORY: FINAL EXAM', 'weight' => '28%'],
                ['component' => 'LAB: QUIZ', 'weight' => '12%'],
                ['component' => 'LAB: FINAL REPORT', 'weight' => '18%'],
            ],
        ]);

        /* ------------------------------------------------------------------ */
        /* SEMESTER 2                                                         */
        /* ------------------------------------------------------------------ */

        $ds = Course::create([
            'code' => 'COMP6048001',
            'name' => 'Data Structures',
            'semester' => 2,
            'scu' => 6,
            'class_type' => 'LEC',
            'language' => 'C',
            'ide' => 'Visual Studio Code',
            'extensions' => [
                ['name' => 'C/C++ Extension Pack', 'id' => 'ms-vscode.cpptools-extension-pack'],
            ],
            'libraries' => ['stdio.h', 'stdlib.h', 'string.h', 'math.h'],
            'syllabus_topics' => [
                'Pointer & Dynamic Memory Allocation',
                'Single & Doubly Linked List',
                'Stack & Queue Implementation',
                'Hash Table & Collision Handling',
                'Binary Search Tree (BST) & AVL Tree',
                'Heap, Trie & Graph Traversal (BFS/DFS)',
            ],
            'description' => 'Konsep pengorganisasian dan manajemen memori data secara efisien—mempelajari struktur data linear maupun non-linear serta analisis kompleksitas operasinya.',
            'gradebook' => [
                ['component' => 'THEORY: ASSIGNMENT', 'weight' => '10%'],
                ['component' => 'THEORY: MID EXAM', 'weight' => '25%'],
                ['component' => 'THEORY: FINAL EXAM', 'weight' => '35%'],
                ['component' => 'LAB: QUIZ & PROJECT', 'weight' => '30%'],
            ],
        ]);

        $hci = Course::create([
            'code' => 'COMP6114001',
            'name' => 'Human and Computer Interaction',
            'semester' => 2,
            'scu' => 2,
            'class_type' => 'LAB',
            'language' => 'HTML5, CSS3, JavaScript',
            'ide' => 'Visual Studio Code',
            'extensions' => [
                ['name' => 'Live Server', 'id' => 'ritwickdey.LiveServer'],
                ['name' => 'Auto Rename Tag', 'id' => 'formulahendry.auto-rename-tag'],
                ['name' => 'Prettier', 'id' => 'esbenp.prettier-vscode'],
            ],
            'libraries' => ['Vanilla HTML5/CSS3', 'DOM Manipulation (ES6+)', 'Figma (UI Prototyping)'],
            'syllabus_topics' => [
                'Semantic HTML5 Structure',
                'CSS Flexbox & Grid Layout',
                'Responsive Media Queries',
                'DOM Events & Form Validation',
                'UI/UX Wireframing & Prototyping',
            ],
            'description' => 'Praktikum perancangan dan implementasi antarmuka pengguna web interaktif yang responsif dengan menerapkan prinsip usability dan user experience.',
            'gradebook' => [
                ['component' => 'LAB: ASSIGNMENT', 'weight' => '30%'],
                ['component' => 'LAB: MID PROJECT', 'weight' => '30%'],
                ['component' => 'LAB: FINAL PROJECT', 'weight' => '40%'],
            ],
        ]);

        $scicomp = Course::create([
            'code' => 'MATH6183001',
            'name' => 'Scientific Computing',
            'semester' => 2,
            'scu' => 2,
            'class_type' => 'LAB',
            'language' => 'Python 3',
            'ide' => 'Visual Studio Code / Jupyter Notebook',
            'extensions' => [
                ['name' => 'Python', 'id' => 'ms-python.python'],
                ['name' => 'Jupyter', 'id' => 'ms-toolsai.jupyter'],
            ],
            'libraries' => ['numpy', 'scipy', 'matplotlib'],
            'syllabus_topics' => [
                'Getting Started with Python',
                'System of Linear Equation and Regression',
                'Interpolation',
                'Root of Equations',
                'Numerical Differentiation and Integration',
                'Initial Value Problems',
            ],
            'description' => 'Implementasi metode numerik menggunakan Python untuk menyelesaikan persamaan matematika, sistem linear, interpolasi, hingga kalkulus numerik.',
            'gradebook' => [
                ['component' => 'LAB: QUIZ & TASK', 'weight' => '30%'],
                ['component' => 'LAB: MID EXAM', 'weight' => '30%'],
                ['component' => 'LAB: FINAL EXAM', 'weight' => '40%'],
            ],
        ]);

        /* ------------------------------------------------------------------ */
        /* SEMESTER 3                                                         */
        /* ------------------------------------------------------------------ */

        $ada = Course::create([
            'code' => 'COMP6049001',
            'name' => 'Algorithm Design and Analysis',
            'semester' => 3,
            'scu' => 4,
            'class_type' => 'LEC',
            'language' => 'Pseudocode / C++',
            'ide' => null,
            'extensions' => [],
            'libraries' => [],
            'syllabus_topics' => [
                'Asymptotic Notation (Big-O, Theta, Omega)',
                'Divide and Conquer',
                'Greedy Algorithms',
                'Dynamic Programming',
                'Backtracking & Branch and Bound',
                'Shortest Path, Minimum Spanning Tree & NP-Completeness',
            ],
            'description' => 'Perancangan strategi algoritma tingkat lanjut dan pembuktian matematis efisiensi waktu maupun ruang untuk menyelesaikan masalah komputasi kompleks.',
            'gradebook' => [
                ['component' => 'THEORY: ASSIGNMENT', 'weight' => '20%'],
                ['component' => 'THEORY: MID EXAM', 'weight' => '35%'],
                ['component' => 'THEORY: FINAL EXAM', 'weight' => '45%'],
            ],
        ]);

        $ai = Course::create([
            'code' => 'COMP6056001',
            'name' => 'Artificial Intelligence',
            'semester' => 3,
            'scu' => 4,
            'class_type' => 'LEC',
            'language' => 'Konseptual / Python',
            'ide' => null,
            'extensions' => [],
            'libraries' => [],
            'syllabus_topics' => [
                'Intelligent Agents & Environments',
                'Uninformed & Informed Search (BFS, DFS, A*)',
                'Adversarial Search (Minimax & Alpha-Beta Pruning)',
                'Constraint Satisfaction Problems (CSP)',
                'Propositional & First-Order Logic',
                'Bayesian Networks & Intro to Machine Learning',
            ],
            'description' => 'Fondasi kecerdasan buatan klasik hingga modern—mencakup pencarian heuristik, representasi pengetahuan, penalaran probabilistik, dan pengantar pembelajaran mesin.',
            'gradebook' => [
                ['component' => 'THEORY: ASSIGNMENT', 'weight' => '20%'],
                ['component' => 'THEORY: MID EXAM', 'weight' => '35%'],
                ['component' => 'THEORY: FINAL EXAM', 'weight' => '45%'],
            ],
        ]);

        $db = Course::create([
            'code' => 'COMP6799001',
            'name' => 'Database Technology',
            'semester' => 3,
            'scu' => 4,
            'class_type' => 'LAB',
            'language' => 'SQL (MySQL / T-SQL)',
            'ide' => 'DBeaver / XAMPP (phpMyAdmin)',
            'extensions' => [
                ['name' => 'SQLTools', 'id' => 'mtxr.sqltools'],
                ['name' => 'SQLTools MySQL/MariaDB', 'id' => 'mtxr.sqltools-driver-mysql'],
            ],
            'libraries' => ['SQL DDL & DML', 'Relational Joins & Subqueries', 'Stored Procedures & Triggers'],
            'syllabus_topics' => [
                'Entity Relationship Diagram (ERD)',
                'Database Normalization (1NF - 3NF)',
                'SQL DDL & DML Queries',
                'Multi-Table Joins & Subqueries',
                'Views, Stored Procedures & Transactions',
            ],
            'description' => 'Perancangan skema database relasional dan eksekusi query SQL tingkat lanjut untuk manipulasi data, optimasi relasi, dan integritas transaksi.',
            'gradebook' => [
                ['component' => 'LAB: ASSIGNMENT', 'weight' => '25%'],
                ['component' => 'LAB: MID EXAM', 'weight' => '35%'],
                ['component' => 'LAB: FINAL PROJECT', 'weight' => '40%'],
            ],
        ]);

        $oop = Course::create([
            'code' => 'COMP6115001',
            'name' => 'Object Oriented Programming',
            'semester' => 3,
            'scu' => 4,
            'class_type' => 'LEC + LAB',
            'language' => 'Java',
            'ide' => 'Eclipse IDE for Java Developers',
            'extensions' => [],
            'libraries' => ['Java SE JDK 21', 'java.util (ArrayList, HashMap, Scanner)', 'java.io (File Handling)'],
            'syllabus_topics' => [
                'Class, Object, Constructor & Access Modifier',
                'Encapsulation & Package Management',
                'Inheritance & Method Overriding',
                'Polymorphism, Abstract Class & Interface',
                'Exception Handling & Java Collections',
            ],
            'description' => 'Paradigma pemrograman berorientasi objek menggunakan Java—membangun arsitektur kode modular dengan pilar OOP dan manajemen koleksi data.',
            'gradebook' => [
                ['component' => 'THEORY: ASSIGNMENT', 'weight' => '15%'],
                ['component' => 'THEORY: MID EXAM', 'weight' => '25%'],
                ['component' => 'THEORY: FINAL EXAM', 'weight' => '30%'],
                ['component' => 'LAB: PROJECT', 'weight' => '30%'],
            ],
        ]);

        $phys = Course::create([
            'code' => 'SCIE6063001',
            'name' => 'Computational Physics',
            'semester' => 3,
            'scu' => 4,
            'class_type' => 'LEC + LAB',
            'language' => 'Python 3',
            'ide' => 'Visual Studio Code / Jupyter Notebook',
            'extensions' => [
                ['name' => 'Python', 'id' => 'ms-python.python'],
                ['name' => 'Jupyter', 'id' => 'ms-toolsai.jupyter'],
            ],
            'libraries' => ['numpy', 'scipy', 'matplotlib'],
            'syllabus_topics' => [
                'Numerical Kinematics & Projectile Motion',
                'Ordinary Differential Equations (Euler & Runge-Kutta)',
                'Harmonic Oscillations & Pendulum Simulation',
                'Numerical Integration in Physics',
                'Data Visualization & Physical Modeling',
            ],
            'description' => 'Pemodelan fenomena fisika menggunakan metode komputasi dan simulasi numerik berbasis Python untuk sistem mekanika, osilasi, dan persamaan diferensial.',
            'gradebook' => [
                ['component' => 'THEORY: ASSIGNMENT & EXAM', 'weight' => '50%'],
                ['component' => 'LAB: SIMULATION & PROJECT', 'weight' => '50%'],
            ],
        ]);

        /* ------------------------------------------------------------------ */
        /* Course ⇄ Tool relations                                            */
        /* ------------------------------------------------------------------ */

        $algo->tools()->attach([
            $vscode->id => ['is_mandatory' => true, 'vscode_extension_id' => 'ms-vscode.cpptools-extension-pack', 'usage_note' => 'C/C++ Extension Pack untuk IntelliSense dan debugging.'],
            $mingw->id => ['is_mandatory' => true, 'vscode_extension_id' => null, 'usage_note' => 'Pastikan gcc/g++ dapat dipanggil dari terminal.'],
        ]);

        $ds->tools()->attach([
            $vscode->id => ['is_mandatory' => true, 'vscode_extension_id' => 'ms-vscode.cpptools-extension-pack', 'usage_note' => 'C/C++ Extension Pack untuk implementasi struktur data di C.'],
            $mingw->id => ['is_mandatory' => true, 'vscode_extension_id' => null, 'usage_note' => 'Compiler GCC untuk build & run kode C/C++.'],
        ]);

        $hci->tools()->attach([
            $vscode->id => ['is_mandatory' => true, 'vscode_extension_id' => 'ritwickdey.LiveServer', 'usage_note' => 'Live Server untuk preview HTML/CSS/JS.'],
        ]);

        $scicomp->tools()->attach([
            $python->id => ['is_mandatory' => true, 'vscode_extension_id' => null, 'usage_note' => 'Gunakan Python 3.12 dan install numpy/scipy/matplotlib via pip.'],
            $vscode->id => ['is_mandatory' => true, 'vscode_extension_id' => 'ms-python.python', 'usage_note' => 'Extension Python + Jupyter untuk notebook praktikum.'],
        ]);

        $db->tools()->attach([
            $mysql->id => ['is_mandatory' => true, 'vscode_extension_id' => null, 'usage_note' => 'Jalankan MySQL service (XAMPP/MySQL) sebelum praktikum.'],
            $dbeaver->id => ['is_mandatory' => true, 'vscode_extension_id' => null, 'usage_note' => 'Gunakan untuk koneksi ke MySQL dan eksekusi query.'],
        ]);

        $oop->tools()->attach([
            $jdk->id => ['is_mandatory' => true, 'vscode_extension_id' => null, 'usage_note' => 'Set JAVA_HOME dan pastikan `java -version` menampilkan JDK 21.'],
            $eclipse->id => ['is_mandatory' => true, 'vscode_extension_id' => null, 'usage_note' => 'IDE utama untuk praktikum Java.'],
        ]);

        $phys->tools()->attach([
            $python->id => ['is_mandatory' => true, 'vscode_extension_id' => null, 'usage_note' => 'Install numpy/scipy/matplotlib via pip.'],
            $vscode->id => ['is_mandatory' => true, 'vscode_extension_id' => 'ms-toolsai.jupyter', 'usage_note' => 'Jupyter extension untuk simulasi dan visualisasi.'],
        ]);

        /* ------------------------------------------------------------------ */
        /* Perks                                                              */
        /* ------------------------------------------------------------------ */

        Perk::create([
            'title' => 'BINUS Library E-Book',
            'slug' => 'binus-library-ebook',
            'provider' => 'BINUS Library & Knowledge Center',
            'benefit_summary' => 'Akses ribuan e-book, jurnal, dan database akademik untuk kebutuhan kuliah Computer Science.',
            'claim_steps' => "1. Buka portal BINUS Library.\n2. Login memakai akun BINUSIAN.\n3. Cari e-book/jurnal dan ikuti panduan akses off-campus.",
            'claim_url' => 'https://library.binus.ac.id/',
        ]);
        Perk::create([
            'title' => 'Kiro AI Student (1 Tahun Gratis)',
            'slug' => 'kiro-ai-student',
            'provider' => 'AWS / Kiro',
            'benefit_summary' => 'Akses penuh agentic AI IDE Kiro selama 1 tahun menggunakan email mahasiswa.',
            'claim_steps' => "1. Buka portal Kiro Student Program.\n2. Daftar menggunakan email @binus.ac.id.\n3. Lakukan verifikasi dokumen/email kampus.",
            'claim_url' => 'https://kiro.dev/',
        ]);
        Perk::create([
            'title' => 'Notion Education (4 Tahun)',
            'slug' => 'notion-for-education',
            'provider' => 'Notion',
            'benefit_summary' => 'Gratis paket Notion Plus/Education selama 4 tahun untuk catatan kuliah — hemat ±Rp 8.800.000.',
            'claim_steps' => "1. Buat akun Notion dengan email @binus.ac.id.\n2. Masuk ke Settings & Members -> Plans.\n3. Pilih 'Get free education plan' dan verifikasi email kampus.\n4. Konfirmasi masa aktif 4 tahun di halaman billing.",
            'claim_url' => 'https://www.notion.so/product/notion-for-education',
        ]);
        Perk::create([
            'title' => 'Figma Education (4 Tahun)',
            'slug' => 'figma-education',
            'provider' => 'Figma',
            'benefit_summary' => 'Gratis akses Figma Professional/Education selama 4 tahun untuk desain UI/UX — hemat ±Rp 14.100.000.',
            'claim_steps' => "1. Buka Figma Education dan daftar dengan email @binus.ac.id.\n2. Unggah bukti status mahasiswa (KTM/Binusian Card).\n3. Tunggu verifikasi 1-3 hari kerja.",
            'claim_url' => 'https://www.figma.com/education/',
        ]);
        Perk::create([
            'title' => 'Gemini Plus (1 Tahun)',
            'slug' => 'gemini-plus-student',
            'provider' => 'Google',
            'benefit_summary' => 'Akses Gemini Advanced/Google AI Pro gratis 1 tahun untuk produktivitas kuliah — hemat ±Rp 900.000.',
            'claim_steps' => "1. Buka halaman Google AI Pro for Students.\n2. Login dengan akun Google kampus @binus.ac.id.\n3. Ikuti verifikasi mahasiswa dan aktifkan paket 1 tahun.",
            'claim_url' => 'https://gemini.google/students/',
        ]);
        Perk::create([
            'title' => 'OneDrive 100 GB (1 Tahun)',
            'slug' => 'onedrive-100gb',
            'provider' => 'Microsoft',
            'benefit_summary' => 'Penyimpanan OneDrive 100 GB gratis selama 1 tahun untuk file kuliah dan proyek — hemat ±Rp 320.000.',
            'claim_steps' => "1. Login ke portal Microsoft 365 Education dengan akun kampus.\n2. Buka halaman penyimpanan OneDrive.\n3. Aktifkan paket 100 GB sesuai instruksi kampus.",
            'claim_url' => 'https://www.microsoft.com/microsoft-365/onedrive/online-cloud-storage',
        ]);
        Perk::create([
            'title' => 'Microsoft Azure Student ($100 Credit)',
            'slug' => 'microsoft-azure-student',
            'provider' => 'Microsoft Azure',
            'benefit_summary' => 'Kredit Azure senilai $100 untuk VM, database, dan layanan cloud tanpa kartu kredit.',
            'claim_steps' => "1. Buka Azure for Students dan daftar dengan email @binus.ac.id.\n2. Verifikasi status mahasiswa.\n3. Klaim kredit $100 tanpa kartu kredit.",
            'claim_url' => 'https://azure.microsoft.com/en-us/free/students/',
        ]);
        Perk::create([
            'title' => 'GitHub Student Developer Pack',
            'slug' => 'github-student-pack',
            'provider' => 'GitHub',
            'benefit_summary' => 'Gratis GitHub Copilot Pro, domain .me/.tech 1 tahun, dan kredit cloud.',
            'claim_steps' => "1. Tambahkan email @binus.ac.id di pengaturan akun GitHub.\n2. Buka GitHub Education dan unggah foto Binusian Card.\n3. Tunggu approval 1-3 hari.",
            'claim_url' => 'https://education.github.com/pack',
        ]);

        /* ------------------------------------------------------------------ */
        /* Guides                                                             */
        /* ------------------------------------------------------------------ */

        Guide::create([
            'title' => 'KENAPA MAHASISWA CS WAJIB PUNYA GITHUB & CHEAT SHEET DASAR',
            'slug' => 'kenapa-mahasiswa-cs-wajib-punya-github',
            'category' => 'github',
            'reading_time' => '5',
            'summary' => 'Berhenti mengirim file tugas_final_revisi2.zip lewat chat grup. Pelajari alur init, commit, branch, dan .gitignore.',
            'content_markdown' => "### Kenapa GitHub Penting?\n\n1. **Version Control:** Menyelamatkan kode yang rusak saat ngoding H-1 deadline.\n2. **Kolaborasi Kelompok:** Menggabungkan kode proyek AOL tanpa saling menimpa file.\n3. **Portofolio CV:** Rekruter bisa melihat aktivitas commit dan konsistensi belajarmu sejak Semester 1.\n\n### Alur Kerja Singkat\n\n1. **Clone** repo jika sudah ada, atau **init** jika project baru.\n2. Buat branch kerja agar `main` tetap aman.\n3. Kerjakan perubahan, lalu `add` dan `commit`.\n4. `pull` update terbaru, baru `push` ke GitHub.\n\n### Cheat Sheet Perintah Dasar\n\n```bash\ngit init\ngit clone <url-repository>\ngit status\ngit add .\ngit commit -m 'feat: tambah fitur login'\ngit pull origin main\ngit push origin main\ngit checkout -b feature/nama-fitur\ngit log --oneline\n```\n\n### Penjelasan Perintah\n\n* `git init` — Membuat repository Git lokal di folder project. Cukup sekali saat memulai project baru.\n* `git clone <url>` — Menyalin repository dari GitHub ke komputer, lengkap dengan riwayat commit. Dipakai saat pertama kali mengambil tugas kelompok.\n* `git status` — Melihat file yang berubah, sudah masuk staging, atau belum dilacak Git.\n* `git add .` — Memasukkan semua perubahan ke staging area sebelum disimpan sebagai commit.\n* `git commit -m 'pesan'` — Menyimpan snapshot perubahan ke riwayat Git dengan pesan singkat.\n* `git pull origin main` — Mengambil update terbaru dari GitHub dan menggabungkannya ke branch lokal. Lakukan sebelum push.\n* `git push origin main` — Mengirim commit lokal ke repository GitHub.\n* `git checkout -b feature/nama-fitur` — Membuat branch baru sekaligus berpindah ke branch tersebut.\n* `git log --oneline` — Menampilkan riwayat commit secara ringkas.\n\n### Kapan Pakai `init` vs `clone`?\n\n* **`git init`** untuk project baru yang belum ada di GitHub.\n* **`git clone`** untuk project yang sudah ada di GitHub, misalnya repo tugas kelompok.\n\n### Template `.gitignore` Wajib\n\n```gitignore\n*.exe\n*.o\n*.class\n__pycache__/\n.env\n```\n\n> Simpan `.gitignore` di root project agar file kompilasi, cache, dan konfigurasi lokal tidak ikut ter-commit. Kalau file terlanjur masuk, jalankan `git rm --cached nama_file` lalu commit ulang.",
            'is_optional' => false,
            'sort_order' => 1,
        ]);
        Guide::create([
            'title' => 'SHORTCUT PENTING UNTUK CODING',
            'slug' => 'shortcut-penting-untuk-coding',
            'category' => 'shortcuts',
            'reading_time' => '5',
            'summary' => 'Kumpulan shortcut navigasi, seleksi, editing, pencarian, dan debugging yang bikin ngoding jauh lebih cepat.',
            'content_markdown' => "### Cheat Sheet Ringkas\n\n```text\nHome / End                 awal / akhir baris\nPage Up / Page Down        gulir satu layar\nCtrl+D                     pilih kemunculan berikutnya\nCtrl+Shift+L               pilih semua kemunculan\nAlt+Up/Down                pindah baris\nShift+Alt+Down/Up          duplikat baris\nCtrl+/                     toggle komentar\nF5 / F9 / F10 / F11        debugging\n```\n\n### Navigasi Dasar\n\n* `Home` — Pindah ke awal baris.\n* `End` — Pindah ke akhir baris.\n* `Ctrl+Home` — Pindah ke awal file.\n* `Ctrl+End` — Pindah ke akhir file.\n* `Page Up` — Gulir naik satu layar.\n* `Page Down` — Gulir turun satu layar.\n* `Ctrl+Left/Right` — Geser kursor per kata.\n* `Ctrl+G` — Lompat ke nomor baris tertentu.\n\n> Di laptop, `Home`, `End`, `Page Up`, dan `Page Down` kadang harus ditekan bersama `Fn`.\n\n### Seleksi Teks\n\n* `Shift+Arrow` — Seleksi per karakter.\n* `Ctrl+Shift+Arrow` — Seleksi per kata.\n* `Shift+Home/End` — Seleksi sampai awal/akhir baris.\n* `Ctrl+Shift+Home/End` — Seleksi sampai awal/akhir file.\n* `Shift+Page Up/Down` — Seleksi satu layar ke atas/bawah.\n* `Ctrl+A` — Seleksi seluruh isi file.\n\n### Editing Cepat\n\n* `Ctrl+D` — Pilih kemunculan berikutnya dari kata yang sama. Tekan berulang untuk multi-cursor.\n* `Ctrl+Shift+L` — Pilih semua kemunculan kata yang sedang dipilih.\n* `Ctrl+Alt+Down/Up` — Tambah cursor di bawah/atas.\n* `Alt+Click` — Tambah cursor manual di posisi klik.\n* `Alt+Up/Down` — Pindahkan baris ke atas/bawah.\n* `Shift+Alt+Down/Up` — Duplikat baris ke bawah/atas.\n* `Ctrl+Shift+K` — Hapus satu baris.\n* `Ctrl+Enter` / `Ctrl+Shift+Enter` — Sisipkan baris baru di bawah/atas.\n* `Tab` / `Shift+Tab` — Indent/outdent baris terpilih.\n* `Ctrl+/` — Toggle komentar baris.\n* `Ctrl+Z` / `Ctrl+Y` — Undo/redo.\n* `Ctrl+Backspace` / `Ctrl+Delete` — Hapus kata di kiri/kanan kursor.\n\n### Pencarian & File\n\n* `Ctrl+P` — Quick Open untuk membuka file berdasarkan nama.\n* `Ctrl+Shift+P` — Command Palette untuk menjalankan hampir semua perintah VS Code.\n* `Ctrl+F` — Cari teks di file aktif.\n* `Ctrl+H` — Replace teks di file aktif.\n* `Ctrl+Shift+F` — Cari teks di seluruh project.\n* `Ctrl+B` — Toggle sidebar.\n* `Ctrl+W` / `Ctrl+Shift+T` — Tutup tab / buka ulang tab yang tertutup.\n* `Ctrl+Tab` / `Ctrl+PageUp/PageDown` — Pindah antar tab.\n* `F12` / `Alt+F12` / `Shift+F12` — Go to definition / peek definition / find references.\n* `F2` — Rename symbol secara konsisten di seluruh file.\n\n### Terminal & Debugging\n\n* `Ctrl + Backtick` — Buka/tutup terminal terintegrasi (tombol di bawah Esc).\n* `Ctrl+Shift + Backtick` — Buat terminal baru.\n* `F5` — Start/continue debugging.\n* `F9` — Toggle breakpoint.\n* `F10` — Step over.\n* `F11` — Step into.\n* `Shift+F11` — Step out.\n\n> Kalau lupa shortcut, buka Command Palette (`Ctrl+Shift+P`) lalu cari nama perintahnya.",
            'is_optional' => false,
            'sort_order' => 2,
        ]);
        Guide::create([
            'title' => 'TERMINAL DASAR, SYSTEM PATH & ATURAN PENAMAAN FOLDER',
            'slug' => 'terminal-dasar-system-path-penamaan-folder',
            'category' => 'os_hygiene',
            'reading_time' => '4',
            'summary' => 'Hindari error klasik \'gcc is not recognized\' dan bug path file tidak terbaca saat praktikum.',
            'content_markdown' => "### Kenapa Error Path Sering Terjadi?\n\nCompiler dan Python mencari program lewat **PATH**. Kalau folder `bin` belum terdaftar, terminal akan bilang `gcc is not recognized` atau `python: command not found` walaupun aplikasinya sudah terinstall.\n\n### Aturan Penamaan Folder\n\n* **Jangan pakai spasi:** Gunakan `snake_case` atau `kebab-case`, misalnya `algo_sem1` atau `algo-sem1`.\n* **Hindari karakter aneh:** Jangan gunakan `#`, `%`, `&`, atau emoji pada nama folder proyek.\n* **Simpan di path pendek:** Contoh `D:/Kuliah/algo_sem1` lebih aman daripada folder bertingkat yang sangat dalam.\n* **Munculkan ekstensi file:** Di Windows Explorer, aktifkan **View -> Show -> File name extensions** agar `tugas.c` tidak diam-diam menjadi `tugas.c.txt`.\n\n### Absolute vs Relative Path\n\n* **Absolute path** dimulai dari drive/root, contoh `D:/Kuliah/algo_sem1/main.c`.\n* **Relative path** dihitung dari folder terminal saat ini, contoh `./main.c` atau `../latihan`.\n* Gunakan `pwd` (macOS/Linux) atau `cd` tanpa argumen (Windows) untuk melihat posisi folder saat ini.\n\n### Navigasi Dasar CLI\n\n```bash\npwd                 # macOS/Linux: lihat folder aktif\ncd algo_sem1        # masuk folder\ncd ..               # naik satu level\nls                  # macOS/Linux: lihat isi folder\ndir                 # Windows: lihat isi folder\nmkdir latihan       # buat folder baru\ncat main.c          # macOS/Linux: lihat isi file\ntype main.c         # Windows: lihat isi file\n```\n\n### Menambahkan MinGW ke PATH (Windows)\n\n1. Cari folder `bin` dari instalasi MinGW/MSYS2, misalnya `C:/msys64/mingw64/bin`.\n2. Buka **Environment Variables** dan edit variabel `Path`.\n3. Tambahkan path folder `bin` tersebut, lalu simpan.\n4. Buka terminal baru dan jalankan `gcc --version` untuk memastikan compiler terbaca.\n\n> Kalau `gcc --version` masih gagal, tutup semua terminal VS Code lalu buka ulang agar PATH baru terbaca.\n\n### Isolasi Library Python dengan venv\n\n```bash\npython -m venv venv\nvenv\\Scripts\\activate     # Windows\nsource venv/bin/activate  # macOS/Linux\npip install numpy scipy matplotlib\npip freeze > requirements.txt\ndeactivate\n```\n\nPenjelasan singkat:\n\n* `python -m venv venv` — Membuat folder environment Python khusus project.\n* `activate` — Mengaktifkan venv agar `pip` menginstall library ke folder project, bukan global.\n* `pip freeze > requirements.txt` — Menyimpan daftar library dan versinya.\n* `pip install -r requirements.txt` — Memasang ulang library yang sama di komputer lain.\n* `deactivate` — Keluar dari venv.\n\n> Selalu aktifkan `venv` sebelum `pip install` agar library mata kuliah tidak saling bentrok.",
            'is_optional' => false,
            'sort_order' => 3,
        ]);
        Guide::create([
            'title' => 'BERHENTI SPAM PRINTF: CARA PAKAI BREAKPOINT & WATCH VARIABLE',
            'slug' => 'berhenti-spam-printf-breakpoint-watch-variable',
            'category' => 'debugging',
            'reading_time' => '5',
            'summary' => 'Lacak penyebab infinite loop dan salah logika variabel secara presisi menggunakan debugger bawaan IDE.',
            'content_markdown' => "### Kenapa `printf` Berulang Kurang Efektif?\n\nMenambahkan `printf` atau `System.out.println` di banyak baris memang cepat, tetapi membuat kode kotor, sulit dibersihkan, dan tidak menunjukkan state program secara utuh. Untuk bug seperti infinite loop atau index array yang salah, debugger jauh lebih presisi.\n\n### Kenali Tiga Jenis Bug\n\n* **Syntax error:** Kode tidak bisa dikompilasi karena salah tanda baca atau struktur.\n* **Runtime error:** Program berhenti saat berjalan, misalnya division by zero atau null pointer.\n* **Logic error:** Program berjalan tetapi hasilnya salah, misalnya off-by-one pada loop.\n\n### Memasang Breakpoint\n\n1. Buka file yang ingin diperiksa di VS Code atau Eclipse.\n2. Klik area kosong di kiri nomor baris hingga muncul titik merah.\n3. Jalankan **Start Debugging (F5)**.\n4. Program akan berhenti tepat di baris tersebut sebelum dieksekusi.\n\n### Kontrol Debugger\n\n* **Continue (F5):** Lanjut ke breakpoint berikutnya.\n* **Step Over (F10):** Jalankan baris saat ini dan berhenti di baris berikutnya. Gunakan untuk melewati fungsi yang sudah yakin benar.\n* **Step Into (F11):** Masuk ke dalam fungsi yang dipanggil. Gunakan saat curiga bug berasal dari fungsi lain.\n* **Step Out (Shift+F11):** Selesaikan fungsi saat ini dan kembali ke pemanggilnya.\n* **Restart:** Ulangi sesi debugging dari awal.\n* **Stop:** Hentikan sesi debugging.\n\n### Panel Penting Saat Debugging\n\n* **Variables:** Melihat nilai variabel di scope saat ini.\n* **Watch:** Memantau variabel tertentu setiap langkah.\n* **Call Stack:** Melihat urutan fungsi yang sedang dieksekusi.\n* **Evaluate Expression:** Menjalankan ekspresi sederhana tanpa mengubah kode.\n\n### Contoh Kasus: Infinite Loop\n\n```c\nint total = 0;\nfor (int i = 0; i < n; i++) {\n    total += data[i];\n}\n```\n\nPasang breakpoint di dalam loop, lalu periksa `i`, `n`, dan `data[i]` di panel Watch. Jika `i` tidak berubah, cek apakah ada `i++` yang hilang atau kondisi loop yang salah.\n\n### Checklist Debugging\n\n1. **Reproduksi** bug dengan input yang sama.\n2. **Isolasi** bagian kode yang paling mungkin bermasalah.\n3. **Inspeksi** nilai variabel lewat breakpoint dan watch.\n4. **Perbaiki** satu hal pada satu waktu.\n5. **Verifikasi** dengan test case normal dan edge case.\n\n> Jika loop tidak pernah berhenti, periksa nilai `i`, kondisi `i < n`, dan perubahan `n` di panel Watch sebelum menambah `printf` baru.",
            'is_optional' => false,
            'sort_order' => 4,
        ]);
        Guide::create([
            'title' => 'SETUP EKSTENSI VS CODE WAJIB BIAR NGODING LEBIH NYAMAN & MINIM TYPO',
            'slug' => 'setup-ekstensi-vs-code-wajib',
            'category' => 'vscode',
            'reading_time' => '3',
            'summary' => 'Kumpulan ekstensi Quality-of-Life untuk ikon folder, deteksi error inline, dan kerapian indentasi tanpa ketergantungan AI.',
            'content_markdown' => "### Kenapa Menunda AI Autocomplete di Sem 1-2?\n\nDi Semester 1-2, fokus utama adalah membangun **muscle memory** logika dan sintaks untuk ujian SOCS. Terlalu bergantung pada AI autocomplete membuat kamu kesulitan menulis kode tanpa bantuan saat ujian. Gunakan ekstensi Quality-of-Life berikut yang membantu kerapian tanpa menggantikan proses berpikir.\n\n### Ekstensi QoL Wajib\n\n```bash\ncode --install-extension PKief.material-icon-theme\ncode --install-extension usernamehw.errorlens\ncode --install-extension oderwat.indent-rainbow\ncode --install-extension esbenp.prettier-vscode\ncode --install-extension aaron-bond.better-comments\n```\n\n* **Material Icon Theme:** Ikon folder dan file agar struktur project mudah dibaca.\n* **Error Lens:** Menampilkan error dan warning langsung di baris kode.\n* **Indent-Rainbow:** Mewarnai tingkat indentasi untuk mendeteksi blok yang tidak sejajar.\n* **Prettier:** Merapikan format kode secara konsisten.\n* **Better Comments:** Membedakan komentar penting, TODO, dan catatan dengan warna.\n\n> Shortcut navigasi, seleksi, editing, pencarian, dan debugging lengkap ada di panduan **Shortcut Penting untuk Coding**.\n\n### Setting yang Disarankan\n\n1. Buka **Settings** lalu cari `Editor: Format On Save`.\n2. Aktifkan opsi tersebut.\n3. Pastikan **Default Formatter** diatur ke Prettier untuk bahasa yang kamu gunakan.\n4. Aktifkan `Editor: Render Whitespace` agar spasi dan tab terlihat.\n5. Atur `Editor: Tab Size` ke 2 atau 4 sesuai konvensi mata kuliah.\n\nContoh isi `.vscode/settings.json`:\n\n```text\neditor.formatOnSave = true\neditor.tabSize = 4\neditor.renderWhitespace = all\neditor.wordWrap = on\neditor.defaultFormatter = esbenp.prettier-vscode\n```\n\n> Tujuan ekstensi ini adalah mengurangi typo dan noise visual, bukan menulis kode menggantikanmu.",
            'is_optional' => false,
            'sort_order' => 5,
        ]);
        Guide::create([
            'title' => 'OPSIONAL: TES MENTAL ALGORITMA DI LEETCODE SETELAH SOCS',
            'slug' => 'opsional-leetcode-mental-test',
            'category' => 'leetcode',
            'reading_time' => '4',
            'summary' => 'Latihan problem solving standar industri di luar kewajiban kampus untuk mengasah logika struktur data.',
            'content_markdown' => "### SOCS Dulu, LeetCode Kemudian\n\nPlatform kampus seperti SOCS sudah cukup untuk memenuhi kebutuhan nilai mata kuliah. LeetCode bukan kewajiban, tetapi berguna sebagai **latihan tambahan** untuk membiasakan diri dengan pola soal teknis standar industri.\n\n### Link Resmi\n\n* Situs utama: [LeetCode](https://leetcode.com/)\n* Kumpulan soal: [LeetCode Problemset](https://leetcode.com/problemset/)\n* Study plan: [Top Interview 150](https://leetcode.com/studyplan/top-interview-150/)\n\n### Cara Memulai\n\n1. Buka [LeetCode Problemset](https://leetcode.com/problemset/) dan buat akun dengan bahasa utama: **C++** atau **Python**.\n2. Mulai dari kategori **Easy** agar tidak langsung frustrasi.\n3. Kerjakan satu soal sampai selesai, baru lihat diskusi.\n4. Catat pola yang sering muncul, bukan hanya jawabannya.\n\n### Pola Latihan yang Sehat\n\n1. Baca soal dan tentukan input/output.\n2. Cek contoh, constraint, dan edge case.\n3. Tulis solusi brute force terlebih dahulu.\n4. Optimasi jika perlu, lalu hitung kompleksitas waktu dan ruang.\n5. Bandingkan dengan editorial setelah mencoba sendiri.\n\n### Roadmap Bertahap\n\n* **Semester 1 — Array, String & Hashing:** Manipulasi array, pencarian sederhana, frekuensi karakter, dan penggunaan hash map.\n* **Semester 2 — Two Pointers, Sliding Window, Stack, Queue & Linked List:** Pointer ganda, jendela geser, operasi stack/queue, dan traversal linked list.\n* **Semester 3 — Binary Search, Tree, Graph Dasar & Dynamic Programming Dasar:** Pembagian ruang pencarian, traversal tree, BFS/DFS, dan optimasi rekurens sederhana.\n\n### Ritme Latihan yang Sehat\n\n```text\nTarget: 2-3 soal Easy per minggu\nDurasi: 30-45 menit per soal\nFokus: pahami pola, bukan hafal jawaban\nReview: tulis ulang solusi 2-3 hari kemudian\n```\n\n> Jika sudah mentok lebih dari 45 menit, baca editorial lalu tulis ulang solusinya tanpa melihat. Konsistensi lebih penting daripada jumlah soal.",
            'is_optional' => true,
            'sort_order' => 6,
        ]);

        /* ------------------------------------------------------------------ */
        /* Sample note                                                        */
        /* ------------------------------------------------------------------ */

        Note::create([
            'user_id' => $maba->id,
            'course_id' => $algo->id,
            'title' => 'Rangkuman Lengkap Pointer, Struct & File Processing (C)',
            'exam_period' => 'UAS',
            'platform' => 'notion',
            'external_url' => 'https://www.notion.so/Rangkuman-Algo-UAS-Sample',
            'description' => 'Catatan lengkap beserta contoh tracing memory pointer dan soal latihan sorting.',
            'upvotes_count' => 18,
            'is_verified' => true,
            'verified_by' => $aslab->id,
        ]);

        /* ------------------------------------------------------------------ */
        /* Curated community notes (Operating System / ADA / HIMTI Sem 2)     */
        /* ------------------------------------------------------------------ */

        $this->call(CuratedNotesSeeder::class);
    }
}
