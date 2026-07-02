<?php
include_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();
if ($db) {
    echo "✅ Database connected!";
} else {
    echo "❌ Database connection failed!";
}
?>