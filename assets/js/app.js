$(document).ready(function () {
    let exerciseCount = 0;

    loadPatients();

    /* ==========================
       OPEN ADD PATIENT POPUP
    ========================== */

    $("#openPatientModal").click(function () {

        $("#patient_id").val("");
        $("#full_name").val("");
        $("#mobile").val("");
        let today = new Date().toISOString().split('T')[0];
        $("#created_date").val(today);
        $("#exerciseContainer").html("");

        exerciseCount = 0;

        addExerciseRow();

        $("#savePatient").show();
        $("#updatePatient").hide();

        $("#modalTitle").text("Add Patient Exercise Program");

        $("#patientModal").fadeIn(function(){

$("#full_name").focus();

});

    });

    /* ==========================
       CLOSE POPUP
    ========================== */

    $(".close-modal").click(function () {
        $("#patientModal").fadeOut();
    });

    $(window).click(function (e) {

        if ($(e.target).is("#patientModal")) {
            $("#patientModal").fadeOut();
        }

    });

    /* ==========================
       ADD EXERCISE ROW
    ========================== */

function addExerciseRow(
    exercise = "",
    sets = "",
    reps = "",
    notes = ""
){

    exerciseCount++;

    $("#exerciseContainer").append(`
        <div class="exercise-card">

            <div class="exercise-header">
                EXERCISE ${exerciseCount}
            </div>

            <div class="exercise-row">

           <div class="field-group">

    <input
        type="text"
        class="exercise"
        placeholder="Exercise Name"
        value="${exercise}">

    <div class="field-error exercise-error"></div>

</div>

<div class="field-group">

    <input
        type="number"
        class="sets"
        placeholder="Sets"
        value="${sets}">

    <div class="field-error sets-error"></div>

</div>

<div class="field-group">

    <input
        type="number"
        class="reps"
        placeholder="Reps"
        value="${reps}">

    <div class="field-error reps-error"></div>

</div>
<div class="field-group">

    <input
        type="text"
        class="notes"
        placeholder="Notes"
        value="${notes}">

</div>

                ${exerciseCount > 1 ? `
                <button
                    type="button"
                    class="btn-danger removeExercise">
                    Remove
                </button>
                ` : ''}

            </div>

        </div>
    `);
}
    /* ==========================
       INITIAL EXERCISE
    ========================== */

    $("#addExercise").click(function () {

        addExerciseRow();

    });

    /* ==========================
       REMOVE ROW
    ========================== */

   $(document).on(
    "click",
    ".removeExercise",
    function(){

        if($(".exercise-card").length <= 1){

            showToast(
                "At least one exercise is required",
                "error"
            );

            return;
        }

        $(this).closest(".exercise-card").remove();

    }
);

    /* ==========================
       SAVE PATIENT
    ========================== */

    $("#savePatient").click(function () {

        let full_name = $("#full_name").val().trim();
        let mobile = $("#mobile").val().trim();
        let created_date = $("#created_date").val();
if(!validateForm()){

    showToast(
        "Please correct highlighted fields",
        "error"
    );

    return;
}

        let exercises = [];

        $(".exercise-card").each(function () {

            exercises.push({

                exercise_name: $(this).find(".exercise").val(),
                sets: $(this).find(".sets").val(),
                reps: $(this).find(".reps").val(),
                notes: $(this).find(".notes").val()

            });

        });

        $.ajax({

            url: "ajax/save_patient.php",
            type: "POST",

            data: {

                full_name: full_name,
                mobile: mobile,
                created_date: created_date,
                exercises: JSON.stringify(exercises)

            },

            success: function () {

    $("#patientModal").fadeOut();

    loadPatients();

    showToast(
        "✅ Patient Program Saved Successfully",
        "success"
    );

}

        });

    });

    /* ==========================
       UPDATE PATIENT
    ========================== */

    $("#updatePatient").click(function () {

        let exercises = [];

        $(".exercise-card").each(function () {

            exercises.push({

                exercise_name: $(this).find(".exercise").val(),
                sets: $(this).find(".sets").val(),
                reps: $(this).find(".reps").val(),
                notes: $(this).find(".notes").val()

            });

        });

        $.ajax({

            url: "ajax/update_patient.php",
            type: "POST",

            data: {

                patient_id: $("#patient_id").val(),

                full_name: $("#full_name").val(),
                mobile: $("#mobile").val(),
                created_date: $("#created_date").val(),

                exercises: JSON.stringify(exercises)

            },

           success: function () {

    $("#patientModal").fadeOut();

    loadPatients();

    showToast(
        "✅ Patient Program Updated Successfully",
        "success"
    );

}

        });

    });

    /* ==========================
       EDIT PATIENT
    ========================== */

    $(document).on(
        "click",
        ".editPatient",
        function () {

            let id = $(this).data("id");

            $.get(
                "ajax/get_patient.php",
                { id: id },
                function (response) {

                    let res = JSON.parse(response);

                    $("#patient_id").val(res.patient.id);

                    $("#full_name").val(res.patient.full_name);

                    $("#mobile").val(res.patient.mobile);

                    $("#created_date").val(res.patient.created_date);

                    $("#exerciseContainer").html("");

                    exerciseCount = 0;

                    $.each(
                        res.exercises,
                        function (i, item) {

                            addExerciseRow(
                                item.exercise_name,
                                item.sets_count,
                                item.reps_count,
                                item.notes
                            );

                        }
                    );

                    $("#savePatient").hide();

                    $("#updatePatient").show();

                    $("#modalTitle").text(
                        "Update Patient Program"
                    );

                    $("#patientModal").fadeIn(function(){

                        $("#full_name").focus();

                    });
                }
            );

        }
    );

    /* ==========================
       SEARCH
    ========================== */
$("#search").keyup(function(){

    currentPage = 1;

    loadPatients(
        $(this).val(),
        currentPage
    );

});
$("#clearSearch").click(function(){

    $("#search").val('');

    currentPage = 1;

    loadPatients('', currentPage);

});

});

