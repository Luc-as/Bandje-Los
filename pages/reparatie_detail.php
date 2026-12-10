<?php

session_start();

require_once __DIR__ . '/../database/db.php';
require_once __DIR__ . '/../functies/functies-algemeen.php';
require_once __DIR__ . '/../functies/functies-reparaties-gedeeld.php';
require_once __DIR__ . '/../functies/functies-reparatie-detail.php';

$rol = vereisDetailToegang($_SESSION);
$gebruiker_id = (int) $_SESSION["user_id"];

$detailData = laadReparatieDetailData($pdo, $_GET, $rol, $gebruiker_id);
$fout = $detailData["fout"];
$reparatie = $detailData["reparatie"];
$status_klasse = $detailData["status_klasse"];
$terug_link = $detailData["terug_link"];
$terug_tekst = $detailData["terug_tekst"];
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reparatiedetails - Bandje Los</title>
    <link rel="stylesheet" href="../style/styles.css">
</head>
<body>
    <?php require __DIR__ . '/navbar.php'; ?>

    <main class="monteur-dashboard">
        <h1>Reparatiedetails</h1>

        <?php if ($fout !== ""): ?>
            <p class="fout"><?php echo htmlspecialchars($fout); ?></p>
            <p>
                <a href="<?php echo htmlspecialchars($terug_link); ?>" class="knop-link">
                    <?php echo htmlspecialchars($terug_tekst); ?>
                </a>
            </p>
        <?php else: ?>
            <div class="reparatie">
                <h2><?php echo htmlspecialchars($reparatie["adres"]); ?></h2>
                <p>
                    <strong>Wijk:</strong>
                    <?php echo htmlspecialchars($reparatie["wijk"]); ?>
                </p>
                <p>
                    <strong>Monteur:</strong>
                    <?php
                    echo htmlspecialchars(
                        $reparatie["monteur_naam"] ?? "Nog niet toegewezen"
                    );
                    ?>
                </p>
                <p>
                    <strong>Beschrijving van de reparatie:</strong>
                    <?php echo htmlspecialchars($reparatie["beschrijving_reparatie"]); ?>
                </p>
                <p>
                    <strong>Bewonernotities:</strong>
                    <?php echo htmlspecialchars($reparatie["bewoner_notities"] ?? ""); ?>
                </p>
                <p>
                    <strong>Status:</strong>
                    <span class="status-badge <?php echo htmlspecialchars($status_klasse); ?>">
                        <?php echo htmlspecialchars($reparatie["status"]); ?>
                    </span>
                </p>
                <p>
                    <strong>Datum:</strong>
                    <?php echo htmlspecialchars($reparatie["reparatie_datum"]); ?>
                </p>
                <a href="<?php echo htmlspecialchars($terug_link); ?>" class="knop-link">
                    <?php echo htmlspecialchars($terug_tekst); ?>
                </a>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>