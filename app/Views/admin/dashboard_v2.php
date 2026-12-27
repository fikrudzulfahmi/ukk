<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid p-0 d-flex flex-column gap-4">

    <!-- Row 1: 4 Kartu Statistik Exact Stitch Sage & Ochre -->
    <section aria-label="Statistik Utama UKK" class="row g-3 g-lg-4 align-items-stretch">
        <div class="col-6 col-xl-3">
            <article class="uk-stat--stitch uk-stat--gold">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <span class="uk-stat__label">Total Peserta</span>
                    <span class="material-symbols-outlined uk-stat__glyph" aria-hidden="true">groups</span>
                </div>
                <div class="d-flex align-items-baseline justify-content-between gap-2">
                    <p class="uk-stat__value mb-0"><?= (int) $total_siswa ?></p>
                    <span class="uk-stat__meta uk-stat__unit">siswa</span>
                </div>
            </article>
        </div>

        <div class="col-6 col-xl-3">
            <article class="uk-stat--stitch uk-stat--slate">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <span class="uk-stat__label">Total Penguji</span>
                    <span class="material-symbols-outlined uk-stat__glyph" style="color: var(--uk-gold);" aria-hidden="true">engineering</span>
                </div>
                <div class="d-flex align-items-baseline justify-content-between gap-2">
                    <p class="uk-stat__value mb-0"><?= (int) $total_penguji ?></p>
                    <span class="uk-stat__meta uk-stat__unit">orang</span>
                </div>
            </article>
        </div>

        <div class="col-6 col-xl-3">
            <article class="uk-stat--stitch uk-stat--slate">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <span class="uk-stat__label">Kriteria / Pos</span>
                    <span class="material-symbols-outlined uk-stat__glyph" style="color: var(--uk-gold);" aria-hidden="true">handyman</span>
                </div>
                <div class="d-flex align-items-baseline justify-content-between gap-2">
                    <p class="uk-stat__value mb-0"><?= (int) $total_pos ?></p>
                    <span class="uk-stat__meta uk-stat__unit">item</span>
                </div>
            </article>
        </div>

        <div class="col-6 col-xl-3">
            <article class="uk-stat--stitch uk-stat--white shadow-sm">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <span class="uk-stat__label" style="color: var(--uk-muted);">Riwayat Event</span>
                    <span class="material-symbols-outlined uk-stat__glyph" style="color: var(--uk-teal);" aria-hidden="true">history</span>
                </div>
                <div class="d-flex align-items-baseline justify-content-between gap-2">
                    <p class="uk-stat__value mb-0"><?= (int) $total_event ?></p>
                    <span class="uk-stat__meta text-muted">data</span>
                </div>
            </article>
        </div>
    </section>

    <!-- Row 2: Status Event Aktif (8 col) & Akses Cepat Panitia (4 col) -->
    <section class="row g-4 align-items-stretch">
        <div class="col-xl-8 d-flex flex-column gap-4">
            <article class="card h-100">
                <div class="card-body p-4 d-flex flex-column gap-4">
                    <?php if ($event_aktif): ?>
                        <?php $persen_teori = ($total_siswa > 0) ? (int) round(($sudah_teori / $total_siswa) * 100) : 0; ?>

                        <div class="d-flex flex-wrap align-items-start justify-content-between gap-3">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <h2 class="fw-bold mb-0 fs-5 text-dark">Status Event Aktif</h2>
                                    <span class="badge rounded-pill" style="background: var(--uk-success-soft); color: var(--uk-success-ink);">Aktif</span>
                                </div>
                                <p class="text-muted small mb-0">
                                    <?= esc($event_aktif['nama_event']) ?> · Mulai <?= date('d M Y', strtotime($event_aktif['tanggal_mulai'])) ?>
                                </p>
                            </div>
                            <span class="uk-mono px-3 py-1 rounded-3 small" style="background: var(--uk-surface-container); color: var(--uk-brand);">
                                Live
                            </span>
                        </div>

                        <!-- Progress Box -->
                        <div class="p-3 p-md-4 rounded-4" style="background: var(--uk-surface-low);">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <span class="small fw-semibold text-dark">Progres Ujian Teori Online</span>
                                <span class="small fw-semibold text-primary tabular-nums">
                                    <?= (int) $sudah_teori ?> / <?= (int) $total_siswa ?> Siswa (<?= $persen_teori ?>%)
                                </span>
                            </div>
                            <div class="progress" style="height: 12px; background: var(--uk-line);">
                                <div class="progress-bar" role="progressbar"
                                    style="width: <?= $persen_teori ?>%; background: var(--uk-teal);"
                                    aria-valuenow="<?= $persen_teori ?>" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>

                        <!-- 2 Kartu Pintasan Cepat -->
                        <div class="row g-3 mt-auto">
                            <div class="col-sm-6">
                                <a href="<?= base_url('monitoring/matriks') ?>" class="uk-stitch-shortcut">
                                    <div class="d-flex align-items-center gap-3 min-w-0">
                                        <span class="uk-shortcut-icon" style="background: var(--uk-brand-container); color: var(--uk-gold);">
                                            <span class="material-symbols-outlined" aria-hidden="true">monitoring</span>
                                        </span>
                                        <div class="min-w-0">
                                            <div class="fw-bold text-dark small text-truncate">Monitoring Nilai</div>
                                            <div class="text-muted text-truncate" style="font-size: .78rem;">Matriks harian &amp; remedial</div>
                                        </div>
                                    </div>
                                    <span class="material-symbols-outlined text-primary flex-shrink-0" aria-hidden="true">arrow_forward</span>
                                </a>
                            </div>

                            <div class="col-sm-6">
                                <a href="<?= base_url('jadwal') ?>" class="uk-stitch-shortcut">
                                    <div class="d-flex align-items-center gap-3 min-w-0">
                                        <span class="uk-shortcut-icon" style="background: var(--uk-gold); color: var(--uk-on-gold);">
                                            <span class="material-symbols-outlined" aria-hidden="true">event_repeat</span>
                                        </span>
                                        <div class="min-w-0">
                                            <div class="fw-bold text-dark small text-truncate">Jadwal Siswa</div>
                                            <div class="text-muted text-truncate" style="font-size: .78rem;">Rolling POS &amp; kartu QR</div>
                                        </div>
                                    </div>
                                    <span class="material-symbols-outlined text-primary flex-shrink-0" aria-hidden="true">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="uk-empty my-auto">
                            <div class="uk-empty__icon">
                                <span class="material-symbols-outlined" style="font-size:28px;" aria-hidden="true">event_busy</span>
                            </div>
                            <h6>Belum ada event aktif</h6>
                            <p>Aktifkan salah satu session event agar peserta dan penguji bisa mulai dinilai.</p>
                            <a href="<?= base_url('event') ?>" class="btn btn-primary btn-sm px-4">Pilih Event Sekarang</a>
                        </div>
                    <?php endif; ?>
                </div>
            </article>
        </div>

        <div class="col-xl-4">
            <article class="card h-100">
                <div class="card-body p-4 d-flex flex-column gap-3">
                    <div>
                        <h2 class="fw-bold mb-1 fs-5 text-dark">Akses Cepat Panitia</h2>
                        <p class="text-muted small mb-0">Pintasan menu operasional harian UKK.</p>
                    </div>

                    <div class="d-flex flex-column gap-2 mt-1">
                        <a href="<?= base_url('penilaian') ?>" class="uk-stitch-shortcut">
                            <div class="d-flex align-items-center gap-3">
                                <span class="uk-shortcut-icon" style="background: var(--uk-gold); color: var(--uk-on-gold);">
                                    <span class="material-symbols-outlined" aria-hidden="true">edit_square</span>
                                </span>
                                <div>
                                    <div class="fw-bold text-dark small">Input Nilai Baru</div>
                                    <div class="text-muted" style="font-size:.76rem;">Penilaian praktik skala 4</div>
                                </div>
                            </div>
                            <span class="material-symbols-outlined text-primary" aria-hidden="true">arrow_forward</span>
                        </a>

                        <a href="<?= base_url('siswa') ?>" class="uk-stitch-shortcut">
                            <div class="d-flex align-items-center gap-3">
                                <span class="uk-shortcut-icon" style="background: var(--uk-brand-container); color: var(--uk-gold);">
                                    <span class="material-symbols-outlined" aria-hidden="true">person_add</span>
                                </span>
                                <div>
                                    <div class="fw-bold text-dark small">Kelola Peserta</div>
                                    <div class="text-muted" style="font-size:.76rem;">Data induk &amp; impor siswa</div>
                                </div>
                            </div>
                            <span class="material-symbols-outlined text-primary" aria-hidden="true">arrow_forward</span>
                        </a>

                        <a href="<?= base_url('soalteori') ?>" class="uk-stitch-shortcut">
                            <div class="d-flex align-items-center gap-3">
                                <span class="uk-shortcut-icon" style="background: var(--uk-brand-container); color: var(--uk-gold);">
                                    <span class="material-symbols-outlined" aria-hidden="true">quiz</span>
                                </span>
                                <div>
                                    <div class="fw-bold text-dark small">Bank Soal Teori</div>
                                    <div class="text-muted" style="font-size:.76rem;">Manajemen soal pilihan ganda</div>
                                </div>
                            </div>
                            <span class="material-symbols-outlined text-primary" aria-hidden="true">arrow_forward</span>
                        </a>

                        <a href="<?= base_url('laporan') ?>" class="uk-stitch-shortcut">
                            <div class="d-flex align-items-center gap-3">
                                <span class="uk-shortcut-icon" style="background: var(--uk-teal-soft); color: var(--uk-teal);">
                                    <span class="material-symbols-outlined" aria-hidden="true">assessment</span>
                                </span>
                                <div>
                                    <div class="fw-bold text-dark small">Rekap Nilai Akhir</div>
                                    <div class="text-muted" style="font-size:.76rem;">Ekspor PDF &amp; Excel</div>
                                </div>
                            </div>
                            <span class="material-symbols-outlined text-primary" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </article>
        </div>
    </section>
</div>

<style>
    .uk-stitch-shortcut {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        padding: .85rem .95rem;
        border-radius: 14px;
        background: var(--uk-surface-low);
        text-decoration: none;
        transition: background-color .16s ease, transform .16s ease;
    }

    .uk-stitch-shortcut:hover {
        background: var(--uk-surface-container);
        transform: translateX(2px);
    }

    .uk-shortcut-icon {
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
</style>
<?= $this->endSection() ?>
