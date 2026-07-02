<?php
// clean-test.php - NO OUTPUT BEFORE HEADERS
header('Content-Type: application/json');

// Test without including database.php first
echo json_encode([
    "test" => "pure json",
    "status" => "ok"
]);
?>