<?php

if (!isset($_SESSION)) {
    session_start();
}

if (!isset($conn)) {
    require_once '../includes/koneksi.php';
}

/** @var mysqli $conn */

$currentPage = basename($_SERVER['PHP_SELF']);

$role = $_SESSION['role'] ?? '';

$queryRole = mysqli_query($conn, "
    SELECT *
    FROM role_permission
    WHERE role_name='$role'
    LIMIT 1
");

$akses = mysqli_fetch_assoc($queryRole);

if (!$akses) {
    $akses = [
        'dashboard' => 0,
        'produk'    => 0,
        'kategori'  => 0,
        'promo'     => 0,
        'cabang'    => 0,
        'admin'     => 0
    ];
}

?>

<div class="sidebar">

    <div class="sidebar-header">
        <h3>🍞 NyamBakery</h3>
        <small>Management System</small>
    </div>

    <ul class="sidebar-menu">

        <!-- Dashboard -->
        <?php if($akses['dashboard'] == 1): ?>
        <li>
            <a href="dashboard.php"
               class="<?= ($currentPage == 'dashboard.php') ? 'active-menu' : ''; ?>">
                <i class="bi bi-speedometer2"></i>
                Dashboard
            </a>
        </li>
        <?php endif; ?>


        <!-- Produk -->
        <?php if($akses['produk'] == 1): ?>
        <li>
            <a href="produk.php"
               class="<?= in_array($currentPage,[
                    'produk.php',
                    'tambah_produk.php',
                    'edit_produk.php',
                    'view_produk.php'
               ]) ? 'active-menu' : ''; ?>">
                <i class="bi bi-box-seam"></i>
                Produk
            </a>
        </li>
        <?php endif; ?>


        <!-- Kategori -->
        <?php if($akses['kategori'] == 1): ?>
        <li>
            <a href="kategori.php"
               class="<?= ($currentPage == 'kategori.php') ? 'active-menu' : ''; ?>">
                <i class="bi bi-tags"></i>
                Kategori
            </a>
        </li>
        <?php endif; ?>


        <!-- Promo -->
        <?php if($akses['promo'] == 1): ?>
        <li>
            <a href="promo.php"
               class="<?= in_array($currentPage,[
                    'promo.php',
                    'tambah_promo.php',
                    'edit_promo.php'
               ]) ? 'active-menu' : ''; ?>">
                <i class="bi bi-percent"></i>
                Promo
            </a>
        </li>
        <?php endif; ?>


        <!-- Cabang -->
        <?php if($akses['cabang'] == 1): ?>
        <li>
            <a href="cabang.php"
               class="<?= ($currentPage == 'cabang.php') ? 'active-menu' : ''; ?>">
                <i class="bi bi-shop"></i>
                Cabang
            </a>
        </li>
        <?php endif; ?>


        <!-- Admin -->
        <?php if($akses['admin'] == 1): ?>
        <li>
            <a href="admin.php"
               class="<?= ($currentPage == 'admin.php') ? 'active-menu' : ''; ?>">
                <i class="bi bi-people"></i>
                Admin
            </a>
        </li>
        <?php endif; ?>


        <!-- Manajemen Peran -->
        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'super_admin'): ?>
        <li>
            <a href="role_permission.php"
               class="<?= ($currentPage == 'role_permission.php') ? 'active-menu' : ''; ?>">
                <i class="bi bi-shield-lock"></i>
                Manajemen Peran
            </a>
        </li>
        <?php endif; ?>


        <!-- Logout -->
        <li>
            <a href="logout.php" class="logout-link">
                <i class="bi bi-box-arrow-right"></i>
                Logout
            </a>
        </li>

    </ul>

</div>