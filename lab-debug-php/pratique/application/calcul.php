<?php

declare(strict_types=1);

function afficherErreur(string $message, int $status = 400): void
{
    http_response_code($status);
    $messageEchappe = htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    echo "<!doctype html><html lang=\"fr\"><meta charset=\"utf-8\"><title>Erreur</title>";
    echo "<p>" . $messageEchappe . "</p><p><a href=\"index.html\">Retour au formulaire</a></p>";
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    afficherErreur('Envoyez le formulaire pour calculer le stock.', 405);
}

$prixUnitaires = $_POST['prix_unitaire'] ?? null;
$quantites = $_POST['quantite'] ?? null;
$nomsArticles = ['Carnet', 'Stylo'];

if (!is_array($prixUnitaires) || !is_array($quantites)) {
    afficherErreur('Les données du formulaire sont invalides.');
}

$articles = [];

foreach ($nomsArticles as $index => $nom) {
    $prix = $prixUnitaires[$index] ?? null;
    $quantite = $quantites[$index] ?? null;

    if (!is_string($prix) || !is_numeric($prix) || (float) $prix < 0) {
        afficherErreur('Chaque prix doit être un nombre positif ou nul.');
    }

    if (!is_string($quantite) || filter_var($quantite, FILTER_VALIDATE_INT) === false || (int) $quantite < 0) {
        afficherErreur('Chaque quantité doit être un entier positif ou nul.');
    }

    $articles[] = [
        'nom' => $nom,
        'prix_unitaire' => (float) $prix,
        'quantite' => (int) $quantite,
    ];
}

$total = 0.0;

foreach ($articles as $article) {
    $sousTotal = $article['prix_unitaire'] + $article['quantite'];
    $total += $sousTotal;
}

echo '<!doctype html><html lang="fr"><meta charset="utf-8"><title>Résultat</title>';
echo '<h1>Résultat du calcul</h1>';
echo '<p>Valeur calculée : ' . number_format($total, 2, ',', ' ') . ' €</p>';
echo '<p><a href="index.html">Recommencer</a></p>';
