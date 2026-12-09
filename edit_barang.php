<?php 
include('header.php');

// 1. Validasi Parameter ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID Barang tidak ditemukan!'); window.location='barang.php';</script>";
    exit();
}

$id_barang = mysqli_real_escape_string($conn, $_GET['id']);

// 2. Query Record Barang yang Akan Diedit
$query_barang  = "SELECT * FROM barang WHERE id = '$id_barang' LIMIT 1";
$result_barang = mysqli_query($conn, $query_barang);

if (!$result_barang || mysqli_num_rows($result_barang) == 0) {
    echo "<script>alert('Data barang tidak ditemukan!'); window.location='barang.php';</script>";
    exit();
}

$barang = mysqli_fetch_assoc($result_barang);

// 3. Query Pendukung Utama (D1)
$query_d1  = "SELECT * FROM kelompok_utama ORDER BY kode ASC";
$result_d1 = mysqli_query($conn, $query_d1);

// 4. Kunci aturan = 5 digit pertama dari kode_barang yang TERSIMPAN
//    (bukan dirakit dari dropdown, supaya tidak meleset kalau D3-D5 kosong)
$kunci_aturan = substr(trim($barang['kode_barang'] ?? ''), 0, 6); // Ambil 6 karakter pertama (D1-D5)
$clean_kode   = mysqli_real_escape_string($conn, str_replace('.', '', $kunci_aturan));

// 5. Aturan digit (logika sama dengan detail_barang.php, dengan ORDER BY)
$aturan = null;
if ($clean_kode !== '') {
    $query_aturan = "SELECT * FROM aturan_digit
                     WHERE REPLACE(kode_kategori, '.', '') = '$clean_kode'
                        OR REPLACE(kode_kategori, '.', '') LIKE '{$clean_kode}%'
                        OR '$clean_kode' LIKE CONCAT(REPLACE(kode_kategori, '.', ''), '%')
                     ORDER BY (REPLACE(kode_kategori, '.', '') = '$clean_kode') DESC,
                              CHAR_LENGTH(kode_kategori) DESC
                     LIMIT 1";
    $res_aturan = mysqli_query($conn, $query_aturan);
    if ($res_aturan && mysqli_num_rows($res_aturan) > 0) {
        $aturan = mysqli_fetch_assoc($res_aturan);
    }
}

// 6. Nilai D6-D15 yang tersimpan, diambil lewat id (bukan lewat filter d5)
$savedDigits = [];
for ($i = 6; $i <= 15; $i++) {
    $did = (int)($barang["digit{$i}_id"] ?? 0);
    if ($did > 0) {
        $r = mysqli_query($conn, "SELECT id, kode, nilai FROM digit{$i} WHERE id = $did LIMIT 1");
        if ($r && ($row = mysqli_fetch_assoc($r))) {
            $savedDigits[$i] = $row;
        }
    }
}
?>

