<?php
include 'koneksi.php';

if(isset($_POST['tugas'])){

    $tugas = $_POST['tugas'];
    $tanggal = date('Y-m-d');

    $query = "INSERT INTO tasks (nama_tugas, tanggal, status) 
              VALUES ('$tugas', '$tanggal', 'belum')";

    mysqli_query($conn, $query);

    header("location:index.php");
} else {
    echo "Data tidak terkirim!";
}
?>