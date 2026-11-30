<?php
session_start();
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>info</title>
    <link rel="stylesheet" href="main.css">
    <link rel="stylesheet" href="bootstrapAddons.css">
    <link rel="stylesheet" href="resolution.css">
    <link href="https://cdn.jsdelivr.net/npm/beercss@5.0.3/dist/cdn/beer.min.css" rel="stylesheet">
</head>

<body>
    <nav class="teal69">
        <p class="naam"><i class="account">Account_Circle</i><?=$_SESSION['name']?></p>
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
        <article style="text-align: center; width: 60%; margin: auto; background-color: var(--teal15);">
            <h4>Informatie</h4>
            <p>Localtie: <strong>K108</strong></p>
            <p>Eigenaar: <strong>Bea Wauters</strong></p>
            <p>Openingsuren: <strong>Elke middagpauze van 12:00 tot 12:40</strong></p>
            <p>Boeken donneren: <strong>Donaties zijn anoniem mogelijk</strong></p>
        </article>
    </main>

    <footer class="teal15">
        <p>&copy; De website is eigendom van GTI Beveren<br><strong>Nathan Smeets en Lander Meersman
                6ADB</strong><br>Schooljaar 2026 - 2027</p>
    </footer>

    <script src="index.js"></script>
    <script type="module" src="https://cdn.jsdelivr.net/npm/beercss@5.0.3/dist/cdn/beer.min.js"></script>
    <script type="module"
        src="https://cdn.jsdelivr.net/npm/material-dynamic-colors@1.1.4/dist/cdn/material-dynamic-colors.min.js"></script>
</body>

</html>