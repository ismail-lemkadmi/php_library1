<?php

session_start();


if (isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}


require_once 'db.php';


$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

   
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    
    if ($username === '' || $password === '') {
        $error = "Veuillez remplir tous les champs.";
    } else {
        
        $sql  = "SELECT id, username, password FROM users WHERE username = :username";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['username' => $username]);

        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {

           
            session_regenerate_id(true);

            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];

          
            header('Location: index.php');
            exit;
        } else {
         
            $error = "Nom d'utilisateur ou mot de passe incorrect.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Demo PHP PDO</title>
    <!-- CDN Tailwind CSS : permet de styliser rapidement sans écrire de fichier CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md w-80">
        <h1 class="text-2xl font-bold text-center mb-6">Connexion</h1>

        <!-- Affichage du message d'erreur uniquement s'il y en a un -->
        <?php if ($error !== ''): ?>
            <!-- htmlspecialchars() protège contre les failles XSS -->
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- method="POST" envoie les données de façon cachée (jamais en GET pour un mot de passe !) -->
        <form method="POST" action="login.php" class="space-y-4">
            <div>
                <label for="username" class="block text-sm font-medium mb-1">Nom d'utilisateur</label>
                <input type="text" id="username" name="username" required placeholder="ex: amine"
                       class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium mb-1">Mot de passe</label>
                <input type="password" id="password" name="password" required placeholder="••••••"
                       class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 font-medium">
                Se connecter
            </button>
        </form>

        <p class="mt-4 text-xs text-gray-500 text-center">
            Compte de test : <strong>amine</strong> / <strong>123456</strong>
        </p>
    </div>
</body>
</html>
