<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "userinput");

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

$year = $_GET['year'] ?? null;
$month = $_GET['month'] ?? null;

if (!$year || !$month) {
    echo json_encode(["error" => "Missing year or month"]);
    exit;
}

$stmt = $conn->prepare("SELECT 
    SUM(energyEmissions) AS energyConsumption,
    SUM(transportation) AS transportation,
    SUM(excavation) AS excavation,
    SUM(wasteProduction) AS wasteProduction
FROM registration
WHERE year = ? AND month = ?");

$stmt->bind_param("is", $year, $month);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

echo json_encode($data);

$stmt->close();
$conn->close();
?>
