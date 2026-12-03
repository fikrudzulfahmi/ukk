<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h5 class="fw-bold mb-1">Pengawasan Ujian Teori</h5>
                <small class="text-muted">Peserta yang keluar layar penuh atau berpindah aplikasi akan dijeda sampai Anda buka.</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2">
                    <i class="bi bi-pause-circle-fill me-1"></i><?= (int) $dijeda ?> dijeda
                </span>
                <a href="<?= base_url('pengawasan') ?>" class="btn btn-light btn-sm border">
                    <i class="bi bi-arrow-clockwise me-1"></i> Segarkan
                </a>
            </div>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success border-0 shadow-sm"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger border-0 shadow-sm"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?php if (!$adaJeda): ?>
        <div class="alert alert-warning border-0 shadow-sm">
            Kolom penguncian belum terpasang di server. Jalankan patch skema keamanan ujian lebih dulu.
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4" width="60">No</th>
                        <th>Peserta</th>
                        <th>Kelas</th>
                        <th class="text-center">Mulai</th>
                        <th class="text-center">Sisa Waktu</th>
                        <th class="text-center">Pelanggaran</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($sesi)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">Belum ada peserta yang sedang mengerjakan ujian.</td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($sesi as $i => $s): ?>
                        <?php
                            $sisa    = (int) $s['sisa'];
                            $menit   = intdiv($sisa, 60);
                            $detik   = $sisa % 60;
                            $jeda    = (int) ($s['terkunci'] ?? 0) === 1;
                        ?>
                        <tr class="<?= $jeda ? 'table-danger' : '' ?>">
                            <td class="ps-4 text-muted"><?= $i + 1 ?></td>
                            <td>
                                <div class="fw-bold"><?= esc($s['nama_siswa'] ?? '-') ?></div>
                                <small class="text-muted"><?= esc($s['nisn'] ?? '') ?></small>
                            </td>
                            <td><span class="badge bg-light text-dark border"><?= esc($s['kelas'] ?? '-') ?></span></td>
                            <td class="text-center small"><?= esc(date('H:i', strtotime($s['mulai_at']))) ?></td>
                            <td class="text-center fw-semibold <?= $sisa <= 300 ? 'text-danger' : '' ?>">
                                <?= sprintf('%02d:%02d', $menit, $detik) ?>
                            </td>
                            <td class="text-center">
                                <?php $jml = (int) ($s['pelanggaran'] ?? 0); ?>
                                <?php if ($jml > 0): ?>
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle"><?= $jml ?>x</span>
                                <?php else: ?>
                                    <span class="text-muted small">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($jeda): ?>
                                    <span class="badge bg-danger"><i class="bi bi-pause-fill me-1"></i>Dijeda</span>
                                    <?php if (!empty($s['terkunci_alasan'])): ?>
                                        <div class="small text-muted mt-1"><?= esc(str_replace('_', ' ', $s['terkunci_alasan'])) ?></div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Mengerjakan</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($jeda): ?>
                                    <form method="post" action="<?= base_url('pengawasan/buka/' . (int) $s['id_sesi']) ?>" class="d-inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-success btn-sm fw-semibold">
                                            <i class="bi bi-unlock-fill me-1"></i>Buka
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-muted small">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <p class="small text-muted mt-3 mb-0">
        <i class="bi bi-info-circle me-1"></i>
        Peserta juga bisa dibuka sendiri dengan PIN pengawas (diatur di menu Session Event). Tanpa PIN, hanya panel ini yang bisa membuka.
    </p>
</div>
<?= $this->endSection() ?>
