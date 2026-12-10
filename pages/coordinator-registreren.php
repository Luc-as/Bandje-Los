<?php

session_start();

require_once __DIR__ . '/../database/db.php';
require_once __DIR__ . '/../functies/functies-algemeen.php';
require_once __DIR__ . '/../functies/functies-registratie.php';

vereisIngelogdeRol("coordinator");

$fout = "";
$gelukt = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $resultaat = verwerkRegistratie($pdo, $_POST, "coordinator");
    $fout = $resultaat["fout"];
    $gelukt = $resultaat["gelukt"];
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registreren - Bandje Los</title>
    <link rel="stylesheet" href="../style/styles.css">
</head>
<body>
    <?php require __DIR__ . '/navbar.php'; ?>
    <main class="container">
        <section class="kaart">
            <h1>Coordinator registreren</h1>
            <?php if ($fout !== "") { ?>
                <p class="fout"><?php echo htmlspecialchars($fout); ?></p>
            <?php } ?>
            <?php if ($gelukt !== "") { ?>
                <p class="gelukt"><?php echo htmlspecialchars($gelukt); ?></p>
            <?php } ?>
            <form method="POST">
                <label for="naam">Naam</label>
                <input type="text" id="naam" name="naam" required>

                <label for="gebruikersnaam">Gebruikersnaam</label>
                <input type="text" id="gebruikersnaam" name="gebruikersnaam" required>

                <label for="email">E-mailadres</label>
                <input type="email" id="email" name="email" required>

                <label for="wachtwoord">Wachtwoord</label>
                <input type="password" id="wachtwoord" name="wachtwoord" minlength="8" required>
                <button type="submit">Registreren</button>
            </form>
        </section>
    </main>
</body>
</html>