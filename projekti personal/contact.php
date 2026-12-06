<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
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
    <div class="contact-html">
        <div class="contact" style="margin-top:10px; border-radius: 15px;">
            <h1 style="text-align: center;">KONTAKTI</h1>
            <form action="send_message.php" method="POST">
                <label for="name">Emri:</label><br>
                <input type="text" id="name" name="name" required><br><br>
                <label for="email">Email:</label><br>
                <input type="email" id="email" name="email" required><br><br>
                <label for="message">Mesazhi:</label><br>
                <textarea id="message" name="message" rows="5" required></textarea><br><br>
                <button type="submit" name="send">Dergo mesazhin</button>
            </form>
        </div>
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