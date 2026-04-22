<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Результат регистрации</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="result-card">
            <?php
            // Проверяем, была ли отправлена форма методом POST
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                
                // Валидация email
                if (!isset($_POST['email']) || empty(trim($_POST['email']))) {
                    echo '<div class="error-message">';
                    echo '<h2>Ошибка!</h2>';
                    echo '<p>Поле "Email" обязательно для заполнения.</p>';
                    echo '<a href="index.php" class="back-link">Вернуться к форме</a>';
                    echo '</div>';
                    exit;
                }
                
                // Валидация password
                if (!isset($_POST['password']) || empty(trim($_POST['password']))) {
                    echo '<div class="error-message">';
                    echo '<h2>Ошибка!</h2>';
                    echo '<p>Поле "Пароль" обязательно для заполнения.</p>';
                    echo '<a href="index.php" class="back-link">Вернуться к форме</a>';
                    echo '</div>';
                    exit;
                }
                
                // Валидация длины пароля
                if (strlen($_POST['password']) < 6) {
                    echo '<div class="error-message">';
                    echo '<h2>Ошибка!</h2>';
                    echo '<p>Пароль должен содержать не менее 6 символов.</p>';
                    echo '<a href="index.php" class="back-link">Вернуться к форме</a>';
                    echo '</div>';
                    exit;
                }
                
                // Если все проверки пройдены, выводим успешный результат
                $name = htmlspecialchars($_POST['name'] ?? 'Гость');
                $email = htmlspecialchars($_POST['email']);
                $gender = htmlspecialchars($_POST['gender'] ?? 'не указан');
                
                $gender_text = '';
                switch($gender) {
                    case 'male': $gender_text = 'Мужской'; break;
                    case 'female': $gender_text = 'Женский'; break;
                    case 'other': $gender_text = 'Другой'; break;
                    default: $gender_text = 'не указан';
                }
                
                echo '<div class="success-message">';
                echo '<h2>Регистрация успешно завершена!</h2>';
                echo '<div class="user-data">';
                echo '<p><strong>Имя:</strong> ' . $name . '</p>';
                echo '<p><strong>Email:</strong> ' . $email . '</p>';
                echo '<p><strong>Пол:</strong> ' . $gender_text . '</p>';
                echo '<p><strong>Пароль:</strong> ••••••••</p>';
                echo '</div>';
                echo '<a href="index.php" class="back-link">Вернуться на главную</a>';
                echo '</div>';
                
            } else {
                // Если кто-то зашел напрямую на action.php
                header('Location: index.php');
                exit;
            }
            ?>
        </div>
    </div>
</body>
</html>
