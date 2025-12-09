<?php
require_once 'functions.php';
$currentUser = getCurrentUser();

$birthdayDiscount = getBirthdayDiscount($currentUser);
$userHasDiscount = ($currentUser !== null);

// Получаем время для таймера (если пользователь авторизовался)
$timeLeft = $currentUser ? getTimeUntilDiscountEnds() : null;

// Получаем информацию о дне рождения (если пользователь авторизовался)
$birthdayInfo = '';
if ($currentUser) {
    $birthday = getUserBirthday($currentUser);
    if ($birthday) {
        if (isBirthdayToday($birthday)) {
            $birthdayInfo = '🎉 Сегодня ваш день рождения! Поздравляем!';
        } else {
            $days = getDaysUntilBirthday($birthday);
            $birthdayInfo = "До дня рождения: $days дней";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Главная - SPA салон "Релакс"</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
    <div class="header-content">
        <a href="index.php" class="site-title">SPA салон "Релакс"</a>
        <nav class="main-nav">
            <?php if ($currentUser): ?>
                <a href="lk.php" class="user-name">
                Личный кабинет</a>
                <a href="logout.php" class="logout-btn">Выйти</a>
            <?php else: ?>
                <a href="index.php" class="nav-link">Главная</a>
                <a href="login.php" class="nav-link">Вход</a>
                <a href="reg.php" class="nav-link">Регистрация</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
    
    <!-- Основной контент -->
    <div class="container">
        <!-- Баннер скидки -->
<div class="discount-banner">
    <h2>Ваша скидка 15%</h2>
    
    <?php if ($currentUser && $timeLeft): ?>
        <!-- Таймер и день рождения -->
        <div class="timer">
            Осталось: 
            <span id="countdown-timer">
                <?php 
                printf('%02d:%02d:%02d', 
                    $timeLeft['hours'], 
                    $timeLeft['minutes'], 
                    $timeLeft['seconds']
                ); 
                ?>
            </span>
        </div>
        
        <?php if ($birthdayInfo): ?>
            <p class="birthday-message">
                <?php echo $birthdayInfo; ?>
            </p>
        <?php endif; ?>
        
        <!-- Скрытое поле с временем окончания для JavaScript -->
        <input type="hidden" id="discount-end-time" 
               value="<?php echo $_SESSION['login_time'] + 24 * 3600; ?>">
               
    <?php else: ?>
        <!-- Для неавторизованных -->
        <p>Для получения персональной скидки <a href="login.php">Войдите</a> или <a href="reg.php">Зарегистрируйтесь</a></p>
    <?php endif; ?>
</div>
        <div class="photo-gallery">
            <img src="/jpg/1.jpg" alt="Салон 1" class="gallery-image">
            <img src="/jpg/2.jpg" alt="Салон 2" class="gallery-image">
            <img src="/jpg/3.jpg" alt="Салон 3" class="gallery-image">
            <img src="/jpg/4.jpg" alt="Салон 4" class="gallery-image">
        </div>
        
        <hr class="divider">
        
        <table class="services-table">
            <tr>
                <!-- Услуга 1 -->
                <td>
                    <div class="service-name">Массаж спины</div>
                    <?php if ($userHasDiscount): ?>
        <!-- Для авторизованных: две цены + скидка -->
        <div class="price-container">
            <div class="lk-old-price">2000 руб.</div>
            <div class="lk-new-price">
                <?php echo calculateDiscountPrice(2000, true, $birthdayDiscount); ?> руб.
            </div>
            <div class="lk-discount-text">
                Скидка <?php echo $birthdayDiscount ? '20% (15% + 5%)' : '15%'; ?>
            </div>
        </div>
    <?php else: ?>
        <!-- Для неавторизованных: одна цена -->
        <div class="service-price">2000 руб.</div>
    <?php endif; ?>
                    <img src="/jpg/5.jpg" alt="Массаж" class="service-image">
                </td>
                
                <!-- Услуга 2 -->
                <td>
                    <div class="service-name">SPA для лица</div>
                    <?php if ($userHasDiscount): ?>
        <!-- Для авторизованных: две цены + скидка -->
        <div class="price-container">
            <div class="lk-old-price">2500 руб.</div>
            <div class="lk-new-price">
                <?php echo calculateDiscountPrice(2500, true, $birthdayDiscount); ?> руб.
            </div>
            <div class="lk-discount-text">
                Скидка <?php echo $birthdayDiscount ? '20% (15%+5%)' : '15%'; ?>
            </div>
        </div>
    <?php else: ?>
        <!-- Для неавторизованных: одна цена -->
        <div class="service-price">2000 руб.</div>
    <?php endif; ?>
                    <img src="/jpg/6.jpg" alt="SPA для лица" class="service-image">
                </td>
                
                <!-- Услуга 3 -->
                <td>
                    <div class="service-name">Ароматерапия</div>
                    <?php if ($userHasDiscount): ?>
        <!-- Для авторизованных: две цены + скидка -->
        <div class="price-container">
            <div class="lk-old-price">1800 руб.</div>
            <div class="lk-new-price">
                <?php echo calculateDiscountPrice(1800, true, $birthdayDiscount); ?> руб.
            </div>
            <div class="lk-discount-text">
                Скидка <?php echo $birthdayDiscount ? '20% (15%+5%)' : '15%'; ?>
            </div>
        </div>
    <?php else: ?>
        <!-- Для неавторизованных: одна цена -->
        <div class="service-price">2000 руб.</div>
    <?php endif; ?>
                    <img src="/jpg/7.jpg" alt="Ароматерапия" class="service-image">
                </td>
                
                <!-- Услуга 4 -->
                <td>
                    <div class="service-name">Обертывание</div>
                    <?php if ($userHasDiscount): ?>
        <!-- Для авторизованных: две цены + скидка -->
        <div class="price-container">
            <div class="lk-old-price">2200 руб.</div>
            <div class="lk-new-price">
                <?php echo calculateDiscountPrice(2200, true, $birthdayDiscount); ?> руб.
            </div>
            <div class="lk-discount-text">
                Скидка <?php echo $birthdayDiscount ? '20% (15%+5%)' : '15%'; ?>
            </div>
        </div>
    <?php else: ?>
        <!-- Для неавторизованных: одна цена -->
        <div class="service-price">2000 руб.</div>
    <?php endif; ?>
                    <img src="/jpg/8.jpg" alt="Обертывание" class="service-image">
                </td>
            </tr>
        </table>

        <hr class="divider">
        
        <!-- Акции -->
        <div class="promotions">
            <h2>Акции</h2>
            
            <div class="promo-item">
                <span class="service-name">Для постоянных клиентов: 5-й маникюр подряд в подарок!</span>
            </div>
            
            <div class="promo-item">
                <span class="service-name">Комплексный SPA-уход вместе с подругой => кофе с десертом бесплатно для обеих!</span>
            </div>
            
            <div class="promo-item">
                <span class="service-name">При первом визите на любое окрашивание дарим фирменный мини-флакон ухода для волос</span>
            </div>
            
            <div class="promo-item">
                <span class="service-name">При заказе классического маникюра — покрытие гель-лаком по цене обычного</span>
            </div>
        </div>
    </div>
    
    <!-- JavaScript для таймера -->
    <?php if ($currentUser): ?>
    <script>
    function updateCountdown() {
        const endTimeElement = document.getElementById('discount-end-time');
        const timerElement = document.getElementById('countdown-timer');
        
        if (!endTimeElement || !timerElement) return;
        
        const endTime = parseInt(endTimeElement.value);
        const now = Math.floor(Date.now() / 1000);
        let remaining = endTime - now;
        
        if (remaining <= 0) {
            timerElement.textContent = '00:00:00';
            return;
        }
        
        const hours = Math.floor(remaining / 3600);
        const minutes = Math.floor((remaining % 3600) / 60);
        const seconds = remaining % 60;
        
        const formattedTime = 
            String(hours).padStart(2, '0') + ':' +
            String(minutes).padStart(2, '0') + ':' +
            String(seconds).padStart(2, '0');
        
        timerElement.textContent = formattedTime;
    }
    
    // Обновляем таймер каждую секунду
    if (document.getElementById('countdown-timer')) {
        updateCountdown();
        setInterval(updateCountdown, 1000);
    }
    </script>
    <?php endif; ?>
</body>
</html>