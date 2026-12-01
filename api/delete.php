
<?php
// Member 5: Delete feature
require_once '../config/db.php';

// Allow DELETE method only
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    respond([
        'success' => false,
        'message' => 'Method not allowed'
    ], 405);
}

// Get JSON input
$data = getJsonInput();
$id = $data['id'] ?? null;

// Validate student ID
if (!$id || !filter_var($id, FILTER_VALIDATE_INT) || $id < 1) {
    respond([
        'success' => false,
        'message' => 'Invalid student ID'
    ], 400);
}

// Check if student exists
$stmt = $pdo->prepare('SELECT id FROM students WHERE id = ?');
$stmt->execute([$id]);

if (!$stmt->fetch()) {
    respond([
        'success' => false,
        'message' => 'Student not found'
    ], 404);
}

// Delete student
$stmt = $pdo->prepare('DELETE FROM students WHERE id = ?');
$stmt->execute([$id]);

respond([
    'success' => true,
    'message' => 'Student deleted successfully'
]);
