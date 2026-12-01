<?php
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

$search = trim($_GET['search'] ?? '');

try {
    $stmt = $pdo->prepare('SELECT * FROM students WHERE name LIKE ? OR course LIKE ? ORDER BY name');
    $stmt->execute(["%$search%", "%$search%"]);
    respond(['success' => true, 'data' => $stmt->fetchAll()]);
} catch (PDOException $e) {
    respond(['success' => false, 'message' => 'Could not load students'], 500);
}