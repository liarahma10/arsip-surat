<?php
ob_clean();
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require "login/ceksession_excel.php";
require '../koneksi/koneksi.php';
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

// VALIDASI
$bulan = str_pad($_POST['bulan'] ?? '', 2, "0", STR_PAD_LEFT);
$tahun = $_POST['tahun'] ?? '';
if($bulan == '' || $tahun == '' || !is_numeric($bulan) || !is_numeric($tahun)){
    die("Silakan pilih Bulan dan Tahun yang benar");
}

$nama_file = "Disposisi_$tahun-$bulan.xlsx";

// QUERY
$query = mysqli_query($db,
    "SELECT id_suratmasuk, nomor_suratmasuk, pengirim, kepada_suratmasuk,
            disposisi1, tanggal_disposisi1,
            disposisi2, tanggal_disposisi2,
            disposisi3, tanggal_disposisi3, operator
     FROM tb_suratmasuk
     WHERE tanggalmasuk_suratmasuk LIKE '$tahun-$bulan%'"
) or die(mysqli_error($db));

if(mysqli_num_rows($query) == 0){
    die("Tidak ada data Disposisi untuk bulan $bulan dan tahun $tahun");
}

// SPREADSHEET
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// HEADER
$sheet->mergeCells('A1:K1')->setCellValue('A1','DISPOSISI SURAT MASUK');
$sheet->getStyle('A1:K1')->getFont()->setBold(true)->setSize(14);
$sheet->getStyle('A1:K1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// KOLOM
$sheet->fromArray([
    'NO','NOMOR SURAT','PENGIRIM','KEPADA','DISPOSISI I','TGL I',
    'DISPOSISI II','TGL II','DISPOSISI III','TGL III','OPERATOR'
], '', 'A3');

$sheet->getStyle('A3:K3')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
$sheet->getStyle('A3:K3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// DATA
$row = 4; $no = 1;
while($d = mysqli_fetch_assoc($query)){
    $sheet->fromArray([
        $no++,
        $d['nomor_suratmasuk'],
        $d['pengirim'],
        $d['kepada_suratmasuk'],
        $d['disposisi1'],
        $d['tanggal_disposisi1'],
        $d['disposisi2'],
        $d['tanggal_disposisi2'],
        $d['disposisi3'],
        $d['tanggal_disposisi3'],
        $d['operator']
    ], null, "A$row");

    $sheet->getStyle("A$row:K$row")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
    $row++;
}

// AUTO SIZE & LANDSCAPE
foreach(range('A','K') as $col) $sheet->getColumnDimension($col)->setAutoSize(true);
$sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);

// OUTPUT
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$nama_file\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
ob_end_flush();
exit;
