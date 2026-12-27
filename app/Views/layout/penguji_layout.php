<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Penilaian UKK') ?> | E-UKK TSM</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Red+Hat+Mono:wght@500;600&family=Wix+Madefor+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/ukk.css') ?>">

    <style>
        .pg-bar {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: var(--uk-brand);
            color: #FFFFFF;
            box-shadow: 0 8px 24px -10px rgba(27, 36, 34, 0.35);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .pg-bar__inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: .85rem 1.15rem;
            display: flex;
            align-items: center;
            gap: .85rem;
        }

        .pg-mark {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: var(--uk-gold);
            color: var(--uk-on-gold);
            font-size: 1.15rem;
            flex: 0 0 auto;
            box-shadow: 0 6px 16px -6px rgba(212, 164, 52, 0.55);
        }

        .pg-title {
            font-family: 'Wix Madefor Display', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 1.15;
            display: block;
            letter-spacing: -.015em;
        }

        .pg-sub {
            font-size: .67rem;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: rgba(232, 241, 238, 0.72);
            font-weight: 600;
        }

        .pg-user {
            display: inline-flex;
            align-items: center;
            gap: .55rem;
            padding: .34rem .82rem .34rem .38rem;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: #FFFFFF;
            font-size: .82rem;
            font-weight: 600;
        }

        .pg-avatar {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: var(--uk-gold);
            color: var(--uk-on-gold);
            font-size: .74rem;
            font-weight: 800;
            text-transform: uppercase;
        }

        .pg-out {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .42rem .85rem;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: rgba(255, 255, 255, 0.08);
            color: #E8F1EE;
            font-size: .82rem;
            font-weight: 600;
            transition: .18s ease;
        }

        .pg-out:hover {
            background: var(--uk-danger);
            border-color: var(--uk-danger);
            color: #FFFFFF;
        }

        .pg-main {
            padding: 1.5rem 1rem 5.5rem;
            max-width: 1200px;
        }

        .pg-nav {
            display: none;
            align-items: center;
            gap: .25rem;
            padding: .25rem;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 9999px;
        }

        .pg-nav a {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .4rem .88rem;
            border-radius: 9999px;
            font-size: .82rem;
            font-weight: 600;
            color: rgba(232, 241, 238, 0.86);
            text-decoration: none;
            transition: .18s ease;
        }

        .pg-nav a:hover { color: #FFFFFF; background: rgba(255, 255, 255, 0.08); }

        .pg-nav a.active {
            background: var(--uk-gold);
            color: var(--uk-on-gold);
            font-weight: 700;
        }

        @media (min-width: 768px) {
            .pg-nav { display: inline-flex; }
        }
    </style>
</head>

<body>

    <header class="pg-bar">
        <div class="pg-bar__inner">
            <span class="pg-mark"><i class="bi bi-clipboard2-check-fill"></i></span>
            <div class="me-auto">
                <span class="pg-title">Penilaian Penguji</span>
                <span class="pg-sub">E-UKK TSM SMK Islam 1 Blitar</span>
            </div>

            <nav class="pg-nav" aria-label="Menu Penguji">
                <a href="<?= base_url('penilaian') ?>" class="<?= url_is('penilaian') ? 'active' : '' ?>">
                    <i class="bi bi-house-door"></i> Beranda
                </a>
                <a href="<?= base_url('penilaian/input') ?>" class="<?= (url_is('penilaian/input*') || url_is('penilaian/input_dual*')) ? 'active' : '' ?>">
                    <i class="bi bi-pencil-square"></i> Input Nilai
                </a>
                <a href="<?= base_url('penilaian/riwayat') ?>" class="<?= url_is('penilaian/riwayat*') ? 'active' : '' ?>">
                    <i class="bi bi-clock-history"></i> Riwayat
                </a>
            </nav>

            <span class="pg-user d-none d-sm-inline-flex">
                <span class="pg-avatar"><?= esc(strtoupper(substr(session()->get('nama_lengkap') ?? 'P', 0, 1))) ?></span>
                <?= esc(session()->get('nama_lengkap') ?? 'Penguji') ?>
            </span>

            <a href="javascript:void(0)" onclick="logoutConfirm()" class="pg-out">
                <i class="bi bi-box-arrow-right"></i> <span class="d-none d-sm-inline">Keluar</span>
            </a>
        </div>
    </header>

    <main class="container pg-main">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Mobile Bottom Navigation Bar Penguji -->
    <nav class="uk-bottom-bar" aria-label="Navigasi Cepat Penguji">
        <ul class="uk-bottom-bar-nav">
            <li class="uk-bottom-bar-item">
                <a href="<?= base_url('penilaian') ?>" class="uk-bottom-link <?= url_is('penilaian') ? 'active' : '' ?>">
                    <i class="bi bi-house-door"></i>
                    <span>Beranda</span>
                </a>
            </li>
            <li class="uk-bottom-bar-item">
                <a href="<?= base_url('penilaian/input') ?>" class="uk-bottom-link <?= (url_is('penilaian/input*') || url_is('penilaian/input_dual*')) ? 'active' : '' ?>">
                    <i class="bi bi-pencil-square"></i>
                    <span>Input Nilai</span>
                </a>
            </li>
            <li class="uk-bottom-bar-item">
                <a href="<?= base_url('penilaian/riwayat') ?>" class="uk-bottom-link <?= (url_is('penilaian/riwayat*') ? 'active' : '') ?>">
                    <i class="bi bi-clock-history"></i>
                    <span>Riwayat</span>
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
