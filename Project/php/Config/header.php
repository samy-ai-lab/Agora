<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($config['site_name'] ?? 'Mon site PHP', ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
    <header>
        <h2><?= htmlspecialchars($config['site_name'] ?? 'Mon site PHP', ENT_QUOTES, 'UTF-8') ?></h2>
        <nav>
            <a href="index.php">Accueil</a> |
            <a href="index.php">Événements</a> |
            <a href="index.php">Matériel</a>
        </nav>
        <hr>
    </header>
    <main>