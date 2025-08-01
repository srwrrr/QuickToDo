<?php
require 'db.php';

$id = $_POST['id'] ?? 0;
$content = trim($_POST['content']);
if ($content !== "") {
    $stmt = $conn->prepare("UPDATE tasks SET content = ? WHERE id = ?");
    $stmt->bind_param("si", $content, $id);
    $stmt->execute();
    echo json_encode(["success" => true]);
    exit;
}
echo json_encode(["success" => false]);
