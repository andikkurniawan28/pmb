
<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['submit'])) {
    header('Location: aturan_digit.php');
    exit;
}

// 1. Ambil dan validasi kode kategori
$kode_kategori = trim($_POST['kode_kategori'] ?? '');

if (!preg_match('/^[A-Za-z0-9]{3,5}$/', $kode_kategori)) {
    echo "<script>
        alert('Kode kategori harus terdiri dari 3–5 karakter alfanumerik!');
        window.history.back();
    </script>";
    exit;
}

// 2. Ambil parameter D6 sampai D15
$params = [];

for ($i = 6; $i <= 15; $i++) {
    $value = trim($_POST["param_d$i"] ?? '');

    // String kosong disimpan sebagai NULL
    $params["param_d$i"] = ($value === '') ? null : $value;
}

// 3. Periksa apakah kode kategori sudah digunakan
$sql_check = "
    SELECT id
    FROM aturan_digit
    WHERE kode_kategori = ?
    LIMIT 1
";

$stmt_check = mysqli_prepare($conn, $sql_check);

if (!$stmt_check) {
    error_log(mysqli_error($conn));
    header('Location: aturan_digit.php?status=error');
    exit;
}

mysqli_stmt_bind_param($stmt_check, 's', $kode_kategori);
mysqli_stmt_execute($stmt_check);
mysqli_stmt_store_result($stmt_check);

if (mysqli_stmt_num_rows($stmt_check) > 0) {
    mysqli_stmt_close($stmt_check);

    echo "<script>
        alert('Aturan digit untuk kode kategori tersebut sudah ada!');
        window.history.back();
    </script>";
    exit;
}

mysqli_stmt_close($stmt_check);

// 4. Simpan data ke tabel aturan_digit
$sql_insert = "
    INSERT INTO aturan_digit (
        kode_kategori,
        param_d6,
        param_d7,
        param_d8,
        param_d9,
        param_d10,
        param_d11,
        param_d12,
        param_d13,
        param_d14,
        param_d15
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
";

$stmt_insert = mysqli_prepare($conn, $sql_insert);

if (!$stmt_insert) {
    error_log(mysqli_error($conn));
    header('Location: aturan_digit.php?status=error');
    exit;
}

mysqli_stmt_bind_param(
    $stmt_insert,
    'sssssssssss',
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
    $params['param_d15']
);

// 5. Eksekusi dan arahkan kembali
if (mysqli_stmt_execute($stmt_insert)) {
    mysqli_stmt_close($stmt_insert);
    header('Location: aturan_digit.php?status=success');
    exit;
}

error_log(mysqli_stmt_error($stmt_insert));
mysqli_stmt_close($stmt_insert);

header('Location: aturan_digit.php?status=error');
exit;
?>
