<?php
include 'includes/koneksi.php';

if(isset($_POST['simpan'])){

    $produk_id = $_POST['produk_id'];
    $rating = $_POST['rating'];
    $komentar = $_POST['komentar'];

    $foto = '';

    if(!empty($_FILES['foto']['name'])){

        $foto = time().'_'.$_FILES['foto']['name'];

        move_uploaded_file(
            $_FILES['foto']['tmp_name'],
            'uploads/review/'.$foto
        );
    }

   $nama = $_POST['nama'];

mysqli_query($conn,"
    INSERT INTO review_produk
    (produk_id,nama,rating,komentar,foto)
    VALUES
    (
        '$produk_id',
        '$nama',
        '$rating',
        '$komentar',
        '$foto'
    )
");

    header("Location:index.php");
    exit;
}

include 'includes/header.php';
?>

<div class="container py-5">

    <div class="card shadow rounded-4 p-4 mx-auto"
         style="max-width:700px;">

        <h2 class="mb-4 text-center">
            ✍ Tambahkan Ulasan
        </h2>

        <!-- FORM DI SINI -->

        <form method="POST"
              enctype="multipart/form-data">

            <label>Nama Pelanggan</label>

<input
type="text"
name="nama"
class="form-control"
required>

<br>

            <label>Produk</label>

            <select name="produk_id" class="form-control">

                <?php
                $produk = mysqli_query($conn,"
                    SELECT * FROM produk
                ");

                while($p=mysqli_fetch_assoc($produk)):
                ?>

                <option value="<?= $p['id']; ?>">
                    <?= $p['nama_produk']; ?>
                </option>

                <?php endwhile; ?>

            </select>

            <br>

            <label>Rating</label>

            <select name="rating" class="form-control">
                <option value="5">⭐⭐⭐⭐⭐</option>
                <option value="4">⭐⭐⭐⭐</option>
                <option value="3">⭐⭐⭐</option>
                <option value="2">⭐⭐</option>
                <option value="1">⭐</option>
            </select>

            <br>

            <label>Komentar</label>

            <textarea
                name="komentar"
                class="form-control"
                rows="4">
            </textarea>

            <br>

            <label>Foto Produk</label>

            <input
                type="file"
                name="foto"
                class="form-control">

            <br>

                <a href="index.php" class="btn btn-danger">
        ✕
    </a>

            <button
                name="simpan"
                class="btn btn-primary">

                Kirim Ulasan

            </button>

        </form>

    </div>

</div>

<?php include 'includes/footer.php'; ?>