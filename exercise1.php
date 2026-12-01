<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Задание 1</title>
</head>
<body>
    <h1>Генератор таблицы умножения</h1>

    <form method="GET">
        <label for="n">Выберите число: </label>

        <select name="n" id="n">
            <?php for ($i = 2; $i <= 9; $i++): ?>
                <option value="<?= $i ?>"><?= $i ?></option>
            <?php endfor; ?>
        </select>

        <button type="submit">Показать</button>
    </form>

    <?php if (isset($_GET['n'])): ?>

        <?php $n = (int)$_GET['n']; ?>

        <h2>таблица умножения на <?= $n ?></h2>

        <table border="1" cellpadding="8">
            <tr>
                <th>Выражение</th>
                <th>результат</th>
            </tr>

            <?php for ($i = 1; $i <= 10; $i++): ?>
                <?php $result = $n * $i; ?>

                <tr <?php if ($result % 2 == 0): ?>style="background:#ffe9d2"<?php endif; ?>>
                    <td><?= $n ?> * <?= $i ?></td>
                    <td><?= $result ?></td>
                </tr>
            <?php endfor; ?>
        </table>

    <?php else: ?>
        <p>Выберите число и нажмите "Показать"</p>
    <?php endif; ?>
</body>
</html>