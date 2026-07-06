<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<div style="
width:250px;
background:#0d47a1;
color:white;
min-height:100vh;
">

    <h3 class="text-center py-4">
        SmartCash
    </h3>

    <a href="../admin/dashboard.php"
    class="d-block px-4 py-2 mb-2 text-decoration-none text-white <?= ($currentPage=='dashboard.php') ? 'bg-primary rounded' : ''; ?>">
        <i class="fa-solid fa-house me-2"></i>
        Dashboard
    </a>

    <a href="../admin/barang.php"
    class="d-block px-4 py-2 mb-2 text-decoration-none text-white <?= ($currentPage=='barang.php' || $currentPage=='tambah_barang.php' || $currentPage=='edit_barang.php') ? 'bg-primary rounded' : ''; ?>">
        <i class="fa-solid fa-box me-2"></i>
        Barang
    </a>

    <a href="../admin/transaksi.php"
    class="d-block px-4 py-2 mb-2 text-decoration-none text-white <?= ($currentPage=='transaksi.php' || $currentPage=='tambah_transaksi.php' || $currentPage=='edit_transaksi.php') ? 'bg-primary rounded' : ''; ?>">
        <i class="fa-solid fa-cart-shopping me-2"></i>
        Transaksi
    </a>

    <a href="../admin/pengeluaran.php"
    class="d-block px-4 py-2 mb-2 text-decoration-none text-white <?= ($currentPage=='pengeluaran.php' || $currentPage=='tambah_pengeluaran.php' || $currentPage=='edit_pengeluaran.php') ? 'bg-primary rounded' : ''; ?>">
        <i class="fa-solid fa-wallet me-2"></i>
        Pengeluaran
    </a>

    <a href="../admin/laporan.php"
    class="d-block px-4 py-2 mb-2 text-decoration-none text-white <?= ($currentPage=='laporan.php') ? 'bg-primary rounded' : ''; ?>">
        <i class="fa-solid fa-chart-line me-2"></i>
        Laporan
    </a>

    <hr class="text-light">

    <a href="../logout.php"
    class="d-block px-4 py-2 text-decoration-none text-danger">
        <i class="fa-solid fa-right-from-bracket me-2"></i>
        Logout
    </a>

</div>