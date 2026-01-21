<!DOCTYPE html>
<?php
session_start();
include "login/ceksession.php";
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
    <link href="../assets/vendors/nprogress/nprogress.css" rel="stylesheet">
    <link href="../assets/vendors/iCheck/skins/flat/green.css" rel="stylesheet">
    <link href="../assets/vendors/select2/dist/css/select2.min.css" rel="stylesheet">
    <link href="../assets/vendors/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
    <link href="../assets/vendors/bootstrap-datetimepicker/build/css/bootstrap-datetimepicker.css" rel="stylesheet">
    <link rel="shortcut icon" href="../img/icon.ico">
    <link href="../assets/build/css/custom.min.css" rel="stylesheet">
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
                <h3>Surat Keluar</h3>
              </div>
            </div>
            <div class="clearfix"></div>
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Surat Keluar <small>Tambah Surat Keluar</small></h2>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <br />
                    <form action="proses/proses_inputsuratkeluar.php" name="formsuratkeluar" method="post" enctype="multipart/form-data" id="demo-form2" data-parsley-validate class="form-horizontal form-label-left">
                      
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Tanggal Keluar <span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                          <div class='input-group date' id='myDatepicker4'>
                              <input type='text' id="tanggalkeluar_suratkeluar" name="tanggalkeluar_suratkeluar" required="required" class="form-control" readonly="readonly" />
                              <span class="input-group-addon">
                                 <span class="glyphicon glyphicon-calendar"></span>
                              </span>
                          </div>
                        </div>
                      </div>

                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Kode Surat <span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                          <input type="text" onkeyup="validAngka(this)" id="kode_suratkeluar" name="kode_suratkeluar" required="required" maxlength="7" placeholder="Masukkan Kode Surat" class="form-control col-md-7 col-xs-12">
                          <br><a href="file/kode_klasifikasi_surat.xlsx"><b>Lihat Kode Klasifikasi Surat</b></a>
                        </div>
                      </div>

                      <?php 
                        include '../koneksi/koneksi.php';
                        // Perbaikan logika nomor otomatis (Mencegah Error Null)
                        $sql2     = "SELECT nomor_suratkeluar FROM tb_suratkeluar ORDER BY nomor_suratkeluar DESC LIMIT 1";  
                        $query2   = mysqli_query($db, $sql2);
                        $jumlah   = mysqli_num_rows($query2);

                        if ($jumlah == 0) {
                          $nomorbaru = "0001";
                        } else {
                          $data_sm   = mysqli_fetch_array($query2);
                          $nomor     = $data_sm['nomor_suratkeluar'];
                          $nomormax  = substr($nomor, 0, 4);
                          $nomorbaru = sprintf("%04d", intval($nomormax) + 1);
                        }
                      ?>

                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Nomor Surat <span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                          <input value="<?php echo $nomorbaru; ?>" type="text" id="nomor_suratkeluar" name="nomor_suratkeluar" required="required" maxlength="35" placeholder="Masukkan Nomor Surat" class="form-control col-md-7 col-xs-12">
                          <br><small>4 Digit Awal merupakan Nomor Surat (Pastikan Lihat Nomor Sebelumnya)</small>
                        </div>
                      </div>

                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Bagian <span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                          <select name="nama_bagian" class="select2_single form-control" tabindex="-1">
                            <option></option>
                            <?php 
                                $sql_b = "SELECT nama_bagian FROM tb_bagian";                        
                                $query_b = mysqli_query($db, $sql_b);
                                while ($row_b = mysqli_fetch_array($query_b)){
                                    echo '<option value="'.$row_b['nama_bagian'].'">'.$row_b['nama_bagian'].'</option>';
                                } 
                            ?> 
                          </select>
                        </div>
                      </div>

                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Tanggal Surat <span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                          <fieldset>
                            <div class="control-group">
                              <div class="controls">
                                <input type="text" class="form-control has-feedback-left" id="single_cal3" name="tanggalsurat_suratkeluar" required="required" readonly="readonly">
                                <span class="fa fa-calendar-o form-control-feedback left" aria-hidden="true"></span>
                              </div>
                            </div>
                          </fieldset>
                        </div>
                      </div>

                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Kepada <span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                          <input type="text" id="kepada_suratkeluar" name="kepada_suratkeluar" required="required" placeholder="Masukkan Tujuan Surat" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>

                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Perihal <span class="required">*</span></label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                          <textarea id="perihal_suratkeluar" name="perihal_suratkeluar" required="required" class="form-control" rows="3" placeholder='Masukkan Perihal Surat'></textarea>
                        </div>
                      </div>

                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12">File</label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                         <input name="file_suratkeluar" accept="application/pdf" type="file" id="file_suratkeluar" class="form-control" autocomplete="off"/>
                         <small>*Opsional (Maks 10mb, Format PDF)</small>
                        </div>
                      </div>

                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12">Operator</label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                          <input value="<?php echo $_SESSION['nama'];?>" type="text" id="operator" name="operator" required="required" readonly="readonly" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>

                      <div class="ln_solid"></div>
                      <div class="form-group">
                        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                          <a href="datasuratkeluar.php" class="btn btn-success"><span class="glyphicon glyphicon-arrow-left"></span> Batal</a>
                          <button type="submit" name="input" value="Simpan" class="btn btn-primary"><i class="glyphicon glyphicon-plus"></i> Simpan</button>
                        </div>
                      </div>

                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <footer>
          <div class="pull-right">
            Capstone Project Teknik Informatika <a href="#">UNISSULA</a>
          </div>
          <div class="clearfix"></div>
        </footer>
      </div>
    </div>

    <script src="../assets/vendors/jquery/dist/jquery.min.js"></script>
    <script src="../assets/vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="../assets/vendors/fastclick/lib/fastclick.js"></script>
    <script src="../assets/vendors/nprogress/nprogress.js"></script>
    <script src="../assets/vendors/moment/min/moment.min.js"></script>
    <script src="../assets/vendors/bootstrap-daterangepicker/daterangepicker.js"></script>
    <script src="../assets/vendors/bootstrap-datetimepicker/build/js/bootstrap-datetimepicker.min.js"></script>
    <script src="../assets/vendors/select2/dist/js/select2.full.min.js"></script>
    <script src="../assets/build/js/custom.min.js"></script>

    <script>
        $('#myDatepicker4').datetimepicker({
            ignoreReadonly: true,
            allowInputToggle: true
        });

        function validAngka(a) {
          if(!/^[0-9.]+$/.test(a.value)) {
            a.value = a.value.substring(0, a.value.length - 1);
          }
        }
    </script>
  </body>
</html>