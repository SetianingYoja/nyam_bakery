<?php
if (!isset($_SESSION)) {
    session_start();
}

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

require_once '../includes/koneksi.php';

$role = $_SESSION['role'];

$query = mysqli_query($conn, "
    SELECT *
    FROM role_permission
    WHERE role_name='$role'
    LIMIT 1
");

$akses = mysqli_fetch_assoc($query);

function checkPermission($menu)
{
    global $akses;

    if (!isset($akses[$menu]) || $akses[$menu] != 1) {

        $_SESSION['error'] = "Anda tidak memiliki hak akses.";

        header("Location: dashboard.php");
        exit;
    }
}