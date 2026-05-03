<?php
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($conn, "UPDATE tasks SET status='selesai' WHERE id='$id'");

header("location:index.php");
?>