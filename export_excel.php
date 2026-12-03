<?php
// Panggil koneksi database
require_once 'koneksi.php';

// Panggil autoloader Composer untuk memuat PhpSpreadsheet secara native
require_once 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

// Filter kode lama: teks maksimal 4 karakter (prefix). Kosong = semua data.
$kode_filter = isset($_GET['kode_filter']) ? trim($_GET['kode_filter']) : '';
$kode_filter = substr($kode_filter, 0, 4);

$where = "";
$params = [];
$types = "";

if ($kode_filter !== '') {
    // Escape karakter khusus LIKE (\ % _) supaya diperlakukan sebagai teks biasa
    $like = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $kode_filter);
    $where = " WHERE kode_barang_lama LIKE ? ";
    $params = [$like . '%'];
    $types = "s";
}

$sql = "SELECT kode_barang_lama, nama_barang_lama, deskripsi_barang_lama, kode_barang, nama_barang, deskripsi 
        FROM barang" . $where . " ORDER BY kode_barang_lama ASC";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    die('Query gagal: ' . htmlspecialchars(mysqli_error($conn)));
}
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Inisialisasi PhpSpreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Daftar Barang');

// Header Kolom
$sheet->setCellValue('A1', 'Kode Barang Lama');
$sheet->setCellValue('B1', 'Nama Barang Lama');
$sheet->setCellValue('C1', 'Deskripsi Lama');
$sheet->setCellValue('D1', 'Kode Barang Baru');
$sheet->setCellValue('E1', 'Nama Barang Baru');
$sheet->setCellValue('F1', 'Spesifikasi Barang');

// Styling Header
$headerStyle = [
    'font' => ['bold' => true],
    'alignment' => [
        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
    ],
    'fill' => [
        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
        'startColor' => ['rgb' => 'E4E4E4']
    ],
    'borders' => [
        'allBorders' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
            'color' => ['rgb' => 'CCCCCC']
        ]
    ]
];
$sheet->getStyle('A1:F1')->applyFromArray($headerStyle);
$sheet->getRowDimension(1)->setRowHeight(25);

// Masukkan Data
$rowNum = 2;
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        // DataType::TYPE_STRING memaksa kode dibaca sebagai teks (mencegah E+24 & angka 0 hilang)
        $sheet->setCellValueExplicit('A' . $rowNum, $row['kode_barang_lama'] ?? '', DataType::TYPE_STRING);
        $sheet->setCellValue('B' . $rowNum, $row['nama_barang_lama'] ?? '');
        $sheet->setCellValue('C' . $rowNum, $row['deskripsi_barang_lama'] ?? '');
        $sheet->setCellValueExplicit('D' . $rowNum, $row['kode_barang'] ?? '', DataType::TYPE_STRING);
        $sheet->setCellValue('E' . $rowNum, $row['nama_barang'] ?? '');
        $sheet->setCellValue('F' . $rowNum, $row['deskripsi'] ?? '');

        // Rata kiri untuk data
        $sheet->getStyle('A' . $rowNum . ':F' . $rowNum)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

        $rowNum++;
    }
} else {
    $sheet->setCellValue('A2', 'Tidak ada data ditemukan untuk filter ini.');
    $sheet->mergeCells('A2:F2');
}

// Auto-size kolom
foreach (range('A', 'F') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Nama file: KODE_BARANG-(kode yang diketik) atau KODE_BARANG-SEMUA
$nama_aman = preg_replace('/[^A-Za-z0-9_-]/', '', $kode_filter);
$filename = "KODE_BARANG-" . ($nama_aman !== '' ? $nama_aman : 'SEMUA') . ".xlsx";

// Header HTTP untuk download file .xlsx resmi
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');

mysqli_stmt_close($stmt);
mysqli_close($conn);
exit;
?>