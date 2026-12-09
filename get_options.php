<?php
// include('koneksi.php'); // Sesuaikan file koneksi database Anda

// $level        = isset($_POST['level']) ? $_POST['level'] : '';
// $parent_id    = isset($_POST['parent_id']) ? intval($_POST['parent_id']) : 0;
// $digit_number = isset($_POST['digit_number']) ? intval($_POST['digit_number']) : 0;

// $data = [];

// if ($parent_id > 0) {
//     if ($level == 'd2') {
//         $query = "SELECT id, kode, keterangan FROM sub_kelompok_utama WHERE kelompok_utama_id = $parent_id ORDER BY kode ASC";
//     } elseif ($level == 'd3') {
//         $query = "SELECT id, kode, keterangan FROM kategori WHERE sub_kelompok_utama_id = $parent_id ORDER BY kode ASC";
//     } elseif ($level == 'd4') {
//         $query = "SELECT id, kode, keterangan FROM sub_kategori WHERE kategori_id = $parent_id ORDER BY kode ASC";
//     } elseif ($level == 'd5') {
//         $query = "SELECT id, kode, keterangan FROM turunan_sub_kategori WHERE sub_kategori_id = $parent_id ORDER BY kode ASC";
//     } elseif ($digit_number >= 6 && $digit_number <= 15) {
//         // D6-D15: masing-masing punya tabel sendiri (digit6 ... digit15),
//         // semua berelasi ke kolom `d5`, dan kolom keterangannya bernama `nilai`.

//         // Whitelist nama tabel supaya $digit_number tidak pernah dipakai
//         // untuk membentuk nama tabel sembarangan (aman dari SQL injection).
//         $allowed_tables = [];
//         for ($i = 6; $i <= 15; $i++) {
//             $allowed_tables[$i] = 'digit' . $i;
//         }
//         $table = $allowed_tables[$digit_number];

//         $query = "SELECT id, kode, nilai AS keterangan 
//                   FROM `$table` 
//                   WHERE d5 = '$parent_id' 
//                   ORDER BY kode ASC";
//     }

//     if (isset($query)) {
//         $result = mysqli_query($conn, $query);
//         if ($result) {
//             while ($row = mysqli_fetch_assoc($result)) {
//                 $data[] = $row;
//             }
//         } else {
//             error_log('get_options.php SQL error: ' . mysqli_error($conn) . ' | Query: ' . $query);
//         }
//     }
// }

// header('Content-Type: application/json');
// echo json_encode($data);

include('koneksi.php'); // Sesuaikan file koneksi database Anda

$level        = isset($_POST['level']) ? trim((string) $_POST['level']) : '';
$parent_id    = isset($_POST['parent_id']) ? intval($_POST['parent_id']) : 0;
$digit_number = isset($_POST['digit_number']) ? intval($_POST['digit_number']) : 0;
$kode_prefix  = isset($_POST['kode_prefix']) ? trim((string) $_POST['kode_prefix']) : '';

$data = [];

if ($parent_id > 0) {
    $stmt = null;

    if ($level === 'd2') {
        $stmt = mysqli_prepare(
            $conn,
            "SELECT id, kode, keterangan FROM sub_kelompok_utama WHERE kelompok_utama_id = ? ORDER BY kode ASC"
        );
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $parent_id);
        }
    } elseif ($level === 'd3') {
        $stmt = mysqli_prepare(
            $conn,
            "SELECT id, kode, keterangan FROM kategori WHERE sub_kelompok_utama_id = ? ORDER BY kode ASC"
        );
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $parent_id);
        }
    } elseif ($level === 'd4') {
        $stmt = mysqli_prepare(
            $conn,
            "SELECT id, kode, keterangan FROM sub_kategori WHERE kategori_id = ? ORDER BY kode ASC"
        );
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $parent_id);
        }
    } elseif ($level === 'd5') {
        $stmt = mysqli_prepare(
            $conn,
            "SELECT id, kode, keterangan FROM turunan_sub_kategori WHERE sub_kategori_id = ? ORDER BY kode ASC"
        );
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $parent_id);
        }
    } elseif ($digit_number >= 6 && $digit_number <= 15) {
        $table = 'digit' . $digit_number;
        $prefix_bersih = $kode_prefix !== '' ? rtrim($kode_prefix, '0') : (string) $parent_id;
        if ($prefix_bersih === '') {
            $prefix_bersih = $kode_prefix;
        }

        $stmt = mysqli_prepare(
            $conn,
            "SELECT id, kode, nilai AS keterangan FROM `{$table}` WHERE d5 = ? OR d5 = ? ORDER BY kode ASC"
        );
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ss", $kode_prefix, $prefix_bersih);
        }
    }

    if ($stmt) {
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            while ($result && ($row = mysqli_fetch_assoc($result))) {
                $data[] = $row;
            }
        } else {
            error_log('get_options.php SQL error: ' . mysqli_stmt_error($stmt));
        }
        mysqli_stmt_close($stmt);
    }
}

header('Content-Type: application/json');
echo json_encode($data);