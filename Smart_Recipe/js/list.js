// js/list.js

// DELETE HANDLER
$(document).on('click', '.delete-btn', function () {
    var id = $(this).data('id');
    var card = $(this).closest('.bg-white');
    if (confirm('Permanently delete this recipe?')) {
        $.ajax({
            url: 'delete_recipe.php',
            type: 'POST',
            data: {id: id},
            success: function (res) {
                if (res.trim() === 'Deleted') {
                    card.fadeOut(400, function () {
                        $(this).remove();
                    });
                } else {
                    alert('Error: ' + res);
                }
            },
            error: function () {
                alert('Error connecting to server.');
            }
        });
    }
});


// 🔥 FIXED FAVORITE + RECENT (runs IMMEDIATELY)
(function() {
    // Wait for localStorage to load
    function waitForRecipeStorage(callback) {
        if (typeof RecipeStorage !== 'undefined') {
            callback();
        } else {
            setTimeout(() => waitForRecipeStorage(callback), 50);
        }
    }
    
    waitForRecipeStorage(function() {
        RecipeStorage.init();
        
        // ♡ FAVORITE BUTTON
    $(document).on('click', '.favorite-btn', function(e) {
        e.stopPropagation();
        e.preventDefault();
        
        const $btn = $(this);
        const recipeId = $btn.data('id');
        const $svg = $btn.find('svg path');
        const isFavorited = $btn.hasClass('text-red-500');
        
        RecipeStorage.toggleFavorite(recipeId, !isFavorited);
        
        if (isFavorited) {
            $btn.removeClass('text-red-500').addClass('text-gray-400');
            $svg.attr('stroke-width', '2').removeAttr('fill');
        } else {
            $btn.removeClass('text-gray-400').addClass('text-red-500');
            $svg.attr('stroke-width', '1.5').attr('fill', 'currentColor');
        }
        
        console.log('❤️ TOGGLED:', recipeId);
    });


        
        // Recent card tracking
        $(document).on('click', '.recipe-card', function(e) {
            if ($(e.target).closest('.delete-btn, .favorite-btn').length) return;
            const recipeId = $(this).data('id');
            const recipeName = $(this).find('h3').text().trim();
            const imagePath = $(this).find('img').attr('src') || '';
            RecipeStorage.addRecent(recipeId, recipeName, imagePath);
        });
    });
})();


// STACKED BAR: TIME RANGE × CATEGORY
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('timeCategoryChart');
    if (!canvas || typeof Chart === 'undefined') {
        return;
    }

    const ctx = canvas.getContext('2d');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: timeCategoryLabels,      // ['0-15 min', '16-30 min', ...]
            datasets: timeCategoryDatasets   // one dataset per category
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    stacked: true,
                    title: {
                        display: true,
                        text: 'Cooking time range'
                    }
                },
                y: {
                    stacked: true,
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    title: {
                        display: true,
                        text: 'Number of recipes'
                    }
                }
            },
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { boxWidth: 12 }
                },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            const category = context.dataset.label || '';
                            const count = context.parsed.y;
                            return category + ': ' + count + (count === 1 ? ' recipe' : ' recipes');
                        }
                    }
                }
            }
        }
    });
});



