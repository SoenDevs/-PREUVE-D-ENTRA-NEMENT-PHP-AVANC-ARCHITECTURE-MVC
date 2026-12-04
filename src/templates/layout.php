<!DOCTYPE html>
<html lang="fr">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="assets/css/style.css">
	<?php if (!empty($css)) { ?>
		<link rel="stylesheet" href="assets/css/<?= $css ?>.css">
	<?php } ?>
	<title>Document<?= isset($title) ? ' - ' . $title : '' ?></title>
</head>
<?php render('partials/header', true, []);?>
<body>
	<main>
		<?= $content ?>
	</main>
</body>
<?php render('partials/footer', true, []);?>
<script src="assets/js/trip-form.js"></script>
</html>