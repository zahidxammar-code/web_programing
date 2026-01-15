<!-- PHP -->
 <?php
 $hasil = null;
 //MENGECEK APAKAH FORM SUDAH DI SUBMIT, 
 //JIKA BERISI METODE POST MAKA AMBIL DATANYA
 if($_SERVER['REQUEST_METHOD'] === 'POST'){
//AMBIL DATA ANGKANYA
  $input1 = $_POST['angka1'];
  $input2 = $_POST['angka2'];
  $input3 = $input2 / 100; 
  $hasil1 = $input1 / ($input3*$input3);

  if ($hasil1 < 18.5) {
    $hasil = "Kurus";
  } elseif ($hasil1 < 24.9) {
    $hasil = "Normal";
  } elseif ($hasil1 < 29.9) {
    $hasil = "Gemuk";
  } else {
    $hasil = "Obesitas";
  }
 }
 ?>



<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hitung_imt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="style.css">

   <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  </head>
  

  <body class="bg-secondary d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow" style="width: 40%">
        <div class="card-body bg-light">
            <h2 class="card-title text-center ">Hitung IMT</h2>
            <form method="POST">
                <div class="mb-3">
                    <input class="form-control" type="number" name="angka1" id="angka_1" placeholder="berat badan" 
                    value="<?php echo $input1 ?>">
                </div>
                <div class="mb-3">
                    <input class="form-control" type="number" name="angka2" id="angka_2" placeholder="tinggi badan"
                    value="<?php echo $input2?>">
                </div>

                
                <button class="btn btn-primary w-100">Hitung</button>
            </form>



            <?php if ($hasil !== null): ?>

            <div class="alert alert-success text-center m-2">
                hasil : <?= $hasil ?>
            </div>
            <?php endif; ?>

           
        </div>
    </div>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>