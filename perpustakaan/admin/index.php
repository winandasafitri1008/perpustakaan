<?php
session_start();

if($_SESSION['status']!="login"){
    header("location:../index.php?pesan=belum_login");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>perpustakaan SMK NEGERI 1 SAYUNG</title>
    <link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
    <div>
        <div class = "kepala"></div>
        <div class = "menu">
            <ul class = "list_menu">
            <li><a href="index.php?page=home">home</a></li>
            <li><a href="index.php?page=buku">data buku</a></li>
            <li><a href="index.php?page=siswa">siswa</a></li>
            <li><a href="index.php?page=pinjam">peminjaman</a></li>
            <li><a href="index.php?page=petugas">petugas</a></li>
            <li><a href="logout.php">logout</a></li>
        </ul>
        </div>
        <div>
            <div class = "sisikiri">
                <h2>Visi</h2>
                    <p>Memajukan Gizi Nasional </p>
                    <p></p>
                    <p></p>
                    <h2>Misi</h2>
                    <ol>
                         <li>Anak-anak indonesia tumbuh pintar</li>
                         <li>Indonesia tidak minim literasi</li>
                         <li>Mengurangi kemiskinan</li>
                    </ol>
            </div>
            <div class = "konten">
                <?php
                if(isset($_GET['page'])){
                    $page = $_GET['page'];

                    switch($page){
                        case 'home':
                            include "halaman/home.php";
                            break;
                            case 'buku':
                            include "halaman/buku/buku.php";
                            break;
                            case 'bukutambah':
                            include "halaman/buku/bukutambah.php";
                            break;
                            case 'bukuubah':
                            include "halaman/buku/bukuubah.php";
                            break;
                         case 'siswa':
                            include "halaman/siswa/siswa.php";
                            break;
                        case 'siswatambah':
                            include "halaman/siswa/siswatambah.php";
                            break;
                        case 'siswaubah' :
                            include "halaman/siswa/siswaubah.php";
                            break;
                         case 'siswa':
                            include "halaman/siswa/siswa.php";
                            break;
                          case 'pinjam':
                            include "halaman/pinjam/pinjam.php";
                            break;
                        case 'pinjamtambah':
                            include "halaman/pinjam/pinjamtambah.php";
                            break;
                       case 'pinjamubah':
                             include "halaman/pinjam/pinjamubah.php";
                            break;
                         case 'petugas':
                            include "halaman/petugas/petugas.php";
                            break;
                            case 'petugastambah':
                            include "halaman/petugas/petugastambah.php";
                            break;
                            case 'petugasubah':
                            include "halaman/petugas/petugasubah.php";
                            break;
                        default:
                        echo "Maaf yang anda tuju hanya fiktif belaka!";
                        break;
                    }
                }
                ?>
            </div>
                
        </div>
        <div class = "kaki">
            Copyright @2026 | SMK NEGERI 1 SAYUNG
        </div>
        
    </div>
</body>
</html>