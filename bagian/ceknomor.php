<!DOCTYPE html>
<?php
session_start();
include "login/ceksession.php";
include "../koneksi/koneksi.php";
?>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Arsip Surat Kab Batang</title>

    <link href="../assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link href="../assets/vendors/nprogress/nprogress.css" rel="stylesheet">
    <link href="../assets/vendors/iCheck/skins/flat/green.css" rel="stylesheet">
    <link href="../assets/build/css/custom.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="../img/icon.ico">
</head>

<body class="nav-md">
<div class="container body">
<div class="main_container">

<?php include("sidebarmenu.php"); ?>
<?php include("header.php"); ?>

<div class="right_col" role="main">
<div class="row">
<div class="col-md-12">

<center><h1><b>Hi, <?php echo $_SESSION['nama']; ?></b></h1></center>
<br>

<?php
// ambil update terakhir
$qLast = mysqli_query($db, "SELECT * FROM tb_suratkeluar ORDER BY tanggal_entry DESC LIMIT 1");
$dLast = mysqli_fetch_array($qLast);
$update = $dLast ? date('d-m-Y H:i:s', strtotime($dLast['tanggal_entry'])) : '-';

// ambil nomor terakhir
$qNo = mysqli_query($db, "SELECT * FROM tb_suratkeluar ORDER BY nomor_suratkeluar DESC LIMIT 1");
$jumlah = mysqli_num_rows($qNo);

if ($jumlah == 0) {
    $nomorbaru = "0001";
} else {
    $dNo = mysqli_fetch_array($qNo);
    $nomorbaru = str_pad(((int)$dNo['nomor_suratkeluar']) + 1, 4, "0", STR_PAD_LEFT);
}
?>

<form action="ambilnomor.php" method="post">
<div class="tile-stats">
    <div class="icon"><i class="fa fa-sort-numeric-asc"></i></div>

    <div class="count">
        <center>Ambil Nomor Surat Keluar</center>
    </div>

    <center>
        <button type="submit" class="btn btn-info btn-lg">
            <i class="fa fa-thumb-tack"></i> AMBIL NOMOR
        </button>
    </center>
</div>
</form>


</div>
</div>
</div>

<footer>
    <div class="pull-right">
        Capstone Project Teknik Informatika - UNISSULA
    </div>
    <div class="clearfix"></div>
</footer>

</div>
</div>

<script src="../assets/vendors/jquery/dist/jquery.min.js"></script>
<script src="../assets/vendors/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="../assets/build/js/custom.min.js"></script>

</body>
</html>
