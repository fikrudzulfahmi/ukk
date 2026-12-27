<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | E-UKK TSM — SMK Islam 1 Blitar</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Red+Hat+Mono:wght@500;600&family=Wix+Madefor+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/ukk.css') ?>">

    <style>
        body {
            min-height: 100vh;
            margin: 0;
            background: var(--uk-canvas);
            color: var(--uk-ink);
        }

        .login-grid {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: var(--uk-canvas);
        }

        /* Left Full-Height Branding Panel (Exact Stitch login.html) */
        .login-brand {
            position: relative;
            background: var(--uk-brand-container);
            color: var(--uk-brand-on-container);
            border-radius: 0 24px 24px 0;
            padding: 2.8rem 3rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 2.5rem;
            overflow: hidden;
        }

        .login-brand-rings {
            position: absolute;
            bottom: -96px;
            right: -96px;
            width: 384px;
            height: 384px;
            color: var(--uk-brand);
            opacity: .42;
            pointer-events: none;
        }

        .login-logo-box {
            width: 56px;
            height: 56px;
            flex: 0 0 56px;
            border-radius: 16px;
            background: var(--uk-gold);
            color: var(--uk-on-gold);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 6px;
            box-shadow: var(--uk-shadow-sm);
        }

        .login-logo-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .login-brand-eyebrow {
            font-size: .78rem;
            font-weight: 600;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--uk-brand-on-container);
            margin: 0;
        }

        .login-brand-title {
            font-family: 'Wix Madefor Display', sans-serif;
            font-size: 1.55rem;
            font-weight: 700;
            color: #FFFFFF;
            margin: 0;
            line-height: 1.15;
        }

        .login-hero-title {
            font-family: 'Wix Madefor Display', sans-serif;
            font-size: 2.25rem;
            font-weight: 700;
            line-height: 1.16;
            letter-spacing: -0.025em;
            color: #FFFFFF;
            margin: 0 0 .75rem;
        }

        .login-hero-desc {
            font-size: .98rem;
            line-height: 1.6;
            color: var(--uk-brand-on-container);
            margin: 0;
            max-width: 48ch;
        }

        .login-features {
            list-style: none;
            padding: 0;
            margin: 1.75rem 0 0;
            display: flex;
            flex-direction: column;
            gap: .95rem;
        }

        .login-feature-card {
            display: flex;
            align-items: flex-start;
            gap: .95rem;
            background: rgba(38, 59, 54, 0.72);
            border-radius: 16px;
            padding: .95rem 1.05rem;
        }

        .login-feature-icon {
            width: 40px;
            height: 40px;
            flex: 0 0 40px;
            border-radius: 12px;
            background: var(--uk-gold);
            color: var(--uk-on-gold);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .login-feature-card h3 {
            font-family: 'Instrument Sans', sans-serif;
            font-size: .95rem;
            font-weight: 700;
            color: #FFFFFF;
            margin: 0 0 .15rem;
        }

        .login-feature-card p {
            font-size: .8rem;
            color: var(--uk-brand-on-container);
            margin: 0;
            line-height: 1.45;
        }

        .login-brand-foot {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding-top: 1rem;
            border-top: 1px solid var(--uk-brand);
            font-size: .8rem;
            color: var(--uk-brand-on-container);
        }

        /* Right Form Panel */
        .login-form-side {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .login-card {
            width: 100%;
            max-width: 448px;
            background: #FFFFFF;
            border-radius: 24px;
            padding: 2.25rem;
            box-shadow: var(--uk-shadow-sm);
            display: flex;
            flex-direction: column;
            gap: 1.35rem;
        }

        .login-card h2 {
            font-family: 'Wix Madefor Display', sans-serif;
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--uk-ink);
            margin: 0 0 .25rem;
        }

        .login-card .login-sub {
            font-size: .88rem;
            color: var(--uk-muted);
            margin: 0;
        }

        .login-field-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .login-field-icon {
            position: absolute;
            left: 14px;
            color: var(--uk-muted);
            pointer-events: none;
            font-size: 20px;
        }

        .login-input {
            width: 100%;
            padding: .7rem 1rem .7rem 2.75rem;
            border-radius: 12px;
            background: var(--uk-surface-low);
            border: 1px solid var(--uk-line-strong);
            color: var(--uk-ink);
            font-size: .92rem;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .login-input-pw {
            padding-right: 2.75rem;
        }

        .login-input:focus {
            outline: none;
            border-color: var(--uk-brand);
            box-shadow: 0 0 0 3px rgba(38, 59, 54, 0.16);
            background: #FFFFFF;
        }

        .login-pw-toggle {
            position: absolute;
            right: 12px;
            border: none;
            background: transparent;
            color: var(--uk-muted);
            padding: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            cursor: pointer;
        }

        .login-pw-toggle:hover {
            color: var(--uk-brand);
        }

        .login-submit {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            padding: .78rem 1.25rem;
            border: none;
            border-radius: 12px;
            background: var(--uk-brand);
            color: #FFFFFF;
            font-size: .95rem;
            font-weight: 600;
            transition: background-color .16s ease, transform .12s ease;
        }

        .login-submit:hover {
            background: var(--uk-brand-container);
            color: #FFFFFF;
        }

        .login-submit:active {
            transform: scale(0.99);
        }

        .login-qr-foot {
            padding-top: 1rem;
            border-top: 1px solid var(--uk-line);
            display: flex;
            align-items: flex-start;
            gap: .65rem;
            font-size: .8rem;
            color: var(--uk-muted);
            line-height: 1.5;
        }

        .login-qr-foot .material-symbols-outlined {
            color: var(--uk-teal);
            font-size: 20px;
            flex-shrink: 0;
            margin-top: 2px;
        }

        @media (max-width: 991.98px) {
            .login-grid {
                grid-template-columns: 1fr;
            }
            .login-brand {
                border-radius: 0 0 24px 24px;
                padding: 1.65rem 1.35rem;
                gap: 1.15rem;
            }
            .login-hero-title {
                font-size: 1.5rem;
                margin-bottom: .35rem;
            }
            .login-features,
            .login-brand-foot {
                display: none;
            }
            .login-form-side {
                padding: 1.35rem 1rem 2rem;
                align-items: flex-start;
            }
            .login-card {
                padding: 1.6rem 1.35rem;
            }
        }
    </style>
</head>

<body>
    <main class="login-grid">
        <!-- Left Branding Panel -->
        <section aria-label="Informasi Aplikasi E-UKK TSM" class="login-brand">
            <svg class="login-brand-rings" viewBox="0 0 200 200" fill="none" aria-hidden="true">
                <circle cx="100" cy="100" r="90" stroke="currentColor" stroke-width="1.5" stroke-dasharray="6 6"></circle>
                <circle cx="100" cy="100" r="64" stroke="currentColor" stroke-width="1.5"></circle>
            </svg>

            <div class="position-relative d-flex align-items-center gap-3" style="z-index:1;">
                <div class="login-logo-box">
                    <img src="<?= $logo_smki; ?>" alt="Logo SMK Islam 1 Blitar" width="44" height="44">
                </div>
                <div>
                    <p class="login-brand-eyebrow">SMK Islam 1 Blitar</p>
                    <h1 class="login-brand-title">E-UKK TSM</h1>
                </div>
            </div>

            <div class="position-relative" style="z-index:1; max-width: 520px;">
                <h2 class="login-hero-title">Uji Kompetensi Keahlian Terintegrasi</h2>
                <p class="login-hero-desc">Platform resmi panitia dan asesor Teknik Sepeda Motor untuk pengelolaan jadwal rolling, penilaian praktik bengkel, dan ujian teori online.</p>

                <ul class="login-features">
                    <li class="login-feature-card">
                        <span class="login-feature-icon"><span class="material-symbols-outlined" aria-hidden="true">speed</span></span>
                        <div>
                            <h3>Penilaian Praktik Real-Time</h3>
                            <p>Skala 4 (BK, CK, K, SK) dengan auto-save langsung dari bengkel TSM.</p>
                        </div>
                    </li>
                    <li class="login-feature-card">
                        <span class="login-feature-icon"><span class="material-symbols-outlined" aria-hidden="true">verified_user</span></span>
                        <div>
                            <h3>Ujian Teori Anti-Curang</h3>
                            <p>Akses token QR siswa dengan mode layar penuh dan pengawasan pengawas.</p>
                        </div>
                    </li>
                    <li class="login-feature-card">
                        <span class="login-feature-icon"><span class="material-symbols-outlined" aria-hidden="true">print</span></span>
                        <div>
                            <h3>Rekap &amp; Cetak Otomatis</h3>
                            <p>Ekspor PDF/Excel nilai akhir, jadwal rolling, hingga kartu peserta ber-QR.</p>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="login-brand-foot">
                <span>Tahun Pelajaran <?= date('Y') . '/' . (date('Y') + 1) ?></span>
                <span class="uk-mono">v2.4 · TSM</span>
            </div>
        </section>

        <!-- Right Form Panel -->
        <section aria-label="Formulir Masuk" class="login-form-side">
            <div class="login-card">
                <header>
                    <h2>Masuk ke Portal</h2>
                    <p class="login-sub">Silakan masuk menggunakan akun Panitia Admin atau Penguji/Asesor.</p>
                </header>

                <?php if (session()->getFlashdata('error')) : ?>
                    <div class="alert alert-danger d-flex align-items-start gap-2 mb-0 border-0" role="alert" style="background: var(--uk-danger-soft); color: var(--uk-danger-ink); border-radius: 12px;">
                        <span class="material-symbols-outlined" aria-hidden="true">error</span>
                        <div class="small"><?= session()->getFlashdata('error') ?></div>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('auth/login') ?>" method="post" class="d-flex flex-column gap-3">
                    <?= csrf_field() ?>

                    <div>
                        <label class="form-label" for="username">Username</label>
                        <div class="login-field-wrap">
                            <span class="material-symbols-outlined login-field-icon" aria-hidden="true">person</span>
                            <input type="text" name="username" id="username" class="login-input" placeholder="Masukkan username" required autofocus autocomplete="username">
                        </div>
                    </div>

                    <div>
                        <label class="form-label" for="password">Password</label>
                        <div class="login-field-wrap">
                            <span class="material-symbols-outlined login-field-icon" aria-hidden="true">lock</span>
                            <input type="password" name="password" id="password" class="login-input login-input-pw" placeholder="Masukkan password" required autocomplete="current-password">
                            <button type="button" class="login-pw-toggle" id="togglePassword" aria-label="Tampilkan atau sembunyikan password">
                                <span class="material-symbols-outlined" id="eyeIcon" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="login-submit mt-1">
                        Masuk ke Portal
                    </button>
                </form>

                <footer class="login-qr-foot">
                    <span class="material-symbols-outlined" aria-hidden="true">qr_code_scanner</span>
                    <p class="mb-0">
                        Peserta ujian tidak memerlukan akun login. Pindai <strong class="text-dark">QR Code</strong> pada Kartu Peserta untuk memulai ujian teori atau cek hasil praktik.
                    </p>
                </footer>
            </div>
        </section>
    </main>

    <script>
        const toggleBtn = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#password');
        const eyeIcon = document.querySelector('#eyeIcon');

        toggleBtn.addEventListener('click', function() {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            eyeIcon.textContent = isPassword ? 'visibility_off' : 'visibility';
        });

        const loginForm = document.querySelector('form');
        const loginBtn = loginForm.querySelector('button[type="submit"]');

        loginForm.addEventListener('submit', function() {
            const originalText = loginBtn.innerHTML;
            loginBtn.disabled = true;
            loginBtn.innerHTML = `<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Memeriksa akun...`;

            setTimeout(() => {
                if (loginBtn.disabled) {
                    loginBtn.disabled = false;
                    loginBtn.innerHTML = originalText;
                }
            }, 10000);
        });
    </script>
</body>

</html>
