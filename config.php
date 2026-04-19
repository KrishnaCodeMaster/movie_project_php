<?php
// Fichier de configuration de la base de données

// Informations de connexion
$host = 'localhost';
$dbname = 'movie_db';
$username = 'root';
$password = '';

// Connexion à la base de données
try {
    $pdo = new PDO("mysql:host=$host;port=3306;dbname=$dbname", $username, $password); // Ma base est dans le port 3308
    // Configuration pour afficher les erreurs
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // affiche des warnings PHP et lance des exceptions
} catch(PDOException $e) { // $e = objet qui contient les details de l'erreurs
    die("Erreur de connexion : " . $e->getMessage());
}

// Démarrer la session seulement si elle n'est pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start(); // demarre une session et permet d'utiliser $_SESSION, persiste d'un page à l'autre
}
?>
