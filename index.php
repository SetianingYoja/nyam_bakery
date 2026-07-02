<?php
include 'includes/header.php';
include 'includes/koneksi.php';

$unggulan = mysqli_query($conn,"
SELECT *
FROM produk
WHERE best_seller = 1
AND diarsipkan = 0
ORDER BY total_terjual DESC
LIMIT 10
");

$terbaru = mysqli_query($conn,"
SELECT *
FROM produk
WHERE produk_baru = 1
AND diarsipkan = 0
ORDER BY created_at DESC
LIMIT 6
");

$produkPromo = mysqli_query($conn,"
SELECT *
FROM produk
WHERE diskon > 0
AND diarsipkan = 0
ORDER BY diskon DESC
LIMIT 8
");

$promo = mysqli_query($conn,"
SELECT *
FROM promo
WHERE aktif = 1
AND status = 'Aktif'
AND tampil_katalog = 1
AND (
    tanggal_mulai IS NULL
    OR tanggal_mulai <= CURDATE()
)
AND (
    tanggal_selesai IS NULL
    OR tanggal_selesai >= CURDATE()
)
ORDER BY urutan ASC, id DESC
");

$queryCabangFooter = mysqli_query($conn,"
SELECT *
FROM cabang_toko
ORDER BY nama_cabang
");
$cabangAktif = null;

if(isset($_SESSION['cabang_id'])){

    $result = mysqli_query($conn,"
    SELECT *
    FROM cabang_toko
    WHERE id='".$_SESSION['cabang_id']."'
    LIMIT 1
    ");

    $cabangAktif = mysqli_fetch_assoc($result);

}

$queryUlasan = mysqli_query($conn,"
SELECT *
FROM review_produk
ORDER BY created_at DESC
");

$ratingData = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT
        AVG(rating) AS rata,
        COUNT(*) AS total
    FROM review_produk
"));

$rataRating = $ratingData['rata']
    ? round($ratingData['rata'],1)
    : 0;

$totalUlasan = $ratingData['total'];

?>

<!-- HERO -->

<section class="container my-5">

<div class="hero-section">

    <div class="hero-content text-center">

        <span class="hero-badge">
            ✨ Premium Bakery Sejak 2025
        </span>

        <h1 class="hero-title">
            Freshly Baked Every Day 🥐
        </h1>

        <p class="hero-subtitle">
            Nikmati cookies, cake, dan pastry premium yang dibuat setiap hari menggunakan bahan berkualitas dan dipanggang dengan penuh cinta.
        </p>
    </div>

    <div class="row justify-content-center mt-5">

        <div class="col-lg-8">

            <form action="shop.php" method="GET">

                <div class="input-group">

                    <input
                    type="text"
                    name="cari"
                    class="form-control"
                    placeholder="Cari produk favoritmu...">

                    <button class="btn btn-primary">
                        Cari
                    </button>

                </div>

            </form>

        </div>

    </div>

    <div class="text-center mt-4">

        <a href="shop.php" class="category-pill">
            Semua
        </a>

        <a href="shop.php?kategori=1" class="category-pill">
            Cookies
        </a>

        <a href="shop.php?kategori=2" class="category-pill">
            Cake
        </a>

        <a href="shop.php?kategori=3" class="category-pill">
            Pastry
        </a>

    </div>

    <div class="d-flex flex-wrap justify-content-center gap-3 mt-5">

        <div class="feature-badge">
            ⭐ Bahan Berkualitas
        </div>

        <div class="feature-badge">
            💰 Harga Terjangkau
        </div>

        <div class="feature-badge">
            🚚 Pengiriman Cepat
        </div>

    </div>

</div>

</section>
<?php if(mysqli_num_rows($produkPromo)>0): ?>

<section class="container my-5">

<h2 class="section-title">
🔥 Sedang Promo
</h2>

<div class="product-slider">

<?php while($p = mysqli_fetch_assoc($produkPromo)): ?>

<?php

$gambar = "uploads/produk/".$p['thumbnail'];

if(
    empty($p['thumbnail']) ||
    !file_exists($gambar)
){
    $gambar = "uploads/produk/no-image.jpg";
}

$hargaPromo = $p['harga'] - ($p['harga'] * $p['diskon'] / 100);

?>

<div class="product-card">

    <img
        src="<?= $gambar; ?>"
        alt="<?= $p['nama_produk']; ?>">

    <div class="product-body">

        <span class="badge bg-danger mb-2">
            <?= $p['diskon']; ?>% OFF
        </span>

        <h5>
            <?= $p['nama_produk']; ?>
        </h5>

        <div class="text-decoration-line-through text-muted">
            Rp <?= number_format($p['harga'],0,',','.'); ?>
        </div>

        <div class="price text-danger">
            Rp <?= number_format($hargaPromo,0,',','.'); ?>
        </div>

        <a
            href="detail_produk.php?id=<?= $p['id']; ?>"
            class="btn btn-detail">

            Detail Produk

        </a>

    </div>

</div>

<?php endwhile; ?>

</div>

</section>

<?php endif; ?>

<?php if(mysqli_num_rows($promo) > 0): ?>

<section class="container my-5">
<h2 class="section-title mb-4">
    🎉 Promo Spesial
</h2>

<div class="promo-slider">

    <?php while($pr = mysqli_fetch_assoc($promo)): ?>

        <?php
        $banner = "uploads/promo/".$pr['gambar'];

        if(
            empty($pr['gambar']) ||
            !file_exists($banner)
        ){
            $banner = "uploads/promo/no-banner.jpg";
        }
        ?>

        <div class="promo-card">

            <img
            src="<?= $banner; ?>"
            alt="<?= $pr['judul']; ?>">

        </div>

    <?php endwhile; ?>

</div>
</section>

<?php endif; ?>

<!-- PRODUK UNGGULAN -->

<section class="container my-5">
<div class="d-flex justify-content-between mb-4">

    <h2 class="section-title">
        ⭐ Produk Unggulan
    </h2>

    <a href="shop.php">
        Lihat Semua →
    </a>

</div>

<div class="product-slider">

    <?php while($p = mysqli_fetch_assoc($unggulan)): ?>

        <?php

        $gambar =
        "uploads/produk/".$p['thumbnail'];

        if(
            empty($p['thumbnail']) ||
            !file_exists($gambar)
        ){
            $gambar =
            "uploads/produk/no-image.jpg";
        }

        ?>

        <a href="detail_produk.php?id=<?= $p['id']; ?>"
   class="product-card-link">

<div class="product-card">

    <img src="<?= $gambar ?>">

    <div class="product-body">

        <h5><?= $p['nama_produk']; ?></h5>

        <div class="price">
            Rp <?= number_format($p['harga'],0,',','.'); ?>
        </div>

        <span class="btn btn-detail">
            Detail Produk
        </span>

    </div>

</div>

</a>

    <?php endwhile; ?>

</div>

</section>

<!-- PRODUK TERBARU -->

<section class="container my-5">
<h2 class="section-title mb-4">
    🆕 Baru Ditambahkan
</h2>

<div class="product-slider">

    <?php while($p = mysqli_fetch_assoc($terbaru)): ?>

        <?php

        $gambar =
        "uploads/produk/".$p['thumbnail'];

        if(
            empty($p['thumbnail']) ||
            !file_exists($gambar)
        ){
            $gambar =
            "uploads/produk/no-image.jpg";
        }

        ?>

        <div class="product-card">

            <img
            src="<?= $gambar; ?>"
            alt="<?= $p['nama_produk']; ?>">

            <div class="product-body">
                <span class="product-badge">
                    Premium
                </span>

                <h5>
                    <?= $p['nama_produk']; ?>
                </h5>

                <div class="price">
                    Rp <?= number_format($p['harga'],0,',','.'); ?>
                </div>

                <a
                href="detail_produk.php?id=<?= $p['id']; ?>"
                class="btn btn-detail">

                    Detail Produk

                </a>

            </div>

        </div>

    <?php endwhile; ?>

</div>

</section>
<section class="container my-5">

<div class="review-cabang-section">

    <!-- ULASAN -->
    <div class="review-panel">

        <h3 class="mb-4">
            ⭐ Apa Kata Mereka
        </h3>

        <div class="review-summary">

            <div class="review-rating">
                <?= $rataRating; ?>
            </div>

            <div class="text-warning fs-4 mb-2">
                ⭐⭐⭐⭐⭐
            </div>

            <small>
                dari <?= $totalUlasan; ?> ulasan
            </small>

            <br><br>

            <a href="tambah_ulasan.php"
               class="btn btn-warning w-100">

                ✍ Tambahkan Ulasan

            </a>

        </div>

        <?php while($review = mysqli_fetch_assoc($queryUlasan)): ?>

        <div class="review-item">

            <h5>
                <?= $review['nama']; ?>
            </h5>

            <div class="text-warning mb-2">
                <?= str_repeat('⭐',$review['rating']); ?>
            </div>

            <p class="mb-0">
                <?= $review['komentar']; ?>
            </p>

        </div>

        <?php endwhile; ?>

    </div>

    <!-- CABANG -->
    <div class="cabang-panel">

<?php if($cabangAktif): ?>

    <h2 class="mb-3">
        <?= $cabangAktif['nama_cabang']; ?>
    </h2>

    <p>📍 <?= $cabangAktif['alamat']; ?></p>

    <p>📞 <?= $cabangAktif['whatsapp']; ?></p>

    <p>🕒 <?= $cabangAktif['jam_operasional']; ?></p>

    <div class="social-group">

        <?php if($cabangAktif['instagram']): ?>
            <a href="<?= $cabangAktif['instagram']; ?>">
                <i class="bi bi-instagram"></i>
            </a>
        <?php endif; ?>

        <?php if($cabangAktif['tiktok']): ?>
            <a href="<?= $cabangAktif['tiktok']; ?>">
                <i class="bi bi-tiktok"></i>
            </a>
        <?php endif; ?>

        <?php if($cabangAktif['facebook']): ?>
            <a href="<?= $cabangAktif['facebook']; ?>">
                <i class="bi bi-facebook"></i>
            </a>
        <?php endif; ?>

    </div>

    <?php if(!empty($cabangAktif['maps_link'])): ?>

        <a href="<?= $cabangAktif['maps_link']; ?>"
           target="_blank"
           class="btn-maps">
           
            📍 Lihat Google Maps

        </a>

    <?php endif; ?>

<?php endif; ?>

</div>

</section>
<?php include 'includes/footer.php'; ?>
