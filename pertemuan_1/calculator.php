<!-- PHP -->
 <?php
 $hasil = null;
 //MENGECEK APAKAH FORM SUDAH DI SUBMIT, 
 //JIKA BERISI METODE POST MAKA AMBIL DATANYA
 if($_SERVER['REQUEST_METHOD'] === 'POST'){
//AMBIL DATA ANGKANYA
  $bilangan1 = $_POST['angka1'];
  $bilangan2 = $_POST['angka2'];

  //$hasil = $bilangan1 + $bilangan2;

  $operator = $_POST['operator'];
  if ($operator == '+') {
    $hasil = $bilangan1 + $bilangan2;
  } elseif ($operator == '-') {
    $hasil = $bilangan1 - $bilangan2;
  } elseif ($operator == '*') {
    $hasil = $bilangan1 * $bilangan2;
  } elseif ($operator == '/') {
     if($bilangan2 != 0){
        $hasil = $bilangan1 / $bilangan2;
     } else {
        echo "ERROR";
     }
  }
 }
 ?>



<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>calculator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="style.css">

   <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  </head>
  

  <body class="bg-secondary d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow" style="width: 40%">
        <div class="card-body bg-light">
            <h2 class="card-title text-center ">KALKULATOR</h2>
            <form method="POST">
                <div class="mb-3">
                    <input class="form-control" type="number" name="angka1" id="angka_1" placeholder="angka pertama" 
                    value="<?php echo $bilangan1 ?>">
                </div>
                <div class="mb-3">
                    <input class="form-control" type="number" name="angka2" id="angka_2" placeholder="angka kedua"
                    value="<?php echo $bilangan2?>">
                </div>

                <select class="form-select mb-3" name="operator">
                    <option value="+" >Penjumlahan</option>
                    <option value="-" >Pengurangan</option>
                    <option value="*" >Perkalian</option>
                    <option value="/" >Pembagian</option>
                </select>

                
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