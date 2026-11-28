<?php
session_start();

if(!isset($_SESSION['id_user'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,"
DELETE FROM transaksi
WHERE id_transaksi='$id'
");

header("Location:data.php");
exit;