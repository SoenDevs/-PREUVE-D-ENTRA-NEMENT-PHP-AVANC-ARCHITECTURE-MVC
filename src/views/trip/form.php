<?php ob_start() ?>
<main>
    <div class="form-card">
        <h1>Nouveau voyage</h1>
        <?php if(!empty($error['global'])){?><p class="alert-error"><?= $error['global'] ?></p><?php } ?>
        <?php var_dump($step) ?>
        
        <form action="#" method="POST">
            <div class="form-group">
                <?php if(!empty($error['title'])){?><p class="alert-error"><?= $error['title'] ?></p><?php } ?>
                <label for="title">Titre du voyage <span>*</span></label>
                <input type="text" id="title" name="title" required placeholder="Ex: Road trip en Islande">
            </div>

            <div class="form-group">
                <?php if(!empty($error['description'])){?><p class="alert-error"><?= $error['description'] ?></p><?php } ?>
                <label for="description">Description <span>*</span></label>
                <textarea id="description" name="description" required
                    placeholder="Présentez l'ambiance et les points forts du voyage..."></textarea>
            </div>

            <div class="form-row">
                <?php if(!empty($error['season'])){?><p class="alert-error"><?= $error['season'] ?></p><?php } ?>
                <div class="form-group">
                    <label for="season">Saison idéale <span>*</span></label>
                    <select id="season" name="season" required>
                        <option value="">— Sélectionnez —</option>
                        <option value="printemps">Printemps</option>
                        <option value="ete">Été</option>
                        <option value="automne">Automne</option>
                        <option value="hiver">Hiver</option>
                    </select>
                </div>

                <div class="form-group">
                    <?php if(!empty($error['budget'])){?><p class="alert-error"><?= $error['budget'] ?></p><?php } ?>
                    <label for="budget">Budget estimé (€) <span>*</span></label>
                    <input type="number" id="budget" name="budget" required min="1" placeholder="Ex: 1500">
                </div>
            </div>

            <h2 class="section-title">Étapes du voyage</h2>

            <div id="steps-container">
                <div class="step-item">
                    <?php if(!empty($error['step_destination'])){?><p class="alert-error"><?= $error['step_destination'] ?></p><?php } ?>
                    <input type="text" name="step_destination[]" placeholder="Destination (ex: Kyoto)" required>
                    <?php if(!empty($error['step_duration'])){?><p class="alert-error"><?= $error['step_duration'] ?></p><?php } ?>
                    <input type="text" name="step_duration[]" placeholder="Durée (ex: 3 jours)" required>
                    <button type="button" class="btn btn-danger btn-small" onclick="removeStep(this)">✕</button>
                </div>
            </div>

            <button type="button" class="btn btn-success btn-small" onclick="addStep()"
                style="margin-top: 0.5rem;">+ Ajouter une étape</button>

            <div class="actions">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="liste" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</main>
<?php
render('layout', true, [
	'title' => 'form',
	'css' => '',
	'content' => ob_get_clean(),
]);
?>
