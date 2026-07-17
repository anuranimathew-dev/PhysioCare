<?php

include "config/db.php";

$id = intval($_GET['id']);

$patient = $conn->query("
SELECT *
FROM patients
WHERE id='$id'
")->fetch_assoc();

$exercises = $conn->query("
SELECT *
FROM exercises
WHERE patient_id='$id'
");

?>

<!DOCTYPE html>
<html>
<head>
<title>Patient Exercises</title>
.css">
</head>
<body>

<div class="container">

<div class="card">

<h2>Patient Exercise Program</h2>

<p><strong>Name:</strong> <?php echo $patient['full_name']; ?></p>
<p><strong>Mobile:</strong> <?php echo $patient['mobile']; ?></p>
<p><strong>Date:</strong> <?php echo $patient['created_date']; ?></p>

<table>

<tr>
<th>Exercise</th>
<th>Sets</th>
<th>Reps</th>
<th>Notes</th>
</tr>

<?php while($row = $exercises->fetch_assoc()) { ?>

<tr>
<td><?php echo htmlspecialchars($row['exercise_name']); ?></td>
<td><?php echo htmlspecialchars($row['sets_count']); ?></td>
<td><?php echo htmlspecialchars($row['reps_count']); ?></td>
<td><?php echo htmlspecialchars($row['notes']); ?></td>
</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>