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
        body { font-family: Arial, sans-serif; background: #f4f6f9; display: flex; flex-direction: column; min-height: 100vh; }
        nav {
            background: #2c3e50;
            color: white;
            height: 70px;
            display: flex;
            align-items: center;
            padding: 0 40px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        nav h2 { font-size: 24px; }
        nav h2 i { margin-right: 10px; }
        .layout {
            display: flex;
            flex: 1;
        }
        .sidebar {
            width: 220px;
            background: #34495e;
            padding: 20px 0;
            flex-shrink: 0;
        }
        .sidebar a {
            display: block;
            color: #ecf0f1;
            text-decoration: none;
            padding: 12px 20px;
            transition: background 0.3s;
            font-size: 14px;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background: #2c3e50;
            color: white;
        }
        .sidebar a i { margin-right: 8px; width: 16px; }
        .sidebar .section-title {
            color: #7f8c8d;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 15px 20px 5px;
        }
        .main-content {
            flex: 1;
            padding: 25px;
            max-width: 1000px;
        }
    </style>
</head>
<body>
    <nav>
        <h2><i class="fas fa-tasks"></i>Gestion des tâches</h2>
    </nav>
    <div class="layout">
        <aside class="sidebar">
            <div class="section-title">Navigation</div>
            <a href="<?= WEBROOT ?>?page=liste" class="<?= (!isset($_GET['page']) || $_GET['page'] === 'liste') ? 'active' : '' ?>">
                <i class="fas fa-list"></i> Toutes les tâches
            </a>
            <a href="<?= WEBROOT ?>?page=liste&etat=En cours" class="<?= (isset($_GET['etat']) && $_GET['etat'] === 'En cours') ? 'active' : '' ?>">
                <i class="fas fa-spinner"></i> En cours
            </a>
            <a href="<?= WEBROOT ?>?page=liste&etat=Terminer" class="<?= (isset($_GET['etat']) && $_GET['etat'] === 'Terminer') ? 'active' : '' ?>">
                <i class="fas fa-check-double"></i> Terminées
            </a>
            <div class="section-title">Actions</div>
            <a href="<?= WEBROOT ?>?page=ajout" class="<?= (isset($_GET['page']) && $_GET['page'] === 'ajout') ? 'active' : '' ?>">
                <i class="fas fa-plus"></i> Nouvelle tâche
            </a>
        </aside>
        <main class="main-content">
            <?= isset($content) ? $content : '' ?>
        </main>
    </div>
</body>
</html>
