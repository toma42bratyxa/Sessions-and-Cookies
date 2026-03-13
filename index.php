<?php
require_once 'functions.php';
$user = getCurrentUser();
$birthday = $_COOKIE['birthday'] ?? null;
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>SPA-салон "Нежность"</title>
    <style>
        body { font-family: 'Georgia', serif; margin: 0; padding: 0; background: #fffcfc; }
        header { background: #d4a373; color: white; padding: 15px; display: flex; justify-content: space-between; align-items: center; }
        .content { max-width: 900px; margin: 20px auto; padding: 20px; }
        .promo { background: #faedcd; border: 2px dashed #d4a373; padding: 15px; margin-bottom: 20px; }
        .services { display: flex; gap: 20px; flex-wrap: wrap; }
        .card { width: 200px; border: 1px solid #ddd; padding: 10px; background: white; }
        .card img { width: 100%; border-radius: 5px; }
    </style>
</head>
<body>

<header>
    <h1>SPA-Салон "Нежность"</h1>
    <div>
        <?php if ($user): ?>
            Привет, <strong><?=$user?></strong>! | <a href="logout.php" style="color: white;">Выход</a>
        <?php else: ?>
            <a href="login.php" style="color: white;">Войти</a>
        <?php endif; ?>
    </div>
</header>

<div class="content">
    <?php if ($user): ?>
        <div class="promo">
            <h3>🎁 Ваша персональная акция!</h3>
            <p>Скидка 15% на массаж камнями!</p>
            <p>До конца действия скидки осталось: <strong><?=getDiscountTime()?></strong></p>
        </div>

        <?php if ($birthday): 
            $days = getDaysToBirthday($birthday);
            if ($days === 0): ?>
                <div class="promo" style="background: #ffccd5;">
                    <h3>🎂 С днем рождения!</h3>
                    <p>Дарим вам персональную скидку 5% на все услуги!</p>
                </div>
            <?php else: ?>
                <p>До вашего дня рождения осталось дней: <strong><?=$days?></strong></p>
            <?php endif; ?>
        <?php endif; ?>
    <?php endif; ?>

    <h2>Наши услуги</h2>
    <div class="services">
        <div class="card">
            <img src="https://via.placeholder.com/200x150?text=Massage" alt="Массаж">
            <h4>Классический массаж</h4>
            <p>2500 руб.</p>
        </div>
        <div class="card">
            <img src="https://via.placeholder.com/200x150?text=Sauna" alt="Сауна">
            <h4>Кедровая бочка</h4>
            <p>1500 руб.</p>
        </div>
        <div class="card">
            <img src="https://via.placeholder.com/200x150?text=Facial" alt="Уход">
            <h4>Уход за лицом</h4>
            <p>3000 руб.</p>
        </div>
    </div>
</div>

</body>
</html>