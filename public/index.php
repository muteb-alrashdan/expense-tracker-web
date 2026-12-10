<?php
require_once __DIR__ . "/../business/auth.php";
require_once __DIR__ . "/../business/expense_logic.php";
requireLogin();
$uid = $_SESSION["user_id"];

if ($_POST) { // save the monthly budget
    $new = $_POST["budget"];
    if (is_numeric($new) && $new >= 0 && $new <= 1000000) updateBudget($uid, $new);
    header("Location: index.php");
    exit;
}
$expenses = selectExpenses($uid);
$budget = getBudget($uid);
$spent = monthTotal($expenses);
$pageTitle = "My Expenses";
include "header.php";
?>
<h2>This month</h2>
<div class="summary">
    <?php foreach (["Budget" => $budget, "Spent" => $spent, "Remaining" => $budget - $spent] as $name => $value): ?>
        <div class="card"><?= $name ?><strong class="<?= $value < 0 ? "over" : "" ?>"><?= number_format($value, 2) ?> SAR</strong></div>
    <?php endforeach; ?>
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
<?php if (!$expenses) echo "<p>No expenses yet.</p>"; ?>
<?php include "footer.php"; ?>
