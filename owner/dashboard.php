<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: ../login.php");
    exit;
}

if($_SESSION['role']!="owner"){
    header("Location: ../admin/dashboard.php");
    exit;
}

include "../koneksi.php";
include "../templates/header.php";
include "../templates/sidebar_owner.php";

$pemasukan = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT IFNULL(SUM(total),0) AS total
FROM transaksi
"));

$pengeluaran = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT IFNULL(SUM(jumlah),0) AS total
FROM pengeluaran
"));

$laba = $pemasukan['total'] - $pengeluaran['total'];
?>

<div class="content">

<h2 class="mb-2">Dashboard Owner</h2>
<p class="text-muted">Selamat datang, <b><?= ucfirst($_SESSION['username']); ?></b> 👋</p>

<div class="row">

<div class="col-md-4">
<div class="card shadow border-0 mb-3">
<div class="card-body">
<h6 class="text-muted"><i class="fa-solid fa-sack-dollar text-success me-2"></i>Total Pendapatan</h6>
<h3 class="text-success">Rp <?= number_format($pemasukan['total'],0,',','.'); ?></h3>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow border-0 mb-3">
<div class="card-body">
<h6 class="text-muted"><i class="fa-solid fa-wallet text-danger me-2"></i>Total Pengeluaran</h6>
<h3 class="text-danger">Rp <?= number_format($pengeluaran['total'],0,',','.'); ?></h3>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow border-0 mb-3">
<div class="card-body">
<h6 class="text-muted"><i class="fa-solid fa-chart-line text-primary me-2"></i>Laba Bersih</h6>
<h3 class="text-primary">Rp <?= number_format($laba,0,',','.'); ?></h3>
</div>
</div>
</div>

</div>

<div class="card shadow mt-3">
<div class="card-header bg-primary text-white">
<i class="fa-solid fa-circle-info me-2"></i>Informasi
</div>
<div class="card-body">
<p>Dashboard Owner</p>
<a href="laporan.php" class="btn btn-primary">
<i class="fa-solid fa-file-lines me-2"></i>Lihat Laporan Keuangan
</a>
</div>
</div>

</div>

<?php include "../templates/footer.php"; ?>
