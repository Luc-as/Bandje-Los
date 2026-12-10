<?php

session_start();

require_once __DIR__ . '/../database/db.php';
require_once __DIR__ . '/../functies/functies-algemeen.php';
require_once __DIR__ . '/../functies/functies-reparaties-gedeeld.php';
require_once __DIR__ . '/../functies/functies-monteur-toewijzen.php';

vereisIngelogdeRol("coordinator");

$paginaData = laadToewijzingPaginaData($pdo, $_POST, $_SERVER["REQUEST_METHOD"] ?? "GET");
$fout = $paginaData["fout"];
$melding = $paginaData["melding"];
$monteurs = $paginaData["monteurs"];
$reparaties = $paginaData["reparaties"];
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monteur toewijzen - Bandje Los</title>
    <link rel="stylesheet" href="../style/styles.css">
</head>
<body>
    <?php require __DIR__ . '/navbar.php'; ?>

    <main class="monteur-dashboard">
        <h1>Monteur toewijzen</h1>

        <?php if ($melding !== ""): ?>
            <p class="gelukt"><?php echo htmlspecialchars($melding); ?></p>
        <?php endif; ?>

        <?php if ($fout !== ""): ?>
            <p class="fout"><?php echo htmlspecialchars($fout); ?></p>
        <?php endif; ?>

        <div class="reparatie">
            <form method="POST" action="monteur_toewijzen.php">
                <label for="reparatie_id">Reparatie</label>
                <select id="reparatie_id" name="reparatie_id" required>
                    <option value="">Kies een reparatie</option>
                    <?php foreach ($reparaties as $reparatie): ?>
                        <option value="<?php echo (int) $reparatie["id"]; ?>">
                            <?php
                            echo htmlspecialchars(
                                $reparatie["adres"] . " - " .
                                $reparatie["wijk"] . " (" .
                                $reparatie["status"] . ")"
                            );
                            ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="monteur_id">Monteur</label>
                <select id="monteur_id" name="monteur_id" required>
                    <option value="">Kies een monteur</option>
                    <?php foreach ($monteurs as $monteur): ?>
                        <option value="<?php echo (int) $monteur["id"]; ?>">
                            <?php echo htmlspecialchars($monteur["naam"]); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit">Monteur toewijzen</button>
            </form>
        </div>
    </main>
</body>
</html>