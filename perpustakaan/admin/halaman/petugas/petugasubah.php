<?php
include"../koneksi.php";

if(!isset($_GET['idpetugas'])){
    header('Location: index.php?page=petugas');
}
$idpetugas = $_GET['idpetugas'];

$sql ="SELECT * FROM tbl_petugas WHERE idpetugas=$idpetugas";
$query = mysqli_query($db, $sql);
$tbl_petugas = mysqli_fetch_assoc($query);

if(mysqli_num_rows($query)<1){
    die("data tidak ditemukan...");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Edit</title>
</head>
<body>
    <header>
        <h3>Form Edit</h3>
    <form action="halaman/petugas/petugasubah_aksi.php" method="post">
        <table>
            <tr>
                <td>Id petugas</td>
                <td><input type="text" name="idpetugas" readonly value="<?php echo $tbl_petugas['idpetugas'] ?>"></td>
            </tr>
            <tr>
                <td>Nama petugas</td>
                <td><input type="text" name="namapetugas"  value="<?php echo $tbl_petugas['namapetugas'] ?>"></td>
            </tr>
            <tr>
                <td>Nomer hp</td>
                <td><input type="text" name="hp" value="<?php echo $tbl_petugas['hp'] ?>"></td>
            </tr>
            <tr>
                <td>Username</td>
                <td><input type="text" name="username" value="<?php echo $tbl_petugas['username'] ?>"></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="text" name="password" value="<?php echo $tbl_petugas['password'] ?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="tombolubah" value="Simpan"></td>
            </tr>
        </table>
    </form>
</body>
</html>