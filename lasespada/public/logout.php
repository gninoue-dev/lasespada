<?php
// Ce code permet de se déconnecter
session_start();

// on vide la session
session_unset();

// puis on la supprime sur le serveur
session_destroy();

header('Location: connexion.php');
exit;