<?php
require_once "Student.php";

// 3. Tạo danh sách sinh viên
$students = [
    new Student("SV001", "Phan Đình Thi", 3.4),
    new Student("SV002", "Vũ Mạnh Dũng", 2.9),
    new Student("SV003", "Vũ Văn Nam", 2.3),
    new Student("SV004", "Nguyễn Văn A", 3.8),
    new Student("SV005", "Phạm Thị B", 2.6),
];

// 5. Tính GPA trung bình lớp
$gpas = array_map(function($s) {
    return $s->getGpa();
}, $students);

$avgGpa = 0;
if (count($gpas) > 0) {
    $avgGpa = array_sum($gpas) / count($gpas);
}

// Thống kê theo rank
$stats = [
    "Giỏi" => 0,
    "Khá" => 0,
    "Trung bình" => 0
];

foreach ($students as $s) {
    $stats[$s->rank()]++;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sinh viên</title>
    <style>
        table { border-collapse: collapse; }
        th, td { border: 1px solid #aaa; padding: 6px 12px; }
        th { background: #f4f4f4; }
    </style>
</head>
<body>

<h2>Danh sách sinh viên</h2>

<table>
    <tr>
        <th>STT</th>
        <th>ID</th>
        <th>Name</th>
        <th>GPA</th>
        <th>Rank</th>
    </tr>

    <?php foreach ($students as $i => $s): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($s->getId()) ?></td>
            <td><?= htmlspecialchars($s->getName()) ?></td>
            <td><?= number_format($s->getGpa(), 2) ?></td>
            <td><?= $s->rank() ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<br>

<p><strong>GPA trung bình lớp:</strong>
    <?= number_format($avgGpa, 2) ?>
</p>

<h3>Thống kê xếp loại</h3>
<ul>
    <li>Giỏi: <?= $stats["Giỏi"] ?></li>
    <li>Khá: <?= $stats["Khá"] ?></li>
    <li>Trung bình: <?= $stats["Trung bình"] ?></li>
</ul>

</body>
</html>
