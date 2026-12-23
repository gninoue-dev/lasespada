<?php
// ══════════════════════════════════════════════════════
//  config/database.php — Connexion PDO
//  Réglable avec LASESPADA_DB_HOST, _NAME, _USER et _PASS
// ══════════════════════════════════════════════════════

try {
    $pdo = new PDO(
        "mysql:host=" . (getenv("LASESPADA_DB_HOST") ?: "localhost") . ";dbname=" . (getenv("LASESPADA_DB_NAME") ?: "fraude_assurance") . ";charset=utf8mb4",
        getenv("LASESPADA_DB_USER") ?: "root",
        getenv("LASESPADA_DB_PASS") ?: "",
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    error_log("Lasespada, connexion : " . $e->getMessage());
    http_response_code(503);
    exit("La base de données est inaccessible. Vérifiez config/database.php et l'import de fraude.sql.");
}
