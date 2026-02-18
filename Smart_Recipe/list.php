<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}
include 'db_connect.php';

/*
 * CHART DATA: stacked bar
 * X-axis: time buckets 0-15, 16-30, 31-45, >45
 * Each dataset: a category (Breakfast, Lunch, Dinner, Snack)
 * Value: number of recipes in that category AND time range
 */

$sqlChart = "
    SELECT 
        category,
        CASE 
            WHEN cooking_time <= 15 THEN '0-15 min'
            WHEN cooking_time <= 30 THEN '16-30 min'
            WHEN cooking_time <= 45 THEN '31-45 min'
            ELSE '>45 min'
        END AS time_bucket,
        COUNT(*) AS total_recipes
    FROM recipes
    GROUP BY category, time_bucket
";

$resChart = $conn->query($sqlChart);

// fixed order for buckets (X-axis)
$timeBuckets = ['0-15 min', '16-30 min', '31-45 min', '>45 min'];
$categories  = ['Breakfast', 'Lunch', 'Dinner', 'Snack'];

// initialize data[category][bucket] = 0
$data = [];
foreach ($categories as $cat) {
    $data[$cat] = array_fill_keys($timeBuckets, 0);
}

if ($resChart && $resChart->num_rows > 0) {
    while ($r = $resChart->fetch_assoc()) {
        $cat    = $r['category'];
        $bucket = $r['time_bucket'];
        $count  = (int)$r['total_recipes'];

        if (isset($data[$cat]) && isset($data[$cat][$bucket])) {
            $data[$cat][$bucket] = $count;
        }
    }
}

// build arrays for JS: one dataset per category
$chartLabels   = $timeBuckets;   // X-axis labels
$chartDatasets = [];

$colors = [
    'Breakfast' => 'rgba(251, 146, 60, 0.8)',  // orange
    'Lunch'     => 'rgba(59, 130, 246, 0.8)',  // blue
    'Dinner'    => 'rgba(16, 185, 129, 0.8)',  // green
    'Snack'     => 'rgba(236, 72, 153, 0.8)',  // pink
];

$borderColors = [
    'Breakfast' => 'rgba(251, 146, 60, 1)',
    'Lunch'     => 'rgba(59, 130, 246, 1)',
    'Dinner'    => 'rgba(16, 185, 129, 1)',
    'Snack'     => 'rgba(236, 72, 153, 1)',
];

