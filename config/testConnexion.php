<?php

require_once "config/database.php";
try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM ouvrages");
    $nombreOuvrages = $stmt->fetchColumn();
    var_dump($nombreOuvrages);

} catch (PDOException $e) {
    die("Erreur lors du test de la base de données.");
}