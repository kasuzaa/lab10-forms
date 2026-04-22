<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Калькулятор</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="calculator-card">
            <h1>Калькулятор</h1>
            
            <?php
            // Переменные для сохранения введённых значений
            $num1 = isset($_POST['num1']) ? $_POST['num1'] : '';
            $num2 = isset($_POST['num2']) ? $_POST['num2'] : '';
            $result = null;
            $error = null;
            
            // Обработка формы
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['operation'])) {
                
                // Проверяем, что поля не пустые и являются числами
                if ($num1 !== '' && $num2 !== '' && is_numeric($num1) && is_numeric($num2)) {
                    $num1_val = (float)$num1;
                    $num2_val = (float)$num2;
                    $operation = $_POST['operation'];
                    
                    // Выполняем действие в зависимости от нажатой кнопки
                    switch ($operation) {
                        case 'add':
                            $result = $num1_val + $num2_val;
                            $op_symbol = '+';
                            break;
                        case 'subtract':
                            $result = $num1_val - $num2_val;
                            $op_symbol = '-';
                            break;
                        case 'multiply':
                            $result = $num1_val * $num2_val;
                            $op_symbol = '×';
                            break;
                        case 'divide':
                            if ($num2_val == 0) {
                                $error = '❌ Ошибка: Деление на ноль невозможно!';
                            } else {
                                $result = $num1_val / $num2_val;
                                $op_symbol = '÷';
                            }
                            break;
                        default:
                            $error = '❌ Неизвестная операция';
                    }
                    
                    // Если результат успешно вычислен
                    if ($result !== null && $error === null) {
                        // Округляем результат до 5 знаков после запятой, если нужно
                        if (is_float($result)) {
                            $result = round($result, 5);
                        }
                    }
                } else {
                    $error = '❌ Ошибка: Пожалуйста, введите корректные числа!';
                }
            }
            ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="num1">Число 1:</label>
                    <input type="number" id="num1" name="num1" step="any" 
                           placeholder="Введите число" required
                           value="<?php echo htmlspecialchars($num1); ?>">
                </div>

                <div class="form-group">
                    <label for="num2">Число 2:</label>
                    <input type="number" id="num2" name="num2" step="any" 
                           placeholder="Введите число" required
                           value="<?php echo htmlspecialchars($num2); ?>">
                </div>

                <div class="button-group calculator-buttons">
                    <button type="submit" name="operation" value="add" class="btn-calc add">+</button>
                    <button type="submit" name="operation" value="subtract" class="btn-calc subtract">-</button>
                    <button type="submit" name="operation" value="multiply" class="btn-calc multiply">×</button>
                    <button type="submit" name="operation" value="divide" class="btn-calc divide">÷</button>
                </div>
            </form>

            <!-- Вывод результата -->
            <?php if ($result !== null): ?>
                <div class="result success">
                    <h3>Результат вычисления:</h3>
                    <p class="calc-result">
                        <?php echo $num1_val . ' ' . $op_symbol . ' ' . $num2_val . ' = <strong>' . $result . '</strong>'; ?>
                    </p>
                </div>
            <?php endif; ?>

            <!-- Вывод ошибки -->
            <?php if ($error !== null): ?>
                <div class="result error">
                    <p><?php echo $error; ?></p>
                </div>
            <?php endif; ?>
            
            <div class="nav-links">
                <a href="index.php" class="back-link">← Вернуться к регистрации</a>
            </div>
        </div>
    </div>
</body>
</html>
