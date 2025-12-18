<?php
$host = 'localhost';
$db = 'methane';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
if($conn){
    echo"hii"
;}
$source = $_POST['source'];
$activity = $_POST['activity'];
$amount = $_POST['amount'];
$method = $_POST['method'];
$date = $_POST['date'];

$sql = "INSERT INTO methane_data (source, activity, amount, method, date)
        VALUES ('$source', '$activity', '$amount', '$method', '$date')";

if ($conn->query($sql) === TRUE) {
  echo "Data saved successfully!";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
