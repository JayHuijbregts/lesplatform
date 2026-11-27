<?php /** @var array $announcements */ ?>
<?php if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
} ?>

<h1>Informatiekanaal</h1>

<p>Hier vind je informatieberichten van docenten.</p>

<?php if (($_SESSION['user_role'] ?? '') === 'teacher'): ?>
    <p>
        <a href="?route=announcement-create">
            Informatiebericht toevoegen
        </a>
    </p>
<?php endif; ?>

<?php if (empty($announcements)): ?>
    <p>Er zijn nog geen informatieberichten.</p>
<?php else: ?>

<?php foreach ($announcements as $announcement): ?>
        <article>
            <h2><?= htmlspecialchars($announcement['title']) ?></h2>

            <p>
                <?= nl2br(htmlspecialchars($announcement['content'])) ?>
            </p>

            <small>
                Geplaatst door:
                <?= htmlspecialchars($announcement['name']) ?>
                op
                <?= htmlspecialchars($announcement['created_at']) ?>
            </small>
        </article>

 <?php if (($_SESSION['user_role'] ?? '') === 'teacher'): ?>
    <p>
        <a href="?route=announcement-edit&id=<?= (int) $announcement['id'] ?>">
            Bewerken
        </a>
    </p>
    <form method="post" action="?route=announcement-delete"
        onsubmit="return confirm('Weet je zeker dat je dit bericht wilt verwijderen?');">

        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <input type="hidden" name="id"
            value="<?= (int) $announcement['id'] ?>">

        <button type="submit">Verwijderen</button>
    </form>

<?php endif; ?>
        <hr>
    <?php endforeach; ?>
<?php endif; ?>
