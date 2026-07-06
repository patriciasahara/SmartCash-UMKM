<?php

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM pengeluaran WHERE id_pengeluaran='$id'"));

if(isset($_POST['update'])){

    $keterangan = $_POST['keterangan'];
    $jumlah = $_POST['jumlah'];

    mysqli_query($conn,"
    UPDATE pengeluaran
    SET
    keterangan='$keterangan',
    jumlah='$jumlah'
    WHERE id_pengeluaran='$id'
    ");

    echo "<script>
    alert('Data berhasil diupdate!');
    window.location='pengeluaran.php';
    </script>";

}

include "../templates/header.php";
include "../templates/sidebar.php";
?>

<div class="content">

<h2>Edit Pengeluaran</h2>

<div class="card shadow">

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>Keterangan</label>

<input
type="text"
name="keterangan"
class="form-control"
value="<?= $data['keterangan'];?>"
required>

</div>

<div class="mb-3">

<label>Jumlah</label>

<input
type="number"
name="jumlah"
class="form-control"
value="<?= $data['jumlah'];?>"
required>

</div>

<button
name="update"
class="btn btn-warning">

Update

</button>

<a
href="pengeluaran.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

<?php
include "../templates/footer.php";
?>