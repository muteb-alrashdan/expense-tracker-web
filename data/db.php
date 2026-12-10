<?php
// Data layer: one connection, and one function that runs any query safely
function query($sql, ...$values) {
    static $db = null;
    if (!$db) {
        $db = new mysqli("localhost", "root", "", "expense_tracker");
        $db->set_charset("utf8mb4");
    }
    $stmt = $db->prepare($sql);
    if ($values) $stmt->bind_param(str_repeat("s", count($values)), ...$values);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}
