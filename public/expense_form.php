<?php
// One page for both adding and editing an expense
require_once __DIR__ . "/../business/auth.php";
require_once __DIR__ . "/../business/expense_logic.php";
requireLogin();
$uid = $_SESSION["user_id"];
$id = (int) ($_GET["id"] ?? 0);

$expense = $id ? selectExpense($id, $uid) : ["title" => "", "amount" => "", "category" => "", "expense_date" => date("Y-m-d")];
if (!$expense) {
    header("Location: index.php");
    exit;
}

$error = "";
if ($_POST) {
    $data = [trim($_POST["title"]), $_POST["amount"], $_POST["category"], $_POST["expense_date"]];
    $error = checkExpense(...$data);
    if ($error == "") {
        $id ? updateExpense($id, $uid, ...$data) : insertExpense($uid, ...$data);
        header("Location: index.php");
        exit;
    }
    $expense = $_POST;
}
$pageTitle = $id ? "Edit Expense" : "Add Expense";
include "header.php";
?>
<h2><?= $pageTitle ?></h2>
<p class="error" id="error"><?= $error ?></p>
<form method="post" id="expenseForm" class="card" novalidate>
    <label for="title">Title</label>
    <input type="text" id="title" name="title" maxlength="100" value="<?= htmlspecialchars($expense["title"]) ?>">
    <label for="amount">Amount (SAR)</label>
    <input type="number" id="amount" name="amount" step="0.01" value="<?= htmlspecialchars($expense["amount"]) ?>">
    <label for="category">Category</label>
    <select id="category" name="category">
        <option value="">-- choose --</option>
        <?php foreach ($categories as $c): ?>
            <option <?= $c == $expense["category"] ? "selected" : "" ?>><?= $c ?></option>
        <?php endforeach; ?>
    </select>
    <label for="expense_date">Date</label>
    <input type="date" id="expense_date" name="expense_date" value="<?= htmlspecialchars($expense["expense_date"]) ?>">
    <button type="submit">Save</button>
    <a href="index.php">Cancel</a>
</form>
<?php include "footer.php"; ?>
