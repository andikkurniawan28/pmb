<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {

    // ------------------------------------------------------------------
    // STATE
    // ------------------------------------------------------------------
    var isManualChange = false;   // true setelah user mengubah dropdown sendiri
    var isInitializing = false;   // true selama proses auto-select data edit

    // Lebar kode per level: D1-D5 = 1 digit, D6-D15 = 2 digit
    // function kodeWidth(level) {
    //     return level <= 5 ? 1 : 2;
    // }

    function kodeWidth(level) {
        if (level === 1) return 2;
        return level <= 5 ? 1 : 2;
    }

    function zeroKode(level) {
        return '0'.repeat(kodeWidth(level));
    }

    // ------------------------------------------------------------------
    // 1. NILAI TERSIMPAN DARI PHP
    // ------------------------------------------------------------------
    const savedValues = {
        d1:  "<?= $barang['kelompok_utama_id'] ?? '' ?>",
        d2:  "<?= $barang['sub_kelompok_utama_id'] ?? '' ?>",
        d3:  "<?= $barang['kategori_id'] ?? '' ?>",
        d4:  "<?= $barang['sub_kategori_id'] ?? '' ?>",
        d5:  "<?= $barang['turunan_sub_kategori_id'] ?? '' ?>",
        d6:  "<?= $barang['digit6_id'] ?? '' ?>",
        d7:  "<?= $barang['digit7_id'] ?? '' ?>",
        d8:  "<?= $barang['digit8_id'] ?? '' ?>",
        d9:  "<?= $barang['digit9_id'] ?? '' ?>",
        d10: "<?= $barang['digit10_id'] ?? '' ?>",
        d11: "<?= $barang['digit11_id'] ?? '' ?>",
        d12: "<?= $barang['digit12_id'] ?? '' ?>",
        d13: "<?= $barang['digit13_id'] ?? '' ?>",
        d14: "<?= $barang['digit14_id'] ?? '' ?>",
        d15: "<?= $barang['digit15_id'] ?? '' ?>"
    };

    // Nilai D6-D15 tersimpan lengkap (id, kode, nilai) dari edit_barang.php
    const savedDigits = <?= json_encode(!empty($savedDigits) ? $savedDigits : new stdClass(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

    // ------------------------------------------------------------------
    // HELPER
    // ------------------------------------------------------------------
    function resetSubDropdowns(fromLevel) {
        for (var i = fromLevel; i <= 15; i++) {
            $('#d' + i + '_id')
                .html('<option value="">-- Pilih D' + i + ' --</option>')
                .prop('disabled', true);
        }
    }

    function resetLabels() {
        for (var i = 6; i <= 15; i++) {
            $('#label_d' + i).html('Parameter D' + i).addClass('text-secondary').removeClass('text-primary');
        }
    }

    // Buat <option> dengan aman (tanda kutip di keterangan tidak merusak HTML)
    function makeOption(value, kode, keterangan, text, selected) {
        var $o = $('<option>')
            .val(value)
            .attr('data-kode', kode)
            .attr('data-keterangan', keterangan || '')
            .text(text);
        if (selected) $o.prop('selected', true);
        return $o;
    }

    // Pasang nilai tersimpan D6-D15 lewat id. Opsi disuntikkan kalau belum ada,
    // jadi tidak bergantung pada filter d5 di get_aturan_digit.php.
    function ensureSelected(d) {
        var s = savedDigits[d];
        if (!s || !s.id || s.id == 0) return;
        var $sel = $('#d' + d + '_id');
        if ($sel.find('option[value="' + s.id + '"]').length === 0) {
            $sel.append(makeOption(s.id, s.kode, s.nilai, s.kode + ' - ' + s.nilai));
        }
        $sel.val(s.id).prop('disabled', false);
    }

    // Hanya MEMBACA dropdown -> string kode. Tidak ada side effect.
    function buildKode() {
        var fullCode = '';
        for (var i = 1; i <= 15; i++) {
            var kode = $('#d' + i + '_id option:selected').attr('data-kode');
            fullCode += (kode !== undefined && kode !== '' && kode !== null)
                ? String(kode)
                : zeroKode(i);
        }
        return fullCode;
    }

    <?php include('partial_form_tambah_barang_js_checkAturanDigit.php'); ?>

    // ------------------------------------------------------------------
    // 2. GENERATE KODE BARANG (+ pemicu checkAturanDigit)
    // ------------------------------------------------------------------
    function generateKodeBarangOnly(onDone) {
        var fullCode = buildKode();

        // Selama inisialisasi edit, pertahankan kode dari database
        if (!isInitializing) {
            $('#kode_barang').val(fullCode);
        }

        if (isInitializing && typeof onDone !== 'function') {
            return fullCode;
        }

        if (typeof checkAturanDigit === 'function') {
            checkAturanDigit(fullCode, onDone);
        } else if (typeof onDone === 'function') {
            onDone();
        }

        return fullCode;
    }

    // ------------------------------------------------------------------
    // 3. UPDATE NAMA & DESKRIPSI (hanya saat user mengubah manual)
    // ------------------------------------------------------------------
    /*
    function updateNamaDanDeskripsi() {
        var namaBarangParts = [];
        var deskripsiParts = [];

        for (var i = 1; i <= 15; i++) {
            var ket = $('#d' + i + '_id option:selected').attr('data-keterangan');
            if (ket !== undefined && ket !== '' && ket !== null) {
                if (i <= 5) namaBarangParts.push(ket);
                else deskripsiParts.push(ket);
            }
        }

        // $('#nama_barang').val(namaBarangParts.join(' - '));
        $('#deskripsi').val(deskripsiParts.join(', '));
    }
    */

    function updateNamaDanDeskripsi() {
        var namaBarangParts = [];
        var deskripsiParts = [];

        for (var i = 1; i <= 15; i++) {
            var ket = $('#d' + i + '_id option:selected').attr('data-keterangan');
            if (ket === undefined || ket === null || ket === '') continue;

            if (i <= 5) {
                namaBarangParts.push(ket);
            } else {
                // Label dari kolom "Spesifikasi", tanpa akhiran " (D6)" dst.
                var label = $('#label_d' + i).text().replace(/\s*\(D\d+\)\s*$/, '').trim();
                deskripsiParts.push(label + ' : ' + ket);
            }
        }

        // $('#nama_barang').val(namaBarangParts.join(' - '));   // nonaktif
        $('#deskripsi').val(deskripsiParts.join('; '));
    }

    function updateKodeBarang() {
        generateKodeBarangOnly();
        if (isManualChange) {
            updateNamaDanDeskripsi();
        }
    }

    function autoFillZeroes(fromLevel) {
        for (var i = fromLevel; i <= 15; i++) {
            $('#d' + i + '_id')
                .empty()
                .append(makeOption('', zeroKode(i), '', '00', true))
                .prop('disabled', false);
        }
        updateKodeBarang();
    }

    // ------------------------------------------------------------------
    // 4. FETCH SATU LEVEL (hanya rantai D1 -> D5)
    // ------------------------------------------------------------------
    function fetchAndSetLevel(currentLevel, parentId, targetValue) {
        return new Promise(function (resolve) {
            var nextLevel = currentLevel + 1;
            var $next = $('#d' + nextLevel + '_id');

            if (nextLevel > 5) { resolve(); return; }

            if (!parentId) {
                autoFillZeroes(nextLevel);
                resolve();
                return;
            }

            $.ajax({
                url: 'get_options.php',
                type: 'POST',
                data: {
                    level: 'd' + nextLevel,
                    parent_id: parentId,
                    digit_number: nextLevel
                },
                dataType: 'json',
                success: function (data) {
                    if (data && data.length > 0) {
                        $next.empty().append($('<option>').val('').text('-- Pilih D' + nextLevel + ' --'));
                        $.each(data, function (i, item) {
                            $next.append(makeOption(
                                item.id, item.kode, item.keterangan,
                                item.kode + ' - ' + item.keterangan
                            ));
                        });
                        $next.prop('disabled', false);
                        if (targetValue) $next.val(targetValue);
                    } else if (targetValue) {
                        $next.val(targetValue);
                    } else {
                        $next.empty()
                             .append(makeOption('', zeroKode(nextLevel), '', '00', true))
                             .prop('disabled', false);
                    }

                    generateKodeBarangOnly();   // di-skip otomatis saat isInitializing
                    resolve();
                },
                error: function (xhr) {
                    console.error('Error get_options.php D' + nextLevel + ':', xhr.responseText);
                    if (targetValue) $next.val(targetValue);
                    generateKodeBarangOnly();
                    resolve();
                }
            });
        });
    }

    // ------------------------------------------------------------------
    // 5. EVENT: USER MENGUBAH DROPDOWN
    // ------------------------------------------------------------------
    $('.select-level').change(function () {
        if (isInitializing) return;

        isManualChange = true;

        var currentLevel = parseInt($(this).attr('data-level'), 10);
        var nextLevel = currentLevel + 1;
        var selectedId = $(this).val();

        if (currentLevel < 5) {
            resetSubDropdowns(nextLevel);
            updateKodeBarang();

            if (selectedId) {
                fetchAndSetLevel(currentLevel, selectedId, null);
            } else {
                autoFillZeroes(nextLevel);
            }
        } else {
            // D5 berubah -> checkAturanDigit mengisi ulang D6-D15.
            // D6-D15 berubah -> cukup update kode.
            updateKodeBarang();
        }
    });

    // ------------------------------------------------------------------
    // 6. AUTO-SELECT SAAT EDIT
    // ------------------------------------------------------------------
    async function initEditSequence() {
        console.log('Memulai Render Data Edit...', savedValues);
        isManualChange = false;

        if (!savedValues.d1) {
            console.warn('savedValues.d1 kosong/tidak terdeteksi dari PHP!');
            return;
        }

        var kodeAwal    = $('#kode_barang').val();               // kode dari database
        var kunciAturan = (kodeAwal || '').substring(0, 6);      // contoh: "49400"

        isInitializing = true;
        try {
            // TAHAP 1: D1-D5 (berjenjang, berhenti kalau ada level kosong)
            $('#d1_id').val(savedValues.d1);
            for (let i = 1; i <= 4; i++) {
                let currentVal = $('#d' + i + '_id').val();
                if (!currentVal) break;
                await fetchAndSetLevel(i, currentVal, savedValues['d' + (i + 1)]);
            }

            // TAHAP 2: D6-D15, kunci dari kode_barang tersimpan (bukan dari dropdown)
            await new Promise(function (resolve) {
                checkAturanDigit(kunciAturan, function () {
                    for (let d = 6; d <= 15; d++) {
                        ensureSelected(d);
                    }
                    resolve();
                });
            });
        } finally {
            $('#kode_barang').val(kodeAwal);   // jaga-jaga kalau ada yang menimpa
            isInitializing = false;
        }
    }

    initEditSequence();

    <?php include('partial_form_tambah_barang_js_ajaxSimpanOpsi.php'); ?>

});
</script>