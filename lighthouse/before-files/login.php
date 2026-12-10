<?php
require_once __DIR__ . "/../business/auth.php";

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (login(trim($_POST["username"]), $_POST["password"])) {
        header("Location: index.php");
        exit;
    }
    $error = "Wrong username or password.";
}

$pageTitle = "Login";
include "header.php";
?>
<h2>Login</h2>
<p class="error" id="error"><?= $error ?></p>
<form method="post" id="loginForm" class="card" novalidate>
    <div>Username</div>
    <input type="text" id="username" name="username">

    <div>Password</div>
    <input type="password" id="password" name="password">

    <button type="submit">Login</button>
</form>
<p class="note">Demo account: demo / demo1234</p>
<?php include "footer.php"; ?>
