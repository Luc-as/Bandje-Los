<?php

declare(strict_types=1);

function leesRegistratieInvoer(array $postData): array
{
    return [
        "naam" => trim($postData["naam"] ?? ""),
        "gebruikersnaam" => trim($postData["gebruikersnaam"] ?? ""),
        "email" => trim($postData["email"] ?? ""),
        "wachtwoord" => $postData["wachtwoord"] ?? "",
    ];
}

function valideerRegistratieInvoer(array $invoer): string
{
    if (
        $invoer["naam"] === "" ||
        $invoer["gebruikersnaam"] === "" ||
        $invoer["email"] === "" ||
        $invoer["wachtwoord"] === ""
    ) {
        return "Vul alle velden in.";
    }

    if (!filter_var($invoer["email"], FILTER_VALIDATE_EMAIL)) {
        return "Vul een geldig e-mailadres in.";
    }

    if (strlen($invoer["wachtwoord"]) < 8) {
        return "Het wachtwoord moet minimaal 8 tekens bevatten.";
    }

    return "";
}

function gebruikerBestaatAl(PDO $pdo, string $gebruikersnaam, string $email): bool
{
    $controle = $pdo->prepare(
        "SELECT id FROM gebruikers WHERE gebruikersnaam = ? OR email = ? LIMIT 1"
    );
    $controle->execute([$gebruikersnaam, $email]);

    return (bool) $controle->fetch();
}

function maakGebruikerAan(PDO $pdo, array $invoer, string $rol): void
{
    $hash = password_hash($invoer["wachtwoord"], PASSWORD_DEFAULT);
    $sql = "INSERT INTO gebruikers (naam, gebruikersnaam, email, password, role)
            VALUES (?, ?, ?, ?, ?)";

    $statement = $pdo->prepare($sql);
    $statement->execute([
        $invoer["naam"],
        $invoer["gebruikersnaam"],
        $invoer["email"],
        $hash,
        $rol,
    ]);
}

function verwerkRegistratie(PDO $pdo, array $postData, string $rol): array
{
    $invoer = leesRegistratieInvoer($postData);
    $fout = valideerRegistratieInvoer($invoer);

    if ($fout !== "") {
        return ["fout" => $fout, "gelukt" => ""];
    }

    try {
        if (gebruikerBestaatAl($pdo, $invoer["gebruikersnaam"], $invoer["email"])) {
            return [
                "fout" => "Deze gebruikersnaam of dit e-mailadres bestaat al.",
                "gelukt" => "",
            ];
        }

        maakGebruikerAan($pdo, $invoer, $rol);

        return [
            "fout" => "",
            "gelukt" => "Je bent succesvol geregistreerd!",
        ];
    } catch (PDOException $e) {
        error_log("Registratie mislukt: " . $e->getMessage());

        return [
            "fout" => "Er is een fout opgetreden bij het opslaan. Probeer het opnieuw.",
            "gelukt" => "",
        ];
    }
}