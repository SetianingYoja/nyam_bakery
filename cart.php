<?php
include 'includes/koneksi.php';
include 'includes/header.php';

if(isset($_GET['id'])){

    $id = (int)$_GET['id'];
    $qty = isset($_GET['qty']) ? (int)$_GET['qty'] : 1;

    if($qty < 1){
        $qty = 1;
    }

    if(isset($_SESSION['cart'][$id])){

        $_SESSION['cart'][$id] += $qty;

    }else{

        $_SESSION['cart'][$id] = $qty;
    }
}
?>

<div class="container py-5">

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="section-title mb-0">
        🛒 Keranjang Belanja
    </h2>

    <a href="shop.php" class="btn btn-outline-secondary rounded-pill">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>

</div>

<?php if(empty($_SESSION['cart'])): ?>

<div class="card p-5 text-center shadow rounded-4">

    <h3>Keranjang masih kosong</h3>

    <a href="shop.php" class="btn btn-primary mt-3">
        Belanja Sekarang
    </a>

</div>

<?php else: ?>

<?php
$total = 0;
?>

<?php foreach($_SESSION['cart'] as $id => $qty): ?>

<?php

$query = mysqli_query($conn,"
    SELECT *
    FROM produk
    WHERE id='$id'
");

$produk = mysqli_fetch_assoc($query);

$subtotal = $produk['harga'] * $qty;

$total += $subtotal;

$gambar = "uploads/produk/".$produk['thumbnail'];

if(!file_exists($gambar)){
    $gambar = "uploads/produk/no-image.jpg";
}
?>

<div class="card shadow rounded-4 p-3 mb-3">

    <div class="row align-items-center">

        <div class="col-md-2">

            <img src="<?= $gambar; ?>"
                 class="img-fluid rounded">

        </div>

        <div class="col-md-4">

            <h5>
                <?= $produk['nama_produk']; ?>
            </h5>

            Rp <?= number_format($produk['harga'],0,',','.'); ?>

        </div>

        <div class="col-md-2">

            <?= $qty; ?> pcs

        </div>

        <div class="col-md-3 fw-bold">

            Rp <?= number_format($subtotal,0,',','.'); ?>

        </div>

        <div class="col-md-1">

            <a href="hapus_cart.php?id=<?= $id; ?>"
               class="btn btn-danger btn-sm">

                ×

            </a>

        </div>

    </div>

</div>

<?php endforeach; ?>

<div class="card p-4 shadow rounded-4">

    <h3 class="mb-3">
        Total :
        Rp <?= number_format($total,0,',','.'); ?>
    </h3>

    <div class="mt-3 d-flex gap-2">

        <a href="shop.php"
           class="btn btn-outline-secondary">

            Lanjut Belanja

        </a>

        <a href="chekout.php"
           class="btn btn-success">

            <i class="bi bi-whatsapp"></i>
            Pesan via WhatsApp

        </a>

    </div>

</div>

<?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>