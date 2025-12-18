<?php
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

// Get the record ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch data from database
$sql = "SELECT * FROM registration WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $data = $result->fetch_assoc();
    
    // Calculate values for the exploration page
    $energyData = [
        $data['energyEmissions'],
        $data['energyEmissions'] * 0.5,  // Example reduction values
        $data['energyEmissions'] * 0.2,
        $data['energyEmissions'] * 0.3
    ];
    
    $transportData = [
        $data['transportation'],
        $data['transportation'] * 0.6,
        $data['transportation'] * 0.2,
        $data['transportation'] * 0.2
    ];
    
    $excavationData = [
        $data['excavation'],
        $data['excavation'] * 0.5,
        $data['excavation'] * 0.3,
        $data['excavation'] * 0.2
    ];
    
    $wasteData = [
        $data['wasteProduction'],
        $data['wasteProduction'] * 0.5,
        $data['wasteProduction'] * 0.3,
        $data['wasteProduction'] * 0.2
    ];
    
    $totalEmissions = $data['totalEmission'];
    
    // Convert to JSON for JavaScript
    $energyJson = json_encode($energyData);
    $transportJson = json_encode($transportData);
    $excavationJson = json_encode($excavationData);
    $wasteJson = json_encode($wasteData);
    
} else {
    die("No record found with ID: $id");
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Keep all the head content from your original exploration page -->
    <!-- ... -->
</head>
<body>
    <!-- Keep all your HTML content from the exploration page -->
    <!-- ... -->

    <script>
        // Initialize charts with PHP data
        document.addEventListener('DOMContentLoaded', function() {
            // Get data from PHP
            const energyData = <?php echo $energyJson; ?>;
            const transportData = <?php echo $transportJson; ?>;
            const excavationData = <?php echo $excavationJson; ?>;
            const wasteData = <?php echo $wasteJson; ?>;
            const totalEmissions = <?php echo $totalEmissions; ?>;
            
            // Set displayed values
            document.getElementById('totalEmissions').textContent = totalEmissions.toLocaleString() + ' kg CO₂';
            document.getElementById('energyEmissions').textContent = energyData[0].toLocaleString() + ' kg CO₂';
            document.getElementById('transportEmissions').textContent = transportData[0].toLocaleString() + ' kg CO₂';
            document.getElementById('excavationEmissions').textContent = excavationData[0].toLocaleString() + ' kg CO₂';
            document.getElementById('wasteEmissions').textContent = wasteData[0].toLocaleString() + ' kg CO₂';
            
            // Rest of your chart initialization code
            // ...
        });
    </script>
</body>
</html>