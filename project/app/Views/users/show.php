<!-- app/Views/users/show.php -->
<h1>Карточка пользователя</h1>
<p>ID: <?= e($user->getId()) ?></p>
<p>Имя: <?= e($user->getName()) ?></p>
<p>Email: <?= e($user->getEmail()) ?></p>
<p><a href="index.php">Назад к списку</a></p>
