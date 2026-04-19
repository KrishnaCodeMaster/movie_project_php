<?php
// Inclure la configuration
include 'config.php';

$message = '';

// Si le formulaire est soumis
if($_SERVER['REQUEST_METHOD'] == 'POST') { // '$_SERVER['REQUEST_METHOD']' est une var qui contient
// la méthode HTTP utilise pour acceder à la page, normalement $_SERVER['REQUEST_METHOD'] = 'GET'
// car on accede à la page soit en tapant l'url ou en cliquant sur un lien, mais c'est = à 'POST'
// quand un formulaire avec 'method="POST"' est soumis
    $username = $_POST['username']; // recupere le username
    $password = $_POST['password']; // pareil avec le mdp
    
    // Rechercher l'utilisateur dans la base de données
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC); // 'fetch()' -> recupere une seule ligne
    
    // Vérifier si l'utilisateur existe et si le mot de passe est correct
    if($user && password_verify($password, $user['password'])) {
        // verifie si l'utilisateur existe dans la bdd et si le mdp correspond bien avec celle 
        // dans la bdd
        // Connexion réussie, créer la session
        $_SESSION['user_id'] = $user['id']; // stocke les infos de l'utili dans la session
        $_SESSION['username'] = $user['username'];
        
        // Rediriger vers l'accueil
        header('Location: index.php');
        exit;
    } else {
        // affiche le message d'ereur si pas reussi a se connecter
        $message = '<div class="message error">Nom d\'utilisateur ou mot de passe incorrect.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Movie Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Movie Store</h1>
            <nav>
                <a href="index.php">Accueil</a>
                <a href="register.php">Inscription</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="form-container">
            <h2>Connexion</h2>
            <?php echo $message; ?> <!--si jamais il y a un pb de connexion ,l'affiche ici-->
            <form method="POST"> <!--les donnée du formulaire sont envoyé, pas d''action' car on reste sur la 
                mm page--> 
                <input type="text" name="username" placeholder="Nom d'utilisateur" required>
                <!--'type="text"' -> l'utili peut taper n importe texte, 'name=..' c'est le nom 
                du paramètre accessible via '$_POST['username']-->
                <input type="password" name="password" placeholder="Mot de passe" required>
                <!--ici le 'type=..' c'est pour quand l'utili saisi texte -> masque, de mm le 'name=..'
                c'est le nom du param accessible via '$_POST['password']-->
                <button type="submit">Se connecter</button>
                <!--bouton pour envoyé les données en POST , lorsque on clique, validation HTML, si c'est
                bon envoie en POST, la page se recharge avec les données $_POST-->
            </form>
            <p style="text-align: center; margin-top: 15px;">
                Pas encore inscrit ? <a href="register.php">S'inscrire</a> <!-- redirige ves register si pas inscrit-->
            </p>
        </div>
    </div>
</body>
</html>
