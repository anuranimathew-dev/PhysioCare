<?php

include "../config/db.php";

$search = $_GET['search'] ?? '';
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;

$limit = 5;

if($page < 1){
    $page = 1;
}

$offset = ($page - 1) * $limit;

$where = "";

if($search != ''){

    $search = $conn->real_escape_string($search);

    $where = "
    WHERE
    p.full_name LIKE '%$search%'
    OR
    p.mobile LIKE '%$search%'
    ";
}

$totalQuery = $conn->query("
SELECT COUNT(*) total
FROM patients p
$where
");

$totalRow = $totalQuery->fetch_assoc();

$totalRecords = $totalRow['total'];

$totalPages = ceil($totalRecords / $limit);

$sql = "
SELECT
p.*,
COUNT(e.id) total_exercises

FROM patients p

LEFT JOIN exercises e
ON e.patient_id = p.id

$where

GROUP BY p.id

ORDER BY p.id DESC

LIMIT $offset,$limit
";

$result = $conn->query($sql);

$patients = [];

while($row = $result->fetch_assoc()){

    $patients[] = $row;

}

echo json_encode([
    "patients" => $patients,
    "totalPages" => $totalPages,
    "currentPage" => $page
]);