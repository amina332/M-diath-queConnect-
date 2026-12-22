
<?php

require_once __DIR__ . '/../config/database.php';

// Récupérer tous les adhérents
function getAllAdherents($pdo)
{
    $sql = "SELECT * FROM adherents";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
