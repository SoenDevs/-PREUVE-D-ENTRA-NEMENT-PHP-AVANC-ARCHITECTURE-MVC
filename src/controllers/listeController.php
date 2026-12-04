<?php

$trip = new Models\Trip;
$error = [];

render('trip/liste', false, [
	'error' => $error,
	'allTrip' => $trip->finAll(),
]);
