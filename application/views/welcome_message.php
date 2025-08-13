<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
 <!doctype html>
 <html lang="en">

 <head>
 <base href="<?php echo base_url() ?>" target="">
     <meta charset="utf-8">
     <meta name="viewport" content="width=device-width, initial-scale=1">
     <title>Kalkulator</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
         integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
 </head>

 <body class="bg-success">
     <div class="container justify-content-center">
         <br>
         <br>
         <center>
             <div class="col-lg-5">
                 <div class="card">
                     <div class="card-header bg-danger">
                         Kalkulator
                     </div>
                     <div class="card-body table-responsive">
                         <form method="post" action="welcome/index">
                             <table class="table table-bordered">
                                 <tr>
                                     <td>
                                         <input type="number" name="a" autocomplete="off" min="0"
                                             placeholder="Masukan angka pertama" class="form-control">
                                     </td>
                                     <td>
                                         <input type="number" name="b" autocomplete="off" min="0"
                                             placeholder="Masukan angka kedua" class="form-control">
                                     </td>
                                 </tr>
                                 <tr>
                                     <td>
                                         <select class="form-control" name="operasi">
                                             <option value="tambah">+</option>
                                             <option value="kurang">-</option>
                                             <option value="kali">x</option>
                                             <option value="bagi">/</option>
                                         </select>
                                     </td>
                                     <td>
                                         <input type="submit" name="hitung" value="Hitung"
                                             class="btn btn-primary w-100">
                                     </td>
                                 </tr>

                             </table>
                         </form>
                         <div class="alert alert-primary" role="alert">
                             <?php echo $hasil ?>
                         </div>
                     </div>
                 </div>
             </div>
             <br>
             <br>
             <div class="col-lg-5">
                 <div class="card">
                     <div class="card-header bg-danger">
                         Hasil Perhitungan
                     </div>
                     <div class="card-body table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Bil 1</th>
                                    <th>Bil 2</th>
                                    <th>Jenis</th>
                                    <th>Total</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                    foreach($q as $row){
                                ?>
                                <tr>
                                    <td scope=""><?php echo $no ?></td>
                                    <td scope=""><?php echo $row->a ?></td>
                                    <td scope=""><?php echo $row->b ?></td>
                                    <td scope=""><?php echo $row->jenis ?></td>
                                    <td scope=""><?php echo $row->total ?></td>
                                    <td scope="">
                                        <a href="welcome/delete/<?php echo $row->id ?>" class="btn btn-warning">Hapus</a>
                                    </td>
                                    
                                </tr>
                                <?php $no++; } ?>
                               
                            </tbody>
                        </table>
                     </div>
                 </div>
             </div>
         </center>
     </div>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"
         integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous">
     </script>
 </body>

 </html>