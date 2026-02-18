<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RecipePro - Search</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 pb-20">

    <div class="bg-orange-500 text-white p-5 shadow-lg sticky top-0 z-10">
        <h1 class="text-xl font-bold text-center">SEARCH RECIPES</h1>
    </div>

    <div class="max-w-md mx-auto p-6">
        <div class="relative">
            <i class="fa fa-search absolute left-4 top-4 text-gray-400"></i>
            <input type="text" id="searchInput" placeholder="Type the recipe name..." 
                class="w-full bg-white border-none rounded-2xl py-3 pl-12 pr-4 shadow-sm focus:ring-2 focus:ring-orange-500 outline-none">
        </div>

        <div id="searchResults" class="mt-6 space-y-4">
            <p class="text-center text-gray-400 mt-10">Search your personal recipe collection by name!</p>
        </div>
    </div>

     <!-- BOTTOM NAV -->
    <div class="fixed bottom-0 left-0 right-0 bg-white border-t p-3 flex justify-around items-center max-w-md mx-auto z-50">
        <a href="list.php" class="text-gray-400 flex flex-col items-center">
            <i class="fa fa-list text-xl"></i>
            <span class="text-[10px] font-bold">List</span>
        </a>

         <a href="index.php" class="text-gray-400 flex flex-col items-center">
            <i class="fa fa-plus-circle text-xl"></i>
            <span class="text-[10px] font-bold">Add</span>
        </a>

        <a href="search.php" class="text-orange-500 flex flex-col items-center">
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


    <!--  Add localStorage before search.js -->
    <script src="js/local-storage.js"></script>
    <script>RecipeStorage.init();</script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="js/search.js"></script>

</body>
</html> 