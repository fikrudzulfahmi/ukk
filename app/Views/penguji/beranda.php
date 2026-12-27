<?= $this->extend('layout/penguji_layout') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-column gap-4" style="max-width: 720px; margin: 0 auto;">

    <!-- Sapaan Personal -->
    <section aria-label="Sapaan Penguji">
        <h1 class="fw-bold text-dark mb-1" style="font-size: 1.55rem;">Selamat bertugas, <?= esc(session()->get('nama_lengkap') ?? 'Penguji') ?></h1>
        <p class="text-muted small mb-0"><?= date('d M Y') ?> · Anda diplot di <?= count($pos_hari_ini ?? []) ?> POS hari ini.</p>
    </section>

    <!-- 5 Kartu Statistik Penguji (Exact Stitch beranda_penguji.html) -->
    <section aria-label="Ringkasan Penilaian" class="row g-3">
        <!-- Featured Gold Card: Diuji Hari Ini -->
        <div class="col-12">
            <article class="d-flex align-items-center justify-content-between gap-3 p-3 p-md-4 rounded-4" style="background: var(--uk-gold); color: var(--uk-on-gold);">
                <div>
                    <p class="fw-semibold mb-1" style="font-size: .85rem; color: var(--uk-on-gold);">Diuji Hari Ini</p>
                    <p class="mb-0 fw-bold tabular-nums" style="font-family: 'Wix Madefor Display', sans-serif; font-size: 2rem; line-height: 1.1; color: var(--uk-on-gold);">
                        <?= (int) $hari_ini ?> Siswa
                    </p>
                </div>
                <span class="d-inline-flex align-items-center justify-content-center rounded-4 flex-shrink-0" style="width: 52px; height: 52px; background: var(--uk-brand-container); color: var(--uk-gold);">
                    <span class="material-symbols-outlined" style="font-size: 26px;" aria-hidden="true">groups</span>
                </span>
            </article>
        </div>

        <!-- Total Diuji -->
        <div class="col-6">
            <article class="p-3 p-md-4 rounded-4 h-100 d-flex flex-column gap-1" style="background: var(--uk-brand-container); color: var(--uk-brand-on-container);">
                <span class="small fw-semibold">Total Diuji</span>
                <p class="mb-0 fw-bold text-white tabular-nums" style="font-family: 'Wix Madefor Display', sans-serif; font-size: 1.75rem; line-height: 1.15;"><?= (int) $total_siswa ?></p>
                <span style="font-size: .76rem; opacity: .82;">Lintas <?= (int) $jumlah_pos ?> POS</span>
            </article>
        </div>

        <!-- Sudah Selesai -->
        <div class="col-6">
            <article class="card h-100 p-3 p-md-4 d-flex flex-column gap-1">
                <span class="small fw-semibold" style="color: var(--uk-success);">Sudah Selesai</span>
                <p class="mb-0 fw-bold text-dark tabular-nums" style="font-family: 'Wix Madefor Display', sans-serif; font-size: 1.75rem; line-height: 1.15;"><?= (int) $selesai ?></p>
                <span class="text-muted" style="font-size: .76rem;">Semua elemen terisi</span>
            </article>
        </div>

        <!-- Masih Proses -->
        <div class="col-6">
            <article class="card h-100 p-3 p-md-4 d-flex flex-column gap-1">
                <span class="small fw-semibold" style="color: var(--uk-warning);">Masih Proses</span>
                <p class="mb-0 fw-bold text-dark tabular-nums" style="font-family: 'Wix Madefor Display', sans-serif; font-size: 1.75rem; line-height: 1.15;"><?= (int) $proses ?></p>
                <span class="text-muted" style="font-size: .76rem;">Sebagian terisi</span>
            </article>
        </div>

        <!-- Belum Dinilai -->
        <div class="col-6">
            <article class="card h-100 p-3 p-md-4 d-flex flex-column gap-1">
                <span class="small fw-semibold text-muted">Belum Dinilai</span>
                <p class="mb-0 fw-bold text-dark tabular-nums" style="font-family: 'Wix Madefor Display', sans-serif; font-size: 1.75rem; line-height: 1.15;"><?= (int) $belum ?></p>
                <span class="text-muted" style="font-size: .76rem;">Menunggu giliran</span>
            </article>
        </div>
    </section>

    <!-- POS Anda Hari Ini -->
    <section aria-label="POS Anda Hari Ini" class="d-flex flex-column gap-2">
        <div class="d-flex align-items-center justify-content-between mb-1">
            <h2 class="fw-bold mb-0 fs-5 text-dark">POS Anda Hari Ini</h2>
            <a href="<?= base_url('penilaian/input') ?>" class="small fw-semibold text-decoration-none" style="color: var(--uk-teal);">Semua Tanggal</a>
        </div>

        <?php if (empty($pos_hari_ini)): ?>
            <div class="card p-4 text-center">
                <span class="material-symbols-outlined d-block mx-auto mb-2 text-muted" style="font-size: 32px;" aria-hidden="true">event_busy</span>
                <p class="fw-semibold text-dark mb-1 small">Tidak ada jadwal penilaian hari ini</p>
                <p class="text-muted mb-0" style="font-size: .8rem;">Silakan pilih tanggal lain melalui tombol Input Nilai.</p>
            </div>
        <?php else: ?>
            <?php foreach ($pos_hari_ini as $idx => $p): ?>
                <?php $isGold = ($idx % 2 === 1); ?>
                <a href="<?= base_url('penilaian/input?date=' . date('Y-m-d') . '&id_pos=' . $p['id_pos']) ?>"
                    class="card p-3 d-flex flex-row align-items-center justify-content-between gap-3 text-decoration-none pg-pos-item">
                    <div class="d-flex align-items-center gap-3 min-w-0">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                            style="width: 44px; height: 44px; background: <?= $isGold ? 'var(--uk-gold)' : 'var(--uk-brand-container)' ?>; color: <?= $isGold ? 'var(--uk-on-gold)' : 'var(--uk-gold)' ?>;">
                            <span class="material-symbols-outlined" style="font-size: 22px;" aria-hidden="true"><?= $isGold ? 'bolt' : 'build' ?></span>
                        </span>
                        <div class="min-w-0">
                            <p class="fw-bold text-dark mb-0 text-truncate"><?= esc($p['nama_pos']) ?></p>
                            <p class="text-muted mb-0" style="font-size: .78rem;">Buka antrian penilaian hari ini</p>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-primary flex-shrink-0" aria-hidden="true">arrow_forward</span>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <!-- Tombol Aksi Cepat -->
    <section aria-label="Aksi Cepat Penguji" class="row g-2">
        <div class="col-6">
            <a href="<?= base_url('penilaian/input') ?>" class="btn btn-primary w-100 py-2 d-inline-flex align-items-center justify-content-center gap-2">
                <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">edit_square</span>
                <span>Input Nilai</span>
            </a>
        </div>
        <div class="col-6">
            <a href="<?= base_url('penilaian/riwayat') ?>" class="btn btn-white border-0 shadow-sm w-100 py-2 d-inline-flex align-items-center justify-content-center gap-2">
                <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">history</span>
                <span>Lihat Riwayat</span>
            </a>
        </div>
    </section>
</div>

<style>
    .pg-pos-item {
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .pg-pos-item:hover {
        transform: translateY(-2px);
        box-shadow: var(--uk-shadow);
    }
</style>
<?= $this->endSection() ?>
