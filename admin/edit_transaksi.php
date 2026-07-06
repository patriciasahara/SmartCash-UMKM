<?php

session_start();

if(!isset($_SESSION['username'])){
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM barang WHERE id_barang='$id'");
$d = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $nama = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    mysqli_query($conn,"UPDATE barang SET
        nama_barang='$nama',
        harga='$harga',
        stok='$stok'
        WHERE id_barang='$id'
    ");

    echo "
    <script>
        alert('Data berhasil diupdate');
        window.location='barang.php';
    </script>
    ";

}

include "../templates/header.php";
include "../templates/sidebar.php";

?>

<div class="content">

<div class="card shadow">

<div class="card-header bg-warning text-dark">

<h4>Edit Barang</h4>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>Nama Barang</label>

<input
type="text"
name="nama_barang"
class="form-control"
value="<?= $d['nama_barang']; ?>"
required>

</div>

<div class="mb-3">

<label>Harga</label>

<input
type="number"
name="harga"
class="form-control"
value="<?= $d['harga']; ?>"
required>

</div>

<div class="mb-3">

<label>Stok</label>

<input
type="number"
name="stok"
class="form-control"
value="<?= $d['stok']; ?>"
required>

</div>

<button
type="submit"
name="update"
class="btn btn-warning">

<i class="fa-solid fa-floppy-disk"></i>

Update

</button>

<a
href="barang.php"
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