<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require_once '../includes/koneksi.php';

$id = intval($_GET['id']);

mysqli_query($conn,"
DELETE FROM cabang_toko
WHERE id='$id'
");

header("Location:cabang.php");
exit;