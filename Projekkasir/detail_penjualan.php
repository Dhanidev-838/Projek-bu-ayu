<?php
include 'confg.php'; // koneksi ke database
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Barang Masuk & Keluar</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #007BFF, #00C6FF);
    min-height: 100vh;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 40px;
}

.container {
    background: #fff;
    width: 90%;
    max-width: 950px;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    padding: 30px 40px 100px;
    position: relative;
}

.back-btn {
    position: absolute;
    top: 25px;
    right: 35px;
    background: #007BFF;
    color: #fff;
    padding: 8px 15px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}
.back-btn:hover {
    background: #0056b3;
}

h2 {
    text-align: center;
    color: #007BFF;
    margin-bottom: 25px;
}

.card {
    background: #f8faff;
    border-radius: 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    padding: 40px;
    margin-bottom: 30px;
}

.card h3 {
    color: #007BFF;
    margin-bottom: 15px;
    text-align: center;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th, td {
    border-bottom: 1px solid #ddd;
    padding: 10px;
    text-align: center;
}

thead th {
    background-color: #007BFF;
    color: white;
}

tr:hover {
    background-color: #f2f2f2;
}

.total-box {
    text-align: right;
    font-size: 18px;
    font-weight: bold;
    color: #007BFF;
    margin-top: 15px;
}
</style>
</head>
<body>

<div class="container">
    <a href="dashboard.php" class="back-btn">🏠 Kembali ke Dashboard</a>
    <h2>📦 Manajemen Barang Masuk & Keluar</h2>

    <!-- CARD BARANG MASUK -->
    <div class="card">
        <h3>📥 Barang Masuk</h3>
        <?php
        $barang_masuk = mysqli_query($koneksi, "SELECT * FROM tb_produk ORDER BY tanggal_input DESC");
        if (mysqli_num_rows($barang_masuk) > 0) {
            echo "<table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th>Tanggal Input</th>
                        </tr>
                    </thead>
                    <tbody>";
            $no = 1;
            while ($row = mysqli_fetch_assoc($barang_masuk)) {
                echo "<tr>
                        <td>{$no}</td>
                        <td>{$row['nama_produk']}</td>
                        <td>{$row['kategori']}</td>
                        <td>{$row['stok']}</td>
                        <td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
                        <td>" . date('d-m-Y H:i', strtotime($row['tanggal_input'])) . "</td>
                      </tr>";
                $no++;
            }
            echo "</tbody></table>";
        } else {
            echo "<p style='color:#777;text-align:center;'>Belum ada data barang masuk.</p>";
        }
        ?>
    </div>

    <!-- CARD BARANG KELUAR -->
    <div class="card">
        <h3>📤 Barang Keluar</h3>
        <?php
        $barang_keluar = mysqli_query($koneksi, "SELECT * FROM tb_penjualan ORDER BY tanggal_penjualan DESC");
        if (mysqli_num_rows($barang_keluar) > 0) {
            echo "<table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Tanggal Penjualan</th>
                        </tr>
                    </thead>
                    <tbody>";
            $no = 1;
            while ($row = mysqli_fetch_assoc($barang_keluar)) {
                echo "<tr>
                        <td>{$no}</td>
                        <td>{$row['nama_produk']}</td>
                        <td>{$row['kategori']}</td>
                        <td>{$row['jumlah']}</td>
                        <td>Rp " . number_format($row['subtotal'], 0, ',', '.') . "</td>
                        <td>" . date('d-m-Y', strtotime($row['tanggal_penjualan'])) . "</td>
                      </tr>";
                $no++;
            }
            echo "</tbody></table>";

            // 🔹 Hitung total keuntungan hari ini
            $tanggal_hari_ini = date("Y-m-d");
            $total_hari_ini = mysqli_fetch_assoc(
                mysqli_query($koneksi, "SELECT SUM(subtotal) AS total FROM tb_penjualan WHERE DATE(tanggal_penjualan) = '$tanggal_hari_ini'")
            )['total'] ?? 0;

            echo "<div class='total-box'>💰 Total Keuntungan Hari Ini: Rp " . number_format($total_hari_ini, 0, ',', '.') . "</div>";
        } else {
            echo "<p style='color:#777;text-align:center;'>Belum ada data barang keluar.</p>";
        }
        ?>
    </div>
</div>

</body>
</html>
