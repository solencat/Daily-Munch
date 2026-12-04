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
        <link rel="stylesheet" href="css/home.css">
    </head>

    <body>
        <?php include __DIR__ . "/components/component_header.php"; ?>

    <main class="home">
        <section class="hero">
            <h1>Bienvenue sur The Daily Munch</h1>
            <p>Pour suivre son repas, mieux comprendre ses besoins nutritionnels et garder le contrôle de son alimentation</p>
        </section>

        <h2 id="features-title" class="home-title">Que souhaitez-vous faire ?</h2>

        <section class="features" aria-labelledby="features-title">

        <a href="/tool">
            <article class="feature-tool">            
                <h3 id="feature-tools">Outils : IMC &amp; TDEE</h3>
                <p>Calculer son indice de masse corporelle et estimer ses dépenses caloriques quotidiennes pour mieux adapter son alimentation.</p>
                <ul class="feature-items">
                    <li>IMC</li>
                    <li>TDEE</li>
                </ul>
            </article>
        </a>

            <article class="feature-meal">            
                <h3 id="feature-tools">Enregistrer un repas</h3>
                <p>Enregister chaque ingrédient de son repas pour visualiser les calories ingérées.</p>
            </article>

            <article class="feature-tracker">            
                <h3 id="feature-track">Suivre son evolution</h3>
                <p>Regarder l'évolution du poids ou voir les repas enregistré</p>
                <a class="btn" href="/track">Suivi</a>
            </article>
        </section>
    </main>
        
        <?php include __DIR__ . "/components/component_footer.php"; ?>
    </body>
</html>