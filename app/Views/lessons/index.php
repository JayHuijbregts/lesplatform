
<?php
/** @var array $lessons */
/** @var string $pageTitle */
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Lesplatform</h1>
    </header>

    <main>
        <h2>Lessenoverzicht</h2>

        <?php if (empty($lessons)): ?>
            <p>Er zijn nog geen lessen beschikbaar.</p>
        <?php else: ?>
            <?php foreach ($lessons as $lesson): ?>
                <article>

        <h3>
        <a href="?route=lesson-detail&id=<?= (int) $lesson['id'] ?>">
        <?= htmlspecialchars($lesson['title']) ?>
         </a>
        </h3>

                    <p><?= htmlspecialchars($lesson['description']) ?></p>

        <?php if (($_SESSION['user_role'] ?? '') === 'teacher'): ?>
           <p>
         <a href="?route=lesson-edit&id=<?= (int) $lesson['id'] ?>">
            Les aanpassen
         </a>
            </p>
        <?php endif; ?>

                </article>
            <?php endforeach; ?>
        <?php endif; ?>

        <p><a href="?route=home">Terug naar home</a></p>
    </main>
</body>
</html>

