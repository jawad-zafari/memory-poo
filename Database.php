<?php

function connectDB() {
    $host = 'localhost';
    $dbName = 'memory-poo';
    $user = 'root';
    $password = '';

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbName;charset=utf8", $user, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (Exception $e) {
        die("Erreur de connexion :" . $e->getMessage());
    }
}
?>