<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($judul ?? 'Informasi Ujian') ?> - UKK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Red+Hat+Mono:wght@500;600&family=Wix+Madefor+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/ukk.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/ukk.css') ?: '20261227' ?>">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background:
                radial-gradient(760px 420px at 12% -10%, rgba(0, 106, 100, .14), transparent 62%),
                radial-gradient(680px 420px at 100% 108%, rgba(212, 164, 52, .16), transparent 60%),
                var(--uk-canvas);
            padding: 1.25rem;
        }

        .info-card {
            max-width: 430px;
            width: 100%;
            border-radius: 24px;
            border: 1px solid var(--uk-line);
            box-shadow: var(--uk-shadow-lg);
            background: var(--uk-surface);
        }

        .info-icon {
            width: 74px;
            height: 74px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 22px;
            margin: 0 auto 18px;
            font-size: 2rem;
            background: var(--uk-danger-soft);
            color: var(--uk-danger-ink);
        }
    </style>
</head>

<body>
    <div class="card info-card p-4 text-center">
        <div class="card-body">
            <div class="info-icon"><i class="bi bi-shield-exclamation"></i></div>
            <h4 class="fw-bold mb-2"><?= esc($judul ?? 'Informasi') ?></h4>
            <p class="text-muted mb-0"><?= esc($pesan ?? '') ?></p>
        </div>
    </div>
</body>

</html>
