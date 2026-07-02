<?php
session_start();

include 'includes/koneksi.php';
include 'includes/cabang_session.php';

if(empty($_SESSION['cart'])){
    header("Location: cart.php");
    exit;
}

$wa = preg_replace('/[^0-9]/','',$cabangAktif['whatsapp']);

if(substr($wa,0,1) == '0'){
    $wa = '62'.substr($wa,1);
}

$pesan = "Halo, saya ingin memesan:%0A%0A";

$total = 0;

foreach($_SESSION['cart'] as $id => $qty){

    $query = mysqli_query($conn,"
        SELECT *
        FROM produk
        WHERE id='$id'
    ");

    $produk = mysqli_fetch_assoc($query);

    $subtotal = $produk['harga'] * $qty;

    $total += $subtotal;

    $pesan .=
    "• ".$produk['nama_produk'].
    "%0AJumlah : ".$qty.
    "%0AHarga : Rp ".
    number_format($subtotal,0,',','.').
    "%0A%0A";
}

$pesan .=
"Cabang : ".$cabangAktif['nama_cabang'].
"%0A%0ATotal : Rp ".
number_format($total,0,',','.').
"%0A%0ACatatan : ";

header(
    "Location: https://wa.me/".$wa.
    "?text=".$pesan
);

exit;