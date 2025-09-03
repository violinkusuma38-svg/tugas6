<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator fuction</title>
    <style>
        body {
            background: #d2b48c; /* coklat muda */
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .kalkulator {
            background: #8b5e3c; /* coklat tua */
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.5);
            color: #fff;
            text-align: center;
            width: 320px;
        }
        .kalkulator h2 {
            margin-bottom: 20px;
            text-shadow: 1px 1px 5px black;
        }
        input[type="text"] {
            width: 90%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 10px;
            border: none;
            text-align: center;
            font-size: 16px;
            box-shadow: inset 2px 2px 5px rgba(0,0,0,0.3);
        }
        .operator {
            margin: 15px 0;
        }
        .operator label {
            margin: 0 12px;
            font-size: 20px;
        }
        input[type="radio"] {
            transform: scale(1.2);
            margin-left: 5px;
        }
        input[type="submit"] {
            background: #c19a6b;
            border: none;
            padding: 10px 20px;
            font-size: 18px;
            border-radius: 15px;
            cursor: pointer;
            color: #fff;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.4);
            transition: 0.3s;
        }
        input[type="submit"]:hover {
            background: #deb887;
            transform: scale(1.05);
        }
        .hasil {
            margin-top: 20px;
            background: #fff;
            color: #333;
            padding: 15px;
            border-radius: 12px;
            font-size: 18px;
            box-shadow: inset 2px 2px 8px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>
    <div class="kalkulator">
        <h2>Kalkulator Coklat</h2>
        <form method="GET">
            <input type="text" required name="angka1" placeholder="Masukkan angka pertama"><br>
            <input type="text" required name="angka2" placeholder="Masukkan angka kedua"><br>

            <div class="operator">
                <label>+</label>
                <input type="radio" value="+" name="op" required>
                <label>-</label>
                <input type="radio" value="-" name="op">
                <label>*</label>
                <input type="radio" value="*" name="op">
                <label>/</label>
                <input type="radio" value="/" name="op">
            </div>

            <input type="submit" value="Hitung">
        </form>

        <?php
        // Function untuk menghitung
        function hitung($angka1, $angka2, $op) {
            switch ($op) {
                case "+":
                    return $angka1 + $angka2;
                case "-":
                    return $angka1 - $angka2;
                case "*":
                    return $angka1 * $angka2;
                case "/":
                    if ($angka2 != 0) {
                        return $angka1 / $angka2;
                    } else {
                        return "Tidak bisa dibagi 0!";
                    }
                default:
                    return "Operator tidak valid!";
            }
        }

        // Eksekusi function saat form diisi
        if (isset($_GET['angka1'], $_GET['angka2'], $_GET['op'])) {
            $angka1 = (float)$_GET['angka1'];
            $angka2 = (float)$_GET['angka2'];
            $op = $_GET['op'];

            echo "<div class='hasil'>";
            echo "$angka1 $op $angka2 = " . hitung($angka1, $angka2, $op);
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>
