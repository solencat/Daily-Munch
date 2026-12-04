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

        <section id="searchProduct">
            <form action="" method="post">
                <label for="query">Rechercher</label>
                <input type="text" name="query" id="query" placeholder="Confiture, Steak Haché, Frites..." value=<?= htmlspecialchars($data["food"]) ?>>
                <?php if ($data["errors"]) :?>
                    <p><?= $data["errors"] ?>
                <?php endif ?>
                <button type="submit" name="submit" value="find">Chercher</button>
                <?php if ($data["suggestions"]) :?>
                    <label for="suggestions">Aliment suggéré: </label>
                    <select class="suggestions">
                        <?php foreach($data["suggestions"] as $key=>$item) :?>
                            <option value="option<?= $key ?>>" class="suggested-item"><?= htmlspecialchars($item["name"])  ?>
                        <?php endforeach ?>
                    </select>
                    <button type="submit" name="add" value="add">Ajouter</button>
                <?php endif ?>
            </form>
        </section>

        <section id="meal">
            <article>
                <h1>Mon repas</h1>
                <div class="breakfast">
                    
                </div>
                <div class="diner">
                    
                </div>
                <div class="supper">
                    
                </div>
                <div class="extra">
                    
                </div>
            </article>

        </section>

        <?php include __DIR__ . "/components/component_footer.php"; ?>
    </body>
</html>