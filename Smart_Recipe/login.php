<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["username"] ?? "");

    if ($name !== "") {
        $_SESSION["username"] = $name;
        header("Location: list.php");
        exit;
    } else {
        $error = "Please enter your name.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Recipe - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">
    <div class="max-w-md w-full bg-white shadow-lg rounded-3xl p-6 space-y-4">
        <h1 class="text-xl font-bold text-center text-orange-500">SMART RECIPE LOGIN</h1>

        <?php if (!empty($error)): ?>
            <div class="bg-red-100 text-red-700 text-sm px-3 py-2 rounded-lg">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">
                    Your Name
                </label>
                <input
                    type="text"
                    name="username"
                    placeholder="e.g. Eannisya"
                    class="w-full border-b-2 p-2 outline-none focus:border-orange-500"
                    required
                >
            </div>

            <button
                type="submit"
                class="w-full bg-orange-500 text-white font-bold py-3 rounded-2xl shadow-lg active:scale-95 transition-all"
            >
                START USING APP
            </button>
        </form>
    </div>
</body>
</html>
