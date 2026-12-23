<?php
session_start();

require_once "config/database.php";

$erreur = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recuperer les informations saisies dans le formulaire
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Chercher lutilisateur avec son email
    $sql = "SELECT * FROM utilisateurs WHERE email = ?";

    // Preparer et executer la requete
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);

    // Recuperer lutilisateur
    $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC); /*recuperer les informations de l'utilisateur sous forme de tableau associatif */

    if ($utilisateur && password_verify($password, $utilisateur["password"])) {

        // Changer l'identifiant de session
        session_regenerate_id(true);

        // Enregistrer les informations de l'utilisateur
        $_SESSION["id_utilisateur"] = $utilisateur["id_utilisateur"];
        $_SESSION["nom"] = $utilisateur["nom"];

        // Rediriger vers le tableau de bord
        header("Location: dashboard.php");
        exit;

    } else {

        $erreur = "Email ou mot de passe incorrect.";

    }


}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="assets/css/output.css">
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">

        <h1 class="text-2xl font-bold text-center text-blue-300 mb-6">
            Connexion bibliothécaire
        </h1>

        <form method="POST" action="">

            <?php if ($erreur != ""): ?>  
                <p class="text-red-600 mb-4">
                    <?= htmlspecialchars($erreur) ?>
                </p>
            <?php endif; ?>

            <div class="mb-4">
                <label class="block mb-2 font-medium">
                    Email
                </label>

                <input type="email" name="email" required
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-6">
                <label class="block mb-2 font-medium">
                    Mot de passe
                </label>

                <input type="password" name="password" required
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <button type="submit" class="w-full bg-blue-300 text-white py-3 rounded-lg hover:bg-blue-700">
                Se connecter
            </button>

        </form>

    </div>

</body>

</html>