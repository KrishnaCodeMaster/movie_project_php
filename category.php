<?php
// Inclure la configuration
include 'config.php';

// Récupérer la catégorie depuis l'URL
$category = isset($_GET['cat']) ? $_GET['cat'] : 'action'; // operateur ternaire, regarde si y a un 'cat' dans l'url
// et si y en a prend sa valeur, sinon prend la valeur 'action'

// Récupérer les films de cette catégorie
$stmt = $pdo->prepare("SELECT * FROM movies WHERE category = ? LIMIT 10"); // recupere depuis la bdd
$stmt->execute([$category]);
$movies = $stmt->fetchAll(PDO::FETCH_ASSOC); // on a tous les films dans la variable
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catégorie <?php echo ucfirst(htmlspecialchars($category)); ?> - Movie Store</title>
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
        <h2>Films <?php echo ucfirst(htmlspecialchars($category)); ?></h2> <!--rajoute la categorie de film qu affiche-->
        
        <div class="movies-grid">
            <?php foreach($movies as $movie): ?> <!--parcourt chaque film-->
                <div class="movie-card">
                    <img src="images/<?php echo htmlspecialchars($movie['image']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>" onerror="this.src='images/default.jpg'">
                    <h3><?php echo htmlspecialchars($movie['title']); ?></h3>
                    <p>Réalisateur: <?php echo htmlspecialchars($movie['director']); ?></p>
                    <p class="price"><?php echo number_format($movie['price'], 2); ?> €</p>
                    <a href="details.php?id=<?php echo $movie['id']; ?>" style="text-decoration: none;">
                        <!--rajoute le id du film pour avoir info sur le film que utili va cliquer dessus-->
                        <button type="button">Voir détails</button>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
