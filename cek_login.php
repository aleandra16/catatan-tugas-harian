<?php
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

// USER SEDERHANA (bisa diganti database nanti)
if($username == "admin" && $password == "123"){
    $_SESSION['user'] = $username;
    header("location:index.php");
} else {
    header("location:login.php?error=1");
}
?>