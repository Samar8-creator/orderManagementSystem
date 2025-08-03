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
    // Get form data
    $item_name = $_POST['item-name'];
    $item_id = $_POST['item-id'];
    $quantity = $_POST['quantity'];
    $supplier_id = $_POST['supplier-id'];
    $sql = "INSERT INTO inventory (item_id, item_name, quantity, supplier_id)
            VALUES ('$item_id', '$item_name', '$quantity', '$supplier_id')";

    if ($conn->query($sql) === TRUE) {
        echo "New item added successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>
