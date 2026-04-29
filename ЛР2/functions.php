<?php
echo "<h2> Пользовательские функции</h2>";

// Простая функция сложения
function sum($a, $b) {
    return $a + $b;
}

// Функция приветствия
function greet($name) {
    return "Привет, $name!";
}

// Вызов функций
echo "Сумма 10 + 20 = " . sum(10, 20) . "<br>";
echo greet("Владимир") . "<br>";
?>
