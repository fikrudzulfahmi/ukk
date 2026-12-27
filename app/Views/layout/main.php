<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'UKK System' ?> | E-UKK TSM</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Red+Hat+Mono:wght@500;600&family=Wix+Madefor+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/ukk.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/ukk.css') ?: '20261227' ?>">

    <!-- jQuery & DataTables loaded cleanly once in <head> for early use by child views -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <style>
        :root {
            --sidebar-width: 264px;
            --sidebar-collapsed-width: 84px;
            --transition-speed: .24s;
        }

        /* ---------------- SIDEBAR (EXACT STITCH SAGE & OCHRE) ---------------- */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            z-index: 1030;
            display: flex;
            flex-direction: column;
            background: var(--uk-brand-container, #3D524D);
            color: var(--uk-brand-on-container, #E8F1EE);
            border-radius: 0 24px 24px 0;
            transition: width var(--transition-speed) cubic-bezier(.4, 0, .2, 1), left var(--transition-speed) ease;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(38, 59, 54, 0.5);
            backdrop-filter: blur(2px);
            z-index: 1025;
        }

        .sidebar-backdrop.show {
            display: block;
        }

        .sidebar-scroll-area {
            flex: 1 1 auto;
            overflow-y: auto;
            overflow-x: hidden;
            padding-bottom: 1rem;
            scrollbar-width: thin;
            scrollbar-color: rgba(232, 241, 238, 0.25) transparent;
        }

        .sidebar-scroll-area::-webkit-scrollbar { width: 4px; }
        .sidebar-scroll-area::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll-area::-webkit-scrollbar-thumb { background: rgba(232, 241, 238, 0.25); border-radius: 10px; }

        /* Centered dark-teal brand header matching Stitch */
        .sidebar-brand {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: .55rem;
            padding: 1.55rem 1rem 1.2rem;
            background: var(--uk-brand, #263B36);
            border-radius: 0 24px 0 0;
            overflow: hidden;
        }

        .brand-mark {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            padding: 3px;
            display: grid;
            place-items: center;
            background: rgba(255, 255, 255, 0.08);
            border: 2px solid var(--uk-gold, #D4A434);
            color: var(--uk-gold, #D4A434);
            flex-shrink: 0;
        }

        .brand-mark .material-symbols-outlined {
            font-size: 30px;
            color: var(--uk-gold, #D4A434);
            font-variation-settings: 'FILL' 1, 'wght' 500, 'GRAD' 0, 'opsz' 24;
        }

        .brand-copy { line-height: 1.22; min-width: 0; width: 100%; }
        .brand-copy .brand-title {
            font-family: 'Wix Madefor Display', sans-serif;
            font-size: .95rem;
            font-weight: 700;
            color: #FFFFFF;
            letter-spacing: .04em;
            text-transform: uppercase;
            display: block;
        }
        .brand-copy .brand-sub {
            font-size: .75rem;
            color: rgba(232, 241, 238, 0.78);
            font-weight: 400;
        }

        /* Inside-corner collapse / close button matching Stitch */
        .btn-sidebar-toggle {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: none;
            background: var(--uk-brand-container, #3D524D);
            color: var(--uk-brand-on-container, #E8F1EE);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color .16s ease, color .16s ease;
        }

        .btn-sidebar-toggle:hover {
            background: var(--uk-gold, #D4A434);
            color: var(--uk-on-gold, #261900);
        }

        .btn-sidebar-toggle .material-symbols-outlined {
            font-size: 17px;
        }

        /* Event Aktif Card */
        .event-card-wrapper { padding: 1rem 1rem .65rem; }

        .event-card {
            border-radius: 14px;
            padding: .78rem .9rem;
            background: var(--uk-brand, #263B36);
        }

        .event-card .ec-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: .64rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: rgba(232, 241, 238, 0.76);
            margin-bottom: .3rem;
        }

        .event-card .ec-label .uk-dot {
            width: 8px;
            height: 8px;
            background: #22c55e;
        }

        .event-card .ec-name {
            font-size: .84rem;
            font-weight: 600;
            color: #FFFFFF;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin: 0 0 .15rem;
        }

        .event-card .ec-year {
            font-size: .74rem;
            font-weight: 400;
            color: rgba(232, 241, 238, 0.78);
        }

        /* Nav with exact Stitch seamless active tab cutout */
        .sidebar .nav { padding: 0 0 0 1rem; }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .52rem 1rem;
            margin: .1rem 1rem .1rem 0;
            border-radius: 10px;
            color: var(--uk-brand-on-container, #E8F1EE);
            font-size: .88rem;
            font-weight: 400;
            white-space: nowrap;
            position: relative;
            transition: background-color .16s ease, color .16s ease;
        }

        .sidebar .nav-link .material-symbols-outlined {
            font-size: 20px;
            color: var(--uk-gold, #D4A434);
            flex-shrink: 0;
            transition: color .16s ease;
        }

        .sidebar .nav-link:hover {
            background: var(--uk-brand, #263B36);
            color: #FFFFFF;
        }

        .sidebar .nav-link.active {
            background: var(--uk-canvas, #E4ECEA);
            color: var(--uk-brand, #263B36) !important;
            font-weight: 600;
            border-radius: 9999px 0 0 9999px;
            margin-right: 0;
            padding: .68rem 1rem;
        }

        .sidebar .nav-link.active .material-symbols-outlined {
            color: var(--uk-brand, #263B36) !important;
            font-variation-settings: 'FILL' 1, 'wght' 500, 'GRAD' 0, 'opsz' 24;
        }

        .sidebar .nav-link.active::before,
        .sidebar .nav-link.active::after {
            content: "";
            position: absolute;
            right: 0;
            width: 24px;
            height: 24px;
            pointer-events: none;
        }

        .sidebar .nav-link.active::before {
            top: -24px;
            border-bottom-right-radius: 24px;
            box-shadow: 8px 8px 0 8px var(--uk-canvas, #E4ECEA);
        }

        .sidebar .nav-link.active::after {
            bottom: -24px;
            border-top-right-radius: 24px;
            box-shadow: 8px -8px 0 8px var(--uk-canvas, #E4ECEA);
        }

        .section-label {
            padding: .95rem .75rem .28rem;
            font-size: .64rem;
            font-weight: 600;
            letter-spacing: .09em;
            text-transform: uppercase;
            color: rgba(232, 241, 238, 0.62);
            white-space: nowrap;
        }

        /* Sidebar bottom motif & logout */
        .sidebar-footer {
            border-top: 1px solid rgba(38, 59, 54, 0.8);
            padding: .85rem 1rem 1.15rem;
            background: var(--uk-brand-container, #3D524D);
            border-radius: 0 0 24px 0;
            display: flex;
            flex-direction: column;
            gap: .65rem;
        }

        .sidebar-motif {
            width: 100%;
            height: 40px;
            opacity: .65;
        }

        .btn-sidebar-logout {
            display: flex;
            align-items: center;
            gap: .75rem;
            width: 100%;
            padding: .62rem .95rem;
            border-radius: 10px;
            border: none;
            background: var(--uk-brand, #263B36);
            color: var(--uk-brand-on-container, #E8F1EE);
            font-size: .88rem;
            font-weight: 600;
            text-decoration: none;
            transition: background-color .16s ease, color .16s ease;
        }

        .btn-sidebar-logout .material-symbols-outlined {
            font-size: 20px;
        }

        .btn-sidebar-logout:hover {
            background: var(--uk-danger, #BA1A1A);
            color: #FFFFFF;
        }

        /* Collapsed state */
        .sidebar.collapsed { width: var(--sidebar-collapsed-width); }
        .sidebar.collapsed .brand-copy,
        .sidebar.collapsed .nav-text,
        .sidebar.collapsed .section-label,
        .sidebar.collapsed .event-card-wrapper,
        .sidebar.collapsed .sidebar-motif { display: none !important; }
        .sidebar.collapsed .sidebar-brand { padding: 3.1rem .5rem 1.1rem; }
        .sidebar.collapsed .brand-mark { width: 46px; height: 46px; }
        .sidebar.collapsed .brand-mark .material-symbols-outlined { font-size: 24px; }
        .sidebar.collapsed .nav { padding: .85rem .65rem 0; }
        .sidebar.collapsed .nav-link {
            justify-content: center;
            padding: .68rem 0;
            margin: .18rem 0;
            border-radius: 12px !important;
        }
        .sidebar.collapsed .nav-link.active::before,
        .sidebar.collapsed .nav-link.active::after { display: none !important; }
        .sidebar.collapsed .btn-sidebar-logout { justify-content: center; padding: .68rem 0; }

        /* ---------------- CONTENT ---------------- */
        .content-wrapper {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left var(--transition-speed) ease, width var(--transition-speed) ease;
        }

        .sidebar.collapsed + .content-wrapper {
            margin-left: var(--sidebar-collapsed-width);
            width: calc(100% - var(--sidebar-collapsed-width));
        }

        /* Clean editorial header directly on Sage-Mint canvas */
        .page-topbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.5rem 1.85rem 1.1rem;
        }

        .page-topbar-title {
            font-family: 'Wix Madefor Display', sans-serif;
            font-size: 1.65rem;
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -0.02em;
            color: var(--uk-ink, #1B2422);
            margin: 0;
        }

        .page-topbar-sub {
            font-size: .82rem;
            color: var(--uk-muted, #495653);
            margin: .2rem 0 0;
        }

        .role-pill {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .46rem .95rem;
            border-radius: 9999px;
            background: #FFFFFF;
            color: var(--uk-brand, #263B36);
            font-size: .78rem;
            font-weight: 600;
            box-shadow: var(--uk-shadow-xs);
        }

        .role-pill .material-symbols-outlined {
            font-size: 17px;
            color: var(--uk-teal, #006A64);
        }

        .btn-mobile-menu {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            border: none;
            background: #FFFFFF;
            color: var(--uk-ink, #1B2422);
            box-shadow: var(--uk-shadow-xs);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .content-main {
            padding: 0 1.85rem 2.75rem;
            flex: 1 1 auto;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                left: calc(-1 * var(--sidebar-width) - 16px);
            }
            .sidebar.active { left: 0 !important; }
            .sidebar .nav-link.active {
                border-radius: 9999px;
                margin-right: 1rem;
            }
            .sidebar .nav-link.active::before,
            .sidebar .nav-link.active::after { display: none !important; }
            .content-wrapper { margin-left: 0 !important; width: 100% !important; }
            .page-topbar { padding: 1.15rem 1rem .9rem; }
            .page-topbar-title { font-size: 1.35rem; }
            .content-main { padding: 0 1rem 2rem; }
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <!-- Mobile Drawer Backdrop -->
        <div class="sidebar-backdrop" id="sidebar-backdrop"></div>

        <!-- Sidebar Desktop & Mobile Drawer -->
        <nav class="sidebar" id="sidebar" aria-label="Menu Admin UKK">
            <div class="sidebar-brand">
                <button id="toggle-sidebar" type="button" class="btn-sidebar-toggle d-none d-lg-inline-flex" aria-label="Ciutkan sidebar">
                    <span class="material-symbols-outlined" id="toggle-icon" aria-hidden="true">chevron_left</span>
                </button>
                <button id="btn-mobile-close" type="button" class="btn-sidebar-toggle d-lg-none" aria-label="Tutup menu">
                    <span class="material-symbols-outlined" aria-hidden="true">close</span>
                </button>

                <span class="brand-mark">
                    <span class="material-symbols-outlined" aria-hidden="true">school</span>
                </span>
                <div class="brand-copy">
                    <span class="brand-title">E-UKK TSM</span>
                    <span class="brand-sub">SMK Islam 1 Blitar</span>
                </div>
            </div>

            <div class="sidebar-scroll-area">
                <div class="event-card-wrapper">
                    <div class="event-card">
                        <div class="ec-label">
                            <span>Event Aktif</span>
                            <span class="uk-dot" aria-hidden="true"></span>
                        </div>
                        <p class="ec-name"><?= esc(session()->get('nama_event') ?? 'Uji Kompetensi Keahlian') ?></p>
                        <span class="ec-year"><?= esc(session()->get('tahun_pelajaran') ?? 'Tahun pelajaran belum diset') ?></span>
                    </div>
                </div>

                <div class="nav flex-column">
                    <div class="section-label">Utama</div>
                    <a href="<?= base_url('dashboard') ?>" class="nav-link <?= (url_is('dashboard*') ? 'active' : '') ?>">
                        <span class="material-symbols-outlined" aria-hidden="true">dashboard</span>
                        <span class="nav-text">Dashboard</span>
                    </a>

                    <?php if (session()->get('role') == 'admin'): ?>
                        <div class="section-label">Konfigurasi</div>
                        <a href="<?= base_url('event') ?>" class="nav-link <?= (url_is('event*') ? 'active' : '') ?>">
                            <span class="material-symbols-outlined" aria-hidden="true">event_note</span>
                            <span class="nav-text">Session Event</span>
                        </a>

                        <div class="section-label">Data Master</div>
                        <a href="<?= base_url('pos') ?>" class="nav-link <?= (url_is('pos*') ? 'active' : '') ?>">
                            <span class="material-symbols-outlined" aria-hidden="true">garage</span>
                            <span class="nav-text">Daftar Pos</span>
                        </a>
                        <a href="<?= base_url('elemen') ?>" class="nav-link <?= (url_is('elemen*') ? 'active' : '') ?>">
                            <span class="material-symbols-outlined" aria-hidden="true">checklist</span>
                            <span class="nav-text">Elemen Nilai</span>
                        </a>
                        <a href="<?= base_url('siswa') ?>" class="nav-link <?= (url_is('siswa*') ? 'active' : '') ?>">
                            <span class="material-symbols-outlined" aria-hidden="true">school</span>
                            <span class="nav-text">Peserta Siswa</span>
                        </a>
                        <a href="<?= base_url('jadwal') ?>" class="nav-link <?= (url_is('jadwal*') ? 'active' : '') ?>">
                            <span class="material-symbols-outlined" aria-hidden="true">calendar_month</span>
                            <span class="nav-text">Jadwal Siswa</span>
                        </a>
                        <a href="<?= base_url('penguji') ?>" class="nav-link <?= (url_is('penguji*') ? 'active' : '') ?>">
                            <span class="material-symbols-outlined" aria-hidden="true">manage_accounts</span>
                            <span class="nav-text">Manajemen User</span>
                        </a>
                        <a href="<?= base_url('plotting') ?>" class="nav-link <?= (url_is('plotting*') ? 'active' : '') ?>">
                            <span class="material-symbols-outlined" aria-hidden="true">assignment_ind</span>
                            <span class="nav-text">Plotting Penguji</span>
                        </a>
                        <a href="<?= base_url('soalteori') ?>" class="nav-link <?= (url_is('soalteori*') ? 'active' : '') ?>">
                            <span class="material-symbols-outlined" aria-hidden="true">quiz</span>
                            <span class="nav-text">Soal Teori</span>
                        </a>
                    <?php endif; ?>

                    <div class="section-label">Pelaksanaan</div>
                    <a href="<?= base_url('monitoring/matriks') ?>" class="nav-link <?= (url_is('monitoring/matriks*') ? 'active' : '') ?>">
                        <span class="material-symbols-outlined" aria-hidden="true">grid_view</span>
                        <span class="nav-text">Monitoring Nilai</span>
                    </a>

                    <?php if (session()->get('role') == 'admin'): ?>
                        <a href="<?= base_url('pengawasan') ?>" class="nav-link <?= (url_is('pengawasan*') ? 'active' : '') ?>">
                            <span class="material-symbols-outlined" aria-hidden="true">visibility</span>
                            <span class="nav-text">Pengawasan Teori</span>
                        </a>
                        <a href="<?= base_url('nilai_teori') ?>" class="nav-link <?= (url_is('nilai_teori*') ? 'active' : '') ?>">
                            <span class="material-symbols-outlined" aria-hidden="true">grading</span>
                            <span class="nav-text">Nilai Teori</span>
                        </a>
                        <a href="<?= base_url('laporan') ?>" class="nav-link <?= (url_is('laporan*') ? 'active' : '') ?>">
                            <span class="material-symbols-outlined" aria-hidden="true">assessment</span>
                            <span class="nav-text">Rekap Nilai</span>
                        </a>
                        <a href="<?= base_url('dokumentasi') ?>" class="nav-link <?= (url_is('dokumentasi*') ? 'active' : '') ?>">
                            <span class="material-symbols-outlined" aria-hidden="true">photo_library</span>
                            <span class="nav-text">Dokumentasi</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="sidebar-footer">
                <!-- Subtle Stitch dot-matrix motif -->
                <svg aria-hidden="true" viewBox="0 0 200 44" class="sidebar-motif">
                    <g fill="#E8F1EE" opacity="0.35">
                        <circle cx="14" cy="12" r="1.5"></circle><circle cx="26" cy="12" r="1.5"></circle><circle cx="38" cy="12" r="1.5"></circle><circle cx="50" cy="12" r="1.5"></circle><circle cx="62" cy="12" r="1.5"></circle>
                        <circle cx="20" cy="20" r="1.5"></circle><circle cx="32" cy="20" r="1.5"></circle><circle cx="44" cy="20" r="1.5"></circle><circle cx="56" cy="20" r="1.5"></circle><circle cx="68" cy="20" r="1.5"></circle>
                        <circle cx="96" cy="14" r="1.5"></circle><circle cx="108" cy="14" r="1.5"></circle><circle cx="120" cy="14" r="1.5"></circle><circle cx="132" cy="14" r="1.5"></circle><circle cx="144" cy="14" r="1.5"></circle>
                        <circle cx="102" cy="22" r="1.5"></circle><circle cx="114" cy="22" r="1.5"></circle><circle cx="126" cy="22" r="1.5"></circle><circle cx="138" cy="22" r="1.5"></circle><circle cx="150" cy="22" r="1.5"></circle>
                        <circle cx="140" cy="30" r="1.5"></circle><circle cx="152" cy="30" r="1.5"></circle><circle cx="164" cy="30" r="1.5"></circle><circle cx="176" cy="30" r="1.5"></circle>
                    </g>
                    <g stroke="#D4A434" fill="#D4A434" stroke-width="1.2">
                        <path d="M 32 20 Q 68 4 108 14" fill="none" opacity="0.85"></path>
                        <path d="M 108 14 Q 134 28 164 30" fill="none" opacity="0.85"></path>
                        <circle cx="32" cy="20" r="2.5"></circle><circle cx="108" cy="14" r="2.5"></circle><circle cx="164" cy="30" r="2.5"></circle>
                    </g>
                </svg>

                <a href="javascript:void(0)" onclick="logoutConfirm()" class="btn-sidebar-logout">
                    <span class="material-symbols-outlined" aria-hidden="true">logout</span>
                    <span class="nav-text">Keluar</span>
                </a>
            </div>
        </nav>

        <!-- Main Wrapper -->
        <div class="content-wrapper">
            <header class="page-topbar">
                <div class="d-flex align-items-center gap-3 min-w-0">
                    <button type="button" class="btn-mobile-menu d-lg-none" id="btn-mobile-toggle" aria-label="Buka menu navigasi">
                        <span class="material-symbols-outlined" aria-hidden="true">menu</span>
                    </button>
                    <div class="min-w-0">
                        <h1 class="page-topbar-title"><?= url_is('dashboard*') ? 'Selamat datang, ' . esc(session()->get('nama_lengkap') ?? 'Admin') : ($title ?? 'Dashboard') ?></h1>
                        <p class="page-topbar-sub"><?= date('d M Y') ?> · SMK Islam 1 Blitar · E-UKK Teknik Sepeda Motor</p>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <span class="role-pill">
                        <span class="material-symbols-outlined" aria-hidden="true">verified_user</span>
                        <span><?= strtoupper(session()->get('role') ?? 'USER') ?> · <?= esc(session()->get('nama_lengkap') ?? 'Panitia') ?></span>
                    </span>
                </div>
            </header>

            <main class="content-main">
                <div class="content-body">
                    <?= $this->renderSection('content') ?>
                </div>
            </main>
        </div>
    </div>

    <!-- Mobile Bottom Navigation Bar (Stitch Dark Slate-Teal + Gold Pill) -->
    <nav class="uk-bottom-bar" aria-label="Navigasi Cepat Mobile">
        <ul class="uk-bottom-bar-nav">
            <li class="uk-bottom-bar-item">
                <a href="<?= base_url('dashboard') ?>" class="uk-bottom-link <?= (url_is('dashboard*') ? 'active' : '') ?>">
                    <span class="material-symbols-outlined" aria-hidden="true">dashboard</span>
                    <span>Beranda</span>
                </a>
            </li>
            <?php if (session()->get('role') == 'admin'): ?>
                <li class="uk-bottom-bar-item">
                    <a href="<?= base_url('siswa') ?>" class="uk-bottom-link <?= (url_is('siswa*') ? 'active' : '') ?>">
                        <span class="material-symbols-outlined" aria-hidden="true">school</span>
                        <span>Siswa</span>
                    </a>
                </li>
                <li class="uk-bottom-bar-item">
                    <a href="<?= base_url('jadwal') ?>" class="uk-bottom-link <?= (url_is('jadwal*') ? 'active' : '') ?>">
                        <span class="material-symbols-outlined" aria-hidden="true">calendar_month</span>
                        <span>Jadwal</span>
                    </a>
                </li>
            <?php endif; ?>
            <li class="uk-bottom-bar-item">
                <a href="<?= base_url('monitoring/matriks') ?>" class="uk-bottom-link <?= (url_is('monitoring*') ? 'active' : '') ?>">
                    <span class="material-symbols-outlined" aria-hidden="true">grid_view</span>
                    <span>Matriks</span>
                </a>
            </li>
            <li class="uk-bottom-bar-item">
                <a href="javascript:void(0)" onclick="logoutConfirm()" class="uk-bottom-link text-danger">
                    <span class="material-symbols-outlined" aria-hidden="true">logout</span>
                    <span>Keluar</span>
                </a>
            </li>
        </ul>
    </nav>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnMobile = document.getElementById('btn-mobile-toggle');
            const btnMobileClose = document.getElementById('btn-mobile-close');
            const btnDesktop = document.getElementById('toggle-sidebar');
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const toggleIcon = document.getElementById('toggle-icon');
            const tabletBreakpoint = 992;

            function closeMobileSidebar() {
                sidebar.classList.remove('active');
                if (backdrop) backdrop.classList.remove('show');
            }

            if (btnMobile) {
                btnMobile.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const open = sidebar.classList.toggle('active');
                    if (backdrop) backdrop.classList.toggle('show', open);
                });
            }

            if (btnMobileClose) {
                btnMobileClose.addEventListener('click', closeMobileSidebar);
            }

            if (backdrop) {
                backdrop.addEventListener('click', closeMobileSidebar);
            }

            if (btnDesktop) {
                btnDesktop.addEventListener('click', function() {
                    sidebar.classList.toggle('collapsed');
                    const isCollapsed = sidebar.classList.contains('collapsed');

                    if (toggleIcon) {
                        toggleIcon.textContent = isCollapsed ? 'chevron_right' : 'chevron_left';
                    }

                    localStorage.setItem('sidebar-state', isCollapsed ? 'small' : 'large');
                });
            }

            document.addEventListener('click', (e) => {
                if (window.innerWidth < tabletBreakpoint && sidebar.classList.contains('active')) {
                    if (!sidebar.contains(e.target) && !btnMobile.contains(e.target)) {
                        closeMobileSidebar();
                    }
                }
            });

            const savedState = localStorage.getItem('sidebar-state');
            if (window.innerWidth >= tabletBreakpoint && savedState === 'small') {
                sidebar.classList.add('collapsed');
                if (toggleIcon) toggleIcon.textContent = 'chevron_right';
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php
    $flashSuccess = session()->getFlashdata('success');
    $flashError   = session()->getFlashdata('error');
    $flashErrors  = session()->getFlashdata('errors');
    ?>
    <?php if ($flashSuccess || $flashError || $flashErrors): ?>
        <script>
            (function() {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: <?= $flashError ? 6000 : 4000 ?>,
                    timerProgressBar: true
                });

                <?php if ($flashSuccess): ?>
                    Toast.fire({
                        icon: 'success',
                        title: <?= json_encode((string) $flashSuccess, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>
                    });
                <?php endif; ?>

                <?php if ($flashError): ?>
                    Toast.fire({
                        icon: 'error',
                        title: <?= json_encode((string) $flashError, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>
                    });
                <?php endif; ?>

                <?php if ($flashErrors): ?>
                    const errList = <?= json_encode(array_values((array) $flashErrors), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
                    if (errList.length) {
                        Toast.fire({
                            icon: 'warning',
                            title: errList.join(' ')
                        });
                    }
                <?php endif; ?>
            })();
        </script>
    <?php endif; ?>

    <script>
        function confirmDelete(url) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Semua data siswa dan nilai dalam session ini akan ikut terhapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#BA1A1A',
                cancelButtonColor: '#495653',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = url;

                    const csrf = document.createElement('input');
                    csrf.type = 'hidden';
                    csrf.name = '<?= csrf_token() ?>';
                    csrf.value = '<?= csrf_hash() ?>';
                    form.appendChild(csrf);

                    document.body.appendChild(form);
                    form.submit();
                }
            })
        }
    </script>

    <script>
        /* ===== Helper notifikasi global (pengganti alert/confirm bawaan browser) ===== */
        window.ukToast = function (icon, title) {
            return Swal.fire({
                toast: true,
                position: 'top-end',
                icon: icon,
                title: title,
                showConfirmButton: false,
                timer: 2600,
                timerProgressBar: true
            });
        };

        window.ukAlert = function (icon, title, text) {
            return Swal.fire({
                icon: icon || 'info',
                title: title,
                text: text || '',
                confirmButtonColor: '#263B36',
                confirmButtonText: 'Mengerti'
            });
        };

        window.ukConfirm = function (opts) {
            return Swal.fire(Object.assign({
                icon: 'warning',
                showCancelButton: true,
                reverseButtons: true,
                confirmButtonColor: '#263B36',
                cancelButtonColor: '#495653',
                confirmButtonText: 'Ya, Lanjutkan',
                cancelButtonText: 'Batal'
            }, opts || {})).then(function (r) { return r.isConfirmed; });
        };

        function logoutConfirm() {
            Swal.fire({
                title: 'Ingin Keluar?',
                text: "Anda harus login kembali untuk mengakses data.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#263B36',
                cancelButtonColor: '#495653',
                confirmButtonText: 'Ya, Keluar!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "<?= base_url('logout') ?>";
                }
            })
        }
    </script>

    <script>
        $(document).ready(function() {
            if ($('#tableSiswa').length) {
                $('#tableSiswa').DataTable({
                    "processing": true,
                    "serverSide": true,
                    "ajax": {
                        "url": "<?= base_url('siswa/get_data') ?>",
                        "type": "POST",
                        "data": function(d) {
                            d.<?= csrf_token() ?> = "<?= csrf_hash() ?>";
                        },
                        "error": function(xhr) {
                            console.log("XHR Response: " + xhr.responseText);
                        }
                    },
                    "columnDefs": [{
                            "targets": [0, 4],
                            "orderable": false
                        },
                        {
                            "targets": [0, 1, 3, 4],
                            "className": "text-center"
                        }
                    ],
                    "language": {
                        "url": "https://cdn.datatables.net/plug-ins/1.13.4/i18n/id.json"
                    }
                });
            }

            $(document).on('click', '.btn-edit', function() {
                const id = $(this).data('id');
                const nisn = $(this).data('nisn');
                const nama = $(this).data('nama');
                const kelas = $(this).data('kelas');

                $('#edit_nisn').val(nisn);
                $('#edit_nama').val(nama);
                $('#edit_kelas').val(kelas);

                $('#formEditSiswa').attr('action', '<?= base_url('siswa/update') ?>/' + id);
                $('#modalEdit').modal('show');
            });
        });
    </script>
</body>

</html>
