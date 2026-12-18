<h1>Добавить курс</h1>
<?php foreach ($errors as $error): ?>
    <p style="color: red;"><?= e($error) ?></p>
<?php endforeach; ?>
<form method="post" action="?action=course_create">
    <label>Название: <input name="title" required></label><br><br>
    <label>Описание:<br><textarea name="description" rows="4" cols="40"></textarea></label><br><br>
    <label>Стоимость (руб.): <input type="number" step="0.01" min="0" name="price" value="0" required></label><br><br>
    <button type="submit">Сохранить курс</button>
</form>
<p><a href="?action=courses">Назад к каталогу</a></p>
