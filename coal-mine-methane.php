<?php
include 'methane.php'; // Use the same connection file from previous example

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input data
    $mine_name = $conn->real_escape_string($_POST['mine_name']);
    $location = $conn->real_escape_string($_POST['location']);
    $mine_type = $conn->real_escape_string($_POST['mine_type']);
    $measurement_date = $conn->real_escape_string($_POST['measurement_date']);
    $ventilation_air = floatval($_POST['ventilation_air_methane']);
    $drainage_system = floatval($_POST['drainage_system_methane']);
    $gas_utilization = $conn->real_escape_string($_POST['gas_utilization']);
    $utilization_method = isset($_POST['utilization_method']) ? $conn->real_escape_string($_POST['utilization_method']) : '';
    $reduction_measures = $conn->real_escape_string($_POST['reduction_measures']);
    
    // Calculate emissions (simplified calculation)
    // Conversion factors: 1 m³ CH4 = 0.67 kg, 1440 minutes in day
    $total_methane_m3_day = ($ventilation_air + $drainage_system) * 1440;
    $calculated_emission = $total_methane_m3_day * 0.67 / 1000; // Convert to tons
    $co2_equivalent = $calculated_emission * 84; // Using 20-yr GWP
    
    // Get user ID (assuming you have user authentication)
    session_start();
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
    
    // Insert into database
    $stmt = $conn->prepare("INSERT INTO coal_mine_emissions 
        (mine_name, location, mine_type, measurement_date, ventilation_air_methane, 
        drainage_system_methane, gas_utilization, utilization_method, calculated_emission, 
        co2_equivalent, reduction_measures, user_id) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param("ssssddsssdds", 
        $mine_name, $location, $mine_type, $measurement_date, $ventilation_air,
        $drainage_system, $gas_utilization, $utilization_method, $calculated_emission,
        $co2_equivalent, $reduction_measures, $user_id);
    
    if ($stmt->execute()) {
        $emission_id = $stmt->insert_id;
        $success_message = "Data submitted successfully! Emission ID: $emission_id";
    } else {
        $error_message = "Error: " . $stmt->error;
    }
    
    $stmt->close();
}

