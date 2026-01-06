<?php
require_once "Book.php";

$raw = $_POST["raw"] ?? "";
$q = $_POST["q"] ?? "";
$sort = isset($_POST["sort"]);
$list = [];

// 1. Parse dữ liệu
if (!empty($raw)) {
    $records = explode(";", $raw);

    foreach ($records as $rec) {
        $parts = explode("-", trim($rec));

        // Sai định dạng → bỏ qua
        if (count($parts) != 3) continue;

        [$id, $title, $qtyStr] = $parts;

        if (!is_numeric($qtyStr)) continue;

        $list[] = new Book($id, $title, (int)$qtyStr);
    }
}

// 2. Filter theo q (title, không phân biệt hoa thường)
if ($q !== "") {
    $list = array_filter($list, fn($b) =>
        stripos($b->getTitle(), $q) !== false
    );
}

// 3. Sort giảm dần theo Qty
if ($sort) {
    usort($list, fn($a,$b) =>
        $b->getQty() <=> $a->getQty()
    );
}

// 4. Thống kê
$totalBooks = count($list);
$totalQty = array_sum(array_map(fn($b)=>$b->getQty(), $list));
$maxQty = $totalBooks ? max(array_map(fn($b)=>$b->getQty(), $list)) : 0;
$outOfStock = count(array_filter($list, fn($b)=>$b->getQty()==0));
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Library Manager</title>
</head>
<body>

<h2>Library Manager</h2>

<form method="post">
    <label>Dữ liệu sách:</label><br>
    <textarea name="raw" rows="4" cols="60"><?= htmlspecialchars($raw) ?></textarea>
    <br><br>

    <label>Tìm theo Title:</label>
    <input type="text" name="q" value="<?= htmlspecialchars($q) ?>">

    <label>
        <input type="checkbox" name="sort" <?= $sort ? "checked" : "" ?>>
        Sort Qty giảm dần
    </label>

    <br><br>
    <button type="submit">Parse & Show</button>
</form>

<hr>

<?php if (empty($raw)): ?>
    <p><i>Nhập dữ liệu rồi bấm Parse & Show…</i></p>

<?php elseif (empty($list)): ?>
    <p style="color:red">❌ Không parse được bản ghi hợp lệ nào.</p>

<?php else: ?>

<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>STT</th>
        <th>BookID</th>
        <th>Title</th>
        <th>Qty</th>
        <th>Status</th>
    </tr>

    <?php foreach ($list as $i=>$b): ?>
        <tr>
            <td><?= $i+1 ?></td>
            <td><?= $b->getId() ?></td>
            <td><?= $b->getTitle() ?></td>
            <td><?= $b->getQty() ?></td>
            <td><?= $b->getStatus() ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<h3>Thống kê</h3>
<ul>
    <li>Tổng đầu sách: <?= $totalBooks ?></li>
    <li>Tổng số quyển: <?= $totalQty ?></li>
    <li>Qty lớn nhất: <?= $maxQty ?></li>
    <li>Sách Out of stock: <?= $outOfStock ?></li>
</ul>

<?php endif; ?>

</body>
</html>
