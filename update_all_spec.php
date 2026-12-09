<?php
include('koneksi.php');

function bulkUpdateD5DigitTables($conn)
{
    try {
        // 1. Ambil mapping kode kelompok_utama (1 => '30', 2 => '31', dst.)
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

        // Helper konversi d5 lama -> kode kelompok_utama di depan + tepat 6 karakter
        $formatD5EnamDigit = function ($raw_d5) use ($map_by_id, $map_by_kode) {
            $str = str_replace('-', '', trim(preg_replace('/[\s\x{00A0}]+/u', '', (string) $raw_d5)));
            if ($str === '') {
                return '000000';
            }

            $char_awal = substr($str, 0, 1);
            $sisa_kode = substr($str, 1);
            $num_awal  = (int) $char_awal;

            if ($num_awal > 0 && isset($map_by_id[$num_awal])) {
                $prefix_baru = $map_by_id[$num_awal];
            } elseif (isset($map_by_kode[$char_awal])) {
                $prefix_baru = $map_by_kode[$char_awal];
            } else {
                $prefix_baru = $char_awal;
            }

            $gabungan = $prefix_baru . $sisa_kode;

            // Pastikan tepat 6 karakter: pad '0' di kanan jika kurang, potong jika lebih
            if (strlen($gabungan) < 6) {
                $gabungan = str_pad($gabungan, 6, '0', STR_PAD_RIGHT);
            } elseif (strlen($gabungan) > 6) {
                $gabungan = substr($gabungan, 0, 6);
            }

            return $gabungan;
        };

        $total_tables = 0;
        $total_rows   = 0;

        // 2. Proses bulk update untuk setiap tabel digit6 s/d digit15
        for ($digit = 6; $digit <= 15; $digit++) {
            $table = "digit" . $digit;

            $res = mysqli_query($conn, "SELECT id, d5 FROM `{$table}` ORDER BY id ASC");
            if (!$res) {
                throw new Exception("Gagal membaca tabel {$table}: " . mysqli_error($conn));
            }

            $when_clauses = [];
            $ids          = [];

            while ($row = mysqli_fetch_assoc($res)) {
                $id      = (int) $row['id'];
                $d5_baru = $formatD5EnamDigit($row['d5'] ?? '');
                $d5_esc  = mysqli_real_escape_string($conn, $d5_baru);

                $when_clauses[] = "WHEN id = {$id} THEN '{$d5_esc}'";
                $ids[]          = $id;
            }

            if (empty($ids)) {
                echo "<b>Info:</b> Tabel <code>{$table}</code> kosong, dilewati.<br>";
                continue;
            }

            mysqli_begin_transaction($conn);

            $id_list = implode(', ', $ids);
            $sql_bulk = "UPDATE `{$table}` SET
                d5 = CASE " . implode(' ', $when_clauses) . " ELSE d5 END
                WHERE id IN ({$id_list})";

            if (!mysqli_query($conn, $sql_bulk)) {
                $err = mysqli_error($conn);
                mysqli_rollback($conn);
                throw new Exception("Gagal bulk update {$table}: " . $err);
            }

            mysqli_commit($conn);

            $jumlah = count($ids);
            $total_tables++;
            $total_rows += $jumlah;
            echo "<b>Berhasil!</b> Tabel <code>{$table}</code> di-update ({$jumlah} baris).<br>";
        }

        echo "<br><b>Selesai!</b> Total {$total_rows} baris di-update pada {$total_tables} tabel (<code>digit6</code>–<code>digit15</code>).";
        return true;
    } catch (Exception $e) {
        echo "<b>Error:</b> " . $e->getMessage();
        return false;
    }
}

// Pemanggilan
bulkUpdateD5DigitTables($conn);