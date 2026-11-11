
<?php
require_once 'koneksi.php';

// 1. Pastikan request berasal dari POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['submit'])) {
    header('Location: aturan_digit.php');
    exit;
}

// 2. Validasi ID
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: aturan_digit.php?status=invalid');
    exit;
}

// 3. Siapkan query DELETE berdasarkan ID
$sql = "DELETE FROM aturan_digit WHERE id = ? LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    error_log(mysqli_error($conn));
    header('Location: aturan_digit.php?status=error');
    exit;
}

mysqli_stmt_bind_param($stmt, 'i', $id);

// 4. Eksekusi penghapusan
if (mysqli_stmt_execute($stmt)) {
    $affected_rows = mysqli_stmt_affected_rows($stmt);

    mysqli_stmt_close($stmt);

    if ($affected_rows > 0) {
        header('Location: aturan_digit.php?status=delete_success');
        exit;
    }

    // ID tidak ditemukan
    header('Location: aturan_digit.php?status=not_found');
    exit;
}

// 5. Jika terjadi kesalahan database
error_log(mysqli_stmt_error($stmt));
mysqli_stmt_close($stmt);

header('Location: aturan_digit.php?status=error');
exit;
?>
