<?php
session_start();

// ГЛАВНЫЕ ФУНКЦИИ ИЗ ЗАДАНИЯ

// 1. Возвращает массив всех пользователей и хэшей их паролей

function getUsersList() {
    $users = [];
    if (file_exists('users.txt')) {
        $lines = file('users.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $data = explode('|', $line);
            if (count($data) >= 3) {
                $users[] = [
                    'login' => $data[0],
                    'password' => $data[1],  // хэш пароля
                    'birthday' => $data[2]
                ];
            }
        }
    }
    return $users;
}

// 2. Проверяет, существует ли пользователь с указанным логином

function existsUser($login) {
    $users = getUsersList();
    foreach ($users as $user) {
        if ($user['login'] === $login) {
            return true;
        }
    }
    return false;
}

// 3. Проверяет логин и пароль

function checkPassword($login, $password) {
    $users = getUsersList();
    foreach ($users as $user) {
        if ($user['login'] === $login) {
            return password_verify($password, $user['password']);
        }
    }
    return false;
}

// 4. Возвращает имя вошедшего пользователя или null

function getCurrentUser() {
    return $_SESSION['user'] ?? null;
}

// ВСПОМОГАТЕЛЬНЫЕ ФУНКЦИИ (для реализации задания)

// Добавляет нового пользователя

function addUser($login, $password, $birthday) {
    if (existsUser($login)) {
        return false;
    }
    
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $data = "$login|$hash|$birthday" . PHP_EOL;
    
    return file_put_contents('users.txt', $data, FILE_APPEND) !== false;
}

// Получает день рождения пользователя

function getUserBirthday($login) {
    $users = getUsersList();
    foreach ($users as $user) {
        if ($user['login'] === $login) {
            return $user['birthday'];
        }
    }
    return null;
}

// Расчет времени до окончания скидки (24 часа с момента входа)

function getTimeUntilDiscountEnds() {
    if (!isset($_SESSION['login_time'])) {
        $_SESSION['login_time'] = time();
    }
    
    $endTime = $_SESSION['login_time'] + 86400; // 24 часа в секундах
    $remaining = $endTime - time();
    
    if ($remaining < 0) {
        $remaining = 0;
    }
    
    return [
        'hours' => floor($remaining / 3600),
        'minutes' => floor(($remaining % 3600) / 60),
        'seconds' => $remaining % 60,
        'total_seconds' => $remaining
    ];
}

// Проверяет, сегодня ли день рождения

function isBirthdayToday($birthday) {
    return date('m-d') === date('m-d', strtotime($birthday));
}

// Считает дни до дня рождения

function getDaysUntilBirthday($birthday) {
    $today = new DateTime();
    $birthDate = new DateTime($birthday);
    
    // Устанавливаем текущий год
    $birthDate->setDate($today->format('Y'), $birthDate->format('m'), $birthDate->format('d'));
    
    // Если день рождения уже прошел в этом году
    if ($birthDate < $today) {
        $birthDate->modify('+1 year');
    }
    
    $interval = $today->diff($birthDate);
    return $interval->days;
}

// Получает скидку на день рождения (5%)

function getBirthdayDiscount($login) {
    $birthday = getUserBirthday($login);
    if (!$birthday) {
        return false;
    }
    return isBirthdayToday($birthday);
}

// Рассчитывает цену со скидкой

function calculateDiscountPrice($price, $hasDiscount = false, $birthdayDiscount = false) {
    if (!$hasDiscount) return $price;
    return $price * ($birthdayDiscount ? 0.80 : 0.85);
}
?>