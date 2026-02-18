<?php 
include 'db_connect.php'; 

if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit();
}

$id = $_GET['id'];

if (!is_numeric($id)) {
    header("Location: list.php");
    exit();
}

$id = (int)$id;

$result = $conn->query("SELECT * FROM recipes WHERE id = $id");
if (!$result || $result->num_rows === 0) {
    header("Location: list.php");
    exit();
}
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit All Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 pb-24">
    <div class="bg-blue-600 text-white p-5 shadow-lg sticky top-0 z-10 flex items-center">
        <a href="list.php" class="mr-4"><i class="fa fa-arrow-left"></i></a>
        <h1 class="text-xl font-bold flex-1 text-center mr-8">EDIT EVERYTHING</h1>
    </div>

    <div class="max-w-md mx-auto p-6">
        <!-- enctype is REQUIRED for files -->
        <form id="editForm" class="bg-white p-6 rounded-3xl shadow-sm space-y-4"
              method="post" action="update_logic.php" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Recipe Name</label>
                <input type="text" name="recipe_name"
                       value="<?php echo htmlspecialchars($row['recipe_name']); ?>"
                       class="w-full border-b-2 p-2 outline-none focus:border-blue-500" required>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Category</label>
                <select name="category" class="w-full border-b-2 p-2 outline-none" required>
                    <option value="Breakfast" <?php if ($row['category'] == 'Breakfast') echo 'selected'; ?>>Breakfast</option>
                    <option value="Lunch" <?php if ($row['category'] == 'Lunch') echo 'selected'; ?>>Lunch</option>
                    <option value="Dinner" <?php if ($row['category'] == 'Dinner') echo 'selected'; ?>>Dinner</option>
                    <option value="Snack" <?php if ($row['category'] == 'Snack') echo 'selected'; ?>>Snack</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Cooking Time (minutes)</label>
                <input type="number" name="cooking_time"
                       value="<?php echo (int)$row['cooking_time']; ?>"
                       class="w-full border-b-2 p-2 outline-none" required>
            </div>

            <!-- current image -->
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Current Image</label>
                <?php if (!empty($row['photo_path'])): ?>
                    <img id="currentImage"
                         src="<?php echo htmlspecialchars($row['photo_path']); ?>"
                         alt="Recipe image"
                         class="w-32 h-32 object-cover rounded-lg mb-2">
                <?php else: ?>
                    <img id="currentImage"
                         src=""
                         alt="Recipe image"
                         class="w-32 h-32 object-cover rounded-lg mb-2 hidden">
                    <p class="text-xs text-gray-400">No image uploaded.</p>
                <?php endif; ?>
            </div>

            <!-- change image -->
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Change Image</label>
                <input type="file" name="photo" id="photoInput"
                       accept="image/*"
                       class="w-full border p-2 rounded-lg bg-gray-50 text-sm">
                <p class="text-[10px] text-gray-400 mt-1">
                    Leave empty if you do not want to change the image.
                </p>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Ingredients</label>
                <textarea name="ingredients"
                          class="w-full border p-2 rounded-lg bg-gray-50 text-sm"
                          rows="3" required><?php echo htmlspecialchars($row['ingredients']); ?></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Instructions</label>
                <textarea name="instructions"
                          class="w-full border p-2 rounded-lg bg-gray-50 text-sm"
                          rows="3" required><?php echo htmlspecialchars($row['instructions']); ?></textarea>
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-lg mt-4">
                SAVE ALL CHANGES
            </button>
        </form>
    </div>

    <!-- bottom nav same as before -->



    <script src="js/local-storage.js"></script>
    
    <script>
    RecipeStorage.init();

    // Track this edit as recent view
    RecipeStorage.addRecent(<?php echo $row['id']; ?>, '<?php echo addslashes($row['recipe_name']); ?>', '<?php echo $row['photo_path']; ?>');
    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="js/edit.js"></script>

</body>
</html>
