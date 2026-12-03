<?php

/**
 * Pasang skema keamanan ujian teori UKK secara otomatis & idempoten.
 *
 * Dipanggil deploy-hosting.sh setiap deploy. Script ini:
 *  - membaca kredensial DB dari .env hosting (bukan dari argumen/CLI),
 *  - menambah kolom/tabel yang belum ada saja (aman dijalankan berulang),
 *  - tidak menghapus data dan tidak mengubah nilai yang sudah ada.
 *
 * Manual: php database/patches/apply_exam_security.php /path/ke/project
 */

$root = $argv[1] ?? dirname(__DIR__, 2);
$env  = rtrim($root, '/') . '/.env';

function out(string $msg): void
{
    fwrite(STDOUT, $msg . "\n");
}

if (!is_file($env)) {
    out('PERINGATAN: .env tidak ditemukan, patch skema ujian dilewati.');
    exit(0);
}

$conf = [];
foreach (file($env, FILE_IGNORE_NEW_LINES) as $line) {
    $line = trim($line);
    if ($line === '' || $line[0] === '#' || $line[0] === ';' || !str_contains($line, '=')) {
        continue;
    }
    [$k, $v] = explode('=', $line, 2);
    $k = trim($k);
    $v = trim($v);
    if (strlen($v) > 1 && ($v[0] === '"' || $v[0] === "'") && $v[0] === $v[strlen($v) - 1]) {
        $v = substr($v, 1, -1);
    }
    $conf[$k] = $v;
}

$host = $conf['database.default.hostname'] ?? 'localhost';
$user = $conf['database.default.username'] ?? '';
$pass = $conf['database.default.password'] ?? '';
$name = $conf['database.default.database'] ?? '';
$prfx = $conf['database.default.DBPrefix'] ?? '';

if ($user === '' || $name === '') {
    out('PERINGATAN: kredensial DB di .env belum lengkap, patch skema ujian dilewati.');
    exit(0);
}

mysqli_report(MYSQLI_REPORT_OFF);
$db = @new mysqli($host, $user, $pass, $name);
if ($db->connect_errno) {
    out('PERINGATAN: gagal konek DB (' . $db->connect_error . '), patch skema ujian dilewati.');
    exit(0);
}
$db->set_charset('utf8mb4');

function q(mysqli $db, string $sql): bool
{
    return (bool) $db->query($sql);
}

function tableExists(mysqli $db, string $table): bool
{
    $res = $db->query("SHOW TABLES LIKE '" . $db->real_escape_string($table) . "'");

    return $res && $res->num_rows > 0;
}

function columnExists(mysqli $db, string $table, string $column): bool
{
    $res = $db->query("SHOW COLUMNS FROM `{$table}` LIKE '" . $db->real_escape_string($column) . "'");

    return $res && $res->num_rows > 0;
}

function indexExists(mysqli $db, string $table, string $index): bool
{
    $res = $db->query("SHOW INDEX FROM `{$table}` WHERE Key_name = '" . $db->real_escape_string($index) . "'");

    return $res && $res->num_rows > 0;
}

function addColumn(mysqli $db, string $table, string $column, string $definition): void
{
    if (columnExists($db, $table, $column)) {
        out("  = {$table}.{$column} sudah ada");

        return;
    }

    if (q($db, "ALTER TABLE `{$table}` ADD COLUMN `{$column}` {$definition}")) {
        out("  + {$table}.{$column} ditambahkan");
    } else {
        out("  ! gagal menambah {$table}.{$column}: " . $db->error);
    }
}

out('==> Patch skema keamanan ujian teori');

