<?php

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";

if (isset($_POST['simpan'])) {

    $tanggal    = date("Y-m-d H:i:s");
    $keterangan = $_POST['keterangan'];
    $jumlah     = $_POST['jumlah'];

    $username = $_SESSION['username'];

    $user = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT * FROM user WHERE username='$username'"));

    $id_user = $user['id_user'];

    mysqli_query($conn, "INSERT INTO pengeluaran
    (tanggal,keterangan,jumlah,id_user)
    VALUES
    ('$tanggal','$keterangan','$jumlah','$id_user')");

    echo "<script>
        alert('Data pengeluaran berhasil disimpan!');
        window.location='pengeluaran.php';
    </script>";
}

include "../templates/header.php";
include "../templates/sidebar.php";

?>

<div class="content">

    <h2>Tambah Pengeluaran</h2>

    <div class="card shadow">

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>

                    <input
                        type="text"
                        name="keterangan"
                        class="form-control"
                        placeholder="Contoh : Beli Plastik"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Jumlah Pengeluaran</label>

                    <input
                        type="number"
                        name="jumlah"
                        class="form-control"
                        placeholder="Masukkan nominal"
                        required>

                </div>

                <button
                    type="submit"
                    name="simpan"
                    class="btn btn-success">

                    <i class="fa-solid fa-floppy-disk"></i>
                    Simpan

                </button>

                <a
                    href="pengeluaran.php"
                    class="btn btn-secondary">

                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

<?php
include "../templates/footer.php";
?>