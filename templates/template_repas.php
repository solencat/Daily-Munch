<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= $title ?? "" ?></title>

        <!-- Font Montserrat -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
        
        <!-- Styles -->
        <link rel="stylesheet" href="css/variables.css">
        <link rel="stylesheet" href="css/header.css">
        <link rel="stylesheet" href="css/footer.css">
        <link rel="stylesheet" href="css/repas.css">
    </head>

    <body>
        <?php include __DIR__ . "/components/component_header.php"; ?>

    <main>
        <!-- Affichage des horaires de repas : Petit déjeuner / Repas / Diner -->
        <div class="meal-type">
            <span class="meal-label">Type: </span>
            <div class="meal-buttons" role="group" aria-label="Type de repas">
                <button type="button" data-meal="petit-dejeuner" aria-pressed="false">Petit-Déjeuner</button>
                <button type="button" data-meal="repas" class="active" aria-pressed="true">Repas</button>
                <button type="button" data-meal="souper" aria-pressed="false">Souper</button>
            </div>
        </div>

        <!-- Barre de recherche et boutons d'actions suite aux résultats de la recherche -->
        <div class="main-grid">
            <section class="card" aria-labelledby="search-title">
                <h2 id="search-title">Rechercher un aliment</h2>
                <input
                    id="food-search"
                    type="text"
                    placeholder="Taper au moins 3 caractères..."
                    aria-describedby="search-status"
                >
                <p id="search-status" class="search-status" aria-live="polite">
                    Tapez au moins 3 caractères pour lancer la recherche.
                </p>
                <ul id="search-results-list" class="search-results" aria-label="Résultats de recherche" hidden></ul>
            </section>

            <!-- Affichage d'une aide à l'insertion -->
            <aside class="card" aria-labelledby="selected-title">
                <h2 id="selected-title">Article sélectionné</h2>
                <div id="selected-empty" class="selected-empty">
                    <p>Sélectionnez un résultat pour voir son nom et ses calories.</p>
                    <ol class="empty-aid">
                        <li>Tapez au moins 3 caractères</li>
                        <li>Choisissez un aliment dans la liste</li>
                        <li>Régler la quantité puis ajouter</li>
                    </ol>
                </div>

                <!--  Transformation vers l'aliment à insérer (initialement caché)-->
                <div id="selected-content" class="selected-content" hidden>
                    <!-- Champ nom du produit -->
                    <div class="selected-field">
                        <span class="label">Produit</span>
                        <span class="value" id="selected-name"></span>
                    </div>
                    <!-- Champs calories 100/g -->
                    <div class="selected-field">
                        <span class="label">Calories / 100 g</span>
                        <span class="value" id="selected-calories"></span>
                    </div>
                    <!-- Champs quantité -->
                    <div class="quantity-field">
                        <div class="quantity-row">
                            <label for="selected-quantity">Quantité (g)</label>
                            <span id="selected-total" class="selected-total">Total : </span>
                        </div>
                        <input id="selected-quantity" type="number" min="0.1" step="0.1" value="100" inputmode="decimal">
                    </div>
                    <div class="selected-actions">
                        <button id="insert-btn" type="button">Ajouter au repas</button>
                        <button id="reset-btn" type="button">Réinitialiser</button>
                    </div>
                    <p id="selected-feedback" class="selected-feedback" aria-live="polite"></p>
                </div>
            </aside>
        </div>

        <section class="card log-section" aria-labelledby="log-title">
            <div class="log-header">
                <h2 id="log-title">Tous les repas</h2>
                <span id="meal-total" class="meal-total"></span>
            </div>
            <div id="meal-list"></div>
            <div id="empty-state">Aucun article ajouté.</div>
            <p id="app-status" class="app-status" aria-live="polite"></p>
        </section>
    </main>

        <?php include __DIR__ . "/components/component_footer.php"; ?>

        <script src="js/repas.js" defer></script>
    </body>
</html>