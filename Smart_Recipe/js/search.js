$(document).ready(function() {
    const searchInput = $('#searchInput');
    
    // Recent searches
    const data = RecipeStorage.get();
    if (data.searches && data.searches.length > 0) {
        let historyHtml = '<div class="mt-6 p-4 bg-gray-50 rounded-2xl space-y-2">' +
            '<h4 class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-3">Recent Searches</h4>';
        data.searches.slice(0, 5).forEach(term => {
            historyHtml += `<button class="w-full text-left p-3 bg-white rounded-xl shadow-sm hover:shadow-md text-sm text-gray-700" onclick="searchInput.val(\`${term}\`).trigger(\'keyup\')">${term}</button>`;
        });
        historyHtml += '</div>';
        $('#searchResults').html(historyHtml);
    }
    
    // Search
    searchInput.on('keyup', function() {
        var value = $(this).val();
        if (value.length < 2) {
            $('#searchResults').html('<div class="text-center py-12 px-6"><i class="fa fa-search text-4xl text-gray-300 mb-4 block mx-auto"></i><p class="text-gray-400 font-medium">Search your personal recipe collection by name!</p></div>');
            return;
        }
        $.ajax({
            url: 'search_logic.php',
            method: 'POST',
            data: { query: value },
            success: function(data) {
                $('#searchResults').html(data);
                RecipeStorage.addSearch(value);
            }
        });
    });
    
    // 🔥 CLICK → SAME PAGE FULL DETAILS MODAL
    $(document).on('click', '.search-result', function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        const name = $(this).data('name');
        const cat = $(this).data('cat');
        const time = $(this).data('time');
        const date = $(this).data('date');
        const photo = $(this).data('photo');
        const ing = $(this).data('ing');
        const inst = $(this).data('inst');
        
        // Show full recipe modal
        showRecipeModal(id, name, cat, time, date, photo, ing, inst);
    });
});

// MODAL FUNCTION
function showRecipeModal(id, name, cat, time, date, photo, ing, inst) {
    const modalHtml = `
    <div id="recipeModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-md w-full max-h-[90vh] overflow-y-auto shadow-2xl">
            <!-- Header -->
            <div class="p-6 border-b">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[10px] font-black bg-orange-100 text-orange-600 px-3 py-1 rounded-full uppercase">${cat}</span>
                    <button onclick="closeRecipeModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fa fa-times text-xl"></i>
                    </button>
                </div>
                <h2 class="font-black text-2xl text-gray-800 leading-tight">${name}</h2>
                <div class="flex items-center text-gray-400 text-sm mt-2">
                    <i class="fa fa-clock mr-1 text-orange-400"></i>${time} min • ${date}
                </div>
            </div>
            
            <!-- Image -->
            ${photo ? `<img src="${photo}" class="w-full h-48 object-cover rounded-2xl mt-4">` : ''}
            
            <!-- Content -->
            <div class="p-6 space-y-4">
                <div>
                    <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Ingredients</h4>
                    <p class="text-sm text-gray-600 leading-relaxed">${ing || 'No ingredients listed.'}</p>
                </div>
                <div>
                    <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Instructions</h4>
                    <p class="text-sm text-gray-600 leading-relaxed">${inst || 'No instructions provided.'}</p>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="flex p-6 pt-0 space-x-3">
                <a href="edit.php?id=${id}" class="flex-1 bg-blue-500 text-white text-center py-3 rounded-xl font-bold hover:bg-blue-600">
                    <i class="fa fa-pen-to-square mr-2"></i>Edit
                </a>
                <button onclick="deleteRecipe(${id})" class="flex-1 bg-red-500 text-white text-center py-3 rounded-xl font-bold hover:bg-red-600">
                    <i class="fa fa-trash mr-2"></i>Delete
                </button>
            </div>
        </div>
    </div>`;
    
    $('body').append(modalHtml);
}

// Close modal
function closeRecipeModal() {
    $('#recipeModal').fadeOut(200, function() { $(this).remove(); });
}

// Delete from modal
function deleteRecipe(id) {
    if (confirm('Delete this recipe?')) {
        $.post('delete_recipe.php', {id: id}, function(res) {
            if (res.trim() === 'Deleted') {
                closeRecipeModal();
                $('#searchInput').trigger('keyup');
            } else {
                alert('Error: ' + res);
            }
        });
    }
}
