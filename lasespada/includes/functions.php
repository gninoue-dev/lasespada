<?php
// Les petites fonctions qu'on réutilise sur plusieurs pages

// l'étiquette de couleur du statut
function badgeStatut(string $statut): string {
    return match($statut) {
        'validé'      => '<span style="color:#16a34a;font-weight:bold">Validé</span>',
        'rejeté'      => '<span style="color:#dc2626;font-weight:bold">Refusé</span>',
        'en_attente'  => '<span style="color:#d97706;font-weight:bold">En attente</span>',
        default       => '<span>' . htmlspecialchars($statut) . '</span>'
    };
}

// l'étiquette de couleur du niveau de fraude
function badgeNiveau(string $niveau): string {
    return match($niveau) {
        'normal'          => '<span style="color:#16a34a">Normal</span>',
        'douteux'         => '<span style="color:#d97706">Douteux</span>',
        'frauduleux'      => '<span style="color:#dc2626;font-weight:bold">Frauduleux</span>',
        'fraude probable' => '<span style="color:#dc2626;font-weight:bold">Fraude probable</span>',
        default           => '<span>' . htmlspecialchars($niveau) . '</span>'
    };
}

// écrit un montant avec des espaces pour qu'on le lise bien
function formatMontant(float $montant): string {
    return number_format($montant, 0, ',', ' ') . ' FCFA';
}

// nettoie ce que la personne a tapé avant de l'afficher
function clean(string $val): string {
    return htmlspecialchars(trim($val));
}

// l'adresse IP de la personne. On n'utilise pas X-Forwarded-For, parce que n'importe qui peut l'inventer
function getIP(): string {
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}
