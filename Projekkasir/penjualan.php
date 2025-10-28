<?php
// === Koneksi Database ===
$koneksi = mysqli_connect("localhost", "root", "", "db_penjualan");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// === Simpan Transaksi ===
if (isset($_POST['simpan'])) {
    $id_produk = $_POST['id_produk'];
    $jumlah = (int)$_POST['jumlah'];
    $tanggal = date("Y-m-d"); // 🔹 otomatis tanggal hari ini

    // Ambil data produk
    $q_produk = mysqli_query($koneksi, "SELECT * FROM tb_produk WHERE id_produk='$id_produk'");
    $produk = mysqli_fetch_assoc($q_produk);

    if ($produk && $jumlah <= $produk['stok']) {
        $subtotal = $produk['harga'] * $jumlah;
        $kategori = $produk['kategori'];
        $nama_produk = $produk['nama_produk'];

        // Kurangi stok produk
        mysqli_query($koneksi, "UPDATE tb_produk SET stok = stok - $jumlah WHERE id_produk='$id_produk'");

        // 🔹 Tambah transaksi baru (tidak digabung)
        mysqli_query($koneksi, "INSERT INTO tb_penjualan (tanggal_penjualan, kategori, nama_produk, jumlah, subtotal)
                                VALUES ('$tanggal', '$kategori', '$nama_produk', '$jumlah', '$subtotal')");

        echo "<script>window.location='penjualan.php';</script>";
    } else {
        echo "<script>alert('Jumlah melebihi stok atau produk tidak ditemukan!');</script>";
    }
}

// === Hapus Transaksi dan kembalikan stok ===
if (isset($_GET['hapus'])) {
    $id_penjualan = $_GET['hapus'];

    // Ambil data transaksi untuk mengembalikan stok
    $q = mysqli_query($koneksi, "SELECT nama_produk, jumlah FROM tb_penjualan WHERE id_penjualan='$id_penjualan'");
    $trans = mysqli_fetch_assoc($q);

    if ($trans) {
        $q_produk = mysqli_query($koneksi, "SELECT id_produk FROM tb_produk WHERE nama_produk='{$trans['nama_produk']}'");
        $prod = mysqli_fetch_assoc($q_produk);

        if ($prod) {
            mysqli_query($koneksi, "UPDATE tb_produk SET stok = stok + {$trans['jumlah']} WHERE id_produk='{$prod['id_produk']}'");
        }
    }

    // Hapus transaksi
    mysqli_query($koneksi, "DELETE FROM tb_penjualan WHERE id_penjualan='$id_penjualan'");

    echo "<script>window.location='penjualan.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Transaksi Penjualan</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg,#007BFF,#00C6FF);
    min-height:100vh;
    margin:0;
    display:flex;
    justify-content:center;
    align-items:flex-start;
    padding:40px;
}
.container {
    background:#fff;
    width:90%;
    max-width:950px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
    padding:30px 40px 100px;
    position:relative;
}
.back-btn {
    position:absolute;
    top:25px;
    right:35px;
    background:#007BFF;
    color:#fff;
    padding:8px 15px;
    border-radius:8px;
    text-decoration:none;
    font-weight:bold;
}
h2 {
    text-align:center;
    color:#007BFF;
    margin-bottom:25px;
}
form {
    display:flex;
    gap:10px;
    justify-content:center;
    margin-bottom:30px;
}
select,input {
    flex:1 1 200px;
    padding:10px 15px;
    border-radius:10px;
    border:1px solid #ccc;
}
button {
    background:#007BFF;
    color:#fff;
    border:none;
    padding:10px 20px;
    border-radius:10px;
    font-weight:bold;
    cursor:pointer;
}
button:hover { background:#0056b3; }
table {
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}
thead th {
    background:#007BFF;
    color:#fff;
}
th, td {
    padding:12px;
    text-align:center;
    border-bottom:1px solid #ddd;
}
.hapus-btn {
    background:#dc3545;
    color:#fff;
    border:none;
    border-radius:8px;
    padding:5px 12px;
    cursor:pointer;
    font-weight:bold;
}
.hapus-btn:hover { background:#a71d2a; }
.struk-btn {
    position:absolute;
    bottom:25px;
    right:35px;
    background:#28a745;
    color:#fff;
    padding:10px 20px;
    border-radius:10px;
    text-decoration:none;
    font-weight:bold;
}
.total-box {
    margin-top:20px;
    text-align:right;
    font-size:18px;
    font-weight:bold;
    color:#007BFF;
}
</style>
</head>
<body>
<div class="container">
    <a href="dashboard.php" class="back-btn">🏠 Kembali Ke Dashboard</a>
    <h2>🛒 Transaksi Penjualan</h2>

    <!-- Form Transaksi -->
    <form method="post">
        <select name="id_produk" required>
            <option value="">-- Pilih Produk --</option>
            <?php
            $produk = mysqli_query($koneksi, "SELECT * FROM tb_produk ORDER BY kategori ASC, nama_produk ASC");
            while ($p = mysqli_fetch_assoc($produk)) {
                echo "<option value='{$p['id_produk']}'>{$p['kategori']} - {$p['nama_produk']} (Rp ".number_format($p['harga'],0,',','.').", Stok: {$p['stok']})</option>";
            }
            ?>
        </select>
        <input type="number" name="jumlah" placeholder="Jumlah" min="1" required>
        <button type="submit" name="simpan">💾 Simpan Transaksi</button>
    </form>

    <!-- Tabel Transaksi -->
    <?php
    $data = mysqli_query($koneksi, "SELECT * FROM tb_penjualan ORDER BY id_penjualan ASC");
    if (mysqli_num_rows($data) > 0) {
        echo "<table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Nama Produk</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>";
        while ($d = mysqli_fetch_assoc($data)) {
            echo "<tr>
                    <td>{$d['id_penjualan']}</td>
                    <td>{$d['tanggal_penjualan']}</td>
                    <td>{$d['kategori']}</td>
                    <td>{$d['nama_produk']}</td>
                    <td>{$d['jumlah']}</td>
                    <td>Rp " . number_format($d['subtotal'], 0, ',', '.') . "</td>
                    <td>
                        <a href='?hapus={$d['id_penjualan']}' onclick=\"return confirm('Yakin hapus transaksi ini?')\">
                            <button class='hapus-btn'>🗑 Hapus</button>
                        </a>
                    </td>
                  </tr>";
        }
        echo "</tbody></table>";

        // 🔹 Hitung total keuntungan hari ini
        $tanggal_hari_ini = date("Y-m-d");
        $total_hari_ini = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(subtotal) as total FROM tb_penjualan WHERE DATE(tanggal_penjualan)='$tanggal_hari_ini'"))['total'] ?? 0;

        echo "<div class='total-box'>💰 Total Keuntungan Hari Ini: Rp " . number_format($total_hari_ini, 0, ',', '.') . "</div>";
    } else {
        echo "<p style='text-align:center;color:gray;'>Belum ada transaksi.</p>";
    }
    ?>
    <a href="struk.php" class="struk-btn">🧾 Lihat Struk</a>
</div>
</body>
</html>
