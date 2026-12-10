<?php

declare(strict_types=1);

function leesNieuweReparatieInvoer(array $postData): array
{
    return [
        "adres" => trim($postData["adres"] ?? ""),
        "wijk" => trim($postData["wijk"] ?? ""),
        "beschrijving_reparatie" => trim($postData["beschrijving_reparatie"] ?? ""),
        "bewoner_notities" => trim($postData["bewoner_notities"] ?? ""),
        "reparatie_datum" => trim($postData["reparatie_datum"] ?? ""),
    ];
}

function valideerNieuweReparatieInvoer(array $invoer): string
{
    if (
        $invoer["adres"] === "" ||
        $invoer["wijk"] === "" ||
        $invoer["beschrijving_reparatie"] === "" ||
        $invoer["reparatie_datum"] === ""
    ) {
        return "Vul alle verplichte velden in.";
    }

    return "";
}

function slaNieuweReparatieOp(PDO $pdo, array $invoer): void
{
    $sql = "INSERT INTO reparaties
            (adres, wijk, beschrijving_reparatie, bewoner_notities,
             status, monteur_id, reparatie_datum)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $statement = $pdo->prepare($sql);
    $statement->execute([
        $invoer["adres"],
        $invoer["wijk"],
        $invoer["beschrijving_reparatie"],
        $invoer["bewoner_notities"],
        "In Werkplaats",
        null,
        $invoer["reparatie_datum"],
    ]);
}

function verwerkNieuweReparatie(PDO $pdo, array $postData): array
{
    $invoer = leesNieuweReparatieInvoer($postData);
    $fout = valideerNieuweReparatieInvoer($invoer);

    if ($fout !== "") {
        return maakResultaat($fout);
    }

    return voerVeiligDatabaseActie(
        function () use ($pdo, $invoer): array {
            slaNieuweReparatieOp($pdo, $invoer);

            return maakResultaat("", "De nieuwe reparatiemelding is opgeslagen.");
        },
        "Nieuwe reparatie opslaan mislukt",
        "Er is een fout opgetreden bij het opslaan. Probeer het opnieuw."
    );
}