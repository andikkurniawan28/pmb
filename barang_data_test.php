<?php
// Endpoint server-side DataTables untuk #tabelBarang. Mengembalikan JSON.
ob_start();
require_once 'koneksi.php';
ob_clean();   // buang output liar dari koneksi.php supaya response murni JSON

header('Content-Type: application/json; charset=utf-8');

function kirim($data) {
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function h($v) {
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}

// Error query dilempar sebagai exception, lalu dikirim sebagai JSON (muncul di alert DataTables)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // ------------------------------------------------------------------
    // 1. Parameter dari DataTables
    // ------------------------------------------------------------------
    $draw   = (int)($_POST['draw'] ?? 0);
    $start  = max(0, (int)($_POST['start'] ?? 0));
    $length = (int)($_POST['length'] ?? 25);          // -1 = semua
    $cari   = '';
    if (isset($_POST['search']) && is_array($_POST['search'])) {
        $cari = trim((string)($_POST['search']['value'] ?? ''));
    }

    // Urutan kolom di tabel (indeks 7 = Aksi, tidak bisa diurutkan)
    $kolom_db = [
        0 => 'kode_barang_lama',
        1 => 'nama_barang_lama',
        2 => 'deskripsi_barang_lama',
        3 => 'kode_barang',
        4 => 'nama_barang',
        5 => 'deskripsi',
        6 => 'catatan',
    ];

    $order_idx = 0;
    $order_dir = 'ASC';
    if (isset($_POST['order'][0]) && is_array($_POST['order'][0])) {
        $order_idx = (int)($_POST['order'][0]['column'] ?? 0);
        $order_dir = (strtolower($_POST['order'][0]['dir'] ?? 'asc') === 'desc') ? 'DESC' : 'ASC';
    }
    if (!isset($kolom_db[$order_idx])) {
        $order_idx = 0;
    }
    // Nama kolom hanya dari daftar di atas (whitelist), aman dari SQL injection
    $order_by = $kolom_db[$order_idx] . ' ' . $order_dir . ', id ASC';

    // ------------------------------------------------------------------
    // 2. Total data (tanpa filter)
    // ------------------------------------------------------------------
    $res_total = mysqli_query($conn, "SELECT COUNT(*) AS total FROM barang");
    $records_total = (int)mysqli_fetch_assoc($res_total)['total'];

    // ------------------------------------------------------------------
    // 3. Filter pencarian (kotak Search DataTables)
    // ------------------------------------------------------------------
    $where  = '';
    $params = [];
    $types  = '';

    if ($cari !== '') {
        $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $cari) . '%';
        $syarat = [];
        foreach ($kolom_db as $nama_kolom) {
            $syarat[] = "$nama_kolom LIKE ?";
            $params[] = $like;
            $types   .= 's';
        }
        $where = ' WHERE ' . implode(' OR ', $syarat);
    }

    // Total setelah filter
    $stmt_f = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM barang" . $where);
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt_f, $types, ...$params);
    }
    mysqli_stmt_execute($stmt_f);
    $records_filtered = (int)mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_f))['total'];
    mysqli_stmt_close($stmt_f);

    // ------------------------------------------------------------------
    // 4. Ambil data halaman yang diminta
    // ------------------------------------------------------------------
    $sql = "SELECT id, kode_barang_lama, nama_barang_lama, deskripsi_barang_lama,
                   kode_barang, nama_barang, deskripsi, catatan
            FROM barang" . $where . " ORDER BY $order_by";

    $params_data = $params;
    $types_data  = $types;
    if ($length > 0) {
        $sql .= " LIMIT ? OFFSET ?";
        $params_data[] = $length;
        $params_data[] = $start;
        $types_data   .= 'ii';
    }

    $stmt = mysqli_prepare($conn, $sql);
    if (!empty($params_data)) {
        mysqli_stmt_bind_param($stmt, $types_data, ...$params_data);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    // ------------------------------------------------------------------
    // 5. Susun baris. Semua nilai di-escape karena DataTables merender sebagai HTML.
    // ------------------------------------------------------------------
    $data = [];
    while ($r = mysqli_fetch_assoc($result)) {
        $id = (int)$r['id'];
        $aksi = '<a href="detail_barang.php?id=' . $id . '" class="btn btn-info btn-sm mb-1" title="Detail">'
              . '<i class="fas fa-eye"></i></a> '
              . '<a href="edit_barang.php?id=' . $id . '" class="btn btn-warning btn-sm mb-1" title="Edit">'
              . '<i class="fas fa-edit"></i></a>';

        $data[] = [
            'kode_barang_lama'      => h($r['kode_barang_lama']),
            'nama_barang_lama'      => h($r['nama_barang_lama']),
            'deskripsi_barang_lama' => h($r['deskripsi_barang_lama']),
            'kode_barang_baru'      => h($r['kode_barang']),
            'nama_barang_baru'      => h($r['nama_barang']),
            'spesifikasi'           => h($r['deskripsi']),
            'catatan'               => h($r['catatan']),
            'aksi'                  => $aksi,
        ];
    }
    mysqli_stmt_close($stmt);

    kirim([
        'draw'            => $draw,
        'recordsTotal'    => $records_total,
        'recordsFiltered' => $records_filtered,
        'data'            => $data,
    ]);

} catch (Throwable $e) {
    kirim([
        'draw'            => (int)($_POST['draw'] ?? 0),
        'recordsTotal'    => 0,
        'recordsFiltered' => 0,
        'data'            => [],
        'error'           => 'Gagal memuat data: ' . $e->getMessage(),
    ]);
}