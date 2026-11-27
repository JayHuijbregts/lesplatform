<div class="form-container">

    <h1>Informatiebericht toevoegen</h1>

    <form method="post" action="?route=announcement-create">

        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

        <div>
            <label for="title">Titel</label>
            <input type="text" id="title" name="title"
                maxlength="150" required>
        </div>

        <div>
            <label for="content">Inhoud</label>
            <textarea id="content" name="content"
                rows="8" required></textarea>
        </div>

        <div class="card-actions">

            <button type="submit">Bericht toevoegen</button>

            <a class="button button-secondary" href="?route=announcements">
                Annuleren
            </a>

        </div>

    </form>

</div>
