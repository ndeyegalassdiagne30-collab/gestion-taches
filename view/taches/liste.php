<?php
// view/taches/liste.php
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2 style="color: #2c3e50;">
        <i class="fas fa-list"></i> Liste des tâches
    </h2>
</div>

<style>
    .table-container {
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        overflow: hidden;
        padding: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead {
        background: #34495e;
        color: white;
    }

    th {
        padding: 15px 12px;
        text-align: left;
        font-weight: 600;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    td {
        padding: 12px;
        border-bottom: 1px solid #ecf0f1;
        font-size: 14px;
    }

    tr:hover {
        background: #f8f9fa;
    }

    .badge {
        padding: 5px 12px;
        border-radius: 20px;
        color: white;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }

    .badge-cours {
        background: #f39c12;
    }

    .badge-termine {
        background: #27ae60;
    }

    .actions {
        display: flex;
        gap: 10px;
    }

    .actions a {
        color: #7f8c8d;
        transition: all 0.3s;
        font-size: 18px;
        text-decoration: none;
    }

    .actions a:hover {
        opacity: 0.7;
    }

    .actions .view:hover { color: #3498db; }
    .actions .delete:hover { color: #e74c3c; }
    .actions .complete:hover { color: #27ae60; }

    .empty-state {
        text-align: center;
        padding: 40px;
        color: #7f8c8d;
    }

    .empty-state i {
        font-size: 48px;
        margin-bottom: 15px;
        display: block;
    }
</style>

<div class="table-container">
    <?php if (empty($taches)): ?>
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <p>Aucune tâche trouvée</p>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Date début</th>
                    <th>Date fin</th>
                    <th>Statut</th>
                    <th style="text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($taches as $tache): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($tache['titre']) ?></strong></td>
                    <td><?= date('d/m/Y', strtotime($tache['date_debut'])) ?></td>
                    <td><?= date('d/m/Y', strtotime($tache['date_fin'])) ?></td>
                    <td>
                        <?php if($tache['statut'] == "En cours"): ?>
                            <span class="badge badge-cours">En cours</span>
                        <?php else: ?>
                            <span class="badge badge-termine">Terminée</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align: center;">
                        <div class="actions" style="justify-content: center;">
                            <a href="<?=WEBROOT?>?page=detail&id=<?=$tache['id']; ?>" class="view" title="Voir">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="<?=WEBROOT?>?page=supprimer&id=<?=$tache['id']; ?>"
                               class="delete"
                               title="Supprimer">
                                <i class="fas fa-trash"></i>
                            </a>
                            <?php if($tache['statut'] == "En cours"): ?>
                                <a href="<?=WEBROOT?>?page=terminer&id=<?=$tache['id']; ?>"
                                   class="complete"
                                   title="Marquer comme terminée">
                                    <i class="fas fa-check-circle"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
