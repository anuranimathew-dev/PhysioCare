<?php

include "../config/db.php";

$id = intval($_GET['id']);

$patient = $conn
->query("
SELECT *
FROM patients
WHERE id='$id'
")
->fetch_assoc();

$exerciseResult = $conn->query("
SELECT *
FROM exercises
WHERE patient_id='$id'
");

$exercises = [];

while($row = $exerciseResult->fetch_assoc()){
    $exercises[] = $row;
}

echo json_encode([
    "patient"=>$patient,
    "exercises"=>$exercises
]);