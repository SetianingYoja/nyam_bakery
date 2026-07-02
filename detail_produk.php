<?php
include 'includes/koneksi.php';
include 'includes/header.php';

$id = $_GET['id'];

$query = mysqli_query($conn,"
SELECT *
FROM produk
WHERE id='$id'
");

$produk = mysqli_fetch_assoc($query);
$queryGaleri = mysqli_query($conn,"
    SELECT *
    FROM galeri_produk
    WHERE produk_id='$id'
");
$wa = preg_replace('/[^0-9]/', '', $cabangAktif['whatsapp']);

if(substr($wa,0,1) == '0'){
    $wa = '62'.substr($wa,1);
}

$linkProduk =
"http://localhost/nyambakery_fix/detail_produk.php?id=".$produk['id'];

$pesan =
"Halo, saya ingin memesan:\n\n".
"Produk : ".$produk['nama_produk']."\n".
"Harga : Rp ".number_format($produk['harga'],0,',','.')."\n".
"Lihat produk : ".$linkProduk."\n\n".
"Catatan : ";

$waLink =
"https://wa.me/".$wa.
"?text=".urlencode($pesan);

$gambar = "uploads/produk/".$produk['thumbnail'];

if(
    empty($produk['thumbnail']) ||
    !file_exists($gambar)
){
    $gambar = "uploads/produk/no-image.jpg";
}
?>

<div class="container py-5">

    <div class="d-flex gap-3 mb-4">

        <a href="shop.php"
           class="btn btn-light rounded-pill shadow-sm">

            <i class="bi bi-arrow-left"></i>
            Kembali

        </a>

        <button
            onclick="copyLink()"
            class="btn btn-outline-secondary rounded-pill">

            <i class="bi bi-share"></i>
            Bagikan

        </button>

    </div>

    <div class="card border-0 shadow rounded-4 overflow-hidden mx-auto"
         style="max-width:1200px;">

        <div class="row align-items-center">

           <div class="col-lg-5 p-4">

    <img
    id="gambarUtama"
    src="<?= $gambar; ?>"
    class="img-fluid rounded-4 shadow-sm"
    style="
    width:100%;
    max-height:500px;
    object-fit:cover;">

    <!-- GALERI FOTO -->

    <div class="d-flex gap-2 mt-3 flex-wrap">

        <img
        src="<?= $gambar; ?>"
        class="thumb-galeri"
        onclick="gantiGambar(this.src)">

        <?php while($g = mysqli_fetch_assoc($queryGaleri)): ?>

            <?php
            $foto = "uploads/galeri/".$g['gambar'];

            if(file_exists($foto)):
            ?>

            <img
            src="<?= $foto; ?>"
            class="thumb-galeri"
            onclick="gantiGambar(this.src)">

            <?php endif; ?>

        <?php endwhile; ?>

    </div>

</div>

            <div class="col-lg-7 p-5">

                <?php if($produk['diskon'] > 0): ?>

                    <span class="badge bg-danger mb-3">
                        <?= $produk['diskon']; ?>% OFF
                    </span>

                <?php endif; ?>

                <h1 class="fw-bold mb-3">
                    <?= $produk['nama_produk']; ?>
                </h1>

                <div class="text-warning fs-5 mb-3">
                    ⭐ <?= $produk['rating'] ?? '5.0'; ?>
                </div>

                <h2 class="text-primary fw-bold mb-4">
                    Rp <?= number_format($produk['harga'],0,',','.'); ?>
                </h2>

                <div class="mb-3">
                    <strong>Stok:</strong>
                    <?= $produk['jumlah_stok']; ?>
                </div>

                <p class="text-muted">
                    <?= $produk['deskripsi']; ?>
                </p>

                <hr>
                <div class="mb-3">

    <label>Jumlah</label>

    <input
    type="number"
    id="qty"
    class="form-control"
    value="1"
    min="1"
    max="<?= $produk['jumlah_stok']; ?>">

</div>
<a href="#"
   id="btnCart"
   class="btn btn-primary w-100 mb-3">

    <i class="bi bi-cart-plus"></i>
    Tambah Keranjang

</a>
                <div class="d-grid gap-3">

                    <a id="btnWA"
                    href="#"
                    class="btn btn-success w-100">
                    <i class="bi bi-whatsapp"></i>
                    Pesan via WhatsApp
                </a>

                    <a
                    href="shop.php"
                    class="btn btn-outline-dark rounded-pill">

                        Kembali ke Produk

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>
<script>

function copyLink(){

    navigator.clipboard.writeText(
        window.location.href
    );

    alert("Link produk berhasil disalin.");

}

document.getElementById('btnCart').onclick = function(){

    let qty = document.getElementById('qty').value;

    window.location =
        "cart.php?id=<?= $produk['id']; ?>&qty=" + qty;
}

document.getElementById('btnWA').onclick = function(){

    let qty = document.getElementById('qty').value;

    let pesan =
`Halo, saya ingin memesan:

Produk : <?= $produk['nama_produk']; ?>
Harga : Rp <?= number_format($produk['harga'],0,',','.'); ?>
Jumlah : ${qty}

Cabang : <?= $cabangAktif['nama_cabang']; ?>

Catatan :`;

    window.open(
        "https://wa.me/<?= $wa; ?>?text="
        + encodeURIComponent(pesan)
    );
}

</script>
<script>

function gantiGambar(src){
    document.getElementById('gambarUtama').src = src;
}

</script>
<?php include 'includes/footer.php'; ?>