// 1. Token acak per siswa
if (tableExists($db, $prfx . 'siswa')) {
    $t = $prfx . 'siswa';
    addColumn($db, $t, 'token_ujian', 'VARCHAR(32) NULL AFTER nisn');

    if (!indexExists($db, $t, 'uniq_token_ujian')) {
        if (q($db, "ALTER TABLE `{$t}` ADD UNIQUE KEY uniq_token_ujian (token_ujian)")) {
            out('  + unique key uniq_token_ujian');
        } else {
            out('  ! gagal unique key token_ujian: ' . $db->error);
        }
    } else {
        out('  = unique key uniq_token_ujian sudah ada');
    }

    $res = $db->query("SELECT COUNT(*) c FROM `{$t}` WHERE token_ujian IS NULL OR token_ujian = ''");
    $row = $res ? $res->fetch_assoc() : null;
    if ($row && (int) $row['c'] > 0) {
        // Token unik dijamin lewat UNIQUE KEY; ulang per baris agar tidak bentrok.
        $rows = $db->query("SELECT id_siswa FROM `{$t}` WHERE token_ujian IS NULL OR token_ujian = ''");
        $n    = 0;
        while ($r = $rows->fetch_assoc()) {
            $token = bin2hex(random_bytes(16));
            if (q($db, "UPDATE `{$t}` SET token_ujian = '{$token}' WHERE id_siswa = " . (int) $r['id_siswa'])) {
                $n++;
            }
        }
        out("  + token ujian dibuat untuk {$n} siswa");
    } else {
        out('  = semua siswa sudah punya token ujian');
    }
} else {
    out('  ! tabel siswa tidak ditemukan, patch token dilewati');
}

// 2. Pengaturan ujian per event
if (tableExists($db, $prfx . 'events')) {
    $t = $prfx . 'events';
    addColumn($db, $t, 'durasi_teori', 'INT NOT NULL DEFAULT 60');
    addColumn($db, $t, 'mode_ketat', 'TINYINT NOT NULL DEFAULT 0');
    addColumn($db, $t, 'batas_pelanggaran', 'INT NOT NULL DEFAULT 5');
    addColumn($db, $t, 'izin_token_lama', 'TINYINT NOT NULL DEFAULT 0');
    addColumn($db, $t, 'kunci_keluar', 'TINYINT NOT NULL DEFAULT 1');
    addColumn($db, $t, 'pin_pengawas', 'VARCHAR(255) NULL');
} else {
    out('  ! tabel events tidak ditemukan, patch pengaturan event dilewati');
}

// 3. Tabel sesi ujian
$t = $prfx . 'ujian_sesi';
if (!tableExists($db, $t)) {
    $ok = q($db, "CREATE TABLE `{$t}` (
        id_sesi INT(11) NOT NULL AUTO_INCREMENT,
        id_siswa INT(11) NOT NULL,
        id_event INT(11) NOT NULL,
        mulai_at DATETIME NOT NULL,
        deadline_at DATETIME NOT NULL,
        selesai_at DATETIME NULL,
        pelanggaran INT NOT NULL DEFAULT 0,
        is_locked TINYINT NOT NULL DEFAULT 0,
        ip VARCHAR(45) NULL,
        user_agent VARCHAR(255) NULL,
        device VARCHAR(32) NULL,
        terkunci TINYINT NOT NULL DEFAULT 0,
        terkunci_at DATETIME NULL,
        terkunci_alasan VARCHAR(60) NULL,
        status ENUM('aktif','selesai','digantikan') NOT NULL DEFAULT 'aktif',
        PRIMARY KEY (id_sesi),
        KEY idx_siswa_event (id_siswa, id_event),
        KEY idx_status (status)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    out($ok ? '  + tabel ujian_sesi dibuat' : '  ! gagal membuat ujian_sesi: ' . $db->error);
} else {
    out('  = tabel ujian_sesi sudah ada');
    addColumn($db, $t, 'device', 'VARCHAR(32) NULL AFTER user_agent');
    addColumn($db, $t, 'terkunci', 'TINYINT NOT NULL DEFAULT 0 AFTER device');
    addColumn($db, $t, 'terkunci_at', 'DATETIME NULL AFTER terkunci');
    addColumn($db, $t, 'terkunci_alasan', 'VARCHAR(60) NULL AFTER terkunci_at');
}

// 4. Tabel log pelanggaran
$t = $prfx . 'ujian_log';
if (!tableExists($db, $t)) {
    $ok = q($db, "CREATE TABLE `{$t}` (
        id_log INT(11) NOT NULL AUTO_INCREMENT,
        id_sesi INT(11) NOT NULL,
        id_siswa INT(11) NOT NULL,
        jenis VARCHAR(40) NOT NULL,
        keterangan VARCHAR(255) NULL,
        created_at DATETIME NOT NULL,
        PRIMARY KEY (id_log),
        KEY idx_sesi (id_sesi),
        KEY idx_siswa (id_siswa)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    out($ok ? '  + tabel ujian_log dibuat' : '  ! gagal membuat ujian_log: ' . $db->error);
} else {
    out('  = tabel ujian_log sudah ada');
}

out('==> Patch skema keamanan ujian selesai');
exit(0);
