<?php
require_once 'functions.php';

// Проверяем авторизацию
$currentUser = getCurrentUser();
if (!$currentUser) {
    header('Location: login.php');
    exit;
}

// Получаем данные пользователя
$birthday = getUserBirthday($currentUser);
$timeLeft = getTimeUntilDiscountEnds();

// Информация о дне рождения
$birthdayInfo = '';
if ($birthday) {
    if (isBirthdayToday($birthday)) {
        $birthdayInfo = '🎉 Сегодня ваш день рождения! Поздравляем! Для вас 5% дополнительная скидка на все услуги!';
    } else {
        $days = getDaysUntilBirthday($birthday);
        $birthdayInfo = "До дня рождения: $days дней";
    }

    $birthdayDiscount = getBirthdayDiscount($currentUser);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет - SPA салон "Релакс"</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Розовая ШАПКА -->
    <header class="site-header">
        <div class="header-content">
            <a href="index.php" class="site-title">SPA салон "Релакс"</a>
            <div class="user-welcome">
                <span class="user-name">Привет, <?php echo htmlspecialchars($currentUser); ?>!</span>
                <a href="logout.php" class="logout-btn">Выйти</a>
            </div>
        </div>
    </header>
    
    <!-- Основной контент -->
    <div class="container">
        <!-- Баннер скидки -->
        <div class="discount-banner">
            <h2>Ваша скидка 15%</h2>
            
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
        </div>

        <table class="services-table">
            <tr>
                <!-- Услуга 1 -->
        <td>
            <div class="service-name">Массаж спины</div>
            
            <div class="price-container">
                <div class="old-price">2000 руб.</div>
                <div class="service-price">
                    <?php echo calculateDiscountPrice(2000, true, $birthdayDiscount); ?> руб.
                </div>
                <div class="lk-discount-text">
                    <?php echo $birthdayDiscount ? 'Скидка 20% (15% + 5%)' : 'Скидка 15%'; ?>
                </div>
            </div>
                    <img src="/jpg/5.jpg" alt="Массаж" class="service-image">
                </td>
                
                <!-- Услуга 2 -->
                <td>
                    <div class="service-name">SPA для лица</div>
                    <div class="price-container">
                <div class="old-price">2500 руб.</div>
                <div class="service-price">
                    <?php echo calculateDiscountPrice(2500, true, $birthdayDiscount); ?> руб.
                </div>
                <div class="lk-discount-text">
                    <?php echo $birthdayDiscount ? 'Скидка 20% (15% + 5%)' : 'Скидка 15%'; ?>
                </div>
                    </div>
                    <img src="/jpg/6.jpg" alt="SPA для лица" class="service-image">
                </td>
                
                <!-- Услуга 3 -->
                <td>
                    <div class="service-name">Ароматерапия</div>
                    <div class="price-container">
                <div class="old-price">1800 руб.</div>
                <div class="service-price">
                    <?php echo calculateDiscountPrice(1800, true, $birthdayDiscount); ?> руб.
                </div>
                <div class="lk-discount-text">
                    <?php echo $birthdayDiscount ? 'Скидка 20% (15% + 5%)' : 'Скидка 15%'; ?>
                </div>
                    </div>
                    <img src="/jpg/7.jpg" alt="Ароматерапия" class="service-image">
                </td>
                
                <!-- Услуга 4 -->
                <td>
                    <div class="service-name">Обертывание</div>
                    <div class="price-container">
                <div class="old-price">2200 руб.</div>
                <div class="service-price">
                    <?php echo calculateDiscountPrice(2200, true, $birthdayDiscount); ?> руб.
                </div>
                <div class="lk-discount-text">
                    <?php echo $birthdayDiscount ? 'Скидка 20% (15% + 5%)' : 'Скидка 15%'; ?>
                </div>
                    </div>
                    <img src="/jpg/8.jpg" alt="Обертывание" class="service-image">
                </td>
            </tr>
        </table>

        <hr class="divider">
        
        <div class="promotions">
            
            <div class="promo-item">
                <span class="service-name">Приехали раньше записи? Для вас зеленый чай с конфетами без сахара бесплатно!</span>
            </div>
            
            <div class="promo-item">
                <span class="service-name">При заказе комплекса из 10 массажей спины - ролик в подарок!</span>
            </div>
            
            <div class="promo-item">
                <span class="service-name">Каждый понедельник месяца - розыгрыш! Не забудьте взять билетик на ресепшн!</span>
            </div>
            
            <div class="promo-item">
                <span class="service-name">Новая услуга - массаж горячими камнями! Для первых 10 клиентов:</span><br>
                <span class="old-price">8000 руб.</span>
                <span class="new-price">6800 руб.</span>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="index.php" class="nav-link" style="display: inline-block;">Вернуться на главную</a>
        </div>
    </div>
    
    <!-- JavaScript для таймера -->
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
</body>
</html>