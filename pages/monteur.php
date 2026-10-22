<?php
session_start();

require_once __DIR__ . '/../database/db.php';

// Controleer of de gebruiker is ingelogd
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Haal het ID van de ingelogde gebruiker op
$monteur_id = $_SESSION["user_id"];

// Haal de reparaties van deze monteur op
$sql = "SELECT *
        FROM reparaties
        WHERE monteur_id = ?";

$statement = $pdo->prepare($sql);
$statement->execute([$monteur_id]);

$reparaties = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monteursdashboard - Bandje Los</title>
    <link rel="stylesheet" href="../style/styles.css">
</head>
<body>
    <h1>Mijn reparaties</h1>
    <p>
        Welkom,
        <?php echo htmlspecialchars($_SESSION["naam"]); ?>!
    </p>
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
                    <strong>Bewonernotities:</strong>
                    <?php echo htmlspecialchars($reparatie["bewoner_notities"]); ?>
                </p>
                <p>
                    <strong>Status:</strong>
                    <?php
                    $status = $reparatie["status"];

                    if ($status === "In Werkplaats") {
                        $status_klasse = "status-werkplaats";
                    } elseif ($status === "Onderweg") {
                        $status_klasse = "status-onderweg";
                    } elseif ($status === "Gerepareerd") {
                        $status_klasse = "status-gerepareerd";
                    } else {
                        $status_klasse = "status-onbekend";
                    }
                    ?>
                <span class="status-badge <?php echo $status_klasse; ?>">
                    <?php echo htmlspecialchars($status); ?>
                </span>
            </p>
                <p>
                    <strong>Datum:</strong>
                    <?php echo htmlspecialchars($reparatie["reparatie_datum"]); ?>
                </p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Je hebt momenteel geen reparaties toegewezen gekregen.</p>
    <?php endif; ?>
    <p><a href="loguit.php">Uitloggen</a></p>
</body>
</html>