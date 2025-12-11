<?php include "../baglan.php"; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TriNova - Ana Sayfa</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }

        /* NAVBAR */
        .navbar {
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #1976d2;
        }

        .navbar a {
            margin-left: 10px;
            padding: 10px 25px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            border: 2px solid #1976d2;
            color: #1976d2;
            transition: 0.3s;
        }

        .navbar a:hover {
            background: #1976d2;
            color: white;
        }

        /* SLIDER */
        .slider {
            width: 100%;
            max-width: 900px;
            height: 350px;
            margin: 25px auto;
            overflow: hidden;
            border-radius: 12px;
        }

        .slides {
            display: flex;
            height: 100%;
            animation: slide 12s infinite;
        }

        .slides img {
            width: 100%;
            object-fit: cover;
        }

         .btn-fast {
            padding: 10px 25px;
            background: #2ecc71;
            border-radius: 5px;
            color: white !important;
            text-decoration: none;
            font-weight: bold;
            border: 2px solid #27ae60;
            transition: 0.3s;
        }

.btn-fast:hover {
    background: #27ae60;
}


        @keyframes slide {
            0%, 33%   { transform: translateX(0); }
            40%, 73%  { transform: translateX(-100%); }
            80%, 100% { transform: translateX(-200%); }
        }

        /* ANA KUTULAR */
        h2 {
            text-align: center;
            margin-top: 30px;
            color: #333;
            font-size: 32px;
        }

        .kutular {
            max-width: 1200px;
            margin: 30px auto;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }

        .kutu {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: 0.3s;
            text-align: center;
        }

        .kutu:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }

        .kutu img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 8px;
        }

        .kutu h3 {
            font-size: 22px;
            margin-top: 12px;
            color: #1976d2;
        }

        .kutu p {
            margin-top: 8px;
            color: #555;
            font-size: 15px;
        }

        .kutu a {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background: #1976d2;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
        }

        .kutu a:hover {
            background: #0d47a1;
        }

        /* Mobil */
        @media(max-width: 768px) {
            .slider { height: 200px; }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">TriNova</div>
    <div>
        <a href="login.php">Giriş Yap</a>
        <a href="hizli_randevu.php" style="border-color:#2ecc71; color:#2ecc71;">Hızlı Randevu</a>
        <a href="register.php">Kayıt Ol</a>
    </div>
</div>


<!-- SLIDER -->
<div class="slider">
    <div class="slides">
        <img src=../uploads/slider/slider1.jpg">
        <img src="../uploads/slider/slider2.jpg">
        <img src="../uploads/slider/slider3.jpg">
    </div>
</div>

<!-- ANA BÖLÜMLER -->
<h2>Hastane İşlemleri</h2>

<div class="kutular">

    <!-- Doktor Listesi -->
    <div class="kutu">
        <img src="images/doktorlar.jpg">
        <h3>Doktor Listesi</h3>
        <p>Hastanemizdeki tüm doktorları görüntüleyin.</p>
        <a href="doktorlar.php">Görüntüle</a>
    </div>

    <!-- Randevu Sistemi -->
    <div class="kutu">
        <img src="images/randevu.jpg">
        <h3>Randevu Oluştur</h3>
        <p>Hızlı ve kolay bir şekilde randevu alın.</p>
        <a href="randevu.php">Randevu Al</a>
    </div>

    <!-- Hakkında -->
    <div class="kutu">
        <img src="images/hospital_info.jpg">
        <h3>Hastane Hakkında</h3>
        <p>Hastanemizin birimleri ve iletişim bilgileri.</p>
        <a href="hakkinda.php">Detaylar</a>
    </div>

</div>

</body>
</html>
