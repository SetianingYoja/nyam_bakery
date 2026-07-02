<?php

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

require_once 'koneksi.php';

$cabangAktif = null;

if(!isset($_SESSION['cabang_id'])){

    $query = mysqli_query($conn,"
        SELECT id
        FROM cabang_toko
        ORDER BY id ASC
        LIMIT 1
    ");

    if($query && mysqli_num_rows($query) > 0){

        $data = mysqli_fetch_assoc($query);

        $_SESSION['cabang_id'] = $data['id'];

    }

}

if(isset($_SESSION['cabang_id'])){

    $idCabang = (int)$_SESSION['cabang_id'];

    $queryCabangAktif = mysqli_query($conn,"
        SELECT *
        FROM cabang_toko
        WHERE id='$idCabang'
        LIMIT 1
    ");

    if($queryCabangAktif && mysqli_num_rows($queryCabangAktif) > 0){

        $cabangAktif = mysqli_fetch_assoc($queryCabangAktif);

    }

}

$queryCabang = mysqli_query($conn,"
    SELECT *
    FROM cabang_toko
    ORDER BY nama_cabang ASC
");