<?php
require_once "Student.php";

// Giá trị mặc định
$raw = "";
$threshold = "";
$sortDesc = false;
$students = [];
$error = "";

// Khi bấm nút Parse & Show
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $raw = $_POST["raw"] ?? "";
    $threshold = $_POST["threshold"] ?? "";
    $sortDesc = isset($_POST["sort"]);

    // 1️⃣ Parse chuỗi -> Student[]
    if (trim($raw) === "") {
        $error = "Vui lòng nhập dữ liệu sinh viên!";
    } else {

        $records = explode(";", $raw);

        foreach ($records as $rec) {
            $rec = trim($rec);
            if ($rec === "") continue;

            $parts = explode("-", $rec);

            // Sai định dạng -> bỏ qua (KHÔNG CRASH)
            if (count($parts) !== 3) continue;

            [$id, $name, $gpaStr] = $parts;

            $id = trim($id);
            $name = trim($name);
            $gpaStr = trim($gpaStr);

            // GPA không hợp lệ -> bỏ qua
            if (!is_numeric($gpaStr)) continue;

            $students[] = new Student($id, $name, floatval($gpaStr));
        }

        // 2️⃣ Nếu rỗng → thông báo
        if (empty($students)) {
            $error = "Không có dữ liệu hợp lệ. Kiểm tra định dạng!";
        } else {

            // 3️⃣ Filter theo threshold
            if ($threshold !== "" && is_numeric($threshold)) {
                $thr = floatval($threshold);
                $students = array_filter($students, function($s) use ($thr) {
                    return $s->getGpa() >= $thr;
                });
            }

            // Nếu lọc xong rỗng -> vẫn hiển thị thông báo
            if (empty($students)) {
                $error = "Không có sinh viên nào đạt điều kiện lọc.";
            } else {

                // 4️⃣ Sort giảm dần GPA
                if ($sortDesc) {
                    usort($students, function($a, $b) {
                        return $b->getGpa() <=> $a->getGpa();
                    });
                }
            }
        }
    }
}

// 5️⃣ Tính thống kê (nếu có dữ liệu)
$avg = $max = $min = null;
$rankStats = ["Giỏi" => 0, "Khá" => 0, "Trung bình" => 0];

if (!empty($students)) {
    $gpas = array_map(fn($s) => $s->getGpa(), $students);

    $avg = array_sum($gpas) / count($gpas);
    $max = max($gpas);
    $min = min($gpas);

    foreach ($students as $s) {
        $rankStats[$s->rank()]++;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Student Manager</title>
    <style>
        table { border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #aaa; padding: 6px 10px; }
        th { background: #f4f4f4; }
        .error { color: red; }
    </style>
</head>
<body>

<h2>Student Manager</h2>

<form method="post">
    <label><strong>Dữ liệu (format):</strong></label><br>
    <small>VD: SV001-An-3.2;SV002-Binh-2.6;SV003-Chi-3.5</small><br>

    <textarea name="raw" rows="4" cols="70"><?= htmlspecialchars($raw) ?></textarea>
    <br><br>

    <label>Threshold GPA (lọc GPA ≥ …):</label>
    <input type="text" name="threshold" value="<?= htmlspecialchars($threshold) ?>">

    <label>
        <input type="checkbox" name="sort" <?= $sortDesc ? "checked" : "" ?>>
        Sort GPA giảm dần
    </label>

    <br><br>

    <button type="submit">Parse & Show</button>
</form>

<?php if ($error): ?>
    <p class="error"><strong><?= htmlspecialchars($error) ?></strong></p>
<?php endif; ?>

<?php if (!empty($students)): ?>

    <h3>Danh sách sinh viên</h3>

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

    <h3>Thống kê</h3>

    <ul>
        <li>GPA trung bình: <?= number_format($avg, 2) ?></li>
        <li>GPA cao nhất: <?= number_format($max, 2) ?></li>
        <li>GPA thấp nhất: <?= number_format($min, 2) ?></li>
        <li>Giỏi: <?= $rankStats["Giỏi"] ?></li>
        <li>Khá: <?= $rankStats["Khá"] ?></li>
        <li>Trung bình: <?= $rankStats["Trung bình"] ?></li>
    </ul>

<?php endif; ?>

</body>
</html>
