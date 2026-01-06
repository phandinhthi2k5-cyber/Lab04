<?php
$scores = [8.5, 7.0, 9.25, 6.5, 8.0, 5.75];//Khai báo mảng điểm
$avg = 0; 
if (count($scores) > 0) {
    $avg = array_sum($scores) / count($scores);//Điểm trung bình
}
$goodScores = array_filter($scores, function ($s) 
{
    return $s >= 8.0; //Điểm >= 8.0
});
$maxScore = max($scores);//Max
$minScore = min($scores);//Min
// Sắp xếp tăng và giảm (không làm mất mảng gốc)
$asc = $scores;   // copy
sort($asc);       // tăng dần
$desc = $scores;  // copy
rsort($desc);     // giảm dần
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thống kê điểm</title>
</head>
<body>

<h2>Thống kê điểm</h2>

<p><strong>Mảng gốc:</strong>
    <?= implode(", ", $scores) ?>
</p>

<p><strong>Điểm trung bình:</strong>
    <?= number_format($avg, 2) ?>
</p>

<p><strong>Số lượng điểm ≥ 8.0:</strong>
    <?= count($goodScores) ?>
</p>

<?php if (!empty($goodScores)): ?>
    <p><strong>Các điểm ≥ 8.0:</strong>
        <?= implode(", ", $goodScores) ?>
    </p>
<?php endif; ?>

<p><strong>Điểm cao nhất:</strong> <?= $maxScore ?></p>
<p><strong>Điểm thấp nhất:</strong> <?= $minScore ?></p>

<h3>Sắp xếp tăng dần</h3>
<p><?= implode(", ", $asc) ?></p>

<h3>Sắp xếp giảm dần</h3>
<p><?= implode(", ", $desc) ?></p>

</body>
</html>
