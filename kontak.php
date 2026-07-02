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
            📞 Hubungi Kami
        </h1>

        <p class="shop-subtitle">
            Kami siap membantu Anda. Jangan ragu menghubungi kami melalui informasi berikut.
        </p>

    </div>

    <div class="row g-4">

        <div class="col-md-4">

            <div class="card border-0 shadow-sm rounded-4 h-100">

                <div class="card-body text-center">

                    <i class="bi bi-geo-alt-fill fs-1 text-danger"></i>

                    <h5 class="mt-3">Alamat</h5>

                    <p><?= $cabangAktif['alamat']; ?></p>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card border-0 shadow-sm rounded-4 h-100">

                <div class="card-body text-center">

                    <i class="bi bi-whatsapp fs-1 text-success"></i>

                    <h5 class="mt-3">WhatsApp</h5>

                    <p><?= $cabangAktif['whatsapp']; ?></p>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card border-0 shadow-sm rounded-4 h-100">

                <div class="card-body text-center">

                    <i class="bi bi-clock-fill fs-1 text-warning"></i>

                    <h5 class="mt-3">Jam Operasional</h5>

                    <p><?= $cabangAktif['jam_operasional']; ?></p>

                </div>

            </div>

        </div>

    </div>

    <div class="card border-0 shadow rounded-4 mt-5">

        <div class="card-body text-center">

            <h3 class="mb-4">
                🌐 Ikuti Kami
            </h3>

            <div class="d-flex justify-content-center gap-4 fs-2">

                <?php if($cabangAktif['instagram']) : ?>

                    <a href="<?= $cabangAktif['instagram']; ?>" target="_blank" class="text-danger">

                        <i class="bi bi-instagram"></i>

                    </a>

                <?php endif; ?>

                <?php if($cabangAktif['facebook']) : ?>

                    <a href="<?= $cabangAktif['facebook']; ?>" target="_blank" class="text-primary">

                        <i class="bi bi-facebook"></i>

                    </a>

                <?php endif; ?>

                <?php if($cabangAktif['tiktok']) : ?>

                    <a href="<?= $cabangAktif['tiktok']; ?>" target="_blank" class="text-dark">

                        <i class="bi bi-tiktok"></i>

                    </a>

                <?php endif; ?>

            </div>

        </div>

    </div>

    <?php if(!empty($cabangAktif['maps_link'])): ?>

    <div class="text-center mt-5">

        <a
            href="<?= $cabangAktif['maps_link']; ?>"
            target="_blank"
            class="btn btn-primary btn-lg rounded-pill">

            <i class="bi bi-geo-alt-fill"></i>

            Buka Google Maps

        </a>

    </div>

    <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>