
<?php
session_start();

require_once __DIR__ . '/../database/db.php';
require __DIR__ . '/navbar.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$monteur_id = $_SESSION["user_id"];

$reparatie_id = $_GET["id"] ?? "";

if (filter_var($reparatie_id, FILTER_VALIDATE_INT) === false) {
    die("Ongeldige reparatie.");
}

$sql = "SELECT *
        FROM reparaties
        WHERE id = ? AND monteur_id = ?";

$statement = $pdo->prepare($sql);
$statement->execute([
    $reparatie_id,
    $monteur_id
]);

$reparatie = $statement->fetch(PDO::FETCH_ASSOC);

if (!$reparatie) {
    die("Reparatie niet gevonden of geen toegang.");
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
    <main class="monteur-dashboard">
        <h1>Reparatiedetails</h1>
        <div class="reparatie">
            <h2>
                <?php echo htmlspecialchars($reparatie["adres"]); ?>
            </h2>
            <p>
                <strong>Wijk:</strong>
                <?php echo htmlspecialchars($reparatie["wijk"]); ?>
            </p>
            <p>
                <strong>Beschrijving van de reparatie:</strong>
                <?php echo htmlspecialchars($reparatie["beschrijving_reparatie"]); ?>
            </p>
            <p>
                <strong>Bewonernotities:</strong>
                <?php echo htmlspecialchars($reparatie["bewoner_notities"]); ?>
            </p>
            <p>
                <strong>Status:</strong>
                <?php echo htmlspecialchars($reparatie["status"]); ?>
            </p>
            <p>
                <strong>Datum:</strong>
                <?php echo htmlspecialchars($reparatie["reparatie_datum"]); ?>
            </p>
            <a href="monteur.php">Terug naar mijn reparaties</a>
        </div>
    </main>
</body>
</html>