<?php
header('Content-Type: text/html; charset=UTF-8');

// ВАЛИДАЦИЯ
$errors = false;

// 1. ФИО
if (empty($_POST['name']) || !preg_match('/^[А-Яа-яA-Za-z ]+$/u', $_POST['name'])) {
    setcookie('name_error', '1', 0); // Кука ошибки (до конца сессии)
    $errors = true;
}
// Сохраняем значение в куку на месяц, чтобы оно не стерлось при ошибке
setcookie('name_value', $_POST['name'], time() + 30 * 24 * 60 * 60);

// 2. Телефон
if (empty($_POST['phone']) || !preg_match('/^\+?[0-9]{10,15}$/', $_POST['phone'])) {
    setcookie('phone_error', '1', 0);
    $errors = true;
}
setcookie('phone_value', $_POST['phone'], time() + 30 * 24 * 60 * 60);

// 3. Email
if (empty($_POST['email']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    setcookie('email_error', '1', 0);
    $errors = true;
}
setcookie('email_value', $_POST['email'], time() + 30 * 24 * 60 * 60);

// 4. Дата рождения
if (empty($_POST['birthday'])) {
    setcookie('birthday_error', '1', 0);
    $errors = true;
}
setcookie('birthday_value', $_POST['birthday'], time() + 30 * 24 * 60 * 60);

// 5. Пол
if (empty($_POST['gender']) || !in_array($_POST['gender'], ['M', 'F'])) {
    setcookie('gender_error', '1', 0);
    $errors = true;
}
setcookie('gender_value', $_POST['gender'], time() + 30 * 24 * 60 * 60);

// 6. Языки
if (empty($_POST['languages']) || !is_array($_POST['languages'])) {
    setcookie('languages_error', '1', 0);
    $errors = true;
} else {
    // Сохраняем выбранные языки как строку через запятую
    setcookie('languages_value', implode(',', $_POST['languages']), time() + 30 * 24 * 60 * 60);
}

// 7. Биография
if (empty($_POST['biography'])) {
    setcookie('biography_error', '1', 0);
    $errors = true;
}
setcookie('biography_value', $_POST['biography'], time() + 30 * 24 * 60 * 60);

// 8. Контракт (в index.php мы назвали его contract, а в куках ждем check)
if (empty($_POST['contract'])) {
    setcookie('contract_error', '1', 0);
    $errors = true;
}
setcookie('contract_value', isset($_POST['contract']) ? '1' : '0', time() + 30 * 24 * 60 * 60);


// Если есть хоть одна ошибка — редирект назад на форму
if ($errors) {
    header('Location: index.php');
    exit();
}


// ЗАПИСЬ В БАЗУ ДАННЫХ (если ошибок нет)
$user = 'u82272';
$pass = '9438423';
$db_name = 'u82272';
$host = 'localhost';

try {
    $db = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $stmt = $db->prepare("INSERT INTO application (name, phone, email, birthday, gender, biography) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['name'],
        $_POST['phone'],
        $_POST['email'],
        $_POST['birthday'],
        $_POST['gender'],
        $_POST['biography']
    ]);

    $appId = $db->lastInsertId();
    $stmt2 = $db->prepare("INSERT INTO application_languages (application_id, language_id) VALUES (?, ?)");

    foreach ($_POST['languages'] as $langId) {
        $stmt2->execute([$appId, $langId]);
    }

} catch (PDOException $e) {
    // В реальном проекте лучше писать ошибку в лог, а не выводить на экран
    print('Ошибка сохранения: ' . $e->getMessage());
    exit();
}

// УСПЕШНОЕ ЗАВЕРШЕНИЕ
// Ставим куку успеха на сессию
setcookie('save', '1', 0);

// Сохраняем данные на ГОД (для автозаполнения в будущем)
$year = time() + 365 * 24 * 60 * 60;
setcookie('name_value', $_POST['name'], $year);
setcookie('phone_value', $_POST['phone'], $year);
setcookie('email_value', $_POST['email'], $year);
setcookie('birthday_value', $_POST['birthday'], $year);
setcookie('gender_value', $_POST['gender'], $year);
setcookie('biography_value', $_POST['biography'], $year);
setcookie('languages_value', implode(',', $_POST['languages']), $year);
setcookie('contract_value', '1', $year);

// Редирект на главную
header('Location: index.php');
exit();