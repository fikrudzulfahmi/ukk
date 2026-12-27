<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Penilaian UKK') ?> | E-UKK TSM</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Red+Hat+Mono:wght@500;600&family=Wix+Madefor+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/ukk.css') ?>">

    <style>
        .pg-bar {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: var(--uk-brand-container);
            color: var(--uk-brand-on-container);
            border-radius: 0 0 24px 24px;
            box-shadow: 0 8px 22px -12px rgba(27, 36, 34, 0.35);
        }

        .pg-bar__inner {
            max-width: 1120px;
            margin: 0 auto;
            padding: 1rem 1.15rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
        }

        .pg-avatar-lg {
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: var(--uk-gold);
            color: var(--uk-on-gold);
            font-family: 'Wix Madefor Display', sans-serif;
            font-size: .95rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .pg-title {
            font-size: .94rem;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 1.2;
            display: block;
        }

        .pg-sub {
            font-size: .74rem;
            color: var(--uk-brand-on-container);
            font-weight: 400;
            display: block;
        }

        .pg-chip-year {
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            padding: .3rem .72rem;
            border-radius: 9999px;
            background: var(--uk-brand);
            color: var(--uk-brand-on-container);
            font-size: .72rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .pg-chip-year .material-symbols-outlined {
            font-size: 15px;
            color: var(--uk-gold);
        }

        .pg-nav {
            display: none;
            align-items: center;
            gap: .25rem;
            padding: .25rem;
            background: var(--uk-brand);
            border-radius: 9999px;
        }

        .pg-nav a {
            display: inline-flex;
            align-items: center;
            gap: .38rem;
            padding: .42rem .92rem;
            border-radius: 9999px;
            font-size: .82rem;
            font-weight: 600;
            color: var(--uk-brand-on-container);
            text-decoration: none;
            transition: .16s ease;
        }

        .pg-nav a .material-symbols-outlined {
            font-size: 18px;
        }

        .pg-nav a:hover { color: #FFFFFF; background: rgba(255, 255, 255, 0.08); }

        .pg-nav a.active {
            background: var(--uk-gold);
            color: var(--uk-on-gold);
            font-weight: 700;
        }

        .pg-out {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .42rem .8rem;
            border-radius: 9999px;
            border: none;
            background: rgba(255, 255, 255, 0.12);
            color: #FFFFFF;
            font-size: .8rem;
            font-weight: 600;
            transition: .16s ease;
        }

        .pg-out:hover {
            background: var(--uk-danger);
            color: #FFFFFF;
        }

        .pg-main {
            padding: 1.4rem 1rem 6rem;
            max-width: 1120px;
        }

        @media (min-width: 768px) {
            .pg-nav { display: inline-flex; }
        }
    </style>
</head>

<body>
    <?php
    $namaPg = trim((string) (session()->get('nama_lengkap') ?? 'Penguji'));
    $wordsPg = preg_split('/\s+/', $namaPg);
    $inisialPg = strtoupper(substr($wordsPg[0] ?? 'P', 0, 1) . (isset($wordsPg[1]) ? substr($wordsPg[1], 0, 1) : ''));
    ?>

    <header class="pg-bar">
        <div class="pg-bar__inner">
            <div class="d-flex align-items-center gap-2 min-w-0">
                <span class="pg-avatar-lg"><?= esc($inisialPg) ?></span>
                <div class="min-w-0">
                    <span class="pg-title text-truncate"><?= esc($namaPg) ?></span>
                    <span class="pg-sub text-truncate">Asesor · Bengkel TSM</span>
                </div>
            </div>

            <nav class="pg-nav" aria-label="Menu Penguji">
                <a href="<?= base_url('penilaian') ?>" class="<?= url_is('penilaian') ? 'active' : '' ?>">
                    <span class="material-symbols-outlined" aria-hidden="true">home</span> Beranda
                </a>
                <a href="<?= base_url('penilaian/input') ?>" class="<?= (url_is('penilaian/input*') || url_is('penilaian/input_dual*')) ? 'active' : '' ?>">
                    <span class="material-symbols-outlined" aria-hidden="true">edit_note</span> Input Nilai
                </a>
                <a href="<?= base_url('penilaian/riwayat') ?>" class="<?= url_is('penilaian/riwayat*') ? 'active' : '' ?>">
                    <span class="material-symbols-outlined" aria-hidden="true">history</span> Riwayat
                </a>
            </nav>

            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <span class="pg-chip-year">
                    <span class="material-symbols-outlined" aria-hidden="true">two_wheeler</span>
                    UKK <?= date('Y') ?>
                </span>
                <a href="javascript:void(0)" onclick="logoutConfirm()" class="pg-out d-none d-md-inline-flex">
                    <span class="material-symbols-outlined" style="font-size:17px;" aria-hidden="true">logout</span> Keluar
                </a>
            </div>
        </div>
    </header>

    <main class="container pg-main">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Mobile Bottom Navigation Bar Penguji (Exact Stitch: Dark Slate-Teal + Gold Pill) -->
    <nav class="uk-bottom-bar" aria-label="Navigasi Penguji">
        <ul class="uk-bottom-bar-nav">
            <li class="uk-bottom-bar-item">
                <a href="<?= base_url('penilaian') ?>" class="uk-bottom-link <?= url_is('penilaian') ? 'active' : '' ?>">
                    <span class="material-symbols-outlined" aria-hidden="true">home</span>
                    <span>Beranda</span>
                </a>
            </li>
            <li class="uk-bottom-bar-item">
                <a href="<?= base_url('penilaian/input') ?>" class="uk-bottom-link <?= (url_is('penilaian/input*') || url_is('penilaian/input_dual*')) ? 'active' : '' ?>">
                    <span class="material-symbols-outlined" aria-hidden="true">edit_note</span>
                    <span>Input Nilai</span>
                </a>
            </li>
            <li class="uk-bottom-bar-item">
                <a href="<?= base_url('penilaian/riwayat') ?>" class="uk-bottom-link <?= (url_is('penilaian/riwayat*') ? 'active' : '') ?>">
                    <span class="material-symbols-outlined" aria-hidden="true">history</span>
                    <span>Riwayat</span>
                </a>
            </li>
            <li class="uk-bottom-bar-item">
                <a href="javascript:void(0)" onclick="logoutConfirm()" class="uk-bottom-link">
                    <span class="material-symbols-outlined" aria-hidden="true">logout</span>
                    <span>Keluar</span>
                </a>
            </li>
        </ul>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                text: "Sesi penilaian Anda akan berakhir.",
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
</body>

</html>
