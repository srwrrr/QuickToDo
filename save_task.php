<?php
require 'db.php';

$content = trim($_POST['content']);
$priority = $_POST['priority'] ?? 'Medium';

if ($content !== '') {
    $stmt = $conn->prepare("INSERT INTO tasks (content, priority) VALUES (?, ?)");
    $stmt->bind_param("ss", $content, $priority);
    $stmt->execute();
    echo json_encode(["success" => true, "id" => $stmt->insert_id]);
    exit;
}
echo json_encode(["success" => false]);