foreach ($categories as $cat) {
    $values = [];
    foreach ($timeBuckets as $bucket) {
        $values[] = $data[$cat][$bucket];
    }

    $chartDatasets[] = [
        'label'           => $cat,
        'data'            => $values,
        'backgroundColor' => $colors[$cat],
        'borderColor'     => $borderColors[$cat],
        'borderWidth'     => 1
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RecipePro - My Collection</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 pb-28">

<!-- TOP BAR -->
<div class="bg-orange-500 text-white p-5 shadow-lg sticky top-0 z-10 flex items-center justify-between">
    <div>
        <h1 class="text-xl font-bold tracking-tight">MY RECIPE BOOK</h1>
        <p class="text-xs opacity-90">
            Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!
        </p>
    </div>
    <a href="logout.php"
       class="text-xs font-bold bg-white/20 px-3 py-1 rounded-full hover:bg-white/30">
        Logout
    </a>
</div>

<div class="max-w-md mx-auto p-4 space-y-6">

    <!-- STACKED BAR CHART CARD -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-4">
        <div class="flex items-center justify-between mb-2">
            <h2 class="text-sm font-bold text-gray-600 uppercase tracking-widest">
                Recipes by Time & Category
            </h2>
            <span class="text-[10px] text-gray-400">
                How many Breakfast/Lunch/Dinner/Snack in each time range
            </span>
        </div>
        <div style="height: 260px;">
            <canvas id="timeCategoryChart" class="w-full h-full"></canvas>
        </div>
    </div>

    <!-- LIST CONTENT -->
    <?php
    $sql = "SELECT * FROM recipes ORDER BY id DESC";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {

            $name  = isset($row["recipe_name"]) ? $row["recipe_name"] : "";
            $cat   = isset($row["category"]) ? $row["category"] : "";
            $time  = isset($row["cooking_time"]) ? (int)$row["cooking_time"] : 0;
            $date  = isset($row["date_created"]) ? $row["date_created"] : "";
            $ing   = isset($row["ingredients"]) ? $row["ingredients"] : "";
            $inst  = isset($row["instructions"]) ? $row["instructions"] : "";
            $photo = isset($row["photo_path"]) ? $row["photo_path"] : "";
            $id    = isset($row["id"]) ? (int)$row["id"] : 0;

            echo '
            <!-- FIXED: Added recipe-card class + data-id + favorite button -->
           
            <div class="recipe-card bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-4" data-id="' . $id . '">
                <div class="p-5">
                    
            <div class="flex items-start mb-2">
                <div class="flex-1">
                    <h3 class="font-black text-xl text-gray-800 leading-tight">' . htmlspecialchars($name) . '</h3>
                </div>
                <div class="flex items-center space-x-2 ml-4">
                    <!-- Category pill -->
                    <span class="text-[10px] font-black bg-orange-100 text-orange-600 px-3 py-1 rounded-full uppercase">' . htmlspecialchars($cat) . '</span>
                    <!-- Fixed heart button RIGHT BESIDE category -->
                    <button class="favorite-btn p-1 text-gray-400 hover:text-red-500 transition-all" data-id="' . $id . '">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                    </button>
                </div>
            </div>


            <div class="flex items-center text-gray-400 text-xs mb-2">
                        <i class="fa fa-clock mr-1 text-orange-400"></i>' . $time . ' min
                        <span class="mx-2">•</span>
                        <i class="fa fa-calendar-alt mr-1"></i>' . htmlspecialchars($date) . '
            </div>';



            // IMAGE BLOCK (shows the uploaded photo if exists)
            if (!empty($photo)) {
                echo '
                    <div class="mb-4">
                        <img src="' . htmlspecialchars($photo) . '" 
                             alt="Dish photo" 
                             class="w-full h-40 object-cover rounded-2xl border border-gray-100">
                    </div>';
            }

            echo '
                    <div class="space-y-3 pt-3 border-t border-dashed border-gray-200">
                        <div>
                            <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Ingredients</h4>
                            <p class="text-sm text-gray-600 italic leading-relaxed">' . (empty($ing) ? "No ingredients listed." : nl2br(htmlspecialchars($ing))) . '</p>
                        </div>
                        <div>
                            <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Instructions</h4>
                            <p class="text-sm text-gray-600 leading-relaxed">' . (empty($inst) ? "No instructions provided." : nl2br(htmlspecialchars($inst))) . '</p>
                        </div>
                    </div>
                </div>
                <div class="flex border-t border-gray-50">
                    <a href="edit.php?id=' . $id . '"
                       class="flex-1 py-4 text-center text-blue-600 font-bold text-xs hover:bg-blue-50 transition-colors border-r border-gray-50">
                        <i class="fa fa-pen-to-square mr-2"></i>EDIT
                    </a>
                    <button class="delete-btn flex-1 py-4 text-center text-red-500 font-bold text-xs hover:bg-red-50 transition-colors"
                            data-id="' . $id . '">
                        <i class="fa fa-trash-can mr-2"></i>DELETE
                    </button>
                </div>
            </div>';
        }
    } else {
        echo '
        <div class="text-center py-24 px-10">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa fa-utensils text-gray-300 text-3xl"></i>
            </div>
            <p class="text-gray-400 font-medium">Your recipe book is empty.<br>Add your first meal!</p>
        </div>';
    }
    ?>
</div>

<!-- BOTTOM NAV -->
<div class="fixed bottom-0 left-0 right-0 bg-white border-t p-3 flex justify-around items-center max-w-md mx-auto z-50">
    <a href="list.php" class="text-orange-500 flex flex-col items-center">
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

    <a href="profile.php" class="text-gray-400 flex flex-col items-center">
        <i class="fa fa-user text-xl"></i>
        <span class="text-[10px] font-bold">Profile</span>
    </a>
</div>

<!-- PASS PHP DATA TO JS -->
<script>
    const timeCategoryLabels   = <?php echo json_encode($chartLabels); ?>;
    const timeCategoryDatasets = <?php echo json_encode($chartDatasets); ?>;
</script>

        <!-- WORKING LOCALSTORAGE + FILLED RED HEARTS -->
        <script>
        let recipesPro = JSON.parse(localStorage.getItem('recipesPro') || '{}');

        // Initialize if empty
        if (!recipesPro.favorites) {
            recipesPro = {
                favorites: [],
                recent: [],
                theme: 'light',
                searches: [],
                lastUpdate: Date.now()
            };
            localStorage.setItem('recipesPro', JSON.stringify(recipesPro));
            console.log('💾 LocalStorage initialized');
        }

        // Toggle favorite function
        function toggleFavorite(recipeId) {
            const index = recipesPro.favorites.indexOf(recipeId);
            if (index > -1) {
                recipesPro.favorites.splice(index, 1);
            } else {
                recipesPro.favorites.push(recipeId);
            }
            localStorage.setItem('recipesPro', JSON.stringify(recipesPro));
            console.log('💾 SAVED favorites:', recipesPro.favorites);
        }

        document.addEventListener('click', function(e) {
            if (e.target.closest('.favorite-btn')) {
                e.preventDefault();
                const btn = e.target.closest('.favorite-btn');
                const svg = btn.querySelector('svg path');
                const id = btn.dataset.id;
                
                toggleFavorite(id);
                
                if (recipesPro.favorites.includes(id)) {
                    // FILLED RED HEART
                    btn.classList.add('text-red-500');
                    btn.classList.remove('text-gray-400');
                    svg.setAttribute('fill', 'currentColor');
                    svg.setAttribute('stroke-width', '0');
                    svg.style.stroke = 'none';
                } else {
                    // OUTLINE GRAY HEART
                    btn.classList.add('text-gray-400');
                    btn.classList.remove('text-red-500');
                    svg.removeAttribute('fill');
                    svg.setAttribute('stroke-width', '2');
                    svg.setAttribute('stroke', 'currentColor');
                }
                
                console.log('❤️ FILLED TOGGLED:', id, recipesPro.favorites);
            }
        });

        // Load saved favorites on page load
        document.addEventListener('DOMContentLoaded', function() {
            console.log('🔍 Loading saved favorites...');
            document.querySelectorAll('.favorite-btn').forEach(btn => {
                const id = btn.dataset.id;
                const svg = btn.querySelector('svg path');
                if (recipesPro.favorites.includes(id)) {
                    btn.classList.add('text-red-500');
                    btn.classList.remove('text-gray-400');
                    svg.setAttribute('fill', 'currentColor');
                    svg.setAttribute('stroke-width', '0');
                }
            });
            console.log('✅ Page loaded. LocalStorage:', localStorage.getItem('recipesPro'));
        });
        </script>

        <!-- Chart + jQuery LAST (don't interfere) -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="js/list.js"></script>

</body>
</html>
