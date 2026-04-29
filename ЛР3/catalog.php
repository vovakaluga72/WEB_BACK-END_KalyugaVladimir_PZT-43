<?php
// Задание 5: Фильтрация товаров через GET

$products = [
    ['name' => 'Термокружка', 'category' => 'дом', 'price' => 1800],
    ['name' => 'Плед флисовый', 'category' => 'дом', 'price' => 2400],
    ['name' => 'Фитнес-браслет', 'category' => 'гаджеты', 'price' => 6900],
    ['name' => 'Настольная лампа', 'category' => 'гаджеты', 'price' => 4300],
    ['name' => 'Рюкзак городской', 'category' => 'аксессуары', 'price' => 5200],
    ['name' => 'Солнцезащитные очки', 'category' => 'аксессуары', 'price' => 3100],
];

$min = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? (int)$_GET['min_price'] : null;
$max = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (int)$_GET['max_price'] : null;
$cat = isset($_GET['category']) && $_GET['category'] !== '' ? $_GET['category'] : null;

$filtered = [];
foreach ($products as $p) {
    if ($min !== null && $p['price'] < $min) continue;
    if ($max !== null && $p['price'] > $max) continue;
    if ($cat !== null && $p['category'] !== $cat) continue;
    $filtered[] = $p;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Каталог</title>
</head>
<body>

<form method="GET">
    Цена от: <input type="text" name="min_price" value="<?php echo $_GET['min_price'] ?? ''; ?>">
    до: <input type="text" name="max_price" value="<?php echo $_GET['max_price'] ?? ''; ?>">
    Категория:
    <select name="category">
        <option value="">Все</option>
        <option value="дом">дом</option>
        <option value="гаджеты">гаджеты</option>
        <option value="аксессуары">аксессуары</option>
    </select>
    <input type="submit" value="Фильтр">
</form>

<p>
    <a href="?min_price=3000">Товары дороже 3000</a> |
    <a href="?category=аксессуары">Аксессуары</a> |
    <a href="?">Сбросить</a>
</p>

<?php if (count($filtered) > 0): ?>
    <table border="1" cellpadding="5">
        <tr><th>Название</th><th>Категория</th><th>Цена</th></tr>
        <?php foreach ($filtered as $p): ?>
        <tr>
            <td><?php echo $p['name']; ?></td>
            <td><?php echo $p['category']; ?></td>
            <td><?php echo $p['price']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p style="color: red; font-weight: bold;">Ничего не найдено. Попробуйте изменить параметры фильтра.</p>
<?php endif; ?>

</body>
</html>
