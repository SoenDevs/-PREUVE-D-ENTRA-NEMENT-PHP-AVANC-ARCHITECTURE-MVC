<?php

ob_start(); redirectTo('liste')
?>

<h1>Accueil</h1>

<a href="liste">liste </a>
<?php
render('layout', true, [
	'title' => 'Acceuil',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>