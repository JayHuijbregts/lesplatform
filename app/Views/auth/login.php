<?php
/** @var string $error */
/** @var string $csrfToken */
?>

<div class="auth-container">

    <h1>Inloggen</h1>

    <?php if ($error !== ''): ?>
        <p class="error">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <form method="post" action="?route=login">

        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

        <label for="email">E-mailadres</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Wachtwoord</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Inloggen</button>

    </form>

    <p>Nog geen account? <a href="?route=register">Registreren</a></p>

</div>
