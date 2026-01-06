<?php
// Hàm helper: in HTML an toàn
function h($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// 1. Mảng sản phẩm
$products = [
    ["name" => "Laptop", "price" => 15000000, "qty" => 1],
    ["name" => "Chuột",  "price" => 250000,   "qty" => 2],
    ["name" => "Bàn phím", "price" => 750000, "qty" => 1],
    ["name" => "Tai nghe", "price" => 1200000, "qty" => 3],
];

// 2. Tạo cột amount = price * qty
$cart = array_map(function ($p) {
    $p["amount"] = $p["price"] * $p["qty"];
    return $p;
}, $products);

// 3 & 4. Tính tổng tiền
$total = array_reduce($cart, function ($sum, $p) {
    return $sum + $p["amount"];
}, 0);

// 5. Tìm sản phẩm có amount lớn nhất
$maxItem = null;
if (!empty($cart)) {
    $maxItem = $cart[0];
    foreach ($cart as $p) {
        if ($p["amount"] > $maxItem["amount"]) {
            $maxItem = $p;
        }
    }
}

// 6. Sắp xếp theo price giảm dần (không làm mất mảng ban đầu)
$sorted = $cart;
usort($sorted, function ($a, $b) {
    return $b["price"] <=> $a["price"];
});
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng</title>
    <style>
        table { border-collapse: collapse; }
        th, td { border: 1px solid #aaa; padding: 6px 10px; }
        th { background: #f4f4f4; }
    </style>
</head>
<body>

<h2>Giỏ hàng</h2>

<table>
    <tr>
        <th>STT</th>
        <th>Name</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Amount</th>
    </tr>

    <?php foreach ($cart as $i => $p): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= h($p["name"]) ?></td>
            <td><?= number_format($p["price"]) ?> đ</td>
            <td><?= $p["qty"] ?></td>
            <td><?= number_format($p["amount"]) ?> đ</td>
        </tr>
    <?php endforeach; ?>

    <tr>
        <th colspan="4" style="text-align:right;">Tổng tiền:</th>
        <th><?= number_format($total) ?> đ</th>
    </tr>
</table>

<br>

<?php if ($maxItem): ?>
<p>
    <strong>Sản phẩm có amount lớn nhất:</strong>
    <?= h($maxItem["name"]) ?> —
    <?= number_format($maxItem["amount"]) ?> đ
</p>
<?php endif; ?>

<hr>

<h3>Sau khi sắp xếp theo PRICE giảm dần</h3>

<ul>
    <?php foreach ($sorted as $p): ?>
        <li>
            <?= h($p["name"]) ?> —
            Price: <?= number_format($p["price"]) ?> đ —
            Amount: <?= number_format($p["amount"]) ?> đ
        </li>
    <?php endforeach; ?>
</ul>

</body>
</html>
