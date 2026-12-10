<?php

declare(strict_types=1);

function leesCoordinatorFilters(array $getData): array
{
    return [
        "wijk" => trim($getData["wijk"] ?? ""),
        "monteur_id" => trim($getData["monteur"] ?? ""),
    ];
}

function haalGefilterdeReparatiesOp(PDO $pdo, array $filters): array
{
    $sql = "SELECT
                reparaties.*,
                gebruikers.naam AS monteur_naam
            FROM reparaties
            LEFT JOIN gebruikers
                ON reparaties.monteur_id = gebruikers.id
            WHERE 1=1";

    $parameters = [];

    if ($filters["wijk"] !== "") {
        $sql .= " AND reparaties.wijk = ?";
        $parameters[] = $filters["wijk"];
    }

    if ($filters["monteur_id"] !== "") {
        $sql .= " AND reparaties.monteur_id = ?";
        $parameters[] = $filters["monteur_id"];
    }

    $sql .= " ORDER BY reparaties.reparatie_datum DESC";

    $statement = $pdo->prepare($sql);
    $statement->execute($parameters);

    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

function berekenReparatieStatistieken(array $reparaties): array
{
    $totaal = count($reparaties);
    $inWerkplaats = 0;
    $onderweg = 0;
    $gerepareerd = 0;

    foreach ($reparaties as $reparatie) {
        match ($reparatie["status"] ?? "") {
            "In Werkplaats" => $inWerkplaats++,
            "Onderweg" => $onderweg++,
            "Gerepareerd" => $gerepareerd++,
            default => null,
        };
    }

    $percentageAfgerond = $totaal > 0
        ? (int) round(($gerepareerd / $totaal) * 100)
        : 0;

    return [
        "totaal" => $totaal,
        "in_werkplaats" => $inWerkplaats,
        "onderweg" => $onderweg,
        "gerepareerd" => $gerepareerd,
        "percentage_afgerond" => $percentageAfgerond,
    ];
}

function laadCoordinatorDashboardData(PDO $pdo, array $getData): array
{
    $filters = leesCoordinatorFilters($getData);
    $fallback = [
        "filters" => $filters,
        "reparaties" => [],
        "statistieken" => berekenReparatieStatistieken([]),
        "wijken" => [],
        "monteurs" => [],
    ];

    return voerVeiligDatabaseActie(
        function () use ($pdo, $filters): array {
            $reparaties = haalGefilterdeReparatiesOp($pdo, $filters);

            return [
                "filters" => $filters,
                "reparaties" => $reparaties,
                "statistieken" => berekenReparatieStatistieken($reparaties),
                "wijken" => haalWijkenOp($pdo),
                "monteurs" => haalMonteursOp($pdo),
            ];
        },
        "Coordinator dashboard laden mislukt",
        "Kon de reparatiegegevens niet laden. Probeer het opnieuw.",
        $fallback
    );
}