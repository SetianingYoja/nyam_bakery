<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require_once '../includes/koneksi.php';

if(isset($_POST['simpan'])){

    $nama = mysqli_real_escape_string($conn,$_POST['nama_cabang']);
    $alamat = mysqli_real_escape_string($conn,$_POST['alamat']);
    $wa = mysqli_real_escape_string($conn,$_POST['whatsapp']);
    $jam = mysqli_real_escape_string($conn,$_POST['jam_operasional']);
    $maps = mysqli_real_escape_string($conn,$_POST['maps_link']);
    $ig = mysqli_real_escape_string($conn,$_POST['instagram']);
    $fb = mysqli_real_escape_string($conn,$_POST['facebook']);
    $tt = mysqli_real_escape_string($conn,$_POST['tiktok']);

    mysqli_query($conn,"
    INSERT INTO cabang_toko
    (
        nama_cabang,
        alamat,
        whatsapp,
        jam_operasional,
        maps_link,
        instagram,
        facebook,
        tiktok
    )
    VALUES
    (
        '$nama',
        '$alamat',
        '$wa',
        '$jam',
        '$maps',
        '$ig',
        '$fb',
        '$tt'
    )
    ");

    header("Location:cabang.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Tambah Cabang</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">

<div class="card-custom p-4">

<h2 class="page-title mb-4">
🏪 Tambah Cabang
</h2>

<form method="POST">

<div class="mb-3">

<label class="form-label">
Nama Cabang
</label>

<input
type="text"
name="nama_cabang"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">
Alamat
</label>

<textarea
name="alamat"
class="form-control"
rows="3"
required></textarea>

</div>

<div class="mb-3">

<label class="form-label">
WhatsApp
</label>

<input
type="text"
name="whatsapp"
class="form-control">

</div>

<div class="mb-3">

<label class="form-label">
Jam Operasional
</label>

<input
type="text"
name="jam_operasional"
class="form-control">

</div>

<div class="mb-3">

<label class="form-label">
Google Maps
</label>

<input
type="text"
name="maps_link"
class="form-control">

</div>

<div class="mb-3">

<label class="form-label">
Instagram
</label>

<input
type="text"
name="instagram"
class="form-control">

</div>

<div class="mb-3">

<label class="form-label">
Facebook
</label>

<input
type="text"
name="facebook"
class="form-control">

</div>

<div class="mb-4">

<label class="form-label">
TikTok
</label>

<input
type="text"
name="tiktok"
class="form-control">

</div>

<button
type="submit"
name="simpan"
class="btn btn-primary">

<i class="bi bi-check-circle"></i>
Simpan

</button>

<a
href="cabang.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</body>

</html>