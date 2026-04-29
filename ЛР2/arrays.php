<?php
echo "<h2>Массивы</h2>";

// 1. Одномерный массив
echo "<h3>Одномерный массив</h3>";
$fruits = ["Яблоко", "Банан", "Апельсин"];
echo "Первый элемент: " . $fruits[0] . "<br>";
echo "Все элементы: " . implode(", ", $fruits) . "<br>";

// 2. Ассоциативный массив
echo "<h3>Ассоциативный массив</h3>";
$student = [
    "имя" => "Владимир",
    "возраст" => 20,
    "группа" => "ПЗТ-43"
];
echo "Студент: {$student['имя']}, {$student['возраст']} лет, группа {$student['группа']}<br>";

// 3. Многомерный массив
echo "<h3>Многомерный массив</h3>";
$groups = [
    "ПЗТ-43" => ["Павел", "Михаил", "Петюшик"],
    "ПЗТ-42" => ["Андрей", "Сергей", "Олег"]
];
echo "Группа ПЗТ-43: " . implode(", ", $groups["ПЗТ-43"]) . "<br>";
echo "Группа ПЗТ-42: " . implode(", ", $groups["ПЗТ-42"]) . "<br>";

// 4. Встроенные функции массивов
echo "<h3>Встроенные функции массивов</h3>";
$numbers = [5, 2, 8, 1, 9, 3];
echo "Исходный: " . implode(", ", $numbers) . "<br>";
sort($numbers);
echo "sort(): " . implode(", ", $numbers) . "<br>";

rsort($numbers);
echo "rsort(): " . implode(", ", $numbers) . "<br>";

array_push($numbers, 10);
echo "array_push(10): " . implode(", ", $numbers) . "<br>";

array_pop($numbers);
echo "array_pop(): " . implode(", ", $numbers) . "<br>";

echo "count() = " . count($numbers) . "<br>";
echo "array_sum() = " . array_sum($numbers) . "<br>";
echo "array_product() = " . array_product($numbers) . "<br>";
echo "in_array(5): " . (in_array(5, $numbers) ? "Да" : "Нет") . "<br>";
?>