<?php include('header.php'); ?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <a href="tambah_barang.php" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Barang</a>
        
        <!-- Form / Tombol Filter Export Excel -->
        <form action="export_excel.php" method="GET" target="_blank" class="form-inline">
            <div class="input-group">
                <select name="kode_filter" class="form-control form-control-sm" required>
                    <option value="" disabled selected>-- Pilih 2 Digit Kode Lama --</option>
                    <option value="00">00 - Semua Data</option>
                    <option value="30">30</option>
                    <option value="31">31</option>
                    <option value="32">32</option>
                    <option value="33">33</option>
                    <option value="34">34</option>
                    <option value="35">35</option>
                    <option value="36">36</option>
                    <option value="37">37</option>
                </select>
                <div class="input-group-append">
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="fas fa-file-excel"></i> Export Excel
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
            url: 'barang_data.php',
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