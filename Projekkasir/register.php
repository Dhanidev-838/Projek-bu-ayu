<?php include 'confg.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registrasi User</title>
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
        width: 360px;
        padding: 35px 25px;
        border-radius: 15px;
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
        margin-bottom: 25px;
    }

    input, select {
        width: 90%;
        padding: 10px;
        margin: 8px 0;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 15px;
        outline: none;
        transition: border 0.3s, box-shadow 0.3s;
    }

    input:focus, select:focus {
        border-color: #007BFF;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.4);
    }

    button {
        width: 95%;
        padding: 10px;
        border: none;
        border-radius: 8px;
        background-color: #007BFF;
        color: white;
        font-size: 16px;
        cursor: pointer;
        margin-top: 12px;
        transition: 0.3s;
    }

    button:hover {
        background-color: #0056b3;
        transform: scale(1.03);
    }

    .login-link {
        margin-top: 18px;
        font-size: 14px;
        color: #333;
    }

    .login-link a {
        color: #007BFF;
        text-decoration: none;
        font-weight: 600;
    }

    .login-link a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>

<div class="card">
    <h2>Registrasi Akun</h2>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required><br>
        <select name="level" required>
            <option value="kasir">Kasir</option>
            <option value="admin">Admin</option>
        </select><br>
        <button type="submit" name="register">Daftar</button>
    </form>

    <div class="login-link">
        <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </div>
</div>

<?php
if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nama = $_POST['nama_lengkap'];
    $level = $_POST['level'];

    $cek = mysqli_query($koneksi, "SELECT * FROM tb_user WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('❌ Username sudah terdaftar!');</script>";
    } else {
        mysqli_query($koneksi, "INSERT INTO tb_user (username, password, nama_lengkap, level)
                                VALUES ('$username', '$password', '$nama', '$level')");
        echo "<script>alert('✅ Registrasi berhasil! Silakan login.'); window.location='login.php';</script>";
    }
}
?>
</body>
</html>
