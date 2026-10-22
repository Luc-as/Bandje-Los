<?php
session_start();

require_once __DIR__ . '/../database/db.php';

$fout = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $inlognaam = trim($_POST["inlognaam"] ?? "");
    $wachtwoord = $_POST["wachtwoord"] ?? "";

    $sql = "SELECT id, naam, gebruikersnaam, email, password, role
            FROM gebruikers
            WHERE email = ? OR gebruikersnaam = ?";

    $statement = $pdo->prepare($sql);
    $statement->execute([$inlognaam, $inlognaam]);

    $gebruiker = $statement->fetch(PDO::FETCH_ASSOC);

    if (
        $gebruiker &&
        password_verify($wachtwoord, $gebruiker["password"])
    ) {
        session_regenerate_id(true);

        $_SESSION["user_id"] = $gebruiker["id"];
        $_SESSION["naam"] = $gebruiker["naam"];
        $_SESSION["gebruikersnaam"] = $gebruiker["gebruikersnaam"];
        $_SESSION["rol"] = $gebruiker["role"];

        header("Location: index.php");
        exit;
    } else {
        $fout = "Onjuiste inloggegevens.";
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inloggen - Bandje Los</title>
    <link rel="stylesheet" href="../style/styles.css">
</head>
<body>
    <main class="container">
        <section class="kaart">
            <h1>Inloggen</h1>
            <?php if ($fout !== "") { ?>
                <p class="fout">
                    <?php echo htmlspecialchars($fout); ?>
                </p>
            <?php } ?>
            <form method="POST">
                <label for="inlognaam">
                    E-mailadres of gebruikersnaam
                </label>
                <input
                    type="text"
                    id="inlognaam"
                    name="inlognaam"
                    autocomplete="username"
                    required
                >
                <label for="wachtwoord">Wachtwoord</label>
                <input
                    type="password"
                    id="wachtwoord"
                    name="wachtwoord"
                    autocomplete="current-password"
                    required
                >
                <button type="submit">Inloggen</button>
            </form>
            <p>
                Nog geen account?
                <a href="registreren.php">Registreren</a>
            </p>
        </section>
    </main>
</body>
</html>