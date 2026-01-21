<?php
if (
    !isset($_POST['bulan']) || 
    !isset($_POST['tahun']) || 
    $_POST['bulan'] == '' || 
    $_POST['tahun'] == ''
) {
    die('ERROR: Bulan atau Tahun belum dipilih');
}


// ================== WAJIB PALING ATAS ==================
ob_clean();
ob_start();
error_reporting(0);

session_start();
include "login/ceksession.php";
require '../koneksi/koneksi.php';
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

// ================== AMBIL DATA ==================
$id = $_GET['id_suratmasuk'];
$query = mysqli_query($db, "SELECT * FROM tb_suratmasuk WHERE id_suratmasuk='$id'");
$data  = mysqli_fetch_assoc($query);

$tgl_surat = date('d/m/Y', strtotime($data['tanggalsurat_suratmasuk']));
$tgl_masuk = date('d/m/Y', strtotime($data['tanggalmasuk_suratmasuk']));
$tahun     = date('Y', strtotime($data['tanggalmasuk_suratmasuk']));
$bulan     = date('m', strtotime($data['tanggalmasuk_suratmasuk']));

$bulanArr = [
 '01'=>'JAN-','02'=>'FEB-','03'=>'MAR-','04'=>'APR-','05'=>'MEI-','06'=>'JUN-',
 '07'=>'JUL-','08'=>'AUG-','09'=>'SEPT-','10'=>'OKT-','11'=>'NOV-','12'=>'DES-'
];

$nama_file = $tahun.'-'.$data['nomorurut_suratmasuk'].'-disposisi';

// ================== EXCEL ==================
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// ================== PAGE SETUP ==================
$sheet->getPageSetup()
      ->setOrientation(PageSetup::ORIENTATION_PORTRAIT)
      ->setPaperSize(PageSetup::PAPERSIZE_LEGAL);

$sheet->getPageMargins()
      ->setTop(0.175)
      ->setRight(1.574)
      ->setLeft(0.787)
      ->setBottom(0.748);

// ================== UKURAN KOLOM ==================
$cols = [
 'A'=>4.5,'B'=>3.2,'C'=>4.35,'D'=>3.2,'E'=>3.2,'F'=>3.2,'G'=>3.2,'H'=>3.2,
 'I'=>3.2,'J'=>1,'K'=>3.2,'L'=>3.2,'M'=>3.2,'N'=>3.2,'O'=>1.8,'P'=>3.2,
 'Q'=>3.2,'R'=>3.2,'S'=>3.2,'T'=>3.2,'U'=>3.2,'V'=>3.2,'W'=>3.2,'X'=>3.2,'Y'=>3.2
];
foreach ($cols as $c=>$w) $sheet->getColumnDimension($c)->setWidth($w);

// ================== TINGGI BARIS ==================
$rows = [
 1=>33,2=>30,3=>17.25,4=>17.25,5=>17.25,6=>17.25,7=>12,
 8=>17.25,9=>11.25,10=>15.75,11=>15.75,12=>14.25,13=>17.25
];
foreach ($rows as $r=>$h) $sheet->getRowDimension($r)->setRowHeight($h);

// ================== MERGE CELL ==================
$sheet->mergeCells('N1:R1');
$sheet->mergeCells('U1:X1');
$sheet->mergeCells('S1:T1');
$sheet->mergeCells('D3:V6');
$sheet->mergeCells('B8:X8');
$sheet->mergeCells('D11:H11');
$sheet->mergeCells('K11:T11');
$sheet->mergeCells('B13:H13');
$sheet->mergeCells('M13:S13');

// ================== STYLE UMUM ==================
$sheet->getStyle('A1:Y13')->applyFromArray([
 'font'=>['name'=>'Calibri','size'=>13],
 'alignment'=>['horizontal'=>Alignment::HORIZONTAL_CENTER]
]);

$sheet->getStyle('D3:V6')->getAlignment()
      ->setWrapText(true)
      ->setVertical(Alignment::VERTICAL_CENTER);

// ================== ISI DATA ==================
$sheet->setCellValue('N1',$data['kode_suratmasuk']);
$sheet->setCellValue('U1',$data['nomorurut_suratmasuk']);
$sheet->setCellValue('S1',$bulanArr[$bulan]);
$sheet->setCellValue('D3',$data['perihal_suratmasuk']);
$sheet->setCellValue('B8',$data['pengirim']);
$sheet->setCellValue('D11',$tgl_surat);
$sheet->setCellValue('K11',$data['nomor_suratmasuk']);
$sheet->setCellValue('B13',$data['disposisi1']);
$sheet->setCellValue('M13',$tgl_masuk);

// ================== SHEET NAME ==================
$sheet->setTitle('DataDisposisi');

// ================== OUTPUT ==================
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="'.$nama_file.'.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');

ob_end_flush();
exit;
