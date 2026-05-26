<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman | SMK Negeri 1 Sayung</title>
</head>
<body>
    <h3>
    <center>Daftar Peminjaman Buku Perpustakaan</center>
    </h3>
    <br>
    <h3>
        <center>SMK Negeri 1 Sayung</center>
    </h3>
    <a href="index.php?page=pinjamtambah">[+] Peminjaman Buku</a>

    <table align="center" border="1" width="100%">
        <tr>
            <td width="5%" align="center">No</td>
            <td width="10%" align="center">Id Pinjam</td>
            <td width="20%" align="center">Petugas</td>
            <td width="10%" align="center">Siswa</td>
            <td width="20%" align="center">Judul Buku</td>
            <td width="15%" align="center">Waktu Pinjam</td>
            <td width="20%" align="center">Aksi</td>
        </tr>
        <?php
            include "../koneksi.php";

            $batas   = 10; 
            $halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
            $mulai  = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;
            
            $sql="SELECT * FROM tbl_peminjaman INNER JOIN tbl_petugas ON tbl_petugas.idpetugas=tbl_peminjaman.idpetugas 
                  INNER JOIN tbl_siswa ON tbl_siswa.idsiswa=tbl_peminjaman.idsiswa 
                  INNER JOIN tbl_buku ON tbl_buku.idbuku=tbl_peminjaman.idbuku
                  LIMIT $mulai, $batas";
            $ambildata1 = mysqli_query($db,$sql);

            $sql2="SELECT * FROM tbl_peminjaman INNER JOIN tbl_petugas ON tbl_petugas.idpetugas=tbl_peminjaman.idpetugas 
                  INNER JOIN tbl_siswa ON tbl_siswa.idsiswa=tbl_peminjaman.idsiswa 
                  INNER JOIN tbl_buku ON tbl_buku.idbuku=tbl_peminjaman.idbuku";
            $ambildata2     = mysqli_query($db,$sql2);

            $jumlahdata     = mysqli_num_rows($ambildata2);
            $jumlahhalaman  = ceil($jumlahdata / $batas);
            $nomor =$mulai+1;

            while ($datapinjam = mysqli_fetch_array($ambildata1)) {
        ?>

            <tr>
                <td> <?php echo $nomor++?></td>
                <td> <?php echo $datapinjam['idpinjam'] ?></td>
                <td> <?php echo $datapinjam['namapetugas'] ?></td>
                <td> <?php echo $datapinjam['namasiswa']?></td>
                <td> <?php echo $datapinjam['judul']?></td>
                <td> <?php echo $datapinjam['waktupinjam']?></td>
                <td align="center">
                    <a href="../admin/index.php?page=pinjamubah&idpinjam=
                    <?php echo $datapinjam['idpinjam'];?>">Edit</a> |
                    
                    <a href="halaman/pinjam/pinjamhapus.php?idpinjam=
                    <?php echo $datapinjam['idpinjam'];?>" onclick="return confirm('Apa Anda yakin akan menghapus Data Peminjaman?')">
                        Hapus
                    </a>
                </td>
            </tr>
            

        <?php
            }
        ?>
    </table>

    <?php
        $ambildata2 = mysqli_query($db, "select * from tbl_buku");
        $jumlahdata = mysqli_num_rows($ambildata2);
        $jumlahhalaman = ceil($jumlahdata/$batas);
    ?>

    <p>

    <div align="center">
        <?php 
            for ($i=1; $i<=$jumlahhalaman; $i++) 
            { 
        ?>
            <a href="../admin/index.php?page=pinjam&halaman=<?php echo $i; ?>"><?php echo $i; ?></a>

        <?php 
            } 
        ?>
</div>
    </table>
</body>
</html>
