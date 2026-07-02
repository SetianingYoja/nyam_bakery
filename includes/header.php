<?php

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

require_once __DIR__.'/koneksi.php';
require_once __DIR__.'/cabang_session.php';

$jumlahCart = 0;

if(isset($_SESSION['cart'])){
    $jumlahCart = count($_SESSION['cart']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>NyamBakery</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/customer-v2.css">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-customer sticky-top">

<div class="container">

    <a class="navbar-brand" href="index.php">
        🍞 NyamBakery
    </a>

    <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav">

        <span class="navbar-toggler-icon"></span>

    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

        <ul class="navbar-nav mx-auto">

            <li class="nav-item">
                <a class="nav-link" href="index.php">
                    Beranda
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="shop.php">
                    Produk
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="promo.php">
                    Promo
                </a>
            </li>

        <li class="nav-item">
    <a class="nav-link" href="tentang.php">
        Tentang
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="kontak.php">
        Kontak
    </a>
</li>

        <div class="d-flex align-items-center gap-3">

            <form action="ganti_cabang.php" method="GET">

                <select
                    name="id"
                    class="form-select form-select-sm"
                    onchange="this.form.submit()">

                    <?php while($cb = mysqli_fetch_assoc($queryCabang)): ?>

                        <option
                            value="<?= $cb['id']; ?>"
                            <?= $_SESSION['cabang_id'] == $cb['id']
                                ? 'selected'
                                : ''; ?>>

                            <?= $cb['nama_cabang']; ?>

                        </option>

                    <?php endwhile; ?>

                </select>

            </form>

            <button
                id="themeToggle"
                class="icon-btn">

                <i class="bi bi-moon"></i>

            </button>

            <a
                href="cart.php"
                class="icon-btn position-relative">

                <i class="bi bi-cart3"></i>

                <?php if($jumlahCart > 0): ?>

                    <span class="
                        position-absolute
                        top-0
                        start-100
                        translate-middle
                        badge
                        rounded-pill
                        bg-danger">

                        <?= $jumlahCart; ?>

                    </span>

                <?php endif; ?>

            </a>

            <?php if(isset($_SESSION['admin'])): ?>

                <a href="admin/dashboard.php"
                   class="btn btn-success btn-sm">

                    Dashboard

                </a>

            <?php else: ?>

                <a href="login.php"
                   class="btn-login">

                    Login

                </a>

            <?php endif; ?>

        </div>

    </div>

</div>

</nav>