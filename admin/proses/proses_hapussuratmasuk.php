<?php
session_start();
include '../../koneksi/koneksi.php';

// Menangkap 3 parameter utama
if (isset($_GET['id']) && isset($_GET['table']) && isset($_GET['file_column'])) {

    $id        = $_GET['id'];
    $table     = $_GET['table'];         // suratmasuk
    $file_col  = $_GET['file_column'];   // file_suratmasuk

    // Mencari data berdasarkan nama tabel yang dinamis
    $sql    = "SELECT * FROM tb_$table WHERE id_$table = '$id'";
    $query  = mysqli_query($db, $sql);
    $data   = mysqli_fetch_array($query);
    $total  = mysqli_num_rows($query);

    if ($total == 0) {
        echo '<script>alert("Data tidak ditemukan"); window.history.back()</script>';
        exit;
    }

    // Hapus data dari database
    $sql_delete = "DELETE FROM tb_$table WHERE id_$table = '$id'";
    $delete     = mysqli_query($db, $sql_delete);

    if ($delete) {
        // Hapus file fisik dari folder surat_masuk jika ada
        if (!empty($data[$file_col])) {
            $path_file = "../../admin/surat_masuk/" . $data[$file_col];
            if (file_exists($path_file)) {
                unlink($path_file);
            }
        }

        echo "<center><h2><br>Data berhasil dihapus</h2></center>
        <meta http-equiv='refresh' content='2;url=../datasuratmasuk.php'>";
    } else {
        echo "<center><h2><br>Gagal menghapus. Silahkan ulangi</h2></center>
        <meta http-equiv='refresh' content='2;url=../datasuratmasuk.php'>";
    }

} else {
    // Error ini muncul jika link di datasuratmasuk.php tidak menyertakan table & file_column
    echo "<center><h2><br>Parameter tidak lengkap</h2></center>
    <meta http-equiv='refresh' content='2;url=../datasuratmasuk.php'>";
}
?>