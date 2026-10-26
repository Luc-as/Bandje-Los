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

$sql = "SELECT id, naam
        FROM gebruikers
        WHERE role = ?";

$statement = $pdo->prepare($sql);
$statement->execute(["monteur"]);
$monteurs = $statement->fetchAll(PDO::FETCH_ASSOC);

// Verwerk het toewijzen van een monteur
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $reparatie_id = $_POST["reparatie_id"] ?? "";
    $monteur_id = $_POST["monteur_id"] ?? "";

    if (
        filter_var($reparatie_id, FILTER_VALIDATE_INT) === false ||
        filter_var($monteur_id, FILTER_VALIDATE_INT) === false
    ) {
        $fout = "Selecteer een geldige reparatie en monteur.";
    } else {
        $sql = "SELECT id
                FROM gebruikers
                WHERE id = ? AND role = ?";

        $statement = $pdo->prepare($sql);
        $statement->execute([$monteur_id, "monteur"]);
        $monteur_bestaat = $statement->fetch(PDO::FETCH_ASSOC);

        $sql = "SELECT id
                FROM reparaties
                WHERE id = ?";

        $statement = $pdo->prepare($sql);
        $statement->execute([$reparatie_id]);
        $reparatie_bestaat = $statement->fetch(PDO::FETCH_ASSOC);

        if (!$monteur_bestaat || !$reparatie_bestaat) {
            $fout = "De gekozen reparatie of monteur bestaat niet.";
        } else {
            $sql = "UPDATE reparaties
                    SET monteur_id = ?
                    WHERE id = ?";

            $statement = $pdo->prepare($sql);
            $statement->execute([$monteur_id, $reparatie_id]);

            $melding = "De monteur is toegewezen aan de reparatie.";
        }
    }
}

$sql = "SELECT id, adres, wijk, status
        FROM reparaties
        ORDER BY reparatie_datum DESC";

$statement = $pdo->query($sql);
$reparaties = $statement->fetchAll(PDO::FETCH_ASSOC);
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