<?php 

$trip = new Models\Trip;
$step = new Models\Step;
$error = [];

if (!empty($_POST)){
    
    try {
		$trip->setTitle($_POST['title']);
	} catch (\Exception $e) {
		$error['title'] = $e->getMessage();
	}
    
    try {
		$trip->setDesc($_POST['description']);
	} catch (\Exception $e) {
		$error['description'] = $e->getMessage();
	}
    
    try {
		$trip->setSeason($_POST['season']);
	} catch (\Exception $e) {
		$error['season'] = $e->getMessage();
	}
    
    try {
		$trip->setBudget($_POST['budget']);
	} catch (\Exception $e) {
		$error['title'] = $e->getMessage();
	}
    
    try {
        $step->setDestination($_POST['step_destination']);
	} catch (\Exception $e) {
		$error['title'] = $e->getMessage();
	}
    
    try {
        $step->setDuration($_POST['step_duration']);
	} catch (\Exception $e) {
		$error['step_duration'] = $e->getMessage();
	}

	if(empty($error)){
	    try {
			$trip->create();
		} catch(Exception){
            $error["global"] = "Soucis survenu lors de la création 1";
		}
	}

	if(empty($error)){
    	try {
            foreach ($step as $s) {
                $s->setIdTrip($trip->getNew());
                $s->create();
            }
    	} catch(Exception){
            $error["global"] = "Soucis survenu lors de la création 2";
    	}
	}
}

render('trip/form', false, [
	'error' => $error,
	'step' => $step,
]);
