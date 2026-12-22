<p>1.</p>
<?php
$products = [
    ['name' => 'Цемент М500 50кг', 'category' => 'Сухие смеси', 'price' => 450, 'brand' => 'Евроцемент', 'imageUrl' => 'img/cement.jpg', 'stock' => true, 'offer' => 'Скидка 10%'],
    ['name' => 'Штукатурка гипсовая 30кг', 'category' => 'Сухие смеси', 'price' => 520, 'brand' => 'Knauf', 'imageUrl' => 'img/plaster.jpg', 'stock' => true, 'offer' => ''],
    ['name' => 'Клей плиточный 25кг', 'category' => 'Сухие смеси', 'price' => 380, 'brand' => 'Ceresit', 'imageUrl' => 'img/glue.jpg', 'stock' => false, 'offer' => ''],
    ['name' => 'Краска интерьерная 10л', 'category' => 'Лакокрасочные материалы', 'price' => 2400, 'brand' => 'Tikkurila', 'imageUrl' => 'img/paint.jpg', 'stock' => true, 'offer' => 'Хит продаж'],
    ['name' => 'Грунтовка глубокого проникновения 10л', 'category' => 'Лакокрасочные материалы', 'price' => 890, 'brand' => 'Ceresit', 'imageUrl' => 'img/primer.jpg', 'stock' => true, 'offer' => ''],
    ['name' => 'Эмаль ПФ-115 белая 2.7кг', 'category' => 'Лакокрасочные материалы', 'price' => 650, 'brand' => 'Лакра', 'imageUrl' => 'img/enamel.jpg', 'stock' => false, 'offer' => ''],
    ['name' => 'Перфоратор SDS-plus', 'category' => 'Электроинструмент', 'price' => 8500, 'brand' => 'Makita', 'imageUrl' => 'img/perforator.jpg', 'stock' => true, 'offer' => 'Подарок: набор буров'],
    ['name' => 'Шуруповерт аккумуляторный', 'category' => 'Электроинструмент', 'price' => 6200, 'brand' => 'Bosch', 'imageUrl' => 'img/drill.jpg', 'stock' => true, 'offer' => ''],
    ['name' => 'Саморезы по дереву 3.5x35 (1000шт)', 'category' => 'Крепеж', 'price' => 410, 'brand' => 'Зубр', 'imageUrl' => 'img/screws.jpg', 'stock' => true, 'offer' => ''],
    ['name' => 'Дюбель-гвоздь 6x40 (200шт)', 'category' => 'Крепеж', 'price' => 290, 'brand' => 'Tech-Krep', 'imageUrl' => 'img/dowel.jpg', 'stock' => true, 'offer' => 'Скидка 15%']
];
?>
<p>2.</p>
<?php
foreach ($products as $item) {
    echo "{$item['name']} - {$item['category']} - {$item['brand']} {$item['price']}р<br>";
}
?>
<p>3.</p>
<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>Наименование</th>
            <th>Категория</th>
            <th>Бренд</th>
            <th>Цена</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $item): ?>
            <tr>
                <td><?= $item['name'] ?></td>
                <td><?= $item['category'] ?></td>
                <td><?= $item['brand'] ?></td>
                <td><?= $item['price'] ?> р.</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<p>4.</p>
<?php
$allCategories = ['Сухие смеси', 'Лакокрасочные материалы', 'Электроинструмент', 'Крепеж', 'Кровельные материалы'];
$selectedCategory = $_POST['category'] ?? '';
?>

<form method="POST">
    <input type="text" name="category" placeholder="Введите категорию" value="<?= htmlspecialchars($selectedCategory) ?>">
    <button type="submit">Показать</button>
</form>

<?php
if ($selectedCategory !== '') {
    if (!in_array($selectedCategory, $allCategories)) {
        echo "Ничего не найдено";
    } else {
        $filtered = array_filter($products, function($item) use ($selectedCategory) {
            return $item['category'] === $selectedCategory;
        });

        if (empty($filtered)) {
            echo "В категории пока нет товаров";
        } else {
            foreach ($filtered as $item) {
                echo "{$item['name']} - {$item['brand']} {$item['price']}р<br>";
            }
        }
    }
}
?>
<p>5</p>
<?php
$searchName = trim($_POST['product_name'] ?? '');
?>

<form method="POST">
    <input type="text" name="product_name" placeholder="Введите название товара" value="<?= htmlspecialchars($searchName) ?>">
    <button type="submit">Найти товар</button>
</form>

<?php
if ($searchName !== '') {
    $found = array_filter($products, function($item) use ($searchName) {
        return mb_stripos($item['name'], $searchName) !== false;
    });

    if (empty($found)) {
        echo "Ничего не найдено";
    } else {
        $product = array_values($found)[0];
        ?>
        <div style="border: 1px solid #ccc; padding: 10px; width: 250px; margin-top: 10px;">
            <h3><?= $product['name'] ?></h3>
            <img src="<?= $product['imageUrl'] ?>" alt="<?= $product['name'] ?>" style="max-width: 100px; max-height: 100px;"><br>
            
            <?php if ($product['offer'] !== ''): ?>
                <p style="color: green;"><strong>Акция:</strong> <?= $product['offer'] ?></p>
            <?php endif; ?>

            <?php if (!$product['stock']): ?>
                <p style="color: red;">Нет на складе</p>
            <?php endif; ?>

            <p><strong>Цена:</strong> <?= $product['price'] ?> р.</p>
        </div>
        <?php
    }
}
?>
<p>6.</p>
<?php
$sortedByPrice = $products;
usort($sortedByPrice, function($a, $b) {
    return $a['price'] <=> $b['price'];
});
?>

<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>Наименование</th>
            <th>Категория</th>
            <th>Бренд</th>
            <th>Цена</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($sortedByPrice as $item): ?>
            <tr>
                <td><?= $item['name'] ?></td>
                <td><?= $item['category'] ?></td>
                <td><?= $item['brand'] ?></td>
                <td><?= $item['price'] ?> р.</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<p>7.</p>
<?php
$categories = array_unique(array_column($products, 'category'));

foreach ($categories as $category) {
    echo "<h3>$category</h3>";
    $categoryItems = array_filter($products, function($item) use ($category) {
        return $item['category'] === $category;
    });

    foreach ($categoryItems as $item) {
        echo "{$item['name']} - {$item['brand']} {$item['price']} р.<br>";
    }
}
?>
<p>