<h1>Les toevoegen</h1>

<form method="post" action="?route=lesson-create">

    <input type="hidden" name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

    <label>Titel</label><br>
    <input type="text" name="title" maxlength="150" required><br>

    <label>Beschrijving</label><br>
    <input type="text" name="description" maxlength="255" required><br>

    <label>Inhoud</label><br>
    <textarea name="content" required></textarea><br>

    <button type="submit">Les toevoegen</button>

</form>

<p><a href="?route=lessons">Terug naar lessen</a></p>
