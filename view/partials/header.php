<?php
// view/layout/header.php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des tâches</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
        }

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

        nav h2 {
            margin: 0;
            font-size: 24px;
        }

        nav h2 i {
            margin-right: 10px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .nav-links a {
            text-decoration: none;
            background-color: white;
            color: #2c3e50;
            padding: 8px 15px;
            border-radius: 5px;
            transition: all 0.3s;
            font-weight: 500;
        }

        .nav-links a:hover {
            background-color: #3498db;
            color: white;
        }

        .nav-links a i {
            margin-right: 5px;
        }

        .filter-form {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-left: 20px;
        }

        .btn-filtre {
            padding: 8px 15px;
            border-radius: 5px;
            border: none;
            background: white;
            color: #2c3e50;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
        }

        .btn-filtre:hover {
            background: #3498db;
            color: white;
        }

        .btn-filtre.active {
            background: #3498db;
            color: white;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
    </style>
</head>
<body>
    <nav>
        <h2><i class="fas fa-tasks"></i>Gestion des tâches</h2>
        <div class="nav-links">
            <a href="<?=WEBROOT?>?page=liste"><i class="fas fa-list"></i>Lister</a>
            <a href="<?=WEBROOT?>?page=ajout"><i class="fas fa-plus"></i>Ajouter</a>
            <form method="GET" action="<?=WEBROOT?>" class="filter-form">
                <input type="hidden" name="page" value="liste">
                <button class="btn-filtre <?= (!isset($_GET['etat']) || $_GET['etat'] == '') ? 'active' : '' ?>" name="etat" value="">Toutes</button>
                <button class="btn-filtre <?= (isset($_GET['etat']) && $_GET['etat'] == 'En cours') ? 'active' : '' ?>" name="etat" value="En cours">En cours</button>
                <button class="btn-filtre <?= (isset($_GET['etat']) && $_GET['etat'] == 'Terminer') ? 'active' : '' ?>" name="etat" value="Terminer">Terminées</button>
            </form>
        </div>
    </nav>
    <div class="container">