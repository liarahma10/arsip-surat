<?php
session_start();
include "../../koneksi/koneksi.php";

$username = mysqli_real_escape_string($db, $_POST['username_admin']);
$password = mysqli_real_escape_string($db, $_POST['password']); // ❗ TANPA sha1

$query = mysqli_query($db,
    "SELECT * FROM tb_admin 
     WHERE username_admin='$username' 
     AND password='$password'"
);

$data   = mysqli_fetch_array($query);
$jumlah = mysqli_num_rows($query);

if ($jumlah > 0) {
    $_SESSION['r3su'] = 'dmn';
    $_SESSION['id'] = $data['id_admin'];
    $_SESSION['username'] = $username;
    $_SESSION['nama'] = $data['nama_admin'];
    header('location:../');
} else {
    echo "<center>Username atau Password anda salah<br><br>
          <h3>Silahkan Ulangi</h3></center>";
    echo "<meta http-equiv='refresh' content='2;url=../login/'>";
}
?>
