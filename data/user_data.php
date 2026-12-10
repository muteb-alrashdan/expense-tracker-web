<?php
// Data layer: SQL queries for users
require_once __DIR__ . "/db.php";

function findUserByName($username) {
    $stmt = getConnection()->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function getBudget($userId) {
    $stmt = getConnection()->prepare("SELECT monthly_budget FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc()["monthly_budget"];
}

function updateBudget($userId, $budget) {
    $stmt = getConnection()->prepare("UPDATE users SET monthly_budget = ? WHERE id = ?");
    $stmt->bind_param("di", $budget, $userId);
    $stmt->execute();
}
