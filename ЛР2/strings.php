<?php
echo "<h2>Строки</h2>";

$text = "  Hello, PHP World!  ";
echo "Исходная: '$text'<br>";

echo "strlen(): " . strlen($text) . "<br>";
echo "trim(): '" . trim($text) . "'<br>";
echo "strtoupper(): " . strtoupper($text) . "<br>";
echo "strtolower(): " . strtolower($text) . "<br>";

$pos = strpos($text, "PHP");
echo "strpos('PHP'): $pos<br>";

$new = str_replace("PHP", "PHP 8.5", $text);
echo "str_replace(): $new<br>";

$date = "2025-04-01";
$parts = explode("-", $date);
echo "explode('$date'): Год = $parts[0], Месяц = $parts[1], День = $parts[2]<br>";

$words = ["PHP", "это", "мощно"];
echo "implode(): " . implode(" ", $words) . "<br>";

echo "substr('Hello', 0, 2): " . substr("Hello", 0, 2) . "<br>";
echo "str_repeat('PHP ', 3): " . str_repeat("PHP ", 3) . "<br>";
?>