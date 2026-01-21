<?php
session_start();
include '../../koneksi/koneksi.php';

if(isset($_POST['input'])) {
    // Escape semua input
    $tanggalmasuk_suratmasuk    = mysqli_real_escape_string($db, $_POST['tanggalmasuk_suratmasuk']);
    $kode_suratmasuk            = mysqli_real_escape_string($db, $_POST['kode_suratmasuk']);
    $nomorurut_suratmasuk       = mysqli_real_escape_string($db, $_POST['nomorurut_suratmasuk']);
    $nomor_suratmasuk           = mysqli_real_escape_string($db, $_POST['nomor_suratmasuk']);
    $tanggalsurat_suratmasuk    = mysqli_real_escape_string($db, $_POST['tanggalsurat_suratmasuk']);
    $pengirim                   = mysqli_real_escape_string($db, $_POST['pengirim']);
    $kepada_suratmasuk          = mysqli_real_escape_string($db, $_POST['kepada_suratmasuk']);
    $perihal_suratmasuk         = mysqli_real_escape_string($db, $_POST['perihal_suratmasuk']);
    $operator                   = mysqli_real_escape_string($db, $_POST['operator']);
    
    // Disposisi (opsional)
    $disposisi1                 = !empty($_POST['disposisi1']) ? mysqli_real_escape_string($db, $_POST['disposisi1']) : NULL;
    $tanggal_disposisi1         = !empty($_POST['tanggal_disposisi1']) ? mysqli_real_escape_string($db, $_POST['tanggal_disposisi1']) : NULL;
    $disposisi2                 = !empty($_POST['disposisi2']) ? mysqli_real_escape_string($db, $_POST['disposisi2']) : NULL;
    $tanggal_disposisi2         = !empty($_POST['tanggal_disposisi2']) ? mysqli_real_escape_string($db, $_POST['tanggal_disposisi2']) : NULL;
    $disposisi3                 = !empty($_POST['disposisi3']) ? mysqli_real_escape_string($db, $_POST['disposisi3']) : NULL;
    $tanggal_disposisi3         = !empty($_POST['tanggal_disposisi3']) ? mysqli_real_escape_string($db, $_POST['tanggal_disposisi3']) : NULL;

    date_default_timezone_set('Asia/Jakarta'); 
    $tanggal_entry = date("Y-m-d H:i:s");
    $thnNow = date("Y");

    // VALIDASI FIELD WAJIB (tanpa file)
    $errors = [];
    if(empty($tanggalmasuk_suratmasuk)) $errors[] = "Tanggal Masuk wajib";
    if(empty($kode_suratmasuk)) $errors[] = "Kode Surat wajib";
    if(empty($nomorurut_suratmasuk)) $errors[] = "Nomor Urut wajib";
    if(empty($nomor_suratmasuk)) $errors[] = "Nomor Surat wajib";
    if(empty($tanggalsurat_suratmasuk)) $errors[] = "Tanggal Surat wajib";
    if(empty($pengirim)) $errors[] = "Pengirim wajib";
    if(empty($kepada_suratmasuk)) $errors[] = "Kepada wajib";
    if(empty($perihal_suratmasuk)) $errors[] = "Perihal wajib";
    if(empty($operator)) $errors[] = "Operator wajib";

    if(!empty($errors)) {
        echo "<center><h2>Error: " . implode(', ', $errors) . "</h2>
              <a href='../inputsuratmasuk.php' class='btn btn-primary'>Kembali</a></center>";
        exit;
    }

    // PROSES FILE UPLOAD (OPSIONAL)
    $nama_baru = NULL;
    $file_valid = true;

    if(isset($_FILES['file_suratmasuk']) && $_FILES['file_suratmasuk']['error'] == 0) {
        $nama_file_lengkap = $_FILES['file_suratmasuk']['name'];
        $ext_file = strtolower(pathinfo($nama_file_lengkap, PATHINFO_EXTENSION));
        $tipe_file = $_FILES['file_suratmasuk']['type'];
        $ukuran_file = $_FILES['file_suratmasuk']['size'];
        $tmp_file = $_FILES['file_suratmasuk']['tmp_name'];

        // Validasi file
        if($tipe_file != "application/pdf") {
            $file_valid = false;
        } elseif($ukuran_file > 10485760) { // 10MB
            $file_valid = false;
        } elseif($ext_file != 'pdf') {
            $file_valid = false;
        } else {
            $nama_baru = $thnNow . '-' . $nomorurut_suratmasuk . '.pdf';
            $path = "../surat_masuk/" . $nama_baru;
            
            if(!move_uploaded_file($tmp_file, $path)) {
                $file_valid = false;
            }
        }
    }

    // Format tanggal
    $tgl_masuk = date('Y-m-d H:i:s', strtotime($tanggalmasuk_suratmasuk));
    $tgl_surat = date('Y-m-d', strtotime($tanggalsurat_suratmasuk));
    
    // Format disposisi (NULL jika kosong)
    $tgl_disp1 = $tanggal_disposisi1 ? date('Y-m-d H:i:s', strtotime($tanggal_disposisi1)) : NULL;
    $tgl_disp2 = $tanggal_disposisi2 ? date('Y-m-d H:i:s', strtotime($tanggal_disposisi2)) : NULL;
    $tgl_disp3 = $tanggal_disposisi3 ? date('Y-m-d H:i:s', strtotime($tanggal_disposisi3)) : NULL;

    // INSERT DATABASE (file bisa NULL)
    $sql = "INSERT INTO tb_suratmasuk(
        tanggalmasuk_suratmasuk, kode_suratmasuk, nomorurut_suratmasuk, 
        nomor_suratmasuk, tanggalsurat_suratmasuk, pengirim, 
        kepada_suratmasuk, perihal_suratmasuk, file_suratmasuk, 
        operator, tanggal_entry, disposisi1, tanggal_disposisi1, 
        disposisi2, tanggal_disposisi2, disposisi3, tanggal_disposisi3
    ) VALUES (
        '$tgl_masuk', '$kode_suratmasuk', '$nomorurut_suratmasuk', 
        '$nomor_suratmasuk', '$tgl_surat', '$pengirim', 
        '$kepada_suratmasuk', '$perihal_suratmasuk', " . ($nama_baru ? "'$nama_baru'" : "NULL") . ",
        '$operator', '$tanggal_entry', " . ($disposisi1 ? "'$disposisi1'" : "NULL") . ", 
        " . ($tgl_disp1 ? "'$tgl_disp1'" : "NULL") . ", 
        " . ($disposisi2 ? "'$disposisi2'" : "NULL") . ", 
        " . ($tgl_disp2 ? "'$tgl_disp2'" : "NULL") . ", 
        " . ($disposisi3 ? "'$disposisi3'" : "NULL") . ", 
        " . ($tgl_disp3 ? "'$tgl_disp3'" : "NULL") . "
    )";

    if(mysqli_query($db, $sql)) {
        echo "<center><h2> Surat Masuk Berhasil Disimpan!</h2>
      <meta http-equiv='refresh' content='2;url=../datasuratmasuk.php'></center>";
    } else {
        // Hapus file jika gagal insert
        if($nama_baru && file_exists("../surat_masuk/" . $nama_baru)) {
            unlink("../surat_masuk/" . $nama_baru);
        }
        echo "<center><h2>❌ Error: " . mysqli_error($db) . "</h2>
              <a href='../inputsuratmasuk.php' class='btn btn-primary'>Kembali</a></center>";
    }
}
?>
