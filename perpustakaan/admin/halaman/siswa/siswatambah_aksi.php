<?php
include "../../../koneksi.php";

if(isset($_POST['tomboltambah'])){

    $idsiswa = $_POST['idsiswa'];
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $alamat = $_POST['alamat'];
    $hp = $_POST['hp'];

    $date = date('Y-m-d H:i:s');

    $sql = "INSERT INTO tbl_siswa
    (idsiswa, nis, namasiswa, kelas, alamat, hp, created_at, updated_at)
    VALUES
    ('$idsiswa', '$nis', '$nama', '$kelas', '$alamat', '$hp', NOW(), NOW())";

    $query = mysqli_query($db, $sql);

    if(!$query){
        die(mysqli_error($db));
    }
    
    if($query){
        header('Location: ../../index.php?page=siswa&status=sukses');
    }else{
        header('Location: ../../index.php?page=siswa&status=gagal');
    }
}else{
    die("Akses dilarang...!!!");
}
?>