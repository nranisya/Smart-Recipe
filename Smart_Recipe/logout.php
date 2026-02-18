<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-3xl shadow-lg text-center">
        <div class="text-6xl mb-4">👋</div>
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Logged Out Successfully!</h1>
        <p class="text-gray-600 mb-6">Your favorites are SAFE in LocalStorage ❤️</p>
        <a href="login.php" class="bg-orange-500 text-white px-8 py-3 rounded-2xl font-bold hover:bg-orange-600">
            Login Again
        </a>
    </div>
</body>
</html>
