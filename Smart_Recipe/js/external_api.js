// js/external_api.js

$(document).ready(function () {
    const areaSelect = $('#areaSelect');
    const loadBtn = $('#loadMealsBtn');
    const loader = $('#loader');
    const mealsList = $('#mealsList');

    // 1) Load ALL areas (cuisines) from TheMealDB
    $.ajax({
        url: 'https://www.themealdb.com/api/json/v1/1/list.php?a=list',
        type: 'GET',
        dataType: 'json',
        success: function (response) {
            areaSelect.empty();
            areaSelect.append('<option value="" disabled selected>Select cuisine</option>');

            if (response.meals) {
                response.meals.forEach(function (item) {
                    const area = item.strArea;
                    areaSelect.append(
                        `<option value="${area}">${area}</option>`
                    );
                });
            }
        },
        error: function () {
            areaSelect.empty();
            areaSelect.append('<option value="" disabled selected>Cannot load cuisines</option>');
        }
    });

    // Utility: simple halal check based on ingredients list
    function evaluateHalalStatus(ingredients) {
        const text = ingredients.join(' ').toLowerCase();

        const haramKeywords = [
            'pork', 'bacon', 'ham', 'prosciutto', 'pepperoni',
            'lard', 'gelatin', 'beer', 'wine', 'rum', 'whisky',
            'whiskey', 'brandy', 'vodka', 'gin'
        ];

        for (let k of haramKeywords) {
            if (text.includes(k)) {
                return {
                    status: 'Not suitable',
                    reason: 'Contains pork or alcohol ingredients (simple check).'
                };
            }
        }

        return {
            status: 'Likely halal',
            reason: 'No obvious pork/alcohol detected. Please check ingredients yourself.'
        };
    }

    // 2) When user clicks Explore, load meals for selected area and then details
    loadBtn.on('click', function () {
        const area = areaSelect.val();

        if (!area) {
            alert('Please choose a cuisine/style first.');
            return;
        }

        mealsList.empty();
        loader.removeClass('hidden');

        // Filter by area to get list of meals (id + name + thumb)
        $.ajax({
            url: 'https://www.themealdb.com/api/json/v1/1/filter.php',
            type: 'GET',
            dataType: 'json',
            data: { a: area },
            success: function (response) {
                if (!response.meals) {
                    loader.addClass('hidden');
                    mealsList.html(
                        '<p class="text-center text-gray-400 text-sm">No recipes found for this cuisine.</p>'
                    );
                    return;
                }

                // For each meal, fetch full details to read ingredients
                const meals = response.meals.slice(0, 10); // limit to first 10 for speed

                let remaining = meals.length;

                meals.forEach(function (meal) {
                    $.ajax({
                        url: 'https://www.themealdb.com/api/json/v1/1/lookup.php',
                        type: 'GET',
                        dataType: 'json',
                        data: { i: meal.idMeal },
                        success: function (detailRes) {
                            if (detailRes.meals && detailRes.meals[0]) {
                                const m = detailRes.meals[0];

                                // Collect ingredients
                                const ingredients = [];
                                for (let i = 1; i <= 20; i++) {
                                    const ing = m['strIngredient' + i];
                                    if (ing && ing.trim() !== '') {
                                        ingredients.push(ing.trim());
                                    }
                                }

                                // Determine base ingredient (first non-empty)
                                const base = ingredients.length > 0 ? ingredients[0] : 'Unknown';

                                // Simple halal evaluation
                                const halalInfo = evaluateHalalStatus(ingredients);

                                const cardHtml = `
                                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                                        <div class="flex">
                                            <img src="${m.strMealThumb}" 
                                                 alt="${m.strMeal}"
                                                 class="w-24 h-24 object-cover">
                                            <div class="p-4 flex-1">
                                                <p class="text-[10px] font-bold text-orange-500 uppercase mb-1">
                                                    ${area} Cuisine
                                                </p>
                                                <h2 class="text-sm font-bold text-gray-800 leading-snug mb-1">
                                                    ${m.strMeal}
                                                </h2>
                                                <p class="text-[11px] text-gray-600">
                                                    <span class="font-semibold">Base:</span> ${base}
                                                </p>
                                                <p class="text-[11px] mt-1 ${
                                                    halalInfo.status === 'Not suitable'
                                                        ? 'text-red-500'
                                                        : 'text-green-600'
                                                }">
                                                    <span class="font-semibold">Halal status:</span> ${halalInfo.status}
                                                </p>
                                                <p class="text-[10px] text-gray-400 mt-1">
                                                    ${halalInfo.reason}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                `;

                                mealsList.append(cardHtml);
                            }
                        },
                        complete: function () {
                            remaining--;
                            if (remaining === 0) {
                                loader.addClass('hidden');
                            }
                        },
                        error: function () {
                            remaining--;
                            if (remaining === 0) {
                                loader.addClass('hidden');
                            }
                        }
                    });
                });
            },
            error: function (xhr, status, error) {
                console.error('API Error:', error);
                loader.addClass('hidden');
                alert('Could not load recipes. Check your internet connection.');
            }
        });
    });
});
