-- Base de données pour le projet de films

CREATE DATABASE IF NOT EXISTS movie_db;
USE movie_db;

-- Table des utilisateurs
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des films
CREATE TABLE movies (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    director VARCHAR(100) NOT NULL,
    actors TEXT,
    category VARCHAR(50),
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des commandes
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    total DECIMAL(10,2),
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Table des détails de commande
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT,
    movie_id INT,
    price DECIMAL(10,2),
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (movie_id) REFERENCES movies(id)
);

-- Insertion de quelques films
INSERT INTO movies (title, director, actors, category, price, image, description) VALUES
('Die Hard', 'John McTiernan', 'Bruce Willis, Alan Rickman', 'action', 9.99, 'diehard.jpg', 'Un policier combat des terroristes dans un gratte-ciel'),
('Terminator', 'James Cameron', 'Arnold Schwarzenegger, Linda Hamilton', 'action', 8.99, 'terminator.jpg', 'Un robot du futur vient tuer Sarah Connor'),
('Mad Max', 'George Miller', 'Tom Hardy, Charlize Theron', 'action', 10.99, 'madmax.jpg', 'Survie dans un monde post-apocalyptique'),
('The Matrix', 'Wachowski', 'Keanu Reeves, Laurence Fishburne', 'action', 9.99, 'matrix.jpg', 'La réalité est une simulation'),
('John Wick', 'Chad Stahelski', 'Keanu Reeves, Michael Nyqvist', 'action', 11.99, 'johnwick.jpg', 'Un tueur à gages cherche vengeance'),
('Fast Five', 'Justin Lin', 'Vin Diesel, Paul Walker', 'action', 8.99, 'fastfive.jpg', 'Course-poursuite et braquage'),
('Mission Impossible', 'Brian De Palma', 'Tom Cruise, Jon Voight', 'action', 9.99, 'mission.jpg', 'Agent secret en mission impossible'),
('The Bourne Identity', 'Doug Liman', 'Matt Damon, Franka Potente', 'action', 9.99, 'bourne.jpg', 'Un espion amnésique'),
('Gladiator', 'Ridley Scott', 'Russell Crowe, Joaquin Phoenix', 'action', 10.99, 'gladiator.jpg', 'Un général romain devient gladiateur'),
('Inception', 'Christopher Nolan', 'Leonardo DiCaprio, Marion Cotillard', 'action', 12.99, 'inception.jpg', 'Vol dans les rêves'),

('The Shawshank Redemption', 'Frank Darabont', 'Tim Robbins, Morgan Freeman', 'drama', 9.99, 'shawshank.jpg', 'Espoir en prison'),
('Forrest Gump', 'Robert Zemeckis', 'Tom Hanks, Robin Wright', 'drama', 8.99, 'forrest.jpg', 'La vie extraordinaire de Forrest'),
('The Godfather', 'Francis Ford Coppola', 'Marlon Brando, Al Pacino', 'drama', 11.99, 'godfather.jpg', 'La famille mafieuse Corleone'),
('Schindlers List', 'Steven Spielberg', 'Liam Neeson, Ralph Fiennes', 'drama', 10.99, 'schindler.jpg', 'Sauver des juifs pendant la guerre'),
('Good Will Hunting', 'Gus Van Sant', 'Matt Damon, Robin Williams', 'drama', 9.99, 'goodwill.jpg', 'Un génie incompris'),
('A Beautiful Mind', 'Ron Howard', 'Russell Crowe, Jennifer Connelly', 'drama', 9.99, 'beautiful.jpg', 'Un mathématicien schizophrène'),
('The Pianist', 'Roman Polanski', 'Adrien Brody, Thomas Kretschmann', 'drama', 10.99, 'pianist.jpg', 'Survivre à la guerre'),
('The Green Mile', 'Frank Darabont', 'Tom Hanks, Michael Clarke Duncan', 'drama', 9.99, 'greenmile.jpg', 'Miracles dans le couloir de la mort'),
('Fight Club', 'David Fincher', 'Brad Pitt, Edward Norton', 'drama', 10.99, 'fightclub.jpg', 'Club de combat clandestin'),
('The Departed', 'Martin Scorsese', 'Leonardo DiCaprio, Matt Damon', 'drama', 11.99, 'departed.jpg', 'Infiltration dans la mafia');
