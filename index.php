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

$promo = mysqli_query($conn,"
SELECT *
FROM promo
WHERE aktif = 1
AND status='Aktif'
ORDER BY urutan ASC
LIMIT 5
");

$queryCabangFooter = mysqli_query($conn,"
SELECT *
FROM cabang_toko
ORDER BY nama_cabang
");

$cabangAktif = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM cabang_toko
WHERE id='".$_SESSION['cabang_id']."'
"));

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

    <div class="text-center">

        <h1 class="hero-title">
            Freshly Baked Every Day 🍞
        </h1>

        <p class="hero-subtitle mt-3">
            Nikmati cookies, cake, dan pastry premium
            yang dibuat setiap hari.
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

        <div class="product-card">

            <img
            src="<?= $gambar; ?>"
            alt="<?= $p['nama_produk']; ?>">

            <div class="product-body">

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

        <h2 class="mb-3">
            <?= $cabangAktif['nama_cabang']; ?>
        </h2>

        <p>
            📍 <?= $cabangAktif['alamat']; ?>
        </p>

        <p>
            📞 <?= $cabangAktif['whatsapp']; ?>
        </p>

        <p>
            🕒 <?= $cabangAktif['jam_operasional']; ?>
        </p>

        <div class="social-group">

            <?php if($cabangAktif['instagram']) : ?>
            <a href="<?= $cabangAktif['instagram']; ?>">
                <i class="bi bi-instagram"></i>
            </a>
            <?php endif; ?>

            <?php if($cabangAktif['tiktok']) : ?>
            <a href="<?= $cabangAktif['tiktok']; ?>">
                <i class="bi bi-tiktok"></i>
            </a>
            <?php endif; ?>

            <?php if($cabangAktif['facebook']) : ?>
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

    </div>

</div>

</section>
<?php include 'includes/footer.php'; ?>
