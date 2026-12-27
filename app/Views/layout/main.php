<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'UKK System' ?> | E-UKK TSM</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Red+Hat+Mono:wght@500;600&family=Wix+Madefor+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/ukk.css') ?>">

    <!-- jQuery & DataTables loaded cleanly once in <head> for early use by child views -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <style>
        :root {
            --sidebar-width: 264px;
            --sidebar-collapsed-width: 84px;
            --transition-speed: .26s;
        }

        /* ---------------- SIDEBAR (STITCH SAGE & OCHRE — DEEP SLATE-TEAL) ---------------- */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            z-index: 1030;
            display: flex;
            flex-direction: column;
            background: var(--uk-brand-container);
            color: var(--uk-brand-on-container);
            border-radius: 0 24px 24px 0;
            box-shadow: 6px 0 24px -10px rgba(27, 36, 34, 0.18);
            transition: width var(--transition-speed) cubic-bezier(.4, 0, .2, 1), left var(--transition-speed) ease;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(27, 36, 34, 0.48);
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
            padding-bottom: 1.5rem;
            scrollbar-width: thin;
            scrollbar-color: rgba(232, 241, 238, 0.28) transparent;
        }

        .sidebar-scroll-area::-webkit-scrollbar { width: 4px; }
        .sidebar-scroll-area::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll-area::-webkit-scrollbar-thumb { background: rgba(232, 241, 238, 0.28); border-radius: 10px; }

        /* branding header band */
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: .85rem;
            padding: 1.35rem 1.25rem 1.2rem;
            background: var(--uk-brand);
            border-radius: 0 24px 0 0;
            white-space: nowrap;
            overflow: hidden;
        }

        .brand-mark {
            flex: 0 0 auto;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: rgba(212, 164, 52, 0.16);
            border: 2px solid var(--uk-gold);
            color: var(--uk-gold);
            font-size: 1.2rem;
        }

        .brand-copy { line-height: 1.18; overflow: hidden; }
        .brand-copy .brand-title {
            font-family: 'Wix Madefor Display', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            color: #FFFFFF;
            letter-spacing: -.015em;
            display: block;
        }
        .brand-copy .brand-sub {
            font-size: .68rem;
            color: rgba(232, 241, 238, 0.72);
            letter-spacing: .06em;
            text-transform: uppercase;
            font-weight: 600;
        }

        /* event card */
        .event-card-wrapper { padding: 1rem 1rem .7rem; }

        .event-card {
            position: relative;
            overflow: hidden;
            border-radius: 14px;
            padding: .85rem .95rem;
            background: var(--uk-brand);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .event-card .ec-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: .63rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: rgba(232, 241, 238, 0.72);
            margin-bottom: .35rem;
        }

        .event-card .ec-label .uk-dot {
            width: 7px;
            height: 7px;
            background: #34d399;
            box-shadow: 0 0 0 3px rgba(52, 211, 153, 0.2);
        }

        .event-card .ec-name {
            font-family: 'Wix Madefor Display', sans-serif;
            font-size: .84rem;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 1.35;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin: 0 0 .2rem;
        }

        .event-card .ec-year {
            font-size: .72rem;
            font-weight: 500;
            color: rgba(232, 241, 238, 0.74);
        }

        /* nav with seamless cutout active tab */
        .sidebar .nav { padding: 0 0 0 .85rem; }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: .72rem;
            padding: .62rem 1rem;
            margin: .14rem .7rem .14rem 0;
            border-radius: 9999px;
            color: rgba(232, 241, 238, 0.86);
            font-size: .86rem;
            font-weight: 500;
            white-space: nowrap;
            position: relative;
            transition: background-color .18s ease, color .18s ease;
        }

        .sidebar .nav-link i {
            font-size: 1.05rem;
            min-width: 22px;
            text-align: center;
            color: rgba(212, 164, 52, 0.82);
            transition: color .18s ease, transform .18s ease;
        }

        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
        }

        .sidebar .nav-link:hover i {
            color: var(--uk-gold);
        }

        .sidebar .nav-link.active {
            background: var(--uk-canvas);
            color: var(--uk-brand) !important;
            font-weight: 700;
            border-radius: 9999px 0 0 9999px;
            margin-right: 0;
            padding-right: 1.25rem;
        }

        .sidebar .nav-link.active i {
            color: var(--uk-gold-dark) !important;
        }

        .sidebar .nav-link.active::before,
        .sidebar .nav-link.active::after {
            content: "";
            position: absolute;
            right: 0;
            width: 22px;
            height: 22px;
            pointer-events: none;
        }

        .sidebar .nav-link.active::before {
            top: -22px;
            border-bottom-right-radius: 22px;
            box-shadow: 7px 7px 0 7px var(--uk-canvas);
        }

        .sidebar .nav-link.active::after {
            bottom: -22px;
            border-top-right-radius: 22px;
            box-shadow: 7px -7px 0 7px var(--uk-canvas);
        }

        .section-label {
            padding: 1.05rem .95rem .32rem;
            font-size: .62rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: rgba(232, 241, 238, 0.55);
            white-space: nowrap;
        }

        /* footer */
        .sidebar-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding: .75rem .85rem 1rem;
            background: var(--uk-brand);
            border-radius: 0 0 24px 0;
        }

        .sidebar-footer .nav-link {
            color: #FFDAD6;
            margin: 0;
        }

        .sidebar-footer .nav-link i {
            color: #FFB4AB;
        }

        .sidebar-footer .nav-link:hover {
            background: rgba(186, 26, 26, 0.25);
            color: #FFFFFF;
        }

        /* collapse */
        .sidebar.collapsed { width: var(--sidebar-collapsed-width); }
        .sidebar.collapsed .brand-copy,
        .sidebar.collapsed .nav-text,
        .sidebar.collapsed .section-label,
        .sidebar.collapsed .event-card-wrapper { display: none !important; }
        .sidebar.collapsed .sidebar-brand { padding: 1.35rem 0 1.2rem; justify-content: center; }
        .sidebar.collapsed .nav { padding: 1rem .65rem 0; }
        .sidebar.collapsed .nav-link {
            justify-content: center;
            padding: .68rem 0;
            margin: .2rem 0;
            border-radius: 14px !important;
        }
        .sidebar.collapsed .nav-link.active::before,
        .sidebar.collapsed .nav-link.active::after { display: none !important; }
        .sidebar.collapsed .nav-link i { min-width: 0; }

        /* floating toggle */
        .btn-float-toggle {
            position: absolute;
            right: -14px;
            top: 26px;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 1px solid var(--uk-line);
            background: #FFFFFF;
            color: var(--uk-brand);
            display: grid;
            place-items: center;
            cursor: pointer;
            z-index: 1100;
            font-size: .72rem;
            box-shadow: 0 4px 10px rgba(27, 36, 34, 0.14);
            transition: transform .2s ease, background-color .2s ease, color .2s ease;
        }

        .btn-float-toggle:hover {
            background: var(--uk-gold);
            border-color: var(--uk-gold);
            color: var(--uk-on-gold);
            transform: scale(1.06);
        }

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

        /* topbar */
        .topbar {
            height: 74px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.75rem;
            background: rgba(228, 236, 234, 0.88);
            backdrop-filter: saturate(160%) blur(12px);
            -webkit-backdrop-filter: saturate(160%) blur(12px);
            border-bottom: 1px solid rgba(194, 204, 201, 0.55);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar-greet {
            display: flex;
            flex-direction: column;
            line-height: 1.25;
        }

        .topbar-greet .tb-label {
            font-size: .74rem;
            color: var(--uk-muted);
            font-weight: 500;
        }

        .topbar-greet .tb-name {
            font-family: 'Wix Madefor Display', sans-serif;
            font-size: .98rem;
            font-weight: 700;
            color: var(--uk-ink);
        }

        .tb-chip {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .44rem .88rem;
            border-radius: 9999px;
            background: #FFFFFF;
            border: 1px solid rgba(212, 223, 220, 0.9);
            box-shadow: var(--uk-shadow-xs);
            font-size: .77rem;
            font-weight: 600;
            color: var(--uk-ink);
        }

        /* main */
        .content-main { padding: 1.75rem 1.75rem 2.75rem; flex: 1 1 auto; }

        @media (max-width: 991.98px) {
            .sidebar {
                left: calc(-1 * var(--sidebar-width) - 16px);
                border-radius: 0 24px 24px 0;
            }
            .sidebar.active { left: 0 !important; }
            .sidebar .nav-link.active {
                border-radius: 9999px;
                margin-right: .7rem;
            }
            .sidebar .nav-link.active::before,
            .sidebar .nav-link.active::after { display: none !important; }
            .content-wrapper { margin-left: 0 !important; width: 100% !important; }
            .btn-float-toggle { display: none !important; }
            .topbar { padding: 0 1.1rem; height: 66px; }
            .content-main { padding: 1.25rem 1rem 2rem; }
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <!-- Mobile Drawer Backdrop -->
        <div class="sidebar-backdrop" id="sidebar-backdrop"></div>

        <!-- Sidebar Desktop & Mobile Drawer -->
        <nav class="sidebar" id="sidebar" aria-label="Menu Navigasi Utama">
            <button id="toggle-sidebar" class="btn-float-toggle" aria-label="Ciutkan menu">
                <i class="bi bi-chevron-left" id="toggle-icon"></i>
            </button>

            <div class="sidebar-brand">
                <span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span>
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
                        <i class="bi bi-grid-1x2-fill"></i>
                        <span class="nav-text">Dashboard</span>
                    </a>

                    <?php if (session()->get('role') == 'admin'): ?>
                        <div class="section-label">Konfigurasi</div>
                        <a href="<?= base_url('event') ?>" class="nav-link <?= (url_is('event*') ? 'active' : '') ?>">
                            <i class="bi bi-calendar-check"></i>
                            <span class="nav-text">Session Event</span>
                        </a>

                        <div class="section-label">Data Master</div>
                        <a href="<?= base_url('pos') ?>" class="nav-link <?= (url_is('pos*') ? 'active' : '') ?>">
                            <i class="bi bi-door-open"></i>
                            <span class="nav-text">Daftar Pos</span>
                        </a>
                        <a href="<?= base_url('elemen') ?>" class="nav-link <?= (url_is('elemen*') ? 'active' : '') ?>">
                            <i class="bi bi-list-check"></i>
                            <span class="nav-text">Elemen Nilai</span>
                        </a>
                        <a href="<?= base_url('siswa') ?>" class="nav-link <?= (url_is('siswa*') ? 'active' : '') ?>">
                            <i class="bi bi-people"></i>
                            <span class="nav-text">Peserta Siswa</span>
                        </a>
                        <a href="<?= base_url('jadwal') ?>" class="nav-link <?= (url_is('jadwal*') ? 'active' : '') ?>">
                            <i class="bi bi-calendar2-week"></i>
                            <span class="nav-text">Jadwal Siswa</span>
                        </a>
                        <a href="<?= base_url('penguji') ?>" class="nav-link <?= (url_is('penguji*') ? 'active' : '') ?>">
                            <i class="bi bi-person-gear"></i>
                            <span class="nav-text">Manajemen User</span>
                        </a>
                        <a href="<?= base_url('plotting') ?>" class="nav-link <?= (url_is('plotting*') ? 'active' : '') ?>">
                            <i class="bi bi-person-workspace"></i>
                            <span class="nav-text">Plotting</span>
                        </a>
                        <a href="<?= base_url('soalteori') ?>" class="nav-link <?= (url_is('soalteori*') ? 'active' : '') ?>">
                            <i class="bi bi-file-earmark-text"></i>
                            <span class="nav-text">Soal Teori</span>
                        </a>
                    <?php endif; ?>

                    <div class="section-label">Pelaksanaan</div>
                    <a href="<?= base_url('monitoring/matriks') ?>" class="nav-link <?= (url_is('monitoring/matriks*') ? 'active' : '') ?>">
                        <i class="bi bi-speedometer2"></i>
                        <span class="nav-text">Monitoring Nilai</span>
                    </a>

                    <?php if (session()->get('role') == 'admin'): ?>
                        <a href="<?= base_url('pengawasan') ?>" class="nav-link <?= (url_is('pengawasan*') ? 'active' : '') ?>">
                            <i class="bi bi-eye-fill"></i>
                            <span class="nav-text">Pengawasan Ujian</span>
                        </a>
                        <a href="<?= base_url('nilai_teori') ?>" class="nav-link <?= (url_is('nilai_teori*') ? 'active' : '') ?>">
                            <i class="bi bi-journal-check"></i>
                            <span class="nav-text">Nilai Teori</span>
                        </a>
                        <a href="<?= base_url('laporan') ?>" class="nav-link <?= (url_is('laporan*') ? 'active' : '') ?>">
                            <i class="bi bi-printer"></i>
                            <span class="nav-text">Rekap Nilai</span>
                        </a>
                        <a href="<?= base_url('dokumentasi') ?>" class="nav-link <?= (url_is('dokumentasi*') ? 'active' : '') ?>">
                            <i class="bi bi-image"></i>
                            <span class="nav-text">Dokumentasi</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="sidebar-footer">
                <a href="javascript:void(0)" onclick="logoutConfirm()" class="nav-link">
                    <i class="bi bi-box-arrow-left"></i>
                    <span class="nav-text">Keluar</span>
                </a>
            </div>
        </nav>

        <!-- Main Wrapper -->
        <div class="content-wrapper">
            <header class="topbar">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-white btn-icon d-lg-none" id="btn-mobile-toggle" aria-label="Buka menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div class="topbar-greet d-none d-sm-flex">
                        <span class="tb-label">Selamat datang kembali,</span>
                        <span class="tb-name"><?= esc(session()->get('nama_lengkap') ?? 'Pengguna') ?></span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <span class="tb-chip d-none d-md-inline-flex uk-mono">
                        <i class="bi bi-calendar3 text-muted"></i>
                        <?= date('d M Y') ?>
                    </span>
                    <span class="tb-chip">
                        <span class="uk-dot" aria-hidden="true"></span>
                        <span class="badge-role-text text-muted fw-normal">Role</span>
                        <span class="text-primary fw-bold"><?= strtoupper(session()->get('role') ?? '-') ?></span>
                    </span>
                </div>
            </header>

            <main class="content-main">
                <div class="uk-page-head">
                    <div>
                        <h1 class="uk-page-title"><?= $title ?? 'Dashboard' ?></h1>
                        <ol class="uk-breadcrumb">
                            <li><a href="<?= base_url('dashboard') ?>">Home</a></li>
                            <li class="sep"><i class="bi bi-chevron-right"></i></li>
                            <li class="current"><?= $title ?? 'Dashboard' ?></li>
                        </ol>
                    </div>
                </div>

                <div class="content-body">
                    <?= $this->renderSection('content') ?>
                </div>
            </main>
        </div>
    </div>

    <!-- Mobile Bottom Navigation Bar -->
    <nav class="uk-bottom-bar" aria-label="Navigasi Cepat Mobile">
        <ul class="uk-bottom-bar-nav">
            <li class="uk-bottom-bar-item">
                <a href="<?= base_url('dashboard') ?>" class="uk-bottom-link <?= (url_is('dashboard*') ? 'active' : '') ?>">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Beranda</span>
                </a>
            </li>
            <?php if (session()->get('role') == 'admin'): ?>
                <li class="uk-bottom-bar-item">
                    <a href="<?= base_url('siswa') ?>" class="uk-bottom-link <?= (url_is('siswa*') ? 'active' : '') ?>">
                        <i class="bi bi-people-fill"></i>
                        <span>Siswa</span>
                    </a>
                </li>
                <li class="uk-bottom-bar-item">
                    <a href="<?= base_url('jadwal') ?>" class="uk-bottom-link <?= (url_is('jadwal*') ? 'active' : '') ?>">
                        <i class="bi bi-calendar-week-fill"></i>
                        <span>Jadwal</span>
                    </a>
                </li>
            <?php endif; ?>
            <li class="uk-bottom-bar-item">
                <a href="<?= base_url('monitoring/matriks') ?>" class="uk-bottom-link <?= (url_is('monitoring*') ? 'active' : '') ?>">
                    <i class="bi bi-speedometer2"></i>
                    <span>Matriks</span>
                </a>
            </li>
            <li class="uk-bottom-bar-item">
                <a href="javascript:void(0)" onclick="logoutConfirm()" class="uk-bottom-link text-danger">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Keluar</span>
                </a>
            </li>
        </ul>
    </nav>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnMobile = document.getElementById('btn-mobile-toggle');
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

            if (backdrop) {
                backdrop.addEventListener('click', closeMobileSidebar);
            }

            if (btnDesktop) {
                btnDesktop.addEventListener('click', function() {
                    sidebar.classList.toggle('collapsed');
                    const isCollapsed = sidebar.classList.contains('collapsed');

                    toggleIcon.classList.replace(
                        isCollapsed ? 'bi-chevron-left' : 'bi-chevron-right',
                        isCollapsed ? 'bi-chevron-right' : 'bi-chevron-left'
                    );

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
                if (toggleIcon) toggleIcon.classList.replace('bi-chevron-left', 'bi-chevron-right');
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
                    // Kirim POST + CSRF (hapus tidak lagi lewat GET)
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
