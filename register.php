<?php
// Inclure la configuration
include 'config.php';

$message = '';

// Si le formulaire est soumis
if($_SERVER['REQUEST_METHOD'] == 'POST') { // si la page à été rechargé avec un 'method='POST''
    $username = $_POST['username']; // recupere les infos saisi par l'utili
    $password = $_POST['password'];
    
    // Vérifier que les champs ne sont pas vides
    if(!empty($username) && !empty($password)) { // il faut s'assurer côté serveur (?)
        // Hasher le mot de passe pour la sécurité
        $hashed_password = password_hash($password, PASSWORD_DEFAULT); // créer un hash sécurisé
        
        // Insérer l'utilisateur dans la base de données
        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->execute([$username, $hashed_password]);
            
            $message = '<div class="message success">Inscription réussie ! Vous pouvez maintenant vous connecter.</div>';
        } catch(PDOException $e) {
            // Si le nom d'utilisateur existe déjà
            $message = '<div class="message error">Ce nom d\'utilisateur existe déjà.</div>';
        }
    } else {
        $message = '<div class="message error">Veuillez remplir tous les champs.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Movie Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Movie Store</h1>
            <nav>
                <a href="index.php">Accueil</a>
                <a href="login.php">Connexion</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="form-container">
            <h2>Inscription</h2>
            <?php echo $message; ?> <!--affiche ici le message si il a eu une erreur ou succees-->
            <form method="POST">
                <!--meme principe utiliser que dans le login.php-->
                <input type="text" name="username" placeholder="Nom d'utilisateur" required>
                <input type="password" name="password" placeholder="Mot de passe" required>
                <button type="submit">S'inscrire</button>
            </form>
            <p style="text-align: center; margin-top: 15px;">
                Déjà inscrit ? <a href="login.php">Se connecter</a>
            </p>
        </div>
    </div>
</body>
</html>
