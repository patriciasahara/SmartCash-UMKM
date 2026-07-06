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

<h2>Data Pengeluaran</h2>

<a href="tambah_pengeluaran.php" class="btn btn-primary">

<i class="fa-solid fa-plus"></i>

Tambah Pengeluaran

</a>

</div>

<div class="card shadow">

<div class="card-body">

<table class="table table-hover">

<thead class="table-primary">

<tr>

<th>No</th>
<th>Tanggal</th>
<th>Keterangan</th>
<th>Jumlah</th>
<th>Dicatat Oleh</th>
<th width="170">Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

$query=mysqli_query($conn,"
SELECT pengeluaran.*, user.username
FROM pengeluaran
JOIN user
ON pengeluaran.id_user=user.id_user
ORDER BY id_pengeluaran DESC
");

while($d=mysqli_fetch_assoc($query)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= date('d-m-Y',strtotime($d['tanggal'])); ?></td>

<td><?= $d['keterangan']; ?></td>

<td>Rp <?= number_format($d['jumlah'],0,',','.'); ?></td>

<td><?= $d['username']; ?></td>

<td>

<a href="edit_pengeluaran.php?id=<?= $d['id_pengeluaran']; ?>"
class="btn btn-warning btn-sm">

<i class="fa-solid fa-pen"></i>

Edit

</a>

<a
href="hapus_pengeluaran.php?id=<?= $d['id_pengeluaran']; ?>"
onclick="return confirm('Yakin ingin menghapus data ini?')"
class="btn btn-danger btn-sm">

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