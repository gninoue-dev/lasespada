# Lasespada

Détection de fraude à l'assurance, en PHP et MySQL. Projet d'équipe réalisé en 2 jours, 2e place à un hackathon universitaire.

L'assuré déclare un sinistre avec ses preuves. Un score de 0 à 100 est calculé (montant, délai, témoins, rapport de police, adresse IP partagée, sinistres répétés, date de la photo) et ses raisons sont montrées à l'administrateur, qui valide ou refuse le dossier et traite les alertes.

## Installation

1. Copier le dossier dans `htdocs` (XAMPP) ou `/var/www/html`.
2. Importer `fraude.sql`, qui crée la base `fraude_assurance`. Une ancienne base doit être recréée : le schéma a changé.
3. Ouvrir `public/connexion.php`.

Comptes de démonstration, à supprimer avant une vraie mise en ligne : `admin@fraude.ci` / `admin123` et `mamadou@test.ci` / `test1234`.

Le dossier `uploads` est protégé par un `.htaccess` (Apache). Avec un autre serveur, bloquez-le aussi.

## Test

`python3 tests/parcours.py http://localhost/lasespada/` sur une base fraîchement importée.

## Équipe

Projet réalisé par [gninoue-dev](https://github.com/gninoue-dev), [junior-sidibe](https://github.com/junior-sidibe) et [ivangrah](https://github.com/ivangrah).
