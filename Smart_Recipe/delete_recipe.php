<?php
include 'db_connect.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    // Delete the record based on the Unique ID 
    $sql = "DELETE FROM recipes WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "Deleted";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>