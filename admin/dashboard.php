<?php

session_start();

if(!isset($_SESSION['username'])){
    header("Location: ../login.php");
    exit;
}

if($_SESSION['role']!="kasir"){
    header("Location: ../owner/dashboard.php");
    exit;
}

include "../koneksi.php";
include "../templates/header.php";
include "../templates/sidebar.php";

// Total Barang
$barang = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total FROM barang
"));

// Total Transaksi
$transaksi = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total FROM transaksi
"));

// Total Pengeluaran
$pengeluaran = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT IFNULL(SUM(jumlah),0) AS total
FROM pengeluaran
"));

// Total Pendapatan
$pendapatan = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT IFNULL(SUM(total),0) AS total
FROM transaksi
"));

?>

<div class="content">

<h2>
Halo, <?= $_SESSION['username']; ?> 👋
</h2>

<p class="text-muted">
Selamat datang di SmartCash UMKM
</p>

<div class="row">

<div class="col-md-3">

<div class="card shadow mb-3">

<div class="card-body">

<h6>Total Barang</h6>

<h3><?= $barang['total']; ?></h3>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow mb-3">

<div class="card-body">

<h6>Total Transaksi</h6>

<h3><?= $transaksi['total']; ?></h3>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow mb-3">

<div class="card-body">

<h6>Total Pengeluaran</h6>

<h3>
Rp <?= number_format($pengeluaran['total'],0,',','.'); ?>
</h3>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow mb-3">

<div class="card-body">

<h6>Total Pendapatan</h6>

<h3>
Rp <?= number_format($pendapatan['total'],0,',','.'); ?>
</h3>

</div>

</div>

</div>

</div>

</div>

<?php
include "../templates/footer.php";
?>