<?php
// 1. Подключение к БД для выпадающего списка
$user = 'u82272';
$pass = '9438423';
$db_name = 'u82272';
$host = 'localhost';

try {
    $db = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    $langs_query = $db->query("SELECT id, name FROM languages ORDER BY id ASC");
    $languages = $langs_query->fetchAll();
} catch (PDOException $e) {
    print('Ошибка подключения к БД: ' . $e->getMessage());
    exit();
}

// 2. Читаем сообщения об успехе
$messages = [];
if (!empty($_COOKIE['save'])) {
    setcookie('save', '', 100000); // Удаляем, чтобы не висело вечно
    $messages[] = '<div style="background-color: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 5px; text-align: center; border: 1px solid #c3e6cb;">Данные успешно сохранены!</div>';
}

// 3. Собираем ошибки по каждому полю (из Cookies)
$errors = [];
$fields = ['name', 'phone', 'email', 'birthday', 'gender', 'languages', 'biography', 'contract'];
foreach ($fields as $field) {
    if (!empty($_COOKIE[$field . '_error'])) {
        $errors[$field] = true;
        setcookie($field . '_error', '', 100000); // Стираем ошибку после прочтения
    }
}

// 4. Читаем ранее введенные значения из Cookies (для автозаполнения)
$values = [];
foreach ($fields as $field) {
    $values[$field] = empty($_COOKIE[$field . '_value']) ? '' : $_COOKIE[$field . '_value'];
}

// Особая обработка для массива языков (в куках хранится строка через запятую)
$selected_languages = [];
if (!empty($_COOKIE['languages_value'])) {
    $selected_languages = explode(',', $_COOKIE['languages_value']);
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <title>Задание 4 — Сохранение с Cookies</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Стили для визуальной индикации ошибок */
        .error { border: 2px solid red !important; background-color: #fff0f0; }
        .error-label { color: red; font-weight: bold; }
        .error-text { color: red; font-size: 0.85em; display: block; margin-top: 5px; }
    </style>
</head>
<body>
<header>
    <div class="container">
        <div id="site-name">Задание №4: Валидация и Cookies</div>
    </div>
</header>

<div class="content">
    <div class="content-wrapper">
        <h2>Форма обратной связи</h2>

        <!-- Вывод сообщений об успехе -->
        <?php foreach ($messages as $message) echo $message; ?>

        <form action="form.php" method="POST">

            <fieldset>
                <legend>Контактные данные</legend>
                <label <?php if (isset($errors['name'])) echo 'class="error-label"'; ?>>
                    ФИО:
                    <input type="text" name="name" placeholder="Введите ФИО"
                           value="<?= htmlspecialchars($values['name']) ?>"
                           class="<?= isset($errors['name']) ? 'error' : '' ?>">
                </label>
                <?php if (isset($errors['name'])) echo '<span class="error-text">Введите корректное ФИО (буквы и пробелы)</span>'; ?>
                <br><br>

                <label <?php if (isset($errors['phone'])) echo 'class="error-label"'; ?>>
                    Телефон:
                    <input type="tel" name="phone" placeholder="+7 (999) 000-00-00"
                           value="<?= htmlspecialchars($values['phone']) ?>"
                           class="<?= isset($errors['phone']) ? 'error' : '' ?>">
                </label>
                <?php if (isset($errors['phone'])) echo '<span class="error-text">Некорректный формат телефона</span>'; ?>
                <br><br>

                <label <?php if (isset($errors['email'])) echo 'class="error-label"'; ?>>
                    E-mail:
                    <input type="email" name="email" placeholder="example@mail.ru"
                           value="<?= htmlspecialchars($values['email']) ?>"
                           class="<?= isset($errors['email']) ? 'error' : '' ?>">
                </label>
                <?php if (isset($errors['email'])) echo '<span class="error-text">Введите валидный Email</span>'; ?>
            </fieldset>

            <br>
            <fieldset>
                <legend>Основная информация</legend>
                <label <?php if (isset($errors['birthday'])) echo 'class="error-label"'; ?>>
                    Дата рождения:
                    <input type="date" name="birthday"
                           value="<?= htmlspecialchars($values['birthday']) ?>"
                           class="<?= isset($errors['birthday']) ? 'error' : '' ?>">
                </label>
                <br><br>

                <label <?php if (isset($errors['gender'])) echo 'class="error-label"'; ?>>Пол:</label>
                <label>
                    <input type="radio" name="gender" value="M" <?= ($values['gender'] == 'M') ? 'checked' : '' ?>> Мужской
                </label>
                <label>
                    <input type="radio" name="gender" value="F" <?= ($values['gender'] == 'F') ? 'checked' : '' ?>> Женский
                </label>
                <?php if (isset($errors['gender'])) echo '<span class="error-text">Выберите пол</span>'; ?>
            </fieldset>

            <br>
            <fieldset>
                <legend>Профессиональные интересы</legend>
                <label <?php if (isset($errors['languages'])) echo 'class="error-label"'; ?>>Любимый язык программирования:</label>
                <br>
                <select name="languages[]" multiple="multiple" size="10"
                        class="<?= isset($errors['languages']) ? 'error' : '' ?>">
                    <?php foreach ($languages as $lang): ?>
                        <option value="<?= $lang['id'] ?>"
                                <?= (in_array($lang['id'], $selected_languages)) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($lang['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['languages'])) echo '<span class="error-text">Выберите хотя бы один язык</span>'; ?>
            </fieldset>

            <br>
            <fieldset>
                <legend>Дополнительно</legend>
                <label <?php if (isset($errors['biography'])) echo 'class="error-label"'; ?>>Биография:</label>
                <br>
                <textarea name="biography" placeholder="Расскажите о себе"
                          class="<?= isset($errors['biography']) ? 'error' : '' ?>"><?= htmlspecialchars($values['biography']) ?></textarea>
                <?php if (isset($errors['biography'])) echo '<span class="error-text">Заполните биографию</span>'; ?>
            </fieldset>

            <br>
            <label <?php if (isset($errors['contract'])) echo 'class="error-label"'; ?>>
                <input name="contract" type="checkbox" value="1" <?= ($values['contract'] == '1') ? 'checked' : '' ?>>
                С контрактом ознакомлен(а)
            </label>
            <?php if (isset($errors['contract'])) echo '<span class="error-text">Необходимо ваше согласие</span>'; ?>

            <br><br>
            <input type="submit" value="Сохранить">
        </form>
    </div>
</div>

<footer class="footer1">
    Задание 4 — Шаршак Артём
</footer>
</body>
</html>