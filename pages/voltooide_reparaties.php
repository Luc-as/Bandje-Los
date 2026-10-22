<?php
session_start();

require_once __DIR__ . '/../database/db.php';

// Controleer of de gebruiker is ingelogd
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$monteur_id = $_SESSION["user_id"];

// Haal alleen voltooide reparaties van deze monteur op
$sql = "SELECT *
        FROM reparaties
        WHERE monteur_id = ?
        AND status = ?
        ORDER BY reparatie_datum DESC";

$statement = $pdo->prepare($sql);
$statement->execute([
    $monteur_id,
    "Gerepareerd"
]);

$reparaties = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voltooide reparaties - Bandje Los</title>
    <link rel="stylesheet" href="../style/styles.css">
</head>
<body>
    <main class="monteur-dashboard">
        <h1>Voltooide reparaties</h1>
        <?php if (count($reparaties) > 0): ?>
            <?php foreach ($reparaties as $reparatie): ?>
                <div class="reparatie">
                    <h2>
                        <?php echo htmlspecialchars($reparatie["adres"]); ?>
                    </h2>
                    <p>
                        <strong>Wijk:</strong>
                        <?php echo htmlspecialchars($reparatie["wijk"]); ?>
                    </p>
                    <p>
                        <strong>Beschrijving:</strong>
                        <?php echo htmlspecialchars($reparatie["beschrijving_reparatie"]); ?>
                    </p>
                    <p>
                        <strong>Status:</strong>
                        <span class="status-badge status-gerepareerd">
                            Gerepareerd
                        </span>
                    </p>
                    <p>
                        <strong>Datum:</strong>
                        <?php echo htmlspecialchars($reparatie["reparatie_datum"]); ?>
                    </p>
                    <a href="reparatie_detail.php?id=<?php echo (int) $reparatie["id"]; ?>">
                        Bekijk details
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Je hebt nog geen voltooide reparaties.</p>
        <?php endif; ?>
        <p>
            <a href="monteur.php">Terug naar mijn reparaties</a>
        </p>
    </main>
</body>
</html>
