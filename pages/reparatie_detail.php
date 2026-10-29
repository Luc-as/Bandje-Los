<?php
session_start();

require_once __DIR__ . '/../database/db.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$rol = $_SESSION["rol"] ?? "";

if ($rol !== "coordinator" && $rol !== "monteur") {
    header("Location: index.php");
    exit;
}

$gebruiker_id = $_SESSION["user_id"];
$reparatie_id = $_GET["id"] ?? "";
$fout = "";
$reparatie = null;

if (filter_var($reparatie_id, FILTER_VALIDATE_INT) === false) {
    $fout = "Ongeldige reparatie.";
} else {
    if ($rol === "coordinator") {
        // Coördinator mag elke reparatie zien
        $sql = "SELECT reparaties.*, gebruikers.naam AS monteur_naam
                FROM reparaties
                LEFT JOIN gebruikers
                    ON reparaties.monteur_id = gebruikers.id
                WHERE reparaties.id = ?";
        $parameters = [$reparatie_id];
    } else {
        // Monteur mag alleen zijn eigen reparaties zien
        $sql = "SELECT reparaties.*, gebruikers.naam AS monteur_naam
                FROM reparaties
                LEFT JOIN gebruikers
                    ON reparaties.monteur_id = gebruikers.id
                WHERE reparaties.id = ? AND reparaties.monteur_id = ?";
        $parameters = [$reparatie_id, $gebruiker_id];
    }

    $statement = $pdo->prepare($sql);
    $statement->execute($parameters);
    $reparatie = $statement->fetch(PDO::FETCH_ASSOC);

    if (!$reparatie) {
        $fout = "Reparatie niet gevonden of geen toegang.";
    }
}

// Terugknop afhankelijk van de rol
if ($rol === "coordinator") {
    $terug_link = "coordinator.php";
    $terug_tekst = "Terug naar dashboard";
} else {
    $terug_link = "monteur.php";
    $terug_tekst = "Terug naar mijn reparaties";
}

// Statusklasse voor de badge
$status_klasse = "status-onbekend";

if ($reparatie) {
    if ($reparatie["status"] === "In Werkplaats") {
        $status_klasse = "status-werkplaats";
    } elseif ($reparatie["status"] === "Onderweg") {
        $status_klasse = "status-onderweg";
    } elseif ($reparatie["status"] === "Gerepareerd") {
        $status_klasse = "status-gerepareerd";
    }
}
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
                <a href="<?php echo $terug_link; ?>" class="knop-link">
                    <?php echo $terug_tekst; ?>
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
                    <span class="status-badge <?php echo $status_klasse; ?>">
                        <?php echo htmlspecialchars($reparatie["status"]); ?>
                    </span>
                </p>
                <p>
                    <strong>Datum:</strong>
                    <?php echo htmlspecialchars($reparatie["reparatie_datum"]); ?>
                </p>
                <a href="<?php echo $terug_link; ?>" class="knop-link">
                    <?php echo $terug_tekst; ?>
                </a>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>