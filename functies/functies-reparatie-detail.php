<?php

declare(strict_types=1);

function vereisDetailToegang(array $session): string
{
    vereisIngelogdeGebruiker();

    $rol = (string) ($session["rol"] ?? "");
    if ($rol !== "coordinator" && $rol !== "monteur") {
        header("Location: index.php");
        exit;
    }

    return $rol;
}

function bepaalTerugKnop(string $rol): array
{
    return $rol === "coordinator"
        ? ["link" => "coordinator.php", "tekst" => "Terug naar dashboard"]
        : ["link" => "monteur.php", "tekst" => "Terug naar mijn reparaties"];
}

function laadReparatieDetailData(PDO $pdo, array $getData, string $rol, int $gebruikerId): array
{
    $terugKnop = bepaalTerugKnop($rol);
    $basis = [
        "reparatie" => null,
        "status_klasse" => "status-onbekend",
        "terug_link" => $terugKnop["link"],
        "terug_tekst" => $terugKnop["tekst"],
    ];

    $reparatieId = leesPositiefInt($getData, "id");
    if ($reparatieId === null) {
        return maakResultaat("Ongeldige reparatie.", "", $basis);
    }

    $monteurFilter = $rol === "monteur" ? $gebruikerId : null;

    return voerVeiligDatabaseActie(
        function () use ($pdo, $reparatieId, $monteurFilter, $terugKnop): array {
            $reparatie = haalReparatieMetMonteurOp($pdo, $reparatieId, $monteurFilter);
            if ($reparatie === null) {
                return maakResultaat("Reparatie niet gevonden of geen toegang.", "", [
                    "reparatie" => null,
                    "status_klasse" => "status-onbekend",
                    "terug_link" => $terugKnop["link"],
                    "terug_tekst" => $terugKnop["tekst"],
                ]);
            }

            return maakResultaat("", "", [
                "reparatie" => $reparatie,
                "status_klasse" => haalStatusKlasse($reparatie["status"] ?? ""),
                "terug_link" => $terugKnop["link"],
                "terug_tekst" => $terugKnop["tekst"],
            ]);
        },
        "Reparatiedetails laden mislukt",
        "Kon de reparatiedetails niet laden. Probeer het opnieuw.",
        $basis
    );
}