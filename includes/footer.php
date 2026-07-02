<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script>

const themeToggle =
document.getElementById('themeToggle');

if(themeToggle){

    themeToggle.addEventListener('click', function(){

        document.body.classList.toggle('dark-mode');

    });

}

</script>
<footer class="mt-5 bg-dark text-white">

    <div class="container py-5">

        <div class="row">

            <div class="col-md-4">

                <h4>🍞 NyamBakery</h4>

                <p>
                    Freshly Baked Every Day.
                </p>

            </div>

            <div class="col-md-4">

                <h5>Menu</h5>

                <ul class="list-unstyled">

                    <li>
                        <a href="index.php"
                           class="text-white text-decoration-none">
                            Beranda
                        </a>
                    </li>

                    <li>
                        <a href="shop.php"
                           class="text-white text-decoration-none">
                            Produk
                        </a>
                    </li>

                    <li>
                        <a href="promo.php"
                           class="text-white text-decoration-none">
                            Promo
                        </a>
                    </li>

                    <li>
                        <a href="login.php"
                           class="text-white text-decoration-none">
                            Login
                        </a>
                    </li>

                </ul>

            </div>

            <div class="col-md-4">

                <h5>Kontak</h5>

                <p>
                    <?= $cabangAktif['whatsapp'] ?? ''; ?>
                </p>

                <p>
                    <?= $cabangAktif['alamat'] ?? ''; ?>
                </p>

            </div>

        </div>

        <hr>

        <div class="text-center">
            © <?= date('Y'); ?> NyamBakery.
        </div>

    </div>

</footer>

</body>
</html>