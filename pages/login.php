<?php

session_start();

require_once __DIR__ . '/../database/db.php';
require_once __DIR__ . '/../functies/functies-algemeen.php';
require_once __DIR__ . '/../functies/functies-authenticatie.php';

$fout = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fout = verwerkLogin($pdo, $_POST);
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inloggen - Bandje Los</title>
    <link rel="stylesheet" href="../style/styles.css">
</head>
<body>
    <main class="container">
        <section class="kaart">
            <h1>Inloggen</h1>
            <?php if ($fout !== "") { ?>
                <p class="fout">
                    <?php echo htmlspecialchars($fout); ?>
                </p>
            <?php } ?>
            <form method="POST">
                <label for="inlognaam">
                    E-mailadres of gebruikersnaam
                </label>
                <input
                    type="text"
                    id="inlognaam"
                    name="inlognaam"
                    autocomplete="username"
                    required
                >
                <label for="wachtwoord">Wachtwoord</label>
                <input
                    type="password"
                    id="wachtwoord"
                    name="wachtwoord"
                    autocomplete="current-password"
                    required
                >
                <button type="submit">Inloggen</button>
            </form>
            <p>
                Nog geen account?
                <a href="registreren.php">Registreren</a>
            </p>
        </section>
    </main>
</body>
</html>