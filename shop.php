<?php
include 'includes/koneksi.php';
include 'includes/header.php';

$cari = $_GET['cari'] ?? '';
$kategoriFilter = $_GET['kategori'] ?? '';

if($kategoriFilter != ''){

    $queryKategori = mysqli_query($conn,"
        SELECT *
        FROM kategori_produk
        WHERE id='$kategoriFilter'
        ORDER BY nama_kategori ASC
    ");

}else{

    $queryKategori = mysqli_query($conn,"
        SELECT *
        FROM kategori_produk
        ORDER BY nama_kategori ASC
    ");

}
?>

<div class="container my-5">

    <div class="shop-header">

        <h2 class="section-title">
            🛍️ Semua Produk
        </h2>

        <p class="shop-subtitle">
            Temukan cookies, cake, dan pastry premium yang freshly baked setiap hari.
        </p>

    </div>

    <form method="GET" class="shop-search mb-5">

        <?php
        if($kategoriFilter != ''){
            echo '<input type="hidden" name="kategori" value="'.$kategoriFilter.'">';
        }
        ?>

        <div class="input-group">

            <input
                type="text"
                name="cari"
                class="form-control"
                placeholder="Cari produk..."
                value="<?= htmlspecialchars($cari); ?>">

            <button class="btn btn-primary">
                Cari
            </button>

        </div>

    </form>

<?php while($kategori = mysqli_fetch_assoc($queryKategori)): ?>

<?php

$produk = mysqli_query($conn,"
SELECT *
FROM produk
WHERE kategori_id='".$kategori['id']."'
AND diarsipkan='0'
AND nama_produk LIKE '%$cari%'
ORDER BY id DESC
LIMIT 10
");

?>

<div class="mb-5">

    <div class="kategori-header">

        <h3 class="kategori-title">
            🍞 <?= $kategori['nama_kategori']; ?>
        </h3>

        <a
            href="shop.php?kategori=<?= $kategori['id']; ?>"
            class="lihat-semua">

            Lihat Semua →

        </a>

    </div>

    <div class="slider-produk">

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

        ?>

        <div class="item-produk">

            <div class="card produk-card border-0 shadow-sm rounded-4 h-100">

                <div class="position-relative">

                    <img
                        src="<?= $gambar; ?>"
                        class="card-img-top"
                        alt="<?= $p['nama_produk']; ?>">

                    <?php if($p['diskon'] > 0): ?>

                        <span
                            class="badge bg-danger position-absolute top-0 start-0 m-3">

                            <?= $p['diskon']; ?>% OFF

                        </span>

                    <?php endif; ?>

                </div>

                <div class="card-body d-flex flex-column">

                    <div class="small text-warning mb-2">

                        ⭐ <?= $p['rating'] ?? '5.0'; ?>

                    </div>

                    <h5 class="fw-bold mb-2">

    <a
        href="detail_produk.php?id=<?= $p['id']; ?>"
        class="text-dark text-decoration-none stretched-link">

        <?= $p['nama_produk']; ?>

    </a>

</h5>

                    <div class="fw-bold text-primary fs-5 mb-2">

                        Rp <?= number_format($p['harga'],0,',','.'); ?>

                    </div>

                    <small class="text-muted mb-3">

                        Stok :
                        <?= $p['jumlah_stok']; ?>

                    </small>

                    <div class="mt-auto d-flex gap-2">

                    <a
href="detail_produk.php?id=<?= $p['id']; ?>"
class="btn btn-primary flex-fill rounded-pill position-relative"
style="z-index:10;">

Detail Produk

</a>

                        <a
href="cart.php?id=<?= $p['id']; ?>"
class="btn btn-outline-primary rounded-pill position-relative"
style="z-index:10;">

<i class="bi bi-cart-plus"></i>

</a>

                    </div>

                </div>

            </div>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <div class="produk-kosong">

        <h5 class="text-muted">

            Produk belum tersedia.

        </h5>

    </div>

<?php endif; ?>

    </div>

</div>

<?php endwhile; ?>
</div>

<script>

document.querySelectorAll('.slider-produk').forEach(function(slider){

    let isDown = false;
    let startX;
    let scrollLeft;

    slider.addEventListener('mousedown', function(e){

        isDown = true;
        slider.classList.add('dragging');

        startX = e.pageX - slider.offsetLeft;
        scrollLeft = slider.scrollLeft;

    });

    slider.addEventListener('mouseleave', function(){

        isDown = false;
        slider.classList.remove('dragging');

    });

    slider.addEventListener('mouseup', function(){

        isDown = false;
        slider.classList.remove('dragging');

    });

    slider.addEventListener('mousemove', function(e){

        if(!isDown) return;

        e.preventDefault();

        const x = e.pageX - slider.offsetLeft;

        const walk = (x - startX) * 2;

        slider.scrollLeft = scrollLeft - walk;

    });

});

</script>

<?php include 'includes/footer.php'; ?>



