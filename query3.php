<?php
require_once 'db.php';
header('Content-Type: application/json; charset=utf-8');

$chief = $_GET['chief'] ?? '';

if ($chief === '') {
    echo json_encode(['error' => 'Не вказано керівника.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$stmt = $pdo->prepare("
    SELECT COUNT(wk.ID_WORKER) AS cnt
    FROM worker wk
    JOIN department d ON wk.FID_DEPARTMENT = d.ID_DEPARTMENT
    WHERE d.chief = :chief
");
$stmt->execute([':chief' => $chief]);
$row = $stmt->fetch();

echo json_encode([
    'chief' => $chief,
    'cnt'   => (int)$row['cnt'],
], JSON_UNESCAPED_UNICODE);
