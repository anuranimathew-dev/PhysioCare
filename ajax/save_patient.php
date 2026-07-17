<?php

include "../config/db.php";

if (!isset($_SESSION['admin'])) {
    exit;
}

$full_name   = trim($_POST['full_name']);
$mobile      = trim($_POST['mobile']);
$created_date = trim($_POST['created_date']);

$token = generateToken();

$stmt = $conn->prepare("
INSERT INTO patients
(full_name,mobile,created_date,share_token)
VALUES (?,?,?,?)
");

$stmt->bind_param(
    "ssss",
    $full_name,
    $mobile,
    $created_date,
    $token
);

$stmt->execute();

$patient_id = $conn->insert_id;

$exercises = json_decode($_POST['exercises'], true);

foreach ($exercises as $row) {

    $stmt2 = $conn->prepare("
    INSERT INTO exercises
    (
    patient_id,
    exercise_name,
    sets_count,
    reps_count,
    notes
    )
    VALUES
    (
    ?,?,?,?,?
    )
    ");

    $stmt2->bind_param(
        "issss",
        $patient_id,
        $row['exercise_name'],
        $row['sets'],
        $row['reps'],
        $row['notes']
    );

    $stmt2->execute();
}

echo json_encode([
    "status" => "success"
]);