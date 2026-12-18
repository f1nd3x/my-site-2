<h1>Записать пользователя на курс</h1>
<?php foreach ($errors as $error): ?>
    <p style="color: red;"><?= e($error) ?></p>
<?php endforeach; ?>
<form method="post" action="?action=enroll_create">
    <label>Пользователь:
        <select name="user_id" required>
            <?php foreach ($usersList as $u): ?>
                <option value="<?= e($u->getId()) ?>"><?= e($u->getName()) ?> (<?= e($u->getEmail()) ?>)</option>
            <?php endforeach; ?>
        </select>
    </label><br><br>
    <label>Курс:
        <select name="course_id" required>
            <?php foreach ($coursesList as $c): ?>
                <option value="<?= e($c->getId()) ?>"><?= e($c->getTitle()) ?></option>
            <?php endforeach; ?>
        </select>
    </label><br><br>
    <button type="submit">Записать</button>
</form>
<p><a href="index.php">Назад к пользователям</a></p>
