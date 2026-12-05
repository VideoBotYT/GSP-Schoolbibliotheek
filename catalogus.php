<?php
session_start();

require_once "api/connection.php";

try {
    $query = "select titel, isb_nummer from boeken";
    $statement = $connection->prepare($query);
    $statement->execute();
    $boeken = $statement->fetchAll();
}
catch (PDOException $e) {
    print "Er is een fout opgetreden!: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>catalogus</title>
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

    <main style="display: flex;">
        <div class="filters">
            <form>
                <div class="field suffix no-border">
                    <select name="" id="">
                        <option value="">a-z</option>
                        <option value="">z-a</option>
                    </select>
                    <i>Arrow_Drop_Down</i>
                </div>
                <div class="field prefix round" style="margin: 0;">
                    <i class="front" style="color: #979797;">search</i>
                    <input placeholder="schrijver" style="color: #979797; border:none; background-color: transparent; box-shadow: none;">
                </div>
                <details>
                    <summary>Genres <i>Arrow_Drop_Down</i></summary>
                    <p class="expansion"><label class="checkbox"><input type="checkbox"><span>Humor</span></label></p>
                    <p class="expansion"><label class="checkbox"><input type="checkbox"><span>Thriller</span></label></p>
                    <p class="expansion"><label class="checkbox"><input type="checkbox"><span>Roman</span></label></p>
                    <p class="expansion"><label class="checkbox"><input type="checkbox"><span>Informatief</span></label></p>
                    <p class="expansion"><label class="checkbox"><input type="checkbox"><span>Mysterie</span></label></p>
                    <p class="expansion"><label class="checkbox"><input type="checkbox"><span>Avontuur</span></label></p>
                </details>
                <details>
                    <summary>Boek type <i>Arrow_Drop_Down</i></summary>
                    <p class="expansion"><label class="checkbox"><input type="checkbox"><span>Stripper</span></label></p>
                    <p class="expansion"><label class="checkbox"><input type="checkbox"><span>Boek</span></label></p>
                    <p class="expansion"><label class="checkbox"><input type="checkbox"><span>Kinderboek</span></label></p>
                </details>
            </form>
        </div>
        <div class="boeken scroll">
            <?php foreach($boeken as $boek):?>
                <div class="BoekMetInfo">
                    <img src="images/boeken/<?= $boek["isb_nummer"]?>.jpg">
                    <h3 class="bold"><?= $boek["titel"]?></h3>
                    <h4>Humor</h4>
                    <button class="button MeerInfo teal40">Meer info</button>
                    <p class="beschikbaarheid"><?= rand(1, 5)?> beschikbaar</p>
                </div>
            <?php endforeach;?>
            <!--<div class="BoekMetInfo">
                <img src="images/boeken/boek uno.jpg">
                <h3 class="bold">Suske en Wiske: De mysterieuze cirkel</h3>
                <h4>Humor</h4>
                <button class="button MeerInfo teal40">Meer info</button>
                <p class="beschikbaarheid">5 beschikbaar</p>
            </div>
            <div class="BoekMetInfo">
                <img src="images/boeken/boek does.jpg">
                <h3 class="bold">Code Lyoko: Het ondergrondse kasteel</h3>
                <h4>Science fiction</h4>
                <button class="button MeerInfo teal40">Meer info</button>
                <p class="beschikbaarheid">3 beschikbaar</p>
            </div>
            <div class="BoekMetInfo">
                <img src="images/boeken/harry.jpeg">
                <h3 class="bold">Harry Potter En de steen der wijzen</h3>
                <h4>Fantasie</h4>
                <button class="button MeerInfo teal40">Meer info</button>
                <p class="beschikbaarheid">Uitgeleend</p>
            </div>
            <div class="BoekMetInfo">
                <img src="images/boeken/boekos.jpg">
                <h3 class="bold">Kamen Rider Zero-One</h3>
                <h4>Science-Fiction</h4>
                <button class="button MeerInfo teal40">Meer info</button>
                <p class="beschikbaarheid">Uitgeleend</p>
            </div>-->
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