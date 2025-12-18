<?php
// retrieve_data.php

// Database connection
$conn = new mysqli('localhost', 'root', '', 'userinput');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare and execute the SELECT query
$sql = "SELECT electricity, naturalGas, heatingOil, vehicleType, milesDriven, fuelType, diet, foodExpenditure, wasteGenerated, recyclingPercentage FROM registration2";
$result = $conn->query($sql);

// Check if there are results
if ($result->num_rows > 0) {
    // Start the HTML table
    echo "<table border='1'>
            <tr>
                <th>Electricity</th>
                <th>Natural Gas</th>
                <th>Heating Oil</th>
                <th>Vehicle Type</th>
                <th>Miles Driven</th>
                <th>Fuel Type</th>
                <th>Diet</th>
                <th>Food Expenditure</th>
                <th>Waste Generated</th>
                <th>Recycling Percentage</th>
            </tr>";

    // Fetch and display each row of data
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row['electricity']) . "</td>
                <td>" . htmlspecialchars($row['naturalGas']) . "</td>
                <td>" . htmlspecialchars($row['heatingOil']) . "</td>
                <td>" . htmlspecialchars($row['vehicleType']) . "</td>
                <td>" . htmlspecialchars($row['milesDriven']) . "</td>
                <td>" . htmlspecialchars($row['fuelType']) . "</td>
                <td>" . htmlspecialchars($row['diet']) . "</td>
                <td>" . htmlspecialchars($row['foodExpenditure']) . "</td>
                <td>" . htmlspecialchars($row['wasteGenerated']) . "</td>
                <td>" . htmlspecialchars($row['recyclingPercentage']) . "</td>
              </tr>";
    }

    // End the HTML table
    echo "</table>";
} else {
    echo "No records found.";
}

// Close the connection
$conn->close();
?>