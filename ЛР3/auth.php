<?php
// Задание 2: Обработка формы авторизации (POST)

$login = $_POST['username'] ?? '';
echo "Здравствуйте, " . htmlspecialchars($login) . "! Вы успешно вошли.";
?> 
