<!DOCTYPE html>
<?php
session_start();
include "login/ceksession.php";
include '../koneksi/koneksi.php';

// Filter
$filter_thn = isset($_POST['tahun']) ? $_POST['tahun'] : '';
$filter_bln = isset($_POST['bulan']) ? $_POST['bulan'] : '';
?>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Arsip Surat Kab Batang</title>

    <!-- CSS SAMA DENGAN SURAT KELUAR -->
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
            <h3>Surat Masuk > <small>Data Surat Masuk</small></h3>
        </div>
    </div>

    <div class="clearfix"></div>

    <div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">

        <div class="x_title">
            <h2>Data Surat Masuk <?php echo $filter_thn ? "Tahun $filter_thn" : ""; ?></h2>
            <div class="clearfix"></div>
        </div>

        <div class="x_content">

            <!-- FILTER (SAMA STRUKTUR DENGAN SURAT KELUAR) -->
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
                        for ($t=2017; $t<=date('Y')+1; $t++) {
                            $sel = ($filter_thn == $t) ? "selected" : "";
                            echo "<option value='$t' $sel>$t</option>";
                        }
                        ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-filter"></i> Filter
                </button>

                <button type="submit" formaction="downloadlaporan_suratmasuk.php" class="btn btn-success">
                    <i class="fa fa-download"></i> Unduh Laporan
                </button>

                <a href="inputsuratmasuk.php" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Tambah Data
                </a>
            </form>

            <!-- TABEL (ID, CLASS, UKURAN = SAMA) -->
            <div class="table-responsive">
                <table id="datatable" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>No Urut</th>
                            <th>Tanggal Masuk</th>
                            <th>Kode Surat</th>
                            <th>Pengirim</th>
                            <th>Perihal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php
                    $sql = "SELECT * FROM tb_suratmasuk WHERE 1=1";
                    if (!empty($filter_thn)) {
                        $sql .= " AND YEAR(tanggalmasuk_suratmasuk) = '$filter_thn'";
                    }
                    if (!empty($filter_bln)) {
                        $sql .= " AND MONTH(tanggalmasuk_suratmasuk) = '$filter_bln'";
                    }
                    $sql .= " ORDER BY id_suratmasuk DESC";

                    $query = mysqli_query($db, $sql);
                    while($data = mysqli_fetch_array($query)){
                    ?>
                        <tr>
                            <td><?php echo $data['nomorurut_suratmasuk']; ?></td>
                            <td><?php echo $data['tanggalmasuk_suratmasuk']; ?></td>
                            <td><?php echo $data['kode_suratmasuk']; ?></td>
                            <td><?php echo $data['pengirim']; ?></td>
                            <td><?php echo $data['perihal_suratmasuk']; ?></td>
                            <td style="text-align:center;">
                                <a href="surat_masuk/<?php echo $data['file_suratmasuk']; ?>" class="btn btn-success btn-xs">
                                    <i class="fa fa-download"></i>
                                </a>
                                <a href="detail-suratmasuk.php?id_suratmasuk=<?php echo $data['id_suratmasuk']; ?>" class="btn btn-info btn-xs">
                                    <i class="fa fa-file-image-o"></i>
                                </a>
                                <a href="editsuratmasuk.php?id_suratmasuk=<?php echo $data['id_suratmasuk']; ?>" class="btn btn-default btn-xs">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <a onclick="return confirm('Hapus data?')" 
                                   href="proses/proses_hapussuratmasuk.php?id=<?php echo $data['id_suratmasuk']; ?>&table=suratmasuk&file_column=file_suratmasuk"
                                   class="btn btn-danger btn-xs">
                                    <i class="fa fa-trash"></i>
                                </a>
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

<!-- JS SAMA -->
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

</body>
</html>
