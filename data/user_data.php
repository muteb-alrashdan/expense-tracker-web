<?php
require_once __DIR__ . "/db.php";

function findUser($name) { return query("SELECT * FROM users WHERE username = ?", $name)[0] ?? null; }
function getBudget($uid) { return query("SELECT monthly_budget FROM users WHERE id = ?", $uid)[0]["monthly_budget"]; }
function updateBudget($uid, $budget) { query("UPDATE users SET monthly_budget = ? WHERE id = ?", $budget, $uid); }
