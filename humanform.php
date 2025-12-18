<?php
header('Content-Type: application/json');

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "userinput";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(['status' => 'error', 'message' => 'Connection failed: ' . $conn->connect_error]));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Prepare all form data with proper validation
        $data = [
            // Energy
            'electricity' => (float)($_POST['electricity'] ?? 0),
            'naturalGas' => (float)($_POST['naturalGas'] ?? 0),
            'heatingOil' => (float)($_POST['heatingOil'] ?? 0),
            'propane' => (float)($_POST['propane'] ?? 0),
            
            // Vehicles
            'vehicleType1' => !empty($_POST['vehicleType1']) ? $_POST['vehicleType1'] : '',
            'milesDriven1' => (int)($_POST['milesDriven1'] ?? 0),
            'fuelType1' => !empty($_POST['fuelType1']) ? $_POST['fuelType1'] : '',
            
            'vehicleType2' => !empty($_POST['vehicleType2']) ? $_POST['vehicleType2'] : null,
            'milesDriven2' => !empty($_POST['vehicleType2']) ? (int)($_POST['milesDriven2'] ?? 0) : null,
            'fuelType2' => !empty($_POST['vehicleType2']) ? $_POST['fuelType2'] : null,
            
            'vehicleType3' => !empty($_POST['vehicleType3']) ? $_POST['vehicleType3'] : null,
            'milesDriven3' => !empty($_POST['vehicleType3']) ? (int)($_POST['milesDriven3'] ?? 0) : null,
            'fuelType3' => !empty($_POST['vehicleType3']) ? $_POST['fuelType3'] : null,
            
            'vehicleType4' => !empty($_POST['vehicleType4']) ? $_POST['vehicleType4'] : null,
            'milesDriven4' => !empty($_POST['vehicleType4']) ? (int)($_POST['milesDriven4'] ?? 0) : null,
            'fuelType4' => !empty($_POST['vehicleType4']) ? $_POST['fuelType4'] : null,
            
            'vehicleType5' => !empty($_POST['vehicleType5']) ? $_POST['vehicleType5'] : null,
            'milesDriven5' => !empty($_POST['vehicleType5']) ? (int)($_POST['milesDriven5'] ?? 0) : null,
            'fuelType5' => !empty($_POST['vehicleType5']) ? $_POST['fuelType5'] : null,
            
            'vehicleType6' => !empty($_POST['vehicleType6']) ? $_POST['vehicleType6'] : null,
            'milesDriven6' => !empty($_POST['vehicleType6']) ? (int)($_POST['milesDriven6'] ?? 0) : null,
            'fuelType6' => !empty($_POST['vehicleType6']) ? $_POST['fuelType6'] : null,
            
            // Other fields
            'transportationPreferences' => $_POST['transportationPreferences'] ?? '',
            'fuelExpenditure' => (int)($_POST['fuelExpenditure'] ?? 0),
            'wasteGenerated' => (float)($_POST['wasteGenerated'] ?? 0),
            'recycling' => (float)($_POST['recycling'] ?? 0),
            'year' => (int)($_POST['year'] ?? date('Y')),
            'month' => $_POST['month'] ?? '',
            
            // Results
            'energyEmissions' => (float)($_POST['energyEmissions'] ?? 0),
            'wasteProduction' => (float)($_POST['wasteProduction'] ?? 0),
            'transportation' => (float)($_POST['transportation'] ?? 0),
            'excavation' => (float)($_POST['excavation'] ?? 0),
            'totalEmission' => (float)($_POST['totalEmission'] ?? 0)
        ];

        // Prepare SQL query
        $sql = "INSERT INTO registration (
            electricity, naturalGas, heatingOil, propane,
            vehicleType1, milesDriven1, fuelType1,
            vehicleType2, milesDriven2, fuelType2,
            vehicleType3, milesDriven3, fuelType3,
            vehicleType4, milesDriven4, fuelType4,
            vehicleType5, milesDriven5, fuelType5,
            vehicleType6, milesDriven6, fuelType6,
            transportationPreferences, fuelExpenditure,
            wasteGenerated, recycling, year, month,
            energyEmissions, wasteProduction, transportation,
            excavation, totalEmission
        ) VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 
            ?, ?, ?
        )";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }

        // Bind parameters
        $stmt->bind_param(
            "ddddssisssisssisssisssisddisddddd",
            $data['electricity'], $data['naturalGas'], $data['heatingOil'], $data['propane'],
            $data['vehicleType1'], $data['milesDriven1'], $data['fuelType1'],
            $data['vehicleType2'], $data['milesDriven2'], $data['fuelType2'],
            $data['vehicleType3'], $data['milesDriven3'], $data['fuelType3'],
            $data['vehicleType4'], $data['milesDriven4'], $data['fuelType4'],
            $data['vehicleType5'], $data['milesDriven5'], $data['fuelType5'],
            $data['vehicleType6'], $data['milesDriven6'], $data['fuelType6'],
            $data['transportationPreferences'], $data['fuelExpenditure'],
            $data['wasteGenerated'], $data['recycling'], $data['year'], $data['month'],
            $data['energyEmissions'], $data['wasteProduction'], $data['transportation'],
            $data['excavation'], $data['totalEmission']
        );

        if (!$stmt->execute()) {
            throw new Exception("Execute failed: " . $stmt->error);
        }

        echo json_encode([
            'status' => 'success',
            'message' => 'Data saved successfully!',
            'insert_id' => $stmt->insert_id
        ]);

        $stmt->close();
    } catch (Exception $e) {
        echo json_encode([
            'status' => 'error',
            'message' => $e->getMessage(),
            'sql_error' => $conn->error ?? null
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method'
    ]);
}

$conn->close();
?>