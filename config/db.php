<?php

session_start();

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "physiocare";

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed");
}

$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");

$conn->select_db($dbname);

$conn->query("
CREATE TABLE IF NOT EXISTS patients(
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    mobile VARCHAR(20) NOT NULL,
    created_date DATE NOT NULL,
    share_token VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("
CREATE TABLE IF NOT EXISTS exercises(
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    exercise_name VARCHAR(255) NOT NULL,
    sets_count VARCHAR(50),
    reps_count VARCHAR(50),
    notes TEXT,
    FOREIGN KEY(patient_id) REFERENCES patients(id) ON DELETE CASCADE
)");

function generateToken()
{
    return bin2hex(random_bytes(16));
}
?>