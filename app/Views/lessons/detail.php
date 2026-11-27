<?php
/** @var array $lesson */
/** @var array $comments */
?>

<article class="lesson-card">

    <h1><?= htmlspecialchars($lesson['title']) ?></h1>

    <p class="lesson-description">
        <?= htmlspecialchars($lesson['description']) ?>
    </p>

    <div class="lesson-content">
        <?= nl2br(htmlspecialchars($lesson['content'])) ?>
    </div>

</article>

<section class="comments-section">

    <h2>Opmerkingen</h2>

    <?php if (empty($comments)): ?>

        <p>Er zijn nog geen opmerkingen.</p>

    <?php else: ?>

        <?php foreach ($comments as $comment): ?>

            <div class="comment-card">

                <strong><?= htmlspecialchars($comment['name']) ?></strong>

                <p><?= nl2br(htmlspecialchars($comment['content'])) ?></p>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

    <?php if (!empty($_SESSION['user_id'])): ?>

        <form class="comment-form" method="post" action="?route=comment-create">

            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

            <input type="hidden" name="lesson_id"
                value="<?= (int) $lesson['id'] ?>">

            <label for="content">Plaats een opmerking</label>

            <textarea id="content" name="content"
                maxlength="1000" rows="4"
                placeholder="Schrijf hier je opmerking..." required></textarea>

            <button type="submit">Opmerking plaatsen</button>

        </form>

    <?php endif; ?>

</section>

<p>
    <a class="button button-secondary" href="?route=lessons">
        Terug naar lessen
    </a>
</p>
