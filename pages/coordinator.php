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

$wijk = trim($_GET["wijk"] ?? "");
$monteur_filter = trim($_GET["monteur"] ?? "");

$sql = "SELECT
            reparaties.*,
            gebruikers.naam AS monteur_naam
        FROM reparaties
        LEFT JOIN gebruikers
            ON reparaties.monteur_id = gebruikers.id
        WHERE 1=1";

$parameters = [];

// Filter op wijk
if ($wijk !== "") {
    $sql .= " AND reparaties.wijk = ?";
    $parameters[] = $wijk;
}

// Filter op monteur
if ($monteur_filter !== "") {
    $sql .= " AND reparaties.monteur_id = ?";
    $parameters[] = $monteur_filter;
}

$sql .= " ORDER BY reparaties.reparatie_datum DESC";

$statement = $pdo->prepare($sql);
$statement->execute($parameters);
$reparaties = $statement->fetchAll(PDO::FETCH_ASSOC);

$totaal = count($reparaties);
$in_werkplaats = 0;
$onderweg = 0;
$gerepareerd = 0;

foreach ($reparaties as $reparatie) {
    if ($reparatie["status"] === "In Werkplaats") {
        $in_werkplaats++;
    } elseif ($reparatie["status"] === "Onderweg") {
        $onderweg++;
    } elseif ($reparatie["status"] === "Gerepareerd") {
        $gerepareerd++;
    }
}

if ($totaal > 0) {
    $percentage_afgerond = round(($gerepareerd / $totaal) * 100);
} else {
    $percentage_afgerond = 0;
}

$sql_wijken = "SELECT DISTINCT wijk
               FROM reparaties
               ORDER BY wijk";

$statement_wijken = $pdo->query($sql_wijken);
$wijken = $statement_wijken->fetchAll(PDO::FETCH_COLUMN);

$sql_monteurs = "SELECT id, naam
                 FROM gebruikers
                 WHERE role = ?
                 ORDER BY naam";

$statement_monteurs = $pdo->prepare($sql_monteurs);
$statement_monteurs->execute(["monteur"]);
$monteurs = $statement_monteurs->fetchAll(PDO::FETCH_ASSOC);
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
        <h2>Overzicht van statussen</h2>
        <div class="reparatie">
            <h3>Afgeronde reparaties</h3>
            <p>
                <strong><?php echo $percentage_afgerond; ?>% afgerond</strong>
            </p>
            <p>
                <?php echo $gerepareerd; ?> van de
                <?php echo $totaal; ?> reparaties zijn afgerond.
            </p>
            <p>
                <strong>Totaal aantal reparaties:</strong>
                <?php echo $totaal; ?>
            </p>
            <p>
                <strong>In Werkplaats:</strong>
                <?php echo $in_werkplaats; ?>
                &nbsp;|&nbsp;
                <strong>Onderweg:</strong>
                <?php echo $onderweg; ?>
                &nbsp;|&nbsp;
                <strong>Gerepareerd:</strong>
                <?php echo $gerepareerd; ?>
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
                            <?php echo htmlspecialchars($status); ?>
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