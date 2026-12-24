<?php
// Ce code permet de savoir qui est connecté et ce qu'il a le droit de voir

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(["httponly" => true, "samesite" => "Lax", "secure" => !empty($_SERVER["HTTPS"])]);
    session_start();
}

function isConnected(): bool
{
    return isset($_SESSION["user_id"]);
}

// un agent ou un super_admin
function isAdmin(): bool
{
    return isset($_SESSION["role"]) &&
        in_array($_SESSION["role"], ["agent", "super_admin", "admin"]);
}

// pas connecté : retour à la page de connexion
function requireLogin(): void
{
    if (!isConnected()) {
        header("Location: ../public/connexion.php");
        exit;
    }
}

// pas administrateur : il n'entre pas
function requireAdmin(): void
{
    if (!isAdmin()) {
        header("Location: ../public/connexion.php");
        exit;
    }
}

// réservé aux assurés, car l'identifiant d'un admin ne correspond à aucun assuré
function requireUser(): void
{
    requireLogin();
    if (isAdmin()) {
        header("Location: ../admin/dashbord.php");
        exit;
    }
}

// ce jeton empêche un autre site d'envoyer nos formulaires à la place de la personne (CSRF)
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
