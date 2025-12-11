<?php 
include "../baglan.php";   
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Doktor Listesi</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #1976d2;
            font-size: 32px;
            margin-bottom: 30px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 25px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            transition: .3s;
            text-align: center;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 12px rgba(0,0,0,0.15);
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .card h3 {
            color: #1976d2;
            font-size: 20px;
            margin-bottom: 5px;
        }

        .card p {
            color: #555;
            margin: 5px 0;
        }

        .empty-box {
            text-align: center;
            padding: 30px;
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 10px;
            font-size: 18px;
            color: #856404;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Doktor Listesi</h2>

    <?php
    $sql = "SELECT doktor_id, doktor_ad, doktor_soyad, doktor_uzmanlik, doktor_foto
            FROM doktor";

    $result = sqlsrv_query($conn, $sql);

    if ($result === false) {
        die(print_r(sqlsrv_errors(), true));
    }

   if (sqlsrv_has_rows($result)) {
    echo '<div class="grid">';
    while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {

        // Fotoğraf kontrolü
        $foto = $row["doktor_foto"];
        if (!$foto) {
            $foto = "doctor_default.jpg";
        }

        echo '<div class="card">
                <img src="../uploads/doktorlar/' . $foto . '" alt="Doktor Resmi">
                <h3>' . $row["doktor_ad"] . ' ' . $row["doktor_soyad"] . '</h3>
                <p><strong>Uzmanlık:</strong> ' . $row["doktor_uzmanlik"] . '</p>
              </div>';
    }
    echo '</div>';
} else {
    echo '<div class="empty-box">Herhangi bir doktor kaydı bulunamadı.</div>';
}

    ?>

</div>

</body>
</html>
