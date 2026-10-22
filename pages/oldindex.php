<?php
$titel = "Bandje Los - Fietsreparatie";
require_once __DIR__ . '/../database/db.php';
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titel; ?></title>
    <link rel="stylesheet" href="../style/styles.css">
</head>
<body>
    <header class="navbar">
        <div class="logo">LucasJ</div>
        <div class="paginatitel"><?php echo $titel; ?></div>
        <div class="melding">Open reparaties controleren</div>
    </header>

    <main class="container">
        <h1>Mijn Overzicht</h1>

        <p>
            Beheer reparaties, bekijk de status
            en help bewoners met hun fiets.
        </p>

        <section class="reparaties">
            <h2>Mijn reparaties</h2>
            <p>Hier komen straks jouw toegewezen reparaties te staan.</p>
            <button>Bekijk reparaties</button>
        </section>
    </main>
</body>
</html>