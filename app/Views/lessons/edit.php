<?php /** @var array $lesson */ ?>

<div class="form-container">

    <h1>Les aanpassen</h1>

    <form method="post" action="?route=lesson-edit&id=<?= (int) $lesson['id'] ?>">

        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

        <div>
            <label for="title">Titel</label>
            <input type="text" id="title" name="title"
                maxlength="150"
                value="<?= htmlspecialchars($lesson['title']) ?>"
                required>
        </div>

        <div>
            <label for="description">Beschrijving</label>
            <input type="text" id="description" name="description"
                maxlength="255"
                value="<?= htmlspecialchars($lesson['description']) ?>"
                required>
        </div>

        <div>
            <label for="content">Inhoud</label>
            <textarea id="content" name="content"
                rows="8" required><?= htmlspecialchars($lesson['content']) ?></textarea>
        </div>

        <div class="card-actions">

            <button type="submit">Wijzigingen opslaan</button>

            <a class="button button-secondary" href="?route=lessons">
                Annuleren
            </a>

        </div>

    </form>

</div>
