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

        <h2>Data Barang</h2>

        <a href="tambah_barang.php" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i>
            Tambah Barang
        </a>

    </div>

    <div class="card shadow">

        <div class="card-body">

            <table class="table table-hover align-middle">

                <thead class="table-primary">

                    <tr>

                        <th width="60">No</th>
                        <th>Nama Barang</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th width="180">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                $no = 1;

                $data = mysqli_query($conn,"SELECT * FROM barang ORDER BY id_barang DESC");

                while($d = mysqli_fetch_array($data)){

                ?>

                    <tr>

                        <td><?= $no++; ?></td>

                        <td><?= $d['nama_barang']; ?></td>

                        <td>Rp <?= number_format($d['harga'],0,',','.'); ?></td>

                        <td><?= $d['stok']; ?> pcs</td>

                        <td>

                            <a href="edit_barang.php?id=<?= $d['id_barang']; ?>"
                            class="btn btn-warning btn-sm">

                                <i class="fa-solid fa-pen"></i>
                                Edit

                            </a>

                            <a href="hapus_barang.php?id=<?= $d['id_barang']; ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin ingin menghapus barang ini?')">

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