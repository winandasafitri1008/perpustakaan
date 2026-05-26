<?php 
    //koneksi dengan database 
    include '../../../koneksi.php'; 
    
    //menangkap data yang dikirim dari form dengan methode post 
    $idpinjam       = $_POST['idpinjam']; 
    $idpetugas      = $_POST['idpetugas']; 
    $idsiswa        = $_POST['idsiswa']; 
    $idbuku         = $_POST['idbuku'];
    
    
     
    mysqli_query($db,"UPDATE tbl_peminjaman 
    SET idpetugas='$idpetugas',idsiswa='$idsiswa',
    idbuku='$idbuku' 
    WHERE idpinjam='$idpinjam'"); 

    //mengalihkan ke halaman daftar pinjam 
    header("location:../../index.php?page=pinjam"); 
?>