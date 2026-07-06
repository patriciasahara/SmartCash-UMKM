<?php

session_start();

if(!isset($_SESSION['username'])){
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";
include "../templates/header.php";
include "../templates/sidebar.php";

?>

<div class="content">

<div class="d-flex justify-content-between align-items-center mb-3">

<h2>Data Transaksi</h2>

<a href="tambah_transaksi.php" class="btn btn-primary">

<i class="fa-solid fa-plus"></i>

Transaksi Baru

</a>

</div>

<div class="card shadow">

<div class="card-body">

<table class="table table-hover align-middle">

<thead class="table-primary">

<tr>

<th>No</th>
<th>Tanggal</th>
<th>Barang</th>
<th>Jumlah</th>
<th>Total</th>
<th>Kasir</th>
<th width="180">Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

$query=mysqli_query($conn,"
SELECT
transaksi.*,
detail_transaksi.jumlah,
detail_transaksi.subtotal,
barang.nama_barang,
user.username

FROM transaksi

JOIN detail_transaksi
ON transaksi.id_transaksi=detail_transaksi.id_transaksi

JOIN barang
ON detail_transaksi.id_barang=barang.id_barang

JOIN user
ON transaksi.id_user=user.id_user

ORDER BY transaksi.id_transaksi DESC

");

while($d=mysqli_fetch_assoc($query)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= date('d-m-Y',strtotime($d['tanggal'])); ?></td>

<td><?= $d['nama_barang']; ?></td>

<td><?= $d['jumlah']; ?></td>

<td>Rp <?= number_format($d['subtotal'],0,',','.'); ?></td>

<td><?= $d['username']; ?></td>

<td>

<a
href="hapus_transaksi.php?id=<?= $d['id_transaksi']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin membatalkan transaksi ini?')">

<i class="fa-solid fa-trash"></i>
Hapus

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

<?php

include "../templates/footer.php";

?>