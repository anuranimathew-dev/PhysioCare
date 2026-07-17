<?php

include "../config/db.php";

if (!isset($_SESSION['admin'])) {
    exit;
}

$id = intval($_POST['patient_id']);

$full_name = trim($_POST['full_name']);
$mobile = trim($_POST['mobile']);
$created_date = trim($_POST['created_date']);

$stmt = $conn->prepare("
UPDATE patients
SET
full_name=?,
mobile=?,
created_date=?
WHERE id=?
");

$stmt->bind_param(
    "sssi",
    $full_name,
    $mobile,
    $created_date,
    $id
);

$stmt->execute();

$conn->query("
DELETE FROM exercises
WHERE patient_id='$id'
");

$exercises = json_decode(
    $_POST['exercises'],
    true
);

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
        $id,
        $row['exercise_name'],
        $row['sets'],
        $row['reps'],
        $row['notes']
    );

    $stmt2->execute();
}

echo json_encode([
    "status"=>"success"
]);