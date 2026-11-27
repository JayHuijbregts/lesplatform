<h1>Welkom op het lesplatform</h1>

<?php if (!empty($_SESSION['user_id'])): ?>

    <p>
        Welkom, <?= htmlspecialchars($_SESSION['user_name']) ?>!
    </p>

    <p>Bekijk de beschikbare lessen en blijf op de hoogte van belangrijke informatieberichten.</p>

    <div class="home-actions">

        <a class="button" href="?route=lessons">
            Bekijk het lessenoverzicht
        </a>

        <a class="button" href="?route=announcements">
            Informatiekanaal
        </a>

    </div>

<?php else: ?>

    <p>Bekijk lessen, plaats opmerkingen en blijf op de hoogte van belangrijke informatie.</p>

    <div class="home-actions">

        <a class="button" href="?route=login">
            Inloggen
        </a>

        <a class="button" href="?route=register">
            Registreren
        </a>

    </div>

<?php endif; ?>
