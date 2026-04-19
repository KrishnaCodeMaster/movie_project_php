<?php
// Démarrer la session ou reprend la session existante, obligatoire
session_start();

// Détruire toutes les variables de session
session_unset(); // vide tous les var des sessions
session_destroy();

// Rediriger vers l'accueil
header('Location: index.php');
exit;
?>
