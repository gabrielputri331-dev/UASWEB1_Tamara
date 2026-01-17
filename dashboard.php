<?php
session_start();
include "koneksi.php"; // Menghubungkan ke database
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard POLGANMART</title>
    <style>
        body { margin: 0; font-family: Arial; background: #f4f4f4; }
        .sidebar { width: 220px; height: 100vh; background: #2c3e50; color: white; position: fixed; top: 0; left: 0; }
        .sidebar h2 { text-align: center; padding: 20px 0; border-bottom: 1px solid rgba(255, 255, 255, 0.2); }
        .sidebar a { display: block; color: white; padding: 12px 20px; text-decoration: none; }
        .sidebar a:hover { background: #34495e; }
        
        .header { 
            height: 60px; background: white; padding: 0 20px; 
            margin-left: 220px; display: flex; justify-content: flex-end; 
            align-items: center; border-bottom: 1px solid #ddd; 
        }
 
        .profile-btn { cursor: pointer; padding: 8px 15px; border-radius: 20px; background: #3498db; color: white; }
        .dropdown { position: relative; display: inline-block; }
        .dropdown-content { 
            display: none; position: absolute; right: 0; background: white; 
            min-width: 150px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2); border-radius: 5px; 
        }
        .dropdown-content a { display: block; padding: 10px; text-decoration: none; color: #333; }
        .dropdown-content a:hover { background: #f0f0f0; }
        .content { margin-left: 220px; padding: 20px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        table, th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>POLGANMART</h2>
        <a href="index.php">Home</a>
        <a href="index.php?page=produk">List Produk</a>
        <a href="index.php?page=customer">Customer</a>
        <a href="#">Transaksi</a>
        <a href="#">Laporan</a>
    </div>

    <div class="header">
        <div class="dropdown">
            <div class="profile-btn" onclick="toggleMenu()">Admin ▾</div>
            <div class="dropdown-content" id="profileMenu">
                <a href="?page=profile">My Profile</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>

    <div class="content">
        <?php
        $page = $_GET['page'] ?? 'home';
        
        if ($page == 'produk') {
            echo "<h2>Daftar Produk dari Database</h2>";
            echo "<table>
                    <tr><th>ID</th><th>Nama Produk</th><th>Harga</th><th>Stok</th></tr>";
            
            $query = mysqli_query($conn, "SELECT * FROM produk");
            while ($row = mysqli_fetch_assoc($query)) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['nama_produk']}</td>
                        <td>Rp " . number_format($row['harga']) . "</td>
                        <td>{$row['stok']}</td>
                      </tr>";
            }
            echo "</table>";
        } else {
            echo "<h2>Selamat Datang di Dashboard POLGANMART</h2>";
            echo "<p>Silahkan pilih menu di samping untuk mengelola data.</p>";
        }
        ?>
    </div>

    <script>
        function toggleMenu() {
            var menu = document.getElementById("profileMenu");
            menu.style.display = (menu.style.display === "block") ? "none" : "block";
        }
        window.onclick = function(event) {
            if (!event.target.matches('.profile-btn')) {
                document.getElementById("profileMenu").style.display = "none";
            }
        }
    </script>
</body>
</html>