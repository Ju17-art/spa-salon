<?php
require_once 'functions.php';

if (getCurrentUser()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (!existsUser($login)) {
        $error = 'Пользователь не найден';
    } elseif (!checkPassword($login, $password)) {
        $error = 'Неверный пароль';
    } else {
        $_SESSION['user'] = $login;
        $_SESSION['login_time'] = time();
        header('Location: lk.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход - SPA салон "Релакс"</title>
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
            <h2 class="form-title">Вход на сайт</h2>
            
            <?php if ($error): ?>
                <div class="message message-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <!-- Форма как в юните -->
            <form method="post">
                <div class="form-group">
                    <input name="login" type="text" placeholder="Логин" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <input name="password" type="password" placeholder="Пароль" class="form-input" required>
                </div>
                
                <input name="submit" type="submit" value="Войти" class="form-submit">
            </form>
            
            <div class="form-links">
                <a href="reg.php" class="form-link">Регистрация</a> | 
                <a href="index.php" class="form-link">На главную</a>
            </div>
        </div>
    </div>
</body>
</html>