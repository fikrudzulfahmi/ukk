<?= $this->extend('layout/penguji_layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-2 py-md-3 px-0">

    <div class="mb-4">
        <div class="uk-eyebrow">Panel Penguji</div>
        <h1 class="fw-bold text-dark mb-1 fs-3">Halo, <?= esc(session()->get('nama_lengkap') ?? 'Penguji') ?></h1>
        <p class="text-muted mb-0 small">Ringkasan penilaian praktik yang menjadi tanggung jawab Anda.</p>
    </div>

    <!-- 5 Kartu Statistik Penguji (Stitch Sage & Ochre) -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-4">
            <div class="uk-stat uk-stat--gold">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="uk-stat__label">Diuji Hari Ini</span>
                    <span class="uk-stat__icon" style="width:38px;height:38px;font-size:1.05rem;"><i class="bi bi-calendar-check-fill"></i></span>
                </div>
                <div class="uk-stat__value"><?= (int) $hari_ini ?> <span class="fs-6 fw-semibold uk-stat__unit">siswa</span></div>
                <div class="small mt-1 uk-mono" style="color: rgba(38, 25, 0, 0.72); font-size: .72rem;"><?= date('d M Y') ?></div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="uk-stat uk-stat--dark">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="uk-stat__label">Total Siswa Diuji</span>
                    <span class="uk-stat__icon" style="width:38px;height:38px;font-size:1.05rem;"><i class="bi bi-people-fill"></i></span>
                </div>
                <div class="uk-stat__value"><?= (int) $total_siswa ?> <span class="fs-6 fw-semibold uk-stat__unit">siswa</span></div>
                <div class="small mt-1" style="color: rgba(232, 241, 238, 0.72); font-size: .72rem;"><?= (int) $jumlah_pos ?> pos aktif</div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card h-100 pg-stat pg-stat--green">
                <div class="card-body">
                    <div class="pg-stat__label">Sudah Selesai Dinilai</div>
                    <div class="pg-stat__value"><?= (int) $selesai ?> <span>siswa</span></div>
                    <div class="pg-stat__hint">Semua elemen terisi</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-6">
            <div class="card h-100 pg-stat pg-stat--amber">
                <div class="card-body">
                    <div class="pg-stat__label">Masih Proses Dinilai</div>
                    <div class="pg-stat__value"><?= (int) $proses ?> <span>siswa</span></div>
                    <div class="pg-stat__hint">Sebagian elemen sudah terisi</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-6">
            <div class="card h-100 pg-stat pg-stat--red">
                <div class="card-body">
                    <div class="pg-stat__label">Belum Dinilai</div>
                    <div class="pg-stat__value"><?= (int) $belum ?> <span>siswa</span></div>
                    <div class="pg-stat__hint">Belum ada nilai masuk</div>
                </div>
            </div>
        </div>
    </div>

    <!-- POS Anda Hari Ini -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center gap-2">
            <div>
                <h2 class="fw-bold mb-0 fs-6">POS Anda Hari Ini</h2>
                <small class="text-muted">Langsung masuk ke daftar antrian penilaian</small>
            </div>
            <a href="<?= base_url('penilaian/input') ?>" class="btn btn-sm btn-outline-primary rounded-pill">
                Semua Tanggal
            </a>
        </div>
        <div class="card-body">
            <?php if (empty($pos_hari_ini)): ?>
                <div class="uk-empty py-4">
                    <div class="uk-empty__icon"><i class="bi bi-calendar-x"></i></div>
                    <h6 class="mb-1">Tidak ada jadwal hari ini</h6>
                    <p class="mb-0">Tidak ada jadwal penilaian untuk Anda pada tanggal <?= date('d M Y') ?>.</p>
                </div>
            <?php else: ?>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($pos_hari_ini as $p): ?>
                        <a href="<?= base_url('penilaian/input?date=' . date('Y-m-d') . '&id_pos=' . $p['id_pos']) ?>"
                            class="btn btn-primary rounded-pill px-3">
                            <i class="bi bi-pencil-square me-1" style="color: var(--uk-gold);"></i> <?= esc($p['nama_pos']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="d-grid d-sm-flex gap-2">
        <a href="<?= base_url('penilaian/input') ?>" class="btn btn-gold">
            <i class="bi bi-pencil-square me-1"></i> Input Nilai
        </a>
        <a href="<?= base_url('penilaian/riwayat') ?>" class="btn btn-white">
            <i class="bi bi-clock-history me-1"></i> Lihat Riwayat
        </a>
    </div>
</div>

<style>
    .pg-stat {
        border-radius: 20px;
        border-left: 4px solid var(--uk-line);
    }

    .pg-stat .card-body { padding: 1.2rem 1.25rem; }

    .pg-stat__label {
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .05em;
        text-transform: uppercase;
        color: var(--uk-muted);
        margin-bottom: .35rem;
    }

    .pg-stat__value {
        font-family: 'Wix Madefor Display', sans-serif;
        font-size: 1.9rem;
        font-weight: 700;
        line-height: 1.1;
        color: var(--uk-ink);
        font-variant-numeric: tabular-nums;
    }

    .pg-stat__value span {
        font-size: .8rem;
        font-weight: 600;
        color: var(--uk-faint);
    }

    .pg-stat__hint { font-size: .75rem; color: var(--uk-faint); margin-top: .3rem; }

    .pg-stat--green { border-left-color: var(--uk-success); }
    .pg-stat--amber { border-left-color: var(--uk-gold); }
    .pg-stat--red { border-left-color: var(--uk-danger); }
</style>
<?= $this->endSection() ?>
