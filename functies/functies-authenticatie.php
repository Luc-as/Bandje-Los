<?php

declare(strict_types=1);

function leesLoginInvoer(array $postData): array
{
    return [
        "inlognaam" => trim($postData["inlognaam"] ?? ""),
        "wachtwoord" => $postData["wachtwoord"] ?? "",
    ];
}

function zoekGebruikerVoorLogin(PDO $pdo, string $inlognaam): ?array
{
    $sql = "SELECT id, naam, gebruikersnaam, email, password, role
            FROM gebruikers
            WHERE email = ? OR gebruikersnaam = ?
            LIMIT 1";

    $statement = $pdo->prepare($sql);
    $statement->execute([$inlognaam, $inlognaam]);
    $gebruiker = $statement->fetch(PDO::FETCH_ASSOC);

    return $gebruiker ?: null;
}

function startGebruikersSessie(array $gebruiker): void
{
    session_regenerate_id(true);

    $_SESSION["user_id"] = $gebruiker["id"];
    $_SESSION["naam"] = $gebruiker["naam"];
    $_SESSION["gebruikersnaam"] = $gebruiker["gebruikersnaam"];
    $_SESSION["rol"] = $gebruiker["role"];
}

function verwerkLogin(PDO $pdo, array $postData): string
{
    $invoer = leesLoginInvoer($postData);

    if ($invoer["inlognaam"] === "" || $invoer["wachtwoord"] === "") {
        return "Onjuiste inloggegevens.";
    }

    try {
        $gebruiker = zoekGebruikerVoorLogin($pdo, $invoer["inlognaam"]);

        if (
            $gebruiker !== null &&
            password_verify($invoer["wachtwoord"], $gebruiker["password"])
        ) {
            startGebruikersSessie($gebruiker);
            header("Location: index.php");
            exit;
        }

        return "Onjuiste inloggegevens.";
    } catch (PDOException $e) {
        error_log("Inloggen mislukt: " . $e->getMessage());

        return "Er is een fout opgetreden bij het inloggen. Probeer het opnieuw.";
    }
}