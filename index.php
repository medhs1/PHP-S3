<?php
require_once "stagiaire.php";
require_once "formation.php";

$noms = [
    "Mohamed", "Salma", "Ali", "Nora", "Ahmed",
    "Rokaya", "Adam", "Aicha", "Mehdi", "Yasmine",
    "Omar", "Sara", "Hamza", "Imane", "Youssef",
    "Meryem", "Anas", "Khadija", "Ayoub", "Hiba",
    "Amine", "Fatima", "Zakaria", "Lina", "Bilal",
    "Nadia", "Karim", "Sofia", "Reda", "Malak"
];

$stagiaires = [];

foreach ($noms as $nom) {
    $notes = [rand(8, 20), rand(8, 20), rand(8, 20)];

    $stagiaires[] = new Stagiaire($nom, $notes);
}

$formation1 = new Formation(
    "Développement Web",
    30,
    $stagiaires
);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des formations</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background-color: white;
            padding: 25px;
            border-radius: 8px;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 25px;
        }

        h2 {
            color: #34495e;
            border-bottom: 2px solid #ddd;
            padding-bottom: 8px;
            margin-top: 30px;
        }

        .stagiaire {
            background-color: #f8f9fa;
            padding: 15px;
            margin-bottom: 15px;
            border-left: 4px solid #3498db;
            border-radius: 5px;
        }

        .stagiaire p {
            margin: 8px 0;
        }

        .resultat {
            background-color: #eef5ff;
            padding: 15px;
            margin-top: 12px;
            border-radius: 5px;
            border-left: 4px solid #d61010;
        }
        .resultatSearch {
            background-color: #eef5ff;
            padding: 15px;
            margin-top: 12px;
            border-radius: 5px;
            border-left: 4px solid #0004ff;
        }
        .stagiaires-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            padding: 20px;
}

        .stagiaire-card {
            background-color: #f4f7f9;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

.stagiaire-card h3 {
    color: #2980b9;
}

        .resultat p {
            margin: 10px 0;
        }

        strong {
            color: #2c3e50;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #777;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Gestion des formations</h1>

    <h2>Liste des stagiaires</h2>

    <div class="stagiaires-container">

    <?php foreach ($formation1->getStagiaires() as $stagiaire) : ?>

        <div class="stagiaire-card">
            <h3><?= htmlspecialchars($stagiaire->getNom()) ?></h3>

            <p>Moyenne : <?= $stagiaire->calculerMoyenne() ?></p>
            <p>Note maximale : <?= $stagiaire->trouverMax() ?></p>
            <p>Note minimale : <?= $stagiaire->trouverMin() ?></p>
        </div>

    <?php endforeach; ?>

        </div>

    <h2>Résultats de la formation</h2>

    <div class="resultat">
        <p>
            <strong>Moyenne de la formation :</strong>
            <?= $formation1->calculerMoyenneFormation(); ?>
        </p>

        <p>
            <strong>Indice du stagiaire ayant la meilleure moyenne :</strong>
            <?= $formation1->getIndexMax() + 1; ?>
        </p>

        <p>
            <strong>Meilleur stagiaire :</strong>
            <?= $formation1->afficherNomMax(); ?>
        </p>

        <p>
            <strong>Note minimale du meilleur stagiaire :</strong>
            <?= $formation1->afficherMinMax(); ?>
        </p>

        <h2>Recherche d'un stagiaire</h2>

<div class="resultatSearch">
    <form method="GET">
        <label for="nom">Nom du stagiaire :</label>

        <input type="text" name="nom" id="nom"
            placeholder="Entrer un nom"
            value="<?= htmlspecialchars($_GET['nom'] ?? ''); ?>"
            required>

        <button type="submit">Rechercher</button>
    </form>

    <?php
if (isset($_GET['nom']) && !empty(trim($_GET['nom']))) {
    $nomSearch = trim($_GET['nom']);

    $moyenne = $formation1->trouverMoyenneParNom($nomSearch);

    echo "<p><strong>Moyenne de " .
        htmlspecialchars($nomSearch) . " :</strong> ";

    if ($moyenne !== null) {
        echo $moyenne;
    } else {
        echo 'Erreur : "stagiaire introuvable"';
    }

    echo "</p>";
}
?>
</div>
    </div>

    <div class="footer">
        TP PHP  -  Exercice 01  -  Programmation Orientée Objet
    </div>

</div>

</body>
</html>