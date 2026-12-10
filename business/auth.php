<?php
// Business layer: login and logout rules
require_once __DIR__ . "/../data/user_data.php";
session_start();

function login($username, $password) {
    $user = findUserByName($username);
    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        return true;
    }
    return false;
}

// Protected pages call this first
function requireLogin() {
    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }
}

function logout() {
    session_destroy();
}
