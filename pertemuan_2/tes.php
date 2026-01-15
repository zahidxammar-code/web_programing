<?php
$hasil = null;


if($_SERVER['REQUEST_METHOD'] === 'POST'){

  $inputnama = $_POST['nama'];

  $benarSemua = true;
$detail = [];

// Soal 1
if ($jawaban[0] == $kunci[0]) {
    $detail[0] = "<span>benar</span>";
} else {
    $detail[0] = "<span class='text-danger'>salah</span>";
    $benarSemua = false;
}

// Soal 2
if ($jawaban[1] == $kunci[1]) {
    $detail[1] = "<span>benar</span>";
} else {
    $detail[1] = "<span class='text-danger'>salah</span>";
    $benarSemua = false;
}

// Soal 3
if ($jawaban[2] == $kunci[2]) {
    $detail[2] = "<span>benar</span>";
} else {
    $detail[2] = "<span class='text-danger'>salah</span>";
    $benarSemua = false;
}

// Soal 4
if ($jawaban[3] == $kunci[3]) {
    $detail[3] = "<span>benar</span>";
} else {
    $detail[3] = "<span class='text-danger'>salah</span>";
    $benarSemua = false;
}

// menentukan hasil akhir
if ($benarSemua) {
    $hasil = "LULUS";
} else {
    $hasil = "PERIKSA LAGI";
}
}
?>


<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Blind test</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-secondary d-flex justify-content-center align-items-center min-vh-100">
<div class="card shadow" style="width: 60%">
  <div class="card-body bg-light">
    <h2 class="card-title text-center">BLIND TEST</h2>

    <form method="POST">
      <div class="mb-3">
        <input class="form-control" type="text" name="nama" placeholder="tulis nama">
      </div>

      <div class="row mx-1">
        <div class="col-6 mb-3">
          <div class="card shadow">
            <img src="https://www.colorblindnesstest.org/static/colorblindnesstest/img/ctest/6-light.png" alt="">
            <div class="mx-3 my-3">
              <input class="form-control" type="number" name="angka1" placeholder="jawaban soal 1">
            </div>
          </div>
        </div>

        <div class="col-6 mb-3">
          <div class="card shadow">
            <img src="https://www.colorblindnesstest.org/static/colorblindnesstest/img/ctest/26-light.png" alt="">
            <div class="mx-3 my-3">
              <input class="form-control" type="number" name="angka2" placeholder="jawaban soal 2">
            </div>
          </div>
        </div>
      </div>

      <div class="row mx-1">
        <div class="col-6 mb-3">
          <div class="card shadow">
            <img src="https://www.colorblindnesstest.org/static/colorblindnesstest/img/ctest/42-light.png" alt="">
            <div class="mx-3 my-3">
              <input class="form-control" type="number" name="angka3" placeholder="jawaban soal 3">
            </div>
          </div>
        </div>

        <div class="col-6 mb-3">
          <div class="card shadow">
            <img src="https://www.colorblindnesstest.org/static/colorblindnesstest/img/ctest/12-light.png" alt="">
            <div class="mx-3 my-3">
              <input class="form-control" type="number" name="angka4" placeholder="jawaban soal 4">
            </div>
          </div>
        </div>
      </div>

      <button class="btn btn-primary w-100">lihat jawaban</button>
    </form>

    <?php if ($hasil !== null): ?>
  <div class="alert alert-success m-2">
    <strong>Hasil:</strong> <?= $hasil ?><br>
    <strong>Nama:</strong> <?= htmlspecialchars($inputnama) ?><br>

    <?php for($i = 0; $i < count($detail); $i++): ?>
      Soal <?= $i+1 ?>: <?= $detail[$i] ?><br>
    <?php endfor; ?>
  </div>
<?php endif; ?>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
