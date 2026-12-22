
<?php

require_once __DIR__ . '/../config/database.php';

// Récupérer tous les prêts
function getAllPrets($pdo)
{
    $sql = "SELECT * FROM prets";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
