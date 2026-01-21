<?php
ob_start();
session_start();

// 1. KONEKSI & LIBRARY
require "login/ceksession_excel.php";
require '../koneksi/koneksi.php';    
require '../vendor/autoload.php';   

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

// 2. TANGKAP FILTER
$bulan = isset($_POST['bulan']) ? $_POST['bulan'] : '';
$tahun = isset($_POST['tahun']) ? $_POST['tahun'] : '';

$sql = "SELECT * FROM tb_suratkeluar WHERE 1=1";
if (!empty($bulan) && !empty($tahun)) {
    $cari = $tahun . "-" . $bulan;
    $sql .= " AND tanggalkeluar_suratkeluar LIKE '$cari%'";
} elseif (!empty($tahun)) {
    $sql .= " AND tanggalkeluar_suratkeluar LIKE '$tahun%'";
}
$sql .= " ORDER BY tanggalkeluar_suratkeluar ASC";
$query = mysqli_query($db, $sql);

if (mysqli_num_rows($query) == 0) {
    echo "<script>alert('Data tidak ditemukan!'); window.history.back();</script>";
    exit;
}

// 3. INISIALISASI
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Data Surat Keluar');

// 4. HEADER INSTANSI
$sheet->mergeCells('A2:H2')->setCellValue('A2', 'PEMERINTAH KAB BATANG');
$sheet->mergeCells('A3:H3')->setCellValue('A3', 'KANTOR PEMERINTAH KAB BATANG');
$sheet->mergeCells('A4:H4')->setCellValue('A4', 'DINAS PEMBERDAYAAN MASYARAKAT DAN DESA');
$sheet->mergeCells('A5:H5')->setCellValue('A5', 'Jl. RA Kartini No.1, Bogoran, Kauman, Kec. Batang, Batang 51216');
$sheet->mergeCells('A6:H6')->setCellValue('A6', 'LAPORAN DATA SURAT KELUAR');

$sheet->getStyle('A2:H6')->applyFromArray([
    'font' => ['bold' => true, 'size' => 12],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
]);

// 5. HEADER TABEL
$sheet->fromArray(['No', 'Nomor Surat', 'Tanggal Keluar', 'Kode Surat', 'Nama Bagian', 'Tanggal Surat', 'Kepada', 'Perihal'], null, 'A8');
$sheet->getStyle('A8:H8')->applyFromArray([
    'font' => ['bold' => true],
    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFEEEEEE']],
    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
]);

// 6. LOOPING DATA & HITUNG PANJANG TEKS TERPANJANG
$row = 9; 
$no = 1;
$maxCharPerihal = 10; // Nilai default minimal lebar kolom Perihal

while ($d = mysqli_fetch_assoc($query)) {
    $sheet->setCellValue('A' . $row, $no++);
    $sheet->setCellValue('B' . $row, $d['nomor_suratkeluar']);
    $sheet->setCellValue('C' . $row, $d['tanggalkeluar_suratkeluar']);
    $sheet->setCellValue('D' . $row, $d['kode_suratkeluar']);
    $sheet->setCellValue('E' . $row, $d['nama_bagian']);
    $sheet->setCellValue('F' . $row, $d['tanggalsurat_suratkeluar']);
    $sheet->setCellValue('G' . $row, $d['kepada_suratkeluar']);
    $sheet->setCellValue('H' . $row, $d['perihal_suratkeluar']);

    // Cek panjang karakter perihal untuk menentukan lebar nanti
    $currentLength = strlen($d['perihal_suratkeluar']);
    if ($currentLength > $maxCharPerihal) {
        $maxCharPerihal = $currentLength;
    }

    $sheet->getStyle("A$row:H$row")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
    $sheet->getStyle('H' . $row)->getAlignment()->setWrapText(false); // Pastikan TIDAK melipat teks
    $row++;
}

// 7. PENGATURAN LEBAR KOLOM (MANUAL CALCULATION)
foreach (range('A', 'G') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// KOLOM H (PERIHAL): Paksa lebar berdasarkan jumlah karakter + buffer (jarak)
// Kita gunakan rumus: jumlah karakter * 1.2 (untuk kompensasi ukuran font)
$finalWidth = ($maxCharPerihal * 1.2) + 2; 

// Batasi agar tidak terlalu gila lebarnya (misal maksimal 100)
if ($finalWidth > 100) $finalWidth = 100;

$sheet->getColumnDimension('H')->setAutoSize(false); // Matikan auto agar manual jalan
$sheet->getColumnDimension('H')->setWidth($finalWidth); 

// 8. DOWNLOAD
if (ob_get_length()) ob_end_clean();

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"Laporan_Surat_Keluar_".date('d-m-Y').".xlsx\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>