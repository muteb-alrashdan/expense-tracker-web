<?php
require_once __DIR__ . "/db.php";

function selectExpenses($uid) { return query("SELECT * FROM expenses WHERE user_id = ? ORDER BY expense_date DESC, id DESC", $uid); }
function selectExpense($id, $uid) { return query("SELECT * FROM expenses WHERE id = ? AND user_id = ?", $id, $uid)[0] ?? null; }
function deleteExpense($id, $uid) { query("DELETE FROM expenses WHERE id = ? AND user_id = ?", $id, $uid); }
function insertExpense($uid, $title, $amount, $category, $date) {
    query("INSERT INTO expenses (user_id, title, amount, category, expense_date) VALUES (?, ?, ?, ?, ?)", $uid, $title, $amount, $category, $date);
}
function updateExpense($id, $uid, $title, $amount, $category, $date) {
    query("UPDATE expenses SET title = ?, amount = ?, category = ?, expense_date = ? WHERE id = ? AND user_id = ?", $title, $amount, $category, $date, $id, $uid);
}
