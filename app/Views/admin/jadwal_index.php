<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
// Array Helper untuk konversi hari dan bulan ke Indonesia
$hari = [
    'Sunday' => 'Minggu',
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu'
];
$bulan = [
    '01' => 'Januari',
    '02' => 'Februari',
    '03' => 'Maret',
    '04' => 'April',
    '05' => 'Mei',
    '06' => 'Juni',
    '07' => 'Juli',
    '08' => 'Agustus',
    '09' => 'September',
    '10' => 'Oktober',
    '11' => 'November',
    '12' => 'Desember'
];

$totalPeserta = array_sum(array_map('count', $jadwal));
$masterPos = array_map(static fn ($ps) => [
    'id_pos'   => (int) $ps['id_pos'],
    'nama_pos' => (string) $ps['nama_pos'],
], $pos);
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>

<style>
    .accordion-button:not(.collapsed) {
        background-color: var(--uk-surface-container);
        color: var(--uk-brand);
        box-shadow: none;
    }

    .accordion-button:focus {
        border-color: transparent;
        box-shadow: none;
    }

    .accordion-button::after {
        background-size: 1rem;
    }

    .shadow-xs {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.05);
    }

    .accordion-item {
        border: 1px solid var(--uk-line, #e2e8f0) !important;
        border-radius: 12px !important;
        overflow: hidden;
    }

    .bg-soft-primary {
        background-color: #eef2ff;
    }

    .jadwal-pos-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.3rem 0.55rem;
        border: 1px solid var(--uk-line, #e2e8f0);
        border-radius: 0.5rem;
        background-color: #f8fafc;
        font-size: 11px;
        line-height: 1.2;
    }

    .jadwal-pos-chip--awal {
        border-color: #93c5fd;
        background-color: #eff6ff;
    }

    .jadwal-pos-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 1.15rem;
        height: 1.15rem;
        border-radius: 999px;
        background-color: #e2e8f0;
        color: #334155;
        font-size: 10px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .jadwal-pos-chip--awal .jadwal-pos-num {
        background-color: #0d6efd;
        color: #fff;
    }

    .urutan-pos-item {
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .urutan-pos-item--awal {
        background-color: #eff6ff !important;
        border-color: #93c5fd !important;
    }

    #listSiswa::-webkit-scrollbar {
        width: 5px;
    }

    #listSiswa::-webkit-scrollbar-thumb {
        background: #dee2e6;
        border-radius: 10px;
    }

    .btn-white {
        background: #fff;
        border: 1px solid #dee2e6;
    }

    .btn-white:hover {
        background: #f8f9fa;
    }
