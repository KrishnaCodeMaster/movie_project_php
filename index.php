<?php
// Inclure la configuration
include 'config.php';

// Récupérer les derniers films ajoutés
$stmt = $pdo->query("SELECT * FROM movies ORDER BY created_at DESC LIMIT 6"); // recupere les 6 derniers films
$recent_movies = $stmt->fetchAll(PDO::FETCH_ASSOC); // on a les 6 derniers films
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Store - Accueil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header avec navigation -->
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
        <!-- Texte de présentation -->
        <div style="background: white; padding: 20px; margin: 20px 0; border-radius: 5px;">
            <h2>Bienvenue sur Movie Store</h2>
            <p>Découvrez notre collection de films d'action et de drama. Achetez vos films préférés en ligne et profitez d'une expérience unique.</p>
            <p>Parcourez nos catégories, utilisez notre moteur de recherche pour trouver vos films favoris par titre ou réalisateur.</p>
        </div>

        <!-- Formulaire de recherche -->
        <div class="search-form">
            <h3>Rechercher un film</h3>
            <form action="search.php" method="GET"> <!--pour chercher un film-->
                <!--le 'action=..' c'est la page vers laquelle les données du formulaire sont envoyés,
                la 'methode="GET"', c'est la méthode d'envoi des données, l'envoie dans l'url-->
                <input type="text" name="query" placeholder="Titre ou réalisateur..." required>
                <!--le 'name="query"' c'est le nom du parametre dans l'url, recuperer plus tard avec 
                '$_GET['quer']'-->
                <button type="submit">Rechercher</button>
            </form>
        </div>

        <!-- Derniers films ajoutés -->
        <h2>Derniers films ajoutés</h2>
        <div class="movies-grid">
            <?php foreach($recent_movies as $movie): ?>
                <div class="movie-card">
                    <img src="images/<?php echo htmlspecialchars($movie['image']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>" onerror="this.src='images/default.jpg'">
                    <h3><?php echo htmlspecialchars($movie['title']); ?></h3>
                    <p>Réalisateur: <?php echo htmlspecialchars($movie['director']); ?></p>
                    <p class="price"><?php echo number_format($movie['price'], 2); ?> €</p>
                    <a href="details.php?id=<?php echo $movie['id']; ?>" style="text-decoration: none;">
                        <button type="button">Voir détails</button>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
