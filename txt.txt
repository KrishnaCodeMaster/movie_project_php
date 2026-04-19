# Movie Store - Projet PHP

## Description
Site web de vente de films en ligne permettant aux utilisateurs de rechercher, parcourir et acheter des films.

## Fonctionnalités
- Page d'accueil avec présentation et derniers films
- Recherche par titre ou réalisateur
- Deux catégories : Action et Drama
- Page de détails pour chaque film
- Système d'inscription et de connexion
- Panier d'achat (uniquement pour utilisateurs connectés)
- Historique des commandes
- Design responsive

## Installation

### 1. Base de données
1. Créer une base de données MySQL nommée `movie_db`
2. Importer le fichier `database.sql` dans votre base de données
   ```
   mysql -u root -p movie_db < database.sql
   ```

### 2. Configuration
Modifier le fichier `config.php` si nécessaire pour ajuster les paramètres de connexion à la base de données :
- `$host` : localhost (par défaut)
- `$dbname` : movie_db
- `$username` : root (par défaut)
- `$password` : votre mot de passe MySQL

### 3. Dossier images
Créer un dossier `images` à la racine du projet pour stocker les images des films.
Vous pouvez ajouter une image par défaut nommée `default.jpg` qui sera affichée si une image est manquante.

### 4. Serveur web
Placer tous les fichiers dans le dossier de votre serveur web (htdocs pour XAMPP, www pour WAMP, etc.)

## Utilisation

### Démarrer le projet
1. Démarrer Apache et MySQL (via XAMPP/WAMP/MAMP)
2. Ouvrir un navigateur et aller à : `http://localhost/movie_project/`

### Créer un compte
1. Cliquer sur "Inscription"
2. Entrer un nom d'utilisateur et un mot de passe
3. Se connecter avec ces identifiants

### Acheter un film
1. Parcourir les catégories ou utiliser la recherche
2. Cliquer sur "Voir détails" pour voir les informations d'un film
3. Cliquer sur "Ajouter au panier" (nécessite d'être connecté)
4. Aller dans "Panier" pour voir les films ajoutés
5. Cliquer sur "Valider la commande" pour finaliser l'achat

## Structure du projet
```
movie_project/
├── index.php           # Page d'accueil
├── login.php           # Page de connexion
├── register.php        # Page d'inscription
├── logout.php          # Déconnexion
├── search.php          # Page de recherche
├── category.php        # Pages des catégories
├── details.php         # Détails d'un film
├── director.php        # Films d'un réalisateur
├── cart.php            # Panier et historique
├── config.php          # Configuration DB et session
├── style.css           # Styles CSS
├── database.sql        # Structure de la base de données
└── images/             # Dossier des images (à créer)
```

## Sécurité
- Les mots de passe sont hashés avec `password_hash()`
- Protection contre les injections SQL avec des requêtes préparées
- Utilisation de `htmlspecialchars()` pour éviter les attaques XSS
- Sessions pour la gestion de l'authentification

## Technologies utilisées
- PHP 7+
- MySQL
- HTML5
- CSS3
- Sessions PHP
