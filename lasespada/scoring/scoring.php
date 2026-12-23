<?php
// ══════════════════════════════════════════════════════
//  scoring/scoring.php — Score de fraude d'un sinistre
//  Appelé par declarer.php
// ══════════════════════════════════════════════════════

function evaluerSinistre(array $d): array
{
    $raisons = [];
    $ajouter = function (int $points, string $raison) use (&$raisons) {
        $raisons[] = "$raison (+$points)";
        return $points;
    };
    $score = 0;

    if ($d["montant"] > 5000000)
        $score += $ajouter(30, "Montant supérieur à 5 000 000 FCFA");
    elseif ($d["montant"] > 2000000)
        $score += $ajouter(15, "Montant supérieur à 2 000 000 FCFA");

    if ((strtotime($d["date_declaration"]) - strtotime($d["date_sinistre"])) / 86400 < 1)
        $score += $ajouter(20, "Déclaré le jour même");
    if (!$d["rapport_police"])
        $score += $ajouter(10, "Pas de rapport de police");
    if (!$d["temoins"])
        $score += $ajouter(10, "Pas de témoin");
    if ($d["ip_partagee"])
        $score += $ajouter(25, "Même adresse IP qu'un autre assuré");

    if ($d["nb_sinistres"] >= 3)
        $score += $ajouter(30, "Au moins 3 sinistres déjà déclarés");
    elseif ($d["nb_sinistres"] >= 1)
        $score += $ajouter(15, "Sinistre déjà déclaré auparavant");

    // Date de prise de vue de la photo, si l'appareil l'a enregistrée
    if ($d["date_photo"] && abs(strtotime(substr($d["date_photo"], 0, 10)) - strtotime($d["date_sinistre"])) > 86400)
        $score += $ajouter(15, "Photo prise à une autre date que le sinistre");

    $score = min(100, $score);
    $statut = $score >= 70 ? "frauduleux" : ($score >= 40 ? "douteux" : "normal");
    return ["score" => $score, "statut" => $statut, "raisons" => $raisons];
}

// Date de prise de vue d'une photo JPEG, ou null
function datePhoto(string $chemin, string $type): ?string
{
    if (!in_array($type, ["jpg", "jpeg"], true) || !function_exists("exif_read_data"))
        return null;
    $exif = @exif_read_data($chemin);
    $date = DateTime::createFromFormat("Y:m:d H:i:s", $exif["DateTimeOriginal"] ?? "");
    return $date ? $date->format("Y-m-d H:i:s") : null;
}
