<!-- /* index.php is considered the main page for adding new recipes */ -->

<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RecipePro - Add</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 pb-24">
    <div class="bg-orange-500 text-white p-5 shadow-lg sticky top-0 z-10 flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-center">NEW RECIPE</h1>
            <p class="text-xs opacity-90">
                Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!
            </p>
        </div>
        <a href="logout.php"
           class="text-xs font-bold bg-white/20 px-3 py-1 rounded-full hover:bg-white/30">
            Logout
        </a>
    </div>

    <div class="max-w-md mx-auto p-6">
        <!-- IMPORTANT: enctype for file upload -->
        <form id="recipeForm"
              class="bg-white p-6 rounded-3xl shadow-sm space-y-4 border border-gray-100"
              enctype="multipart/form-data">

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Recipe Name</label>
                <input type="text" name="recipe_name" placeholder="e.g. Grilled Chicken"
                       class="w-full border-b-2 p-2 outline-none focus:border-orange-500 transition-colors" required>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Category</label>
                <select name="category"
                        class="w-full border-b-2 p-2 outline-none focus:border-orange-500" required>
                    <option value="" disabled selected>Select Category</option>
                    <option value="Breakfast">Breakfast</option>
                    <option value="Lunch">Lunch</option>
                    <option value="Dinner">Dinner</option>
                    <option value="Snack">Snack</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">
                    Cooking Time (minutes)
                </label>
                <input type="number" name="cooking_time" placeholder="e.g. 30"
                    class="w-full border-b-2 p-2 outline-none focus:border-orange-500 transition-colors"
                    required>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Ingredients</label>
                <textarea name="ingredients" placeholder="List your ingredients here..."
                          class="w-full border p-2 rounded-xl bg-gray-50 focus:ring-2 focus:ring-orange-500 outline-none transition-all"
                          rows="3" required></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Instructions</label>
                <textarea name="instructions" placeholder="How to cook it..."
                          class="w-full border p-2 rounded-xl bg-gray-50 focus:ring-2 focus:ring-orange-500 outline-none transition-all"
                          rows="3" required></textarea>
            </div>

            <!-- PHOTO INPUT: gallery OR camera -->
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">
                    Dish Photo (optional)
                </label>
                <input
                    type="file"
                    name="photo"
                    accept="image/*"
                    class="w-full text-sm"
                >
                <p class="text-[11px] text-gray-400 mt-1">
                    You can choose an image from your device or take a new photo with the camera.
                </p>
            </div>

            <button type="submit"
                    class="w-full bg-orange-500 text-white font-bold py-4 rounded-2xl shadow-lg active:scale-95 transition-all mt-4">
                <i class="fa fa-save mr-2"></i> SAVE RECIPE
            </button>
        </form>
    </div>

    <!-- BOTTOM NAV -->
    <div class="fixed bottom-0 left-0 right-0 bg-white border-t p-3 flex justify-around items-center max-w-md mx-auto z-50">
        <a href="list.php" class="text-gray-400 flex flex-col items-center">
            <i class="fa fa-list text-xl"></i>
            <span class="text-[10px] font-bold">List</span>
        </a>

         <a href="index.php" class="text-orange-500 flex flex-col items-center">
            <i class="fa fa-plus-circle text-xl"></i>
            <span class="text-[10px] font-bold">Add</span>
        </a>

        <a href="search.php" class="text-gray-400 flex flex-col items-center">
            <i class="fa fa-magnifying-glass text-xl"></i>
            <span class="text-[10px] font-bold">Search</span>
        </a>

        <a href="external_api.php" class="text-gray-400 flex flex-col items-center">
            <i class="fa fa-globe text-xl"></i>
            <span class="text-[10px] font-bold">Explore</span>
        </a>

        <a href="profile.php" class="text-gray-400 flex flex-col items-center">
            <i class="fa fa-user text-xl"></i>
            <span class="text-[10px] font-bold">Profile</span>
        </a>
    </div>



    <script src="js/local-storage.js"></script>
    
    <script>
    RecipeStorage.init(); // Initialize on load
    </script>

    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="js/index.js"></script>

    
</body>
</html>
