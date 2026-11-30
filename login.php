<?php
session_start();
if (!empty($_POST['mail']) && !empty($_POST['password'])) {
    $inputMail = $_POST['mail'];
    $inputPassword = $_POST['password'];

    require_once "api/connection.php";

    try {
        $query = "SELECT voornaam, achternaam, wachtwoord FROM accounts WHERE email = :mail";
        $statement = $connection->prepare($query);
        $statement->execute(['mail' => $inputMail]);
        $account = $statement->fetch();

        if ($account && $inputPassword == $account['wachtwoord']) {
            $_SESSION['name'] = $account['voornaam'] . " " . $account['achternaam'];
            //echo $_SESSION['name'];

            header('Location: home.php');
        }
        else{
            $error = "Ongeldige inloggegevens";
        }

        $connection = null;
    } catch (PDOException $e) {
        print "<p>Ongeldige mail of wachtwoord!</p> " . $e->getMessage();
    }
}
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
    <div class="navbar">
        <button type="button" class="teal69 ripple" onclick="darkmode()">
            <i id="darkswitch">Nightlight</i>
            <span class="tooltip bottom">Darkmode</span>
        </button>
    </div>
</nav>
<main>
    <article style="text-align: center; width: 60%; margin: auto; background-color: var(--teal15);">
        <form method="post">
            <?php if(!isset($error)):?>
            <div class="field label border round teal40" style="width: 40%; margin:auto; margin-bottom: 1rem;">
                <input type="email" name="mail">
                <label for="mail">email:</label>
            </div>
            <div class="field label border round teal40" style="width: 40%; margin:auto; margin-bottom: 1rem;">
                <input type="password" name="password">
                <label for="password">wachtwoord</label>
            </div>
            <?php else: ?>
                <div class="field label border round teal40 invalid" style="width: 40%; margin:auto; margin-bottom: 1rem;">
                    <input type="email" name="mail">
                    <label for="mail">email:</label>
                </div>
            <div class="field label border round teal40 invalid" style="width: 40%; margin:auto; margin-bottom: 1rem;">
                <input type="password" name="password">
                <label for="password">wachtwoord</label>
            </div>
            <?php endif?>
            <button type="submit" class="teal40 ripple">Login</button>
        </form>
        <p>Heb je nog geen account <a href="register.php" style="color: blue; text-decoration: underline;">Sign Up</a></p>
        <?php if(isset($error)):?>
            <p style="color: red;"><?= $error?></p>
        <?php endif;?>
    </article>
</main>
<footer class="teal15">
    <p>&copy; De website is eigendom van GTI Beveren<br><strong>Nathan Smeets en Lander Meersman 6ADB</strong><br>Schooljaar
        2026 - 2027</p>
</footer>

<script src="index.js"></script>
<script type="module" src="https://cdn.jsdelivr.net/npm/beercss@5.0.3/dist/cdn/beer.min.js"></script>
<script type="module"
        src="https://cdn.jsdelivr.net/npm/material-dynamic-colors@1.1.4/dist/cdn/material-dynamic-colors.min.js"></script>
</body>

</html>
