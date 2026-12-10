<?php
// One page for both adding and editing an expense
require_once __DIR__ . "/../business/auth.php";
require_once __DIR__ . "/../business/expense_logic.php";
requireLogin();
$userId = $_SESSION["user_id"];

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
$expense = ["title" => "", "amount" => "", "category" => "", "expense_date" => date("Y-m-d")];

if ($id > 0) {
    $expense = selectExpense($id, $userId);
    if (!$expense) {
        header("Location: index.php");
        exit;
    }
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST["title"]);
    $amount = $_POST["amount"];
    $category = $_POST["category"];
    $date = $_POST["expense_date"];

    $error = checkExpense($title, $amount, $category, $date);
    if ($error == "") {
        if ($id > 0) {
            updateExpense($id, $userId, $title, $amount, $category, $date);
        } else {
            insertExpense($userId, $title, $amount, $category, $date);
        }
        header("Location: index.php");
        exit;
    }
    $expense = ["title" => $title, "amount" => $amount, "category" => $category, "expense_date" => $date];
}

$pageTitle = $id > 0 ? "Edit Expense" : "Add Expense";
include "header.php";
?>
<h2><?= $pageTitle ?></h2>
<p class="error" id="error"><?= $error ?></p>
<form method="post" id="expenseForm" class="card" novalidate>
    <div>Title</div>
    <input type="text" id="title" name="title" maxlength="100" value="<?= htmlspecialchars($expense["title"]) ?>">

    <div>Amount (SAR)</div>
    <input type="number" id="amount" name="amount" step="0.01" value="<?= htmlspecialchars($expense["amount"]) ?>">

    <div>Category</div>
    <select id="category" name="category">
        <option value="">-- choose --</option>
        <?php foreach ($categories as $c): ?>
            <option <?= $c == $expense["category"] ? "selected" : "" ?>><?= $c ?></option>
        <?php endforeach; ?>
    </select>

    <div>Date</div>
    <input type="date" id="expense_date" name="expense_date" value="<?= htmlspecialchars($expense["expense_date"]) ?>">

    <button type="submit">Save</button>
    <a href="index.php">Cancel</a>
</form>
<?php include "footer.php"; ?>
