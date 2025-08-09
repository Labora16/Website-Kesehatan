<!-- Koneksi Database -->
<?php
    include "config.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SistemPakar</title>
    <!-- bootsrap CSS -->
     <link rel="stylesheet" href="assets/css/bootstrap.min.css">
     
     <!-- datatables CSS -->
     <link rel="stylesheet" href="assets/css/datatables.min.css">

     <!-- Font Awesome CSS -->
      <link rel="stylesheet" href="assets/css/all.css">

      <!-- Chosen CSS -->
      <link rel="stylesheet" href="assets/css/bootstrap-chosen.css">

</head>
<body>

 <!-- Navbar -->
<nav class="navbar navbar-expand-sm bg-dark navbar-dark">
  <!-- Brand/logo -->
  <a class="navbar-brand" href="#">
    <img src="assets/img/Logo.png" alt="logo" style="width:100px;">
  </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="collapsibleNavbar">
      <ul class="navbar-nav">
          <li class="nav-item">
          <a class="nav-link" href="#">Beranda</a>
          </li>
          <li class="nav-item">
          <a class="nav-link" href="?page=gejala">Gejala</a>
          </li>
          <li class="nav-item">
          <a class="nav-link" href="?page=penyakit">Penyakit</a>
          </li>
          <a class="nav-link" href="?page=aturan">Basis Aturan</a>
          </li>
          <a class="nav-link" href="#">Konsultasi</a>
          </li>
          <a class="nav-link" href="#">Logout</a>
          </li>
      </ul>
  </div>
</nav>

<div class="container"> 
    <!-- Setting Menu -->
    <?php

    $page = isset($_GET['page']) ? $_GET['page'] : "";
    $action = isset($_GET['action']) ? $_GET['action'] : "";

    if ($page==""){
        include "wel.php";
    }elseif ($page=="gejala"){
        if ($action==""){
            include "tampilGejala.php";
        }elseif ($action=="tambah"){
            include "tambahGejala.php";
        }elseif ($action=="update"){
            include "updateGejala.php";
        }else{
            include "hapusGejala.php";
        }
    }elseif ($page=="penyakit"){
        if ($action==""){
            include "tampilPenyakit.php";
        }elseif ($action=="tambah"){
            include "tambahPenyakit.php";
        }elseif ($action=="update"){
            include "updatePenyakit.php";
        }else{
            include "hapusPenyakit.php";
        }
    }elseif ($page=="aturan"){
        if ($action==""){
            include "tampilAturan.php";
        }elseif ($action=="tambah"){
            include "tambahAturan.php";
        }elseif ($action=="update"){
            include "updateAturan.php";
        }else{
            include "hapusAturan.php";
        }
    }else{
        include "NAMA_HALAMAN";
    }
    ?>
</div>



<!-- jquery -->
 <script src="assets/js/jquery-3.7.0.min.js"></script>
 <!-- bootstrap JS -->
  <script src="assets/js/bootstrap.min.js"></script>
 <!-- datatables JS -->
 <script src="assets/js/datatables.min.js"></script>
 <script>
     $(document).ready(function() {
         $('#myTable').DataTable();
        } );
        </script>

<!-- Font Awesome JS -->
<script src="assets/js/all.js"></script>
<!-- Chosen JS -->
<script src="assets/js/chosen.jquery.min.js"></script>
<script>
      $(function() {
        $('.chosen').chosen();
      });
</script>
</body>
</html>