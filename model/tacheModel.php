<?php

require_once __DIR__ . '/../bd/database.php';

function getAllTaches() {
    $sql = "SELECT * FROM taches ORDER BY id DESC";
    return executeSelect($sql);
}

function getTacheById($id) {
    $sql = "SELECT * FROM taches WHERE id = ?";
    return executeSelect($sql, [$id], true);
}

function addTache($tache) {
    $sql = "INSERT INTO taches (titre, description, date_debut, date_fin, statut) VALUES (?, ?, ?, ?, ?)";
    return executeUpdate($sql, [
        $tache['titre'],
        $tache['description'],
        $tache['date_debut'],
        $tache['date_fin'],
        $tache['statut']
    ]);
}

function getTachesByStatut($etat) {
    $sql = "SELECT * FROM taches WHERE statut = ? ORDER BY id DESC";
    return executeSelect($sql, [$etat]);
}

function deleteTache($id) {
    $sql = "DELETE FROM taches WHERE id = ?";
    return executeUpdate($sql, [$id]);
}

function marquerTerminer($id) {
    $sql = "UPDATE taches SET statut = 'Terminer' WHERE id = ?";
    return executeUpdate($sql, [$id]);
}

function countTaches() {
    $sql = "SELECT COUNT(*) as total FROM taches";
    $result = executeSelect($sql, [], true);
    return $result['total'];
}

function getTachesByPage($offset, $limit) {
    $sql = "SELECT * FROM taches ORDER BY id DESC LIMIT ? OFFSET ?";
    return executeSelect($sql, [$limit, $offset]);
}
