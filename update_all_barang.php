<?php
include('koneksi.php');

updateSemuaKodeBarang($conn);

function updateSemuaKodeBarang($conn)
{
    try {
        // 1. Ambil mapping kelompok_utama (id / urutan => kode, misal 1 => '30', 2 => '31', dst.)
        $map_by_id   = [];
        $map_by_kode = [];

        $res_ku = mysqli_query($conn, "SELECT id, kode FROM kelompok_utama ORDER BY id ASC");
        if (!$res_ku) {
            throw new Exception("Gagal membaca kelompok_utama: " . mysqli_error($conn));
        }

        $urutan = 1;
        while ($row = mysqli_fetch_assoc($res_ku)) {
            $kode_bersih = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) $row['kode']));
            if ($kode_bersih === '') {
                continue;
            }
            $id_utama = (int) $row['id'];
            $map_by_id[$id_utama] = $kode_bersih;
            if (!isset($map_by_id[$urutan])) {
                $map_by_id[$urutan] = $kode_bersih;
            }
            $awalan = substr($kode_bersih, 0, 1);
            if (!isset($map_by_kode[$awalan])) {
                $map_by_kode[$awalan] = $kode_bersih;
            }
            $urutan++;
        }

        // Helper lokal untuk mengganti 1 karakter/digit paling depan
        $gantiAwalan = function ($nilai) use ($map_by_id, $map_by_kode) {
            $str = trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) $nilai));
            if ($str === '') {
                return '';
            }
            $char_awal = substr($str, 0, 1);
            $num_awal  = (int) $char_awal;

            if ($num_awal > 0 && isset($map_by_id[$num_awal])) {
                return substr_replace($str, $map_by_id[$num_awal], 0, 1);
            }
            if (isset($map_by_kode[$char_awal])) {
                return substr_replace($str, $map_by_kode[$char_awal], 0, 1);
            }
            return $str;
        };

        // 2. Ambil seluruh data barang sekaligus
        $res_barang = mysqli_query($conn, "SELECT id, kelompok_utama_id, kode_5_digit, kode_barang FROM barang ORDER BY id ASC");
        if (!$res_barang) {
            throw new Exception("Gagal membaca tabel barang: " . mysqli_error($conn));
        }

        $when_5_digit = [];
        $when_barang  = [];
        $ids          = [];

        while ($row = mysqli_fetch_assoc($res_barang)) {
            $id         = (int) $row['id'];
            $ku_id      = (int) $row['kelompok_utama_id'];
            $k5_lama    = trim((string) ($row['kode_5_digit'] ?? ''));
            $kb_lama    = trim((string) ($row['kode_barang'] ?? ''));

            // Prioritaskan kode dari kelompok_utama_id jika ada; jika tidak, ganti karakter awal string
            if ($k5_lama !== '') {
                $k5_baru = $gantiAwalan($k5_lama);
            } elseif (isset($map_by_id[$ku_id])) {
                $k5_baru = $map_by_id[$ku_id];
            } else {
                $k5_baru = '';
            }

            $kb_baru = $kb_lama !== '' ? $gantiAwalan($kb_lama) : $k5_baru;

            // Jika kode_barang lama lebih panjang dari kode_5_digit lama dan awalan berubah,
            // pastikan bagian depan kode_barang mengikuti awalan baru secara konsisten
            if ($k5_lama !== '' && $kb_lama !== '' && strpos($kb_lama, $k5_lama) === 0 && $k5_baru !== '') {
                $sisa_kb = substr($kb_lama, strlen($k5_lama));
                $kb_baru = $k5_baru . $sisa_kb;
            }

            $k5_esc = mysqli_real_escape_string($conn, $k5_baru);
            $kb_esc = mysqli_real_escape_string($conn, $kb_baru);

            $when_5_digit[] = "WHEN id = $id THEN '$k5_esc'";
            $when_barang[]  = "WHEN id = $id THEN '$kb_esc'";
            $ids[]          = $id;
        }

        if (empty($ids)) {
            echo "<b>Info:</b> Tidak ada data pada tabel <code>barang</code> untuk di-update.";
            return true;
        }

        // 3. Eksekusi bulk update dalam satu transaksi
        mysqli_begin_transaction($conn);

        $id_list = implode(', ', $ids);
        $sql_update = "UPDATE barang SET
            kode_5_digit = CASE " . implode(' ', $when_5_digit) . " ELSE kode_5_digit END,
            kode_barang  = CASE " . implode(' ', $when_barang)  . " ELSE kode_barang  END
            WHERE id IN ($id_list)";

        if (!mysqli_query($conn, $sql_update)) {
            $err = mysqli_error($conn);
            mysqli_rollback($conn);
            throw new Exception("Gagal bulk update barang: " . $err);
        }

        mysqli_commit($conn);
        echo "<b>Berhasil!</b> Sebanyak " . count($ids) . " baris pada tabel <code>barang</code> telah di-update dalam satu query.";
        return true;
    } catch (Exception $e) {
        echo "<b>Error:</b> " . $e->getMessage();
        return false;
    }
}