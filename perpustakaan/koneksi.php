<?php

$server = "localhost";
$user = "root";
$password = "";
$database = "perpustakaan";

$db = mysqli_connect($server, $user, $password, $database);

if (!$db){
    die("Gagal terhubung ke server : " . mysqli_connect_error());
}

?>