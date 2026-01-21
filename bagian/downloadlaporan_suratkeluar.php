<?php
// Menghentikan output buffer agar file tidak corrupt
ob_start();
session_start();

// Memanggil library dan koneksi (Pastikan path folder vendor benar)
require '../vendor/autoload.php'; 
include '../koneksi/koneksi.php';
include "login/ceksession.php";

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

// Set timezone Jakarta
date_default_timezone_set("Asia/Jakarta");

// Ambil data filter dari form
// Jika user tidak pilih bulan/tahun, variabel akan berisi string kosong
$bulan = isset($_POST['bulan']) && $_POST['bulan'] != "Pilih Bulan" ? $_POST['bulan'] : '';
$tahun = isset($_POST['tahun']) && $_POST['tahun'] != "Pilih Tahun" ? $_POST['tahun'] : '';
$nama_bagian = $_SESSION['nama'] ?? '';

// ==========================================
// QUERY DATABASE (Sangat Penting)
// ==========================================
// Menyeleksi data berdasarkan bagian yang sedang login
$sql = "SELECT * FROM tb_suratkeluar WHERE nama_bagian = '$nama_bagian'";

// Tambahkan filter Bulan hanya jika dipilih
if(!empty($bulan)){
    $sql .= " AND MONTH(tanggalkeluar_suratkeluar) = '$bulan'";
}

// Tambahkan filter Tahun hanya jika dipilih
if(!empty($tahun)){
    $sql .= " AND YEAR(tanggalkeluar_suratkeluar) = '$tahun'";
}

$sql .= " ORDER BY tanggalkeluar_suratkeluar ASC";
$query = mysqli_query($db, $sql);

if(!$query){
    exit("Query Error: ".mysqli_error($db));
}

// ==========================================
// SETTING EXCEL
// ==========================================
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Laporan Surat Keluar');

// Header Dokumen
$sheet->mergeCells('A2:H2')->setCellValue('A2', "PEMERINTAH KAB BATANG");
$sheet->mergeCells('A3:H3')->setCellValue('A3', "BAGIAN: " . strtoupper($nama_bagian));
$sheet->mergeCells('A4:H4')->setCellValue('A4', "LAPORAN DATA SURAT KELUAR");

$sheet->getStyle('A2:H4')->getFont()->setBold(true)->setSize(12);
$sheet->getStyle('A2:H4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// Header Tabel
$headers = ['NO', 'NOMOR SURAT', 'TANGGAL KELUAR', 'KODE SURAT', 'TANGGAL SURAT', 'BAGIAN', 'KEPADA', 'PERIHAL'];
$sheet->fromArray($headers, NULL, 'A6');

// Style Header Tabel
$headerStyle = [
    'font' => ['bold' => true],
    'fill' => ['fillType'=>Fill::FILL_SOLID, 'startColor'=>['rgb'=>'EEEEEE']],
    'borders'=>['allBorders'=>['borderStyle'=>Border::BORDER_THIN]],
    'alignment'=>['horizontal'=>Alignment::HORIZONTAL_CENTER]
];
$sheet->getStyle('A6:H6')->applyFromArray($headerStyle);

// Isi Data
$rowNum = 7;
$no = 1;

if(mysqli_num_rows($query) == 0){
    // Jika data tetap tidak ada, tampilkan pesan di Excel
    $sheet->mergeCells("A$rowNum:H$rowNum");
    $sheet->setCellValue("A$rowNum", "DATA TIDAK DITEMUKAN PADA DATABASE");
    $sheet->getStyle("A$rowNum")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
} else {
    while($data = mysqli_fetch_assoc($query)){
        $sheet->setCellValue("A$rowNum", $no++);
        $sheet->setCellValue("B$rowNum", $data['nomor_suratkeluar']);
        $sheet->setCellValue("C$rowNum", $data['tanggalkeluar_suratkeluar']);
        $sheet->setCellValue("D$rowNum", $data['kode_suratkeluar']);
        $sheet->setCellValue("E$rowNum", $data['tanggalsurat_suratkeluar']);
        $sheet->setCellValue("F$rowNum", $data['nama_bagian']);
        $sheet->setCellValue("G$rowNum", $data['kepada_suratkeluar']);
        $sheet->setCellValue("H$rowNum", $data['perihal_suratkeluar']);

        // Tambah Border ke setiap baris
        $sheet->getStyle("A$rowNum:H$rowNum")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $rowNum++;
    }
}

// Auto size kolom agar tidak terpotong
foreach(range('A','H') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// ==========================================
// PROSES DOWNLOAD
// ==========================================
if (ob_get_length()) ob_end_clean();

$filename = "LAPORAN_SURAT_KELUAR_" . date('YmdHis') . ".xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment;filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;