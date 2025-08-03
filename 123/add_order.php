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
    $order_id = $_POST['order-id'];
    $customer_id = $_POST['customer-id'];
    $order_date = $_POST['order-date'];
    $total = $_POST['total'];
    $payment_method = $_POST['payment-method'];
    $sql = "INSERT INTO orders (order_id, customer_id, order_date, total, payment_method)
            VALUES ('$order_id', '$customer_id', '$order_date', '$total', '$payment_method')";
    if ($conn->query($sql) === TRUE) {
        echo "New order added successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