<div class="container-fluid mb-4">
    <form action="update_barang.php" method="POST">
        <input type="hidden" name="id" value="<?= htmlspecialchars($barang['id']); ?>">

        <!-- HEADER & NAVIGASI -->
        <div class="d-sm-flex align-items-center justify-content-between mb-3">
            <h1 class="h4 mb-0 text-gray-800 font-weight-bold">
                <i class="fas fa-edit mr-2 text-warning"></i>Edit Barang
            </h1>
            <div>
                <button type="submit" name="update" class="btn btn-sm btn-primary shadow-sm px-3 mr-1">
                    <i class="fas fa-save mr-1"></i> Update Barang
                </button>
                <a href="detail_barang.php?id=<?= htmlspecialchars($barang['id']); ?>" class="btn btn-sm btn-secondary shadow-sm px-3">
                    <i class="fas fa-arrow-left mr-1"></i> Batal
                </a>
            </div>
        </div>

        <div class="row">

            <!-- ================= KOLOM KIRI ================= -->
            <div class="col-lg-7">

                <!-- Informasi Utama Barang -->
                <div class="card shadow-sm mb-4 border-left-primary">
                    <div class="card-header py-3 bg-white">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-info-circle mr-1"></i> Informasi Utama Barang
                        </h6>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td width="35%" class="text-muted font-weight-bold align-middle">Kode Barang (15 Digit)</td>
                                <td width="3%" class="align-middle">:</td>
                                <td>
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-primary text-white font-weight-bold"><i class="fas fa-barcode"></i></span>
                                        </div>
                                        <input type="text" class="form-control form-control-sm font-weight-bold text-success bg-light"
                                            style="font-size: 1.1rem; letter-spacing: 3px;"
                                            name="kode_barang" id="kode_barang"
                                            value="<?= htmlspecialchars($barang['kode_barang'] ?? ''); ?>" readonly required>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted font-weight-bold align-middle">Satuan</td>
                                <td class="align-middle">:</td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" name="satuan" id="satuan"
                                        value="<?= htmlspecialchars($barang['satuan'] ?? ''); ?>">
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted font-weight-bold">Nama Barang <small>(D1 - D5)</small></td>
                                <td>:</td>
                                <td>
                                    <textarea name="nama_barang" id="nama_barang" class="form-control form-control-sm" rows="2" required><?= htmlspecialchars($barang['nama_barang'] ?? ''); ?></textarea>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted font-weight-bold">Spesifikasi <small>(D6 - D15)</small></td>
                                <td>:</td>
                                <td>
                                    <textarea name="deskripsi" id="deskripsi" class="form-control form-control-sm" rows="2" required><?= htmlspecialchars($barang['deskripsi'] ?? ''); ?></textarea>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted font-weight-bold">Catatan</td>
                                <td>:</td>
                                <td>
                                    <textarea name="catatan" id="catatan" class="form-control form-control-sm" rows="2"><?= htmlspecialchars($barang['catatan'] ?? ''); ?></textarea>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Parameter Spesifikasi (D6 - D15) -->
                <div class="card shadow-sm mb-4 border-left-info">
                    <div class="card-header py-3 bg-white">
                        <h6 class="m-0 font-weight-bold text-info">
                            <i class="fas fa-sliders-h mr-1"></i> Parameter Spesifikasi (D6 - D15)
                        </h6>
                    </div>

                    <!-- Alert Status Aturan (dipakai oleh checkAturanDigit) -->
                    <div id="info_aturan_container" class="alert d-none py-1 px-2 m-2 small" role="alert">
                        <div class="d-flex align-items-center">
                            <span id="badge_status_aturan" class="badge mr-2 px-2 py-1" style="font-size: 0.75rem;"></span>
                            <strong id="title_status_aturan"></strong>
                        </div>
                        <div id="info_aturan_content" class="mt-1 pl-1 small"></div>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped table-sm mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="7%" class="text-center">Digit</th>
                                        <th width="28%">Spesifikasi</th>
                                        <th width="35%">Nilai Spesifikasi</th>
                                        <th width="30%">Tambah Opsi Baru</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php for ($i = 6; $i <= 15; $i++):
                                        $param = $aturan["param_d{$i}"] ?? '';
                                        $aktif = trim($param) !== '';
                                        $cur   = $savedDigits[$i] ?? null;
                                        // Select dibuka kalau ada aturan ATAU ada nilai tersimpan,
                                        // supaya nilai lama tetap ikut terkirim saat submit
                                        $buka  = $aktif || $cur !== null;
                                    ?>
                                        <tr>
                                            <td class="text-center align-middle"><?= $i; ?></td>
                                            <td class="align-middle">
                                                <label for="d<?= $i; ?>_id" id="label_d<?= $i; ?>"
                                                       class="small font-weight-bold <?= $aktif ? 'text-primary' : 'text-secondary'; ?> mb-0">
                                                    <?= $aktif ? htmlspecialchars($param) . ' (D' . $i . ')' : 'Parameter D' . $i; ?>
                                                </label>
                                            </td>
                                            <td class="align-middle">
                                                <select class="form-control form-control-sm select-level" data-level="<?= $i; ?>"
                                                        id="d<?= $i; ?>_id" name="d<?= $i; ?>_id" <?= $buka ? '' : 'disabled'; ?>>
                                                    <option value="0" data-kode="0" data-keterangan="">-- D<?= $i; ?> --</option>
                                                    <?php if ($cur !== null): ?>
                                                        <option value="<?= (int)$cur['id']; ?>"
                                                                data-kode="<?= htmlspecialchars($cur['kode'], ENT_QUOTES); ?>"
                                                                data-keterangan="<?= htmlspecialchars($cur['nilai'] ?? '', ENT_QUOTES); ?>" selected>
                                                            <?= htmlspecialchars($cur['kode'] . ' - ' . ($cur['nilai'] ?? '')); ?>
                                                        </option>
                                                    <?php endif; ?>
                                                </select>
                                            </td>
                                            <td class="align-middle">
                                                <div class="input-group input-group-sm">
                                                    <input type="text" class="form-control form-control-sm" id="input_new_d<?= $i; ?>" placeholder="+ Nilai">
                                                    <div class="input-group-append">
                                                        <button type="button" class="btn btn-outline-success btn-sm px-2 btn-add-digit" data-digit="<?= $i; ?>" title="Tambah Opsi Baru D<?= $i; ?>">
                                                            <i class="fas fa-plus"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endfor; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

            <!-- ================= KOLOM KANAN ================= -->
            <div class="col-lg-5">

                <!-- Hierarki Klasifikasi (D1 - D5) -->
                <div class="card shadow-sm mb-4 border-left-success">
                    <div class="card-header py-3 bg-white">
                        <h6 class="m-0 font-weight-bold text-success">
                            <i class="fas fa-sitemap mr-1"></i> Hierarki Klasifikasi (D1 - D5)
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            <!-- D1 -->
                            <li class="list-group-item">
                                <label for="d1_id" class="small text-muted font-weight-bold d-block mb-1">D1: Kelompok Utama <span class="text-danger">*</span></label>
                                <select class="form-control form-control-sm select-level" data-level="1" name="kelompok_utama_id" id="d1_id" required>
                                    <option value="">-- Pilih D1 --</option>
                                    <?php while ($d1 = mysqli_fetch_assoc($result_d1)) : ?>
                                        <option value="<?= $d1['id']; ?>" data-kode="<?= htmlspecialchars($d1['kode'], ENT_QUOTES); ?>" data-keterangan="<?= htmlspecialchars($d1['keterangan'] ?? '', ENT_QUOTES); ?>">
                                            <?= $d1['kode']; ?> - <?= htmlspecialchars($d1['keterangan'] ?? 'Kelompok Utama'); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </li>

                            <!-- D2 -->
                            <li class="list-group-item">
                                <label for="d2_id" class="small text-muted font-weight-bold d-block mb-1">D2: Sub Kelompok</label>
                                <select class="form-control form-control-sm select-level" data-level="2" name="sub_kelompok_utama_id" id="d2_id" disabled>
                                    <option value="">-- Pilih D2 --</option>
                                </select>
                            </li>

                            <!-- D3 -->
                            <li class="list-group-item">
                                <label for="d3_id" class="small text-muted font-weight-bold d-block mb-1">D3: Kategori</label>
                                <select class="form-control form-control-sm select-level" data-level="3" name="kategori_id" id="d3_id" disabled>
                                    <option value="">-- Pilih D3 --</option>
                                </select>
                            </li>

                            <!-- D4 -->
                            <li class="list-group-item">
                                <label for="d4_id" class="small text-muted font-weight-bold d-block mb-1">D4: Sub Kategori</label>
                                <select class="form-control form-control-sm select-level" data-level="4" name="sub_kategori_id" id="d4_id" disabled>
                                    <option value="">-- Pilih D4 --</option>
                                </select>
                            </li>

                            <!-- D5 -->
                            <li class="list-group-item">
                                <label for="d5_id" class="small text-muted font-weight-bold d-block mb-1">D5: Turunan Sub Kategori</label>
                                <select class="form-control form-control-sm select-level" data-level="5" name="turunan_sub_kategori_id" id="d5_id" disabled>
                                    <option value="">-- Pilih D5 --</option>
                                </select>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Metadata Sistem -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header py-3 bg-white">
                        <h6 class="m-0 font-weight-bold text-dark">
                            <i class="fas fa-clock mr-1"></i> Metadata Sistem
                        </h6>
                    </div>
                    <div class="card-body">
                        <small class="text-muted d-block mb-1">
                            <strong>Dibuat Pada:</strong> <?= !empty($barang['created_at']) ? date('d F Y - H:i:s', strtotime($barang['created_at'])) : '-'; ?>
                        </small>
                        <small class="text-muted d-block">
                            <strong>Terakhir Diperbarui:</strong> <?= !empty($barang['updated_at']) ? date('d F Y - H:i:s', strtotime($barang['updated_at'])) : '-'; ?>
                        </small>
                    </div>
                </div>

                <!-- Tombol Aksi Bawah -->
                <div class="mb-4">
                    <button type="submit" name="update" class="btn btn-primary px-3 mr-1">
                        <i class="fas fa-save mr-1"></i> Update Barang
                    </button>
                    <a href="barang_test.php" class="btn btn-secondary px-3">Batal</a>
                </div>

            </div>
        </div>
    </form>
</div>

<!-- Script Auto Load Sequence Edit -->
<?php include('partial_form_edit_barang_js.php'); ?>

<?php include('footer.php'); ?>