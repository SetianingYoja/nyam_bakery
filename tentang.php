<?php
include 'includes/koneksi.php';
include 'includes/header.php';

$cabangAktif = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM cabang_toko
WHERE id='".$_SESSION['cabang_id']."'
"));
?>

<div class="container my-5">

    <div class="text-center mb-5">

        <h1 class="section-title">
            🥐 Tentang NyamBakery
        </h1>

        <p class="shop-subtitle">
            Freshly Baked Every Day dengan cita rasa premium untuk setiap pelanggan.
        </p>

    </div>

    <div class="row align-items-center g-5">

        <div class="col-lg-6">

            <img
            src="uploads/produk/no-image.jpg"
            class="img-fluid rounded-4 shadow"
            alt="NyamBakery">

        </div>

        <div class="col-lg-6">

            <h3 class="fw-bold mb-3">
                Siapa Kami?
            </h3>

            <p align="justify">

                NyamBakery merupakan UMKM yang bergerak di bidang bakery dengan
                menyediakan berbagai pilihan cookies, cake, pastry, dan aneka
                roti premium. Seluruh produk dibuat menggunakan bahan berkualitas
                serta dipanggang setiap hari agar pelanggan memperoleh produk
                yang selalu segar.

            </p>

            <p align="justify">

                Kami percaya bahwa setiap roti bukan hanya sekadar makanan,
                tetapi juga menjadi bagian dari momen kebersamaan keluarga,
                hadiah untuk orang tersayang, maupun teman menikmati waktu santai.

            </p>

        </div>

    </div>

    <hr class="my-5">

    <div class="row">

        <div class="col-md-6">

            <div class="card shadow-sm border-0 rounded-4 h-100">

                <div class="card-body">

                    <h3 class="mb-3">
                        🎯 Visi
                    </h3>

                    <p>

                        Menjadi bakery pilihan masyarakat dengan menghadirkan
                        produk berkualitas, inovatif, dan pelayanan terbaik.

                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="card shadow-sm border-0 rounded-4 h-100">

                <div class="card-body">

                    <h3 class="mb-3">
                        🚀 Misi
                    </h3>

                    <ul>

                        <li>Menggunakan bahan berkualitas.</li>

                        <li>Menjaga kualitas rasa.</li>

                        <li>Mengutamakan kepuasan pelanggan.</li>

                        <li>Memberikan pelayanan terbaik.</li>

                    </ul>

                </div>

            </div>

        </div>

    </div>

    <div class="mt-5">

        <h3 class="text-center mb-4">
            🌟 Mengapa Memilih NyamBakery?
        </h3>

        <div class="row g-4">

            <div class="col-md-3">

                <div class="card border-0 shadow-sm rounded-4 text-center p-4">

                    ⭐

                    <h5 class="mt-3">
                        Fresh Every Day
                    </h5>

                    <p class="small">
                        Produk dipanggang setiap hari.
                    </p>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card border-0 shadow-sm rounded-4 text-center p-4">

                    🧈

                    <h5 class="mt-3">
                        Premium Ingredients
                    </h5>

                    <p class="small">
                        Menggunakan bahan berkualitas.
                    </p>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card border-0 shadow-sm rounded-4 text-center p-4">

                    🚚

                    <h5 class="mt-3">
                        Fast Delivery
                    </h5>

                    <p class="small">
                        Pengiriman cepat dan aman.
                    </p>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card border-0 shadow-sm rounded-4 text-center p-4">

                    ❤️

                    <h5 class="mt-3">
                        Customer First
                    </h5>

                    <p class="small">
                        Kepuasan pelanggan menjadi prioritas.
                    </p>

                </div>

            </div>

        </div>

    </div>

    <div class="mt-5 text-center">

        <h3>
            📍 Cabang Utama
        </h3>

        <p>

            <strong><?= $cabangAktif['nama_cabang']; ?></strong>

        </p>

        <p>

            <?= $cabangAktif['alamat']; ?>

        </p>

        <a
        href="<?= $cabangAktif['maps_link']; ?>"
        target="_blank"
        class="btn btn-primary rounded-pill">

            Lihat Lokasi

        </a>

    </div>

</div>

<?php include 'includes/footer.php'; ?>