<?php /** @var array $lessons */ ?>

<h1>Lessenoverzicht</h1>

<p>Bekijk hier alle beschikbare lessen.</p>

<?php if (($_SESSION['user_role'] ?? '') === 'teacher'): ?>

    <p>
        <a class="button" href="?route=lesson-create">
            Les toevoegen
        </a>
    </p>

<?php endif; ?>

<?php if (empty($lessons)): ?>

    <p>Er zijn nog geen lessen beschikbaar.</p>

<?php else: ?>

    <div class="lesson-list">

        <?php foreach ($lessons as $lesson): ?>

            <article class="lesson-card">

                <h2><?= htmlspecialchars($lesson['title']) ?></h2>

                <p><?= htmlspecialchars($lesson['description']) ?></p>

                <div class="card-actions">

                    <a class="button"
                        href="?route=lesson-detail&id=<?= (int) $lesson['id'] ?>">
                        Les bekijken
                    </a>

                    <?php if (($_SESSION['user_role'] ?? '') === 'teacher'): ?>

                        <a class="button button-secondary"
                            href="?route=lesson-edit&id=<?= (int) $lesson['id'] ?>">
                            Les aanpassen
                        </a>

                        <form method="post" action="?route=lesson-delete"
                            onsubmit="return confirm('Weet je zeker dat je deze les wilt verwijderen?');">

                            <input type="hidden" name="csrf_token"
                                value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

                            <input type="hidden" name="id"
                                value="<?= (int) $lesson['id'] ?>">

                            <button class="button-danger" type="submit">
                                Les verwijderen
                            </button>

                        </form>

                    <?php endif; ?>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

<?php endif; ?>
