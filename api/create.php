<?php
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

$input     = getJsonInput();
$name      = trim((string) ($input['name'] ?? ''));
$course    = trim((string) ($input['course'] ?? ''));
$yearLevel = filter_var($input['year_level'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 5],
]);

if ($name === '' || $course === '' || $yearLevel === false) {
    respond(['success' => false, 'message' => 'Name and course are required, and year level must be 1-5'], 400);
}

try {
    $stmt = $pdo->prepare('INSERT INTO students (name, course, year_level) VALUES (?, ?, ?)');
    $stmt->execute([$name, $course, $yearLevel]);
    respond(['success' => true, 'id' => (int) $pdo->lastInsertId()], 201);
} catch (PDOException $e) {
    respond(['success' => false, 'message' => 'Could not add student'], 500);
}