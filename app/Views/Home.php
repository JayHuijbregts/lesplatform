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
    <h2>Welkom op het lesplatform</h2>

    <p>
        Bekijk lessen, plaats opmerkingen en blijf op de hoogte
        van belangrijke informatie.
    </p>
</main>

<script src="js/app.js"></script>

</body>
</html>