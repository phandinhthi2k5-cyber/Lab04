<?php
$scores = [];
$avg = 0;
$goodScores = [];
$maxScore = $minScore = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Chuỗi người dùng nhập
    $raw = $_POST["scores"] ?? "";

    // Tách theo dấu phẩy
    $parts = explode(",", $raw);

    // Trim + loại rỗng
    $clean = array_filter(array_map("trim", $parts), function ($v) {
        return $v !== "";
    });

    // Chỉ giữ giá trị số (phòng nhập sai)
    $scores = array_map("floatval", $clean);

    if (!empty($scores)) {
        $avg = array_sum($scores) / count($scores);
        $goodScores = array_filter($scores, fn($s) => $s >= 8.0);
        $maxScore = max($scores);
        $minScore = min($scores);

        // copy để sort
        $asc = $scores;
        sort($asc);

        $desc = $scores;
        rsort($desc);
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Nhập điểm và thống kê</title>
</head>
<body>

<h2>Nhập danh sách điểm</h2>

<form method="post">
    <label>
        Nhập điểm (cách nhau bằng dấu phẩy):
        <br>
        <input type="text" name="scores" style="width:300px"
               placeholder="Ví dụ: 8.5, 7, 9.25, 6.5, 8">
    </label>
    <br><br>
    <button type="submit">Xử lý</button>
</form>

<hr>

<?php if (!empty($scores)): ?>

    <p><strong>Mảng gốc:</strong> <?= implode(", ", $scores) ?></p>

    <p><strong>Điểm trung bình:</strong>
        <?= number_format($avg, 2) ?>
    </p>

    <p><strong>Số điểm ≥ 8.0:</strong> <?= count($goodScores) ?></p>

    <?php if (!empty($goodScores)): ?>
        <p><strong>Các điểm ≥ 8.0:</strong>
            <?= implode(", ", $goodScores) ?>
        </p>
    <?php endif; ?>

    <p><strong>Cao nhất:</strong> <?= $maxScore ?></p>
    <p><strong>Thấp nhất:</strong> <?= $minScore ?></p>

    <h3>Tăng dần</h3>
    <p><?= implode(", ", $asc) ?></p>

    <h3>Giảm dần</h3>
    <p><?= implode(", ", $desc) ?></p>

<?php endif; ?>

</body>
</html>
