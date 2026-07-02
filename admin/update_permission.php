<?php
session_start();

require_once '../includes/koneksi.php';

/** @var mysqli $conn */

header('Content-Type: text/plain');

if(!isset($_SESSION['admin'])){
    exit('unauthorized');
}

$id = isset($_POST['id'])
    ? (int)$_POST['id']
    : 0;

$field = $_POST['field'] ?? '';

$value = isset($_POST['value'])
    ? (int)$_POST['value']
    : 0;

$allowed = [
    'dashboard',
    'produk',
    'kategori',
    'promo',
    'cabang',
    'admin'
];

if(
    $id <= 0 ||
    !in_array($field,$allowed)
){
    exit('error');
}

$query = mysqli_query($conn,"
    UPDATE role_permission
    SET $field='$value'
    WHERE id='$id'
");

if($query){

    echo 'success';

}else{

    echo 'error';

}