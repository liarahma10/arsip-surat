<?php
session_start();
include "../../koneksi/koneksi.php";

$username = trim($_POST['username_admin_bagian']);
$password = trim($_POST['password_bagian']);

$stmt = mysqli_prepare(
    $db,
    "SELECT * FROM tb_bagian 
     WHERE username_admin_bagian = ? 
     AND password_bagian = ?"
);

mysqli_stmt_bind_param($stmt, "ss", $username, $password);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($data = mysqli_fetch_assoc($result)) {
    $_SESSION['r3su']     = 'bgn';
    $_SESSION['id']       = $data['id_bagian'];
    $_SESSION['username'] = $data['username_admin_bagian'];
    $_SESSION['nama']     = $data['nama_bagian'];

    header("Location: ../");
    exit;
} else {
    echo "<center>
            Username atau Password salah<br><br>
            <h3>Silahkan Ulangi</h3>
          </center>";
    echo "<meta http-equiv='refresh' content='2;url=../login/'>";
}
?>
