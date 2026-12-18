<h1>Карточка пользователя</h1>
<p>ID: <?= e($user->getId()) ?></p>
<p>Имя: <?= e($user->getName()) ?></p>
<p>Email: <?= e($user->getEmail()) ?></p>

<h2>Записи пользователя на курсы</h2>
<?php if ($enrollments): ?>
    <ul>
    <?php foreach ($enrollments as $enrollment): ?>
        <li>
            Запись №<?= e($enrollment->getId()) ?> |
            Курс ID: <a href="?action=course_show&id=<?= e($enrollment->getCourseId()) ?>">#<?= e($enrollment->getCourseId()) ?></a> |
            Статус: <strong><?= e($enrollment->getStatus()) ?></strong> |
            Дата: <?= e($enrollment->getEnrolledAt()) ?>
        </li>
    <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>Пользователь пока не записан ни на один курс.</p>
<?php endif; ?>

<p><a href="?action=enroll_create">Записать на курс</a> | <a href="index.php">Назад к списку</a></p>
