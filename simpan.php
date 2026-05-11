<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_audit";

$conn = mysqli_connect($host, $user, $pass, $db);

if (isset($_POST['skor'])) {
    $skor = $_POST['skor'];
    $masalah = $_POST['masalah']; // Menangkap kategori masalah

    $sql = "INSERT INTO laporan (masalah, skor) VALUES ('$masalah', '$skor')";

    if (mysqli_query($conn, $sql)) {
        echo "Data Berhasil Masuk!";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>