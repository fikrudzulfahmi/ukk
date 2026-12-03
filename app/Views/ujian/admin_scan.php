<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buka Ujian Siswa - UKK</title>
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
            background: #f6f7fb;
            padding: 1.25rem;
        }

        .scan-card {
            max-width: 460px;
            width: 100%;
            border-radius: 22px;
            border: 1px solid var(--uk-line);
            box-shadow: 0 28px 70px -46px rgba(16, 24, 40, .55);
        }
    </style>
</head>

<body>
    <div class="card scan-card p-4">
        <div class="card-body">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="badge bg-dark">MODE PENGAWAS</span>
                <small class="text-muted">Anda sedang login sebagai <?= esc(session()->get('role')) ?></small>
            </div>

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
                    <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                        <i class="bi bi-unlock-fill me-1"></i> Buka &amp; Lanjutkan Ujian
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
