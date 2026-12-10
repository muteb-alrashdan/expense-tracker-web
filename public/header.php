<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Track your daily expenses and monthly budget.">
    <title><?= $pageTitle ?> - Expense Tracker</title>
    <link rel="icon" href="data:,">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <h1>Expense Tracker</h1>
    <?php if (isset($_SESSION["user_id"])): ?>
        <nav>
            <span><?= htmlspecialchars($_SESSION["username"]) ?></span>
            <a href="logout.php">Logout</a>
        </nav>
    <?php endif; ?>
</header>
<main>
