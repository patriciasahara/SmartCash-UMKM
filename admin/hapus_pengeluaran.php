<?php

include "../koneksi.php";

$id = $_GET['id'];

mysqli_query($conn,
"DELETE FROM pengeluaran WHERE id_pengeluaran='$id'");

echo "<script>
alert('Data berhasil dihapus!');
window.location='pengeluaran.php';
</script>";

?>