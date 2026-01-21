<?php
session_start();
include '../../koneksi/koneksi.php';

// Ambil data dari form dan bersihkan untuk keamanan
$tanggalkeluar_suratkeluar = mysqli_real_escape_string($db,$_POST['tanggalkeluar_suratkeluar']);
$kode_suratkeluar          = mysqli_real_escape_string($db,$_POST['kode_suratkeluar']);
$nomor_suratkeluar         = mysqli_real_escape_string($db,$_POST['nomor_suratkeluar']);
$nama_bagian               = mysqli_real_escape_string($db,$_POST['nama_bagian']);
$tanggalsurat_suratkeluar  = mysqli_real_escape_string($db,$_POST['tanggalsurat_suratkeluar']);
$kepada_suratkeluar        = mysqli_real_escape_string($db,$_POST['kepada_suratkeluar']);
$perihal_suratkeluar       = mysqli_real_escape_string($db,$_POST['perihal_suratkeluar']);
$operator                  = mysqli_real_escape_string($db,$_POST['operator']);

date_default_timezone_set('Asia/Jakarta'); 
$tanggal_entry  = date("Y-m-d H:i:s");
$thnNow         = date("Y");

$tgl_keluar     = date('Y-m-d H:i:s', strtotime($tanggalkeluar_suratkeluar));
$tgl_surat      = date('Y-m-d', strtotime($tanggalsurat_suratkeluar));
$ambilnomor     = substr("$nomor_suratkeluar",0,4);

// Data File
$nama_file_lengkap = $_FILES['file_suratkeluar']['name'];
$tmp_file          = $_FILES['file_suratkeluar']['tmp_name'];
$ukuran_file       = $_FILES['file_suratkeluar']['size'];
$tipe_file         = $_FILES['file_suratkeluar']['type'];
$error_file        = $_FILES['file_suratkeluar']['error'];

// Validasi Input Teks (Wajib diisi)
if (empty($tgl_keluar) || empty($kode_suratkeluar) || empty($nomor_suratkeluar) || empty($nama_bagian) || empty($tgl_surat) || empty($kepada_suratkeluar) || empty($perihal_suratkeluar) || empty($operator)) {
    echo "<center><h2>Silahkan isi semua kolom!</h2></center>
    <meta http-equiv='refresh' content='2;url=../inputsuratkeluar.php'>";
    exit;
}

// LOGIKA FILE (OPSIONAL)
$nama_baru = ""; // Default kosong jika tidak ada file yang diunggah

// Cek jika ada file yang diunggah (error code 4 berarti tidak ada file)
if ($error_file !== 4) {
    
    // Validasi Tipe File (Hanya PDF)
    if ($tipe_file != "application/pdf") {
        echo "<center><h2>Gagal! Format file harus PDF</h2></center>
        <meta http-equiv='refresh' content='2;url=../inputsuratkeluar.php'>";
        exit;
    }
    
    // Validasi Ukuran File (Max 10MB)
    if ($ukuran_file > 10340000) {
        echo "<center><h2>Gagal! Ukuran file maksimal 10MB</h2></center>
        <meta http-equiv='refresh' content='2;url=../inputsuratkeluar.php'>";
        exit;
    }

    // Penamaan File Otomatis
    $ext_file  = substr($nama_file_lengkap, strripos($nama_file_lengkap, '.'));
    $nama_baru = $thnNow.'-'.$ambilnomor.$ext_file;

    // Cek dan Buat Folder jika belum ada
    if (!is_dir("../surat_keluar")) {
        mkdir("../surat_keluar", 0777, true);
    }

    // Pindahkan File
    move_uploaded_file($tmp_file, "../surat_keluar/".$nama_baru);
}

// Simpan ke Database
$sql = "INSERT INTO tb_suratkeluar (tanggalkeluar_suratkeluar, kode_suratkeluar, nomor_suratkeluar, nama_bagian, tanggalsurat_suratkeluar, kepada_suratkeluar, perihal_suratkeluar, file_suratkeluar, operator, tanggal_entry)
        VALUES ('$tgl_keluar', '$kode_suratkeluar', '$nomor_suratkeluar', '$nama_bagian', '$tgl_surat', '$kepada_suratkeluar', '$perihal_suratkeluar', '$nama_baru', '$operator', '$tanggal_entry')";

$execute = mysqli_query($db, $sql);

if ($execute) {
    echo "<center><h2>Surat Keluar berhasil disimpan</h2></center>
    <meta http-equiv='refresh' content='2;url=../datasuratkeluar.php'>";
} else {
    echo "<center><h2>Gagal menyimpan data ke database!</h2></center>
    <meta http-equiv='refresh' content='2;url=../inputsuratkeluar.php'>";
}
?>