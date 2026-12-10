<?php

declare(strict_types=1);

function leesToewijzingInvoer(array $postData): array
{
    return [
        "reparatie_id" => leesPositiefInt($postData, "reparatie_id"),
        "monteur_id" => leesPositiefInt($postData, "monteur_id"),
    ];
}

function monteurBestaat(PDO $pdo, int $monteurId): bool
{
    $sql = "SELECT id
            FROM gebruikers
            WHERE id = ? AND role = ?
            LIMIT 1";

    $statement = $pdo->prepare($sql);
    $statement->execute([$monteurId, "monteur"]);

    return (bool) $statement->fetch(PDO::FETCH_ASSOC);
}

function wijsMonteurToe(PDO $pdo, int $reparatieId, int $monteurId): void
{
    $sql = "UPDATE reparaties
            SET monteur_id = ?
            WHERE id = ?";

    $statement = $pdo->prepare($sql);
    $statement->execute([$monteurId, $reparatieId]);
}

function haalReparatiesVoorToewijzingOp(PDO $pdo): array
{
    $sql = "SELECT id, adres, wijk, status
            FROM reparaties
            ORDER BY reparatie_datum DESC";

    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

function verwerkMonteurToewijzing(PDO $pdo, array $postData): array
{
    $invoer = leesToewijzingInvoer($postData);

    if ($invoer["reparatie_id"] === null || $invoer["monteur_id"] === null) {
        return maakResultaat("Selecteer een geldige reparatie en monteur.");
    }

    return voerVeiligDatabaseActie(
        function () use ($pdo, $invoer): array {
            if (
                !monteurBestaat($pdo, $invoer["monteur_id"]) ||
                !reparatieBestaat($pdo, $invoer["reparatie_id"])
            ) {
                return maakResultaat("De gekozen reparatie of monteur bestaat niet.");
            }

            wijsMonteurToe($pdo, $invoer["reparatie_id"], $invoer["monteur_id"]);

            return maakResultaat("", "De monteur is toegewezen aan de reparatie.");
        },
        "Monteur toewijzen mislukt",
        "Er is een fout opgetreden bij het toewijzen. Probeer het opnieuw."
    );
}

function laadToewijzingPaginaData(PDO $pdo, array $postData, string $methode): array
{
    $fout = "";
    $melding = "";

    if ($methode === "POST") {
        $actie = verwerkMonteurToewijzing($pdo, $postData);
        $fout = $actie["fout"];
        $melding = $actie["melding"];
    }

    $data = voerVeiligDatabaseActie(
        fn(): array => [
            "monteurs" => haalMonteursOp($pdo),
            "reparaties" => haalReparatiesVoorToewijzingOp($pdo),
        ],
        "Gegevens voor monteur toewijzen laden mislukt",
        "Kon de reparaties of monteurs niet laden. Probeer het opnieuw.",
        ["monteurs" => [], "reparaties" => []]
    );

    return array_merge($data, [
        "fout" => $fout !== "" ? $fout : $data["fout"],
        "melding" => $melding,
    ]);
}