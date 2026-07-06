<?php

session_start();

if(!isset($_SESSION['username'])){
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM barang WHERE id_barang='$id'");

echo "
<script>

alert('Barang berhasil dihapus');

window.location='barang.php';

</script>
";

?>