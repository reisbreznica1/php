<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lazdrohu N'Fermë</title>

    <link rel="stylesheet" href="style.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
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


<div class="thelooks">

    <img src="img/image.jpg" id="img">

    <div class="overlay">

        <div class="first">

            <h1 class="bigger" id="title">
                LAZDROHU N'FERMË
            </h1>

            <p id="text" class="big">
                Përjetoni dashurinë dhe kënaqësinë e kafshëve të fermës sonë.
            </p>

        </div>

    </div>

</div>


<div class="about-intro-section">

    <p class="about-intro-text">

        Dëshironi të zbuloni më shumë rreth historisë sonë,
        misionit dhe aktiviteteve të mrekullueshme që ofrojmë në fermë?

        <a href="about.html" class="about-inline-link">
            Mëso më shumë rreth nesh →
        </a>

    </p>

</div>


<h2 style="color: #FFBD31; text-align: center;">
    Albumi
</h2>


<div class="albumi">

    <img
        src="img/kafshet/krisi.jpg"
        class="imganimal"
        onclick="swap(this)"
    >

    <img
        src="img/kafshet/mr heckles.jpg"
        class="imganimal"
        onclick="swap2(this)"
    >

    <img
        src="img/kafshet/lepur.jpg"
        class="imganimal"
        onclick="swap3(this)"
    >

</div>


<footer class="site-footer">

    <div class="footer-container">


        <div class="footer-section footer-about">

            <h3>
                Ferma Jonë
            </h3>

            <p>
                Një eksperiencë e veçantë dhe kujtime të paharrueshme
                me kafshët dhe natyrën.
            </p>

        </div>



        <div class="footer-section footer-links">

            <h3>
                Menuja
            </h3>

            <ul>

                <li>
                    <a href="home.php">
                        Faqja Kryesore
                    </a>
                </li>

                <li>
                    <a href="animals.html">
                        Kafshët
                    </a>
                </li>

                <li>
                    <a href="about.html">
                        Rreth Nesh
                    </a>
                </li>

                <li>
                    <a href="contact.html">
                        Kontakti
                    </a>
                </li>

            </ul>

        </div>



        <div class="footer-section footer-contact">

            <h3>
                Na Kontaktoni
            </h3>

            <p>
                <strong>Email:</strong>
                lazdrohu@gmail.com
            </p>

            <p>
                <strong>Tel:</strong>
                +383 45 264 236
            </p>


            <div class="footer-socials">

                <a
                    href="https://www.instagram.com/lazdrohuferme?igsh=MTQ1dm1qNm16ODd0OA=="
                    target="_blank"
                    class="social-link"
                >
                    Instagram
                </a>

                <a
                    href="https://www.facebook.com/share/1Bd1Wi3PK9/?mibextid=wwXIfr"
                    target="_blank"
                    class="social-link"
                >
                    Facebook
                </a>

                <a
                    href="https://www.tiktok.com/@lazdrohunferme"
                    target="_blank"
                    class="social-link"
                >
                    TikTok
                </a>

            </div>

        </div>

    </div>



    <div class="footer-bottom">

        <p>

            © 2026 Ferma Jonë.
            Të gjitha të drejtat e rezervuara.

            <span
                id="status-badge"
                style="margin-left: 15px; font-weight: bold;"
            >
            </span>

        </p>

    </div>

</footer>


<script src="main.js"></script>

</body>

</html>