<?php
require_once 'koneksi.php';

// Ambil parameter filter dari GET (default '00' jika kosong)
$kode_filter = isset($_GET['kode_filter']) ? trim($_GET['kode_filter']) : '00';

// Tentukan kondisi WHERE berdasarkan pilihan
$where = "";
$params = [];
$types = "";

if ($kode_filter !== '00' && $kode_filter !== '') {
    // Mencari 2 digit pertama dari kode_barang_lama (misal: '30%')
    $where = " WHERE kode_barang_lama LIKE ? ";
    $params = [$kode_filter . '%'];
    $types = "s";
}

// Query data sesuai filter
$sql = "SELECT kode_barang_lama, nama_barang_lama, deskripsi_barang_lama, kode_barang, nama_barang, deskripsi 
        FROM barang" . $where . " ORDER BY kode_barang_lama ASC";

$stmt = mysqli_prepare($conn, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Format nama file sesuai permintaan: KODE_BARANG-(2 digit yg dipilih)
$filename = "KODE_BARANG-" . $kode_filter . ".xls";

// Header untuk mendownload file Excel
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

// Buat struktur tabel HTML yang otomatis dibaca rapi oleh Excel
?>
<html lang="id">
<head>
    <meta charset="utf-8">
</head>
<body>
    <table border="1">
        <thead>
            <tr style="background-color: #f2f2f2; font-weight: bold;">
                <th>Kode Barang Lama</th>
                <th>Nama Barang Lama</th>
                <th>Deskripsi</th>
                <th>Kode Barang Baru</th>
                <th>Nama Barang Baru</th>
                <th>Spesifikasi Barang</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>'" . htmlspecialchars($row['kode_barang_lama'] ?? '') . "</td>"; // Tambah tanda petik satu agar angka depan tidak terpotong di Excel
                    echo "<td>" . htmlspecialchars($row['nama_barang_lama'] ?? '') . "</td>";
                    echo "<td>" . htmlspecialchars($row['deskripsi_barang_lama'] ?? '') . "</td>";
                    echo "<td>'" . htmlspecialchars($row['kode_barang'] ?? '') . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama_barang'] ?? '') . "</td>";
                    echo "<td>" . htmlspecialchars($row['deskripsi'] ?? '') . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' align='center'>Tidak ada data ditemukan untuk filter ini.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
<?php
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>