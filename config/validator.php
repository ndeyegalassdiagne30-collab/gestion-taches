<?php

function validateTache($data) {
    $errors = [];
    
    if (empty($data['titre'])) {
        $errors['titre'] = 'Le titre est obligatoire';
    }
    
    if (empty($data['date_debut'])) {
        $errors['date_debut'] = 'La date de début est obligatoire';
    }
    
    if (empty($data['date_fin'])) {
        $errors['date_fin'] = 'La date de fin est obligatoire';
    }
    
    if (!empty($data['date_debut']) && !empty($data['date_fin'])) {
        if (strtotime($data['date_debut']) > strtotime($data['date_fin'])) {
            $errors['date_fin'] = 'La date de fin doit être postérieure à la date de début';
        }
    }
    
    return $errors;
}
?>