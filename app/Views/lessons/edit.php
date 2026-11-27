<?php
/** @var array $lesson */
/** @var string $pageTitle */
?>
<h1>Les aanpassen</h1>

<form method="post" action="?route=lesson-edit&id=<?= (int) $lesson['id'] ?>">
    <input type="hidden" name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
    <label>Titel</label><br>
    <input type="text" name="title" maxlength="150"
        value="<?= htmlspecialchars($lesson['title']) ?>" required><br>
    <label>Beschrijving</label><br>
    <input type="text" name="description" maxlength="255"
        value="<?= htmlspecialchars($lesson['description']) ?>" required><br>
    <label>Inhoud</label><br>
    <textarea name="content" required><?= htmlspecialchars($lesson['content']) ?></textarea><br>
    <button type="submit">Wijzigingen opslaan</button>
</form>
<p><a href="?route=lessons">Terug naar lessen</a></p>
