
<?php
mysqli_report(MYSQLI_REPORT_OFF);

include('koneksi.php');

header('Content-Type: application/json; charset=utf-8');

if (!isset($conn) || !($conn instanceof mysqli)) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Koneksi database tidak tersedia.',
        'data' => []
    ]);
    exit;
}

mysqli_set_charset($conn, 'utf8mb4');

function responseJson($status, $data = [], $message = null)
{
    $response = [
        'status' => $status,
        'data' => $data
    ];

    if ($message !== null) {
        $response['message'] = $message;
    }

    echo json_encode(
        $response,
        JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
    );
    exit;
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

/*
|--------------------------------------------------------------------------
| 1. DROPDOWN BERTINGKAT D2-D5
|--------------------------------------------------------------------------
*/
if ($action === 'fetch_dropdown') {
    $level = (int)($_GET['level'] ?? 0);
    $parentId = (int)($_GET['parent_id'] ?? 0);

    if ($parentId <= 0) {
        responseJson('success', []);
    }

    $config = [
        2 => [
            'table' => 'sub_kelompok_utama',
            'parent_column' => 'kelompok_utama_id'
        ],
        3 => [
            'table' => 'kategori',
            'parent_column' => 'sub_kelompok_utama_id'
        ],
        4 => [
            'table' => 'sub_kategori',
            'parent_column' => 'kategori_id'
        ],
        5 => [
            'table' => 'turunan_sub_kategori',
            'parent_column' => 'sub_kategori_id'
        ]
    ];

    if (!isset($config[$level])) {
        responseJson('error', [], 'Level dropdown tidak valid.');
    }

    $table = $config[$level]['table'];
    $parentColumn = $config[$level]['parent_column'];

    $sql = "
        SELECT id, kode, keterangan
        FROM {$table}
        WHERE {$parentColumn} = ?
        ORDER BY kode ASC
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        responseJson(
            'error',
            [],
            'Query dropdown gagal disiapkan: ' . mysqli_error($conn)
        );
    }

    mysqli_stmt_bind_param($stmt, 'i', $parentId);

    if (!mysqli_stmt_execute($stmt)) {
        $error = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        responseJson('error', [], 'Query dropdown gagal: ' . $error);
    }

    $result = mysqli_stmt_get_result($stmt);
    $data = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    }

    mysqli_stmt_close($stmt);

    responseJson('success', $data);
}

/*
|--------------------------------------------------------------------------
| 2. PENCARIAN BARANG
|--------------------------------------------------------------------------
*/
if ($action === 'search') {
    $keyword = trim($_GET['keyword'] ?? '');

    $d1Id = max(0, (int)($_GET['d1_id'] ?? 0));
    $d2Id = max(0, (int)($_GET['d2_id'] ?? 0));
    $d3Id = max(0, (int)($_GET['d3_id'] ?? 0));
    $d4Id = max(0, (int)($_GET['d4_id'] ?? 0));
    $d5Id = max(0, (int)($_GET['d5_id'] ?? 0));

    /*
    |--------------------------------------------------------------------------
    | MAPPING RADIO BUTTON KE KOLOM DATABASE
    |--------------------------------------------------------------------------
    | Setiap mode mencari tepat pada satu kolom.
    */
    $searchMode = $_GET['search_mode'] ?? 'kode_baru';

    $searchModeColumns = [
        'kode_lama'      => 'b.kode_barang_lama',
        'nama_lama'      => 'b.nama_barang_lama',
        'deskripsi_lama' => 'b.deskripsi_barang_lama',
        'kode_baru'      => 'b.kode_barang',
        'nama_baru'      => 'b.nama_barang',
        'spesifikasi'    => 'b.deskripsi'
    ];

    if (!isset($searchModeColumns[$searchMode])) {
        responseJson('error', [], 'Mode pencarian tidak valid: ' . $searchMode);
    }

    $searchColumn = $searchModeColumns[$searchMode];

    $where = ['1 = 1'];
    $params = [];
    $types = '';

    /*
    |--------------------------------------------------------------------------
    | PENCARIAN MULTI-KATA
    |--------------------------------------------------------------------------
    | Setiap kata harus ditemukan pada kolom radio yang dipilih.
    */
    if ($keyword !== '') {
        $words = preg_split('/\s+/', $keyword, -1, PREG_SPLIT_NO_EMPTY);

        foreach ($words as $word) {
            $where[] = "{$searchColumn} LIKE ?";
            $params[] = '%' . $word . '%';
            $types .= 's';
        }
    }

    /*
    |--------------------------------------------------------------------------
    | FILTER HIERARKI D1-D5
    |--------------------------------------------------------------------------
    */
    $hierarchyFilters = [
        'b.kelompok_utama_id' => $d1Id,
        'b.sub_kelompok_utama_id' => $d2Id,
        'b.kategori_id' => $d3Id,
        'b.sub_kategori_id' => $d4Id,
        'b.turunan_sub_kategori_id' => $d5Id
    ];

    foreach ($hierarchyFilters as $column => $id) {
        if ($id > 0) {
            $where[] = "{$column} = ?";
            $params[] = $id;
            $types .= 'i';
        }
    }

    $whereClause = implode(' AND ', $where);

    /*
    |--------------------------------------------------------------------------
    | QUERY DATA BARANG
    |--------------------------------------------------------------------------
    */
    $sql = "
        SELECT
            b.*,
            d1.kode AS kode_d1,
            d1.keterangan AS ket_d1
        FROM barang b
        LEFT JOIN kelompok_utama d1
            ON b.kelompok_utama_id = d1.id
        WHERE {$whereClause}
        ORDER BY b.kode_barang ASC
        LIMIT 1000
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        responseJson(
            'error',
            [],
            'Query pencarian gagal disiapkan: ' . mysqli_error($conn)
        );
    }

    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    if (!mysqli_stmt_execute($stmt)) {
        $error = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);

        responseJson(
            'error',
            [],
            'Query pencarian gagal dijalankan: ' . $error
        );
    }

    $result = mysqli_stmt_get_result($stmt);

    if (!$result) {
        mysqli_stmt_close($stmt);
        responseJson('error', [], 'Gagal membaca hasil query.');
    }

    $data = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }

    mysqli_stmt_close($stmt);

    responseJson('success', $data);
}

/*
|--------------------------------------------------------------------------
| 3. ACTION TIDAK DIKENAL
|--------------------------------------------------------------------------
*/
responseJson('error', [], 'Action tidak valid.');
