<?php
/** @var array $announcements */

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<h1>Informatiekanaal</h1>

<p>Hier vind je informatieberichten van docenten.</p>

<?php if (($_SESSION['user_role'] ?? '') === 'teacher'): ?>

    <p>
        <a class="button" href="?route=announcement-create">
            Informatiebericht toevoegen
        </a>
    </p>

<?php endif; ?>

<?php if (empty($announcements)): ?>

    <p>Er zijn nog geen informatieberichten.</p>

<?php else: ?>

    <div class="announcement-list">

        <?php foreach ($announcements as $announcement): ?>

            <article class="announcement-card">

                <h2><?= htmlspecialchars($announcement['title']) ?></h2>

                <p>
                    <?= nl2br(htmlspecialchars($announcement['content'])) ?>
                </p>

                <small class="announcement-info">
                    Geplaatst door:
                    <?= htmlspecialchars($announcement['name']) ?>
                    op
                    <?= htmlspecialchars($announcement['created_at']) ?>
                </small>

                <?php if (($_SESSION['user_role'] ?? '') === 'teacher'): ?>

                    <div class="card-actions">

                        <a class="button button-secondary"
                            href="?route=announcement-edit&id=<?= (int) $announcement['id'] ?>">
                            Bewerken
                        </a>

                        <form method="post" action="?route=announcement-delete"
                            onsubmit="return confirm('Weet je zeker dat je dit bericht wilt verwijderen?');">

                            <input type="hidden" name="csrf_token"
                                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                            <input type="hidden" name="id"
                                value="<?= (int) $announcement['id'] ?>">

                            <button class="button-danger" type="submit">
                                Verwijderen
                            </button>

                        </form>

                    </div>

                <?php endif; ?>

            </article>

        <?php endforeach; ?>

    </div>

<?php endif; ?>
