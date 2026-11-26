<?php /** @var array $lesson */ ?>
<?php /** @var string $pageTitle */ ?>
<h1><?= htmlspecialchars($lesson['title']) ?></h1>

<p><?= htmlspecialchars($lesson['description']) ?></p>

<div>
    <?= nl2br(htmlspecialchars($lesson['content'])) ?>
</div>

<p><a href="?route=lessons">Terug naar lessen</a></p>
