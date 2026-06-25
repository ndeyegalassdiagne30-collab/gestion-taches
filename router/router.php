<?php

require_once __DIR__ . '/../controller/tacheController.php';

function dispatch() {
    $page = isset($_GET['page']) ? $_GET['page'] : 'liste';

    switch ($page) {
        case 'ajout':
            ajouterAction();
            break;
        case 'liste':
            listerAction();
            break;
        case 'detail':
            detailAction();
            break;
        case 'supprimer':
            supprimerAction();
            break;
        case 'terminer':
            terminerAction();
            break;
        default:
            listerAction();
            break;
    }
}
