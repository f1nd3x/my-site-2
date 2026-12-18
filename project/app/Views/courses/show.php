<h1><?= e($course->getTitle()) ?></h1>
<p><strong>ID:</strong> <?= e($course->getId()) ?></p>
<p><strong>Описание:</strong> <?= e($course->getDescription() ?? 'Без описания') ?></p>
<p><strong>Стоимость:</strong> <?= e(number_format($course->getPrice(), 2, ',', ' ')) ?> руб.</p>
<p><strong>Дата создания:</strong> <?= e($course->getCreatedAt()) ?></p>
<p><strong>Всего записавшихся:</strong> <?= count($courseEnrollments) ?></p>
<p><a href="?action=courses">Назад к каталогу курсов</a></p>
