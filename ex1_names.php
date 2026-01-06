<?php
// Lấy chuỗi GET (nếu không có thì dùng chuỗi rỗng)
$raw = $_GET["names"] ?? "";

// Chuẩn bị biến kết quả
$validNames = [];

// Nếu chuỗi không rỗng thì xử lý
if ($raw !== "") {
    // 1. Tách theo dấu phẩy
    $parts = explode(",", $raw);

    // 2. Trim từng phần tử
    $trimmed = array_map("trim", $parts);

    // 3. Loại phần tử rỗng
    $validNames = array_filter($trimmed, function ($name) {
        return $name !== "";
    });
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách tên</title>
</head>
<body>

<h2>Danh sách tên</h2>

<p><strong>Chuỗi gốc:</strong>
    <?= htmlspecialchars($raw) ?>
</p>

<?php if (empty($validNames)): ?>
    <p><em>Chưa có dữ liệu hợp lệ.</em></p>
<?php else: ?>

    <p><strong>Số lượng tên hợp lệ:</strong>
        <?= count($validNames) ?>
    </p>

    <ol>
        <?php foreach ($validNames as $name): ?>
            <li><?= htmlspecialchars($name) ?></li>
        <?php endforeach; ?>
    </ol>

<?php endif; ?>

</body>
</html>
