<?php
require_once __DIR__ . "/../business/auth.php";
logout();
header("Location: login.php");
