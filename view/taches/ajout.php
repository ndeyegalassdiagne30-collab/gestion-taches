<?php
// view/taches/ajout.php
?>

<style>
    .form-container {
        max-width: 600px;
        margin: 0 auto;
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .form-container h2 {
        text-align: center;
        color: #2c3e50;
        margin-bottom: 25px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: 600;
        color: #2c3e50;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 10px 12px;
        border: 2px solid #ecf0f1;
        border-radius: 5px;
        font-size: 14px;
        transition: border-color 0.3s;
        font-family: inherit;
        box-sizing: border-box;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #3498db;
        outline: none;
    }

    .form-group textarea {
        min-height: 100px;
        resize: vertical;
    }

    .form-group .error {
        color: #e74c3c;
        font-size: 13px;
        margin-top: 5px;
        display: block;
    }

    .btn-submit {
        width: 100%;
        padding: 12px;
        background: #3498db;
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s;
    }

    .btn-submit:hover {
        background: #2980b9;
    }

    .btn-submit i {
        margin-right: 8px;
    }

    .alert {
        padding: 12px 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    }

    .alert-danger {
        background: #fde8e8;
        color: #e74c3c;
        border: 1px solid #f5c6c6;
    }
</style>

<div class="form-container">
    <h2><i class="fas fa-plus-circle"></i> Ajouter une tâche</h2>

    <?php if (isset($errors) && !empty($errors)): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i> Veuillez corriger les erreurs ci-dessous
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label for="titre">Nom de la tâche <span style="color: red;">*</span></label>
            <input type="text" name="titre" id="titre" required 
                   value="<?= isset($old['titre']) ? htmlspecialchars($old['titre']) : '' ?>">
            <?php if (isset($errors['titre'])): ?>
                <span class="error"><?= $errors['titre'] ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="date_debut">Date de début <span style="color: red;">*</span></label>
            <input type="date" name="date_debut" id="date_debut" required
                   value="<?= isset($old['date_debut']) ? htmlspecialchars($old['date_debut']) : '' ?>">
            <?php if (isset($errors['date_debut'])): ?>
                <span class="error"><?= $errors['date_debut'] ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="date_fin">Date de fin <span style="color: red;">*</span></label>
            <input type="date" name="date_fin" id="date_fin" required
                   value="<?= isset($old['date_fin']) ? htmlspecialchars($old['date_fin']) : '' ?>">
            <?php if (isset($errors['date_fin'])): ?>
                <span class="error"><?= $errors['date_fin'] ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description"><?= isset($old['description']) ? htmlspecialchars($old['description']) : '' ?></textarea>
        </div>

        <button type="submit" name="enregistrer" class="btn-submit">
            <i class="fas fa-save"></i> Enregistrer la tâche
        </button>
    </form>
</div>