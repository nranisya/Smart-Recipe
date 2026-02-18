<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id   = (int)$_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['recipe_name']);
    $cat  = mysqli_real_escape_string($conn, $_POST['category']);
    $time = (int)$_POST['cooking_time'];
    $ing  = mysqli_real_escape_string($conn, $_POST['ingredients']);
    $inst = mysqli_real_escape_string($conn, $_POST['instructions']);

    if (empty($name) || empty($cat) || empty($time) || empty($ing) || empty($inst)) {
        echo "Error: Please fill in all fields.";
        exit();
    }

    // current photo path
    $sqlCurrent = "SELECT photo_path FROM recipes WHERE id = $id";
    $resCurrent = $conn->query($sqlCurrent);
    if (!$resCurrent || $resCurrent->num_rows === 0) {
        echo "Recipe not found.";
        exit();
    }
    $currentRow   = $resCurrent->fetch_assoc();
    $currentPhoto = $currentRow['photo_path'];

    $photoPath = $currentPhoto;

    // handle new uploaded image (optional)
    if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $tmpName      = $_FILES['photo']['tmp_name'];
        $originalName = basename($_FILES['photo']['name']);
        $ext          = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowed      = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($ext, $allowed)) {
            echo "Invalid image type.";
            exit();
        }

        $newFileName = 'recipe_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;
        $destPath    = $uploadDir . $newFileName;

        if (!move_uploaded_file($tmpName, $destPath)) {
            echo "Failed to upload image.";
            exit();
        }

        if (!empty($currentPhoto) && file_exists($currentPhoto)) {
            @unlink($currentPhoto);
        }

        $photoPath = $destPath;
    }

    $photoEsc = $photoPath ? ("'" . mysqli_real_escape_string($conn, $photoPath) . "'") : "NULL";

    $sql = "UPDATE recipes SET 
                recipe_name   = '$name', 
                category      = '$cat', 
                cooking_time  = $time,
                ingredients   = '$ing', 
                instructions  = '$inst',
                photo_path    = $photoEsc
            WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "Update Successful!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
