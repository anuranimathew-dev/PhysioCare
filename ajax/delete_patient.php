<?php

include "../config/db.php";

$id = intval($_POST['id']);

$conn->query("
DELETE FROM patients
WHERE id='$id'
");

echo json_encode([
    "status"=>"success"
]);