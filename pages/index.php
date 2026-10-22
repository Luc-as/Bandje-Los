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
    
<h1>Welkom bij Bandje Los</h1>
<p>
    Hallo,
    <?php echo htmlspecialchars($_SESSION["naam"]); ?>!
</p>
<p>
    Je gebruikersnaam is:
    <?php echo htmlspecialchars($_SESSION["gebruikersnaam"]); ?>
</p>
<p>
    Jouw rol is:
    <?php echo htmlspecialchars($_SESSION["rol"]); ?>
</p>
<a href="loguit.php">Uitloggen</a>
</body>
</html>