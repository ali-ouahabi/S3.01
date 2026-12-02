<?php
try {
    $pdo = new PDO(
        'mysql:host=' . getenv('DB_HOST') . ';dbname=' . getenv('DB_NAME') . ';charset=utf8mb4',
        getenv('DB_USER'),
        getenv('DB_PASSWORD')
    );
    echo 'PHP ' . PHP_VERSION . ' : connexion à MariaDB OK';
} catch (PDOException $e) {
    echo 'Erreur : ' . $e->getMessage();
}
?>