<?php
$total_seluruh = 0;

function getInput($name){

    $get_all = $_POST[$name];

    return $get_all;
}

function hitungTotal($jumlah, $harga){
    $total = $jumlah * $harga;

    return $total;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $total_nasi_goreng = hitungTotal(getInput('nasi-goreng'), 12000);
    $total_mie_ayam = hitungTotal(getInput('mie-ayam'), 10000);

    $total_seluruh = $total_nasi_goreng + $total_mie_ayam;
}

    // ($name) adalah nama parameter, variable dalam function untuk menerima data (nilai) dari luar saat function tsb dipanggil

    // return digunakan untuk mengirim hasil kerja function agar bisa dipakai di luar function
?> 


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota Kasir (function)</title>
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
                            NOTA KASIR (DENGAN FUNCTION)
                        </h5>
                    </div>
                    <div class="card-body">

                    <div class="menu">
                       Nasi Goreng | 12.000 <br> Mie Ayam | 10.000
                        <form method="POST">
                            <div class="mb-2 mt-3">
                                <label for="">Nasi Goreng</label>
                                <input type="number" class="form-control" name="nasi-goreng" value="<?php echo $input1 ?>">
                            </div>
                            <div class="mb-2">
                                <label for="">Mie Ayam</label>
                                <input type="number" class="form-control" name="mie-ayam" value="<?php echo $input2 ?>">
                            </div>

                            <button class="button btn btn-success w-100">
                                Hitung total
                            </button>
                        </form>                        
                    </div>

                    <?php if ($total_seluruh !== 0): ?>

                    <div class="card-footer mb-2">

                        <p>Total Nasi Goreng: <?php echo getInput("nasi-goreng")?> <strong>Rp<?= number_format($total_nasi_goreng,0,',','.')?></strong></p>
                        <p>Total Mie Ayam: <?php echo getInput("nasi-goreng")?>  <strong>Rp<?=  number_format($total_mie_ayam,0,',','.') ?></strong></p> <hr>
                        <p class="fs-5">Total Bayar <strong>Rp<?= number_format($total_seluruh,0,',','.') ?></strong></p>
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