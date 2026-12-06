<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kafshët</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <nav>

        <img src="img/logo.png" class="logo">

        <div id="myLinks">

            <a href="home.php">
                FAQJA KRYESORE
            </a>

            <a href="animals.php">
                KAFSHËT
            </a>

            <a href="about.php">
                RRETH NESH
            </a>

            <a href="contact.php">
                KONTAKTI
            </a>

            <?php
            if (isset($_SESSION['user_logged_in']) || isset($_SESSION['admin_logged_in'])) {
                echo '<a href="logout.php">LOGOUT</a>';
            } else {
                echo '<a href="login.php">LOGIN</a>';
            }
            ?>

        </div>

    </nav>
</header> 

    <div id="overlay2" class="overlay2">
        <img id="overlayImg">
    </div>
    
    <h1 style="text-align: center; margin-top: 40px;">KAFSHËT</h1>

    <div class="albumi">

        <div class="img-box">
            <img src="img/kafshet/krisi.jpg" class="imganimal">
            <h3>Krisi</h3>
        </div>

        <div class="img-box">
            <img src="img/kafshet/choko.jpg" class="imganimal">
            <h3>Choco</h3>
        </div>

        <div class="img-box">
            <img src="img/kafshet/lulu.jpg" class="imganimal">
            <h3>Lulu</h3>
        </div>

        <div class="img-box">
            <img src="img/kafshet/sky.webp" class="imganimal">
            <h3>Sky</h3>
        </div>

        <div class="img-box">
            <img src="img/kafshet/polari.jpg" class="imganimal">
            <h3>Polar</h3>
        </div>

        <div class="img-box">
            <img src="img/kafshet/dhija.jpg" class="imganimal">
            <h3>Dhija</h3>
        </div>

        <div class="img-box">
            <img src="img/kafshet/alpaka.jpg" class="imganimal">
            <h3>Alapka</h3>
        </div>

        <div class="img-box">
            <img src="img/kafshet/breshka.jpg" class="imganimal">
            <h3>Breshka</h3>
        </div>

        <div class="img-box">
            <img src="img/kafshet/fazan.jpg" class="imganimal">
            <h3>Fazan</h3>
        </div>

        <div class="img-box">
            <img src="img/kafshet/fllanza.jpg" class="imganimal">
            <h3>Fllanza</h3>
        </div>

        <div class="img-box">
            <img src="img/kafshet/lepur.jpg" class="imganimal">
            <h3>Lepuri</h3>
        </div>

        <div class="img-box">
            <img src="img/kafshet/mogli.jpg" class="imganimal">
            <h3>Mogli</h3>
        </div>

        <div class="img-box">
            <img src="img/kafshet/mr heckles.jpg" class="imganimal">
            <h3>Mr heckles</h3>
        </div>

        <div class="img-box">
            <img src="img/kafshet/papagalli.jpg" class="imganimal">
            <h3>Papagalli</h3>
        </div>

        <div class="img-box">
            <img src="img/kafshet/pauna 2.jpg" class="imganimal">
            <h3>Pauna</h3>
        </div>

        <div class="img-box">
            <img src="img/kafshet/pauna.jpg" class="imganimal">
            <h3>Pauna</h3>
        </div>

        <div class="img-box">
            <img src="img/kafshet/pata mandarine.jpg" class="imganimal">
            <h3>Pata Mandarine</h3>
        </div>

        <div class="img-box">
            <img src="img/kafshet/perla.jpg" class="imganimal">
            <h3>Perla dhe mëzi</h3>
        </div>

        <div class="img-box">
            <img src="img/kafshet/pikaloshi.jpg" class="imganimal">
            <h3>Pikaloshi</h3>
        </div>

        <div class="img-box">
            <img src="img/kafshet/gomari.jpg" class="imganimal">
            <h3>Gomari</h3>
        </div>

        <div class="img-box">
            <img src="img/kafshet/dele.jpg" class="imganimal">
            <h3>Delet</h3>
        </div>

    </div>

<footer class="site-footer">
    <div class="footer-container">
        <div class="footer-section footer-about">
            <h3>Ferma Jonë</h3>
            <p>Një eksperiencë e veçantë dhe kujtime të paharrueshme me kafshët dhe natyrën.</p>
        </div>

        <div class="footer-section footer-links">
            <h3>Menuja</h3>
            <ul>
                <li><a href="home.html">Faqja Kryesore</a></li>
                <li><a href="animals.html">Kafshët</a></li>
                <li><a href="about.html">Rreth Nesh</a></li>
                <li><a href="contact.html">Kontakti</a></li>
            </ul>
        </div>

        <div class="footer-section footer-contact">
            <h3>Na Kontaktoni</h3>
            <p><strong>Email:</strong> lazdrohu@gmail.com</p>
            <p><strong>Tel:</strong> +383 45 264 236</p>
            <div class="footer-socials">
                <a href="https://www.instagram.com/lazdrohuferme?igsh=MTQ1dm1qNm16ODd0OA==" target="_blank" class="social-link">Instagram</a>
                <a href="https://www.facebook.com/share/1Bd1Wi3PK9/?mibextid=wwXIfr" target="_blank" class="social-link">Facebook</a>
                <a href="https://www.tiktok.com/@lazdrohunferme" target="_blank" class="social-link">TikTok</a>
            </div>
        </div>
    </div>
    
    <div class="footer-bottom">
        <p>© 2026 Ferma Jonë. Të gjitha të drejtat e rezervuara. <span id="status-badge" style="margin-left: 15px; font-weight: bold;"></span></p>
    </div>
</footer>

    <script src="main.js"></script>
</body>
</html>