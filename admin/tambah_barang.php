<?php

session_start();

include "../koneksi.php";

if(isset($_POST['simpan'])){

    $nama=$_POST['nama_barang'];
    $harga=$_POST['harga'];
    $stok=$_POST['stok'];

    mysqli_query($conn,"INSERT INTO barang
    VALUES(
    '',
    '$nama',
    '$harga',
    '$stok'
    )");

    header("Location: barang.php");

}

include "../templates/header.php";
include "../templates/sidebar.php";

?>

<div class="content">

<h2>Tambah Barang</h2>

<form method="POST">

<div class="mb-3">

<label>Nama Barang</label>

<input
type="text"
name="nama_barang"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Harga</label>

<input
type="number"
name="harga"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Stok</label>

<input
type="number"
name="stok"
class="form-control"
required>

</div>

<button
class="btn btn-success"
name="simpan">

Simpan

</button>

<a
href="barang.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

<?php

include "../templates/footer.php";

?>