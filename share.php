<?php

include "config/db.php";

$token = $_GET['token'] ?? '';

$patient = $conn
->query("
SELECT *
FROM patients
WHERE share_token='$token'
")
->fetch_assoc();

if(!$patient){
    die("Invalid Link");
}

$patient_id = $patient['id'];

$exerciseResult = $conn->query("
SELECT *
FROM exercises
WHERE patient_id='$patient_id'
");
?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <title>Exercise Program</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <header class="topbar">

        <div class="logo">
            PhysioCare
        </div>

    </header>

    <div class="container">

        <div class="card">

            <h2>
                Exercise Program
            </h2>

            <p>
                <strong>Patient:</strong>
                <?php echo htmlspecialchars($patient['full_name']); ?>
            </p>

            <p>
                <strong>Mobile:</strong>
                <?php echo htmlspecialchars($patient['mobile']); ?>
            </p>

            <hr>

            <table>

                <thead>
                    <tr>
                        <th>Exercise</th>
                        <th>Sets</th>
                        <th>Reps</th>
                        <th>Notes</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
while($row=$exerciseResult->fetch_assoc()){
?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['exercise_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['sets_count']); ?></td>
                        <td><?php echo htmlspecialchars($row['reps_count']); ?></td>
                        <td><?php echo htmlspecialchars($row['notes']); ?></td>
                    </tr>
                    <?php
}
?>

                </tbody>

            </table>

        </div>

    </div>

    <footer>
        © 2026 PhysioCare
    </footer>

</body>

</html>