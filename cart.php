<?php
// Inclure la configuration
include 'config.php'; // On a acces au $_SESSION

// Vérifier si l'utilisateur est connecté, si ce n'est pas le cas, il redirige vers la page de connexion
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$message = '';

// Supprimer un article du panier, car on est dans cart.php
if(isset($_GET['delete'])) { // si l'url contient la partie 'delete'
    $movie_id = (int)$_GET['delete']; // recupere l'info sur l'id du film apres '?delete=' qui est dans l'url
    unset($_SESSION['cart'][$movie_id]); // retire le film
    $message = '<div class="message success">Film supprimé du panier.</div>';
}

// Vider le panier
if(isset($_GET['empty'])) {
    $_SESSION['cart'] = []; // vide complétement le tableau 'char'de $_SESSION
    $message = '<div class="message success">Panier vidé.</div>';
}

// Valider la commande
if(isset($_POST['checkout'])) { // si qq chose du nom de 'checkout' à été cliqué (le bouton valider la commande)
    if(!empty($_SESSION['cart'])) {
        // Calculer le total
        $total = 0;
        foreach($_SESSION['cart'] as $item) {
            $total += $item['price'];
        }
        
        // Insérer la commande dans la base de données
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total) VALUES (?, ?)"); // objet de connexion à bdd
        // les '?' seront remplace par les vrai valeurs plus tard
        $stmt->execute([$_SESSION['user_id'], $total]); // execute la requete preparer
        // un tableau qui remplace les '?'
        $order_id = $pdo->lastInsertId(); // recupere auto de l'id generer par bdd
        
        // Insérer les détails de la commande
        foreach($_SESSION['cart'] as $item) { // parcourt chaque elements du panier
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, movie_id, price) VALUES (?, ?, ?)"); 
            // prepare pour inserer dans bdd
            $stmt->execute([$order_id, $item['id'], $item['price']]);
            // insere dans la table'oreder_items' qui contient les infos sur la commande (les films)
        }
        
        // Vider le panier
        $_SESSION['cart'] = []; // vide le panier apres
        
        $message = '<div class="message success">Commande validée avec succès !</div>';
    }
}

// Initialiser le panier s'il n'existe pas
if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = []; // créer le tableau 'cart' dans $_SESSION
}

// Calculer le total
$total = 0;
foreach($_SESSION['cart'] as $item) {
    $total += $item['price'];
}

// Récupérer l'historique des commandes
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC); // recupere tous les resultats de la requete sous forme de tableau
// 'PDO::' format du tableau retourné
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panier - Movie Store</title>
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
                <a href="cart.php">Panier</a>
                <a href="logout.php">Déconnexion</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <h2>Mon Panier</h2>
        
        <?php echo $message; ?>
        
        <?php if(count($_SESSION['cart']) > 0): ?> <!--si y a bien qq chose dans le panier = y a qq chose dans 
            $_SESSION['cart']-->
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Film</th>
                        <th>Titre</th>
                        <th>Prix</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($_SESSION['cart'] as $item): ?> <!--parcourt chaque element dans le $_SESSion['cart']-->
                        <tr>
                            <td><img src="images/<?php echo htmlspecialchars($item['image']); ?>" style="width: 80px; height: 120px; object-fit: cover;" onerror="this.src='images/default.jpg'"></td>
                            <!--protection contre les carac speciaux HTML et empeche les attaque XSS-->
                            <td><?php echo htmlspecialchars($item['title']); ?></td>
                            <td><?php echo number_format($item['price'], 2); ?> €</td>
                            <td>
                                <a href="cart.php?delete=<?php echo $item['id']; ?>"> <!--Qaund clique sur le bouton, on est rediriger 
                                    vers cart.php?delete=<id_fu_film>, il y a la partie en plus dans le url et la partie en haut
                                    du code est executer-->
                                    <button class="delete-btn">Supprimer</button>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="total">
                Total: <?php echo number_format($total, 2); ?> €
            </div>
            
            <div style="text-align: right; margin: 20px 0;">
                <a href="cart.php?empty=1">
                    <button class="delete-btn" style="margin-right: 10px;">Vider le panier</button> <!--Vide complétement le panier-->
                </a>
                <form method="POST" style="display: inline;">
                    <button type="submit" name="checkout" style="padding: 10px 30px; background: #27ae60; color: #fff; border: none; cursor: pointer; border-radius: 3px;">
                        <!--Valider le panier, le type 'submit' dit qu'on envoie des infos, et il sera envoyé sous le nom
                        de 'checkout' aucune précision, donc sera envoyé à la même page-->
                        Valider la commande
                    </button>
                </form>
            </div>
        <?php else: ?>
            <p style="background: #fff; padding: 20px; border-radius: 5px;">Votre panier est vide.</p>
        <?php endif; ?>
        
        <!-- Historique des commandes -->
        <h2 style="margin-top: 40px;">Historique des commandes</h2> <!--historique des commandes en bas-->
        <?php if(count($orders) > 0): ?> <!--recupere l'objet '$orders' qui contient tous l'historique des achats-->
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Numéro</th>
                        <th>Date</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($orders as $order): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($order['order_date'])); ?></td>
                            <td><?php echo number_format($order['total'], 2); ?> €</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="background: #fff; padding: 20px; border-radius: 5px;">Aucune commande précédente.</p>
        <?php endif; ?>
    </div>
</body>
</html>
