<?php

declare(strict_types=1);

function markeerReparatieAlsGerepareerd(PDO $pdo, int $reparatieId, int $monteurId): bool
{
    $sql = "UPDATE reparaties
            SET status = ?
            WHERE id = ? AND monteur_id = ? AND status <> ?";

    $statement = $pdo->prepare($sql);
    $statement->execute([
        "Gerepareerd",
        $reparatieId,
        $monteurId,
        "Gerepareerd",
    ]);

    return $statement->rowCount() > 0;
}

function haalMonteurReparatiesOp(PDO $pdo, int $monteurId, ?string $statusFilter = null): array
{
    $sql = "SELECT *
            FROM reparaties
            WHERE monteur_id = ?";

    $parameters = [$monteurId];

    if ($statusFilter !== null) {
        $sql .= " AND status = ?";
        $parameters[] = $statusFilter;
    }

    $sql .= " ORDER BY reparatie_datum DESC";

    $statement = $pdo->prepare($sql);
    $statement->execute($parameters);

    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

function verwerkReparatieStatusUpdate(PDO $pdo, array $postData, int $monteurId): array
{
    $reparatieId = leesPositiefInt($postData, "reparatie_id");

    if ($reparatieId === null) {
        return maakResultaat("Ongeldige reparatie.");
    }

    return voerVeiligDatabaseActie(
        function () use ($pdo, $reparatieId, $monteurId): array {
            if (markeerReparatieAlsGerepareerd($pdo, $reparatieId, $monteurId)) {
                return maakResultaat("", "De reparatie is als gerepareerd gemarkeerd.");
            }

            return maakResultaat(
                "De reparatie is niet bijgewerkt (niet gevonden, niet van jou of al gerepareerd)."
            );
        },
        "Reparatie status bijwerken mislukt",
        "Er is een fout opgetreden bij het bijwerken. Probeer het opnieuw."
    );
}

function laadMonteurDashboardData(PDO $pdo, array $postData, string $methode, int $monteurId): array
{
    $fout = "";
    $melding = "";

    if ($methode === "POST") {
        $actie = verwerkReparatieStatusUpdate($pdo, $postData, $monteurId);
        $fout = $actie["fout"];
        $melding = $actie["melding"];
    }

    $data = voerVeiligDatabaseActie(
        fn(): array => [
            "reparaties" => haalMonteurReparatiesOp($pdo, $monteurId),
        ],
        "Monteur reparaties laden mislukt",
        "Kon je reparaties niet laden. Probeer het opnieuw.",
        ["reparaties" => []]
    );

    return array_merge($data, [
        "fout" => $fout !== "" ? $fout : $data["fout"],
        "melding" => $melding,
    ]);
}