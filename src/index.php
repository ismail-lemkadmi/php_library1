<?php

session_start();

// Protection de la page

if (!isset($_SESSION['username'])) {

    header('Location: login.php');
    exit;

}

// Importation des fichiers

require_once 'db.php';
require_once 'ouvrages.php';

// Récupération de l'utilisateur connecté

$username = $_SESSION['username'];

// Initialisation des variables

$search = '';
$ouvrages = [];
$error = '';

// Récupération de la recherche

if (isset($_GET['search'])) {

    $input = filter_var(
        $_GET['search'],
        FILTER_UNSAFE_RAW,
        FILTER_REQUIRE_SCALAR
    );

    if ($input === false) {

        $error = "Recherche invalide.";

    } else {

        $search = trim($input);

        if (strlen($search) > 255) {

            $error = "Recherche trop longue.";

        }
    }
}

// Récupération des ouvrages

if ($error === '') {

    try {

        $ouvrages = getOuvrages($pdo, $search);

    } catch (PDOException $e) {

        error_log($e->getMessage());

        $error = "Impossible de récupérer les ouvrages.";

    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>MédiathèqueConnect - Catalogue</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-100 min-h-screen">

    <!-- Navbar -->

    <nav class="bg-white shadow-sm">

        <div class="max-w-7xl mx-auto px-6 py-5
                    flex flex-wrap justify-between items-center gap-4">

            <h1 class="text-2xl font-bold text-blue-600">

                MédiathèqueConnect

            </h1>

            <div class="flex items-center gap-5">

                <span class="text-gray-600">

                    Bonjour,

                    <?= htmlspecialchars($username) ?>

                </span>

                <a href="logout.php"
                   class="bg-red-500 hover:bg-red-600
                          text-white px-4 py-2 rounded-lg">
                    
                    Déconnexion

                </a>

            </div>

        </div>

    </nav>

    <!-- Contenu principal -->

    <main class="max-w-7xl mx-auto px-6 py-10">

        <!-- Titre -->

        <div class="mb-8">

            <h2 class="text-3xl font-bold text-gray-800">

                Catalogue des ouvrages

            </h2>

            <p class="text-gray-500 mt-2">

                Consultez et recherchez les ouvrages de la médiathèque.

            </p>

        </div>

        <!-- Formulaire de recherche -->

        <div class="bg-white p-6 rounded-xl shadow-sm mb-6">

            <form action="index.php"
                  method="GET"
                  class="flex flex-wrap gap-3">

                <input
                    type="text"
                    name="search"
                    maxlength="255"
                    aria-label="Rechercher un ouvrage"
                    placeholder="Rechercher par titre ou auteur..."
                    value="<?= htmlspecialchars($search) ?>"
                    class="flex-1 min-w-0 border border-gray-300
                           rounded-lg px-4 py-3
                           focus:outline-none focus:border-blue-500">

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700
                           text-white px-6 py-3 rounded-lg">

                    Rechercher

                </button>

                <a href="index.php"
                   class="bg-gray-200 hover:bg-gray-300
                          text-gray-700 px-5 py-3 rounded-lg">

                    Réinitialiser

                </a>

            </form>

        </div>

        <!-- Message d'erreur -->

        <?php if ($error !== ''): ?>

            <div class="bg-red-100 text-red-700
                        rounded-lg p-4">

                <?= htmlspecialchars($error) ?>

            </div>

        <!-- Aucun résultat -->

        <?php elseif (empty($ouvrages)): ?>

            <div class="bg-white rounded-xl shadow-sm
                        text-center p-12">

                <h3 class="text-xl font-semibold text-gray-700">

                    Aucun ouvrage trouvé

                </h3>

                <p class="text-gray-500 mt-2">

                    Veuillez essayer une autre recherche.

                </p>

            </div>

        <!-- Liste des ouvrages -->

        <?php else: ?>

            <!-- Nombre de résultats -->

            <div class="mb-4">

                <p class="text-gray-600">

                    <?= count($ouvrages) ?> ouvrage(s) trouvé(s)

                </p>

            </div>

            <!-- Tableau -->

            <div class="bg-white rounded-xl shadow-sm overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-gray-800 text-white">

                        <tr>

                            <th class="px-6 py-4">
                                ID
                            </th>

                            <th class="px-6 py-4">
                                Titre
                            </th>

                            <th class="px-6 py-4">
                                Auteur
                            </th>

                            <th class="px-6 py-4">
                                ISBN
                            </th>

                            <th class="px-6 py-4">
                                Année
                            </th>

                            <th class="px-6 py-4">
                                Exemplaires
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($ouvrages as $ouvrage): ?>

                            <tr class="border-b border-gray-200
                                       hover:bg-gray-50">

                                <td class="px-6 py-4 text-gray-500">

                                    <?= htmlspecialchars($ouvrage['id_ouvrage']) ?>

                                </td>

                                <td class="px-6 py-4 font-semibold text-gray-800">

                                    <?= htmlspecialchars($ouvrage['titre']) ?>

                                </td>

                                <td class="px-6 py-4 text-gray-600">

                                    <?= htmlspecialchars($ouvrage['auteur']) ?>

                                </td>

                                <td class="px-6 py-4 text-gray-600">

                                    <?= htmlspecialchars($ouvrage['isbn'] ?? '-') ?>

                                </td>

                                <td class="px-6 py-4 text-gray-600">

                                    <?= htmlspecialchars($ouvrage['annee_publication'] ?? '-') ?>

                                </td>

                                <td class="px-6 py-4">

                                    <span class="bg-blue-100 text-blue-700
                                                 px-3 py-1 rounded-full
                                                 text-sm font-medium">

                                        <?= htmlspecialchars($ouvrage['nombre_exemplaires']) ?>

                                    </span>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </main>

</body>

</html>