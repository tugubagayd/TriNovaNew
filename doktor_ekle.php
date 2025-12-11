<?php
include "baglan.php";

// Form verileri
$ad = $_POST['ad'];
$soyad = $_POST['soyad'];
$uzmanlik = $_POST['uzmanlik'];


// FOTO YÜKLEME 

$fotoAdi = null;

if (!empty($_FILES['doktor_foto']['name'])) {

    $klasor = "uploads/doktorlar/";
    

    // Benzersiz isim oluştur
    $fotoAdi = time() . "_" . basename($_FILES['doktor_foto']['name']);

    $hedefYol = $klasor . $fotoAdi;

    if (!move_uploaded_file($_FILES['doktor_foto']['tmp_name'], $hedefYol)) {
        die("Fotoğraf yüklenirken hata oluştu!");
    }
}


// MSSQL VERİ EKLEME 

$sql = "INSERT INTO doktor (doktor_ad, doktor_soyad, doktor_uzmanlik, doktor_foto)
        VALUES (?, ?, ?, ?)";

$params = array($ad, $soyad, $uzmanlik, $fotoAdi);

$stmt = sqlsrv_query($conn, $sql, $params);

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

header("Location: index.php?durum=ok");
exit();
?>
