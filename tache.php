<?php 
include 'actions.php'; 
 include 'actions.php'; ?>
 <style>
        /* Décaler le contenu quand la sidebar fixe est présente */
        .content-with-sidebar { margin-left: 0; }
        @media (min-width: 768px) {
            .content-with-sidebar { margin-left: 260px; }
        }
    </style> 

<!-- Main content (rendered inside header/sidebar layout) -->
<main class="content-with-sidebar py-5">
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h4 mb-0">Gestion des Tâches</h1>
                <small class="text-muted">Organisez vos tâches rapidement</small>
            </div>
            <div class="d-none d-md-block">
                <div class="input-group">
                    <input id="taskSearch" type="search" class="form-control form-control-sm" placeholder="Rechercher une tâche...">
                    <button class="btn btn-outline-secondary btn-sm" type="button" onclick="filterTasks()">Rechercher</button>
                </div>
                <div>
                    <label for="filtre" class="text-end">Filtrer</label>
                    <select name="filtre" id="filtre" class="form-select form-select-sm" onchange="filtrer()">
                        <option value="toutes">Toutes les tâches</option>
                        <option value="EN_COURS" class="bg-warning text-white">En cours</option>
                        <option value="TERMINE" class="bg-success text-white">TERMINE</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12 col-lg-5">
                <div class="card shadow-sm sticky-top" style="top:1rem;">
                    <div class="card-body">
                        <h5 class="card-title mb-3"><?= $tache_a_modifier ? 'Modifier une tâche' : 'Ajouter une nouvelle tâche' ?></h5>

                        <form method="POST" action="actions.php">
                            <input type="hidden" name="action" value="<?= $tache_a_modifier ? 'modifier' : 'ajouter' ?>">
                            <?php if ($tache_a_modifier): ?>
                                <input type="hidden" name="id" value="<?= $tache_a_modifier['id'] ?>">
                            <?php endif; ?>

                            <div class="mb-3">
                                <label class="form-label">Titre</label>
                                <input type="text" class="form-control" name="titre" required value="<?= htmlspecialchars($tache_a_modifier['titre'] ?? '') ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" rows="4"><?= htmlspecialchars($tache_a_modifier['description'] ?? '') ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Statut</label>
                                <select class="form-select" name="etat">
                                    <option value="EN_COURS" <?= isset($tache_a_modifier) && $tache_a_modifier['etat'] == 'EN_COURS' ? 'selected' : '' ?>>En cours</option>
                                    <option value="TERMINE" <?= isset($tache_a_modifier) && $tache_a_modifier['etat'] == 'TERMINE' ? 'selected' : '' ?>>Terminée</option>
                                </select>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary"><?= $tache_a_modifier ? 'Enregistrer' : 'Ajouter' ?></button>
                                <?php if ($tache_a_modifier): ?>
                                    <a href="index.php?page=tache" class="btn btn-outline-secondary">Annuler</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-7">
                <div class="row row-cols-1 row-cols-md-2 g-3">
                    <?php if (!empty($taches)): ?>
                        <?php foreach ($taches as $tache): ?>
                            <div class="col">
                                <div class="card h-100 shadow-sm">
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="card-title mb-0"><?= htmlspecialchars($tache['titre']) ?></h6>
                                            <span class="badge <?= $tache['etat'] == 'TERMINE' ? 'bg-success' : 'bg-warning text-dark' ?>"><?= $tache['etat'] ?></span>
                                        </div>
                                        <p class="card-text text-muted mb-3"><?= nl2br(htmlspecialchars($tache['description'])) ?></p>
                                        <div class="mt-auto d-flex gap-2">
                                            <a href="index.php?page=tache&modifier=<?= $tache['id'] ?>" class="btn btn-sm btn-outline-primary">Modifier</a>
                                            <a href="actions.php?supprimer=<?= $tache['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer cette tâche ?');">Supprimer</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="alert alert-info">Aucune tâche trouvée. Ajoutez votre première tâche !</div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
    </main>

<script>
function filterTasks(){
    var q = document.getElementById('taskSearch').value.toLowerCase();
    var cards = document.querySelectorAll('.card.h-100');
    cards.forEach(function(card){
        var title = card.querySelector('.card-title').textContent.toLowerCase();
        var desc = card.querySelector('.card-text') ? card.querySelector('.card-text').textContent.toLowerCase() : '';
        if(title.indexOf(q) !== -1 || desc.indexOf(q) !== -1) card.parentElement.style.display = '';
        else card.parentElement.style.display = 'none';
    });
}

function filtrer(){
    var filtre = document.getElementById('filtre').value;
    var cards = document.querySelectorAll('.card.h-100');
    cards.forEach(function(card){
        var statut = card.querySelector('.badge').textContent;
        if(filtre === 'toutes' || statut === filtre) card.parentElement.style.display = '';
        else card.parentElement.style.display = 'none';
    });
}
</script>