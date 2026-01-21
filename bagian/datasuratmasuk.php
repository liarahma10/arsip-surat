<!DOCTYPE html>
<?php
session_start();
include "login/ceksession.php";
include '../koneksi/koneksi.php';

// Menangkap input filter agar bisa menyaring data di tabel
$filter_thn = (isset($_POST['tahun']) && $_POST['tahun'] != "") ? $_POST['tahun'] : '';
$filter_bln = (isset($_POST['bulan']) && $_POST['bulan'] != "") ? $_POST['bulan'] : '';
?>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Arsip Surat Kab Batang </title>

    <link href="../assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link href="../assets/vendors/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="../img/icon.ico">
    <link href="../assets/build/css/custom.min.css" rel="stylesheet">
    <style>
        .action-group {
            display: flex;
            gap: 5px;
            justify-content: center;
        }
    </style>
  </head>

  <body class="nav-md">
    <div class="container body">
      <div class="main_container">
        <?php include("sidebarmenu.php"); ?>
        <?php include("header.php"); ?>

        <div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                <h3>Surat Masuk > <small>Data Surat Masuk</small></h3>
              </div>
            </div>

            <div class="clearfix"></div>

            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Data Surat Masuk <?php echo $filter_thn ? "Tahun $filter_thn" : "(Semua)"; ?></h2>
                    <div class="clearfix"></div>
                  </div>
                  
                  <div class="x_content">
                    <form action="" method="post" class="form-inline" style="margin-bottom: 20px;">
                      <div class="form-group">
                        <select name="bulan" class="form-control">
                          <option value="">Pilih Bulan (Semua)</option>
                          <?php
                          $bln_nama = [1=>"Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember"];
                          foreach($bln_nama as $k => $v) {
                              $val = sprintf("%02d", $k);
                              $sel = ($filter_bln == $val) ? "selected" : "";
                              echo "<option value='$val' $sel>$v</option>";
                          }
                          ?>
                        </select>
                      </div>
                      <div class="form-group">
                        <select name="tahun" class="form-control">
                          <option value="">Pilih Tahun (Semua)</option>
                          <?php
                          for ($thn=2017; $thn<=2026; $thn++) {
                              $sel = ($filter_thn == $thn) ? "selected" : "";
                              echo '<option value="'.$thn.'" '.$sel.'>'.$thn.'</option>';
                          }
                          ?>
                        </select>
                      </div>
                      <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> Filter</button>
                      <button type="submit" formaction="downloadlaporan_suratmasuk.php" class="btn btn-success"><i class="fa fa-download"></i> Unduh Laporan Excel</button>
                    </form>

                    <hr>

                    <div class="table-responsive">
                    <table id="datatable" class="table table-striped table-bordered">
                      <thead>
                        <tr>
                          <th>No Urut</th>
                          <th>Tgl Masuk</th>
                          <th>Kode Surat</th>
                          <th>Tgl Surat</th>
                          <th>Pengirim</th>
                          <th>Nomor Surat</th>
                          <th>Perihal</th>
                          <th style="width: 80px;">Aksi</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                          // Query dengan Filter Disposisi Nama User + Filter Tahun/Bulan
                          $sql = "SELECT * FROM tb_suratmasuk WHERE (disposisi1 = '".$_SESSION['nama']."' OR disposisi2 = '".$_SESSION['nama']."' OR disposisi3 = '".$_SESSION['nama']."')";
                          
                          if (!empty($filter_thn)) {
                              $sql .= " AND YEAR(tanggalmasuk_suratmasuk) = '$filter_thn'";
                          }
                          if (!empty($filter_bln)) {
                              $sql .= " AND MONTH(tanggalmasuk_suratmasuk) = '$filter_bln'";
                          }
                          
                          $sql .= " ORDER BY id_suratmasuk DESC";
                          $query = mysqli_query($db, $sql);
                          
                          while($data = mysqli_fetch_array($query)){ ?>
                            <tr>
                              <td><?php echo $data['nomorurut_suratmasuk']; ?></td>
                              <td><?php echo $data['tanggalmasuk_suratmasuk']; ?></td>
                              <td><?php echo $data['kode_suratmasuk']; ?></td>
                              <td><?php echo $data['tanggalsurat_suratmasuk']; ?></td>
                              <td><?php echo $data['pengirim']; ?></td>
                              <td><?php echo $data['nomor_suratmasuk']; ?></td>
                              <td><?php echo $data['perihal_suratmasuk']; ?></td> 
                              <td style="text-align:center;">
                                <div class="action-group">
                                  <a href="../admin/surat_masuk/<?php echo $data['file_suratmasuk']; ?>" class="btn btn-success btn-xs" title="Unduh File"><i class="fa fa-download"></i></a>
                                  <a href="detail-suratmasuk.php?id_suratmasuk=<?php echo $data['id_suratmasuk']; ?>" class="btn btn-info btn-xs" title="Detail"><i class="fa fa-file-image-o"></i></a>
                                </div>
                              </td>
                            </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <footer>
          <div class="pull-right">Capstone Project Teknik Informatika <a href="#">UNISSULA</a></div>
          <div class="clearfix"></div>
        </footer>
      </div>
    </div>

    <script src="../assets/vendors/jquery/dist/jquery.min.js"></script>
    <script src="../assets/vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="../assets/vendors/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="../assets/vendors/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
    <script src="../assets/build/js/custom.min.js"></script>
  </body>
</html>