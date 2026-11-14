<?php include('header.php'); ?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <a href="tambah_barang.php" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Barang</a><br><br>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Barang</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="tabelBarang" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Kode Lama</th>
                            <th>Nama Lama</th>
                            <th>Deskripsi Lama</th>
                            <th>Kode Baru</th>
                            <th>Nama Baru</th>
                            <th>Spesifikasi</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

<?php include('footer.php'); ?>

<!-- DataTables Buttons JS & Dependencies (JSZip required for Excel) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

<script>
$(document).ready(function () {
    var table = $('#tabelBarang').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: 'barang_data.php',
            type: 'POST'
        },
        order: [[0, 'asc']],
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
        dom: "<'row'<'col-md-3'l><'col-md-5'B><'col-md-4'f>>" +
             "<'row'<'col-md-12'tr>>" +
             "<'row'<'col-md-5'i><'col-md-7'p>>",
        buttons: [
            {
                extend: 'excelHtml5',
                text: '<i class="fas fa-file-excel"></i> Export Excel',
                className: 'btn btn-success btn-sm',
                exportOptions: {
                    // Hanya mengekspor kolom 0 sampai 6 (mengabaikan kolom 7 / Aksi)
                    columns: [0, 1, 2, 3, 4, 5, 6] 
                }
            }
        ],
        columns: [
            { data: 'kode_barang_lama' },
            { data: 'nama_barang_lama' },
            { data: 'deskripsi_barang_lama' },
            { data: 'kode_barang_baru', name: 'kode_barang' },
            { data: 'nama_barang_baru', name: 'nama_barang' },
            { data: 'spesifikasi', name: 'deskripsi' },
            { data: 'catatan' },
            { data: 'aksi', orderable: false, searchable: false } // Kolom ke-8 (Indeks 7)
        ]
    });
});
</script>