// Initialize localStorage with defaults
function initLocalStorage() {
    if (!localStorage.getItem('recipesPro')) {
        localStorage.setItem('recipesPro', JSON.stringify({
            favorites: [],
            recent: [],
            theme: 'light',
            searches: [],
            lastUpdate: Date.now()
        }));
    }
}

// Get all app data
function getAppData() {
    return JSON.parse(localStorage.getItem('recipesPro') || '{}');
}

// Add to recent recipes
function addRecent(recipeId, recipeName, imagePath) {
    const data = getAppData();
    const recent = data.recent.filter(r => r.id !== recipeId);
    
    recent.unshift({
        id: recipeId,
        name: recipeName,
        image: imagePath,
        viewed: Date.now()
    });
    
    data.recent = recent.slice(0, 10); // keep top 10
    localStorage.setItem('recipesPro', JSON.stringify(data));
}

// Toggle favorite
function toggleFavorite(recipeId, isFavorite) {
    const data = getAppData();
    const index = data.favorites.indexOf(recipeId);
    
    if (isFavorite && index === -1) {
        data.favorites.push(recipeId);
    } else if (!isFavorite && index > -1) {
        data.favorites.splice(index, 1);
    }
    
    localStorage.setItem('recipesPro', JSON.stringify(data));
}

// Add search term
function addSearch(term) {
    const data = getAppData();
    const searches = data.searches.filter(s => s !== term);
    searches.unshift(term);
    data.searches = searches.slice(0, 5);
    localStorage.setItem('recipesPro', JSON.stringify(data));
}

// Set theme
function setTheme(theme) {
    localStorage.setItem('theme', theme);
    document.body.className = theme === 'dark' ? 'dark' : '';
}

// Export for other JS files
window.RecipeStorage = {
    init: initLocalStorage,
    addRecent,
    toggleFavorite,
    addSearch,
    setTheme,
    get: getAppData
};
