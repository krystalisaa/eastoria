<?php
include"koneksi.php";

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$profile = $_POST['profile'];

$sql = "INSERT INTO user(username, email, password, profile) VALUES ('$username','$email',md5('$password'),'$profile')";
$query = mysqli_query($koneksi, $sql);

if($query){
    header("location:login.php?register=sukses");
}else{
    header("location:register.php?register=gagal");
}


?>