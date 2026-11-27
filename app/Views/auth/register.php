<?php

/** @var array $errors */
/** @var array $old */
/** @var string $csrfToken */
/** @var bool $success */

?>

<div class="auth-container">

    <h1>Account aanmaken</h1>

    <?php if ($success): ?>
        <p class="success">
            Je account is succesvol aangemaakt.
            <a href="?route=login">Ga naar inloggen</a>.
        </p>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <section class="error">
            <h3>Controleer je gegevens</h3>

            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>

    <form method="post" action="?route=register">
        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

        <div>
            <label for="name">Naam</label>
            <input type="text" id="name" name="name"
                maxlength="100"
                value="<?= htmlspecialchars($old['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                required>
        </div>

        <div>
            <label for="email">E-mailadres</label>
            <input type="email" id="email" name="email"
                maxlength="255"
                value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                required>
        </div>

        <div>
            <label for="password">Wachtwoord</label>
            <input type="password" id="password"
                name="password" minlength="8" required>
        </div>

        <div>
            <label for="password_confirmation">Herhaal wachtwoord</label>
            <input type="password" id="password_confirmation"
                name="password_confirmation" minlength="8" required>
        </div>

        <div class="checkbox-group">
            <label>
                <input type="checkbox" name="terms" value="1" required>
                Ik accepteer de
                <a href="?route=terms" target="_blank">algemene voorwaarden</a>.
            </label>
        </div>

        <button type="submit">Registreren</button>

    </form>

    <p>Al een account? <a href="?route=login">Inloggen</a></p>

</div>
