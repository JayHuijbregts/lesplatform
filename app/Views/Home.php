<?php
/** @var string $pageTitle */
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>
    </title>

    <link
        rel="stylesheet"
        href="css/style.css"
    >
</head>

<body>

<header>
    <h1>Lesplatform</h1>
</header>

<main>
    <?php if (isset($_SESSION['user_id'])): ?>
        <h2>Lessenoverzicht</h2>
        <p>Welkom, <?= htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8') ?>!</p>
    <p><a href="?route=lessons">Bekijk het lessenoverzicht</a></p>
    <p><a href="?route=announcements">Informatiekanaal</a></p>
        <form method="post" action="?route=logout">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit">Uitloggen</button>
        </form>
    <?php else: ?>
        <h2>Welkom op het lesplatform</h2>
        <p>Bekijk straks je lessen op dit platform.</p>
        <p><a href="?route=login">Inloggen</a> of <a href="?route=register">Registreren</a></p>
    <?php endif; ?>
</main>

<script src="js/app.js"></script>

</body>
</html>