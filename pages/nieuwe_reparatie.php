<?php
session_start();

require_once __DIR__ . '/../database/db.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION["rol"] !== "coordinator") {
    header("Location: index.php");
    exit;
}

$fout = "";
$melding = "";

// Verwerk het formulier
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $adres = trim($_POST["adres"] ?? "");
    $wijk = trim($_POST["wijk"] ?? "");
    $beschrijving = trim($_POST["beschrijving_reparatie"] ?? "");
    $bewoner_notities = trim($_POST["bewoner_notities"] ?? "");
    $reparatie_datum = trim($_POST["reparatie_datum"] ?? "");

    if (
        $adres === "" ||
        $wijk === "" ||
        $beschrijving === "" ||
        $reparatie_datum === ""
    ) {
        $fout = "Vul alle verplichte velden in.";
    } else {

        $sql = "INSERT INTO reparaties
                (adres, wijk, beschrijving_reparatie, bewoner_notities,
                 status, monteur_id, reparatie_datum)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $statement = $pdo->prepare($sql);
        $statement->execute([
            $adres,
            $wijk,
            $beschrijving,
            $bewoner_notities,
            "In Werkplaats",
            null,
            $reparatie_datum
        ]);

        $melding = "De nieuwe reparatiemelding is opgeslagen.";
    }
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