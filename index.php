<?php
include 'koneksi.php';

// LOGIKA HAPUS BARANG
if (isset($_GET['action']) && $_GET['action'] == 'hapus') {
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM barang WHERE id_barang='$id'");
    header("location:index.php?page=produk");
    exit();
}

$page = $_GET['page'] ?? 'produk'; 
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>POLGANMART - Dashboard</title>
    <style>
        body { margin: 0; font-family: 'Segoe UI', Arial; background: #f4f7f6; display: flex; }
        .sidebar { width: 230px; height: 100vh; background: #2c3e50; color: white; position: fixed; }
        .sidebar h2 { text-align: center; padding: 25px 0; background: #1a252f; margin: 0; font-size: 20px; }
        .sidebar a { display: block; color: #bdc3c7; padding: 15px 20px; text-decoration: none; border-bottom: 1px solid #34495e; font-size: 14px; }
        .sidebar a:hover { background: #34495e; color: white; }
        .main { flex: 1; margin-left: 230px; }
        .header { height: 60px; background: white; padding: 0 30px; display: flex; justify-content: flex-end; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .content { padding: 30px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: center; font-size: 14px; }
        th { background: #f8f8f8; }
        .btn-login { background: #3498db; color: white; padding: 5px 15px; border-radius: 20px; text-decoration: none; font-size: 12px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>POLGANMART</h2>
        <a href="index.php?page=home">Home</a>
        <a href="index.php?page=produk">List Produk</a>
        <a href="index.php?page=customer">Customer</a>
        <a href="index.php?page=transaksi">Transaksi</a>
        <a href="index.php?page=laporan">Laporan</a>
    </div>

    <div class="main">
        <div class="header"><a href="login.php" class="btn-login">Login Admin</a></div>
        <div class="content">
            <div class="card">
                
                <?php if ($page == 'produk') { ?>
                    <h3>Daftar Barang</h3>
                    <table>
                        <tr><th>No</th><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
                        <?php 
                        $no = 1;
                        $res = mysqli_query($conn, "SELECT * FROM barang");
                        if ($res) {
                            while ($r = mysqli_fetch_assoc($res)) { ?>
                                <tr>
                                    <td><?=$no++?></td><td><?=$r['kode_barang']?></td><td><?=$r['nama_barang']?></td>
                                    <td><?=$r['kategori']?></td><td>Rp <?=number_format($r['harga'])?></td><td><?=$r['stok']?></td>
                                    <td><a href="index.php?action=hapus&id=<?=$r['id_barang']?>" style="color:red; text-decoration:none;" onclick="return confirm('Hapus?')">Hapus</a></td>
                                </tr>
                            <?php } 
                        } else { echo "<tr><td colspan='7'>Gagal mengambil data produk.</td></tr>"; } ?>
                    </table>

                <?php } elseif ($page == 'customer') { ?>
                    <h3>Data Pelanggan</h3>
                    <table>
                        <tr><th>No</th><th>Kode</th><th>Nama</th><th>Alamat</th><th>No HP</th></tr>
                        <?php 
                        $no = 1;
                        $res = mysqli_query($conn, "SELECT * FROM pelanggan");
                        if ($res) {
                            while ($r = mysqli_fetch_assoc($res)) { ?>
                                <tr><td><?=$no++?></td><td><?=$r['kode_pelanggan']?></td><td><?=$r['nama_pelanggan']?></td><td><?=$r['alamat']?></td><td><?=$r['no_hp']?></td></tr>
                            <?php } 
                        } else { echo "<tr><td colspan='5'>Tabel pelanggan belum ada.</td></tr>"; } ?>
                    </table>

                <?php } elseif ($page == 'transaksi') { ?>
                    <h3>Riwayat Transaksi</h3>
                    <table>
                        <tr><th>No</th><th>Tanggal</th><th>ID Barang</th><th>Jumlah</th><th>Total Bayar</th></tr>
                        <?php 
                        $no = 1;
                        $res = mysqli_query($conn, "SELECT * FROM transaksi");
                        // FIX: Cek apakah query berhasil
                        if ($res && mysqli_num_rows($res) > 0) {
                            while ($r = mysqli_fetch_assoc($res)) { ?>
                                <tr><td><?=$no++?></td><td><?=$r['tgl_transaksi']?></td><td><?=$r['id_barang']?></td><td><?=$r['jumlah']?></td><td>Rp <?=number_format($r['total_bayar'])?></td></tr>
                            <?php } 
                        } else {
                            echo "<tr><td colspan='5'>Belum ada data transaksi atau tabel belum dibuat.</td></tr>";
                        } ?>
                    </table>

                <?php } elseif ($page == 'laporan') { ?>
                    <h3>Laporan Penjualan</h3>
                    <?php 
                    $q = mysqli_query($conn, "SELECT SUM(total_bayar) as total, COUNT(id_transaksi) as jml FROM transaksi");
                    // FIX: Cek jika query berhasil dan data ada
                    $data = ($q) ? mysqli_fetch_assoc($q) : null;
                    $total_pendapatan = $data['total'] ?? 0;
                    $total_transaksi = $data['jml'] ?? 0;
                    ?>
                    <div style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin-top: 10px;">
                        <p>Total Transaksi: <b><?= $total_transaksi ?> Kali</b></p>
                        <p>Total Pendapatan: <b>Rp <?= number_format($total_pendapatan) ?></b></p>
                    </div>

                <?php } else { ?>
                    <h2>Selamat Datang di POLGANMART</h2>
                    <p>Silahkan pilih menu di samping.</p>
                <?php } ?>

            </div>
        </div>
    </div>
</body>
</html>