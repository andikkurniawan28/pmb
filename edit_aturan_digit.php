
<?php
include('header.php');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    echo "<script>
        alert('ID aturan digit tidak valid.');
        window.location.href = 'aturan_digit.php';
    </script>";
    exit;
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM aturan_digit WHERE id = ? LIMIT 1"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$data) {
    echo "<script>
        alert('Data aturan digit tidak ditemukan.');
        window.location.href = 'aturan_digit.php';
    </script>";
    exit;
}

function e($value) {
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Edit Label Spesifikasi</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Edit Label Spesifikasi D6–D15
            </h6>
        </div>

        <div class="card-body">

            <form action="update_aturan_digit.php" method="POST">

                <input
                    type="hidden"
                    name="id"
                    value="<?= (int)$data['id']; ?>"
                >

                <div class="form-group">
                    <label for="kode_kategori" class="font-weight-bold">
                        Kode Kategori
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="kode_kategori"
                        name="kode_kategori"
                        value="<?= e($data['kode_kategori']); ?>"
                        minlength="1"
                        maxlength="5"
                        pattern="[A-Za-z0-9]{1,5}"
                        required
                        autocomplete="off"
                    >
                </div>

                <hr>

                <h6 class="font-weight-bold text-secondary mb-3">
                    Label Parameter Digit (D6–D15)
                </h6>

                <div class="form-row">
                    <?php for ($i = 6; $i <= 15; $i++): ?>
                        <div class="form-group col-md-6">
                            <label for="param_d<?= $i; ?>">
                                D<?= $i; ?>
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="param_d<?= $i; ?>"
                                name="param_d<?= $i; ?>"
                                value="<?= e($data['param_d' . $i]); ?>"
                                maxlength="255"
                                autocomplete="off"
                            >
                        </div>
                    <?php endfor; ?>
                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <a href="aturan_digit.php"
                       class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Kembali
                    </a>

                    <button type="submit"
                            name="submit"
                            class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i>
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<?php include('footer.php'); ?>
