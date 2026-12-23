<?php
// ══════════════════════════════════════════════════════
//  includes/session.php — Vérification session
// ══════════════════════════════════════════════════════

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(["httponly" => true, "samesite" => "Lax", "secure" => !empty($_SERVER["HTTPS"])]);
    session_start();
}

// Vérifie si l'utilisateur est connecté
function isConnected(): bool
{
    return isset($_SESSION["user_id"]);
}

// Vérifie si l'utilisateur est admin (agent ou super_admin)
function isAdmin(): bool
{
    return isset($_SESSION["role"]) &&
        in_array($_SESSION["role"], ["agent", "super_admin", "admin"]);
}

// Redirige si non connecté
function requireLogin(): void
{
    if (!isConnected()) {
        header("Location: ../public/connexion.php");
        exit;
    }
}

// Redirige si non admin
function requireAdmin(): void
{
    if (!isAdmin()) {
        header("Location: ../public/connexion.php");
        exit;
    }
}

// Réservé aux assurés : l'identifiant d'un admin n'est pas celui d'un assuré
function requireUser(): void
{
    requireLogin();
    if (isAdmin()) {
        header("Location: ../admin/dashbord.php");
        exit;
    }
}

// Jeton contre les formulaires envoyés depuis un autre site (CSRF)
function csrfJeton(): string
{
    return $_SESSION["csrf"] ??= bin2hex(random_bytes(32));
}

function csrfChamp(): string
{
    return '<input type="hidden" name="csrf" value="' . csrfJeton() . '">';
}

function csrfVerifier(): void
{
    $recu = $_POST["csrf"] ?? "";
    if (!is_string($recu) || !hash_equals(csrfJeton(), $recu)) {
        http_response_code(403);
        exit("Session expirée. Revenez en arrière et rechargez la page.");
    }
}
