<?php
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "fast_food_management"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
 
    $customer_name = $_POST['customer-name'];
    $customer_id = $_POST['customer-id'];
    $phone = $_POST['phone'];
    $order_history = $_POST['order-history'];

    $sql = "INSERT INTO customers (customer_id, customer_name, phone, order_history) 
            VALUES ('$customer_id', '$customer_name', '$phone', '$order_history')";

    if ($conn->query($sql) === TRUE) {
        echo "New customer added successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
