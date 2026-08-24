<?php
require_once 'db.php';
header('Content-Type: text/html; charset=utf-8');

$pid  = $_GET['project'] ?? '';
$date = $_GET['date']    ?? '';

if ($pid === '' || $date === '') {
    echo '<p>Не вказано проєкт або дату.</p>';
    exit;
}

$stmt = $pdo->prepare("
    SELECT w.date, w.time_start, w.time_end, w.description, wk.ID_WORKER
    FROM work w
    JOIN worker wk ON w.FID_WORKER = wk.ID_WORKER
    WHERE w.FID_PROJECTS = :pid
      AND :date BETWEEN w.time_start AND w.time_end
");
$stmt->execute([':pid' => $pid, ':date' => $date]);
$rows = $stmt->fetchAll();

if (empty($rows)) {
    echo '<p>Завдань не знайдено.</p>';
    exit;
}

echo '<table>';
echo '<tr><th>Дата</th><th>Початок</th><th>Кінець</th><th>Опис</th><th>ID Працівника</th></tr>';
foreach ($rows as $row) {
    echo '<tr>';
    echo '<td>' . htmlspecialchars($row['date'])        . '</td>';
    echo '<td>' . htmlspecialchars($row['time_start'])  . '</td>';
    echo '<td>' . htmlspecialchars($row['time_end'])    . '</td>';
    echo '<td>' . htmlspecialchars($row['description']) . '</td>';
    echo '<td>' . htmlspecialchars($row['ID_WORKER'])   . '</td>';
    echo '</tr>';
}
echo '</table>';
