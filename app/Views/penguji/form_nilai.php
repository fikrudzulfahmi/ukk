<?= $this->extend('layout/penguji_layout') ?>

<?= $this->section('content') ?>
<style>
    body { background: var(--uk-canvas, #f8fafc); }

    .rate-head {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem;
        border-radius: 20px; padding: 1.2rem 1.45rem; color: #fff;
        background: linear-gradient(135deg, #263B36 0%, #3D524D 100%);
        box-shadow: 0 16px 34px -18px rgba(38, 59, 54, 0.55);
    }
    .rate-head__name { font-family: 'Wix Madefor Display', sans-serif; font-size: 1.12rem; font-weight: 700; letter-spacing: -.02em; margin: 0 0 .15rem; }
    .rate-head__meta { font-size: .8rem; color: rgba(232,241,238,.82); display: flex; align-items: center; gap: .45rem; }

    .rate-card { border: 1px solid var(--uk-line); border-radius: 20px !important; box-shadow: var(--uk-shadow-sm) !important; background: #fff; }
    .rate-card thead th { text-transform: uppercase; font-size: .7rem; letter-spacing: .06em; color: var(--uk-muted); background: var(--uk-surface-container); border-bottom: 1px solid var(--uk-line); }
    .rate-item { font-size: .92rem; color: var(--uk-ink); font-weight: 600; }
    .rate-foot { background: var(--uk-surface-low); border-top: 1px solid var(--uk-line); }

    .btn-grade { background: var(--uk-brand); border: none; border-radius: 12px; font-weight: 700; letter-spacing: .01em; color: #fff; box-shadow: 0 10px 20px -10px rgba(38,59,54,.6); }
    .btn-grade:hover { background: var(--uk-teal-dark); color: #fff; transform: translateY(-1px); }

    .btn-check:checked + .btn-outline-danger { background: var(--uk-danger) !important; border-color: var(--uk-danger); color: #fff; }
    .btn-check:checked + .btn-outline-success { background: var(--uk-success) !important; border-color: var(--uk-success); color: #fff; }
</style>

<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <a href="<?= base_url('dashboard-penguji') ?>" class="btn btn-sm btn-light border mb-3 px-3">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Antrian
            </a>

            <div class="rate-head mb-4">
                <div>
                    <p class="rate-head__name mb-0"><i class="bi bi-clipboard-check me-1"></i> Penilaian: <?= esc($siswa['nama_siswa']) ?></p>
                    <div class="rate-head__meta">
                        <i class="bi bi-person-vcard"></i> NISN <?= esc($siswa['nisn']) ?>
                        <?php if (!empty($siswa['kelas'])): ?><span class="opacity-50">•</span><i class="bi bi-mortarboard"></i> <?= esc($siswa['kelas']) ?><?php endif; ?>
                    </div>
                </div>
                <span class="badge rounded-pill" style="background: rgba(255,255,255,.18); color:#fff; border:1px solid rgba(255,255,255,.25); padding: .45rem .85rem;">
                    <i class="bi bi-shield-check me-1"></i> Asesor
                </span>
            </div>
        </div>
    </div>

    <form action="<?= base_url('penilaian/simpan') ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="id_siswa" value="<?= $siswa['id_siswa'] ?>">

        <div class="card rate-card border-0 mb-4">
            <div class="card-body p-0">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 44px;">#</th>
                            <th class="ps-0">Item Penilaian (Elemen)</th>
                            <th class="text-center pe-4" style="width: 300px;">Status Kompetensi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $idx = 0; foreach ($elemen as $e): $idx++; ?>
                            <tr>
                                <td class="ps-4 text-muted fw-bold small"><?= $idx ?></td>
                                <td class="ps-2"><div class="rate-item"><?= esc($e['nama_elemen']) ?></div></td>
                                <td class="text-center pe-4">
                                    <div class="btn-group" role="group">
                                        <input type="radio" class="btn-check" name="is_kompeten[<?= $e['id_elemen'] ?>]"
                                            id="bk_<?= $e['id_elemen'] ?>" value="0" required>
                                        <label class="btn btn-outline-danger btn-sm px-3 rounded-3" for="bk_<?= $e['id_elemen'] ?>">
                                            <i class="bi bi-x-circle me-1"></i> Belum
                                        </label>

                                        <input type="radio" class="btn-check" name="is_kompeten[<?= $e['id_elemen'] ?>]"
                                            id="k_<?= $e['id_elemen'] ?>" value="1" required>
                                        <label class="btn btn-outline-success btn-sm px-3 rounded-3" for="k_<?= $e['id_elemen'] ?>">
                                            <i class="bi bi-check-circle me-1"></i> Kompeten
                                        </label>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer rate-foot p-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div class="text-muted small">
                        <i class="bi bi-info-circle me-1"></i>
                        <?= count($elemen) ?> elemen — centang seluruhnya sebelum menyimpan.
                    </div>
                    <button type="submit" class="btn btn-grade px-4">
                        <i class="bi bi-check2-all me-2"></i> Simpan Nilai
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
