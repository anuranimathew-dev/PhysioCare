<?php
include "config/db.php";

if(isset($_SESSION['admin']))
{
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>PhysioCare Login</title>

    <link rel="stylesheet" href="assets/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

</head>

<body>

<div class="login-wrapper">

    <div class="login-card">

        <div class="login-logo">
            <i class="fa-solid fa-notes-medical"></i>
        </div>

        <h1>PhysioCare</h1>

        <p>Home Exercise Program Manager</p>

        <form id="loginForm">

            <div class="form-group">

                <label>Username</label>

                <input
                    type="text"
                    name="username"
                    id="username"
                    value="admin"
                    placeholder="Enter Username"
                    required>

            </div>

            <div class="form-group">

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    value="admin123"
                    placeholder="Enter Password"
                    required>

            </div>

            <button type="submit" class="btn-primary login-btn">
                Login
            </button>

            <div id="loginMessage"></div>

        </form>

    </div>

</div>

<script>

$("#loginForm").submit(function(e){

    e.preventDefault();

    $("#loginMessage").html("");

    $.ajax({

        url:"ajax/login.php",
        type:"POST",

        data:{
            username:$("#username").val(),
            password:$("#password").val()
        },

        success:function(response){

            let res = JSON.parse(response);

            if(res.status === "success")
            {
                $("#loginMessage")
                .html('<div class="success-msg">Login Successful...</div>');

                setTimeout(function(){

                    window.location='dashboard.php';

                },1000);
            }
            else
            {
                $("#loginMessage")
                .html('<div class="error-msg">'+res.message+'</div>');
            }

        }

    });

});

</script>

</body>
</html>