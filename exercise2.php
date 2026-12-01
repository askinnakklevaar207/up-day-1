<?php

$name = "";
$age = 0;
$language = "";
$agree = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $age = (int)($_POST['age'] ?? 0);
    $language = $_POST['language'] ?? '';
    $agree = isset($_POST['agree']);

    if ($name === '') {
        $errors[] = "Укажите ФИО.";
    }

    if ($age < 14) {
        $errors[] = "Возраст не указан или меньше 14 лет.";
    }

    if ($language === '') {
        $errors[] = "Выберите любимый язык программирования.";
    }

    if (!$agree) {
        $errors[] = "Без согласия анкета не принимается.";
    }
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Анкета абитуриента</title>
</head>
<body>

<h1>Анкета абитуриента</h1>

<form method="POST">
    <p>
        <label for="name">ФИО:</label><br>
        <input type="text" name="name" id="name" value="<?= htmlspecialchars($name) ?>">
    </p>

    <p>
        <label for="age">Возраст:</label><br>
        <input type="number" name="age" id="age" value="<?= htmlspecialchars($age) ?>">
    </p>

    <p>
        <label for="language">Любимый язык программирования:</label><br>
        <select name="language" id="language">
            <option value="">— выберите язык —</option>
            <option value="PHP" <?php if ($language === 'PHP') echo 'selected'; ?>>PHP</option>
            <option value="Python" <?php if ($language === 'Python') echo 'selected'; ?>>Python</option>
            <option value="JavaScript" <?php if ($language === 'JavaScript') echo 'selected'; ?>>JavaScript</option>
            <option value="C++" <?php if ($language === 'C++') echo 'selected'; ?>>C++</option>
        </select>
    </p>

    <p>
        <label>
            <input type="checkbox" name="agree" <?php if ($agree) echo 'checked'; ?>>
            Согласен на обработку данных
        </label>
    </p>

    <button type="submit">Отправить</button>
</form>

<?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>

    <?php if (count($errors) > 0): ?>

        <?php foreach ($errors as $error): ?>
            <p style="color:red"><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>

    <?php else: ?>

        <div style="border:1px solid #333; padding:15px; max-width:400px;">
            <h2>Анкета принята!</h2>
            <p>Имя: <?= htmlspecialchars($name) ?></p>
            <p>Возраст: <?= htmlspecialchars($age) ?></p>
            <p>Любимый язык: <?= htmlspecialchars($language) ?></p>

            <?php if ($language === 'PHP'): ?>
                <p>Отличный выбор!</p>
            <?php endif; ?>
        </div>

    <?php endif; ?>

<?php endif; ?>

</body>
</html>