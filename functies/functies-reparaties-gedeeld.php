<?php

declare(strict_types=1);

function haalStatusKlasse(string $status): string
{
    return match ($status) {
        "In Werkplaats" => "status-werkplaats",
        "Onderweg" => "status-onderweg",
        "Gerepareerd" => "status-gerepareerd",
        default => "status-onbekend",
    };
}

function haalMonteursOp(PDO $pdo): array
{
    $sql = "SELECT id, naam
            FROM gebruikers
            WHERE role = ?
            ORDER BY naam";

    $statement = $pdo->prepare($sql);
    $statement->execute(["monteur"]);

    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

function haalWijkenOp(PDO $pdo): array
{
    $sql = "SELECT DISTINCT wijk
            FROM reparaties
            WHERE wijk IS NOT NULL AND wijk <> ''
            ORDER BY wijk";

    return $pdo->query($sql)->fetchAll(PDO::FETCH_COLUMN);
}

function reparatieBestaat(PDO $pdo, int $reparatieId): bool
{
    $sql = "SELECT id
            FROM reparaties
            WHERE id = ?
            LIMIT 1";

    $statement = $pdo->prepare($sql);
    $statement->execute([$reparatieId]);

    return (bool) $statement->fetch(PDO::FETCH_ASSOC);
}

function haalReparatieMetMonteurOp(PDO $pdo, int $reparatieId, ?int $monteurId = null): ?array
{
    $sql = "SELECT reparaties.*, gebruikers.naam AS monteur_naam
            FROM reparaties
            LEFT JOIN gebruikers
                ON reparaties.monteur_id = gebruikers.id
            WHERE reparaties.id = ?";

    $parameters = [$reparatieId];

    if ($monteurId !== null) {
        $sql .= " AND reparaties.monteur_id = ?";
        $parameters[] = $monteurId;
    }

    $sql .= " LIMIT 1";

    $statement = $pdo->prepare($sql);
    $statement->execute($parameters);
    $reparatie = $statement->fetch(PDO::FETCH_ASSOC);

    return $reparatie ?: null;
}