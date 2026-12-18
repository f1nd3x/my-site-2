<p><a href="index.php">Пользователи</a> | <a href="?action=courses">Курсы</a> | <a href="?action=enroll_create">Записать на курс</a></p>
<h1>Каталог курсов</h1>
<p><a href="?action=course_create">Добавить курс</a></p>
<?php foreach ($courses as $course): ?>
    <article>
        <h2><a href="?action=course_show&id=<?= e($course->getId()) ?>"><?= e($course->getTitle()) ?></a></h2>
        <p>Стоимость: <?= e(number_format($course->getPrice(), 2, ',', ' ')) ?> руб.</p>
    </article>
<?php endforeach; ?>
