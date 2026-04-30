<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    
    $errors = [];

    if (empty($username)) {
        $errors[] = 'Имя пользователя обязательно';
    }
    
    if (empty($password)) {
        $errors[] = 'Пароль обязателен';
    }
    
    if (empty($confirm_password)) {
        $errors[] = 'Подтверждение пароля обязательно';
    } elseif ($password !== $confirm_password) {
        $errors[] = 'Пароли не совпадают';
    }
    
    if (empty($errors)) {
        $username = htmlspecialchars($username);
        $password = htmlspecialchars($password);
        
        print('<h1>Регистрация успешна</h1>');
        print("Имя пользователя: {$username}<br>");
        print("Пароль: {$password}<br>");
    } else {
        foreach ($errors as $error) {
            print("<p style='color: red;'>{$error}</p>");
        }
    }
}
?>
