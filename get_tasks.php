<?php
require 'db.php';
$result = $conn->query("SELECT * FROM tasks ORDER BY created_at DESC");

$tasks = [];
while ($row = $result->fetch_assoc()) {
    $tasks[] = $row;
}
header('Content-Type: application/json');
echo json_encode($tasks);
