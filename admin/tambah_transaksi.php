<?php

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";

if (isset($_POST['simpan'])) {

    $tanggal   = date("Y-m-d H:i:s");
    $id_barang = $_POST['id_barang'];
    $jumlah    = $_POST['jumlah'];

    // Ambil data barang
    $barang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM barang WHERE id_barang='$id_barang'"));

    $harga = $barang['harga'];
    $stok  = $barang['stok'];

    // Cek stok
    if ($jumlah > $stok) {
        echo "<script>
            alert('Stok barang tidak mencukupi!');
            window.location='tambah_transaksi.php';
        </script>";
        exit;
    }

    $subtotal = $harga * $jumlah;

    // Ambil user login
    $username = $_SESSION['username'];

    $user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM user WHERE username='$username'"));

    $id_user = $user['id_user'];

    // Simpan transaksi
    mysqli_query($conn, "INSERT INTO transaksi(tanggal,total,id_user)
    VALUES('$tanggal','$subtotal','$id_user')");

    $id_transaksi = mysqli_insert_id($conn);

    // Simpan detail transaksi
    mysqli_query($conn, "INSERT INTO detail_transaksi(id_transaksi,id_barang,jumlah,subtotal)
    VALUES('$id_transaksi','$id_barang','$jumlah','$subtotal')");

    // Update stok
    $stokBaru = $stok - $jumlah;

    mysqli_query($conn, "UPDATE barang
    SET stok='$stokBaru'
    WHERE id_barang='$id_barang'");

    echo "<script>
        alert('Transaksi berhasil!');
        window.location='transaksi.php';
    </script>";
}

include "../templates/header.php";
include "../templates/sidebar.php";

?>

<div class="content">

    <h2>Transaksi Baru</h2>

    <div class="card shadow">

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Barang</label>

                    <select name="id_barang" id="barang" class="form-control" required>

                        <option value="">-- Pilih Barang --</option>

                        <?php

                        $data = mysqli_query($conn, "SELECT * FROM barang");

                        while ($d = mysqli_fetch_assoc($data)) {

                        ?>

                            <option
                                value="<?= $d['id_barang']; ?>"
                                data-harga="<?= $d['harga']; ?>">

                                <?= $d['nama_barang']; ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">Harga</label>

                    <input
                        type="text"
                        id="harga"
                        class="form-control"
                        readonly>

                </div>

                <div class="mb-3">

                    <label class="form-label">Jumlah</label>

                    <input
                        type="number"
                        name="jumlah"
                        id="jumlah"
                        class="form-control"
                        min="1"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Subtotal</label>

                    <input
                        type="text"
                        id="subtotal"
                        class="form-control"
                        readonly>

                </div>

                <button
                    type="submit"
                    name="simpan"
                    class="btn btn-success">

                    <i class="fa-solid fa-floppy-disk"></i>
                    Simpan

                </button>

                <a href="transaksi.php" class="btn btn-secondary">

                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

<script>

const barang = document.getElementById("barang");
const harga = document.getElementById("harga");
const jumlah = document.getElementById("jumlah");
const subtotal = document.getElementById("subtotal");

function hitung() {

    let h = parseInt(
        barang.options[barang.selectedIndex]?.dataset.harga || 0
    );

    let j = parseInt(jumlah.value || 0);

    harga.value = "Rp " + h.toLocaleString('id-ID');

    subtotal.value = "Rp " + (h * j).toLocaleString('id-ID');

}

barang.addEventListener("change", hitung);
jumlah.addEventListener("keyup", hitung);
jumlah.addEventListener("change", hitung);

</script>

<?php
include "../templates/footer.php";
?>