<style>
    .confirm-card {
        max-width: 500px;
        margin: 40px auto;
        background: white;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        text-align: center;
    }

    .confirm-card h2 {
        color: #27ae60;
        margin-bottom: 15px;
    }

    .confirm-card p {
        color: #34495e;
        margin-bottom: 25px;
        font-size: 15px;
    }

    .confirm-card strong {
        color: #2c3e50;
    }

    .btn-group {
        display: flex;
        gap: 15px;
        justify-content: center;
    }

    .btn-success {
        padding: 10px 25px;
        background: #27ae60;
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 15px;
        cursor: pointer;
        transition: background 0.3s;
    }

    .btn-success:hover {
        background: #1e8449;
    }

    .btn-annuler {
        display: inline-block;
        padding: 10px 25px;
        background: #95a5a6;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-size: 15px;
        transition: background 0.3s;
    }

    .btn-annuler:hover {
        background: #7f8c8d;
    }
</style>

<div class="confirm-card">
    <h2><i class="fas fa-check-circle"></i> Marquer comme terminée</h2>
    <p>Voulez-vous marquer la tâche<br><strong>"<?= htmlspecialchars($tache['titre']) ?>"</strong><br>comme terminée ?</p>
    <form method="POST" action="<?= WEBROOT ?>?page=terminer&id=<?= $tache['id'] ?>">
        <div class="btn-group">
            <button type="submit" name="confirmer" value="1" class="btn-success">
                <i class="fas fa-check"></i> Confirmer
            </button>
            <a href="<?= WEBROOT ?>?page=liste" class="btn-annuler">
                <i class="fas fa-times"></i> Annuler
            </a>
        </div>
    </form>
</div>
