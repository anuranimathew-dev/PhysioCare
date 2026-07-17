<?php

include "../config/db.php";

$username = trim($_POST['username']);
$password = trim($_POST['password']);

if (
    $username === "admin" &&
    $password === "admin123"
) {

    $_SESSION['admin'] = true;

    echo json_encode([
        "status" => "success"
    ]);
} else {

    echo json_encode([
        "status" => "error",
        "message" => "Invalid username or password"
    ]);
}