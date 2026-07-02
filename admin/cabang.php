<?php
session_start();
require_once 'check_permission.php';
checkPermission('cabang');

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require_once '../includes/koneksi.php';

$keyword = '';

$where = "WHERE 1=1";

if(isset($_GET['keyword']) && $_GET['keyword'] != ''){

    $keyword = mysqli_real_escape_string(
        $conn,
        $_GET['keyword']
    );

    $where .= "
        AND nama_cabang
        LIKE '%$keyword%'
    ";
}

$queryCabang = mysqli_query($conn,"
SELECT *
FROM cabang_toko
$where
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Kelola Cabang</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2 class="page-title mb-0">
🏪 Kelola Cabang
</h2>

<a
href="tambah_cabang.php"
class="btn-add-product">

<i class="bi bi-plus-circle-fill"></i>
Tambah Cabang

</a>

</div>

<form
method="GET"
id="filterForm">

<div class="card-custom p-4 mb-4">

<div class="search-box">

<i class="bi bi-search"></i>

<input
type="search"
name="keyword"
id="keyword"
class="form-control"
placeholder="Cari cabang..."
value="<?= $keyword; ?>">

</div>

</div>

</form>

<div class="card-custom p-4">

<div class="table-responsive">

<table class="table align-middle">

<thead>

<tr>

<th width="70">No</th>
<th>Nama Cabang</th>
<th>Alamat</th>
<th>WhatsApp</th>
<th>Jam Operasional</th>
<th width="180">Aksi</th>

</tr>

</thead>

<tbody>

<?php if(mysqli_num_rows($queryCabang)>0): ?>

<?php
$no=1;
while($c=mysqli_fetch_assoc($queryCabang)):
?>

<tr>

<td>

<?= $no++; ?>

</td>

<td>

<strong>

<?= $c['nama_cabang']; ?>

</strong>

</td>

<td>

<?= $c['alamat']; ?>

</td>

<td>

<?= $c['whatsapp']; ?>

</td>

<td>

<?= $c['jam_operasional']; ?>

</td>

<td>

<div class="action-group">

<a
href="edit_cabang.php?id=<?= $c['id']; ?>"
class="action-btn btn-edit">

<i class="bi bi-pencil"></i>

</a>

<a
href="hapus_cabang.php?id=<?= $c['id']; ?>"
class="action-btn btn-delete">

<i class="bi bi-trash"></i>

</a>

</div>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>

<td
colspan="6"
class="text-center py-4">

Belum ada data cabang.

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</div>

<script>

const form=document.getElementById('filterForm');

const keyword=document.getElementById('keyword');

let timer;

keyword.addEventListener('keyup',function(){

clearTimeout(timer);

timer=setTimeout(function(){

form.submit();

},500);

});

</script>

</body>

</html>