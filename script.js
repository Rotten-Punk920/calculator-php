function calculate() {

    const input = document.getElementById('expression');
    const resultDiv = document.getElementById('result');
    let expression = input.value.trim();


    if (!expression) {
        resultDiv.innerHTML = "Введите выражение";
        return;
    }

    // Проверка на допустимые символы (цифры, точки, операции)
    if (!/^[0-9+\-*/.() ]+$/.test(expression)) {
        resultDiv.innerHTML = "Недопустимые символы";
        return;
    }

    // Проверка на количество операций
    const operations = expression.match(/[+\-*/]/g);

    if (!operations) {
        resultDiv.innerHTML = "Введите арифметическую операцию";
        return;
    }
    if (operations.length > 1) {
        resultDiv.innerHTML = "Поддерживаются только простые операции";
        return;
    }

    // Отправка AJAX-запроса
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'calculator.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    // Добавим отладку для состояний запроса
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) { // Завершён запрос
            if (xhr.status === 200) {
                resultDiv.innerHTML = xhr.responseText;
            } else {
                resultDiv.innerHTML = "Ошибка при выполнении запроса: " + xhr.status;
            }
        }
    };

    xhr.send('expression=' + encodeURIComponent(expression));
}

function clearInput() {
    document.getElementById('expression').value = '';
    document.getElementById('result').innerHTML = '';
}