/* ==========================
   LOAD PATIENTS
========================== */
let currentPage = 1;

function loadPatients(search = '', page = 1){

    $.get(
        'ajax/get_patients.php',
        {
            search: search,
            page: page
        },
        function(response){

            let res = JSON.parse(response);

            let rows = '';

            $.each(res.patients,function(i,row){

                let shareUrl =
                window.location.origin +
                '/physiocare/share.php?token=' +
                row.share_token;

                rows += `
                <tr>

                    <td>${i + 1}</td>

                    <td>${row.full_name}</td>

                    <td>${row.mobile}</td>

                    <td>${row.created_date}</td>

                    <td>
                        <span class="badge">
                            ${row.total_exercises} Exercise(s)
                        </span>
                    </td>

                    <td>

                        <div class="action-buttons">

                            <button
                                class="btn-view viewPatient"
                                data-id="${row.id}"><i class="fa-solid fa-eye"></i>
                                View
                            </button>

                            <button
                                class="btn-outline editPatient"
                                data-id="${row.id}"><i class="fa-solid fa-pen"></i>
                                Update
                            </button>

                            <button
                                class="btn-share"
                                onclick="copyLink('${shareUrl}')"><i class="fa-solid fa-link"></i>
                                Share Link
                            </button>

                            <button
                                class="btn-whatsapp"
                                onclick="shareWhatsApp('${shareUrl}')"><i class="fa-brands fa-whatsapp"></i>
                                WhatsApp
                            </button>

                        </div>

                    </td>

                </tr>
                `;
            });

            if(rows === ''){

                rows = `
                <tr>
                    <td colspan="6" style="text-align:center;padding:40px;">
                        No patient programs found
                    </td>
                </tr>
                `;
            }

            $("#patientTableBody").html(rows);

            renderPagination(
                res.totalPages,
                res.currentPage
            );
        }
    );
}
function renderPagination(totalPages,currentPage){

    let html = '';

    if(totalPages <= 1){

        $("#pagination").html('');
        return;
    }

    html += `
    <button
        class="page-btn"
        data-page="${currentPage - 1}"
        ${currentPage == 1 ? 'disabled' : ''}>
        Prev
    </button>
    `;

    for(let i=1;i<=totalPages;i++){

        html += `
        <button
        class="page-btn ${i == currentPage ? 'active' : ''}"
        data-page="${i}">
        ${i}
        </button>
        `;
    }

    html += `
    <button
        class="page-btn"
        data-page="${currentPage + 1}"
        ${currentPage == totalPages ? 'disabled' : ''}>
        Next
    </button>
    `;

    $("#pagination").html(html);
}
/* ==========================
   COPY LINK
========================== */
function copyLink(url) {

    navigator.clipboard.writeText(url)
    .then(function () {

        showToast(
            "✅ Share link copied to clipboard successfully!",
            "success"
        );

    })
    .catch(function(){

        showToast(
            "❌ Failed to copy share link",
            "error"
        );

    });

}

/* ==========================
   WHATSAPP SHARE
========================== */

function shareWhatsApp(url) {

    window.open(
        "https://wa.me/?text=" +
        encodeURIComponent(url),
        "_blank"
    );

}

