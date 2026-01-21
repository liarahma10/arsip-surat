<?php
require '../vendor/autoload.php'; // PhpSpreadsheet
include '../koneksi/koneksi.php';
session_start();
include "login/ceksession.php";

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

// ====================
// Set timezone
// ====================
date_default_timezone_set("Asia/Jakarta");

// ====================
// Spreadsheet baru
// ====================
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// ====================
// Ambil filter
// ====================
$bulan = str_pad($_POST['bulan'] ?? '', 2, '0', STR_PAD_LEFT); // pastikan 2 digit
$tahun = $_POST['tahun'] ?? '';
$nama = mysqli_real_escape_string($db, $_SESSION['nama']);

// ====================
// Query data dengan LIKE untuk disposisi
// ====================
$where = [];

// filter bulan & tahun
if($bulan != '' && $tahun != ''){
    $where[] = "(MONTH(tanggalmasuk_suratmasuk) = '$bulan' AND YEAR(tanggalmasuk_suratmasuk) = '$tahun')";
}

// filter disposisi pakai LIKE
$where[] = "(disposisi1 LIKE '%$nama%' OR disposisi2 LIKE '%$nama%' OR disposisi3 LIKE '%$nama%')";

$where_sql = count($where) ? "WHERE ".implode(" AND ", $where) : "";

// ====================
// Debug SQL (optional, bisa dihapus setelah yakin)
// ====================
// echo $sql = "SELECT * FROM tb_suratmasuk $where_sql ORDER BY tanggalmasuk_suratmasuk ASC"; exit;

$sql = "SELECT * FROM tb_suratmasuk $where_sql ORDER BY tanggalmasuk_suratmasuk ASC";
$query = mysqli_query($db, $sql);
if(!$query){
    exit("Query Error: ".mysqli_error($db));
}

// ====================
// Nama bulan
// ====================
$namaBulanArr = [
    '01'=>'JANUARI','02'=>'FEBRUARI','03'=>'MARET','04'=>'APRIL',
    '05'=>'MEI','06'=>'JUNI','07'=>'JULI','08'=>'AGUSTUS',
    '09'=>'SEPTEMBER','10'=>'OKTOBER','11'=>'NOVEMBER','12'=>'DESEMBER'
];
$namaBulan = $namaBulanArr[$bulan] ?? '';

// ====================
// Nama file
// ====================
$nama_file = "SURAT_MASUK_BAGIAN_{$_SESSION['nama']}";
if($bulan != '' && $tahun != ''){
    $nama_file .= "-$namaBulan-$tahun";
}

// ====================
// Header dokumen
// ====================
$sheet->mergeCells('A2:N2')->setCellValue('A2', "PEMERINTAH KAB BATANG");
$sheet->mergeCells('A3:N3')->setCellValue('A3', "KANTOR PEMERINTAH KAB BATANG");
$sheet->mergeCells('A4:N4')->setCellValue('A4', "BAGIAN {$_SESSION['nama']}");
$sheet->mergeCells('A5:N5')->setCellValue('A5', "Jl. RA Kartini No.1, Bogoran, Kauman, Kec. Batang, Kabupaten Batang, Jawa Tengah 51216");
$sheet->mergeCells('A6:N6')->setCellValue('A6', "DATA SURAT MASUK".($bulan != '' ? " BULAN $namaBulan TAHUN $tahun" : ""));

$sheet->getStyle('A2:N6')->getFont()->setBold(true)->setSize(14);
$sheet->getStyle('A2:N6')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// ====================
// Header tabel
// ====================
$sheet->mergeCells('A8:A9')->setCellValue('A8', "NO");
$sheet->mergeCells('B8:B9')->setCellValue('B8', "NO URUT");
$sheet->mergeCells('C8:F8')->setCellValue('C8', "SURAT MASUK");
$sheet->mergeCells('G8:G9')->setCellValue('G8', "TANGGAL MASUK");
$sheet->mergeCells('H8:H9')->setCellValue('H8', "KODE SURAT");
$sheet->mergeCells('I8:N8')->setCellValue('I8', "DISPOSISI");

$sheet->setCellValue('C9', "ALAMAT PENGIRIM");
$sheet->setCellValue('D9', "NOMOR SURAT");
$sheet->setCellValue('E9', "TANGGAL SURAT");
$sheet->setCellValue('F9', "PERIHAL");
$sheet->setCellValue('I9', "I");
$sheet->setCellValue('J9', "TGL I");
$sheet->setCellValue('K9', "II");
$sheet->setCellValue('L9', "TGL II");
$sheet->setCellValue('M9', "III");
$sheet->setCellValue('N9', "TGL III");

$headerStyle = [
    'fill' => ['fillType'=>Fill::FILL_SOLID, 'startColor'=>['rgb'=>'EEEEEE']],
    'borders'=>['allBorders'=>['borderStyle'=>Border::BORDER_THIN]],
    'alignment'=>['horizontal'=>Alignment::HORIZONTAL_CENTER,'vertical'=>Alignment::VERTICAL_CENTER]
];
$sheet->getStyle('A8:N9')->applyFromArray($headerStyle);

// ====================
// Tulis data
// ====================
$row = 10;
$no = 1;

// Jika query kosong, tulis baris info
if(mysqli_num_rows($query) == 0){
    $sheet->mergeCells("A$row:N$row");
    $sheet->setCellValue("A$row", "DATA TIDAK DITEMUKAN / FILTER TIDAK COCOK");
    $sheet->getStyle("A$row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
}else{
    while($data = mysqli_fetch_assoc($query)){
        $sheet->setCellValue("A$row", $no++);
        $sheet->setCellValue("B$row", $data['nomorurut_suratmasuk']);
        $sheet->setCellValue("C$row", $data['pengirim']);
        $sheet->setCellValue("D$row", $data['nomor_suratmasuk']);
        $sheet->setCellValue("E$row", $data['tanggalsurat_suratmasuk']);
        $sheet->setCellValue("F$row", $data['perihal_suratmasuk']);
        $sheet->setCellValue("G$row", $data['tanggalmasuk_suratmasuk']);
        $sheet->setCellValue("H$row", $data['kode_suratmasuk']);
        $sheet->setCellValue("I$row", $data['disposisi1']);
        $sheet->setCellValue("J$row", $data['tanggal_disposisi1']);
        $sheet->setCellValue("K$row", $data['disposisi2']);
        $sheet->setCellValue("L$row", $data['tanggal_disposisi2']);
        $sheet->setCellValue("M$row", $data['disposisi3']);
        $sheet->setCellValue("N$row", $data['tanggal_disposisi3']);

        $sheet->getStyle("A$row:N$row")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle("C$row:F$row")->getAlignment()->setWrapText(true);

        $row++;
    }
}

// ====================
// Column width
// ====================
$widths = [
    'A'=>8,'B'=>13,'C'=>29,'D'=>30,'E'=>16,'F'=>39,
    'G'=>28,'H'=>18,'I'=>21,'J'=>21,'K'=>21,'L'=>21,'M'=>21,'N'=>21
];
foreach($widths as $col=>$w) $sheet->getColumnDimension($col)->setWidth($w);

// ====================
// Page setup
// ====================
$sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
$sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_LEGAL);

// ====================
// Output Excel
// ====================
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment;filename=\"$nama_file.xlsx\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
