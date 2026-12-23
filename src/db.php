<?php

$host     = 'localhost';
$dbname   = 'bibliotech_db';
$username = 'root';
$password = '';


$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

$options = [
  
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
   
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    
    $pdo = new PDO($dsn, $username, $password, $options);
   
} catch (PDOException $e) {
    
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
