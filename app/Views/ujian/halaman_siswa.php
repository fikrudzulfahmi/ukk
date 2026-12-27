<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian Teori - UKK</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Red+Hat+Mono:wght@500;600&family=Wix+Madefor+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/ukk.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/ukk.css') ?: '20261227' ?>">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background-color: var(--uk-canvas);
            padding-bottom: 100px;
        }

        /* Exact Stitch Sticky Exam Header */
        .exam-head {
            position: sticky;
            top: 0;
            z-index: 900;
            border-radius: 0 0 20px 20px;
            padding: .85rem 1.25rem;
            color: #fff;
            background: var(--uk-brand-container);
            box-shadow: 0 8px 22px -12px rgba(27, 36, 34, 0.35);
        }

        .exam-head__name {
            font-family: 'Wix Madefor Display', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: -.015em;
            margin: 0;
            color: #FFFFFF;
        }

        .exam-head__meta {
            font-size: .78rem;
            color: var(--uk-brand-on-container);
            display: flex;
            align-items: center;
            gap: .35rem;
        }

        /* Gold Timer Pill matching Stitch */
        .timer-box {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            font-family: 'Red Hat Mono', monospace;
            font-variant-numeric: tabular-nums;
            font-size: .95rem;
            font-weight: 600;
            padding: .38rem .78rem;
            border-radius: 10px;
            background: var(--uk-gold);
            color: var(--uk-on-gold);
            border: none;
        }

        #btnFullscreen {
            background: var(--uk-brand) !important;
            color: var(--uk-brand-on-container) !important;
            border: none !important;
            border-radius: 10px;
        }

        .timer-box.warn {
            background: #f59e0b;
            color: #261900;
        }

        .timer-box.danger {
            background: var(--uk-danger);
            color: #FFFFFF;
            animation: pulse 1.4s infinite;
        }

        @keyframes pulse {
            50% { opacity: .7; }
        }

        .exam-status-banner {
            background: #FFFFFF;
            border: none !important;
            border-radius: 16px;
            box-shadow: var(--uk-shadow-xs);
        }

        #violationInfo {
            display: inline-block;
            background: var(--uk-warning-soft);
            color: var(--uk-warning-ink) !important;
            padding: 2px 10px;
            border-radius: 9999px;
            font-weight: 600;
            font-size: .75rem;
            font-variant-numeric: tabular-nums;
        }

        .soal-card {
            border: none !important;
            border-radius: 24px !important;
            box-shadow: var(--uk-shadow-sm) !important;
            background: #ffffff;
        }

        .soal-card .badge {
            background: var(--uk-brand) !important;
            color: #FFFFFF !important;
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .02em;
            padding: .38rem .85rem;
            border-radius: 9999px;
        }

        .soal-card p.fw-semibold {
            font-size: 1rem;
            line-height: 1.6;
            color: var(--uk-ink) !important;
        }

        /* Exact Stitch Options A-D */
        .option-btn {
            border: 1px solid var(--uk-line-strong);
            background: var(--uk-surface-low);
            border-radius: 14px !important;
            font-size: .92rem;
            color: var(--uk-ink);
            display: flex;
            align-items: flex-start;
            gap: .75rem;
            transition: all .15s ease;
        }

        .option-btn .opt-key {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            flex: 0 0 28px;
            border-radius: 50%;
            background: var(--uk-surface-container);
            color: var(--uk-ink);
            font-weight: 700;
            font-size: .8rem;
        }

        .option-btn:hover {
            border-color: var(--uk-brand);
            background: var(--uk-surface-container);
            color: var(--uk-ink);
        }

        .btn-check:checked + .option-btn {
            border-color: var(--uk-brand) !important;
            background: var(--uk-brand-container) !important;
            color: #FFFFFF !important;
            font-weight: 600;
            box-shadow: 0 8px 18px -10px rgba(38, 59, 54, .5);
        }

        .btn-check:checked + .option-btn .opt-key {
            background: var(--uk-gold) !important;
            color: var(--uk-on-gold) !important;
        }

        .floating-nav {
            position: fixed;
            top: 86px;
            right: 20px;
            width: 256px;
            background: #ffffff;
            padding: 1rem;
            border-radius: 20px;
            border: none;
            box-shadow: var(--uk-shadow);
            max-height: 80vh;
            overflow-y: auto;
            z-index: 800;
        }

        .floating-nav h6 {
            font-size: .84rem;
            font-weight: 700;
            color: var(--uk-ink);
            border-color: var(--uk-line) !important;
        }

        .nav-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 7px;
        }

        /* Exact Stitch Circular Question Numbers */
        .nav-box {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 9999px;
            cursor: pointer;
            font-weight: 600;
            font-size: .84rem;
            font-variant-numeric: tabular-nums;
            text-decoration: none;
            color: var(--uk-muted);
            background-color: var(--uk-surface-container);
            transition: .16s ease;
        }

        .nav-box:hover {
            background: var(--uk-gold);
            color: var(--uk-on-gold);
        }

        .nav-box.answered {
            background: var(--uk-success);
            color: #FFFFFF;
        }

        /* Gold Finish Button matching Stitch */
        .btn-finish {
            background: var(--uk-gold);
            color: var(--uk-on-gold) !important;
            border: none;
            border-radius: 14px;
            font-weight: 700;
            letter-spacing: .01em;
            box-shadow: 0 10px 22px -10px rgba(122, 89, 0, .48);
        }

        .btn-finish:hover {
            background: var(--uk-gold-hover);
            color: var(--uk-on-gold) !important;
        }

        .fs-overlay.gate-mulai {
            background: var(--uk-brand-container);
            z-index: 1085;
        }

        .fs-overlay.gate-mulai ul li { border-color: rgba(255, 255, 255, .18) !important; }

        .fs-overlay {
            position: fixed;
            inset: 0;
            z-index: 2000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background: rgba(38, 59, 54, .95);
            color: #fff;
            text-align: center;
            backdrop-filter: blur(6px);
        }

        .pause-modal-card {
            background: #FFFFFF;
            color: var(--uk-ink);
            border-radius: 24px;
            padding: 1.75rem;
            max-width: 400px;
            width: 100%;
            box-shadow: var(--uk-shadow-lg);
        }

        .fs-overlay.show {
            display: flex;
        }

        @media (max-width: 991.98px) {
            body {
                padding-bottom: 110px;
            }

            .floating-nav {
                position: fixed;
                bottom: 0;
                top: auto;
                left: 0;
                right: 0;
                width: 100%;
                background: rgba(255, 255, 255, 0.96);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                padding: .65rem .85rem env(safe-area-inset-bottom, .65rem);
                border-radius: 18px 18px 0 0;
                border: 1px solid var(--uk-line);
                border-bottom: none;
                box-shadow: 0 -8px 24px rgba(0, 0, 0, 0.08);
                z-index: 1050;
            }

            .nav-title {
                display: none;
            }

            .nav-container {
                flex-wrap: nowrap;
                overflow-x: auto;
                justify-content: flex-start;
                padding-bottom: 4px;
                gap: 8px;
            }

            .nav-container::-webkit-scrollbar {
                height: 4px;
            }

            .nav-container::-webkit-scrollbar-thumb {
                background-color: var(--uk-line-strong);
                border-radius: 10px;
            }

            .nav-box {
                flex: 0 0 auto;
                width: 38px;
                height: 38px;
                font-size: .8rem;
            }
        }
    </style>
