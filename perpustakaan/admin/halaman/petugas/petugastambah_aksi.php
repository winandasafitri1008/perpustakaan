<?php
include "../../../koneksi.php";

if(isset($_POST['tomboltambah'])){
    $idpetugas = $_POST['idpetugas'];
    $namapetugas = $_POST['namapetugas'];
    $hp = $_POST['hp'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "INSERT INTO tbl_petugas 
    (idpetugas, namapetugas, hp, username, password, created_at, updated_at)
    VALUES 
    ('$idpetugas', '$namapetugas', '$hp', '$username', '$password', NOW(), NOW())";

    $query = mysqli_query($db, $sql);

    if($query){
        header('Location:../../index.php?page=petugas&status=sukses');
    }else{
        header('Location:../../index.php?page=petugas&status=gagal');
    }

}else{
    die("Akses dilarang...!!!");
}
?>