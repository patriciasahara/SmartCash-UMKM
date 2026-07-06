<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";
include "../templates/header.php";
include "../templates/sidebar.php";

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

<form class="row g-3 mb-4">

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

<a href="cetak_laporan.php?mulai=<?= $mulai; ?>&sampai=<?= $sampai; ?>" target="_blank" class="btn btn-success">
<i class="fa-solid fa-print"></i> Print
</a>

</div>

</form>

<div class="row">

<div class="col-md-4">
<div class="card shadow border-0 mb-3">
<div class="card-body">
<h6 class="text-muted"><i class="fa-solid fa-arrow-trend-up text-success me-2"></i>Total Pendapatan</h6>
<h3 class="text-success">Rp <?= number_format($pemasukan['total'],0,',','.'); ?></h3>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow border-0 mb-3">
<div class="card-body">
<h6 class="text-muted"><i class="fa-solid fa-arrow-trend-down text-danger me-2"></i>Total Pengeluaran</h6>
<h3 class="text-danger">Rp <?= number_format($pengeluaran['total'],0,',','.'); ?></h3>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow border-0 mb-3">
<div class="card-body">
<h6 class="text-muted"><i class="fa-solid fa-sack-dollar text-primary me-2"></i>Laba Bersih</h6>
<h3 class="text-primary">Rp <?= number_format($laba,0,',','.'); ?></h3>
</div>
</div>
</div>

</div>

<div class="card shadow">
<div class="card-header bg-primary text-white">
<i class="fa-solid fa-file-lines me-2"></i>Detail Laporan
</div>

<div class="card-body">

<table class="table table-hover align-middle">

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

$transaksi=mysqli_query($conn,"
SELECT tanggal,'Penjualan' AS ket,total
FROM transaksi
WHERE DATE(tanggal) BETWEEN '$mulai' AND '$sampai'
");

while($t=mysqli_fetch_assoc($transaksi)){
?>

<tr>
<td><?= $no++; ?></td>
<td><?= date('d-m-Y',strtotime($t['tanggal'])); ?></td>
<td><?= $t['ket']; ?></td>
<td>Rp <?= number_format($t['total'],0,',','.'); ?></td>
<td>-</td>
</tr>

<?php } ?>

<?php
$keluar=mysqli_query($conn,"
SELECT *
FROM pengeluaran
WHERE DATE(tanggal) BETWEEN '$mulai' AND '$sampai'
");

while($k=mysqli_fetch_assoc($keluar)){
?>

<tr>
<td><?= $no++; ?></td>
<td><?= date('d-m-Y',strtotime($k['tanggal'])); ?></td>
<td><?= $k['keterangan']; ?></td>
<td>-</td>
<td>Rp <?= number_format($k['jumlah'],0,',','.'); ?></td>
</tr>

<?php } ?>

<?php if($no==1){ ?>
<tr>
<td colspan="5" class="text-center text-muted">Belum ada data pada periode ini.</td>
</tr>
<?php } ?>

</tbody>

</table>

</div>
</div>

</div>

<?php include "../templates/footer.php"; ?>
