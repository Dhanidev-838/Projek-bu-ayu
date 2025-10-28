<?php
$result = '';
$a = $_POST['a'] ?? '';
$b = $_POST['b'] ?? '';
$op = $_POST['op'] ?? '';
$display = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['equals'])) {
    if (!is_numeric($a) || !is_numeric($b)) {
        $result = 'Masukkan angka valid.';
    } else {
        $x = $a + 0;
        $y = $b + 0;

        switch ($op) {
            case '+': $result = $x + $y; break;
            case '-': $result = $x - $y; break;
            case '*': $result = $x * $y; break;
            case '/': 
                $result = ($y == 0) ? 'Tidak boleh dibagi 0' : $x / $y;
                break;
            case '%':
                $result = ($y == 0) ? 'Tidak boleh modulus 0' : $x % $y;
                break;
            default: $result = 'Pilih operasi terlebih dahulu.'; break;
        }

        // tampilkan hanya hasilnya (tanpa ekspresi lengkap)
        $display = $result;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Kalkulator Sederhana</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Poppins', sans-serif;
            background-color: #0a0015;
            background-image:
                linear-gradient(90deg, rgba(0, 180, 255, 0.1) 1px, transparent 1px),
                linear-gradient(0deg, rgba(255, 0, 153, 0.1) 1px, transparent 1px);
            background-size: 50px 50px;
        }

        form {
            background: #ffffff;
            border-radius: 20px;
            padding: 30px;
            width: 340px;
            text-align: center;
            box-shadow: 0 0 20px rgba(0, 180, 255, 0.2),
                        0 0 20px rgba(255, 0, 153, 0.15);
            color: #222;
        }

        h1 {
            font-size: 1.8rem;
            margin-bottom: 20px;
            background: linear-gradient(90deg, #0077ff, #ff0099);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .calc {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        input[type="text"] {
            padding: 10px;
            width: 120px;
            border: 1px solid #ccc;
            border-radius: 10px;
            background: #f9f9f9;
            color: #333;
            font-size: 1rem;
            text-align: center;
            transition: border 0.3s ease, box-shadow 0.3s ease;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #00baff;
            box-shadow: 0 0 6px rgba(0, 180, 255, 0.4);
        }

        .button button {
            margin: 6px;
            padding: 10px 18px;
            font-size: 1rem;
            color: #fff;
            background: linear-gradient(135deg, #00baff, #ff66cc);
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .button button:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 10px rgba(0, 180, 255, 0.4);
        }

        .hasil {
            margin-top: 20px;
            font-weight: 600;
            font-size: 1.1rem;
            color: #0077aa;
        }

        .highlight {
            animation: flash 1s ease;
        }

        @keyframes flash {
            0%, 100% { color: #0077aa; }
            50% { color: #ff0099; }
        }
    </style>
</head>
<body>
    <form method="post" action="">
        <h1>Kalkulator Sederhana</h1>

        <input type="hidden" id="op" name="op" value="<?= htmlspecialchars($op) ?>">

        <div class="calc">
            <input type="text" id="a" name="a" value="<?= htmlspecialchars($a) ?>" placeholder="Angka 1" />
            <input type="text" id="b" name="b" value="<?= htmlspecialchars($b) ?>" placeholder="Angka 2" />
        </div>

        <div class="button">
            <button type="button" onclick="pilihOp('+')">+</button>
            <button type="button" onclick="pilihOp('-')">−</button>
            <button type="button" onclick="pilihOp('*')">×</button>
            <button type="button" onclick="pilihOp('/')">÷</button>
            <button type="button" onclick="pilihOp('%')">%</button>
        </div>

        <div class="button">
            <button type="submit" name="equals" value="=">=</button>
        </div>

        <div id="hasil" class="hasil">
            <?php if ($display !== ''): ?>
                Hasil: <?= htmlspecialchars((string)$display) ?>
            <?php endif; ?>
        </div>
    </form>

    <script>
        const hasil = document.getElementById('hasil');
        const opInput = document.getElementById('op');

        function pilihOp(op) {
            opInput.value = op;
            // Efek visual tombol aktif
            document.querySelectorAll('.button button').forEach(btn => btn.style.opacity = '1');
            event.target.style.opacity = '0.6';
        }

        if (hasil.textContent.trim() !== '') {
            hasil.classList.add('highlight');
            setTimeout(() => hasil.classList.remove('highlight'), 1000);
        }

        document.querySelectorAll('.button button').forEach(btn => {
            btn.addEventListener('mousedown', () => btn.style.transform = 'scale(0.95)');
            btn.addEventListener('mouseup', () => btn.style.transform = 'scale(1)');
        });
    </script>
</body>
</html>
