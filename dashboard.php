<?php

include 'config/db.php';

if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>PhysioCare</title>


    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="assets/js/app.js"></script>

</head>

<body>

    <header class="topbar">

        <div class="logo">

            <div class="logo-icon">
                <i class="fa-solid fa-notes-medical"></i>
            </div>

            <span>PhysioCare</span>

        </div>

        <div class="top-right">

            Signed in as <strong>admin</strong>

            <button type="button" id="logoutBtn" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i>
                Log Out
            </button>
        </div>

    </header>


    <div class="container">

        <div class="card">

            <div class="list-header">

                <h2>
                    <i class="fa-solid fa-clipboard-list"></i>
                    Patient Programs
                </h2>

                <button id="openPatientModal" class="btn-primary">
                    <i class="fa-solid fa-plus"></i>
                    Add Patient
                </button>

            </div>

            <div class="search-box">

                <input type="text" id="search" placeholder="Search by name or mobile number...">

                <button type="button" id="clearSearch" class="btn-outline">
                    Clear
                </button>

            </div>

            <div class="table-responsive">

                <table>

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Full Name</th>
                            <th>Mobile</th>
                            <th>Created Date</th>
                            <th>Exercises</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="patientTableBody">

                    </tbody>

                </table>
                <div id="pagination" class="pagination"></div>
            </div>

        </div>

    </div>


    <footer>

        © 2026 PhysioCare — Home Exercise Program Manager.
        Built for better patient recovery.

    </footer>
    <div id="patientModal" class="modal">

        <div class="modal-content">

            <div class="modal-header">

                <h2 id="modalTitle">
                    Add Patient Exercise Program
                </h2>

                <button type="button" class="close-modal">
                    <i class="fa-solid fa-xmark"></i>
                </button>

            </div>

            <div class="modal-body">

                <input type="hidden" id="patient_id">


                <div class="form-row">

                    <div class="form-group">

                        <label>Patient Full Name *</label>

                        <input type="text" id="full_name" placeholder="e.g. Rahul Sharma" tabindex="1">

                        <span class="error-text" id="name_error"></span>

                    </div>

                    <div class="form-group">

                        <label>Mobile Number *</label>

                        <input type="text" id="mobile" maxlength="10" placeholder="e.g. 9876543210" tabindex="2">

                        <span class="error-text" id="mobile_error"></span>

                    </div>

                    <div class="form-group">

                        <label>Created Date *</label>

                        <input type="date" id="created_date" tabindex="3">

                        <span class="error-text" id="date_error"></span>

                    </div>

                </div>

                <div class="exercise-panel">

                    <div class="section-title">
                        EXERCISE DETAILS
                    </div>

                    <div id="exerciseContainer">
                    </div>

                    <button type="button" id="addExercise" class="btn-light">
                        <i class="fa-solid fa-plus"></i>
                        Add Another Exercise
                    </button>

                </div>

                <div class="button-group">

                    <button type="button" id="savePatient" class="btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Save Patient Program
                    </button>

                    <button type="button" id="updatePatient" class="btn-primary" style="display:none;">
                        <i class="fa-solid fa-pen"></i>
                        Update Patient Program
                    </button>

                </div>

            </div>

        </div>

    </div>

    <div id="viewModal" class="modal">

        <div class="modal-content">

            <div class="modal-header">

                <h2>Patient Exercise Program</h2>

                <button type="button" class="closeViewModal">
                    <i class="fa-solid fa-xmark"></i>
                </button>

            </div>

            <div class="modal-body">

                <div id="viewContent"></div>

            </div>

        </div>

    </div>
    <div id="logoutModal" class="modal">

        <div class="logout-modal-content">

            <div class="logout-icon">
                <i class="fa-solid fa-right-from-bracket"></i>
            </div>

            <h3>Logout</h3>

            <p>
                Are you sure you want to logout?
            </p>

            <div class="logout-actions">

                <button type="button" id="cancelLogout" class="btn-light">
                    Cancel
                </button>

                <a href="logout.php" class="btn-danger logout-link">
                    Logout
                </a>

            </div>

        </div>

    </div>
</body>

</html>