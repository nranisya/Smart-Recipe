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
    <title>Smart Recipe - Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 pb-24">

    <div class="bg-orange-500 text-white p-5 shadow-lg sticky top-0 z-10 flex items-center justify-between">
        <h1 class="text-xl font-bold">PROFILE</h1>
        <a href="logout.php"
        class="text-xs font-bold bg-white/20 px-3 py-1 rounded-full hover:bg-white/30">
            Logout
        </a>
    </div>

    <div class="max-w-md mx-auto p-6 space-y-6">
        <div class="bg-white rounded-3xl shadow-sm p-6 flex items-center space-x-4">
            <div class="w-16 h-16 rounded-full bg-orange-100 flex items-center justify-center">
                <i class="fa fa-user text-orange-500 text-2xl"></i>
            </div>
            <div>
                <p class="text-lg font-bold text-gray-800">
                    <?php echo htmlspecialchars($_SESSION["username"]); ?>
                </p>
                <p class="text-sm text-gray-500">Smart Recipe User</p>
            </div>
        </div>

        <!-- About app -->
        <div class="bg-white rounded-3xl shadow-sm p-6 space-y-2">
            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-widest">About App</h2>
            <p class="text-sm text-gray-600">
                Smart Recipe helps you store your own recipes, search them, and explore ideas from external APIs.
            </p>
        </div>

        <!-- HARDWARE FEATURE: Use my location -->
        <div class="bg-white rounded-3xl shadow-sm p-6 space-y-3">
            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-widest">Location</h2>
            <p class="text-sm text-gray-600">
                Tap the button below to get your current coordinates using your device GPS.
            </p>

            <button
                id="btnLocation"
                type="button"
                class="w-full px-4 py-2 bg-orange-500 text-white rounded-full font-semibold text-sm hover:bg-orange-600 active:bg-orange-700"
            >
                Use my location
            </button>

            <div
                id="locationResult"
                class="mt-2 text-sm text-gray-700"
            >
                Your location will be shown here.
            </div>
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

        <a href="search.php" class="text-gray-400 flex flex-col items-center">
            <i class="fa fa-magnifying-glass text-xl"></i>
            <span class="text-[10px] font-bold">Search</span>
        </a>

        <a href="external_api.php" class="text-gray-400 flex flex-col items-center">
            <i class="fa fa-globe text-xl"></i>
            <span class="text-[10px] font-bold">Explore</span>
        </a>

        <a href="profile.php" class="text-orange-500 flex flex-col items-center">
            <i class="fa fa-user text-xl"></i>
            <span class="text-[10px] font-bold">Profile</span>
        </a>
</div>


    <!-- Add localStorage before profile.js -->
    <script src="js/local-storage.js"></script>
    <script>RecipeStorage.init();</script>

    <!-- External JavaScript file in /js/profile.js -->
    <script src="js/profile.js"></script>


</body>
</html>
