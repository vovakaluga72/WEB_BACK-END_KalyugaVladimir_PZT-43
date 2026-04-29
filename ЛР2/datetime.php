<?php
echo "<h2> Дата, время, календарь</h2>";

// Текущая дата и время
echo "Сегодня: " . date("d.m.Y") . "<br>";
echo "Время: " . date("H:i:s") . "<br>";
echo "День недели: " . date("l") . "<br>";
echo "Текущий месяц: " . date("F") . "<br>";

// Метка времени
$timestamp = mktime(14, 30, 0, 4, 1, 2025);
echo "Метка времени 01.04.2025: $timestamp<br>";
echo "Дата из метки: " . date("d.m.Y H:i:s", $timestamp) . "<br>";

// Календарь (дней в месяце)
$days = cal_days_in_month(CAL_GREGORIAN, 2, 2025);
echo "Дней в феврале 2025: $days<br>";
?>