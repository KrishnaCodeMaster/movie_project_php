<?php
// Inclure la configuration
include 'config.php';

$movies = [];
$query = '';

// Si une recherche est effectuée
if(isset($_GET['query'])) { // verifie si le para 'query' existe dans l'URL
    $query = $_GET['query']; // stocke le terme de recherche de l'utili
    
    // Rechercher par titre ou réalisateur
    $stmt = $pdo->prepare("SELECT * FROM movies WHERE title LIKE ? OR director LIKE ?");
    $search_term = "%$query%"; // créer le terme de recherche pour dire qu'il peut y avoir 
    // n'importe quoi avant et apres
    $stmt->execute([$search_term, $search_term]); // rajpute 2 fois le terme de recherche car il y a 
    // 2 placeholders (?)
    $movies = $stmt->fetchAll(PDO::FETCH_ASSOC); // recupere tous les resultats, sous la forme d'un
    // tableau associatif
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche - Movie Store</title>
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
        <!-- Formulaire de recherche -->
        <div class="search-form">
            <h2>Rechercher un film</h2>
            <form method="GET"> <!--les données seront envoyé dans l'url, pas d'action car s'envoie 
                à lui meme-->
                <input type="text" name="query" value="<?php echo htmlspecialchars($query); ?>" placeholder="Titre ou réalisateur..." required>
                <!--le 'value=..' pré-remplit le champ de recherche avec le terme de echerche précédants, conserve
                le terme recherché, ici qui est enregistré dans la var $query-->
                <button type="submit">Rechercher</button>
            </form>
        </div>

        <?php if(!empty($query)): ?> <!--verifie que $query contient bien qq chose-->
            <h3>Résultats pour "<?php echo htmlspecialchars($query); ?>" (<?php echo count($movies); ?> film(s))</h3>
            <!--affiche le terme rechercher, compte le nb de film trouvé-->
            
            <?php if(count($movies) > 0): ?> <!--verifie si au moins un film à été trouver-->
                <div class="movies-grid">
                    <?php foreach($movies as $movie): ?> <!--parcourt chaque film-->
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
            <?php else: ?>
                <p style="background: #fff; padding: 20px; border-radius: 5px;">Aucun film trouvé.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>
