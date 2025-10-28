<?php include 'confg.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Produk</title>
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
        width: 95%;
        max-width: 1100px;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        padding: 30px 40px 100px;
        position: relative;
        animation: fadeIn 0.8s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .back-btn {
        position: absolute;
        top: 25px;
        right: 35px;
        background-color: #007BFF;
        color: white;
        padding: 8px 15px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        transition: background 0.3s;
    }

    .back-btn:hover {
        background-color: #0056b3;
    }

    h2 {
        text-align: center;
        color: #007BFF;
        margin-bottom: 25px;
    }

    form {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: center;
        margin-bottom: 25px;
    }

    input, select {
        flex: 1 1 200px;
        padding: 10px 15px;
        border-radius: 10px;
        border: 1px solid #ccc;
        transition: all 0.3s;
        font-size: 14px;
    }

    input:focus, select:focus {
        border-color: #007BFF;
        box-shadow: 0 0 6px rgba(0,123,255,0.4);
        outline: none;
    }

    button {
        background-color: #007BFF;
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: bold;
        cursor: pointer;
        transition: background 0.3s;
    }

    button:hover {
        background-color: #0056b3;
    }

    .table-container {
        max-height: 400px;
        overflow-y: auto;
        border-radius: 10px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    thead th {
        position: sticky;
        top: 0;
        background-color: #007BFF;
        color: white;
        z-index: 2;
    }

    th, td {
        padding: 12px;
        text-align: center;
        border-bottom: 1px solid #ddd;
    }

    tr:hover {
        background-color: #f2f2f2;
    }

    .delete-btn {
        background-color: #dc3545;
        color: white;
        padding: 6px 12px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: bold;
        transition: background 0.3s;
    }

    .delete-btn:hover {
        background-color: #a71d2a;
    }

    .reset-all-btn {
        position: absolute;
        right: 40px;
        bottom: 25px;
        background-color: #dc3545;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: bold;
        cursor: pointer;
        transition: background 0.3s;
    }

    .reset-all-btn:hover {
        background-color: #a71d2a;
    }

    @media (max-width: 768px) {
        form {
            flex-direction: column;
            align-items: stretch;
        }

        input, select, button {
            width: 100%;
        }

        th, td {
            font-size: 13px;
        }

        .back-btn, .reset-all-btn {
            position: static;
            display: block;
            margin: 10px auto;
            text-align: center;
        }
    }
</style>
</head>
<body>

<div class="container">
    <a href="dashboard.php" class="back-btn">🏠 Kembali ke Dashboard</a>
    <h2>📦 Data Produk</h2>

    <!-- Form tambah produk -->
    <form method="post">
        <input type="text" name="nama_produk" placeholder="Nama Produk" required>
        <select name="kategori" required>
            <option value="">-- Pilih Kategori --</option>
            <option value="Minuman">🧃 Minuman</option>
            <option value="Makanan Ringan">🍪 Makanan Ringan</option>
            <option value="Makanan Berat">🍛 Makanan Berat</option>
        </select>
        <input type="number" name="harga" placeholder="Harga" required>
        <input type="number" name="stok" placeholder="Stok" required>
        <button type="submit" name="simpan">💾 Simpan</button>
    </form>

    <?php
    // Tambah produk baru
    if (isset($_POST['simpan'])) {
        $nama = $_POST['nama_produk'];
        $kategori = $_POST['kategori'];
        $harga = $_POST['harga'];
        $stok = $_POST['stok'];

        mysqli_query($koneksi, "INSERT INTO tb_produk (nama_produk, kategori, harga, stok, tanggal_input)
                                VALUES ('$nama', '$kategori', '$harga', '$stok', NOW())");
        echo "<script>alert('✅ Produk berhasil ditambahkan!'); window.location='produk.php';</script>";
    }

    // Hapus produk
    if (isset($_GET['hapus'])) {
        $id = $_GET['hapus'];
        mysqli_query($koneksi, "DELETE FROM tb_produk WHERE id_produk='$id'");
        echo "<script>alert('🗑 Produk berhasil dihapus!'); window.location='produk.php';</script>";
    }

    // Reset semua produk
    if (isset($_POST['reset_all'])) {
        mysqli_query($koneksi, "DELETE FROM tb_produk");
        mysqli_query($koneksi, "ALTER TABLE tb_produk AUTO_INCREMENT = 1");
        echo "<script>alert('🔥 Semua produk berhasil dihapus!'); window.location='produk.php';</script>";
    }

    // Tampilkan data produk
    $data = mysqli_query($koneksi, "SELECT * FROM tb_produk ORDER BY id_produk ASC");

    if (mysqli_num_rows($data) > 0) {
        echo "<div class='table-container'>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Tanggal Input</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>";

        $no = 1;
        while ($d = mysqli_fetch_assoc($data)) {
            echo "<tr>
                    <td>{$no}</td>
                    <td>{$d['nama_produk']}</td>
                    <td>{$d['kategori']}</td>
                    <td>Rp " . number_format($d['harga'], 0, ',', '.') . "</td>
                    <td>{$d['stok']}</td>
                    <td>" . date('d-m-Y H:i', strtotime($d['tanggal_input'])) . "</td>
                    <td>
                        <a href='?hapus={$d['id_produk']}' onclick=\"return confirm('⚠️ Yakin ingin menghapus produk ini?');\">
                            <button type='button' class='delete-btn'>🗑 Hapus</button>
                        </a>
                    </td>
                  </tr>";
            $no++;
        }

        echo "  </tbody>
                </table>
              </div>";
    } else {
        echo "<p style='text-align:center;color:gray;'>Belum ada data produk.</p>";
    }
    ?>

    <!-- Tombol reset semua -->
    <form method="post" onsubmit="return confirm('⚠️ Yakin ingin menghapus semua produk?');">
        <button type="submit" name="reset_all" class="reset-all-btn">🧹 Reset Semua Produk</button>
    </form>
</div>

</body>
</html>
