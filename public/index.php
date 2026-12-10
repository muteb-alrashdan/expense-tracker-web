<?php
require_once __DIR__ . "/../business/auth.php";
require_once __DIR__ . "/../business/expense_logic.php";
requireLogin();
$userId = $_SESSION["user_id"];

// Save the monthly budget
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newBudget = $_POST["budget"];
    if (is_numeric($newBudget) && $newBudget >= 0 && $newBudget <= 1000000) {
        updateBudget($userId, $newBudget);
    }
    header("Location: index.php");
    exit;
}

$expenses = selectExpenses($userId);
$budget = getBudget($userId);
$spent = monthTotal($expenses);
$remaining = $budget - $spent;

$pageTitle = "My Expenses";
include "header.php";
?>
<h2>This month</h2>
<div class="summary">
    <div class="card">Budget<strong><?= number_format($budget, 2) ?> SAR</strong></div>
    <div class="card">Spent<strong><?= number_format($spent, 2) ?> SAR</strong></div>
    <div class="card">Remaining<strong class="<?= $remaining < 0 ? "over" : "" ?>"><?= number_format($remaining, 2) ?> SAR</strong></div>
</div>

<form method="post" class="inline">
    <label for="budget">Monthly budget</label>
    <input type="number" id="budget" name="budget" min="0" step="0.01" value="<?= $budget ?>" required>
    <button type="submit">Save</button>
</form>

<h2>Expenses</h2>
<p><a class="button" href="expense_form.php">Add expense</a></p>

<div class="table-box">
<table>
    <tr><th>Date</th><th>Title</th><th>Category</th><th>Amount</th><th>Actions</th></tr>
    <?php foreach ($expenses as $e): ?>
    <tr>
        <td><?= $e["expense_date"] ?></td>
        <td><?= htmlspecialchars($e["title"]) ?></td>
        <td><?= $e["category"] ?></td>
        <td><?= number_format($e["amount"], 2) ?></td>
        <td>
            <a href="expense_form.php?id=<?= $e["id"] ?>">Edit</a>
            <form method="post" action="delete.php" class="delete-form">
                <input type="hidden" name="id" value="<?= $e["id"] ?>">
                <button type="submit" class="danger">Delete</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
<?php if (count($expenses) == 0): ?>
    <p>No expenses yet.</p>
<?php endif; ?>
<?php include "footer.php"; ?>
