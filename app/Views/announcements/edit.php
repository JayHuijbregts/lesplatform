<?php /** @var array $announcement */ ?>

<h1>Informatiebericht bewerken</h1>

<form method="post" action="?route=announcement-edit&id=<?= (int) $announcement['id'] ?>">

    <input type="hidden" name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

    <p>
        <label for="title">Titel</label><br>
        <input type="text" id="title" name="title"
            maxlength="150"
            value="<?= htmlspecialchars($announcement['title']) ?>"
            required>
    </p>

    <p>
        <label for="content">Inhoud</label><br>
        <textarea id="content" name="content"
            rows="8" required><?= htmlspecialchars($announcement['content']) ?></textarea>
    </p>

    <button type="submit">Wijzigingen opslaan</button>

</form>

<p><a href="?route=announcements">Annuleren</a></p>
