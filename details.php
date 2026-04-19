<?php
// Inclure la configuration
include 'config.php';

$message = '';

// Récupérer l'ID du film
$movie_id = isset($_GET['id']) ? (int)$_GET['id'] : 0; // recupere la valeur de id dans l'url et si elle n'existe pas met 0

// Récupérer les informations du film
$stmt = $pdo->prepare("SELECT * FROM movies WHERE id = ?"); // va chercher dans la bdd
$stmt->execute([$movie_id]);
$movie = $stmt->fetch(PDO::FETCH_ASSOC); // on a recuperer les infos du film

// Si le film n'existe pas, rediriger
if(!$movie) {
    header('Location: index.php');
    exit;
}

// Ajouter au panier
if(isset($_POST['add_to_cart'])) { // regarde si $_POST nommer 'add_to_chart' à été cliqué (sur le bouton dedié)
    // Vérifier si l'utilisateur est connecté
    if(!isset($_SESSION['user_id'])) {
        header('Location: login.php'); // le redirige vers login.php
        exit;
    }
    
    // Initialiser le panier s'il n'existe pas
    if(!isset($_SESSION['cart'])) { // au cas où
        $_SESSION['cart'] = [];
    }
    
    // Ajouter le film au panier
    $_SESSION['cart'][$movie_id] = [ // ici on ajoute le tableau 'chart' à $_SESSION avec id_movie
        'id' => $movie['id'],
        'title' => $movie['title'],
        'price' => $movie['price'],
        'image' => $movie['image']
    ];
    
    $message = '<div class="message success">Film ajouté au panier !</div>';
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($movie['title']); ?> - Movie Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Movie Store</h1>
            <nav>
                <a href="index.php">Accueil</a>
                <a href="category.php?cat=action">Action</a>
                <a href="category.php?cat=drama">Drama</a>
                <a href="search.php">Recherche</a>
                <?php if(isset($_SESSION['user_id'])): ?> <!--si l'utilisateur est connecter-->
                    <a href="cart.php">Panier</a>
                    <a href="logout.php">Déconnexion</a>
                <?php else: ?>
                    <a href="login.php">Connexion</a>
                    <a href="register.php">Inscription</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <div class="container">
        <?php echo $message; ?> <!--affiche le message de reussite d'ajout dans le panier-->
        
        <div class="movie-details">
            <img src="images/<?php echo htmlspecialchars($movie['image']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>" onerror="this.src='images/default.jpg'">
            
            <div class="movie-info">
                <h2><?php echo htmlspecialchars($movie['title']); ?></h2>
                
                <p><strong>Réalisateur:</strong> <!--affiche en gras-->
                    <a href="director.php?name=<?php echo urlencode($movie['director']); ?>">
                        <!--encode le nom pour l'url-->
                        <?php echo htmlspecialchars($movie['director']); ?>
                    </a>
                </p>
                
                <p><strong>Acteurs:</strong> <?php echo htmlspecialchars($movie['actors']); ?></p>
                
                <p><strong>Catégorie:</strong> <?php echo ucfirst(htmlspecialchars($movie['category'])); ?></p>
                
                <p><strong>Description:</strong> <?php echo htmlspecialchars($movie['description']); ?></p>
                
                <p class="price" style="font-size: 1.5em; margin: 20px 0;">
                    Prix: <?php echo number_format($movie['price'], 2); ?> €
                </p>
                
                <form method="POST">
                    <button type="submit" name="add_to_cart" style="padding: 15px 30px; font-size: 1.1em;">
                        Ajouter au panier
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
