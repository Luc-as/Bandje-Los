
<?php
require_once __DIR__ . '/../database/db.php';

$sql = "SELECT id, naam, gebruikersnaam, email, role
        FROM gebruikers
        ORDER BY naam";

$statement = $pdo->query($sql);

$gebruikers = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gebruikers - Bandje Los</title>
    <link rel="stylesheet" href="../style/styles.css">
</head>
<body>
    <main class="container">
        <h1>Gebruikers</h1>
        <?php if (count($gebruikers) > 0) { ?>
            <table>
                <tr>
                    <th>Naam</th>
                    <th>Gebruikersnaam</th>
                    <th>E-mailadres</th>
                    <th>Rol</th>
                </tr>
                <?php foreach ($gebruikers as $gebruiker) { ?>
                    <tr>
                        <td>
                            <?php echo htmlspecialchars($gebruiker['naam']); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($gebruiker['gebruikersnaam']); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($gebruiker['email']); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($gebruiker['role']); ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        <?php } else { ?>
            <p>Er zijn nog geen gebruikers geregistreerd.</p>
        <?php } ?>
    </main>
</body>
</html>