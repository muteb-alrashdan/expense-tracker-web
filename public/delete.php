<?php
require_once __DIR__ . "/../business/auth.php";
require_once __DIR__ . "/../data/expense_data.php";
requireLogin();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    deleteExpense((int) $_POST["id"], $_SESSION["user_id"]);
}
header("Location: index.php");