</style>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0 text-success"><i class="bi bi-magic me-2"></i>Generate Jadwal Rolling</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('jadwal/store') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted d-flex justify-content-between">
                            PILIH SISWA (MAKS 10)
                            <span class="badge rounded-pill bg-light text-primary border border-primary" id="counter-info">
                                Terpilih: <span id="jumlah-terpilih">0</span>/10
                            </span>
                        </label>

                        <input type="text" id="searchSiswa" class="form-control form-control-sm mb-2" placeholder="Cari nama atau kelas...">

                        <div class="border rounded bg-light p-2" style="max-height: 300px; overflow-y: auto;" id="listSiswa">
                            <?php if (empty($siswa)): ?>
                                <div class="text-center py-3 text-muted small italic">Semua siswa sudah dijadwalkan.</div>
                            <?php endif; ?>
                            <?php foreach ($siswa as $s): ?>
                                <div class="form-check list-item-siswa p-2 rounded mb-1 bg-white border-bottom shadow-xs">
                                    <input class="form-check-input siswa-checkbox ms-1" type="checkbox" name="id_siswa[]" value="<?= $s['id_siswa'] ?>" id="s<?= $s['id_siswa'] ?>">
                                    <label class="form-check-label ms-2 d-block" for="s<?= $s['id_siswa'] ?>">
                                        <div class="fw-bold text-dark small mb-0"><?= esc(strtoupper($s['nama_siswa'])) ?></div>
                                        <div class="text-muted" style="font-size: 10px;"><?= esc($s['kelas']) ?></div>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">TANGGAL PELAKSANAAN</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-calendar-event"></i></span>
                            <input type="date" name="tanggal_ujian" class="form-control bg-light border-start-0" required>
                        </div>
                    </div>

                    <button type="submit" id="btn-submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm" disabled>
                        <i class="bi bi-arrow-repeat me-1"></i> Generate Jadwal Rolling
                    </button>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius: 15px; background: #f8f9fa;">
            <div class="card-body p-4 text-center">
                <h6 class="fw-bold text-dark mb-3">Cetak Jadwal & Presensi</h6>
                <div class="d-grid gap-2">

                    <a href="<?= base_url('jadwal/cetak_jadwal_kolektif') . '?v=' . time() ?>" target="_blank" class="btn btn-outline-primary border-2 fw-bold">
                        <i class="bi bi-printer-fill me-2"></i> Cetak Jadwal Kolektif
                    </a>

                    <hr class="my-2">

                    <form action="<?= base_url('jadwal/cetak_presensi') . '?v=' . time() ?>" method="get" target="_blank">
                        <label class="small text-muted mb-1 d-block">Pilih Tanggal Presensi:</label>
                        <div class="input-group mb-2">
                            <input type="date" name="tanggal" class="form-control form-control-sm" required>
                            <button type="submit" class="btn btn-danger btn-sm px-3">
                                <i class="bi bi-file-pdf"></i> Cetak
                            </button>
                        </div>
                    </form>

                    <hr class="my-2">

                    <form action="<?= base_url('jadwal/cetak_berita_acara') . '?v=' . time() ?>" method="get" target="_blank">
                        <label class="small text-muted mb-1 d-block">Pilih Tanggal Berita Acara:</label>
                        <div class="input-group mb-2">
                            <input type="date" name="tanggal" class="form-control form-control-sm" required>
                            <button type="submit" class="btn btn-dark btn-sm px-3">
                                <i class="bi bi-file-earmark-pdf"></i> Cetak BA
                            </button>
                        </div>
                    </form>

                    <hr class="my-2">

                    <div class="text-start">
                        <label class="small text-muted mb-1 d-block text-center">Kartu Peserta (Massal):</label>
                        <a href="<?= base_url('jadwal/cetak_kartu_massal') . '?v=' . time() ?>" target="_blank" class="btn btn-success btn-sm d-block fw-bold">
                            <i class="bi bi-person-badge-fill me-2"></i> Cetak Kartu Peserta
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-table me-2"></i>Data Jadwal Rolling</h6>
                <span class="badge bg-light text-dark border"><?= count($jadwal) ?> Hari &bull; <?= $totalPeserta ?> Peserta</span>
            </div>
            <div class="card-body p-0">
                <div class="accordion shadow-sm" id="accordionJadwal">
                    <?php if (empty($jadwal)): ?>
                        <div class="card border-0 shadow-sm p-5 text-center">
                            <i class="bi bi-calendar-x fs-1 text-muted mb-3"></i>
                            <h6 class="text-muted">Belum ada jadwal yang di-generate untuk event ini.</h6>
                        </div>
                    <?php else: ?>
                        <?php
                        $idx = 0;
                        foreach ($jadwal as $tgl => $grupSiswa):
                            $idx++;
                            $time = strtotime($tgl);
                            $nama_hari = $hari[date('l', $time)];
                            $nama_bulan = $bulan[date('m', $time)];
                            $tgl_indo = $nama_hari . ', ' . date('d', $time) . ' ' . $nama_bulan . ' ' . date('Y', $time);
                            $tgl_id = date('Ymd', $time);
                        ?>
                            <div class="accordion-item border-0 mb-3 shadow-xs">
                                <h2 class="accordion-header">
                                    <button class="accordion-button <?= ($idx > 1) ? 'collapsed' : '' ?> bg-white fw-bold"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $tgl_id ?>">
                                        <div class="d-flex justify-content-between w-100 align-items-center">
                                            <span>
                                                <i class="bi bi-calendar2-check-fill text-primary me-2"></i>
                                                <?= esc($tgl_indo) ?>
                                            </span>
                                            <span class="badge bg-soft-primary text-primary border-primary border px-3 me-3" style="font-size: 11px;">
                                                <?= count($grupSiswa) ?> Peserta
                                            </span>
                                        </div>
                                    </button>
                                </h2>
                                <div id="collapse<?= $tgl_id ?>" class="accordion-collapse collapse <?= ($idx == 1) ? 'show' : '' ?>" data-bs-parent="#accordionJadwal">
                                    <div class="accordion-body p-0 bg-white">
                                        <div class="table-responsive">
                                            <table class="table table-hover align-middle mb-0">
                                                <thead class="bg-light small text-muted">
                                                    <tr>
                                                        <th class="ps-4">PESERTA</th>
                                                        <th>ALUR ROLLING (URUTAN POS)</th>
                                                        <th class="text-center" width="120px">AKSI</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($grupSiswa as $idSiswa => $dataSiswa): ?>
                                                        <?php
                                                        $urutanIds = array_map(
                                                            static fn ($item) => (int) $item['id_pos'],
                                                            $dataSiswa['detail_pos']
                                                        );
                                                        ?>
                                                        <tr>
                                                            <td class="ps-4">
                                                                <div class="fw-bold text-dark"><?= esc(strtoupper($dataSiswa['nama'])) ?></div>
                                                                <div class="text-muted small" style="font-size: 11px;"><?= esc($dataSiswa['kelas']) ?></div>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex flex-wrap gap-2 align-items-center">
                                                                    <?php foreach ($dataSiswa['detail_pos'] as $posIdx => $p): ?>
                                                                        <?php $isPosAwal = ((int) $p['urutan'] === 1 || $posIdx === 0); ?>
                                                                        <span class="jadwal-pos-chip <?= $isPosAwal ? 'jadwal-pos-chip--awal' : '' ?>">
                                                                            <span class="jadwal-pos-num"><?= (int) $p['urutan'] ?></span>
                                                                            <span class="fw-semibold text-dark"><?= esc($p['nama_pos']) ?></span>
                                                                            <?php if ($isPosAwal): ?>
                                                                                <span class="badge bg-primary" style="font-size: 9px;">Awal</span>
                                                                            <?php endif; ?>
                                                                        </span>
                                                                    <?php endforeach; ?>
                                                                </div>
                                                            </td>
                                                            <td class="text-center text-nowrap">
                                                                <div class="d-inline-flex gap-1">
                                                                    <button type="button"
                                                                        class="btn btn-sm btn-outline-primary btn-edit-jadwal"
                                                                        title="Edit Jadwal"
                                                                        aria-label="Edit jadwal <?= esc($dataSiswa['nama'], 'attr') ?>"
                                                                        data-id-siswa="<?= (int) $idSiswa ?>"
                                                                        data-nama="<?= esc($dataSiswa['nama'], 'attr') ?>"
                                                                        data-kelas="<?= esc($dataSiswa['kelas'], 'attr') ?>"
                                                                        data-tanggal="<?= esc($tgl, 'attr') ?>"
                                                                        data-urutan="<?= esc(json_encode($urutanIds), 'attr') ?>">
                                                                        <i class="bi bi-pencil-square"></i>
                                                                    </button>
                                                                    <button type="button"
                                                                        class="btn btn-sm btn-outline-danger btn-hapus-jadwal"
                                                                        title="Hapus Jadwal"
                                                                        aria-label="Hapus jadwal <?= esc($dataSiswa['nama'], 'attr') ?>"
                                                                        data-url="<?= esc(base_url('jadwal/delete_group/' . (int) $idSiswa . '/' . $tgl), 'attr') ?>"
                                                                        data-nama="<?= esc($dataSiswa['nama'], 'attr') ?>"
                                                                        data-tanggal-indo="<?= esc($tgl_indo, 'attr') ?>">
                                                                        <i class="bi bi-trash3"></i>
                                                                    </button>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tunggal Edit Jadwal Siswa -->
