<?php /** @var array $announcement */ ?>

<div class="form-container">

    <h1>Informatiebericht bewerken</h1>

    <form method="post" action="?route=announcement-edit&id=<?= (int) $announcement['id'] ?>">

        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

        <div>
            <label for="title">Titel</label>
            <input type="text" id="title" name="title"
                maxlength="150"
                value="<?= htmlspecialchars($announcement['title']) ?>"
                required>
        </div>

        <div>
            <label for="content">Inhoud</label>
            <textarea id="content" name="content"
                rows="8" required><?= htmlspecialchars($announcement['content']) ?></textarea>
        </div>

        <div class="card-actions">

            <button type="submit">Wijzigingen opslaan</button>

            <a class="button button-secondary" href="?route=announcements">
                Annuleren
            </a>

        </div>

    </form>

</div>
