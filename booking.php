<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $date = trim($_POST['date']);
    $time = trim($_POST['time']);
    
    $errors = [];

    if (empty($name)) {
        $errors[] = 'Имя обязательно';
    }
    
    if (empty($date)) {
        $errors[] = 'Дата бронирования обязательна';
    } else {
        $dateObj = DateTime::createFromFormat('Y-m-d', $date);
        if (!$dateObj || $dateObj->format('Y-m-d') !== $date) {
            $errors[] = 'Некорректный формат даты';
        }
    }
    
    if (empty($time)) {
        $errors[] = 'Время бронирования обязателен';
    } else {
        $timeObj = DateTime::createFromFormat('H:i', $time);
        if (!$timeObj || $timeObj->format('H:i') !== $time) {
            $errors[] = 'Некорректный формат времени';
        }
    }
    
    if (empty($errors)) {
        $name = htmlspecialchars($name);
        $date = htmlspecialchars($date);
        $time = htmlspecialchars($time);
        
        print('<h1>Бронирование успешно</h1>');
        print("Имя: {$name}<br>");
        print("Дата: {$date}<br>");
        print("Время: {$time}<br>");
    } else {
        foreach ($errors as $error) {
            print("<p style='color: red;'>{$error}</p>");
        }
    }
}
?>
