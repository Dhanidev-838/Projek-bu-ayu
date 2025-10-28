<?php include 'confg.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cetak Struk Manual</title>
<style>
    body {
        font-family: 'Courier New', monospace;
        background-color: #f2f2f2;
        display: flex;
        flex-direction: column;
        align-items: center;
        margin: 0;
        padding: 40px;
    }

    .back-btn {
        position: absolute;
        top: 20px;
        right: 40px;
        background-color: #007BFF;
        color: white;
        padding: 8px 15px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
    }
    .back-btn:hover { background-color: #0056b3; }

    h2 {
        margin-bottom: 15px;
    }

    form {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        width: 380px;
    }

    label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
    }

    select {
        width: 100%;
        padding: 8px;
        border-radius: 5px;
        margin-bottom: 15px;
    }

    .produk-list {
        margin-bottom: 15px;
    }

    .produk-item {
        display: flex;
        justify-content: space-between;
        border-bottom: 1px dashed #aaa;
        padding: 4px 0;
    }

    .produk-item label {
        font-weight: normal;
    }

    .produk-item input[type='number'] {
        width: 50px;
        text-align: right;
    }

    button {
        background: #007BFF;
        color: white;
        padding: 10px;
        border: none;
        width: 100%;
        border-radius: 5px;
        cursor: pointer;
        font-weight: bold;
    }

    button:hover { background: #0056b3; }

    .struk {
        width: 350px;
        background: #fff;
        padding: 20px;
        border: 1px dashed #000;
        margin-top: 20px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .produk-line {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
    }

    hr { border: none; border-top: 1px dashed #000; margin: 8px 0; }

    .print-btn {
        background: #007BFF;
        color: #fff;
        display: block;
        text-align: center;
        margin-top: 10px;
        padding: 8px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
    }

    .print-btn:hover { background: #0056b3; }
</style>
</head>
<body>

<a href="dashboard.php" class="back-btn">🏠 Kembali ke Dashboard</a>

<h2>Pilih Produk untuk Cetak Struk</h2>

<form method="post">
    <div class="produk-list">
        <?php
        $produk = mysqli_query($koneksi, "SELECT * FROM tb_produk ORDER BY kategori, nama_produk");
        $kategori_sebelumnya = "";
        while ($p = mysqli_fetch_assoc($produk)) {
            if ($kategori_sebelumnya != $p['kategori']) {
                if ($kategori_sebelumnya != "") echo "<br>";
                echo "<label><b>{$p['kategori']}</b></label>";
                $kategori_sebelumnya = $p['kategori'];
            }
            echo "<div class='produk-item'>
                    <label><input type='checkbox' name='produk[]' value='{$p['id_produk']}'> {$p['nama_produk']}</label>
                    <input type='number' name='qty[{$p['id_produk']}]' min='1' value='1'>
                  </div>";
        }
        ?>
    </div>
    <button type="submit" name="cetak">Cetak Struk</button>
</form>

<?php
if (isset($_POST['cetak']) && !empty($_POST['produk'])) {
    $produk_ids = $_POST['produk'];
    $qtys = $_POST['qty'];
    $ids = implode(",", array_map('intval', $produk_ids));
    $query = mysqli_query($koneksi, "SELECT * FROM tb_produk WHERE id_produk IN ($ids)");

    echo "<div class='struk'>
            <h2>ALFAMINI MARKET</h2>
            <p>Jl. Merdeka No. 88, Jakarta</p>
            <p>Telp: (021) 555-1234</p>
            <hr>
            <p>Tanggal: ".date('d/m/Y H:i')."</p>
            <hr>";
    
    $total = 0;
    while ($p = mysqli_fetch_assoc($query)) {
        $qty = $qtys[$p['id_produk']];
        $subtotal = $p['harga'] * $qty;
        $total += $subtotal;

        echo "<div class='produk-line'>
                <span>{$p['nama_produk']} x{$qty}</span>
                <span>Rp " . number_format($subtotal, 0, ',', '.') . "</span>
              </div>";
    }

    echo "<hr>
          <div class='produk-line'>
              <strong>Total</strong>
              <strong>Rp " . number_format($total, 0, ',', '.') . "</strong>
          </div>
          <hr>
          <p style='text-align:center;font-size:12px;'>Terima Kasih Telah Berbelanja<br>*** Selamat Datang Kembali ***</p>
          <a href='javascript:window.print()' class='print-btn'>🖨 Cetak Struk</a>
          </div>";
}
?>

</body>
</html>
