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
$gelukt = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $naam = trim($_POST["naam"] ?? "");
    $gebruikersnaam = trim($_POST["gebruikersnaam"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $wachtwoord = $_POST["wachtwoord"] ?? "";

    if (
        $naam === "" ||
        $gebruikersnaam === "" ||
        $email === "" ||
        $wachtwoord === ""
    ) {
        $fout = "Vul alle velden in.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $fout = "Vul een geldig e-mailadres in.";
    } elseif (strlen($wachtwoord) < 8) {
        $fout = "Het wachtwoord moet minimaal 8 tekens bevatten.";
    } else {
        $controle = $pdo->prepare(
            "SELECT id FROM gebruikers
             WHERE gebruikersnaam = ? OR email = ?"
        );
        $controle->execute([$gebruikersnaam, $email]);

        if ($controle->fetch()) {
            $fout = "Deze gebruikersnaam of dit e-mailadres bestaat al.";
        } else {
            $hash = password_hash($wachtwoord, PASSWORD_DEFAULT);
            $sql = "INSERT INTO gebruikers
                    (naam, gebruikersnaam, email, password, role)
                    VALUES (?, ?, ?, ?, ?)";

            $statement = $pdo->prepare($sql);
            $statement->execute([
                $naam,
                $gebruikersnaam,
                $email,
                $hash,
                "coordinator"
            ]);
            $gelukt = "Je bent succesvol geregistreerd!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registreren - Bandje Los</title>
    <link rel="stylesheet" href="../style/styles.css">
</head>
<body>
    <main class="container">
        <section class="kaart">
            <h1>Coordinator registreren</h1>
            <?php if ($fout !== "") { ?>
                <p class="fout">
                    <?php echo htmlspecialchars($fout); ?>
                </p>
            <?php } ?>
            <?php if ($gelukt !== "") { ?>
                <p class="gelukt">
                    <?php echo htmlspecialchars($gelukt); ?>
                </p>
            <?php } ?>
            <form method="POST">
                <label for="naam">Naam</label>
                <input type="text" id="naam" name="naam" required>

                <label for="gebruikersnaam">Gebruikersnaam</label>
                <input type="text" id="gebruikersnaam"
                       name="gebruikersnaam" required>

                <label for="email">E-mailadres</label>
                <input type="email" id="email" name="email" required>

                <label for="wachtwoord">Wachtwoord</label>
                <input type="password" id="wachtwoord"
                       name="wachtwoord" minlength="8" required>
                <button type="submit">Registreren</button>
            </form>
        </section>
    </main>
</body>
</html>