
<?php

require_once __DIR__ . '/../config/database.php';

// Récupérer tous les ouvrages
function getAllOuvrages($pdo)
{
    $sql = "SELECT * FROM ouvrages";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
