<?php include('header.php'); ?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <a href="tambah_barang.php" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Barang</a>

        <!-- Filter Kode Lama (4 karakter) untuk Export Excel & Cetak -->
        <form action="export_excel.php" method="GET" target="_blank" class="form-inline">
            <div class="input-group">
                <input type="text" name="kode_filter" class="form-control form-control-sm"
                       maxlength="4" autocomplete="off" style="max-width: 190px;"
                       placeholder="Kode Lama (4 digit)" title="Kosongkan untuk semua data">
                <div class="input-group-append">
                    <!-- Tombol 1: Export Excel (memakai action form) -->
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="fas fa-file-excel"></i> Export Excel
                    </button>
                    <!-- Tombol 2: Cetak (action berbeda, form yang sama) -->
                    <button type="submit" formaction="cetak_barang.php" class="btn btn-info btn-sm">
                        <i class="fas fa-print"></i> Cetak
                    </button>
                </div>
            </div>
        </form>
    </div>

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

<script>
$(document).ready(function () {
    var table = $('#tabelBarang').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: 'barang_data_test.php',
            type: 'POST'
        },
        order: [[0, 'asc']],
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
        columns: [
            { data: 'kode_barang_lama' },
            { data: 'nama_barang_lama' },
            { data: 'deskripsi_barang_lama' },
            { data: 'kode_barang_baru', name: 'kode_barang' },
            { data: 'nama_barang_baru', name: 'nama_barang' },
            { data: 'spesifikasi', name: 'deskripsi' },
            { data: 'catatan' },
            { data: 'aksi', orderable: false, searchable: false }
        ]
    });
});
</script>