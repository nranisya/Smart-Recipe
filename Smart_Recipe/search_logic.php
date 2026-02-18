<?php
include 'db_connect.php';

if (isset($_POST['query'])) {
    $search = $_POST['query'];
    $sql = "SELECT * FROM recipes WHERE recipe_name LIKE '%$search%' ORDER BY id DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $id = $row['id'];
            $name = htmlspecialchars($row['recipe_name']);
            $cat = htmlspecialchars($row['category']);
            $time = (int)$row['cooking_time'];
            $date = htmlspecialchars($row['date_created']);
            $photo = $row['photo_path'] ? htmlspecialchars($row['photo_path']) : '';
            $ing = htmlspecialchars($row['ingredients']);
            $inst = htmlspecialchars($row['instructions']);
            
            echo '
            <div class="search-result bg-white rounded-3xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-all cursor-pointer mb-4" data-id="' . $id . '" data-name="' . $name . '" data-cat="' . $cat . '" data-time="' . $time . '" data-date="' . $date . '" data-photo="' . $photo . '" data-ing="' . $ing . '" data-inst="' . $inst . '">
                <div class="flex items-start space-x-3">
                    ' . ($photo ? '<img src="' . $photo . '" class="w-20 h-20 rounded-xl object-cover flex-shrink-0">' : '<div class="w-20 h-20 bg-orange-100 rounded-xl flex items-center justify-center flex-shrink-0"><i class="fa fa-utensils text-2xl text-orange-400"></i></div>') . '
                    <div class="flex-1 min-w-0">
                        <h3 class="font-black text-lg text-gray-800 leading-tight">' . $name . '</h3>
                        <div class="flex items-center space-x-2 text-sm text-gray-500 mt-1">
                            <span class="text-[10px] font-black bg-orange-100 text-orange-600 px-2 py-1 rounded-full uppercase">' . $cat . '</span>
                            <i class="fa fa-clock text-orange-400"></i>' . $time . ' min • ' . date('M j', strtotime($date)) . '
                        </div>
                    </div>
                </div>
            </div>';
        }
    } else {
        echo '<div class="text-center py-12 px-6">
                <i class="fa fa-search text-4xl text-gray-300 mb-4 block mx-auto"></i>
                <p class="text-gray-400 font-medium text-lg">No recipes found for "<strong>' . htmlspecialchars($search) . '</strong>"</p>
              </div>';
    }
}
?>
