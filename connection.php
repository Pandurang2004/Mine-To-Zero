<?php
// Database configuration
$servername = "localhost"; // Change if your database server is different
$username = "root"; // Your database username
$password = ""; // Your database password
$dbname = "userinput"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $electricity = $_POST['electricity'];
    $naturalGas = $_POST['naturalGas'];
    $heatingOil = $_POST['heatingOil'];
    $propane = $_POST['propane'];
    $vehicleType = $_POST['vehicleType'];
    $milesDriven = $_POST['milesDriven'];
    $fuelType = $_POST['fuelType'];
    $transportationPreferences = $_POST['transportationPreferences'];
    $fuelExpenditure = $_POST['fuelExpenditure'];
    $wasteGenerated = $_POST['wasteGenerated'];
    $recycling = $_POST['recycling'];
    $year=$_POST['year'];
    $month=$_POST['month'];

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO registration2(electricity, naturalGas, heatingOil,propane,vehicleType, milesDriven, fuelType, transportationPreferences, fuelExpenditure, wasteGenerated, recycling, year, month) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?,?)");
    $stmt->bind_param("ddssssssdddss", $electricity, $naturalGas, $heatingOil,$propane, $vehicleType, $milesDriven, $fuelType, $transportationPreferences, $fuelExpenditure, $wasteGenerated, $recycling,$year,$month);

    // Execute the statement
    if ($stmt->execute()) {
        echo "<script>alert('New record created successfully');</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>