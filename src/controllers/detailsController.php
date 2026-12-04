<?php 
$trip = new Models\Trip;
$step = new Models\Step;
$error = [];
$voyage = false;
$steps = false;

if (!empty($_GET['id'])){
    try {
        $trip->setId($_GET['id']);
        $voyage = $trip->finById();
        $steps = $trip->finStepById();
    }catch(\Exception $e) {
        $error['global'] = $e->getMessage();
    }
} else {
    $error['global'] = "Aucun id n'est stipulé.";
}

if (!empty($_GET['supp'])) {
    if ($_GET['supp'] == 1) {
        try {
            $trip->delete();
            $step->setIdTrip($_GET['id']);
            $step->deleteByTripId();
            redirectTo("/");
        } catch (\Exception $e) {
            $error['global'] = $e->getMessage();
        }
    }
}


render('trip/details', false, [
	'error' => $error,
	'voyage' => $voyage,
	'steps' => $steps,
]);
