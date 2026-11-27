<h1>Informatiebericht toevoegen</h1>

<form method="post" action="?route=announcement-create">

    <input type="hidden" name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
    <p>
        <label for="title">Titel</label><br>
        <input type="text" id="title" name="title"
            maxlength="150" required>
    </p>
    <p>
        <label for="content">Inhoud</label><br>
        <textarea id="content" name="content"
            rows="8" required></textarea>
    </p>
    <button type="submit">Bericht toevoegen</button>
</form>
<p><a href="?route=announcements">Annuleren</a></p>
