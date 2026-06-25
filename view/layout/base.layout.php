<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? htmlspecialchars($title) : 'Gestion des tâches' ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
          integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3"
          crossorigin="anonymous">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f6f9; }
        nav {
            background: #2c3e50;
            color: white;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        nav h2 { font-size: 24px; }
        nav h2 i { margin-right: 10px; }
        .nav-links { display: flex; align-items: center; gap: 15px; }
        .nav-links a {
            text-decoration: none;
            background-color: white;
            color: #2c3e50;
            padding: 8px 15px;
            border-radius: 5px;
            transition: all 0.3s;
            font-weight: 500;
        }
        .nav-links a:hover { background-color: #3498db; color: white; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
    </style>
</head>
<body>
    <nav>
        <h2><i class="fas fa-tasks"></i>Gestion des tâches</h2>
        <div class="nav-links">
            <a href="<?= WEBROOT ?>?page=liste"><i class="fas fa-list"></i> Lister</a>
            <a href="<?= WEBROOT ?>?page=ajout"><i class="fas fa-plus"></i> Ajouter</a>
        </div>
    </nav>
    <div class="container">
        <?= isset($content) ? $content : '' ?>
    </div>
</body>
</html>
