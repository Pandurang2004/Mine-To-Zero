<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "data1";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create methane_emissions table if it doesn't exist
$sql = "CREATE TABLE IF NOT EXISTS coal_mine_emissions (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT(6) UNSIGNED,
    source_type VARCHAR(50) NOT NULL,
    quantity DECIMAL(10,2) NOT NULL,
    measurement_unit VARCHAR(20) NOT NULL,
    time_period VARCHAR(20) NOT NULL,
    emission_factor DECIMAL(10,4) NOT NULL,
    calculated_emission DECIMAL(10,2) NOT NULL,
    submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reduction_strategy VARCHAR(255),
    reduction_target DECIMAL(5,2),
    FOREIGN KEY (user_id) REFERENCES users(id)
)";

if ($conn->query($sql) === FALSE) {
    echo "Error creating table: " . $conn->error;
}
?>