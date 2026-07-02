<?php
session_start();

$_SESSION['cabang_id'] =
    (int) $_GET['id'];

header("Location:index.php#cabang");
exit;