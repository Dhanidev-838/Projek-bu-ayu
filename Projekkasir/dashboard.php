<?php
include 'confg.php';
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #007BFF, #00C6FF);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0;
    }

    .card {
        background-color: #ffffff;
        width: 420px;
        padding: 35px;
        border-radius: 18px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        text-align: center;
        animation: fadeIn 0.8s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h2 {
        color: #007BFF;
        margin-bottom: 10px;
    }

    p {
        color: #333;
        margin-bottom: 25px;
    }

    nav {
        display: flex;
        flex-direction: column;
        gap: 12px;
        align-items: center;
    }

    nav a {
        display: inline-block;
        width: 80%;
        padding: 10px;
        border-radius: 8px;
        text-decoration: none;
        background-color: #007BFF;
        color: white;
        font-weight: 600;
        transition: 0.3s;
    }

    nav a:hover {
        background-color: #0056b3;
        transform: scale(1.05);
    }

    nav a.logout {
        background-color: #dc3545;
    }

    nav a.logout:hover {
        background-color: #a71d2a;
    }
</style>
</head>
<body>

<div class="card">
    <h2>Selamat Datang, <?php echo $_SESSION['nama_lengkap']; ?>!</h2>
    <p>Level: <?php echo ucfirst($_SESSION['level']); ?></p>

    <nav>
        <a href="pelanggan.php">🧍 Pelanggan</a>
        <a href="produk.php">📦 Produk</a>
        <a href="penjualan.php">💰 Penjualan</a>
        <a href="detail_penjualan.php">📄 Detail Penjualan</a>
        <a href="struk.php">🧾 Struk</a>
        <a href="logout.php" class="logout">🚪 Logout</a>
    </nav>
</div>

</body>
</html>
