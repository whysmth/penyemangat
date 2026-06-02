<?php
require_once 'config/db.php';
header('Content-Type: application/json');
$result = $conn->query("SELECT text, author FROM quotes ORDER BY RAND() LIMIT 1");
if ($result && $row = $result->fetch_assoc()) {
    echo json_encode(['text' => $row['text'], 'author' => $row['author']]);
} else {
    echo json_encode(['text' => 'Teruslah berjuang!', 'author' => 'Motivasi']);
}
?>