// Fetch historical data if user is logged in
$historical_data = [];
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT * FROM coal_mine_emissions WHERE user_id = $user_id ORDER BY measurement_date DESC LIMIT 10";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
        $historical_data[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coal Mine Methane Monitoring</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        
        .info-card {
            background-color: #f8f9fa;
            border-left: 4px solid #17a2b8;
            padding: 15px;
            margin-bottom: 20px;
        }
        .body{
            background-color:rgb(21, 21, 20);
        }
        .emission-highlight {
            font-size: 1.2rem;
            color: #dc3545;
            font-weight: bold;
        }
        .form-section {
            margin-bottom: 30px;
            padding: 20px;
            background-color: white;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        .chart-container {
            height: 300px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <h1 class="text-center mb-4">Coal Mine Methane Monitoring</h1>
        
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php elseif (isset($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-8">
                <div class="form-section">
                    <h2>Enter Mine Data</h2>
                    <form method="POST" action="">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="mine_name" class="form-label">Mine Name</label>
                                <input type="text" class="form-control" id="mine_name" name="mine_name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="location" class="form-label">Location</label>
                                <input type="text" class="form-control" id="location" name="location" required>
                            </div>
                            
                            <div class="col-md-4">
                                <label for="mine_type" class="form-label">Mine Type</label>
                                <select class="form-select" id="mine_type" name="mine_type" required>
                                    <option value="">Select type</option>
                                    <option value="underground">Underground Mine</option>
                                    <option value="surface">Surface Mine</option>
                                    <option value="abandoned">Abandoned Mine</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="measurement_date" class="form-label">Measurement Date</label>
                                <input type="date" class="form-control" id="measurement_date" name="measurement_date" required>
                            </div>
                            <div class="col-md-4">
                                <label for="gas_utilization" class="form-label">Gas Utilization</label>
                                <select class="form-select" id="gas_utilization" name="gas_utilization" required>
                                    <option value="no">No Utilization</option>
                                    <option value="partial">Partial Utilization</option>
                                    <option value="yes">Full Utilization</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="ventilation_air_methane" class="form-label">Ventilation Air Methane (m³/min)</label>
                                <input type="number" step="0.01" class="form-control" id="ventilation_air_methane" name="ventilation_air_methane" required>
                            </div>
                            <div class="col-md-6">
                                <label for="drainage_system_methane" class="form-label">Drainage System Methane (m³/min)</label>
                                <input type="number" step="0.01" class="form-control" id="drainage_system_methane" name="drainage_system_methane" required>
                            </div>
                            
                            <div class="col-12" id="utilizationMethodGroup" style="display: none;">
                                <label for="utilization_method" class="form-label">Utilization Method</label>
                                <input type="text" class="form-control" id="utilization_method" name="utilization_method" placeholder="e.g., Power generation, flaring, etc.">
                            </div>
                            
                            <div class="col-12">
                                <label for="reduction_measures" class="form-label">Reduction Measures (if any)</label>
                                <textarea class="form-control" id="reduction_measures" name="reduction_measures" rows="2"></textarea>
                            </div>
                            
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Calculate Emissions</button>
                            </div>
                        </div>
                    </form>
                </div>
                
                <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($calculated_emission)): ?>
                <div class="info-card">
                    <h3>Emission Results</h3>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Total Methane Emission:</strong></p>
                            <p class="emission-highlight"><?php echo number_format($calculated_emission, 2); ?> tons CH4/day</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>CO₂ Equivalent (20-yr GWP):</strong></p>
                            <p class="emission-highlight"><?php echo number_format($co2_equivalent, 2); ?> tons CO₂e/day</p>
                        </div>
                    </div>
                    
                    <div class="chart-container">
                        <canvas id="emissionChart"></canvas>
                    </div>
                    
                    <h4>Reduction Opportunities</h4>
                    <ul>
                        <li><strong>Ventilation Air Methane (VAM) Utilization:</strong> Consider thermal oxidation or power generation</li>
                        <li><strong>Drainage System Optimization:</strong> Improve methane capture rates</li>
                        <li><strong>Mine Gas Utilization:</strong> Explore options for power generation or pipeline injection</li>
                    </ul>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="col-md-4">
                <div class="info-card">
                    <h3>About Coal Mine Methane</h3>
                    <p>Coal mines are a significant source of methane emissions, with:</p>
                    <ul>
                        <li>Underground mines typically emitting 10-25 m³ CH4/ton coal</li>
                        <li>Surface mines emitting 0.5-5 m³ CH4/ton coal</li>
                        <li>Abandoned mines continuing to emit for decades</li>
                    </ul>
                    <p>Methane has 84x the global warming potential of CO₂ over 20 years.</p>
                </div>
                
                <?php if (!empty($historical_data)): ?>
                <div class="info-card">
                    <h3>Historical Data</h3>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Mine</th>
                                    <th>CH4 (t/d)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($historical_data as $record): ?>
                                <tr>
                                    <td><?php echo date('M Y', strtotime($record['measurement_date'])); ?></td>
                                    <td><?php echo substr($record['mine_name'], 0, 10); ?>..</td>
                                    <td><?php echo number_format($record['calculated_emission'], 1); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="chart-container">
                        <canvas id="historyChart"></canvas>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Show/hide utilization method field based on selection
        document.getElementById('gas_utilization').addEventListener('change', function() {
            const methodGroup = document.getElementById('utilizationMethodGroup');
            methodGroup.style.display = (this.value !== 'no') ? 'block' : 'none';
        });
        
        <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($calculated_emission)): ?>
        // Emission results chart
        const emissionCtx = document.getElementById('emissionChart').getContext('2d');
        new Chart(emissionCtx, {
            type: 'doughnut',
            data: {
                labels: ['Ventilation Air', 'Drainage System'],
                datasets: [{
                    data: [
                        <?php echo $ventilation_air * 1440 * 0.67 / 1000; ?>,
                        <?php echo $drainage_system * 1440 * 0.67 / 1000; ?>
                    ],
                    backgroundColor: ['#ff6384', '#36a2eb'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Methane Sources Breakdown'
                    }
                }
            }
        });
        <?php endif; ?>
        
        <?php if (!empty($historical_data)): ?>
        // Historical data chart
        const historyCtx = document.getElementById('historyChart').getContext('2d');
        new Chart(historyCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_map(function($item) { 
                    return date('M Y', strtotime($item['measurement_date'])); 
                }, $historical_data)); ?>,
                datasets: [{
                    label: 'Methane Emissions (tons/day)',
                    data: <?php echo json_encode(array_map(function($item) { 
                        return $item['calculated_emission']; 
                    }, $historical_data)); ?>,
                    borderColor: '#dc3545',
                    backgroundColor: 'rgba(220, 53, 69, 0.1)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
        <?php endif; ?>
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>