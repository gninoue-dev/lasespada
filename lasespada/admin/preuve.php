<?php
/* Ce code permet à l'administrateur de voir une preuve.
   On ne peut pas ouvrir le dossier uploads directement, du coup tout passe par ici. */
require_once "../includes/session.php";
require_once "../config/database.php";
requireAdmin();

$stmt = $pdo->prepare("SELECT nom_fichier, type_fichier FROM preuves WHERE id = ?");
$stmt->execute([(int) ($_GET["id"] ?? 0)]);
$p = $stmt->fetch();
$chemin = $p ? __DIR__ . "/../uploads/sinistres/" . basename($p["nom_fichier"]) : "";
if (!$p || !is_file($chemin)) {
    http_response_code(404);
    exit("Fichier introuvable.");
}
$types = ["jpg" => "image/jpeg", "jpeg" => "image/jpeg", "png" => "image/png", "pdf" => "application/pdf", "mp4" => "video/mp4", "mov" => "video/quicktime"];
header("Content-Type: " . ($types[$p["type_fichier"]] ?? "application/octet-stream"));
header("X-Content-Type-Options: nosniff");
header("Content-Length: " . filesize($chemin));
readfile($chemin);
