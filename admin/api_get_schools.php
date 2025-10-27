<?php
require_once '../config.php';

header('Content-Type: application/json');

if (!isset($_GET['district_id'])) {
    echo json_encode(['error' => 'Missing district_id']);
    exit;
}

$district_id = intval($_GET['district_id']);

$stmt = $pdo->prepare("SELECT id, school_name as name FROM schools WHERE district_id = ? ORDER BY school_name ASC");
$stmt->execute([$district_id]);
$schools = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($schools);
?>
