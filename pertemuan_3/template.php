<?php

$rataRata = 0;

function hitungRataRata($mtk, $indo, $prod){
    $total = $mtk + $indo + $prod;
    $rata = $total / 3;
    return $rata;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nilaiMtk  = $_POST['nilai-mtk'];
    $nilaiIndo = $_POST['nilai-indo'];
    $nilaiProd = $_POST['nilai-prod'];

    $rataRata = hitungRataRata($nilaiMtk, $nilaiIndo, $nilaiProd);
}

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Menghitung Rata-rata Nilai</title>
</head>
<body>
    <h2>Menghitung Rata-rata Nilai Siswa</h2>

    <form method="POST">
        <p>Nilai MTK:</p>
        <input type="number" name="nilai-mtk" required>

        <p>Nilai Bahasa Indonesia:</p>
        <input type="number" name="nilai-indo" required>

        <p>Nilai Produktif RPL:</p>
        <input type="number" name="nilai-prod" required>

        <br><br>
        <button type="submit">Hitung Rata-rata</button>
    </form>

    <?php if($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <hr>
        <p>Rata-rata Nilai: <strong><?= number_format($rataRata, 2) ?></strong></p>
    <?php endif; ?>

</body>
</html>
