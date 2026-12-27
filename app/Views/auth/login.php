<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | E-UKK TSM — SMK Islam 1 Blitar</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Red+Hat+Mono:wght@500;600&family=Wix+Madefor+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/ukk.css') ?>">

    <style>
        body {
            min-height: 100vh;
            margin: 0;
            background:
                radial-gradient(900px 520px at 8% -10%, rgba(0, 106, 100, .14), transparent 60%),
                radial-gradient(720px 460px at 100% 110%, rgba(212, 164, 52, .16), transparent 62%),
                var(--uk-canvas);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.25rem;
        }

        .auth-shell {
            width: 100%;
            max-width: 960px;
            display: grid;
            grid-template-columns: 1.06fr .94fr;
            background: var(--uk-surface);
            border: 1px solid rgba(212, 223, 220, 0.85);
            border-radius: 26px;
            overflow: hidden;
            box-shadow: 0 32px 80px -46px rgba(38, 59, 54, .42), 0 2px 8px rgba(27, 36, 34, .05);
            animation: rise .5s cubic-bezier(.22, .61, .36, 1) both;
        }

        @keyframes rise {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: none; }
        }

        /* ---------- brand panel (Deep Slate-Teal + Ochre Gold) ---------- */
        .auth-brand {
            position: relative;
            padding: 2.9rem 2.5rem;
            color: #FFFFFF;
            background:
                radial-gradient(120% 80% at 90% 0%, rgba(212, 164, 52, .22), transparent 52%),
                linear-gradient(155deg, #263B36 0%, #3D524D 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        .auth-brand::after {
            content: '';
            position: absolute;
            width: 340px;
            height: 340px;
            right: -140px;
            bottom: -150px;
            border-radius: 50%;
            border: 1px solid rgba(212, 164, 52, .28);
            box-shadow: 0 0 0 42px rgba(255, 255, 255, .03), 0 0 0 92px rgba(212, 164, 52, .04);
            pointer-events: none;
        }

        .auth-brand-top {
            display: flex;
            align-items: center;
            gap: .9rem;
            position: relative;
            z-index: 1;
        }

        .auth-logo {
            width: 64px;
            height: 64px;
            flex: 0 0 64px;
            border-radius: 18px;
            background: rgba(255, 255, 255, .12);
            border: 2px solid var(--uk-gold);
            display: grid;
            place-items: center;
            padding: 8px;
            backdrop-filter: blur(8px);
        }

        .auth-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .auth-brand-badge {
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--uk-gold);
        }

        .auth-brand-school {
            font-size: .86rem;
            font-weight: 600;
            color: #E8F1EE;
        }

        .auth-brand h1 {
            font-family: 'Wix Madefor Display', sans-serif;
            font-size: 1.9rem;
            font-weight: 700;
            letter-spacing: -.03em;
            color: #FFFFFF;
            margin: 1.7rem 0 .65rem;
            line-height: 1.15;
            position: relative;
            z-index: 1;
        }

        .auth-brand p.lead-sm {
            font-size: .9rem;
            color: rgba(232, 241, 238, .82);
            max-width: 34ch;
            margin-bottom: 1.85rem;
            line-height: 1.58;
            position: relative;
            z-index: 1;
        }

        .auth-points {
            list-style: none;
            padding: 0;
            margin: 0 0 1.25rem;
            display: grid;
            gap: .72rem;
            position: relative;
            z-index: 1;
        }

        .auth-points li {
            display: flex;
            align-items: center;
            gap: .7rem;
            font-size: .845rem;
            color: #E8F1EE;
            font-weight: 500;
        }

        .auth-points i {
            width: 26px;
            height: 26px;
            flex: 0 0 26px;
            border-radius: 9px;
            display: grid;
            place-items: center;
            font-size: .8rem;
            background: rgba(212, 164, 52, .22);
            color: var(--uk-gold);
        }

        .auth-brand footer {
            font-size: .73rem;
            color: rgba(232, 241, 238, .62);
            letter-spacing: .03em;
            position: relative;
            z-index: 1;
        }

        /* ---------- form panel ---------- */
        .auth-form {
            padding: 2.9rem 2.55rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: var(--uk-surface);
        }

        .auth-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--uk-gold-dark);
            margin-bottom: .45rem;
        }

        .auth-eyebrow::before {
            content: '';
            width: 18px;
            height: 2px;
            border-radius: 2px;
            background: var(--uk-gold);
        }

        .auth-form h2 {
            font-family: 'Wix Madefor Display', sans-serif;
            font-size: 1.6rem;
            font-weight: 700;
            letter-spacing: -.03em;
            color: var(--uk-ink);
            margin-bottom: .35rem;
        }

        .auth-form .sub {
            font-size: .87rem;
            color: var(--uk-muted);
            margin-bottom: 1.7rem;
        }

        .auth-form .form-label { font-size: .8rem; font-weight: 600; color: var(--uk-ink); }

        .auth-form .input-group-text {
            background: var(--uk-surface-container);
            border: 1px solid var(--uk-line-strong);
            color: var(--uk-brand-container);
            border-radius: 12px 0 0 12px;
            padding-inline: .9rem;
        }

        .auth-form .form-control {
            border-radius: 0 12px 12px 0;
            border-left: none;
            padding-block: .72rem;
            border-color: var(--uk-line-strong);
        }

        .auth-form .form-control:focus {
            border-color: var(--uk-teal);
            box-shadow: none;
        }

        .auth-form .input-group:focus-within .input-group-text,
        .auth-form .input-group:focus-within .form-control {
            border-color: var(--uk-teal);
        }

        .auth-form .input-group:focus-within {
            border-radius: 12px;
            box-shadow: 0 0 0 3px rgba(0, 106, 100, 0.14);
        }

        .auth-form .pw-toggle {
            border-radius: 0 12px 12px 0;
            border-left: none;
            cursor: pointer;
            background: var(--uk-surface-low);
            color: var(--uk-muted);
            transition: color .15s ease;
        }

        .auth-form .pw-toggle:hover { color: var(--uk-brand); }

        .auth-form #password {
            border-radius: 0;
            border-right: none;
        }

        .auth-form .btn-primary {
            padding-block: .82rem;
            font-size: .92rem;
            border-radius: 12px;
        }

        .auth-qr-notice {
            margin-top: 1.25rem;
            display: flex;
            align-items: flex-start;
            gap: .65rem;
            padding: .75rem .9rem;
            border-radius: 12px;
            background: var(--uk-surface-container);
            border: 1px solid var(--uk-line);
            font-size: .78rem;
            color: var(--uk-muted);
            line-height: 1.45;
        }

        .auth-qr-notice i {
            color: var(--uk-teal);
            font-size: 1rem;
            margin-top: 1px;
        }

        .auth-meta {
            margin-top: 1.35rem;
            font-size: .73rem;
            color: var(--uk-faint);
            text-align: center;
            line-height: 1.6;
        }

        @media (max-width: 860px) {
            body { padding: 1rem; }
            .auth-shell { grid-template-columns: 1fr; max-width: 440px; border-radius: 22px; }
            .auth-brand { padding: 1.65rem 1.5rem; }
            .auth-brand h1 { font-size: 1.38rem; margin: 1.1rem 0 0; }
            .auth-brand p.lead-sm, .auth-points, .auth-brand footer { display: none; }
            .auth-form { padding: 1.9rem 1.5rem 2.1rem; }
        }
    </style>
