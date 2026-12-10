<?php
// Data layer: SQL queries for expenses (Create, Read, Update, Delete)
require_once __DIR__ . "/db.php";

function insertExpense($userId, $title, $amount, $category, $date) {
    $stmt = getConnection()->prepare(
        "INSERT INTO expenses (user_id, title, amount, category, expense_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isdss", $userId, $title, $amount, $category, $date);
    $stmt->execute();
}

function selectExpenses($userId) {
    $stmt = getConnection()->prepare(
        "SELECT * FROM expenses WHERE user_id = ? ORDER BY expense_date DESC, id DESC");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function selectExpense($id, $userId) {
    $stmt = getConnection()->prepare("SELECT * FROM expenses WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $id, $userId);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function updateExpense($id, $userId, $title, $amount, $category, $date) {
    $stmt = getConnection()->prepare(
        "UPDATE expenses SET title = ?, amount = ?, category = ?, expense_date = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("sdssii", $title, $amount, $category, $date, $id, $userId);
    $stmt->execute();
}

function deleteExpense($id, $userId) {
    $stmt = getConnection()->prepare("DELETE FROM expenses WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $id, $userId);
    $stmt->execute();
}
