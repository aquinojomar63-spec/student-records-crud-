<?php
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

$input     = getJsonInput();
$name      = trim($input['name'] ?? '');
$course    = trim($input['course'] ?? '');
$yearLevel = filter_var($input['year_level'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 4],
]);

if ($name === '' || $course === '' || $yearLevel === false) {
    respond(['success' => false, 'message' => 'Enter a name, course, and year level from 1 to 4'], 422);
}

try {
    $stmt = $pdo->prepare('INSERT INTO students (name, course, year_level) VALUES (?, ?, ?)');
    $stmt->execute([$name, $course, $yearLevel]);
    respond(['success' => true, 'message' => 'Student added', 'id' => (int) $pdo->lastInsertId()], 201);
} catch (PDOException $e) {
    respond(['success' => false, 'message' => 'Could not add student'], 500);
}