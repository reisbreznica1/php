<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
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

    <div class="about-page">

    <h1 style="text-align: center;">RRETH NESH</h1>

    <img src="img/ferma.jpg" class="about-image">

    <h2>Kush jemi ne?</h2>
    <p>Lazdrohu në Fermë është një hapësirë e krijuar për të afruar njerëzit me natyrën, jetën në fermë dhe produktet e freskëta vendore. Ne besojmë se momentet më të bukura lindin në ambiente të qeta, të pastra dhe autentike, ku familjet, miqtë dhe vizitorët mund të shijojnë eksperienca të paharrueshme.</p>

    <h2>Cili është misioni ynë?</h2>
    <p>Misioni ynë është të promovojmë jetën në natyrë dhe vlerat e fermës përmes një përvoje autentike, duke ofruar produkte të freskëta, aktivitete argëtuese dhe një ambient të sigurt e relaksues për të gjitha moshat. Ne angazhohemi të mbështesim prodhimin vendor, bujqësinë e qëndrueshme dhe edukimin mbi rëndësinë e natyrës.</p>

    <h2>Cili është visioni ynë?</h2>
    <p>Vizioni ynë është të bëhemi një nga destinacionet më të preferuara të agroturizmit, duke krijuar një lidhje të fortë mes njerëzve dhe natyrës. Synojmë të zhvillojmë vazhdimisht fermën me aktivitete të reja, shërbime cilësore dhe përvoja unike që frymëzojnë një mënyrë jetese më të shëndetshme dhe më pranë natyrës.</p>

    <h2>Përse të na vizitosh?</h2>

    <div class="sektoret">
        <div class="sektori">
            <h3>Kafshët e fermes</h3>
            <p>Në fermën tonë jetojnë kafshë të ndryshme që janë pjesë e përditshmërisë dhe bukurisë së jetës në natyrë. Vizitorët mund të njihen nga afër me lopët, delet, dhitë, kuajt, pulat dhe kafshë të tjera miqësore. Fëmijët dhe të rriturit kanë mundësinë t'i vëzhgojnë dhe të mësojnë më shumë rreth rolit të tyre në fermë. Për sigurinë dhe mirëqenien e kafshëve, kërkojmë që ato të trajtohen gjithmonë me kujdes dhe respekt, duke krijuar një përvojë të këndshme për çdo vizitor.</p>
        </div>

        <div class="sektori" class="animation">
            <h3>Natyra</h3>
            <p>Rrethuar nga gjelbërimi dhe peizazhet e bukura, ferma jonë ofron një ambient të qetë ku mund të largoheni nga rutina e përditshme. Ajri i pastër, hapësirat e gjera dhe harmonia me natyrën krijojnë një përvojë relaksuese për çdo vizitor. Zhurmat e qytetit zëvendësohen nga qetësia e natyrës, duke ju dhënë mundësinë të shijoni momente të veçanta me familjen dhe miqtë në një atmosferë të ngrohtë dhe mikpritëse.</p>
        </div>

<div class="sektori">
    <h3>Aktivitetet</h3>

    <div class="activity" onclick="ushqyerja()">
         <span>Ushqyerja e kafshëve</span>
    </div>

    <div class="activity" onclick="rërë()">
         <span>Fusha me rërë</span>
    </div>

    <div class="activity" onclick="shtëpia()">
         <span>Shtëpia në pemë</span>
    </div>

    <div class="activity" onclick="këndi()">
         <span>Këndi i aventurave</span>
    </div>

    <div class="activity" onclick="kampi()">
        <span>Kampi veror</span>
    </div>

    <div class="activity" onclick="hiking()">
         <span>Hiking në natyrë</span>
    </div>

    <div class="activity" onclick="pony()">
        <span>Kalërim me poni</span>
    </div>

    <div class="activity" onclick="gara()">
        <span>Gara breshka me lepurin</span>
    </div>

    
</div>

        <div class="sektori">
            <h3>Eksperienca</h3>
            <p>Në Lazdrohu N'Fermë, çdo vizitë është një përvojë e veçantë që kombinon natyrën, argëtimin dhe qetësinë. Vizitorët kanë mundësinë të eksplorojnë fermën, të kalojnë kohë pranë kafshëve dhe të shijojnë ambientin e gjelbëruar. Pavarësisht nëse vini me familjen, miqtë apo për një moment relaksi, çdo aktivitet ofron mundësinë për të krijuar kujtime të bukura dhe për të përjetuar nga afër thjeshtësinë dhe bukurinë e jetës në fermë.</p>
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