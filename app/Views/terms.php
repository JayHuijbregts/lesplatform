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

    <h2>Algemene voorwaarden</h2>

    <p>
        Door een account aan te maken ga je akkoord met
        onderstaande voorwaarden.
    </p>

    <h3>1. Gebruik van het account</h3>

    <p>
        Een account is persoonlijk. De gebruiker is verantwoordelijk
        voor het gebruik van het eigen account.
    </p>

    <h3>2. Gebruik van het lesplatform</h3>

    <p>
        Het platform is bedoeld voor het bekijken van lessen,
        informatie en het plaatsen van relevante opmerkingen.
    </p>

    <h3>3. Gedrag</h3>

    <p>
        Gebruikers mogen geen beledigende, schadelijke of
        ongepaste inhoud plaatsen.
    </p>

    <h3>4. Persoonsgegevens</h3>

    <p>
        Alleen gegevens die nodig zijn voor het gebruik van
        het lesplatform worden opgeslagen.
    </p>

    <h3>5. Schoolproject</h3>

    <p>
        Dit lesplatform is ontwikkeld als Eind-examen voor het Vista college en is gemaakt door Jay Huijbregts en mag niet voor commerciële doeleinden worden gebruikt.
    </p>

    <p>
        <a href="?route=register">
            Terug naar registreren
        </a>
    </p>

</main>

</body>
</html>