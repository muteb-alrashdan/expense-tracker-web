<?php
require_once __DIR__ . "/../business/auth.php";
session_destroy();
header("Location: login.php");
