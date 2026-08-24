<?php
require_once 'db.php';
header('Content-Type: application/xml; charset=utf-8');

$pid = $_GET['project'] ?? '';

if ($pid === '') {
    echo '<?xml version="1.0" encoding="UTF-8"?><result><error>Не вказано проєкт.</error></result>';
    exit;
}

$stmt = $pdo->prepare("
    SELECT SUM(DATEDIFF(time_end, time_start)) AS total_days
    FROM work
    WHERE FID_PROJECTS = :pid
");
$stmt->execute([':pid' => $pid]);
$row = $stmt->fetch();

$proj = $pdo->prepare("SELECT name FROM project WHERE ID_PROJECTS = :pid");
$proj->execute([':pid' => $pid]);
$name = $proj->fetchColumn();

$totalDays = $row['total_days'] ?? 0;

echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<result>';
echo '<name>'       . htmlspecialchars($name, ENT_XML1) . '</name>';
echo '<total_days>' . intval($totalDays)                . '</total_days>';
echo '</result>';