/* ==========================
   VIEW PATIENT
========================== */

$(document).on(
    "click",
    ".viewPatient",
    function(){

        let id = $(this).data("id");

        $.get(
            "ajax/get_patient.php",
            {id:id},
            function(response){

                let res = JSON.parse(response);

                let html = `
                    <div class="view-info">

                        <p>
                            <strong>Patient Name:</strong>
                            ${res.patient.full_name}
                        </p>

                        <p>
                            <strong>Mobile:</strong>
                            ${res.patient.mobile}
                        </p>

                        <p>
                            <strong>Created Date:</strong>
                            ${res.patient.created_date}
                        </p>

                    </div>

                    <table class="exercise-view-table">

                        <thead>
                            <tr>
                                <th>Exercise</th>
                                <th>Sets</th>
                                <th>Reps</th>
                                <th>Notes</th>
                            </tr>
                        </thead>

                        <tbody>
                `;

                $.each(
                    res.exercises,
                    function(i,item){

                        html += `
                            <tr>

                                <td>${item.exercise_name}</td>

                                <td>${item.sets_count}</td>

                                <td>${item.reps_count}</td>

                                <td>${item.notes}</td>

                            </tr>
                        `;
                    }
                );

                html += `
                        </tbody>
                    </table>
                `;

                $("#viewContent").html(html);

                $("#viewModal").fadeIn();

            }
        );

    }
);
$(document).on("click", ".closeViewModal", function () {

    $("#viewModal").fadeOut();

});

$(window).click(function(e){

    if($(e.target).is("#viewModal")){
        $("#viewModal").fadeOut();
    }

});
function showToast(message,type='success'){

    $("#toast")
    .removeClass("toast-success toast-error")
    .addClass("toast-" + type)
    .html(message)
    .fadeIn();

    setTimeout(function(){

        $("#toast").fadeOut();

    },3000);
}

function validateForm(){

    let valid = true;

    $(".error-text").html("");

    $(".input-error").removeClass("input-error");

    if($("#full_name").val().trim() == ""){

        $("#name_error").html("Patient name is required");

        $("#full_name")
            .addClass("input-error")
            .focus();

        return false;
    }

    let mobile = $("#mobile").val().trim();

    if(mobile == ""){

        $("#mobile_error").html("Mobile number is required");

        $("#mobile")
            .addClass("input-error")
            .focus();

        return false;
    }

    if(!/^[0-9]{10}$/.test(mobile)){

        $("#mobile_error").html("Enter valid 10 digit mobile number");

        $("#mobile")
            .addClass("input-error")
            .focus();

        return false;
    }

    if($("#created_date").val() == ""){

        $("#date_error").html("Created date is required");

        $("#created_date")
            .addClass("input-error")
            .focus();

        return false;
    }
$(".field-error").html("");

$(".exercise-card").each(function(index){

    let exercise = $(this).find(".exercise").val().trim();
    let sets = $(this).find(".sets").val().trim();
    let reps = $(this).find(".reps").val().trim();

    $(this).find("input").removeClass("input-error");

    if(exercise === ''){

        $(this).find(".exercise")
            .addClass("input-error")
            .focus();

        $(this)
            .find(".exercise-error")
            .html("Exercise name is required");

        valid = false;
        return false;
    }

    if(sets === ''){

        $(this).find(".sets")
            .addClass("input-error")
            .focus();

        $(this)
            .find(".sets-error")
            .html("Sets is required");

        valid = false;
        return false;
    }

    if(reps === ''){

        $(this).find(".reps")
            .addClass("input-error")
            .focus();

        $(this)
            .find(".reps-error")
            .html("Reps is required");

        valid = false;
        return false;
    }

});

    return valid;
}
$(document).on(
    "click",
    "#logoutBtn",
    function(){

        $("#logoutModal").fadeIn();

    }
);

$(document).on(
    "click",
    "#cancelLogout",
    function(){

        $("#logoutModal").fadeOut();

    }
);

$(window).click(function(e){

    if($(e.target).is("#logoutModal")){

        $("#logoutModal").fadeOut();

    }

});
$(document).on(
    'click',
    '.page-btn',
    function(){

        let page = $(this).data('page');

        if(!page){
            return;
        }

        currentPage = page;

        loadPatients(
            $("#search").val(),
            currentPage
        );
    }
);
$("#logoutBtn").click(function(){

    $("#logoutModal").fadeIn();

});

$("#cancelLogout").click(function(){

    $("#logoutModal").fadeOut();

});

$(window).click(function(e){

    if($(e.target).is("#logoutModal")){

        $("#logoutModal").fadeOut();

    }

});