<?php

session_start();

require_once __DIR__ . '/../database/db.php';
require_once __DIR__ . '/../functies/functies-algemeen.php';
require_once __DIR__ . '/../functies/functies-reparaties-gedeeld.php';
require_once __DIR__ . '/../functies/functies-coordinator.php';

vereisIngelogdeRol("coordinator");

$dashboardData = laadCoordinatorDashboardData($pdo, $_GET);
$filters = $dashboardData["filters"];
$wijk = $filters["wijk"];
$monteur_filter = $filters["monteur_id"];
$reparaties = $dashboardData["reparaties"];
$statistieken = $dashboardData["statistieken"];
$wijken = $dashboardData["wijken"];
$monteurs = $dashboardData["monteurs"];
$fout = $dashboardData["fout"];
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coördinatordashboard - Bandje Los</title>
    <link rel="stylesheet" href="../style/styles.css">
</head>
<body>
    <?php require __DIR__ . '/navbar.php'; ?>
    <main class="monteur-dashboard">
        <h1>Coördinatordashboard</h1>
        <?php if ($fout !== "") { ?>
            <p class="fout"><?php echo htmlspecialchars($fout); ?></p>
        <?php } ?>
        <h2>Overzicht van statussen</h2>
        <div class="reparatie">
            <h3>Afgeronde reparaties</h3>
            <p>
                <strong><?php echo $statistieken["percentage_afgerond"]; ?>% afgerond</strong>
            </p>
            <p>
                <?php echo $statistieken["gerepareerd"]; ?> van de
                <?php echo $statistieken["totaal"]; ?> reparaties zijn afgerond.
            </p>
            <p>
                <strong>Totaal aantal reparaties:</strong>
                <?php echo $statistieken["totaal"]; ?>
            </p>
            <p>
                <strong>In Werkplaats:</strong>
                <?php echo $statistieken["in_werkplaats"]; ?>
                &nbsp;|&nbsp;
                <strong>Onderweg:</strong>
                <?php echo $statistieken["onderweg"]; ?>
                &nbsp;|&nbsp;
                <strong>Gerepareerd:</strong>
                <?php echo $statistieken["gerepareerd"]; ?>
            </p>
        </div>
        <h2>Reparaties filteren</h2>
        <div class="reparatie">
            <form method="GET" action="coordinator.php" class="filter-formulier">
                <div class="veld">
                    <label for="wijk">Wijk:</label>
                    <select name="wijk" id="wijk">
                        <option value="">Alle wijken</option>
                        <?php foreach ($wijken as $wijk_optie): ?>
                            <option
                                value="<?php echo htmlspecialchars($wijk_optie); ?>"
                                <?php echo ($wijk === $wijk_optie) ? "selected" : ""; ?>
                            >
                                <?php echo htmlspecialchars($wijk_optie); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="veld">
                    <label for="monteur">Monteur:</label>
                    <select name="monteur" id="monteur">
                        <option value="">Alle monteurs</option>
                        <?php foreach ($monteurs as $monteur): ?>
                            <option
                                value="<?php echo (int) $monteur["id"]; ?>"
                                <?php echo ($monteur_filter === (string) $monteur["id"]) ? "selected" : ""; ?>
                            >
                                <?php echo htmlspecialchars($monteur["naam"]); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit">Filter toepassen</button>
                <a href="coordinator.php" class="knop-link">Filters wissen</a>
            </form>
        </div>
        <h2>Alle reparaties</h2>
        <?php if (count($reparaties) > 0): ?>
            <?php foreach ($reparaties as $reparatie): ?>
                <?php $status_klasse = haalStatusKlasse($reparatie["status"] ?? ""); ?>
                <div class="reparatie">
                    <h3><?php echo htmlspecialchars($reparatie["adres"]); ?></h3>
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
                        <strong>Status:</strong>
                        <span class="status-badge <?php echo $status_klasse; ?>">
                            <?php echo htmlspecialchars($reparatie["status"]); ?>
                        </span>
                    </p>
                    <a href="reparatie_detail.php?id=<?php echo (int) $reparatie["id"]; ?>">
                        Bekijk details
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Er zijn nog geen reparaties geregistreerd.</p>
        <?php endif; ?>
    </main>
</body>
</html>