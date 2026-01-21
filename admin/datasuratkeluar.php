<!DOCTYPE html>
<?php
session_start();
include "login/ceksession.php";
include '../koneksi/koneksi.php';

// Menangkap input filter dari user
$filter_thn = isset($_POST['tahun']) ? $_POST['tahun'] : '';
$filter_bln = isset($_POST['bulan']) ? $_POST['bulan'] : '';
?>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Arsip Surat Kab Batang</title>
    <link href="../assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link href="../assets/vendors/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
    <link href="../assets/build/css/custom.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="../img/icon.ico">
</head>

<body class="nav-md">
    <div class="container body">
        <div class="main_container">
            <?php include("sidebarmenu.php"); ?>
            <?php include("header.php"); ?>

            <div class="right_col" role="main">
                <div class="page-title">
                    <div class="title_left">
                        <h3>Surat Keluar > <small>Data Surat Keluar</small></h3>
                    </div>
                </div>

                <div class="clearfix"></div>

                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="x_panel">
                            <div class="x_title">
                                <h2>Data Surat Keluar <?php echo $filter_thn ? "Tahun $filter_thn" : ""; ?></h2>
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
                                            $thn_skrg = date('Y');
                                            for ($t=2017; $t<=$thn_skrg + 1; $t++) {
                                                $sel = ($filter_thn == $t) ? "selected" : "";
                                                echo "<option value='$t' $sel>$t</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> Filter</button>
                                    <button type="submit" formaction="downloadlaporan_suratkeluar.php" class="btn btn-success"><i class="fa fa-download"></i> Unduh Laporan</button>
                                    <a href="inputsuratkeluar.php" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Data</a>
                                    
                                </form>

                                <div class="table-responsive">
                                    <table id="datatable" class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Nomor Surat</th>
                                                <th>Tanggal Keluar</th>
                                                <th>Kode Surat</th>
                                                <th>Tanggal Surat</th>
                                                <th>Bagian</th>
                                                <th>Kepada</th>
                                                <th>Perihal</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // Logika Filter SQL
                                            $sql = "SELECT * FROM tb_suratkeluar WHERE 1=1";
                                            if (!empty($filter_thn)) {
                                                $sql .= " AND YEAR(tanggalkeluar_suratkeluar) = '$filter_thn'";
                                            }
                                            if (!empty($filter_bln)) {
                                                $sql .= " AND MONTH(tanggalkeluar_suratkeluar) = '$filter_bln'";
                                            }
                                            $sql .= " ORDER BY id_suratkeluar DESC";
                                            
                                            $query = mysqli_query($db, $sql);
                                            while($data = mysqli_fetch_array($query)){ ?>
                                            <tr>
                                                <td><?php echo $data['nomor_suratkeluar']; ?></td>
                                                <td><?php echo $data['tanggalkeluar_suratkeluar']; ?></td>
                                                <td><?php echo $data['kode_suratkeluar']; ?></td>
                                                <td><?php echo $data['tanggalsurat_suratkeluar']; ?></td>
                                                <td><?php echo $data['nama_bagian']; ?></td>
                                                <td><?php echo $data['kepada_suratkeluar']; ?></td>
                                                <td><?php echo $data['perihal_suratkeluar']; ?></td>
                                                <td style="text-align:center;">
                                                    <a href="surat_keluar/<?php echo $data['file_suratkeluar']; ?>" class="btn btn-success btn-xs"><i class="fa fa-download"></i></a>
                                                    <a href="detail-suratkeluar.php?id_suratkeluar=<?php echo $data['id_suratkeluar']; ?>" class="btn btn-info btn-xs"><i class="fa fa-file-image-o"></i></a>
                                                    <a href="editsuratkeluar.php?id_suratkeluar=<?php echo $data['id_suratkeluar']; ?>" class="btn btn-default btn-xs"><i class="fa fa-edit"></i></a>
                                                    <a onclick="return confirm('Hapus data?')" href="proses/proses_hapussuratkeluar.php?id_suratkeluar=<?php echo $data['id_suratkeluar']; ?>" class="btn btn-danger btn-xs"><i class="fa fa-trash"></i></a>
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
    </div>
<style>
/* ===== PERBESAR TABEL GLOBAL ===== */
table.dataTable {
    font-size: 14px;           /* dari default ±12px */
}

table.dataTable thead th {
    font-size: 14px;
    padding: 10px 8px;
}

table.dataTable tbody td {
    padding: 9px 8px;
    vertical-align: middle;
}

/* ===== PERBESAR TOMBOL AKSI ===== */
.btn-xs {
    padding: 5px 8px;
    font-size: 12px;
    line-height: 1.4;
}

/* JARAK ANTAR TOMBOL */
td a.btn {
    margin: 0 2px;
}
</style>

    <script src="../assets/vendors/jquery/dist/jquery.min.js"></script>
    <script src="../assets/vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="../assets/vendors/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="../assets/vendors/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
    <script src="../assets/build/js/custom.min.js"></script>
    <footer>
          <div class="pull-right">
            Capstone Project Teknik Informatika <a href="https://colorlib.com">UNISSULA</a>
          </div>
          <div class="clearfix"></div>
        </footer>
        <!-- /footer content -->
      </div>
</body>
</html>