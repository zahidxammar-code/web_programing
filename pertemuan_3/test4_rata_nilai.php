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
    $nilaiProd = $_POST['nilai-produktif'];

    $rataRata = hitungRataRata($nilaiMtk, $nilaiIndo, $nilaiProd);
}
?> 


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rata rata nilai siswa (function)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="style.css">

   <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  </head>
  

  <body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-2">
                            RATA-RATA NILAI SISWA <br> (DENGAN FUNCTION)
                        </h5>
                    </div>
                    <div class="card-body">

                    <div class="menu">
                        <form method="POST">
                            <div class="mb-2 mt-3">
                                <label for="">Nilai Matematika</label>
                                <input type="number" class="form-control" name="nilai-mtk" >
                            </div>
                            <div class="mb-2 mt-3">
                                <label for="">Nilai Bahasa indonesia</label>
                                <input type="number" class="form-control" name="nilai-indo" >
                            </div>

                            <div class="mb-2 mt-3">
                                <label for="">Nilai Produktif</label>
                                <input type="number" class="form-control" name="nilai-produktif" >
                            </div>


                            <button class="button btn btn-success w-100">
                                Lihat Hasil Rata-rata
                            </button>
                        </form>                        
                    </div>

                    <?php if ($rataRata !== 0): ?>

                    <div class="card-footer mb-2">

                        <p class="fs-5"> Rata-rata: <?php echo $rataRata?> </strong></p>
                    </div>
                    <?php endif; ?>

                    </div>
                </div>

            </div>

           
           
        </div>
    </div>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>