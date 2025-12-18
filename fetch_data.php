<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "userinput";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch the most recent record
$sql = "SELECT * FROM registration ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    
    // Prepare data for JSON response
    $response = [
        'status' => 'success',
        'data' => [
            'energyEmissions' => $row['energyEmissions'],
            'wasteProduction' => $row['wasteProduction'],
            'transportation' => $row['transportation'],
            'excavation' => $row['excavation'],
            'totalEmission' => $row['totalEmission']
        ] // This closing bracket was missing
    ];
    
    header('Content-Type: application/json');
    echo json_encode($response);
} else {
    // No records found - use default values
    $response = [
        'status' => 'success',
        'data' => [
            'energyEmissions' => 5200,
            'wasteProduction' => 600,
            'transportation' => 4800,
            'excavation' => 1850,
            'totalEmission' => 12450
        ]
    ];
    
    header('Content-Type: application/json');
    echo json_encode($response);
}

$conn->close();
?>