<div class="modal fade" id="modalEditJadwalSiswa" tabindex="-1" aria-labelledby="modalEditJadwalSiswaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="" method="post" id="formEditJadwalSiswa" class="modal-content border-0 shadow">
            <?= csrf_field() ?>
            <input type="hidden" name="tanggal_asal" id="editTanggalAsal">

            <div class="modal-header">
                <h6 class="modal-title fw-bold" id="modalEditJadwalSiswaLabel">
                    <i class="bi bi-pencil-square text-primary me-2"></i>Edit Jadwal Rolling Siswa
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                <div class="rounded-3 bg-light border p-3 mb-3">
                    <div class="small text-muted mb-1">Peserta</div>
                    <div class="fw-bold text-dark" id="editNamaSiswa">-</div>
                    <div class="small text-muted" id="editKelasSiswa">-</div>
                </div>

                <div class="mb-3">
                    <label for="editTanggalUjian" class="form-label small fw-bold text-muted">TANGGAL PELAKSANAAN</label>
                    <input type="date" name="tanggal_ujian" id="editTanggalUjian" class="form-control" required>
                    <div class="form-text">Mengubah tanggal akan memindahkan seluruh urutan pos siswa ini.</div>
                </div>

                <div class="mb-3">
                    <label for="editPosAwal" class="form-label small fw-bold text-muted">POS AWAL (AUTO-ROLLING)</label>
                    <select id="editPosAwal" class="form-select form-select-sm" <?= empty($masterPos) ? 'disabled' : '' ?>>
                        <?php if (empty($masterPos)): ?>
                            <option value="">Belum ada pos pada event aktif</option>
                        <?php else: ?>
                            <?php foreach ($masterPos as $ps): ?>
                                <option value="<?= (int) $ps['id_pos'] ?>"><?= esc($ps['nama_pos']) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <div class="form-text">Pilih pos awal untuk memutar urutan pos secara otomatis tanpa duplikasi.</div>
                </div>

                <div>
                    <label class="form-label small fw-bold text-muted d-flex justify-content-between align-items-center mb-2">
                        <span>URUTAN POS ROLLING</span>
                        <span class="fw-normal text-muted" style="font-size: 11px;">Atur manual dengan tombol &uarr; / &darr;</span>
                    </label>
                    <div id="editUrutanPosList" class="d-grid gap-2"></div>
                </div>
            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" id="btnSimpanEditJadwal" class="btn btn-primary btn-sm px-4" <?= empty($masterPos) ? 'disabled' : '' ?>>
                    <i class="bi bi-check2-circle me-1"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function confirmDeleteJadwal(url, namaSiswa, tglIndo) {
        Swal.fire({
            title: 'Hapus Jadwal Siswa?',
            text: `Jadwal rolling atas nama ${namaSiswa} pada ${tglIndo} akan dihapus dan siswa kembali ke daftar belum terjadwal.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#BA1A1A',
            cancelButtonColor: '#495653',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = url;

                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = <?= json_encode(csrf_token(), $jsonFlags) ?>;
                csrf.value = <?= json_encode(csrf_hash(), $jsonFlags) ?>;
                form.appendChild(csrf);

                document.body.appendChild(form);
                form.submit();
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const masterPos = <?= json_encode($masterPos, $jsonFlags) ?>;
        const posById = new Map(masterPos.map(pos => [Number(pos.id_pos), pos]));
        const updateGroupBaseUrl = <?= json_encode(rtrim(base_url('jadwal/update_group'), '/'), $jsonFlags) ?>;

        // 1. Fitur Generate Jadwal Rolling (Sidebar Kiri)
        const checkboxes = document.querySelectorAll('.siswa-checkbox');
        const displayCount = document.getElementById('jumlah-terpilih');
        const btnSubmit = document.getElementById('btn-submit');
        const searchInput = document.getElementById('searchSiswa');
        const limit = 10;

        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                const filter = searchInput.value.toLowerCase();
                const items = document.querySelectorAll('.list-item-siswa');
                items.forEach(item => {
                    const text = item.innerText.toLowerCase();
                    item.style.display = text.includes(filter) ? "" : "none";
                });
            });
        }

        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const count = document.querySelectorAll('.siswa-checkbox:checked').length;
                displayCount.innerText = count;

                if (count > 0 && count <= limit) {
                    btnSubmit.disabled = false;
                } else {
                    btnSubmit.disabled = true;
                }

                if (count > limit) {
                    ukToast('warning', `Maksimal ${limit} siswa!`);
                    this.checked = false;
                    displayCount.innerText = limit;
                }

                if (this.checked) {
                    this.parentElement.classList.add('bg-primary', 'bg-opacity-10');
                } else {
                    this.parentElement.classList.remove('bg-primary', 'bg-opacity-10');
                }
            });
        });

        // 2. Modal Tunggal Edit Jadwal Siswa
        const modalEl = document.getElementById('modalEditJadwalSiswa');
        const modalInstance = modalEl ? new bootstrap.Modal(modalEl) : null;
        const formEdit = document.getElementById('formEditJadwalSiswa');
        const inputTanggalAsal = document.getElementById('editTanggalAsal');
        const inputTanggalUjian = document.getElementById('editTanggalUjian');
        const selectPosAwal = document.getElementById('editPosAwal');
        const elNamaSiswa = document.getElementById('editNamaSiswa');
        const elKelasSiswa = document.getElementById('editKelasSiswa');
        const elUrutanList = document.getElementById('editUrutanPosList');
        const btnSimpanEdit = document.getElementById('btnSimpanEditJadwal');

        let urutanSaatIni = [];

        function normalizeUrutan(rawIds) {
            const seen = new Set();
            const result = [];

            if (Array.isArray(rawIds)) {
                rawIds.forEach(rawId => {
                    const id = Number(rawId);
                    if (posById.has(id) && !seen.has(id)) {
                        seen.add(id);
                        result.push(id);
                    }
                });
            }

            // Sertakan otomatis pos baru pada event aktif yang belum dimiliki siswa
            masterPos.forEach(pos => {
                const id = Number(pos.id_pos);
                if (!seen.has(id)) {
                    seen.add(id);
                    result.push(id);
                }
            });

            return result;
        }

        function renderUrutanList() {
            elUrutanList.textContent = '';

            if (urutanSaatIni.length === 0) {
                const emptyBox = document.createElement('div');
                emptyBox.className = 'alert alert-warning small mb-0 py-2';
                emptyBox.textContent = 'Event aktif ini belum memiliki pos. Tambahkan pos terlebih dahulu.';
                elUrutanList.appendChild(emptyBox);
                btnSimpanEdit.disabled = true;
                return;
            }

            btnSimpanEdit.disabled = false;
            if (selectPosAwal) {
                selectPosAwal.value = String(urutanSaatIni[0]);
            }

            urutanSaatIni.forEach((idPos, index) => {
                const pos = posById.get(idPos);
                if (!pos) return;

                const row = document.createElement('div');
                row.className = 'urutan-pos-item d-flex align-items-center justify-content-between gap-2 border rounded-3 bg-white px-3 py-2';
                if (index === 0) {
                    row.classList.add('urutan-pos-item--awal');
                }

                const left = document.createElement('div');
                left.className = 'd-flex align-items-center gap-2 min-w-0';

                const numBadge = document.createElement('span');
                numBadge.className = 'badge rounded-pill ' + (index === 0 ? 'bg-primary' : 'bg-secondary');
                numBadge.textContent = String(index + 1);

                const nameSpan = document.createElement('span');
                nameSpan.className = 'fw-semibold text-dark small text-truncate';
                nameSpan.textContent = pos.nama_pos;

                left.appendChild(numBadge);
                left.appendChild(nameSpan);

                if (index === 0) {
                    const awalBadge = document.createElement('span');
                    awalBadge.className = 'badge bg-primary bg-opacity-10 text-primary border border-primary-subtle';
                    awalBadge.style.fontSize = '10px';
                    awalBadge.textContent = 'Pos Awal';
                    left.appendChild(awalBadge);
                }

                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'urutan_pos[]';
                hiddenInput.value = String(idPos);

                const controls = document.createElement('div');
                controls.className = 'btn-group btn-group-sm flex-shrink-0';

                const btnUp = document.createElement('button');
                btnUp.type = 'button';
                btnUp.className = 'btn btn-outline-secondary';
                btnUp.title = 'Naikkan urutan';
                btnUp.setAttribute('aria-label', `Naikkan urutan ${pos.nama_pos}`);
                btnUp.disabled = index === 0;
                const iconUp = document.createElement('i');
                iconUp.className = 'bi bi-arrow-up';
                btnUp.appendChild(iconUp);
                btnUp.addEventListener('click', function() {
                    if (index === 0) return;
                    const temp = urutanSaatIni[index - 1];
                    urutanSaatIni[index - 1] = urutanSaatIni[index];
                    urutanSaatIni[index] = temp;
                    renderUrutanList();
                });

                const btnDown = document.createElement('button');
                btnDown.type = 'button';
                btnDown.className = 'btn btn-outline-secondary';
                btnDown.title = 'Turunkan urutan';
                btnDown.setAttribute('aria-label', `Turunkan urutan ${pos.nama_pos}`);
                btnDown.disabled = index === urutanSaatIni.length - 1;
                const iconDown = document.createElement('i');
                iconDown.className = 'bi bi-arrow-down';
                btnDown.appendChild(iconDown);
                btnDown.addEventListener('click', function() {
                    if (index >= urutanSaatIni.length - 1) return;
                    const temp = urutanSaatIni[index + 1];
                    urutanSaatIni[index + 1] = urutanSaatIni[index];
                    urutanSaatIni[index] = temp;
                    renderUrutanList();
                });

                controls.appendChild(btnUp);
                controls.appendChild(btnDown);

                row.appendChild(left);
                row.appendChild(hiddenInput);
                row.appendChild(controls);
                elUrutanList.appendChild(row);
            });
        }

        if (selectPosAwal) {
            selectPosAwal.addEventListener('change', function() {
                const startId = Number(this.value);
                const startIdx = masterPos.findIndex(pos => Number(pos.id_pos) === startId);
                if (startIdx < 0) return;

                const rotated = [];
                for (let i = 0; i < masterPos.length; i++) {
                    const posIdx = (startIdx + i) % masterPos.length;
                    rotated.push(Number(masterPos[posIdx].id_pos));
                }
                urutanSaatIni = rotated;
                renderUrutanList();
            });
        }

        document.addEventListener('click', function(e) {
            const btnEdit = e.target.closest('.btn-edit-jadwal');
            if (btnEdit && modalInstance) {
                const idSiswa = btnEdit.getAttribute('data-id-siswa');
                const nama = btnEdit.getAttribute('data-nama') || '';
                const kelas = btnEdit.getAttribute('data-kelas') || '';
                const tanggal = btnEdit.getAttribute('data-tanggal') || '';
                let parsedUrutan = [];
                try {
                    parsedUrutan = JSON.parse(btnEdit.getAttribute('data-urutan') || '[]');
                } catch (err) {
                    parsedUrutan = [];
                }

                formEdit.action = `${updateGroupBaseUrl}/${idSiswa}`;
                elNamaSiswa.textContent = nama.toUpperCase();
                elKelasSiswa.textContent = kelas;
                inputTanggalAsal.value = tanggal;
                inputTanggalUjian.value = tanggal;

                urutanSaatIni = normalizeUrutan(parsedUrutan);
                renderUrutanList();
                modalInstance.show();
                return;
            }

            const btnHapus = e.target.closest('.btn-hapus-jadwal');
            if (btnHapus) {
                const url = btnHapus.getAttribute('data-url') || '';
                const nama = btnHapus.getAttribute('data-nama') || '';
                const tglIndo = btnHapus.getAttribute('data-tanggal-indo') || '';
                confirmDeleteJadwal(url, nama, tglIndo);
            }
        });
    });
</script>
<?= $this->endSection() ?>
