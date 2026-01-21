<?php
session_start();
include '../../koneksi/koneksi.php';

$nama_bagian          = mysqli_real_escape_string($db,$_POST['nama_bagian']);
$username_admin_bagian = mysqli_real_escape_string($db,$_POST['username_admin_bagian']);
$password_bagian       = password_hash($_POST['password_bagian'], PASSWORD_DEFAULT);
$nama_lengkap          = mysqli_real_escape_string($db,$_POST['nama_lengkap']);
$tanggal_lahir_bagian  = mysqli_real_escape_string($db,$_POST['tanggal_lahir_bagian']);
$alamat                = mysqli_real_escape_string($db,$_POST['alamat']);
$no_hp_bagian          = mysqli_real_escape_string($db,$_POST['no_hp_bagian']);
$tgl_lahir             = date('Y-m-d', strtotime($tanggal_lahir_bagian));

$gambar_file           = $_FILES['gambar']['name'];
$tmp_file              = $_FILES['gambar']['tmp_name'];
$ukuran_file           = $_FILES['gambar']['size'];
$tipe_file             = $_FILES['gambar']['type'];

if (empty($nama_bagian) || empty($username_admin_bagian) || empty($password_bagian) || empty($nama_lengkap) || empty($tgl_lahir) || empty($alamat) || empty($no_hp_bagian)) {
    echo "<center><h2>Silahkan isi semua kolom!</h2></center>
    <meta http-equiv='refresh' content='2;url=../inputbagian.php'>";
    exit;
}

// cek file jika ada
$nama_baru = '';
if (!empty($gambar_file)) {
    $ext_file = substr($gambar_file, strripos($gambar_file, '.'));
    if (!in_array($tipe_file, ['image/jpeg', 'image/jpg', 'image/png']) || $ukuran_file > 2100000) {
        echo "<center><h2>File tidak sesuai ketentuan!</h2></center>
        <meta http-equiv='refresh' content='2;url=../inputbagian.php'>";
        exit;
    }
    $nama_baru = $username_admin_bagian . $ext_file;
    if (!is_dir("../../bagian/images")) {
        mkdir("../../bagian/images", 0777, true);
    }
    move_uploaded_file($tmp_file, "../../bagian/images/" . $nama_baru);
}

$sql = "INSERT INTO tb_bagian (nama_bagian, username_admin_bagian, password_bagian, nama_lengkap, tanggal_lahir_bagian, alamat, no_hp_bagian, gambar)
        VALUES ('$nama_bagian', '$username_admin_bagian', '$password_bagian', '$nama_lengkap', '$tgl_lahir', '$alamat', '$no_hp_bagian', '$nama_baru')";

$execute = mysqli_query($db, $sql);

if ($execute) {
    echo "<center><h2>Bagian telah didaftarkan ke sistem</h2></center>
    <meta http-equiv='refresh' content='2;url=../databagian.php'>";
} else {
    echo "<center><h2>Gagal menyimpan data!</h2></center>
    <meta http-equiv='refresh' content='2;url=../inputbagian.php'>";
}
?>
