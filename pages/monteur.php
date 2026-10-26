<?php
session_start();

require_once __DIR__ . '/../database/db.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION["rol"] !== "monteur") {
    header("Location: index.php");
    exit;
}

$monteur_id = $_SESSION["user_id"];

$fout = "";
$melding = "";

// Zet de reparatie op Gerepareerd
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $reparatie_id = $_POST["reparatie_id"] ?? "";

    if (filter_var($reparatie_id, FILTER_VALIDATE_INT) === false) {
        $fout = "Ongeldige reparatie.";

    } else {
        $sql = "UPDATE reparaties
                SET status = ?
                WHERE id = ? AND monteur_id = ?";
        $statement = $pdo->prepare($sql);
        $statement->execute([
            "Gerepareerd",
            $reparatie_id,
            $monteur_id
        ]);

        if ($statement->rowCount() > 0) {
            $melding = "De reparatie is als gerepareerd gemarkeerd.";
        } else {
            $fout = "De reparatie is niet bijgewerkt (niet gevonden, niet van jou of al gerepareerd).";
        }
    }
}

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
    <?php require __DIR__ . '/navbar.php'; ?>

    <main class="monteur-dashboard">
        <h1>Mijn reparaties</h1>
        <p>Welkom, <?php echo htmlspecialchars($_SESSION["naam"]); ?>!</p>

        <?php if ($melding !== ""): ?>
            <p class="gelukt"><?php echo htmlspecialchars($melding); ?></p>
        <?php endif; ?>

        <?php if ($fout !== ""): ?>
            <p class="fout"><?php echo htmlspecialchars($fout); ?></p>
        <?php endif; ?>

        <?php if (count($reparaties) > 0): ?>
            <?php foreach ($reparaties as $reparatie): ?>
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
                <div class="reparatie">
                    <h2><?php echo htmlspecialchars($reparatie["adres"]); ?></h2>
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
                        <?php echo htmlspecialchars($reparatie["bewoner_notities"] ?? ""); ?>
                    </p>
                    <p>
                        <strong>Status:</strong>
                        <span class="status-badge <?php echo $status_klasse; ?>">
                            <?php echo htmlspecialchars($status); ?>
                        </span>
                    </p>
                    <p>
                        <strong>Datum:</strong>
                        <?php echo htmlspecialchars($reparatie["reparatie_datum"]); ?>
                    </p>
                    <p>
                        <a href="reparatie_detail.php?id=<?php echo (int) $reparatie["id"]; ?>">
                            Bekijk details
                        </a>
                    </p>

                    <?php if ($reparatie["status"] !== "Gerepareerd"): ?>
                        <form method="POST" action="monteur.php" class="inline-formulier">
                            <input
                                type="hidden"
                                name="reparatie_id"
                                value="<?php echo (int) $reparatie["id"]; ?>"
                            >
                            <button type="submit">Gerepareerd</button>
                        </form>
                    <?php else: ?>
                        <p>Deze reparatie is afgerond.</p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Je hebt momenteel geen reparaties toegewezen gekregen.</p>
        <?php endif; ?>
    </main>
</body>
</html>