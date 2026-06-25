<?php

require_once __DIR__ . '/../model/tacheModel.php';
require_once __DIR__ . '/../config/validator.php';
require_once __DIR__ . '/../config/helpers.php';

function listerAction() {
    $etat = isset($_GET['etat']) ? $_GET['etat'] : '';
    if ($etat) {
        $taches = getTachesByStatut($etat);
    } else {
        $taches = getAllTaches();
    }
    render('liste', ['taches' => $taches, 'etat' => $etat]);
}

function ajouterAction() {
    if (isset($_POST['enregistrer'])) {
        $errors = validateTache($_POST);

        if (empty($errors)) {
            $tache = [
                "titre"       => cleanInput($_POST["titre"]),
                "description" => cleanInput($_POST["description"]),
                "date_debut"  => $_POST["date_debut"],
                "date_fin"    => $_POST["date_fin"],
                "statut"      => "En cours"
            ];
            addTache($tache);
            redirect('liste');
        } else {
            render('ajout', ['errors' => $errors, 'old' => $_POST]);
        }
    } else {
        render('ajout');
    }
}

function detailAction() {
    $id = isset($_GET["id"]) ? intval($_GET["id"]) : null;
    if (!$id) {
        redirect('liste');
        return;
    }
    $tache = getTacheById($id);
    if (!$tache) {
        redirect('liste');
        return;
    }
    render('detail', ['tache' => $tache]);
}

function supprimerAction() {
    $id = isset($_GET["id"]) ? intval($_GET["id"]) : null;
    if ($id) {
        deleteTache($id);
    }
    redirect('liste');
}

function terminerAction() {
    $id = isset($_GET["id"]) ? intval($_GET["id"]) : null;
    if ($id) {
        marquerTerminer($id);
    }
    redirect('liste');
}

function render($view, $data = []) {
    extract($data);
    require_once __DIR__ . '/../view/partials/header.php';
    require_once __DIR__ . '/../view/taches/' . $view . '.php';
    require_once __DIR__ . '/../view/partials/footer.php';
}
