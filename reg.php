<?php
require_once 'functions.php';

if (getCurrentUser()) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $birthday = $_POST['birthday'] ?? '';
    
    if (empty($login) || empty($password) || empty($birthday)) {
        $error = 'Заполните все поля';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль должен быть не менее 6 символов';
    } elseif (existsUser($login)) {
        $error = 'Пользователь с таким логином уже существует';
    } else {

        if (addUser($login, $password, $birthday)) {
            $success = 'Регистрация успешна. Добро пожаловать!';
        } else {
            $error = 'Ошибка при регистрации';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация - SPA салон "Релакс"</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="header-content">
            
            <a href="index.php" class="site-title">SPA салон "Релакс"</a>
            
            <nav class="main-nav">
                <a href="index.php" class="nav-link">Главная</a>
                <a href="login.php" class="nav-link">Вход</a>
                <a href="reg.php" class="nav-link">Регистрация</a>
            </nav>
        </div>
    </header>
    
    <div class="container">
        <div class="form-container">
            <h2 class="form-title">Регистрация</h2>
            
            <?php if ($error): ?>
                <div class="message message-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="message message-success">
                    <?php echo htmlspecialchars($success); ?>
                    <div style="text-align: center; margin-top: 15px;">
                        <a href="login.php" class="form-link">Войти</a>
                    </div>
                </div>
            <?php else: ?>
                
                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Логин:</label>
                        <input type="text" name="login" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Пароль (минимум 6 символов):</label>
                        <input type="password" name="password" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Дата рождения:</label>
                        <input type="date" name="birthday" class="form-input" required>
                    </div>
                    
                    <button type="submit" name="submit" class="form-submit">Зарегистрироваться</button>
                </form>
                
                <div class="form-links">
                    <a href="login.php" class="form-link">Войти</a> | 
                    <a href="index.php" class="form-link">На главную</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>