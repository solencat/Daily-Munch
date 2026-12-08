// Recherche AJAX des aliments
const searchInput = document.querySelector("#food-search");
const resultsList = document.querySelector("#search-results-list");
const searchStatus = document.querySelector("#search-status");

// Zone d'affichage de l'aliment sélectionné
const selectedEmpty = document.querySelector("#selected-empty");
const selectedContent = document.querySelector("#selected-content");
const selectedName = document.querySelector("#selected-name");
const selectedCalories = document.querySelector("#selected-calories");

// Constantes utiles
const MIN_LENGTH = 3;
const DEBOUNCE_DELAY = 300;

// Initialisation des variables globales
let debounceTimer = null;
let currentController = null;
let selectedFood = null;


/* ------------------------- */
/* ------- Fonctions ------- */
/* ------------------------- */


// Formate les calories pour l'affichage
function formatKcal (value) {
    const kcal = Number(value);

    if (Number.isNaN(kcal)) {
        return `${value} kcal`;
    }

    return `${kcal.toLocaleString("fr-FR", { maximumFractionDigits: 2 })} kcal`;
};


// Vide la liste et met à jour le message de statut
function resetResults (message) {
    resultsList.replaceChildren();
    resultsList.hidden = true;
    searchStatus.textContent = message;
};

// Remplit la zone "Article sélectionné"
function selectFood (food, button) {
    selectedFood = food;

    selectedName.textContent = food.name;
    selectedCalories.textContent = formatKcal(food.kcal_100g);

    selectedEmpty.hidden = true;
    selectedContent.hidden = false;

    resultsList.querySelectorAll(".result-item").forEach((item) => {
        const isSelected = item === button;
        item.classList.toggle("selected", isSelected);
        item.setAttribute("aria-pressed", isSelected ? "true" : "false");
    });
};

// Affiche les résultats sous forme de boutons
function renderResults (foods) {
    resultsList.replaceChildren();

    if (!foods.length) {
        resetResults("Aucun aliment ne correspond à votre recherche.");
        return;
    }

    foods.forEach((food) => {
        const item = document.createElement("li");

        const button = document.createElement("button");
        button.type = "button";
        button.className = "result-item";
        button.dataset.code = food.code;
        button.dataset.name = food.name;
        button.dataset.kcal = food.kcal_100g;
        button.setAttribute("aria-pressed", "false");

        const name = document.createElement("span");
        name.className = "result-name";
        name.textContent = food.name;

        const calories = document.createElement("span");
        calories.className = "result-cal";
        calories.textContent = formatKcal(food.kcal_100g);

        button.append(name, calories);

        // Conserve la sélection visible si elle est toujours dans les résultats
        if (selectedFood && selectedFood.code === food.code) {
            button.classList.add("selected");
            button.setAttribute("aria-pressed", "true");
        }

        button.addEventListener("click", () => selectFood(food, button));

        item.append(button);
        resultsList.append(item);
    });

    resultsList.hidden = false;

    const label = foods.length > 1 ? "résultats trouvés" : "résultat trouvé";
    searchStatus.textContent = `${foods.length} ${label}.`;
};

// Interroge le serveur et affiche les résultats
async function searchFoods (query) {

    // Annule la requête précédente pour éviter les résultats dans le désordre
    if (currentController) {
        currentController.abort();
    }
    currentController = new AbortController();

    searchStatus.textContent = "Recherche en cours...";

    try {
        const response = await fetch(`/meal/search?query=${encodeURIComponent(query)}`, {
            headers: { Accept: "application/json" },
            signal: currentController.signal
        });

        if (!response.ok) {
            throw new Error(`Erreur HTTP ${response.status}`);
        }

        const data = await response.json();
        renderResults(Array.isArray(data.results) ? data.results : []);
    } catch (error) {
        // Requête annulée par une saisie plus récente : rien à afficher
        if (error.name === "AbortError") {
            return;
        }

        console.error(error);
        resetResults("Une erreur est survenue lors de la recherche.");
    }
};

searchInput.addEventListener("input", () => {
    const query = searchInput.value.trim();

    clearTimeout(debounceTimer);

    if (query.length < MIN_LENGTH) {
        if (currentController) {
            currentController.abort();
            currentController = null;
        }

        resetResults("Tapez au moins 3 caractères pour lancer la recherche.");
        return;
    }

    debounceTimer = setTimeout(() => searchFoods(query), DEBOUNCE_DELAY);
});