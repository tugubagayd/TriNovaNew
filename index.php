<?php include "baglan.php"; 
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Hastane Yönetim Paneli</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; margin: 0; padding: 0; }
        header { background: #1976d2; padding: 20px; color: white; text-align: center; }
        .container { width: 90%; margin: auto; margin-top: 20px; }
        h2 { color: #1976d2; }
        table { width: 100%; border-collapse: collapse; background: white; margin-bottom: 20px; }
        table th, table td { border: 1px solid #ddd; padding: 10px; }
        table th { background: #1976d2; color: white; }
        form { background: white; padding: 20px; border-radius: 5px; }
        input, select { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px 15px; border: none; background: #1976d2; color: white; border-radius: 4px; cursor: pointer; }
        button:hover { background: #125a9e; }
    </style>
</head>
<body>

<header>
    <h1>Hastane Yönetim Sistemi</h1>
</header>

<div class="container">

    <!-- ================= HASTA LİSTESİ ================= -->
    <h2>Hasta Listesi</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Ad</th>
            <th>Soyad</th>
            <th>TC</th>
            <th>İşlem</th>
        </tr>

        <?php
        $sqlHasta = "SELECT hasta_id, hasta_adi, hasta_soyad, hasta_tc FROM hasta";
        $stmt = sqlsrv_query($conn, $sqlHasta);

        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            echo "<tr>
                    <td>{$row['hasta_id']}</td>
                    <td>{$row['hasta_adi']}</td>
                    <td>{$row['hasta_soyad']}</td>
                    <td>{$row['hasta_tc']}</td>
                    <td><button>Sil</button></td>
                  </tr>";
        }
        ?>
    </table>


    <!-- ================= DOKTOR LİSTESİ ================= -->
    <h2>Doktor Listesi</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Ad</th>
            <th>Soyad</th>
            <th>Uzmanlık</th>
        </tr>

        <?php
        $sqlDoktor = "SELECT doktor_id, doktor_ad, doktor_soyad, doktor_uzmanlik FROM doktor";
        $stmt2 = sqlsrv_query($conn, $sqlDoktor);

        while ($row = sqlsrv_fetch_array($stmt2, SQLSRV_FETCH_ASSOC)) {
           echo '<tr>
        <td>' . $row["doktor_id"] . '</td>
        <td>' . $row["doktor_ad"] . '</td>
        <td>' . $row["doktor_soyad"] . '</td>
        <td>' . $row["doktor_uzmanlik"] . '</td>
        <td>
            <a href="doktor_sil.php?id=' . $row["doktor_id"] . '" 
               onclick="return confirm(\'Bu doktoru silmek istediğinize emin misiniz?\')" 
               style="color: white; background: red; padding: 6px 12px; border-radius: 5px; text-decoration: none;">
               Sil
            </a>
        </td>
      </tr>';

        }
        ?>
    </table>


    <!-- ================= YENİ DOKTOR EKLE ================= -->
    <h2>Yeni Doktor Ekle</h2>

   <form action="doktor_ekle.php" method="POST" enctype="multipart/form-data">
    Ad:<br>
    <input type="text" name="ad"><br><br>

    Soyad:<br>
    <input type="text" name="soyad"><br><br>

    Uzmanlık:<br>
    <input type="text" name="uzmanlik"><br><br>

    Fotoğraf:<br>
    <input type="file" name="doktor_foto"><br><br>

    <button type="submit">Kaydet</button>
</form>


</div>

</body>
</html>
