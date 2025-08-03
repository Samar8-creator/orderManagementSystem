<?php

$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "fast_food_management";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$emp_name = $_POST['emp-name'];
$emp_id = $_POST['emp-id'];
$position = $_POST['position'];
$shift = $_POST['shift'];

$sql = "INSERT INTO employees (emp_name, emp_id, position, shift)
VALUES ('$emp_name', '$emp_id', '$position', '$shift')";

if ($conn->query($sql) === TRUE) {
    echo "New employee added successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
