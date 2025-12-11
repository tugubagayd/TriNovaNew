<?php
include "../baglan.php";

$doktor_id = $_POST['doktor_id'];
$tarih     = $_POST['tarih'];
$saat      = $_POST['saat'];
$hasta_adi = $_POST['hasta_adi'];

// Önce SAAT dolu mu kontrol et
$sqlKontrol = "SELECT * FROM randevu WHERE doktor_id = ? AND randevu_tarih = ? AND randevu_saat = ?";
$paramsKontrol = array($doktor_id, $tarih, $saat);

$kontrol = sqlsrv_query($conn, $sqlKontrol, $paramsKontrol);

if (sqlsrv_has_rows($kontrol)) {
    die("<h2 style='text-align:center;color:red;'>Bu saat doludur!</h2>");
}

// Randevu kayıt
$sql = "INSERT INTO randevu (doktor_id, hasta_adi, randevu_tarih, randevu_saat)
        VALUES (?, ?, ?, ?)";
$params = array($doktor_id, $hasta_adi, $tarih, $saat);

$stmt = sqlsrv_query($conn, $sql, $params);

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

echo "<h2 style='text-align:center;color:green;'>Randevunuz başarıyla oluşturuldu!</h2>";
echo "<p style='text-align:center;'><a href='homepage.php'>Ana Sayfaya Dön</a></p>";
?>
