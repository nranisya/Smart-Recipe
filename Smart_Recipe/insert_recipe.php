<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get text fields from Add Recipe form
    $name = $_POST['recipe_name']   ?? '';
    $cat  = $_POST['category']      ?? '';
    $time = (int)($_POST['cooking_time'] ?? 0);
    $ing  = $_POST['ingredients']   ?? '';
    $inst = $_POST['instructions']  ?? '';
    $date = date("Y-m-d");

    // Default: no photo
    $photoPath = null;

    // Handle photo upload if provided
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $tmpName  = $_FILES['photo']['tmp_name'];
        $origName = basename($_FILES['photo']['name']);

        $ext     = pathinfo($origName, PATHINFO_EXTENSION);
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array(strtolower($ext), $allowed)) {
            echo "Invalid image type. Please upload JPG, JPEG, PNG, or GIF.";
            exit;
        }

        $safeName   = uniqid('recipe_', true) . '.' . $ext;
        $targetPath = $uploadDir . $safeName;

        if (move_uploaded_file($tmpName, $targetPath)) {
            $photoPath = $targetPath;
        } else {
            echo "Failed to upload image.";
            exit;
        }
    }

    // Escape values
    $nameEsc  = $conn->real_escape_string($name);
    $catEsc   = $conn->real_escape_string($cat);
    $ingEsc   = $conn->real_escape_string($ing);
    $instEsc  = $conn->real_escape_string($inst);
    $photoEsc = $photoPath ? ("'" . $conn->real_escape_string($photoPath) . "'") : "NULL";

    // Insert into recipes table (recipe_name + cooking_time)
    $sql = "
        INSERT INTO recipes (recipe_name, category, cooking_time, date_created, ingredients, instructions, photo_path)
        VALUES ('$nameEsc', '$catEsc', $time, '$date', '$ingEsc', '$instEsc', $photoEsc)
    ";

    if ($conn->query($sql) === TRUE) {
        echo "Successfully Saved!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
