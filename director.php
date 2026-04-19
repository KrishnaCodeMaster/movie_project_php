<?php
// Inclure la configuration
include 'config.php';

// Récupérer le nom du réalisateur
$director = isset($_GET['name']) ? $_GET['name'] : ''; // recupere depuis l'URL,si y a rien laisse vide

// Récupérer tous les films de ce réalisateur
$stmt = $pdo->prepare("SELECT * FROM movies WHERE director = ?");
$stmt->execute([$director]);
$movies = $stmt->fetchAll(PDO::FETCH_ASSOC); // on a tous les films de realisateur
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Films de <?php echo htmlspecialchars($director); ?> - Movie Store</title>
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
                <?php if(isset($_SESSION['user_id'])): ?>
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
        <h2>Films de <?php echo htmlspecialchars($director); ?></h2> <!--affiche le nom du realisateur-->
        
        <?php if(count($movies) > 0): ?>
            <div class="movies-grid">
                <?php foreach($movies as $movie): ?> <!--parcourt chaqun des films-->
                    <div class="movie-card">
                        <img src="images/<?php echo htmlspecialchars($movie['image']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>" onerror="this.src='images/default.jpg'">
                        <h3><?php echo htmlspecialchars($movie['title']); ?></h3>
                        <p class="price"><?php echo number_format($movie['price'], 2); ?> €</p>
                        <a href="details.php?id=<?php echo $movie['id']; ?>" style="text-decoration: none;">
                            <!--redirige vers le details de ce film-->
                            <button type="button">Voir détails</button> 
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="background: #fff; padding: 20px; border-radius: 5px;">Aucun film trouvé pour ce réalisateur.</p>
        <?php endif; ?>
    </div>
</body>
</html>
