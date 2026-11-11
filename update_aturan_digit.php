
<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['submit'])) {
    header('Location: aturan_digit.php');
    exit;
}

// 1. Validasi ID
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: aturan_digit.php?status=invalid');
    exit;
}

// 2. Validasi kode kategori
$kode_kategori = trim($_POST['kode_kategori'] ?? '');

if (!preg_match('/^[A-Za-z0-9]{3,5}$/', $kode_kategori)) {
    header('Location: edit_aturan_digit.php?id=' . $id . '&status=invalid');
    exit;
}

// 3. Ambil parameter D6 sampai D15
$params = [];

for ($i = 6; $i <= 15; $i++) {
    $value = trim($_POST["param_d$i"] ?? '');

    // Input kosong disimpan sebagai NULL
    $params["param_d$i"] = ($value === '') ? null : $value;
}

// 4. Periksa apakah kode kategori digunakan oleh data lain
$sql_check = "
    SELECT id
    FROM aturan_digit
    WHERE kode_kategori = ?
      AND id <> ?
    LIMIT 1
";

$stmt_check = mysqli_prepare($conn, $sql_check);

if (!$stmt_check) {
    error_log(mysqli_error($conn));
    header('Location: aturan_digit.php?status=error');
    exit;
}

mysqli_stmt_bind_param(
    $stmt_check,
    'si',
    $kode_kategori,
    $id
);

mysqli_stmt_execute($stmt_check);
mysqli_stmt_store_result($stmt_check);

if (mysqli_stmt_num_rows($stmt_check) > 0) {
    mysqli_stmt_close($stmt_check);

    echo "<script>
        alert('Kode kategori sudah digunakan oleh data lain!');
        window.location.href = 'edit_aturan_digit.php?id=$id';
    </script>";
    exit;
}

mysqli_stmt_close($stmt_check);

// 5. Update data berdasarkan ID
$sql = "
    UPDATE aturan_digit SET
        kode_kategori = ?,
        param_d6 = ?,
        param_d7 = ?,
        param_d8 = ?,
        param_d9 = ?,
        param_d10 = ?,
        param_d11 = ?,
        param_d12 = ?,
        param_d13 = ?,
        param_d14 = ?,
        param_d15 = ?
    WHERE id = ?
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    error_log(mysqli_error($conn));
    header('Location: aturan_digit.php?status=error');
    exit;
}

mysqli_stmt_bind_param(
    $stmt,
    'sssssssssssi',
    $kode_kategori,
    $params['param_d6'],
    $params['param_d7'],
    $params['param_d8'],
    $params['param_d9'],
    $params['param_d10'],
    $params['param_d11'],
    $params['param_d12'],
    $params['param_d13'],
    $params['param_d14'],
    $params['param_d15'],
    $id
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);

    header('Location: aturan_digit.php?status=update_success');
    exit;
}

error_log(mysqli_stmt_error($stmt));
mysqli_stmt_close($stmt);

header('Location: aturan_digit.php?status=error');
exit;
?>
