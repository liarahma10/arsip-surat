<?php
session_start();
include '../../koneksi/koneksi.php';

$id = mysqli_real_escape_string($db, $_POST['id_bagian']);
$nama_bagian = mysqli_real_escape_string($db, $_POST['nama_bagian']);
$username_admin_bagian = mysqli_real_escape_string($db, $_POST['username_admin_bagian']);
$password_bagian = mysqli_real_escape_string($db, sha1($_POST['password_bagian']));
$nama_lengkap = mysqli_real_escape_string($db, $_POST['nama_lengkap']);
$tanggal_lahir_bagian = mysqli_real_escape_string($db, $_POST['tanggal_lahir_bagian']);
$alamat = mysqli_real_escape_string($db, $_POST['alamat']);
$no_hp_bagian = mysqli_real_escape_string($db, $_POST['no_hp_bagian']);
$gambar = $_FILES['gambar']['name'];
$tgl_lahir = date('Y-m-d', strtotime($tanggal_lahir_bagian));

$sql = "SELECT * FROM tb_bagian WHERE id_bagian = '$id'";
$query = mysqli_query($db, $sql);
$data = mysqli_fetch_array($query);

// Path folder gambar
$folder = "../../bagian/images/";

if ($gambar == '') {
    // Jika tidak ada gambar baru yang diupload
    $ext = substr($data['gambar'], strripos($data['gambar'], '.'));
    $nama_b = $username_admin_bagian . $ext;
    $oldPath = $folder . $data['gambar'];
    $newPath = $folder . $nama_b;

    if (!empty($data['gambar']) && file_exists($oldPath) && is_file($oldPath)) {
        rename($oldPath, $newPath);
    }

    $sql = "UPDATE tb_bagian SET 
                nama_bagian = '$nama_bagian',
                username_admin_bagian = '$username_admin_bagian',
                password_bagian = '$password_bagian',
                nama_lengkap = '$nama_lengkap',
                tanggal_lahir_bagian = '$tgl_lahir',
                alamat = '$alamat',
                no_hp_bagian = '$no_hp_bagian',
                gambar = '$nama_b' 
            WHERE id_bagian = $id";

    $execute = mysqli_query($db, $sql);

    echo "<center><h2><br>Data Bagian telah terubah</h2></center>
          <meta http-equiv='refresh' content='2;url=../detail-bagian.php?id_bagian=".$id."'>";
} else {
    // Jika ada gambar baru yang diupload
    $tipe_file = $_FILES['gambar']['type'];
    $ukuran_file = $_FILES['gambar']['size'];

    if (($tipe_file == "image/jpeg" || $tipe_file == "image/jpg" || $tipe_file == "image/png") && ($ukuran_file <= 2100000)) {
        $oldPath = $folder . $data['gambar'];

        if (!empty($data['gambar']) && file_exists($oldPath) && is_file($oldPath)) {
            unlink($oldPath);
        }

        $ext_file = substr($gambar, strripos($gambar, '.'));
        $tmp_file = $_FILES['gambar']['tmp_name'];

        $nama_baru = $username_admin_bagian . $ext_file;
        $path = $folder . $nama_baru;

        if (move_uploaded_file($tmp_file, $path)) {
            $sql = "UPDATE tb_bagian SET 
                        nama_bagian = '$nama_bagian',
                        username_admin_bagian = '$username_admin_bagian',
                        password_bagian = '$password_bagian',
                        nama_lengkap = '$nama_lengkap',
                        tanggal_lahir_bagian = '$tgl_lahir',
                        alamat = '$alamat',
                        no_hp_bagian = '$no_hp_bagian',
                        gambar = '$nama_baru' 
                    WHERE id_bagian = $id";

            $execute = mysqli_query($db, $sql);

            echo "<center><h2><br>Data Bagian telah terubah</h2></center>
                  <meta http-equiv='refresh' content='2;url=../detail-bagian.php?id_bagian=".$id."'>";
        } else {
            echo "<center><h2><br>Gagal mengupload gambar.<br>Silahkan ulangi.</h2></center>
                  <meta http-equiv='refresh' content='2;url=../editbagian.php?id_bagian=".$id."'>";
        }
    } else {
        echo "<center><h2><br>Gambar yang anda masukkan tidak sesuai ketentuan<br>Silahkan Ulangi</h2></center>
              <meta http-equiv='refresh' content='2;url=../editbagian.php?id_bagian=".$id."'>";
    }
}
?>
