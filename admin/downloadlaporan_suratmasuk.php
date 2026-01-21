<?php
ob_clean();
ob_start();
error_reporting(0);

session_start();
require "login/ceksession_excel.php";
require '../koneksi/koneksi.php';
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

$bulan = isset($_POST['bulan']) ? $_POST['bulan'] : '';
$tahun = isset($_POST['tahun']) ? $_POST['tahun'] : '';

if (empty($tahun)) {
    echo "<script>alert('Pilih Tahun Terlebih Dahulu!'); window.history.back();</script>";
    exit;
}

// SQL Filter
$sql = "SELECT * FROM tb_suratmasuk WHERE YEAR(tanggalmasuk_suratmasuk) = '$tahun'";
if (!empty($bulan)) $sql .= " AND MONTH(tanggalmasuk_suratmasuk) = '$bulan'";
$sql .= " ORDER BY id_suratmasuk ASC";
$query = mysqli_query($db, $sql);

if(mysqli_num_rows($query) == 0){
    echo "<script>alert('Data tidak ditemukan!'); window.history.back();</script>";
    exit;
}

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Header
$sheet->mergeCells('A2:N6');
$sheet->setCellValue('A2', "PEMERINTAH KAB BATANG\nKANTOR PEMERINTAH KAB BATANG\nDINAS PEMBERDAYAAN MASYARAKAT DAN DESA\nDATA SURAT MASUK TAHUN $tahun");
$sheet->getStyle('A2')->getAlignment()->setWrapText(true)->setHorizontal(Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);

// Header Tabel
$sheet->fromArray(['No','No Urut','Pengirim','Nomor Surat','Tgl Surat','Perihal','Tgl Masuk','Kode Surat','Disp I','Tgl I','Disp II','Tgl II','Disp III','Tgl III'], null, 'A8');
$sheet->getStyle('A8:N8')->getFont()->setBold(true);

$row = 9;
$no = 1;
while($d = mysqli_fetch_assoc($query)) {
    $sheet->fromArray([$no++, $d['nomorurut_suratmasuk'], $d['pengirim'], $d['nomor_suratmasuk'], $d['tanggalsurat_suratmasuk'], $d['perihal_suratmasuk'], $d['tanggalmasuk_suratmasuk'], $d['kode_suratmasuk'], $d['disposisi1'], $d['tanggal_disposisi1'], $d['disposisi2'], $d['tanggal_disposisi2'], $d['disposisi3'], $d['tanggal_disposisi3']], null, "A$row");
    $sheet->getStyle("A$row:N$row")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
    $row++;
}

foreach(range('A','N') as $col) { $sheet->getColumnDimension($col)->setAutoSize(true); }

ob_end_clean();
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"Laporan_Surat_Masuk_$tahun.xlsx\"");
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;