<?php
session_start();

require_once 'api/connection.php';
$query = "SELECT voornaam, achternaam, email, rollen.RolNaam FROM accounts 
                            inner join schoolbib.rollen on accounts.Rollen_RolID = rollen.RolID 
                            order by AccountID";
$statement = $connection->prepare($query);
$statement->execute();
$accounts = $statement->fetchAll();

$connection = null;
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leden</title>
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
        <table class="ledenTabel">
            <caption><h4 class="bold">Leden</h4></caption>
            <thead>
                <th>Naam</th>
                <th>email</th>
                <th>rol</th>
            </thead>
            <tbody>
            <?php foreach ($accounts as $account):?>
                <tr>
                    <td><?= $account['voornaam'] . " " . $account['achternaam']?></td>
                    <td><?= $account['email']?></td>
                    <td>
                        <div class="field suffix border">
                            <select>
                                <option value="student"
                                    <?php if(strtolower($account['RolNaam']) == "student"): ?>
                                        selected
                                    <?php endif?>>student</option>
                                <option value="leerkracht"
                                    <?php if(strtolower($account['RolNaam']) == "leerkracht"): ?>
                                        selected
                                    <?php endif?>>leerkracht</option>
                                <option value="admin"
                                    <?php if(strtolower($account['RolNaam']) == "admin"): ?>
                                        selected
                                    <?php endif?>>beheerder</option>
                            </select>
                            <i>Arrow_Drop_Down</i>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <footer class="teal15">
        <p>&copy; De website is eigendom van GTI Beveren<br><strong>Nathan Smeets en Lander Meersman
                6ADB</strong><br>Schooljaar 2026 - 2027</p>
    </footer>

    <script src="index.js"></script>
    <script type="module" src="https://cdn.jsdelivr.net/npm/beercss@5.0.3/dist/cdn/beer.min.js"></script>
    <script type="module" src="https://cdn.jsdelivr.net/npm/material-dynamic-colors@1.1.4/dist/cdn/material-dynamic-colors.min.js"></script>
</body>

</html>
