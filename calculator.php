<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $expression = trim($_POST['expression']);

    // Повторная валидация на сервере: экранируем точку \.
    if (!preg_match('~^[0-9+\-*/.() ]+$~', $expression)) {
        echo "Ошибка: Недопустимые символы.";
        exit;
    }

    // Проверяем, что выражение соответствует формату: число операция число
    // Правильный паттерн: экранируем точку \.
    if (!preg_match('~^\s*([+-]?)(\d+(?:\.\d+)?)\s*([+\-*/])\s*(\d+(?:\.\d+)?)\s*$~', $expression, $matches)) {
        echo "Ошибка: Введите корректное простое арифметическое выражение (например, 3+2).";
        exit;
    }

    // Извлекаем числа и операцию из результатов preg_match
    $sign1 = $matches[1];
    $num1_str = $matches[2];
    $operation = $matches[3];
    $num2_str = $matches[4];

    $num1 = floatval($sign1 . $num1_str);
    $num2 = floatval($num2_str);

    // Проверка деления на 0 (теперь ПОСЛЕ проверки формата)
    if ($operation === '/' && $num2 == 0) {
        echo "Ошибка: Деление на ноль недопустимо.";
        exit;
    }

    // Вычисление выражения без eval()
    $result = null;
    switch ($operation) {
        case '+':
            $result = $num1 + $num2;
            break;
        case '-':
            $result = $num1 - $num2;
            break;
        case '*':
            $result = $num1 * $num2;
            break;
        case '/':
            $result = $num1 / $num2;
            break;
    }

    echo $result;
} else {
    echo "Неверный метод запроса.";
}
?>