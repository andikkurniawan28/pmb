<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {

    // ------------------------------------------------------------------
    // STATE & HELPER (dipakai juga oleh checkAturanDigit dan ajaxSimpanOpsi)
    // ------------------------------------------------------------------
    var isInitializing = false;   // di halaman tambah selalu false; dibaca oleh checkAturanDigit

    // Lebar kode per level: D1-D5 = 1 karakter, D6-D15 = 2 karakter
    // function kodeWidth(level) {
    //     return level <= 5 ? 1 : 2;
    // }

    // Lebar kode per level: D1 = 2 karakter, D2-D5 = 1 karakter, D6-D15 = 2 karakter
    function kodeWidth(level) {
        if (level === 1) return 2;
        return level <= 5 ? 1 : 2;
    }

    function zeroKode(level) {
        return '0'.repeat(kodeWidth(level));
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

    // 1. Reset Sub-Dropdown ketika Parent Berubah
    function resetSubDropdowns(fromLevel) {
        for (var i = fromLevel; i <= 15; i++) {
            $('#d' + i + '_id')
                .html('<option value="">-- Pilih D' + i + ' --</option>')
                .prop('disabled', true);
        }
    }

    // 2. Reset Label D6 - D15 ke Default
    function resetLabels() {
        for (var i = 6; i <= 15; i++) {
            $('#label_d' + i).html('Parameter D' + i).addClass('text-secondary').removeClass('text-primary');
        }
    }

    <?php include('partial_form_tambah_barang_js_checkAturanDigit.php'); ?>

    // ------------------------------------------------------------------
    // 3. BENTUK KODE, NAMA, DAN SPESIFIKASI DARI DROPDOWN
    // ------------------------------------------------------------------
    function updateKodeBarang() {
        var fullCode = '';
        var namaBarangParts = [];
        var deskripsiParts = [];

        for (var i = 1; i <= 15; i++) {
            var $opt = $('#d' + i + '_id option:selected');
            var kode = $opt.attr('data-kode');
            var ket  = $opt.attr('data-keterangan');

            // Kode barang: D1-D5 = 1 karakter, D6-D15 = 2 karakter
            var cleanKode = (kode !== undefined && kode !== null) ? String(kode).trim() : '';
            fullCode += cleanKode !== '' ? cleanKode : zeroKode(i);

            // Keterangan
            if (ket === undefined || ket === null || ket === '') continue;

            if (i <= 5) {
                namaBarangParts.push(ket);
            } else {
                // Label dari aturan_digit, tanpa akhiran " (D6)"
                var label = $('#label_d' + i).text().replace(/\s*\(D\d+\)\s*$/, '').trim();

                // Aturan belum ditemukan (label masih "D6" / "Parameter D6"): tulis nilainya saja
                if (/^(Parameter\s+)?D\d+$/i.test(label)) {
                    deskripsiParts.push(ket);
                } else {
                    deskripsiParts.push(label + ': ' + ket);
                }
            }
        }

        $('#kode_barang').val(fullCode);
        $('#nama_barang').val(namaBarangParts.join(' - '));
        $('#deskripsi').val(deskripsiParts.join('; '));

        checkAturanDigit(fullCode);
    }

    // ------------------------------------------------------------------
    // 4. AUTO FILL NOL jika level tidak punya turunan
    // ------------------------------------------------------------------
    function autoFillZeroes(fromLevel) {
        for (var i = fromLevel; i <= 15; i++) {
            $('#d' + i + '_id')
                .empty()
                .append(makeOption('', zeroKode(i), '', zeroKode(i), true))
                .prop('disabled', false);
        }
        updateKodeBarang();
    }

    // ------------------------------------------------------------------
    // 5. EVENT CHANGE
    //    D1 -> D5 : rantai AJAX ke get_options.php
    //    D6 -> D15: diisi oleh checkAturanDigit(), tidak ikut rantai
    // ------------------------------------------------------------------
    $('.select-level').change(function () {
        var currentLevel = parseInt($(this).attr('data-level'), 10);
        var nextLevel    = currentLevel + 1;
        var selectedId   = $(this).val();

        // D6-D15 berubah: cukup perbarui kode, nama, dan spesifikasi
        if (currentLevel >= 6) {
            updateKodeBarang();
            return;
        }

        // D1-D5 berubah: kosongkan level di bawahnya, lalu bentuk ulang kode.
        // (Kalau D5 berubah, updateKodeBarang memicu checkAturanDigit untuk D6-D15.)
        resetSubDropdowns(nextLevel);
        updateKodeBarang();

        // Rantai AJAX hanya untuk D1 -> D5
        if (currentLevel < 5 && selectedId) {
            $.ajax({
                url: 'get_options.php',
                type: 'POST',
                data: {
                    level: 'd' + nextLevel,
                    parent_id: selectedId,
                    digit_number: nextLevel
                },
                dataType: 'json',
                success: function (data) {
                    var $next = $('#d' + nextLevel + '_id');

                    if (data && data.length > 0) {
                        $next.empty().append($('<option>').val('').text('-- Pilih D' + nextLevel + ' --'));
                        $.each(data, function (i, item) {
                            $next.append(makeOption(
                                item.id, item.kode, item.keterangan,
                                item.kode + ' - ' + item.keterangan
                            ));
                        });
                        $next.prop('disabled', false);
                    } else {
                        autoFillZeroes(nextLevel);
                    }
                },
                error: function (xhr) {
                    console.error('Error get_options.php D' + nextLevel + ':', xhr.responseText);
                }
            });
        }
    });

    <?php include('partial_form_tambah_barang_js_ajaxSimpanOpsi.php'); ?>

});
</script>