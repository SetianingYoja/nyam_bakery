<?php
include 'includes/koneksi.php';
include 'includes/header.php';

$cari = $_GET['cari'] ?? '';

$produk = mysqli_query($conn,"
SELECT *
FROM produk
WHERE diskon > 0
AND diarsipkan = 0
AND nama_produk LIKE '%$cari%'
ORDER BY diskon DESC, id DESC
");
?>

<div class="container my-5">

    <div class="shop-header">

        <h2 class="section-title">
            🔥 Produk Promo
        </h2>

        <p class="shop-subtitle">
            Nikmati berbagai produk NyamBakery dengan harga spesial selama promo masih berlangsung.
        </p>

    </div>

    <form method="GET" class="shop-search mb-5">

        <div class="input-group">

            <input
                type="text"
                name="cari"
                class="form-control"
                placeholder="Cari produk promo..."
                value="<?= htmlspecialchars($cari); ?>">

            <button class="btn btn-primary">
                Cari
            </button>

        </div>

    </form>

    <div class="row g-4">

        <?php if(mysqli_num_rows($produk) > 0): ?>

            <?php while($p = mysqli_fetch_assoc($produk)): ?>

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

                <div class="col-lg-3 col-md-6 col-12">

                    <div class="card produk-card border-0 shadow-sm rounded-4 h-100 overflow-hidden">

                        <img
                            src="<?= $gambar; ?>"
                            class="card-img-top"
                            style="height:220px; object-fit:cover;"
                            alt="<?= $p['nama_produk']; ?>">

                        <div class="card-body product-body d-flex flex-column">

                            <span class="badge bg-danger mb-2">
                                <?= $p['diskon']; ?>% OFF
                            </span>

                            <h5 class="fw-bold mb-2">
                                <?= $p['nama_produk']; ?>
                            </h5>

                            <div class="small text-warning mb-2">
                                ⭐ <?= $p['rating'] ?? '5.0'; ?>
                            </div>

                            <div class="text-muted">
                                <del>
                                    Rp <?= number_format($p['harga'],0,',','.'); ?>
                                </del>
                            </div>

                            <div class="fw-bold text-danger fs-4 mb-2">
                                Rp <?= number_format($hargaPromo,0,',','.'); ?>
                            </div>

                            <small class="text-muted">
                                Stok : <?= $p['jumlah_stok']; ?>
                            </small>

                            <div class="mt-auto d-flex gap-2 pt-3">

                                <a
                                    href="detail_produk.php?id=<?= $p['id']; ?>"
                                    class="btn btn-primary flex-fill rounded-pill">

                                    Detail Produk

                                </a>

                                <a
                                    href="cart.php?id=<?= $p['id']; ?>"
                                    class="btn btn-outline-primary rounded-pill">

                                    <i class="bi bi-cart-plus"></i>

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="col-12 text-center py-5">

                <i class="bi bi-percent fs-1 text-muted"></i>

                <h4 class="mt-3">
                    Belum ada produk promo.
                </h4>

            </div>

        <?php endif; ?>

    </div>

</div>

<?php include 'includes/footer.php'; ?>