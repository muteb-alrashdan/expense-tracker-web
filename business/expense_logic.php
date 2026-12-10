<?php
// Business layer: validation and budget calculation
require_once __DIR__ . "/../data/expense_data.php";
require_once __DIR__ . "/../data/user_data.php";

$categories = ["Food", "Transport", "Bills", "Shopping", "Other"];

// Returns an error message, or "" if the data is valid
function checkExpense($title, $amount, $category, $date) {
    global $categories;
    if ($title == "" || mb_strlen($title) > 100) {
        return "Title is required (100 characters maximum).";
    }
    if (!is_numeric($amount) || $amount <= 0 || $amount > 1000000) {
        return "Amount must be a number between 0 and 1,000,000.";
    }
    if (!in_array($category, $categories)) {
        return "Please choose a category.";
    }
    $d = DateTime::createFromFormat("Y-m-d", $date);
    if (!$d || $d->format("Y-m-d") != $date) {
        return "Please enter a valid date.";
    }
    return "";
}

// Total spent in the current month
function monthTotal($expenses) {
    $total = 0;
    foreach ($expenses as $e) {
        if (substr($e["expense_date"], 0, 7) == date("Y-m")) {
            $total += $e["amount"];
        }
    }
    return $total;
}
