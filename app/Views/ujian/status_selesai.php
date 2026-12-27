<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian Selesai - UKK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f0f2f5;
        }

        .finish-card {
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        }

        .icon-box {
            width: 80px;
            height: 80px;
            background: #d1e7dd;
            color: #198754;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin: 0 auto 20px;
            font-size: 2.5rem;
        }

        /* Tambahan style untuk kotak nilai */
        .score-box {
            background-color: #e0f2fe;
            /* Warna biru muda yang lembut */
            border: 1px solid #bae6fd;
            border-radius: 15px;
        }
    </style>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Red+Hat+Mono:wght@500;600&family=Wix+Madefor+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/ukk.css') ?>">

    <style>
        body {
            background:
                radial-gradient(760px 420px at 12% -10%, rgba(0, 106, 100, .14), transparent 62%),
                radial-gradient(680px 420px at 100% 108%, rgba(212, 164, 52, .16), transparent 60%),
                var(--uk-canvas);
        }

        .finish-card {
            border-radius: 24px;
            border: 1px solid var(--uk-line);
            box-shadow: var(--uk-shadow-lg);
            background: var(--uk-surface);
        }

        .icon-box {
            width: 74px;
            height: 74px;
            background: var(--uk-success-soft);
            color: var(--uk-success-ink);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 22px;
            margin: 0 auto 18px;
            font-size: 2rem;
        }

        .score-box {
            background: linear-gradient(135deg, #263B36 0%, #3D524D 100%);
            border: 1px solid rgba(212, 164, 52, .4);
            border-radius: 18px;
            color: #FFFFFF;
        }
        .score-box .text-primary,
        .score-box .display-3,
        .score-box .display-4,
        .score-box h1,
        .score-box h2 {
            color: var(--uk-gold) !important;
            font-family: 'Wix Madefor Display', sans-serif;
            font-variant-numeric: tabular-nums;
        }
        .score-box span { color: rgba(232, 241, 238, .85) !important; }
    </style>
</head>

<body>

    <div class="container d-flex align-items-center justify-content-center vh-100">
        <div class="col-md-5 col-lg-4 w-100" style="max-width: 400px;">
            <div class="card finish-card p-4 text-center">
                <div class="card-body">
                    <div class="icon-box">
                        <i class="bi bi-check-all"></i>
                    </div>

                    <h3 class="fw-bold text-dark mb-2">Terima Kasih!</h3>
                    <h5 class="text-primary fw-bold mb-3">
                        <?= isset($nama_siswa) ? strtoupper(esc($nama_siswa)) : 'Peserta Ujian' ?>
                    </h5>
                    <p class="text-muted mb-4">
                        Ujian Teori Anda telah berhasil diselesaikan dan jawaban telah <strong>dikunci</strong>.
                    </p>

                    <div class="score-box p-4 mb-4">
                        <span class="d-block text-primary fw-semibold mb-1">Nilai Akhir Anda</span>
                        <h1 class="display-2 fw-bold text-primary mb-0">
                            <?= isset($nilai) ? round($nilai) : '0' ?>
                        </h1>
                    </div>
                    <hr class="my-4 opacity-25">
                    <div class="text-center mt-4">
                        <a href="<?= base_url('ujian/hasil/' . rawurlencode($token)) ?>" class="btn btn-primary btn-lg rounded-pill shadow-sm">
                            <i class="bi bi-clipboard-check me-2"></i> Cek Hasil Ujian Praktik
                        </a>
                    </div>
                    <hr class="my-4 opacity-25">

                    <p class="small text-secondary mb-0">
                        Silakan letakkan perangkat Anda atau kembali ke pengawas ruangan.
                    </p>
                </div>
            </div>

            <p class="text-center mt-4 text-muted small">
                &copy; <?= date('Y') ?> UKK System - Digital Examination
            </p>
        </div>
    </div>

</body>

</html>