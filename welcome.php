<?php
// Initialize the session
session_start();
 
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        img{ width: 250px; margin-top: 0; }
        .watermark { margin-top: 120px; }
        h1{ text-decoration: underline; text-decoration-color: #efff16; }
        body{ font: 14px sans-serif; text-align: center; }
        body{
            font-family: consolas;
            width: 100%;
            height: 100%;
            background-image: url(abu.png); }
        .btn-warning{
            font-family: consolas;
            background-color: #efff16;
            color: #000000;
            border: 3px solid #000000;
        }
        .btn-danger{
            font-family: consolas;
            background-color: #efff16;
            color: #000000;
            border: 3px solid #000000;
        }
        .btn-warning:hover{
            font-family: consolas;
            background-color: #000000;
            color: #efff16;
            border: 3px solid #efff16;
        }
        .btn-danger:hover{
            font-family: consolas;
            background-color: #000000;
            color: #efff16;
            border: 3px solid #efff16;
        }
    </style>
</head>
<body>
    <h1 class="my-5">Hi, <b><?php echo htmlspecialchars($_SESSION["username"]); ?></b>. Welcome to star-it site.</h1>
    <p>
        <a href="reset-password.php" class="btn btn-warning">Reset Your Password</a>
        <a href="logout.php" class="btn btn-danger ml-3">Sign Out of Your Account</a>
    </p>
    <div class="watermark">
        <h6>supported by</h6>
        <img src="morningstar.png">
    </div>
    
</body>
</html>