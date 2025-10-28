<?php include 'confg.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Pelanggan</title>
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
        max-width: 1200px;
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

    input {
        flex: 1 1 200px;
        padding: 10px 15px;
        border-radius: 10px;
        border: 1px solid #ccc;
        transition: all 0.3s;
        font-size: 14px;
    }

    input:focus {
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

        input, button {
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
    <h2>📇 Data Pelanggan</h2>

    <!-- Form tambah pelanggan -->
    <form method="post">
        <input type="text" name="nama_pelanggan" placeholder="Nama Lengkap" required>
        <input type="text" name="alamat" placeholder="Alamat">
        <input type="text" name="no_telp" placeholder="No. Telepon">
        <input type="email" name="email" placeholder="Email">
        <button type="submit" name="simpan">💾 Simpan</button>
    </form>

    <?php
    // Simpan pelanggan baru
    if (isset($_POST['simpan'])) {
        $nama = $_POST['nama_pelanggan'];
        $alamat = $_POST['alamat'];
        $telp = $_POST['no_telp'];
        $email = $_POST['email'];

        mysqli_query($koneksi, "INSERT INTO tb_pelanggan (nama_pelanggan, alamat, no_telp, email) 
                                VALUES ('$nama', '$alamat', '$telp', '$email')");
        echo "<script>alert('✅ Data pelanggan berhasil disimpan!'); window.location='pelanggan.php';</script>";
    }

    // Hapus satu pelanggan (beserta data relasi)
    if (isset($_GET['hapus'])) {
        $id = $_GET['hapus'];

        mysqli_query($koneksi, "DELETE FROM tb_detail_penjualan WHERE id_penjualan IN (SELECT id_penjualan FROM tb_penjualan WHERE id_pelanggan='$id')");
        mysqli_query($koneksi, "DELETE FROM tb_penjualan WHERE id_pelanggan='$id'");
        mysqli_query($koneksi, "DELETE FROM tb_pelanggan WHERE id_pelanggan='$id'");

        echo "<script>alert('🗑 Data pelanggan berhasil dihapus!'); window.location='pelanggan.php';</script>";
    }

    // Reset semua data
    if (isset($_POST['reset_all'])) {
        mysqli_query($koneksi, "DELETE FROM tb_detail_penjualan");
        mysqli_query($koneksi, "ALTER TABLE tb_detail_penjualan AUTO_INCREMENT = 1");
        mysqli_query($koneksi, "DELETE FROM tb_penjualan");
        mysqli_query($koneksi, "ALTER TABLE tb_penjualan AUTO_INCREMENT = 1");
        mysqli_query($koneksi, "DELETE FROM tb_pelanggan");
        mysqli_query($koneksi, "ALTER TABLE tb_pelanggan AUTO_INCREMENT = 1");
        echo "<script>alert('🔥 Semua data pelanggan dan penjualan berhasil dihapus!'); window.location='pelanggan.php';</script>";
    }

    // Tampilkan data pelanggan
    $data = mysqli_query($koneksi, "SELECT * FROM tb_pelanggan ORDER BY id_pelanggan ASC");

    if (mysqli_num_rows($data) > 0) {
        echo "<div class='table-container'>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>No. Telepon</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>";
        $no = 1; // 🔥 nomor urut dinamis
        while ($d = mysqli_fetch_assoc($data)) {
            echo "<tr>
                    <td>{$no}</td>
                    <td>{$d['nama_pelanggan']}</td>
                    <td>{$d['alamat']}</td>
                    <td>{$d['no_telp']}</td>
                    <td>{$d['email']}</td>
                    <td>
                        <a href='?hapus={$d['id_pelanggan']}' 
                           onclick=\"return confirm('⚠️ Yakin ingin menghapus data ini?');\">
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
        echo "<p style='text-align:center;color:gray;'>Belum ada data pelanggan.</p>";
    }
    ?>

    <!-- Tombol reset semua -->
    <form method="post" onsubmit="return confirm('⚠️ Yakin ingin menghapus SEMUA data pelanggan & penjualan?');">
        <button type="submit" name="reset_all" class="reset-all-btn">🧹 Reset Semua Data</button>
    </form>
</div>

</body>
</html>
