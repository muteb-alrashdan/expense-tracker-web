<?php
// Business layer: login rules
require_once __DIR__ . "/../data/user_data.php";
session_start();

function login($username, $password) {
    $user = findUser($username);
    if (!$user || !password_verify($password, $user["password"])) return false;
    session_regenerate_id(true);
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["username"] = $user["username"];
    return true;
}

function requireLogin() {
    if (isset($_SESSION["user_id"])) return;
    header("Location: login.php");
    exit;
}
