<?php

session_start();

require_once __DIR__ . '/../database/db.php';
require_once __DIR__ . '/../functies/functies-algemeen.php';
require_once __DIR__ . '/../functies/functies-nieuwe-reparatie.php';

vereisIngelogdeRol("coordinator");

$fout = "";
$melding = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $resultaat = verwerkNieuweReparatie($pdo, $_POST);
    $fout = $resultaat["fout"];
    $melding = $resultaat["melding"];
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nieuwe reparatiemelding - Bandje Los</title>
    <link rel="stylesheet" href="../style/styles.css">
</head>
<body>
    <?php require __DIR__ . '/navbar.php'; ?>

    <main class="monteur-dashboard">
        <h1>Nieuwe reparatiemelding</h1>

        <?php if ($melding !== ""): ?>
            <p class="gelukt"><?php echo htmlspecialchars($melding); ?></p>
        <?php endif; ?>

        <?php if ($fout !== ""): ?>
            <p class="fout"><?php echo htmlspecialchars($fout); ?></p>
        <?php endif; ?>

        <div class="reparatie">
            <form method="POST" action="nieuwe_reparatie.php">

                <label for="adres">Adres *</label>
                <input type="text" id="adres" name="adres" required>

                <label for="wijk">Wijk *</label>
                <input type="text" id="wijk" name="wijk" required>

                <label for="beschrijving_reparatie">
                    Beschrijving van de reparatie *
                </label>
                <textarea
                    id="beschrijving_reparatie"
                    name="beschrijving_reparatie"
                    required
                ></textarea>

                <label for="bewoner_notities">Bewonernotities</label>
                <textarea id="bewoner_notities" name="bewoner_notities"></textarea>

                <label for="reparatie_datum">Reparatiedatum *</label>
                <input type="date" id="reparatie_datum" name="reparatie_datum" required>

                <button type="submit">Reparatiemelding opslaan</button>
            </form>
        </div>
    </main>
</body>
</html>