<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$servername = "localhost";
$username = "root"; 
$password = "";
$dbname = "fast_food_management";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $supplier_name = $_POST['supplier-name'];
    $supplier_id = $_POST['supplier-id'];
    $phone = $_POST['phone'];
    $items = $_POST['items'];
    $sql = "INSERT INTO suppliers (supplier_id, supplier_name, phone, items)
            VALUES ('$supplier_id', '$supplier_name', '$phone', '$items')";
    if ($conn->query($sql) === TRUE) {
        echo "New supplier added successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>
