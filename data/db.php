<?php
// Data layer: database connection (default XAMPP settings)
function getConnection() {
    static $conn = null; // keep one connection open for the whole request
    if ($conn == null) {
        $conn = new mysqli("localhost", "root", "", "expense_tracker");
        $conn->set_charset("utf8mb4");
    }
    return $conn;
}
