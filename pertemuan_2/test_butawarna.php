<?php
 $hasil1 = null;
 $hasil2 = null;
 $hasil3 = null;
 $hasil4 = null;
 $hasil5 = null;
 $hasil6 = null;

 //MENGECEK APAKAH FORM SUDAH DI SUBMIT, 
 //JIKA BERISI METODE POST MAKA AMBIL DATANYA
 if($_SERVER['REQUEST_METHOD'] === 'POST'){
//AMBIL DATA ANGKANYA
  $inputnama = $_POST['nama'];
  $input1 = $_POST['angka1'];
  $input2 = $_POST['angka2'];
  $input3 = $_POST['angka3'];
  $input4 = $_POST['angka4'];
  $input5 = $_POST['angka5'];
  $input6 = $_POST['angka6'];

  if ($input1 == 6) {
    $hasil1 = "lulus";
  } else{ $hasil1 = "salah";}

  if ($input2 == 8) {
    $hasil2 = "lulus";
  } else{ $hasil2 = "salah";}

  if ($input3 == 5) {
    $hasil3 = "lulus";
  } else{ $hasil3 = "salah";}

  if ($input4 == 2) {
    $hasil4 = "lulus";
  } else{ $hasil4 = "salah";}

  if ($input5 == 6) {
    $hasil5 = "lulus";
  } else{ $hasil5 = "salah";}

  if ($input6 == 8) {
    $hasil6 = "lulus";
  } else{ $hasil6 = "salah";}
 }
 ?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blind test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="style.css">

   <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  </head>

 

  <body class="bg-secondary d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow my-5" style="width: 50%">
        <div class="card-body bg-light">
            <h2 class="card-title text-center ">BLIND TEST</h2>
            <form method="POST">

                <div class="mb-3">
                    <input class="form-control" type="text" name="nama" id="nama" placeholder="tulis nama">
                </div>

                <!-- ROW 1 -->
      <div class="row mx-1">
        <div class="col-6 mb-3">
          <div class="card shadow">
            <img class="mx-5 my-2" src="https://www.colorblindnesstest.org/static/colorblindnesstest/img/ctest/6-light.png" alt="" >
            <div class="mx-3 my-3">
              <input class="form-control" type="number" name="angka1" placeholder="jawaban soal 1">
            </div>
          </div>
        </div>

        <div class="col-6 mb-3">
          <div class="card shadow">
            <img class="mx-5 my-2" src="https://www.colorblindnesstest.org/static/colorblindnesstest/img/ctest/8-light.png" alt="">
            <div class="mx-3 my-3">
              <input class="form-control" type="number" name="angka2" placeholder="jawaban soal 2">
            </div>
          </div>
        </div>
      </div>

      <!-- ROW 2 -->
      <div class="row mx-1">
        <div class="col-6 mb-3">
          <div class="card shadow">
            <img class="mx-5 my-2" src="https://www.colorblindnesstest.org/static/colorblindnesstest/img/ctest/5-light.png" alt="">
            <div class="mx-3 my-3">
              <input class="form-control" type="number" name="angka3" placeholder="jawaban soal 3">
            </div>
          </div>
        </div>

        <div class="col-6 mb-3">
          <div class="card shadow">
            <img class="mx-5 my-2" src="https://www.colorblindnesstest.org/static/colorblindnesstest/img/ctest/2-light.png" alt="">
            <div class="mx-3 my-3">
              <input class="form-control" type="number" name="angka4" placeholder="jawaban soal 4">
            </div>
          </div>
        </div>
      </div>

      <!-- ROW 3 -->
      <div class="row mx-1">
        <div class="col-6 mb-3">
          <div class="card shadow">
            <img class="mx-5 my-2" src="https://www.colorblindnesstest.org/static/colorblindnesstest/img/ctest/6-light.png" alt="" >
            <div class="mx-3 my-3">
              <input class="form-control" type="number" name="angka5" placeholder="jawaban soal 5">
            </div>
          </div>
        </div>

        <div class="col-6 mb-3">
          <div class="card shadow">
            <img class="mx-5 my-2" src="https://www.colorblindnesstest.org/static/colorblindnesstest/img/ctest/8-light.png" alt="">
            <div class="mx-3 my-3">
              <input class="form-control" type="number" name="angka6" placeholder="jawaban soal 6">
            </div>
          </div>
        </div>
      </div>
      
      <button class="btn btn-success w-100">lihat jawaban</button>

            </form>

             <?php if ($hasil1 !== null): ?>
             
                

                <strong>Nama:</strong> <?= $inputnama ?>

            <div class="alert alert-warning m-2">
               <p><strong>soal 1:</strong></p> <?= $hasil1 ?>
               <p><strong>soal 2:</strong></p> <?= $hasil2 ?> 
               <p><strong>soal 3:</strong></p> <?= $hasil3 ?> 
               <p><strong>soal 4:</strong></p> <?= $hasil4 ?> 
               <p><strong>soal 5:</strong></p> <?= $hasil5 ?> 
               <p><strong>soal 6:</strong></p> <?= $hasil6 ?> 
            </div>

            <?php endif; ?>

           
            
        </div>
    </div>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>