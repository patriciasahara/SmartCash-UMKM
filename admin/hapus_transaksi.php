<?php

session_start();

if(!isset($_SESSION['username'])){
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";

$id = $_GET['id'];

// Ambil detail transaksi
$detail = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM detail_transaksi
WHERE id_transaksi='$id'
"));

$id_barang = $detail['id_barang'];
$jumlah = $detail['jumlah'];

// Ambil stok barang sekarang
$barang = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT stok
FROM barang
WHERE id_barang='$id_barang'
"));

$stokBaru = $barang['stok'] + $jumlah;

// Kembalikan stok
mysqli_query($conn,"
UPDATE barang
SET stok='$stokBaru'
WHERE id_barang='$id_barang'
");

// Hapus detail transaksi
mysqli_query($conn,"
DELETE FROM detail_transaksi
WHERE id_transaksi='$id'
");

// Hapus transaksi
mysqli_query($conn,"
DELETE FROM transaksi
WHERE id_transaksi='$id'
");

echo "<script>
alert('Transaksi berhasil dibatalkan.');
window.location='transaksi.php';
</script>";

?>