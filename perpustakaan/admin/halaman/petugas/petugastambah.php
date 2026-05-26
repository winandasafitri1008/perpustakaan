<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan | SMK NEGERI 1 SAYUNG</title>
</head>
<body>
    <h3>Form petugas</h3>
    <br>
    <form action="halaman/petugas/petugastambah_aksi.php" method="post">
        <table>
            <tr>
                <td>Id petugas</td>
                <td><input type="text" name="idpetugas" placeholder="Masukan Id petugas"></td>
            </tr>
            <tr>
                <td>Nama Petugas</td>
                <td><input type="text" name="namapetugas" placeholder="Masukan nama petugas"></td>
            </tr>
            <tr>
                <td>Nomer hp</td>
                <td><input type="text" name="hp" placeholder="Masukan hp"></td>
            </tr>
            <tr>
                <td>Username</td>
                <td><input type="text" name="username" placeholder="Masukan username"></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="text" name="password" placeholder="Masukan password"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="tomboltambah" value="Tambah"></td>
            </tr>
        </table>
    </form>
</body> 
</html>