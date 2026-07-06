<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";

$mulai = $_GET['mulai'];
$sampai = $_GET['sampai'];

$pemasukan = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT IFNULL(SUM(total),0) AS total
FROM transaksi
WHERE DATE(tanggal)
BETWEEN '$mulai' AND '$sampai'
"));

$pengeluaran = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT IFNULL(SUM(jumlah),0) AS total
FROM pengeluaran
WHERE DATE(tanggal)
BETWEEN '$mulai' AND '$sampai'
"));

$laba = $pemasukan['total'] - $pengeluaran['total'];
?>

<!DOCTYPE html>
<html>
<head>

<title>Cetak Laporan</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    margin:40px;
}

h2,h4{
    text-align:center;
}

table{
    margin-top:20px;
}

</style>

</head>

<body>

<h2>SMARTCASH UMKM</h2>
<h4>Laporan Keuangan</h4>

<p>
<b>Periode :</b>
<?= date('d-m-Y',strtotime($mulai)); ?>
s/d
<?= date('d-m-Y',strtotime($sampai)); ?>
</p>

<table class="table table-bordered">

<tr>
<th>Total Pendapatan</th>
<td>Rp <?= number_format($pemasukan['total'],0,',','.'); ?></td>
</tr>

<tr>
<th>Total Pengeluaran</th>
<td>Rp <?= number_format($pengeluaran['total'],0,',','.'); ?></td>
</tr>

<tr>
<th>Laba Bersih</th>
<td><b>Rp <?= number_format($laba,0,',','.'); ?></b></td>
</tr>

</table>

<h5>Detail Transaksi</h5>

<table class="table table-striped table-bordered">

<thead>

<tr>

<th>Tanggal</th>

<th>Keterangan</th>

<th>Pemasukan</th>

<th>Pengeluaran</th>

</tr>

</thead>

<tbody>

<?php

$data=mysqli_query($conn,"
SELECT
tanggal,
'Penjualan' AS ket,
total,
0 AS keluar
FROM transaksi
WHERE DATE(tanggal)
BETWEEN '$mulai' AND '$sampai'

UNION ALL

SELECT
tanggal,
keterangan,
0,
jumlah
FROM pengeluaran
WHERE DATE(tanggal)
BETWEEN '$mulai' AND '$sampai'

ORDER BY tanggal ASC
");

while($d=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= date('d-m-Y',strtotime($d['tanggal'])); ?></td>

<td><?= $d['ket']; ?></td>

<td>
<?= $d['total'] != 0 ? "Rp ".number_format($d['total'],0,',','.') : "-"; ?>
</td>

<td>
<?= $d['keluar'] != 0 ? "Rp ".number_format($d['keluar'],0,',','.') : "-"; ?>
</td>

</tr>

<?php } ?>

</tbody>

</table>

<script>
window.print();
</script>

</body>
</html>