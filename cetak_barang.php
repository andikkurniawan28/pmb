<?php
require_once 'koneksi.php';

function h($v) {
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}

// Filter kode lama: teks maksimal 4 karakter (prefix). Kosong = semua data.
$kode_filter = isset($_GET['kode_filter']) ? trim($_GET['kode_filter']) : '';
$kode_filter = substr($kode_filter, 0, 4);

// Batas jumlah halaman sekali cetak, supaya browser tidak hang
$batas = 300;

// Query mengambil data barang beserta relasi D1-D15
$select = "b.*,
            d1.kode AS d1_kode, d1.keterangan AS d1_nama,
            d2.kode AS d2_kode, d2.keterangan AS d2_nama,
            d3.kode AS d3_kode, d3.keterangan AS d3_nama,
            d4.kode AS d4_kode, d4.keterangan AS d4_nama,
            d5.kode AS d5_kode, d5.keterangan AS d5_nama";

$joins = " LEFT JOIN kelompok_utama d1 ON b.kelompok_utama_id = d1.id
           LEFT JOIN sub_kelompok_utama d2 ON b.sub_kelompok_utama_id = d2.id
           LEFT JOIN kategori d3 ON b.kategori_id = d3.id
           LEFT JOIN sub_kategori d4 ON b.sub_kategori_id = d4.id
           LEFT JOIN turunan_sub_kategori d5 ON b.turunan_sub_kategori_id = d5.id";

for ($i = 6; $i <= 15; $i++) {
    $select .= ", d{$i}.kode AS d{$i}_kode, d{$i}.nilai AS d{$i}_nama";
    $joins  .= " LEFT JOIN digit{$i} d{$i} ON b.digit{$i}_id = d{$i}.id";
}

$where  = "";
$params = [];
$types  = "";
if ($kode_filter !== '') {
    $like   = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $kode_filter);
    $where  = " WHERE b.kode_barang_lama LIKE ? ";
    $params = [$like . '%'];
    $types  = "s";
}

$sql = "SELECT $select FROM barang b $joins $where
        ORDER BY b.kode_barang_lama ASC LIMIT " . ($batas + 1);

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    die('Query gagal: ' . h(mysqli_error($conn)));
}
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$rows = [];
while ($r = mysqli_fetch_assoc($result)) {
    $rows[] = $r;
}
mysqli_stmt_close($stmt);

$terpotong = count($rows) > $batas;
if ($terpotong) {
    $rows = array_slice($rows, 0, $batas);
}
$total = count($rows);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Cetak Data Barang<?= $kode_filter !== '' ? ' - ' . h($kode_filter) : ''; ?></title>
    <style>
        @page { size: A4 portrait; margin: 12mm; }

        * { box-sizing: border-box; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9.5pt;
            color: #000;
            margin: 0;
            background: #e9ecef;
        }

        /* Bar atas (hanya di layar) */
        .toolbar {
            position: sticky; top: 0; z-index: 10;
            background: #343a40; color: #fff;
            padding: 8px 16px; display: flex; align-items: center; justify-content: space-between;
            font-size: 11pt;
        }
        .toolbar button {
            background: #17a2b8; color: #fff; border: 0; padding: 6px 14px;
            border-radius: 4px; cursor: pointer; font-size: 10.5pt;
        }
        .notice {
            max-width: 210mm; margin: 10px auto 0; padding: 8px 12px;
            background: #fff3cd; border: 1px solid #ffe69c; font-size: 10pt;
        }

        /* Satu barang = satu halaman A4 */
        .halaman {
            width: 210mm; min-height: 297mm;
            padding: 12mm; margin: 10px auto;
            background: #fff; box-shadow: 0 0 6px rgba(0,0,0,.25);
        }
        .judul-tabel {
            text-align: center; font-weight: bold; font-size: 14pt; margin-bottom: 8px; letter-spacing: 1px;
            border-bottom: 2px solid #000; padding-bottom: 4px;
        }

        /* Konsistensi Lebar Kolom agar Garis Vertikal Lurus Sempurna:
           - Kolom 1 (Label/Digit): 32% (atau kombinasi Digit 8% + Label 24%)
           - Kolom 2 (Kode): 10%
           - Kolom 3 (Isi/Nilai): 58% 
           Total lebar keseluruhan = 100% untuk setiap tabel. */
        table.data { width: 100%; border-collapse: collapse; table-layout: fixed; margin-bottom: 6px; }
        table.data th, table.data td {
            border: 1px solid #000; padding: 4px 6px; vertical-align: top;
            word-wrap: break-word; overflow-wrap: anywhere;
        }
        table.data th {
            text-align: left; font-weight: bold; background: #f2f2f2;
        }
        .kode { font-weight: bold; letter-spacing: 1px; }
        .text-center { text-align: center; }

        @media print {
            body { background: #fff; }
            .toolbar, .notice { display: none; }
            .halaman {
                width: auto; min-height: 0; margin: 0; padding: 0; box-shadow: none;
                page-break-after: always; break-after: page;
            }
            .halaman:last-child { page-break-after: auto; break-after: auto; }
        }
    </style>
</head>
<body>

<div class="toolbar">
    <div>Cetak Data Barang &mdash; <?= (int)$total; ?> halaman<?= $kode_filter !== '' ? ' (Kode Lama: ' . h($kode_filter) : ''; ?>)</div>
    <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
