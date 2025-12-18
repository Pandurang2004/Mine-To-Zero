<?php
// Database configuration
$servername = "localhost"; // Change if your database server is different
$username = "root"; // Your database username
$password = ""; // Your database password
$dbname = "input"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if($conn)
{
    echo "hello";
}
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $electricity = $_POST['electricity'];
    $naturalGas = $_POST['naturalGas'];
    $heatingOil = $_POST['heatingOil'];
    $energySource = $_POST['energySource'];
    $vehicleType = $_POST['vehicleType'];
    $milesDriven = $_POST['milesDriven'];
    $fuelType = $_POST['fuelType'];
    $publicTransport = $_POST['publicTransport'];
    $flights = $_POST['flights'];
    $flightDistance = $_POST['flightDistance'];
    $transportationPreferences = $_POST['transportationPreferences'];
    $avgExpenditure = $_POST['avgExpenditure'];
    $wasteProduced = $_POST['wasteProduced'];
    $recycling = $_POST['recycling'];
    $composting = $_POST['composting'];

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO userinput (electricity, naturalGas, heatingOil, energySource, vehicleType, milesDriven, fuelType, publicTransport, flights, flightDistance, transportationPreferences, avgExpenditure, wasteProduced, recycling, composting) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ddsssssdddsdss", $electricity, $naturalGas, $heatingOil, $energySource, $vehicleType, $milesDriven, $fuelType, $publicTransport, $flights, $flightDistance, $transportationPreferences, $avgExpenditure, $wasteProduced, $recycling, $composting);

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