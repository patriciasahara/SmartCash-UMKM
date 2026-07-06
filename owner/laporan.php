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

$mulai = $_GET['mulai'] ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');

$pemasukan = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT IFNULL(SUM(total),0) AS total
FROM transaksi
WHERE DATE(tanggal) BETWEEN '$mulai' AND '$sampai'
"));

$pengeluaran = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT IFNULL(SUM(jumlah),0) AS total
FROM pengeluaran
WHERE DATE(tanggal) BETWEEN '$mulai' AND '$sampai'
"));

$laba = $pemasukan['total'] - $pengeluaran['total'];
?>

<div class="content">

<h2 class="mb-4">Laporan Keuangan</h2>

<form class="row g-3 mb-4" method="GET">

<div class="col-md-4">
<label>Dari Tanggal</label>
<input type="date" name="mulai" value="<?= $mulai; ?>" class="form-control">
</div>

<div class="col-md-4">
<label>Sampai Tanggal</label>
<input type="date" name="sampai" value="<?= $sampai; ?>" class="form-control">
</div>

<div class="col-md-4 d-flex align-items-end">
<button type="submit" class="btn btn-primary me-2">
<i class="fa-solid fa-magnifying-glass"></i> Tampilkan
</button>

<a href="../admin/cetak_laporan.php?mulai=<?= $mulai; ?>&sampai=<?= $sampai; ?>" target="_blank" class="btn btn-success">
<i class="fa-solid fa-print"></i> Print
</a>
</div>

</form>

<div class="row mb-3">

<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body">
<h6 class="text-muted">Total Pendapatan</h6>
<h3 class="text-success">Rp <?= number_format($pemasukan['total'],0,',','.'); ?></h3>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body">
<h6 class="text-muted">Total Pengeluaran</h6>
<h3 class="text-danger">Rp <?= number_format($pengeluaran['total'],0,',','.'); ?></h3>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow border-0">
<div class="card-body">
<h6 class="text-muted">Laba Bersih</h6>
<h3 class="text-primary">Rp <?= number_format($laba,0,',','.'); ?></h3>
</div>
</div>
</div>

</div>

<div class="card shadow">
<div class="card-header bg-primary text-white">
Laporan Ringkas
</div>

<div class="card-body">

<table class="table table-bordered table-hover">

<thead class="table-primary">
<tr>
<th>No</th>
<th>Tanggal</th>
<th>Keterangan</th>
<th>Pemasukan</th>
<th>Pengeluaran</th>
</tr>
</thead>

<tbody>

<?php
$no=1;

$q=mysqli_query($conn,"
SELECT tanggal,'Penjualan' AS ket,total
FROM transaksi
WHERE DATE(tanggal) BETWEEN '$mulai' AND '$sampai'
");

while($d=mysqli_fetch_assoc($q)){
?>

<tr>
<td><?= $no++; ?></td>
<td><?= date('d-m-Y',strtotime($d['tanggal'])); ?></td>
<td><?= $d['ket']; ?></td>
<td>Rp <?= number_format($d['total'],0,',','.'); ?></td>
<td>-</td>
</tr>

<?php } ?>

<?php
$q2=mysqli_query($conn,"
SELECT *
FROM pengeluaran
WHERE DATE(tanggal) BETWEEN '$mulai' AND '$sampai'
");

while($d=mysqli_fetch_assoc($q2)){
?>

<tr>
<td><?= $no++; ?></td>
<td><?= date('d-m-Y',strtotime($d['tanggal'])); ?></td>
<td><?= $d['keterangan']; ?></td>
<td>-</td>
<td>Rp <?= number_format($d['jumlah'],0,',','.'); ?></td>
</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

<?php include "../templates/footer.php"; ?>
