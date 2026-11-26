<?php
/** @var string $error */
/** @var string $csrfToken */
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Inloggen - Lesplatform</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Lesplatform</h1>
    <h2>Inloggen</h2>

    <?php if ($error !== ''): ?>
        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post" action="?route=login">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

        <label for="email">E-mailadres</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Wachtwoord</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Inloggen</button>
    </form>

    <p>Nog geen account? <a href="?route=register">Registreren</a></p>
</body>
</html>

