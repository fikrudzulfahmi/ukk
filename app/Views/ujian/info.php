<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($judul ?? 'Informasi Ujian') ?> - UKK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/ukk.css') ?>">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background:
                radial-gradient(760px 420px at 12% -10%, rgba(99, 102, 241, .16), transparent 62%),
                radial-gradient(680px 420px at 100% 108%, rgba(168, 85, 247, .16), transparent 60%),
                #f6f7fb;
            padding: 1.25rem;
        }

        .info-card {
            max-width: 430px;
            width: 100%;
            border-radius: 24px;
            border: 1px solid var(--uk-line);
            box-shadow: 0 28px 70px -46px rgba(16, 24, 40, .55);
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
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #b91c1c;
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
