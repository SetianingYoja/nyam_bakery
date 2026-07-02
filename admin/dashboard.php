<?php
session_start();
require_once 'check_permission.php';
checkPermission('dashboard');

$loginSuccess = '';

if(isset($_SESSION['login_success'])){
    $loginSuccess = $_SESSION['login_success'];
    unset($_SESSION['login_success']);
}

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require_once '../includes/koneksi.php';

/** @var mysqli $conn */

/*
|--------------------------------------------------------------------------
| TOTAL DATA
|--------------------------------------------------------------------------
*/

$total_produk = mysqli_num_rows(
    mysqli_query($conn,"
    SELECT id
    FROM produk
")
);

$total_kategori = mysqli_num_rows(
    mysqli_query($conn,"
    SELECT id
    FROM kategori_produk
")
);

$total_stok_menipis = mysqli_num_rows(
    mysqli_query($conn,"
    SELECT id
    FROM produk
    WHERE jumlah_stok < 5
")
);

/*
|--------------------------------------------------------------------------
| STOK MENIPIS
|--------------------------------------------------------------------------
*/

$stokMenipis = mysqli_query($conn,"
    SELECT
        produk.*,
        kategori_produk.nama_kategori
    FROM produk
    LEFT JOIN kategori_produk
        ON produk.kategori_id = kategori_produk.id
    WHERE produk.jumlah_stok < 5
    ORDER BY produk.jumlah_stok ASC
");

/*
|--------------------------------------------------------------------------
| PRODUK TERBARU
|--------------------------------------------------------------------------
*/

$produkBaru = mysqli_query($conn,"
    SELECT
        produk.*,
        kategori_produk.nama_kategori
    FROM produk
    LEFT JOIN kategori_produk
        ON produk.kategori_id = kategori_produk.id
    ORDER BY produk.id DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Dashboard Admin</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link
rel="stylesheet"
href="../assets/css/style.css">

<style>

.dashboard-card{
    border:none;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,.05);
}

.dashboard-icon{
    font-size:45px;
    opacity:.8;
}

.produk-mini{
    display:flex;
    align-items:center;
    gap:15px;
    padding:10px 0;
    border-bottom:1px solid #eee;
}

.produk-mini img{
    width:55px;
    height:55px;
    object-fit:cover;
    border-radius:12px;
}

.stok-danger{
    color:#dc3545;
    font-weight:700;
}

.stok-warning{
    color:#fd7e14;
    font-weight:700;
}

</style>

</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="page-title mb-1">
            👋 Dashboard Admin
        </h2>

        <p class="text-muted mb-0">
   Selamat datang, <?= $_SESSION['admin']; ?>
</p>

    </div>

</div>

<div class="row">

    <!-- TOTAL PRODUK -->

    <div class="col-lg-4 mb-4">

        <div class="card dashboard-card">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted">
                        Total Produk
                    </small>

                    <h2 class="fw-bold mb-0">
                        <?= $total_produk; ?>
                    </h2>

                </div>

                <div class="dashboard-icon text-primary">
                    <i class="bi bi-box-seam"></i>
                </div>

            </div>

        </div>

    </div>

    <!-- TOTAL KATEGORI -->

    <div class="col-lg-4 mb-4">

        <div class="card dashboard-card">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted">
                        Total Kategori
                    </small>

                    <h2 class="fw-bold mb-0">
                        <?= $total_kategori; ?>
                    </h2>

                </div>

                <div class="dashboard-icon text-success">
                    <i class="bi bi-grid"></i>
                </div>

            </div>

        </div>

    </div>

    <!-- STOK MENIPIS -->

    <div class="col-lg-4 mb-4">

        <div class="card dashboard-card">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted">
                        Stok Menipis
                    </small>

                    <h2 class="fw-bold text-danger mb-0">
                        <?= $total_stok_menipis; ?>
                    </h2>

                </div>

                <div class="dashboard-icon text-danger">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>

            </div>

        </div>

    </div>

</div>

<!-- AKTIVITAS -->

<div class="card card-custom mb-4">

    <div class="card-body">

        <h5 class="mb-4">
            ⚡ Aktivitas Cepat
        </h5>

        <a
        href="tambah_produk.php"
        class="btn btn-primary me-2">

            <i class="bi bi-plus-circle"></i>
            Tambah Produk

        </a>

        <a
        href="produk.php"
        class="btn btn-warning me-2">

            <i class="bi bi-box"></i>
            Kelola Produk

        </a>

        <a
        href="kategori.php"
        class="btn btn-success">

            <i class="bi bi-grid"></i>
            Kelola Kategori

        </a>

    </div>

</div>

<div class="row">

    <!-- STOK MENIPIS -->

    <div class="col-lg-6 mb-4">

       <div class="card card-custom h-100">

    <div class="card-body">

        <h5 class="mb-4">
            ⚠ Produk Stok Menipis
        </h5>

        <?php if(mysqli_num_rows($stokMenipis) > 0): ?>

            <?php while($stok = mysqli_fetch_assoc($stokMenipis)): ?>

                <?php

                $gambar =
                "../uploads/produk/" .
                $stok['thumbnail'];

                if(
                    empty($stok['thumbnail']) ||
                    !file_exists($gambar)
                ){
                    $gambar =
                    "../assets/images/no-image.png";
                }

                ?>

                <div class="produk-mini">

                    <img
                    src="<?= $gambar; ?>"
                    style="
                        width:60px;
                        height:60px;
                        object-fit:cover;
                        border-radius:12px;
                    ">

                    <div class="flex-grow-1">

                        <strong>
                            <?= $stok['nama_produk']; ?>
                        </strong>

                        <br>

                        <small class="text-muted">
                            <?= $stok['nama_kategori']; ?>
                        </small>

                    </div>

                    <div class="text-end">

                        <?php if($stok['jumlah_stok'] == 0): ?>

                            <span class="badge bg-danger">
                                Habis
                            </span>

                        <?php else: ?>

                            <span class="badge bg-warning text-dark">
                                Stok <?= $stok['jumlah_stok']; ?>
                            </span>

                        <?php endif; ?>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="alert alert-success mb-0">
                Semua stok masih aman.
            </div>

        <?php endif; ?>

    </div>

</div> 

    </div>

    <!-- PRODUK TERBARU -->

    <div class="col-lg-6 mb-4">

        <div class="card card-custom h-100">

            <div class="card-body">

                <h5 class="mb-4">
                    🆕 Produk Terbaru
                </h5>

                <?php while($produk = mysqli_fetch_assoc($produkBaru)): ?>

                    <?php

                    $gambar =
                    "../uploads/produk/" .
                    $produk['thumbnail'];

                    if(!file_exists($gambar)){
                        $gambar =
                        "../assets/images/no-image.png";
                    }

                    ?>

                    <div class="produk-mini">

                        <img
                        src="<?= $gambar; ?>">

                        <div>

                            <strong>
                                <?= $produk['nama_produk']; ?>
                            </strong>

                            <br>

                            <small class="text-muted">
                                <?= $produk['nama_kategori']; ?>
                            </small>

                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

        </div>

    </div>

</div>

</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if($loginSuccess): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Login Berhasil',
    text: '<?= $loginSuccess ?>',
    confirmButtonColor: '#1B475D',
    timer: 1800,
    showConfirmButton: false
});
</script>
<?php endif; ?>

</body>
</html>