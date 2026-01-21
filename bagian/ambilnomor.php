<?php
session_start();
include '../koneksi/koneksi.php';
include 'login/ceksession.php';

$nama_bagian = $_SESSION['nama'];

date_default_timezone_set('Asia/Jakarta');
$tanggal_entry = date("Y-m-d H:i:s");
$tgl_keluar    = date("Y-m-d H:i:s");
$tgl_surat     = date("Y-m-d");
$tahun         = date("Y");

// ===============================
// AMBIL NOMOR TERAKHIR
// ===============================
$qLast = mysqli_query($db, "
    SELECT nomor_suratkeluar
    FROM tb_suratkeluar
    ORDER BY nomor_suratkeluar DESC
    LIMIT 1
");

if (mysqli_num_rows($qLast) == 0) {
    $nomor = 1;
} else {
    $dLast = mysqli_fetch_array($qLast);
    $nomor = (int)$dLast['nomor_suratkeluar'] + 1;
}

// ===============================
// LOOP CEK DUPLIKASI (AMAN)
// ===============================
do {
    $nomorbaru = str_pad($nomor, 4, "0", STR_PAD_LEFT);

    $cek = mysqli_query($db, "
        SELECT 1 FROM tb_suratkeluar
        WHERE nomor_suratkeluar='$nomorbaru'
    ");

    if (mysqli_num_rows($cek) == 0) {
        break;
    }

    $nomor++;
} while (true);

// ===============================
// SIMPAN DATABASE
// ===============================
mysqli_query($db, "
    INSERT INTO tb_suratkeluar
    (tanggalkeluar_suratkeluar, nomor_suratkeluar, nama_bagian,
     tanggalsurat_suratkeluar, tanggal_entry)
    VALUES
    ('$tgl_keluar', '$nomorbaru', '$nama_bagian',
     '$tgl_surat', '$tanggal_entry')
");

// ===============================
// OUTPUT KE USER
// ===============================
echo "
<center style='margin-top:80px'>
    <h2>Nomor Surat Berhasil Diambil</h2>
    <h1 style='color:green'>
        $nomorbaru / $tahun
    </h1>
</center>
<meta http-equiv='refresh' content='5;url=ceknomor.php'>
";
?>
