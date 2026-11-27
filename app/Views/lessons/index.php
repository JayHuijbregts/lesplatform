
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
        <p><a href="?route=announcements">Informatiekanaal</a></p>

    <?php if (($_SESSION['user_role'] ?? '') === 'teacher'): ?>
    <p>
        <a href="?route=lesson-create">Les toevoegen</a>
    </p>
    <?php endif; ?>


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

    <form method="post" action="?route=lesson-delete"
       onsubmit="return confirm('Weet je zeker dat je deze les wilt verwijderen?');">
       <input type="hidden" name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
       <input type="hidden" name="id"
        value="<?= (int) $lesson['id'] ?>">
       <button type="submit">Les verwijderen</button>

    </form>

        <?php endif; ?>

                </article>
            <?php endforeach; ?>
        <?php endif; ?>

        <p><a href="?route=home">Terug naar home</a></p>
    </main>
</body>
</html>