</head>

<body>

    <div class="exam-head mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <p class="exam-head__name mb-0"><?= esc($siswa['nama_siswa']) ?></p>
            <div class="exam-head__meta">
                <?= esc($siswa['kelas']) ?> &middot; Ujian Teori UKK
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="timer-box" id="timerBox">
                <span class="material-symbols-outlined" style="font-size:17px;" aria-hidden="true">timer</span>
                <span id="timer">--:--</span>
            </span>
            <button type="button" id="btnFullscreen" class="btn btn-sm fw-semibold d-inline-flex align-items-center gap-1">
                <span class="material-symbols-outlined" style="font-size:17px;" aria-hidden="true">fullscreen</span>
                <span class="d-none d-sm-inline">Layar Penuh</span>
            </button>
        </div>
    </div>

    <div class="container py-3" style="max-width: 1040px;">
        <div class="alert exam-status-banner d-flex flex-wrap align-items-center justify-content-between gap-2 py-2 px-3 mb-4 small" role="alert">
            <div class="d-flex align-items-center gap-2" style="color: var(--uk-teal);">
                <span class="material-symbols-outlined" style="font-size:19px;" aria-hidden="true">cloud_done</span>
                <span class="text-muted">Jawaban tersimpan otomatis. Jangan tutup browser sebelum menekan <strong>Selesai &amp; Kunci</strong>.</span>
            </div>
            <span id="violationInfo">Pelanggaran: <?= (int) $pelanggaran ?><?= $settings['mode_ketat'] ? ' / ' . (int) $settings['batas_pelanggaran'] : '' ?></span>
        </div>

        <div class="floating-nav">
            <h6 class="text-center mb-3 border-bottom pb-2 nav-title">Navigasi Soal</h6>
            <div class="nav-container">
                <?php foreach ($soal as $index => $s): ?>
                    <?php $is_answered = isset($jawaban[$s['id_soal']]) ? 'answered' : ''; ?>
                    <a href="#soal_<?= $index + 1 ?>" class="nav-box <?= $is_answered ?>" id="nav_<?= $s['id_soal'] ?>">
                        <?= $index + 1 ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php foreach ($soal as $index => $s): ?>
            <div class="card border-0 mb-4 soal-card" id="soal_<?= $index + 1 ?>">
                <div class="card-body p-4">
                    <div class="badge mb-3">Soal No. <?= $index + 1 ?></div>
                    <p class="fw-semibold text-dark mb-3"><?= esc($s['pertanyaan']) ?></p>

                    <div class="d-grid gap-2 mt-2">
                        <?php foreach (['A', 'B', 'C', 'D'] as $opt): ?>
                            <?php $sudah_dijawab = (isset($jawaban[$s['id_soal']]) && $jawaban[$s['id_soal']] == $opt) ? 'checked' : ''; ?>
                            <input type="radio" class="btn-check ajax-save"
                                name="soal_<?= $s['id_soal'] ?>"
                                id="q<?= $s['id_soal'] . $opt ?>"
                                value="<?= $opt ?>"
                                data-soal="<?= $s['id_soal'] ?>"
                                <?= $sudah_dijawab ?>>
                            <label class="btn option-btn text-start p-3" for="q<?= $s['id_soal'] . $opt ?>">
                                <span class="opt-key"><?= $opt ?></span>
                                <span><?= esc($s['opsi_' . strtolower($opt)]) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="p-2">
            <button id="btnSelesai" class="btn btn-finish w-100 py-3 d-inline-flex align-items-center justify-content-center gap-2">
                <span class="material-symbols-outlined" style="font-size:20px;" aria-hidden="true">lock</span>
                <span>Selesai &amp; Kunci Jawaban</span>
            </button>
        </div>
    </div>

    <div class="fs-overlay gate-mulai" id="gateMulai">
        <div style="max-width:460px;width:100%">
            <i class="bi bi-shield-check display-4 d-block mb-3"></i>
            <h5 class="fw-bold mb-1">Siap mengerjakan?</h5>
            <p class="small opacity-75 mb-3"><?= esc($siswa['nama_siswa']) ?> &middot; <?= esc($siswa['kelas']) ?></p>

            <ul class="list-unstyled small text-start mx-auto mb-3" style="max-width:340px">
                <li class="d-flex justify-content-between border-bottom border-light border-opacity-25 py-1">
                    <span class="opacity-75">Durasi</span><span class="fw-semibold"><?= (int) $durasi ?> menit</span>
                </li>
                <li class="d-flex justify-content-between border-bottom border-light border-opacity-25 py-1">
                    <span class="opacity-75">Jumlah soal</span><span class="fw-semibold"><?= count($soal) ?></span>
                </li>
                <li class="d-flex justify-content-between py-1">
                    <span class="opacity-75">Waktu mulai</span><span class="fw-semibold">saat tombol ditekan</span>
                </li>
            </ul>

            <p class="small opacity-75 mb-3">
                Setelah dimulai, layar masuk mode penuh. Keluar dari layar ujian membuat ujian
                <strong>dijeda</strong> dan hanya pengawas yang bisa membuka. Waktu tetap berjalan.
            </p>

            <button type="button" class="btn btn-gold btn-lg w-100 fw-bold" id="btnMulaiKerja">
                <span class="material-symbols-outlined me-1" style="font-size:22px;" aria-hidden="true">play_arrow</span> Mulai Mengerjakan
            </button>
            <p class="small text-warning mt-2 mb-0" id="mulaiError"></p>
        </div>
    </div>

    <div class="fs-overlay" id="fsOverlay">
        <div class="pause-modal-card">
            <span class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle" style="width:52px;height:52px;background:var(--uk-danger-soft);color:var(--uk-danger);">
                <span class="material-symbols-outlined" style="font-size:28px;" aria-hidden="true">lock_clock</span>
            </span>
            <h5 class="fw-bold mb-2 text-dark">Ujian Dijeda Sementara</h5>
            <p class="mb-2 small text-muted" id="lockReason">Anda keluar dari layar ujian. Waktu tetap berjalan.</p>
            <p class="fw-bold mb-3 uk-mono text-primary" style="font-size:1.55rem;letter-spacing:.05em"><span id="lockTimer">--:--</span></p>

            <div id="pinWrap" class="d-none">
                <input type="tel" inputmode="numeric" pattern="[0-9]*" maxlength="8" class="form-control form-control-lg text-center mb-2 uk-mono"
                    id="pinInput" placeholder="PIN pengawas" autocomplete="off">
                <button type="button" class="btn btn-primary w-100 py-2 fw-semibold" id="btnPin">
                    <span class="material-symbols-outlined me-1" style="font-size:18px;" aria-hidden="true">lock_open</span> Buka &amp; Lanjutkan
                </button>
                <p class="small text-danger mt-2 mb-0" id="pinError"></p>
            </div>

            <p class="small text-muted mt-3 mb-0" id="lockInfo">Panggil pengawas untuk membuka ujian Anda.</p>
            <button type="button" class="btn btn-link text-muted btn-sm mt-2 d-none" id="btnResumeFs">Kembali ke layar penuh</button>
        </div>
    </div>

    <script>
        (function () {
            const URL_SIMPAN  = "<?= base_url('ujian/simpan_ajax') ?>";
            const URL_LAPOR   = "<?= base_url('ujian/lapor') ?>";
            const URL_SELESAI = "<?= base_url('ujian/selesai') ?>";
            const NONCE       = "<?= esc($nonce, 'js') ?>";
            let   DEADLINE    = <?= (int) $deadline ?>;
            const BELUM_MULAI = <?= !empty($belum_mulai) ? 1 : 0 ?>;
            const TOKEN       = "<?= esc($token ?? '', 'js') ?>";
            const MODE_KETAT  = <?= (int) $settings['mode_ketat'] ?>;
            const BATAS       = <?= (int) $settings['batas_pelanggaran'] ?>;
            const URL_BUKA_PIN = "<?= base_url('ujian/buka_pin') ?>";
            const URL_MULAI    = "<?= base_url('ujian/mulai_kerja') ?>";
            const URL_STATUS   = "<?= base_url('ujian/status_sesi') ?>";
            const PUNYA_PIN    = <?= (int) ($punya_pin ?? 0) ?>;
            const KUNCI_KELUAR = <?= (int) ($kunci_keluar ?? 1) ?>;
            const TERKUNCI_AWAL = <?= (int) ($terkunci ?? 0) ?>;

            let sedangKirim = false;
            let ujianSelesai = false;

            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 1400,
                timerProgressBar: true
            });

            function postForm(url, data) {
                const body = new URLSearchParams(Object.assign({ nonce: NONCE }, data));
                return fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8' },
                    body: body.toString(),
                    credentials: 'same-origin'
                });
            }

            function tampilkanPesanPesan(pesan) {
                Swal.fire({
                    icon: 'error',
                    title: 'Perhatian',
                    text: pesan,
                    confirmButtonColor: '#263B36'
                });
            }

            // ---------------- simpan jawaban ----------------
            document.querySelectorAll('.ajax-save').forEach(function (el) {
                el.addEventListener('change', function () {
                    if (ujianSelesai) return;
                    const idSoal = el.dataset.soal;
                    document.getElementById('nav_' + idSoal).classList.add('answered');

                    postForm(URL_SIMPAN, { id_soal: idSoal, jawaban: el.value })
                        .then(function (res) { return res.json().then(function (j) { return { ok: res.ok, body: j }; }); })
                        .then(function (r) {
                            if (!r.ok || r.body.status !== 'saved') {
                                if (r.body.status === 'terkunci') {
                                    tampilkanJeda('Ujian dijeda. Minta pengawas membuka.');
                                    return;
                                }
                                tampilkanPesanPesan(r.body.message || 'Jawaban gagal disimpan. Periksa koneksi Anda.');
                                return;
                            }
                            Toast.fire({ icon: 'success', title: 'Jawaban tersimpan' });
                        })
                        .catch(function () {
                            Toast.fire({ icon: 'warning', title: 'Koneksi bermasalah, coba pilih ulang' });
                        });
                });
            });

            // ---------------- timer server ----------------
            const timerEl = document.getElementById('timer');
            const timerLock = document.getElementById('lockTimer');
            const timerBox = document.getElementById('timerBox');
            let sudahPeringat5 = false;
            let sudahPeringat1 = false;

            function tick() {
                if (!DEADLINE) {
                    timerEl.textContent = '--:--';
                    if (timerLock) timerLock.textContent = '--:--';
                    return;
                }
                const sisa = Math.max(0, Math.floor((DEADLINE - Date.now()) / 1000));
                const m = String(Math.floor(sisa / 60)).padStart(2, '0');
                const s = String(sisa % 60).padStart(2, '0');
                timerEl.textContent = m + ':' + s;
                if (timerLock) timerLock.textContent = m + ':' + s;

                timerBox.classList.toggle('warn', sisa <= 300 && sisa > 60);
                timerBox.classList.toggle('danger', sisa <= 60);

                if (sisa <= 300 && sisa > 60 && !sudahPeringat5) {
                    sudahPeringat5 = true;
                    Toast.fire({ icon: 'info', title: 'Sisa waktu 5 menit' });
                }
                if (sisa <= 60 && !sudahPeringat1) {
                    sudahPeringat1 = true;
                    Toast.fire({ icon: 'warning', title: 'Sisa waktu 1 menit' });
                }
                if (sisa <= 0) {
                    clearInterval(window.__examTimer);
                    kunciUjian(true);
                }
            }

            window.__examTimer = setInterval(tick, 1000);
            tick();

            // ---------------- lapor pelanggaran ----------------
            let terakhirLapor = {};
            function lapor(jenis, keterangan, detik) {
                const now = Date.now();
                if (terakhirLapor[jenis] && now - terakhirLapor[jenis] < 4000) return;
                terakhirLapor[jenis] = now;

                postForm(URL_LAPOR, { jenis: jenis, keterangan: keterangan || '', detik: String(detik || 0) })
                    .then(function (res) { return res.json(); })
                    .then(function (j) {
                        if (j.status === 'locked' && j.redirect) {
                            ujianSelesai = true;
                            window.location.href = j.redirect;
                            return;
                        }
                        if (typeof j.pelanggaran === 'number') {
                            document.getElementById('violationInfo').textContent =
                                'Pelanggaran tercatat: ' + j.pelanggaran + (MODE_KETAT ? ' / ' + j.batas : '');
                        }
                        if (j.terkunci) {
                            tampilkanJeda('Anda keluar dari layar ujian. Waktu tetap berjalan.');
                        }
                        if (MODE_KETAT && j.pelanggaran >= j.batas) {
                            ujianSelesai = true;
                            window.location.href = j.redirect || '/';
                        }
                    })
                    .catch(function () {});
            }

            // ---------------- layar tetap menyala ----------------
            // HP yang layarnya mati sendiri akan terbaca sebagai "pindah
            // aplikasi". Wake lock mencegah layar tidur selama ujian tampil.
            let wakeLock = null;
            function tahanLayar() {
                if (!('wakeLock' in navigator) || document.hidden || ujianSelesai) return;
                navigator.wakeLock.request('screen').then(function (wl) {
                    wakeLock = wl;
                    wl.addEventListener('release', function () { wakeLock = null; });
                }).catch(function () {});
            }
            if (BELUM_MULAI === 0) tahanLayar();

            let waktuSembunyi = 0;
            document.addEventListener('visibilitychange', function () {
                if (ujianSelesai) return;
                if (document.hidden) {
                    waktuSembunyi = Date.now();
                    return;
                }

                // Kembali terlihat: minta izin layar-menyala lagi.
                tahanLayar();

                if (!waktuSembunyi) return;
                const lama = Date.now() - waktuSembunyi;
                waktuSembunyi = 0;
                // Abaikan kedip singkat (< 2 detik): notifikasi/rotasi layar.
                if (lama <= 2000) return;

                // Server yang memutuskan jeda: jeda hanya untuk halaman
                // tersembunyi >= GRACE_DETIK. Layar mati sebentar tidak dijeda.
                lapor('pindah_tab', 'Keluar halaman ' + Math.round(lama / 1000) + ' detik', Math.round(lama / 1000));
                if (!KUNCI_KELUAR && MODE_KETAT) {
                    Toast.fire({ icon: 'warning', title: 'Berpindah aplikasi tercatat' });
                }
            });

            document.addEventListener('copy', function () { lapor('copy', 'Percobaan menyalin soal'); });

            // ---------------- layar penuh + kunci jeda ----------------
            const btnFs = document.getElementById('btnFullscreen');
            const overlay = document.getElementById('fsOverlay');
            const btnResume = document.getElementById('btnResumeFs');
            const pinWrap = document.getElementById('pinWrap');
            const pinInput = document.getElementById('pinInput');
            const pinError = document.getElementById('pinError');
            const lockReason = document.getElementById('lockReason');
            const lockInfo = document.getElementById('lockInfo');
            const btnPin = document.getElementById('btnPin');

            let sedangJeda = false;

            function masukFullscreen() {
                const el = document.documentElement;
                const req = el.requestFullscreen || el.webkitRequestFullscreen || el.msRequestFullscreen;
                if (req) {
                    try {
                        const p = req.call(el);
                        if (p && typeof p.catch === 'function') p.catch(function () {});
                    } catch (e) {}
                }
            }

            // Panel pengawasan bisa membuka jeda tanpa PIN. Klien memeriksa
            // status tiap 5 detik selama layar jeda tampil.
            let timerPoll = null;

            function mulaiPoll() {
                if (timerPoll) return;
                timerPoll = setInterval(function () {
                    postForm(URL_STATUS, {})
                        .then(function (r) { return r.json(); })
                        .then(function (j) {
                            if (j.status !== 'active' || Number(j.terkunci) !== 0) return;
                            tutupJeda();
                            Toast.fire({ icon: 'success', title: 'Ujian dibuka pengawas' });
                        })
                        .catch(function () {});
                }, 5000);
            }

            function stopPoll() {
                if (timerPoll) clearInterval(timerPoll);
                timerPoll = null;
            }

            function tampilkanJeda(alasan) {
                if (ujianSelesai) return;
                sedangJeda = true;
                mulaiPoll();
                lockReason.textContent = alasan;
                pinWrap.classList.toggle('d-none', !PUNYA_PIN);
                btnResume.classList.toggle('d-none', PUNYA_PIN || !KUNCI_KELUAR);
                lockInfo.textContent = PUNYA_PIN
                    ? 'PIN dipegang pengawas. Tanpa PIN, pengawas bisa membuka dari panel admin.'
                    : 'Panggil pengawas untuk membuka ujian Anda dari panel admin.';
                pinError.textContent = '';
                overlay.classList.add('show');
                document.body.style.overflow = 'hidden';
                if (PUNYA_PIN) {
                    setTimeout(function () { pinInput.focus(); }, 50);
                }
            }

            function tutupJeda() {
                sedangJeda = false;
                stopPoll();
                overlay.classList.remove('show');
                document.body.style.overflow = '';
                pinInput.value = '';
                pinError.textContent = '';
            }

            function cobaPin() {
                if (!sedangJeda) return;
                const pin = (pinInput.value || '').replace(/\D/g, '');
                if (!pin) {
                    pinError.textContent = 'Masukkan PIN pengawas.';
                    return;
                }

                btnPin.disabled = true;
                btnPin.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Memeriksa...';

                postForm(URL_BUKA_PIN, { pin: pin })
                    .then(function (res) { return res.json().then(function (j) { return { ok: res.ok, body: j }; }); })
                    .then(function (r) {
                        btnPin.disabled = false;
                        btnPin.innerHTML = '<i class="bi bi-unlock-fill me-1"></i> Buka &amp; Lanjutkan';

                        if (r.ok && r.body.status === 'ok') {
                            tutupJeda();
                            masukFullscreen();
                            Toast.fire({ icon: 'success', title: 'Ujian dilanjutkan' });
                            return;
                        }

                        pinError.textContent = r.body.message || 'PIN salah.';
                        pinInput.value = '';
                        pinInput.focus();
                    })
                    .catch(function () {
                        btnPin.disabled = false;
                        btnPin.innerHTML = '<i class="bi bi-unlock-fill me-1"></i> Buka &amp; Lanjutkan';
                        pinError.textContent = 'Koneksi bermasalah. Coba lagi.';
                    });
            }

            btnFs.addEventListener('click', masukFullscreen);
            btnPin.addEventListener('click', cobaPin);
            pinInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') { e.preventDefault(); cobaPin(); }
            });
            // Jangan pernah menutup layar jeda dari sisi klien: itu membuat
            // siswa bisa menjawab walau server masih menandai sesi terkunci.
            btnResume.addEventListener('click', function () {
                masukFullscreen();
            });

            document.addEventListener('fullscreenchange', function () {
                if (ujianSelesai || !KUNCI_KELUAR) return;
                if (document.fullscreenElement) return;

                // Layar mati / app switcher juga menutup layar penuh. Itu
                // ditangani jalur visibilitychange; jangan dobel hukum.
                if (document.hidden) return;

                tampilkanJeda('Anda keluar dari layar penuh. Waktu tetap berjalan.');
                lapor('keluar_fullscreen', 'Keluar dari layar penuh');
            });

            // ---------------- gerbang mulai ----------------
            const gate = document.getElementById('gateMulai');
            const btnMulaiKerja = document.getElementById('btnMulaiKerja');
            const mulaiError = document.getElementById('mulaiError');

            function mulaiSekarang() {
                if (btnMulaiKerja.disabled === true && btnMulaiKerja.dataset.kirim === '1') return;
                btnMulaiKerja.dataset.kirim = '1';
                btnMulaiKerja.disabled = true;
                mulaiError.textContent = '';
                btnMulaiKerja.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyiapkan soal...';

                // Klik ini adalah gerak pengguna yang sah: layar penuh bisa
                // langsung diminta tanpa jeda navigasi.
                masukFullscreen();

                postForm(URL_MULAI, { token: TOKEN })
                    .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, body: j }; }); })
                    .then(function (r) {
                        if (r.body.status === 'selesai' && r.body.redirect) {
                            window.location.href = r.body.redirect;
                            return;
                        }
                        if (!r.ok || r.body.status !== 'ok') {
                            throw new Error(r.body.message || 'Gagal memulai ujian.');
                        }

                        DEADLINE = Number(r.body.deadline) || 0;
                        gate.classList.remove('show');
                        document.body.style.overflow = '';
                        tahanLayar();
                        tick();

                        Toast.fire({ icon: 'success', title: 'Ujian dimulai. Waktu berjalan.' });
                        if (Number(r.body.terkunci) === 1) {
                            tampilkanJeda('Ujian Anda dijeda. Minta pengawas membuka dengan PIN.');
                        }
                    })
                    .catch(function (e) {
                        mulaiError.textContent = e.message || 'Gagal memulai. Periksa koneksi lalu coba lagi.';
                        btnMulaiKerja.disabled = false;
                        btnMulaiKerja.dataset.kirim = '0';
                        btnMulaiKerja.innerHTML = '<i class="bi bi-play-fill me-1"></i> Mulai Mengerjakan';
                        masukFullscreen();
                    });
            }

            if (BELUM_MULAI === 1) {
                gate.classList.add('show');
                document.body.style.overflow = 'hidden';
                btnMulaiKerja.addEventListener('click', mulaiSekarang);
            }

            // Layar dikunci langsung bila server sudah menandai sesi ini dijeda
            if (TERKUNCI_AWAL === 1) {
                tampilkanJeda('Ujian Anda dijeda. Minta pengawas membuka dengan PIN.');
            }

            // ---------------- selesai ----------------
            function kunciUjian(otomatis) {
                if (ujianSelesai) return;
                ujianSelesai = true;

                const btn = document.getElementById('btnSelesai');
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Mengunci jawaban...';

                if (otomatis) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Waktu Habis',
                        text: 'Jawaban Anda dikunci otomatis oleh server.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: function () { Swal.showLoading(); }
                    });
                }

                postForm(URL_SELESAI, {})
                    .then(function (res) { return res.json(); })
                    .then(function (j) {
                        window.location.href = j.redirect || "<?= base_url('ujian/status/' . esc($token ?? '', 'url')) ?>";
                    })
                    .catch(function () {
                        // Server mungkin sudah mengunci; cek halaman status.
                        window.location.href = "<?= base_url('ujian/status/' . esc($token ?? '', 'url')) ?>";
                    });
            }

            document.getElementById('btnSelesai').addEventListener('click', function () {
                const totalSoal = document.querySelectorAll('.soal-card').length;
                const terjawab = document.querySelectorAll('.btn-check:checked').length;

                if (terjawab < totalSoal) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Belum Selesai',
                        text: 'Anda baru menjawab ' + terjawab + ' dari ' + totalSoal + ' soal. Lengkapi dulu semua jawaban.',
                        confirmButtonText: 'Kembali Mengerjakan',
                        confirmButtonColor: '#263B36'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Selesai Ujian?',
                    text: 'Jawaban akan dikunci dan tidak bisa diubah lagi.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Selesai',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then(function (r) {
                    if (r.isConfirmed) kunciUjian(false);
                });
            });

            // Sisa jawaban yang belum tersimpan saat halaman ditutup
            window.addEventListener('pagehide', function () {
                if (ujianSelesai) return;
                const dipilih = document.querySelector('.btn-check:checked');
                if (dipilih) {
                    const body = new URLSearchParams({ nonce: NONCE, id_soal: dipilih.dataset.soal, jawaban: dipilih.value });
                    if (navigator.sendBeacon) {
                        navigator.sendBeacon(URL_SIMPAN, body);
                    }
                }
            });
        })();
    </script>
</body>

</html>
