<?php
session_start();
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schoolbibliotheek</title>
    <link rel="stylesheet" href="main.css">
    <link rel="stylesheet" href="bootstrapAddons.css">
    <link rel="stylesheet" href="resolution.css">
    <link href="https://cdn.jsdelivr.net/npm/beercss@5.0.3/dist/cdn/beer.min.css" rel="stylesheet">
</head>

<body>
    <nav class="teal69">
        <p class="naam"><i class="account">Account_Circle</i><?= $_SESSION['name'] ?></p>
        <div class="field large prefix round teal87">
            <i class="front" style="color: #979797;">search</i>
            <input placeholder="zoeken" style="color: #979797;">
        </div>
        <div class="navbar">
            <a href="home.php">Home</a>
            <a href="info.php">Info</a>
            <a href="catalogus.php">Catalogus</a>
            <a href="leden.php">Leden</a>
            <a href="uitlenen.php">Uitlenen</a>
            <button type="button" class="teal69 ripple" onclick="darkmode()">
                <i id="darkswitch">Nightlight</i>
                <span class="tooltip bottom">Darkmode</span>
            </button>
            <a class="button teal69 ripple" href="logout.php">
                <i>logout</i>
                <span class="tooltip bottom">Uitloggen</span>
            </a>
        </div>
    </nav>
    <main>
        <div class="Welkom">
            <h1>Welkom</h1>
            <p>Welkom op de officiële GTI schoolbib website. Hier kan je elk boek uit de schoolbibliotheek snel en makkelijk terugvinden</p>
            <img class="Logo" style="padding-top: 2rem;" src="images/logo.png">
        </div>
        <div style="display: flex; width: 96%; margin: auto; margin-top: 2rem; margin-bottom: 2rem;">
            <div class="Nieuw card">
                <h5><strong>Nieuwe boeken</strong></h5>
                <div class="NieuweBoeken">
                    <div>
                        <img src="images/boeken/boek uno.jpg">
                        <p>Suske en Wiske: De misterieuze cirkel</p>
                    </div>
                    <div>
                        <img src="images/boeken/boek does.jpg">
                        <p>Code Lyoko: Het ondergrondse kasteel</p>
                    </div>
                    <div>
                        <img src="images/boeken/boekos.jpg">
                        <p>Kamen rider Zero-One</p>
                    </div>
                </div>
            </div>
            <div class="BoekvdDag card">
                <h5><strong>Boek van de dag</strong></h5>
                <div style="display: flex; width: 100%; margin-top: 1rem;">
                    <div style="display: flex;">
                        <img src="images/boeken/harry.jpeg" style="width: 70%;">
                    </div>
                    <div style="display: flex; flex-direction: column; width: 100%; justify-content: center;">
                        <h3>Harry Potter En de steen der wijzen</h3>
                        <h5>JK. Rowling</h5>
                        <button type="button" class="teal40">Meer info</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <footer class="teal15">
        <p>&copy; De website is eigendom van GTI Beveren<br><strong>Nathan Smeets en Lander Meersman 6ADB</strong><br>Schooljaar 2026 - 2027</p>
    </footer>

    <script src="index.js"></script>
    <script type="module" src="https://cdn.jsdelivr.net/npm/beercss@5.0.3/dist/cdn/beer.min.js"></script>
    <script type="module" src="https://cdn.jsdelivr.net/npm/material-dynamic-colors@1.1.4/dist/cdn/material-dynamic-colors.min.js"></script>
</body>

</html>