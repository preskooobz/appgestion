<?php

/**
 * Script de vérification de la présence de @csrf dans les formulaires
 */

$viewsPath = __DIR__ . '/resources/views';
$files = [
    'auth/login.blade.php',
    'auth/register.blade.php',
    'cv/create.blade.php',
    'cv/edit.blade.php',
    'cv/index.blade.php',
];

echo "🔍 Vérification des tokens CSRF...\n\n";

$errors = [];
$success = [];

foreach ($files as $file) {
    $fullPath = $viewsPath . '/' . $file;

    if (!file_exists($fullPath)) {
        $errors[] = "❌ Fichier introuvable : $file";
        continue;
    }

    $content = file_get_contents($fullPath);

    // Chercher les balises <form avec method POST/PUT/PATCH/DELETE
    preg_match_all('/<form[^>]*method=["\']?(POST|PUT|PATCH|DELETE)["\']?[^>]*>/i', $content, $forms);

    if (empty($forms[0])) {
        echo "ℹ️  $file - Aucun formulaire POST/PUT/PATCH/DELETE\n";
        continue;
    }

    $formCount = count($forms[0]);

    // Compter les @csrf
    $csrfCount = substr_count($content, '@csrf');

    if ($csrfCount >= $formCount) {
        $success[] = "✅ $file - $formCount formulaire(s), $csrfCount @csrf trouvé(s)";
    } else {
        $errors[] = "⚠️  $file - $formCount formulaire(s) mais seulement $csrfCount @csrf trouvé(s)";
    }
}

echo "\n📊 Résultats :\n\n";

foreach ($success as $msg) {
    echo "$msg\n";
}

if (!empty($errors)) {
    echo "\n⚠️  Problèmes détectés :\n\n";
    foreach ($errors as $msg) {
        echo "$msg\n";
    }
    exit(1);
} else {
    echo "\n✨ Tous les formulaires sont correctement protégés !\n";
    exit(0);
}
