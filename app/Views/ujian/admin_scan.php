<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buka Ujian Siswa - UKK</title>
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

        .scan-card {
            max-width: 460px;
            width: 100%;
            border-radius: 24px;
            border: 1px solid var(--uk-line);
            box-shadow: var(--uk-shadow-lg);
            overflow: hidden;
            background: var(--uk-surface);
        }

        .scan-card__head {
            background: var(--uk-brand);
            color: #FFFFFF;
            padding: 1rem 1.35rem;
            border-bottom: 2px solid var(--uk-gold);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .5rem;
        }
    </style>
</head>

<body>
    <div class="card scan-card border-0">
        <div class="scan-card__head">
            <span class="badge rounded-pill" style="background: var(--uk-gold); color: var(--uk-on-gold);">MODE PENGAWAS</span>
            <small style="color: rgba(232,241,238,.8);">Login: <?= esc(session()->get('role')) ?></small>
        </div>
        <div class="card-body p-4">

            <h5 class="fw-bold mb-1"><?= esc($siswa['nama_siswa']) ?></h5>
            <p class="text-muted small mb-3">
                <?= esc($siswa['kelas']) ?> &middot; NISN <?= esc($siswa['nisn']) ?>
            </p>

            <?php if (!$sesi): ?>
                <div class="alert alert-secondary border-0 small mb-3">
                    Siswa ini sedang tidak punya sesi ujian aktif.
                </div>
            <?php else: ?>
                <ul class="list-unstyled small mb-3">
                    <li class="d-flex justify-content-between border-bottom py-1">
                        <span class="text-muted">Mulai</span>
                        <span class="fw-semibold"><?= esc(date('d M H:i', strtotime($sesi['mulai_at']))) ?></span>
                    </li>
                    <li class="d-flex justify-content-between border-bottom py-1">
                        <span class="text-muted">Sisa waktu</span>
                        <span class="fw-semibold"><?= max(0, (int) floor((strtotime($sesi['deadline_at']) - time()) / 60)) ?> menit</span>
                    </li>
                    <li class="d-flex justify-content-between border-bottom py-1">
                        <span class="text-muted">Pelanggaran</span>
                        <span class="fw-semibold"><?= (int) $sesi['pelanggaran'] ?>x</span>
                    </li>
                    <li class="d-flex justify-content-between py-1">
                        <span class="text-muted">Status</span>
                        <?php if ((int) ($sesi['terkunci'] ?? 0) === 1): ?>
                            <span class="badge bg-danger">Dijeda</span>
                        <?php else: ?>
                            <span class="badge bg-success-subtle text-success border border-success-subtle">Mengerjakan</span>
                        <?php endif; ?>
                    </li>
                </ul>

                <form method="post" action="<?= base_url('pengawasan/buka/' . (int) $sesi['id_sesi']) ?>" class="mb-3">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                        <i class="bi bi-unlock-fill me-1" style="color: var(--uk-gold);"></i> Buka &amp; Lanjutkan Ujian
                    </button>
                </form>
            <?php endif; ?>

            <?php if (!empty($log)): ?>
                <details class="small">
                    <summary class="text-muted">Riwayat terakhir (<?= count($log) ?>)</summary>
                    <ul class="list-unstyled mt-2 mb-0">
                        <?php foreach ($log as $l): ?>
                            <li class="d-flex justify-content-between border-bottom py-1">
                                <span><?= esc(str_replace('_', ' ', $l['jenis'])) ?></span>
                                <span class="text-muted"><?= esc(date('H:i:s', strtotime($l['created_at']))) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </details>
            <?php endif; ?>

            <a href="<?= base_url('pengawasan') ?>" class="btn btn-link btn-sm w-100 mt-3 text-decoration-none">Buka panel pengawasan</a>
        </div>
    </div>
</body>

</html>
