<? ob_start() ?>
<main>
    <h1>Tous les voyages</h1>
    <div class="grid">
        <?php foreach ($allTrip as $trip) { ?>
            <article class="card">
                <h2><?= $trip['title'] ?></h2>
                <div class="card-info">
                    <span class="badge ete"><?= $trip['season'] ?></span>
                    <span><i class="fa-solid fa-wallet"></i> <?= $trip['budget'] ?> €</span>
                </div>
                <p class="description">
                    <?= $trip['description'] ?>
                </p>
                <div class="actions">
                    <a href="details?id=<?= $trip['id'] ?>" class="btn btn-primary">Voir l'itinéraire</a>
                </div>
            </article>
        <?php } ?>
    </div>
</main>
    
<?php
render('layout', true, [
	'title' => 'List',
	'css' => '',
	'content' => ob_get_clean(),
]);
?>