</div>

<?php if ($terpotong): ?>
    <div class="notice">
        Data lebih dari <?= (int)$batas; ?> barang. Yang ditampilkan hanya <?= (int)$batas; ?> pertama.
        Isi Kode Lama (misalnya 4 digit) untuk mempersempit data.
    </div>
<?php endif; ?>

<?php if ($total === 0): ?>
    <div class="notice">Tidak ada data ditemukan untuk filter ini.</div>
<?php else: ?>
<div id="daftar">
    <?php foreach ($rows as $n => $r):
        // Ambil aturan digit dinamis berdasarkan kode_5_digit masing-masing barang
        $raw_kode = trim($r['kode_5_digit'] ?? '');
        $clean_kode = mysqli_real_escape_string($conn, str_replace('.', '', $raw_kode));

        $aturan = null;
        if (!empty($clean_kode)) {
            $query_aturan = "SELECT * FROM aturan_digit 
                             WHERE REPLACE(kode_kategori, '.', '') = '$clean_kode'
                                OR REPLACE(kode_kategori, '.', '') LIKE '{$clean_kode}%'
                                OR '$clean_kode' LIKE CONCAT(REPLACE(kode_kategori, '.', ''), '%')
                             ORDER BY (REPLACE(kode_kategori, '.', '') = '$clean_kode') DESC,
                                      CHAR_LENGTH(kode_kategori) DESC
                             LIMIT 1";
            $res_aturan = mysqli_query($conn, $query_aturan);
            if ($res_aturan && mysqli_num_rows($res_aturan) > 0) {
                $aturan = mysqli_fetch_assoc($res_aturan);
            }
        }
    ?>
    <section class="halaman">
        <div class="judul-tabel">DATA BARANG</div>

        <!-- Informasi Barang Lama (Lebar kolom 32% dan 68%) -->
        <table class="data">
            <tr>
                <th style="width: 32%;">KODE BARANG LAMA</th>
                <td style="width: 68%;" class="kode"><?= h($r['kode_barang_lama'] ?? '-'); ?></td>
            </tr>
            <tr>
                <th>NAMA BARANG LAMA</th>
                <td><?= h($r['nama_barang_lama'] ?? '-'); ?></td>
            </tr>
            <tr>
                <th>DESKRIPSI LAMA</th>
                <td><?= nl2br(h($r['deskripsi_barang_lama'] ?? '-')); ?></td>
            </tr>
        </table>

        <!-- Informasi Barang Baru (Lebar kolom 32% dan 68%) -->
        <table class="data">
            <tr>
                <th style="width: 32%;">KODE BARANG BARU</th>
                <td style="width: 68%;" class="kode"><?= h($r['kode_barang'] ?? '-'); ?></td>
            </tr>
            <tr>
                <th>NAMA BARANG BARU</th>
                <td><?= h($r['nama_barang'] ?? '-'); ?></td>
            </tr>
            <tr>
                <th>SPESIFIKASI BARANG</th>
                <td><?= nl2br(h($r['deskripsi'] ?? '-')); ?></td>
            </tr>
            <tr>
                <th>SATUAN</th>
                <td><?= h($r['satuan'] ?? '-'); ?></td>
            </tr>
            <tr>
                <th>CATATAN</th>
                <td><?= !empty($r['catatan']) ? nl2br(h($r['catatan'])) : '-'; ?></td>
            </tr>
        </table>

        <!-- Hierarki Klasifikasi (D1 - D5) 
             Struktur 4 kolom dengan proporsi: Digit (8%), Keterangan (24%), Kode (10%), Kelompok (58%) 
             Total lebar kolom teks/label atas (32%) = 8% + 24%, pas lurus dengan tabel atasnya -->
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 8%; text-align: center;">Digit</th>
                    <th style="width: 24%;">Keterangan</th>
                    <th style="width: 10%; text-align: center;">Kode</th>
                    <th style="width: 58%;">Kelompok</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $hierarki = [
                    1 => ['label' => 'Kelompok Utama', 'kode' => $r['d1_kode'] ?? '', 'nama' => $r['d1_nama'] ?? ''],
                    2 => ['label' => 'Kelompok', 'kode' => $r['d2_kode'] ?? '', 'nama' => $r['d2_nama'] ?? ''],
                    3 => ['label' => 'Kategori', 'kode' => $r['d3_kode'] ?? '', 'nama' => $r['d3_nama'] ?? ''],
                    4 => ['label' => 'Sub Kategori', 'kode' => $r['d4_kode'] ?? '', 'nama' => $r['d4_nama'] ?? ''],
                    5 => ['label' => 'Turunan Sub Kategori', 'kode' => $r['d5_kode'] ?? '', 'nama' => $r['d5_nama'] ?? ''],
                ];
                foreach ($hierarki as $dig => $h_val):
                    $k_kode = trim($h_val['kode']);
                    $k_nama = trim($h_val['nama']);
                ?>
                <tr>
                    <td class="text-center"><?= $dig; ?></td>
                    <td><?= h($h_val['label']); ?></td>
                    <td class="text-center"><?= $k_kode !== '' ? h($k_kode) : '-'; ?></td>
                    <td><?= $k_nama !== '' ? h($k_nama) : '-'; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Parameter Spesifikasi Dinamis (D6 - D15) 
             Proporsi sama persis: Digit (8%), Spesifikasi (24%), Kode (10%), Nilai Spesifikasi (58%) -->
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 8%; text-align: center;">Digit</th>
                    <th style="width: 24%;">Spesifikasi</th>
                    <th style="width: 10%; text-align: center;">Kode</th>
                    <th style="width: 58%;">Nilai Spesifikasi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                for ($i = 6; $i <= 15; $i++):
                    $param_name = $aturan["param_d{$i}"] ?? "Parameter D{$i}";
                    $d_kode = trim($r["d{$i}_kode"] ?? '');
                    $d_nilai = trim($r["d{$i}_nama"] ?? '');
                ?>
                <tr>
                    <td class="text-center"><?= $i; ?></td>
                    <td><?= h($param_name); ?></td>
                    <td class="text-center"><?= $d_kode !== '' ? h($d_kode) : '-'; ?></td>
                    <td><?= $d_nilai !== '' ? h($d_nilai) : '-'; ?></td>
                </tr>
                <?php endfor; ?>
            </tbody>
        </table>
    </section>
    <?php endforeach; ?>
</div>

<script>
// Buka dialog cetak otomatis setelah halaman selesai dimuat
window.addEventListener('load', function () {
    setTimeout(function () { window.print(); }, 300);
});
</script>
<?php endif; ?>

</body>
</html>
<?php mysqli_close($conn); ?>