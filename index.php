<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hitung Subsidi Pendidikan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('ninja.jpg') no-repeat center center fixed;
            background-size: cover;
            padding: 20px;
        }
        h2 {
            color: #fff;
            text-shadow: 1px 1px 3px black;
        }
        form {
            background: rgba(255, 255, 255, 0.9);
            padding: 15px;
            border-radius: 8px;
            width: 400px;
            box-shadow: 0 0 8px rgba(0,0,0,0.5);
        }
        input[type=number] {
            width: 90%;
            padding: 6px;
            margin: 5px 0 15px 0;
        }
        input[type=submit] {
            background: #007bff;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type=submit]:hover {
            background: #0056b3;
        }
        .result {
            margin-top: 20px;
            background: rgba(233, 255, 233, 0.9);
            padding: 15px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

    <h2>Muh IrwanSyah Abdillah</h2>
    <br>
    <h2>Program Subsidi Pendidikan</h2>
    <form method="post">
        <label>Jumlah Anak Usia Sekolah (6-17 tahun):</label><br>
        <input type="number" name="anak" min="0" required><br>

        <label>Penghasilan per Bulan (Rp):</label><br>
        <input type="number" name="penghasilan" min="0" required><br>

        <label>Konsumsi Listrik per Bulan (Rp):</label><br>
        <input type="number" name="listrik" min="0" required><br>

        <input type="submit" value="Hitung Subsidi">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $anak = $_POST['anak'];
        $penghasilan = $_POST['penghasilan'];
        $listrik = $_POST['listrik'];

        $subsidi_per_anak = 300000; 
        $total_subsidi = $anak * $subsidi_per_anak;

        if ($penghasilan < 1000000 && $listrik < 100000) {
            $total_subsidi = $anak * ($subsidi_per_anak + 150000);
            $total_subsidi += 250000;
            $status = "Keluarga Kurang Mampu";
        } else {
            $status = "Keluarga Mampu";
        }

        echo "<div class='result'>";
        echo "<h3>Hasil Perhitungan:</h3>";
        echo "Status: <b>$status</b><br>";
        echo "Jumlah Anak: <b>$anak</b><br>";
        echo "Penghasilan: Rp " . number_format($penghasilan, 0, ',', '.') . "<br>";
        echo "Konsumsi Listrik: Rp " . number_format($listrik, 0, ',', '.') . "<br>";
        echo "Total Subsidi yang Diterima: <b>Rp " . number_format($total_subsidi, 0, ',', '.') . "</b>";
        echo "</div>";
    }
    ?>

</body>
</html>
