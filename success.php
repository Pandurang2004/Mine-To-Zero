<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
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
            <h1>Registration Successful!</h1>
            <p>Thank you for registering. Your account has been created successfully.</p>
            <a href="index.html" class="btn btn-primary">Go to Login Page</a>
        </div>
    </div>
</body>
</html>