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
    <title>Global Recipes - Explore</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-50 pb-28">

    <!-- TOP BAR -->
    <div class="bg-orange-600 text-white p-5 shadow-lg sticky top-0 z-10">
        <h1 class="text-xl font-bold text-center">WORLD RECIPE FINDER</h1>
        <p class="text-[10px] text-center opacity-80 uppercase tracking-widest">
            Browse global cuisines for new ideas
        </p>
    </div>

    <!-- MAIN CONTENT -->
    <div class="max-w-md mx-auto p-4 space-y-4">

        <!-- Area / style selector -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-4">
            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">
                Choose Cuisine / Style
            </label>
            <div class="flex space-x-2">
                <select id="areaSelect"
                        class="flex-1 border rounded-xl px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-orange-500">
                    <option value="" disabled selected>Loading cuisines...</option>
                </select>

                <button id="loadMealsBtn"
                        class="px-4 py-2 bg-orange-500 text-white text-xs font-bold rounded-xl shadow-sm active:scale-95">
                    Explore
                </button>
            </div>
            <p class="text-[11px] text-gray-400 mt-1">
                Choose a cuisine to explore popular dishes and see basic halal indicators.
            </p>
        </div>

        <!-- Loader -->
        <div id="loader" class="hidden text-center py-6">
            <i class="fa fa-spinner fa-spin text-3xl text-orange-500"></i>
            <p class="text-gray-400 mt-2 text-sm">Loading recipes...</p>
        </div>

        <!-- List of meals -->
        <div id="mealsList" class="space-y-4"></div>
    </div>

    <!-- BOTTOM NAV -->
    <div class="fixed bottom-0 left-0 right-0 bg-white border-t p-3 flex justify-around items-center max-w-md mx-auto z-50">
        <a href="index.php" class="text-gray-400 flex flex-col items-center">
            <i class="fa fa-plus-circle text-xl"></i>
            <span class="text-[10px] font-bold">Add</span>
        </a>
        <a href="list.php" class="text-gray-400 flex flex-col items-center">
            <i class="fa fa-list text-xl"></i>
            <span class="text-[10px] font-bold">List</span>
        </a>
        <a href="search.php" class="text-gray-400 flex flex-col items-center">
            <i class="fa fa-magnifying-glass text-xl"></i>
            <span class="text-[10px] font-bold">Search</span>
        </a>
        <a href="external_api.php" class="text-orange-500 flex flex-col items-center">
            <i class="fa fa-globe text-xl"></i>
            <span class="text-[10px] font-bold">Explore</span>
        </a>
        <a href="profile.php" class="text-gray-400 flex flex-col items-center">
            <i class="fa fa-user text-xl"></i>
            <span class="text-[10px] font-bold">Profile</span>
        </a>
    </div>


    <script src="js/local-storage.js"></script>
    <script>RecipeStorage.init();</script>
    <!-- External JS file -->
    <script src="js/external_api.js"></script>
    
</body>
</html>
