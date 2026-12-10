<?php

declare(strict_types=1);

function laadVoltooideReparatiesData(PDO $pdo, int $monteurId): array
{
    return voerVeiligDatabaseActie(
        fn(): array => [
            "reparaties" => haalMonteurReparatiesOp($pdo, $monteurId, "Gerepareerd"),
        ],
        "Voltooide reparaties laden mislukt",
        "Kon de voltooide reparaties niet laden. Probeer het opnieuw.",
        ["reparaties" => []]
    );
}