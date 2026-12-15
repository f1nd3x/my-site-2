<!-- app/Views/users/index.php -->
<h1>Список пользователей</h1>
<p><a href="?action=create">Добавить пользователя</a></p>
<ul>
<?php foreach ($users as $user): ?>
    <li>
        <a href="?action=show&id=<?= e($user->getId()) ?>">
            <?= e($user->getName()) ?>
        </a> — <?= e($user->getEmail()) ?>
    </li>
<?php endforeach; ?>
</ul>
