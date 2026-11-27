<?php /** @var array $lesson */ ?>
<?php /** @var string $pageTitle */ ?>
<?php /** @var array $comments */ ?>

<h1><?= htmlspecialchars($lesson['title']) ?></h1>

<p><?= htmlspecialchars($lesson['description']) ?></p>

<div>
    <?= nl2br(htmlspecialchars($lesson['content'])) ?>
</div>

<h2>Opmerkingen</h2>

<?php if (empty($comments)): ?>
    <p>Er zijn nog geen opmerkingen.</p>
<?php else: ?>
    <?php foreach ($comments as $comment): ?>
        <p>
            <strong><?= htmlspecialchars($comment['name']) ?></strong><br>
            <?= nl2br(htmlspecialchars($comment['content'])) ?>
        </p>
    <?php endforeach; ?>
<?php endif; ?>

<?php if (!empty($_SESSION['user_id'])): ?>
    <form method="post" action="?route=comment-create">

        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

        <input type="hidden" name="lesson_id"
            value="<?= (int) $lesson['id'] ?>">

        <textarea name="content" maxlength="1000" required></textarea><br>

        <button type="submit">Opmerking plaatsen</button>

    </form>
<?php endif; ?>


<p><a href="?route=lessons">Terug naar lessen</a></p>