</head>

<body>

    <main class="auth-shell">
        <!-- brand side -->
        <aside class="auth-brand">
            <div>
                <div class="auth-brand-top">
                    <div class="auth-logo">
                        <img src="<?= $logo_smki; ?>" alt="Logo SMK Islam 1 Blitar" width="48" height="48">
                    </div>
                    <div>
                        <div class="auth-brand-badge">E-UKK TSM</div>
                        <div class="auth-brand-school">SMK Islam 1 Blitar</div>
                    </div>
                </div>

                <h1>Uji Kompetensi Keahlian<br>Teknik Sepeda Motor</h1>
                <p class="lead-sm">Sistem informasi digital pelaksanaan UKK — penjadwalan, penilaian praktik tandem, dan rekapitulasi nilai secara real-time.</p>

                <ul class="auth-points">
                    <li><i class="bi bi-check-lg" aria-hidden="true"></i> Penilaian praktik tandem real-time (Skala 4)</li>
                    <li><i class="bi bi-check-lg" aria-hidden="true"></i> Ujian teori online anti-curang &amp; kunci otomatis</li>
                    <li><i class="bi bi-check-lg" aria-hidden="true"></i> Cetak kartu peserta, presensi, &amp; berita acara</li>
                </ul>
            </div>
            <footer>&copy; <?= date('Y') ?> SMK Islam 1 Blitar &middot; Jurusan TSM</footer>
        </aside>

        <!-- form side -->
        <section class="auth-form">
            <div class="auth-eyebrow">Portal Masuk</div>
            <h2>Selamat datang</h2>
            <p class="sub">Masuk dengan akun yang telah diberikan admin UKK.</p>

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                    <div class="small"><?= session()->getFlashdata('error') ?></div>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/login') ?>" method="post">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label" for="username">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person" aria-hidden="true"></i></span>
                        <input type="text" name="username" id="username" class="form-control" placeholder="Masukkan username" required autofocus autocomplete="username">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock" aria-hidden="true"></i></span>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required autocomplete="current-password">
                        <button type="button" class="input-group-text pw-toggle" id="togglePassword" aria-label="Tampilkan password">
                            <i class="bi bi-eye" id="eyeIcon" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Masuk Sekarang <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                </button>
            </form>

            <div class="auth-qr-notice">
                <i class="bi bi-qr-code-scan" aria-hidden="true"></i>
                <div>
                    <strong class="text-dark">Peserta Siswa?</strong> Silakan pindai kode QR pada kartu peserta untuk membuka gerbang ujian teori &amp; hasil praktik.
                </div>
            </div>

            <div class="auth-meta">
                Lupa akses akun? Hubungi panitia UKK atau pengawas ruangan.<br>
                &copy; <?= date('Y') ?> Teknik Sepeda Motor &mdash; SMK Islam 1 Blitar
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
            eyeIcon.classList.toggle('bi-eye');
            eyeIcon.classList.toggle('bi-eye-slash');
        });

        const loginForm = document.querySelector('form');
        const loginBtn = loginForm.querySelector('button[type="submit"]');

        loginForm.addEventListener('submit', function() {
            const originalText = loginBtn.innerHTML;
            loginBtn.disabled = true;
            loginBtn.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Mohon tunggu...`;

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
