<?php
// view/taches/detail.php
?>

<style>
    .detail-card {
        max-width: 600px;
        margin: 0 auto;
        background: white;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .detail-card h2 {
        text-align: center;
        color: #2c3e50;
        margin-bottom: 25px;
        border-bottom: 2px solid #ecf0f1;
        padding-bottom: 15px;
    }

    .detail-item {
        display: flex;
        padding: 12px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .detail-item:last-child {
        border-bottom: none;
    }

    .detail-label {
        font-weight: 600;
        color: #2c3e50;
        width: 130px;
        flex-shrink: 0;
    }

    .detail-value {
        color: #34495e;
    }

    .detail-value .badge {
        padding: 5px 12px;
        border-radius: 20px;
        color: white;
        font-size: 13px;
        font-weight: 600;
    }

    .detail-value .badge-cours {
        background: #f39c12;
    }

    .detail-value .badge-termine {
        background: #27ae60;
    }

    .btn-retour {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 25px;
        background: #3498db;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        transition: background 0.3s;
        text-align: center;
    }

    .btn-retour:hover {
        background: #2980b9;
    }

    .btn-retour i {
        margin-right: 8px;
    }

    .text-center {
        text-align: center;
    }
</style>

<div class="detail-card">
    <h2><i class="fas fa-info-circle"></i> Détails de la tâche</h2>

    <div class="detail-item">
        <span class="detail-label"><i class="fas fa-tag"></i> Titre :</span>
        <span class="detail-value"><strong><?= htmlspecialchars($tache['titre']) ?></strong></span>
    </div>

    <div class="detail-item">
        <span class="detail-label"><i class="fas fa-align-left"></i> Description :</span>
        <span class="detail-value"><?= htmlspecialchars($tache['description'] ?? 'Aucune description') ?></span>
    </div>

    <div class="detail-item">
        <span class="detail-label"><i class="fas fa-calendar-plus"></i> Date début :</span>
        <span class="detail-value"><?= date('d/m/Y', strtotime($tache['date_debut'])) ?></span>
    </div>

    <div class="detail-item">
        <span class="detail-label"><i class="fas fa-calendar-check"></i> Date fin :</span>
        <span class="detail-value"><?= date('d/m/Y', strtotime($tache['date_fin'])) ?></span>
    </div>

    <div class="detail-item">
        <span class="detail-label"><i class="fas fa-circle"></i> Statut :</span>
        <span class="detail-value">
            <?php if($tache['statut'] == "En cours"): ?>
                <span class="badge badge-cours">En cours</span>
            <?php else: ?>
                <span class="badge badge-termine">Terminée</span>
            <?php endif; ?>
        </span>
    </div>

    <div class="text-center">
        <a class="btn-retour" href="<?=WEBROOT?>?page=liste">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>
</div>