<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

echo "🔍 Diagnostic de l'application CV Builder\n\n";

// 1. Vérifier la base de données
echo "1️⃣ Vérification de la base de données...\n";
try {
    $pdo = new PDO('sqlite:' . __DIR__ . '/database/database.sqlite');
    echo "   ✅ Connexion à la base de données OK\n";

    // Lister les tables
    $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table'")->fetchAll(PDO::FETCH_COLUMN);
    echo "   📊 Tables trouvées: " . implode(', ', $tables) . "\n";

    // Vérifier la table sessions
    if (in_array('sessions', $tables)) {
        echo "   ✅ Table sessions existe\n";
    } else {
        echo "   ⚠️  Table sessions n'existe pas - Exécutez: php artisan migrate\n";
    }

    // Vérifier la table users
    if (in_array('users', $tables)) {
        $userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
        echo "   ✅ Table users existe ($userCount utilisateurs)\n";
    } else {
        echo "   ❌ Table users n'existe pas\n";
    }

    // Vérifier la table cvs
    if (in_array('cvs', $tables)) {
        $cvCount = $pdo->query("SELECT COUNT(*) FROM cvs")->fetchColumn();
        echo "   ✅ Table cvs existe ($cvCount CVs)\n";
    } else {
        echo "   ❌ Table cvs n'existe pas\n";
    }

} catch (Exception $e) {
    echo "   ❌ Erreur base de données: " . $e->getMessage() . "\n";
}

// 2. Vérifier les fichiers critiques
echo "\n2️⃣ Vérification des fichiers...\n";
$criticalFiles = [
    '.env' => 'Configuration',
    'app/Models/User.php' => 'Modèle User',
    'app/Models/CV.php' => 'Modèle CV',
    'app/Http/Controllers/CVController.php' => 'Contrôleur CV',
    'resources/views/cv/index.blade.php' => 'Vue index',
    'routes/web.php' => 'Routes',
];

foreach ($criticalFiles as $file => $desc) {
    if (file_exists(__DIR__ . '/' . $file)) {
        echo "   ✅ $desc ($file)\n";
    } else {
        echo "   ❌ $desc manquant ($file)\n";
    }
}

// 3. Vérifier les permissions
echo "\n3️⃣ Vérification des permissions...\n";
$dirs = [
    'storage/app',
    'storage/framework/cache',
    'storage/framework/sessions',
    'storage/framework/views',
    'storage/logs',
    'bootstrap/cache',
];

foreach ($dirs as $dir) {
    $path = __DIR__ . '/' . $dir;
    if (is_writable($path)) {
        echo "   ✅ $dir est accessible en écriture\n";
    } else {
        echo "   ⚠️  $dir n'est pas accessible en écriture\n";
    }
}

// 4. Vérifier le fichier .env
echo "\n4️⃣ Vérification de la configuration...\n";
if (file_exists(__DIR__ . '/.env')) {
    $env = file_get_contents(__DIR__ . '/.env');

    $checks = [
        'APP_KEY' => preg_match('/APP_KEY=base64:.+/', $env),
        'DB_CONNECTION' => preg_match('/DB_CONNECTION=sqlite/', $env),
        'SESSION_DRIVER' => preg_match('/SESSION_DRIVER=database/', $env),
    ];

    foreach ($checks as $key => $value) {
        if ($value) {
            echo "   ✅ $key configuré\n";
        } else {
            echo "   ⚠️  $key manquant ou invalide\n";
        }
    }
} else {
    echo "   ❌ Fichier .env manquant - Copiez .env.example vers .env\n";
}

// 5. Vérifier les logs
echo "\n5️⃣ Dernières erreurs dans les logs...\n";
$logFile = __DIR__ . '/storage/logs/laravel.log';
if (file_exists($logFile)) {
    $logs = file($logFile);
    $errors = array_filter($logs, function($line) {
        return strpos($line, 'ERROR') !== false;
    });

    if (count($errors) > 0) {
        echo "   ⚠️  " . count($errors) . " erreurs trouvées dans les logs\n";
        echo "   Dernière erreur:\n";
        echo "   " . substr(end($errors), 0, 150) . "...\n";
    } else {
        echo "   ✅ Aucune erreur récente dans les logs\n";
    }
} else {
    echo "   ℹ️  Aucun fichier de log trouvé\n";
}

echo "\n📋 Diagnostic terminé !\n\n";
echo "🔧 Actions recommandées:\n";
echo "   1. php artisan migrate (si tables manquantes)\n";
echo "   2. php artisan config:clear\n";
echo "   3. php artisan cache:clear\n";
echo "   4. php artisan view:clear\n";
echo "   5. php artisan storage:link\n\n";
