<?php include "../baglan.php"; ?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Hızlı Randevu Oluştur</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; }
        .container {
            max-width: 600px; margin: 40px auto;
            background: white; padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; color: #1976d2; margin-bottom: 20px; }
        label { font-weight: bold; }
        input, select {
            width: 100%; padding: 10px; margin: 10px 0;
            border-radius: 5px; border: 1px solid #ccc;
        }
        button {
            width: 100%; background: #1976d2; 
            color: white; padding: 12px; border: none;
            border-radius: 5px; font-size: 16px;
            cursor: pointer;
        }
        button:hover { background: #0d47a1; }
    </style>
</head>

<body>
<div class="container">
    <h2>Hızlı Randevu Oluştur</h2>

    <!-- 1. DOKTOR SEÇİMİ -->
    <form action="hizli_randevu_kaydet.php" method="POST">

        <label>Doktor Seçin:</label>
        <select name="doktor_id" required>
            <option value="">Seçiniz</option>

            <?php
            $sql = "SELECT doktor_id, doktor_ad, doktor_soyad FROM doktor";
            $result = sqlsrv_query($conn, $sql);

            while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
                echo '<option value="' . $row["doktor_id"] . '">' . 
                        $row["doktor_ad"] . ' ' . $row["doktor_soyad"] . 
                     '</option>';
            }
            ?>
        </select>

        <!-- 2. TARİH SEÇİMİ -->
        <label>Tarih:</label>
        <input type="date" name="tarih" required min="<?php echo date('Y-m-d'); ?>">

        <!-- 3. SAAT SEÇİMİ -->
        <label>Saat:</label>
        <select name="saat" required>
            <option value="">Seçiniz</option>
            <option value="09:00">09:00</option>
            <option value="10:00">10:00</option>
            <option value="11:00">11:00</option>
            <option value="13:00">13:00</option>
            <option value="14:00">14:00</option>
            <option value="15:00">15:00</option>
        </select>

        <!-- 4. HASTA ADI -->
        <label>Ad Soyad:</label>
        <input type="text" name="hasta_adi" required placeholder="Adınızı girin">

        <button type="submit">Randevuyu Kaydet</button>
    </form>
</div>
</body>
</html>
