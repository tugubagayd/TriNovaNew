<?php
include "baglan.php";

if (!isset($_GET['id'])) {
    die("Doktor ID bulunamadı!");
}

$doktor_id = $_GET['id'];

$sql = "DELETE FROM doktor WHERE doktor_id = ?";
$params = array($doktor_id);

$stmt = sqlsrv_query($conn, $sql, $params);

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

header("Location: index.php?durum=sil_ok");
exit();
?>
