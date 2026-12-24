<?php

$host = 'localhost';
$dbname = 'bibliotech_db';
$dbUser = 'root';
$dbPassword = '';

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
];

try {

    $pdo = new PDO($dsn, $dbUser, $dbPassword, $options);

} catch (PDOException $e) {

    error_log($e->getMessage());

    http_response_code(500);

    exit("Erreur de connexion à la base de données.");
}