<?php ob_start() ?>

<main>
    <?php if(!empty($error['global'])){?><p class="alert-error"><?= $error['global'] ?></p><?php } ?>
    <?php if($voyage) { ?>
    <div class="trip-card">
        <div class="trip-header">
            <h1><?= $voyage['title'] ?></h1>
            <div class="trip-meta">
                <span class="badge ete"><?= $voyage['season'] ?></span>
                <span><i class="fa-solid fa-wallet"></i> Budget estimé : <strong><?= $voyage['budget'] ?> €</strong></span>
            </div>
        </div>

        <div class="section">
            <h2>Description</h2>
            <p class="description">
                <?= $voyage['description'] ?>
            </p>
        </div>
        <div class="section">
            <h2>Étapes de l'itinéraire</h2>
            <ul class="steps-list">
                <?php foreach($steps as $step) { ?>
                    <li>
                        <span class="step-destination"><?= $step['destination'] ?></span>
                        <span class="step-duration"><i class="fa-regular fa-calendar"></i> <?= $step['duration'] ?></span>
                    </li>
                <?php } ?>
            </ul>
        </div>

        <div class="actions">
            <a href="liste" class="btn btn-secondary">← Retour</a>
            <a href="form" class="btn btn-warning">Modifier</a>
            <a href="details?supp=1&id=<?= $_GET['id'] ?>" class="btn btn-danger"
                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce voyage ?')">Supprimer</a>
        </div>
    </div>
    <?php } else { ?> <p class="alert-error">Aucun trip trouvé !</p> <?php } ?>
</main>
<?php
render('layout', true, [
	'title' => 'Détails',
	'css' => '',
	'content' => ob_get_clean(),
]); ?>