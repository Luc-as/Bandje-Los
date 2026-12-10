<?php

declare(strict_types=1);

function vereisIngelogdeGebruiker(): void
{
    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }
}

function vereisIngelogdeRol(string $verplichteRol): void
{
    vereisIngelogdeGebruiker();

    $huidigeRol = (string) ($_SESSION["rol"] ?? "");
    if ($huidigeRol !== $verplichteRol) {
        header("Location: index.php");
        exit;
    }
}

function leesPositiefInt(array $bron, string $sleutel): ?int
{
    $waarde = filter_var($bron[$sleutel] ?? "", FILTER_VALIDATE_INT);

    return ($waarde !== false && $waarde > 0) ? $waarde : null;
}

function maakResultaat(string $fout = "", string $melding = "", array $extra = []): array
{
    return array_merge([
        "fout" => $fout,
        "melding" => $melding,
    ], $extra);
}

function voerVeiligDatabaseActie(callable $actie, string $logBericht, string $gebruikersFout, array $fallbackExtra = []): array
{
    try {
        $extra = $actie();

        return maakResultaat("", "", is_array($extra) ? $extra : []);
    } catch (PDOException $e) {
        error_log($logBericht . ": " . $e->getMessage());

        return maakResultaat($gebruikersFout, "", $fallbackExtra);
    }
}