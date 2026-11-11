<?php

// --- DIGIT 6 - 15 ---
        $candidateKeys = [];$acc = '';
        for ($k = 0; $k < 5; $k++) {
            if (!isset($lvl[$k])) break;
            $acc .=$lvl[$k];$candidateKeys[] = $norm($acc);
        }

        for ($len = 5; $len >= 1; $len--) {$candidateKeys[] = substr($cleanKode, 0,$len);
        }

        if ($kode5DigitPlain !== '') {$candidateKeys[] = $norm($kode5DigitPlain);
        }

        $candidateKeys = array_values(array_unique(array_filter($candidateKeys, function ($v) {
            return $v !== '';
        })));

        $digitIds = [];
        
        // [PERBAIKAN UTAMA] Gunakan $kode5DigitPlain sebagai kunci utama cache yang konsisten$primaryKey = $norm($kode5DigitPlain); 

        for ($i = 6; $i <= 15; $i++) {
            $digitIds[$i] = "NULL";

            $arrayIdxKode  = 6 + (($i - 6) * 2);
            $arrayIdxNilai =$arrayIdxKode + 1;

            $valKode  = trim((string)($row[$arrayIdxKode] ?? ''));$valNilai = trim((string)($row[$arrayIdxNilai] ?? ''));

            if ($valKode === '' ||$valKode === '00') {
                continue;
            }

            $normKode  =$norm($valKode);$foundId   = null;

            // 1. Cari di map memori menggunakan candidateKeys (untuk fleksibilitas pencarian)
            foreach ($candidateKeys as$key) {
                if (isset($mapDigit[$i][$key][$normKode])) {$foundId = (int)$mapDigit[$i][$key][$normKode];
                    $statMatch[$i]++;
                    break;
                }
            }

            // 2. Jika tidak ketemu, lakukan Auto-Insert dengan d5 = $kode5DigitPlain (misal: "11135")
            if ($foundId === null &&$kode5DigitPlain !== '') {
                $tableName = "digit{$i}";
                $escD5     = mysqli_real_escape_string($conn,$kode5DigitPlain);
                $escKode   = mysqli_real_escape_string($conn, $valKode);$escNilai  = mysqli_real_escape_string($conn,$valNilai);

                $queryInsertDigit = "INSERT INTO `{$tableName}` (d5, kode, nilai) VALUES ('{$escD5}', '{$escKode}', '{$escNilai}')";
                
                if (mysqli_query($conn,$queryInsertDigit)) {
                    $foundId = mysqli_insert_id($conn);
                    
                    // [PERBAIKAN UTAMA] Simpan ke cache mapDigit menggunakan $primaryKey ($kode5DigitPlain) 
                    // agar sinkron dengan pencarian berikutnya
                    $mapDigit[$i][$primaryKey][$normKode] =$foundId;
                    $statMatch[$i]++;
                }
            }

            if ($foundId !== null) {$digitIds[$i] =$foundId;
            } else if ($i === 6 && count($failSample) < 5) {$failSample[] = "kode='{$rawKodeBarang}' | kodePart digit6='{$valKode}'";
            }
        }
