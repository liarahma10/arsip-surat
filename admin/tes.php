<?php
// ================= WAJIB PALING ATAS =================
ob_clean();
ob_start();
error_reporting(0);

require '../koneksi/koneksi.php';
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

date_default_timezone_set("Asia/Jakarta");

// ================= BUAT OBJEK EXCEL =================
$excelku = new Spreadsheet();
$sheet   = $excelku->getActiveSheet();

// ================= SET PROPERTIES =================
$excelku->getProperties()
        ->setCreator("Rifki")
        ->setLastModifiedBy("Rifki");

// ================= MERGE & HEADER =================
$sheet->mergeCells('A2:H2');
$sheet->setCellValue('A2', 'PEMERINTAH KOTA SAMARINDA');

$sheet->mergeCells('A3:H3');
$sheet->setCellValue('A3', 'KANTOR BALAI KOTA SAMARINDA');

$sheet->mergeCells('A4:H4');
$sheet->setCellValue('A4', 'BAGIAN TATA USAHA');

$sheet->mergeCells('A5:H5');
$sheet->setCellValue('A5', 'Jl.WR.Supratman 12, Telp. 482713');

$sheet->mergeCells('A6:H6');
$sheet->setCellValue('A6', 'DATA SURAT KELUAR TAHUN');

$sheet->getStyle('A2:H6')->applyFromArray([
    'font' => [
        'name' => 'Arial',
        'size' => 14,
        'bold' => true
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER
    ]
]);

// ================= JUDUL KOLOM =================
$sheet->setCellValue('A8', 'No');
$sheet->setCellValue('B8', 'NOMOR SURAT');
$sheet->setCellValue('C8', 'TANGGAL KELUAR');
$sheet->setCellValue('D8', 'KODE SURAT');
$sheet->setCellValue('E8', 'NAMA BAGIAN');
$sheet->setCellValue('F8', 'TANGGAL SURAT');
$sheet->setCellValue('G8', 'KEPADA');
$sheet->setCellValue('H8', 'PERIHAL');

$sheet->getStyle('A8:H8')->applyFromArray([
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER,
        'vertical'   => Alignment::VERTICAL_CENTER
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => 'EEEEEE']
    ],
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN
        ]
    ]
]);

// ================= QUERY DATA =================
$sql1   = "SELECT * FROM tb_suratkeluar";
$query1 = mysqli_query($db, $sql1);

$baris = 9;
$no    = 1;

while ($data = mysqli_fetch_assoc($query1)) {

    $sheet->setCellValue("A".$baris, $no++);
    $sheet->setCellValue("B".$baris, $data['nomor_suratkeluar']);
    $sheet->setCellValue("C".$baris, $data['tanggalkeluar_suratkeluar']);
    $sheet->setCellValue("D".$baris, $data['kode_suratkeluar']);
    $sheet->setCellValue("E".$baris, $data['nama_bagian']);
    $sheet->setCellValue("F".$baris, $data['tanggalsurat_suratkeluar']);
    $sheet->setCellValue("G".$baris, $data['kepada_suratkeluar']);
    $sheet->setCellValue("H".$baris, $data['perihal_suratkeluar']);

    $sheet->getStyle("A{$baris}:H{$baris}")->applyFromArray([
        'alignment' => [
            'vertical' => Alignment::VERTICAL_CENTER
        ],
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN
            ]
        ]
    ]);

    $sheet->getRowDimension($baris)->setRowHeight(25);
    $baris++;
}

// ================= LEBAR KOLOM =================
$sheet->getColumnDimension('A')->setWidth(8.14);
$sheet->getColumnDimension('B')->setWidth(29);
$sheet->getColumnDimension('C')->setWidth(21);
$sheet->getColumnDimension('D')->setWidth(16);
$sheet->getColumnDimension('E')->setWidth(18);
$sheet->getColumnDimension('F')->setWidth(21);
$sheet->getColumnDimension('G')->setWidth(35);
$sheet->getColumnDimension('H')->setWidth(40);

// ================= NAMA SHEET =================
$sheet->setTitle('DataSuratKeluar');

// ================= OUTPUT =================
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="datasuratkeluar.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($excelku);
$writer->save('php://output');

ob_end_flush();
exit;
