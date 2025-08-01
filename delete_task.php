<?php
require 'db.php';
$id = $_POST['id'] ?? 0;
$conn->query("DELETE FROM tasks WHERE id = $id");
echo json_encode(["success" => true]);
