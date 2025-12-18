<?php
session_start(); // Start the session

// Database connection
$conn = new mysqli('localhost', 'root', '', 'test');

// Check connection

if($conn)
{
   // echo "connection ok";
}
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if(isset($_POST['login']))
{
    $email=$_POST['email'];
    $password=$_POST['password'];
    $query="select * from registration where email='$email' && password='$password'";
    $data= mysqli_query($conn,$query);

    $total=mysqli_num_rows($data);
   // echo $total;

if($total==1)
{
    //echo "login ok";

    $_SESSION['email']= $email;
    header('location:second.html');
}
else{
    echo "login failed";
}


}
// Handle login

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN FAILED</title>
    <link rel="stylesheet" href="bootstrap.css"/>
    <style>
        body {
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
        }
        .container {
            margin-top: 100px;
            text-align: center;
        }
        .success-message {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
       .btn {
    display: inline-block; /* Makes the button inline */
    padding: 10px 20px; /* Vertical and horizontal padding */
    font-size: 16px; /* Font size */
    font-weight: bold; /* Bold text */
    color: white; /* Text color */
    background-color: #ff7200; /* Default background color */
    border: none; /* No border */
    border-radius: 4px; /* Rounded corners */
    text-decoration: none; /* No underline */
    text-align: center; /* Center text */
    cursor: pointer; /* Pointer cursor on hover */
    transition: background-color 0.3s ease; /* Smooth transition for background color */
}

.btn:hover {
    background-color: #ff7200; /* Background color on hover */
}
    </style>
</head>
<body>
    <div class="container">
        <div class="success-message">
            <h1>LOGIN FAILED!!</h1>
            <p>Check your credentials again</p>
            <a href="index.html" class="btn btn-primary">Go to Login Page</a>
        </div>
    </div>
</body>
</html>