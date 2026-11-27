<?php /** @var string $pageTitle */ ?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle ?? 'Lesplatform') ?></title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>
<header class="site-header">
    <div class="header-container">
        <a href="?route=home" class="logo">Lesplatform</a>
        <nav>
            <a href="?route=home">Home</a>
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a href="?route=lessons">Lessen</a>
                <a href="?route=announcements">Informatiekanaal</a>

                <form method="post" action="?route=logout">
                    <input type="hidden" name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <button type="submit">Uitloggen</button>
                </form>
                
            <?php else: ?>
                <a href="?route=login">Inloggen</a>
                <a href="?route=register">Registreren</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
