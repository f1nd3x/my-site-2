<!-- app/Views/users/create.php -->
<h1>Добавить пользователя</h1>
<?php foreach ($errors as $error): ?>
    <p><?= e($error) ?></p>
<?php endforeach; ?>
<form method="post" action="?action=create">
    <label>Имя <input name="name" required></label><br>
    <label>Email <input type="email" name="email" required></label><br>
    <button type="submit">Сохранить</button>
</form>
