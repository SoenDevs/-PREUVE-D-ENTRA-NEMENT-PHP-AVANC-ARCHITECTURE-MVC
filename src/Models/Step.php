<?php

namespace Models;

use Exception;
use PDO;

class Step extends Database {
    private $id;
    private $trip_id;
    private $destination;
    private $duration;

    public function setDestination($value)
    {
        if(empty($value)) throw new Exception("la destination ne peut pas être vide.");
        $this->destination = $value;
    }

    public function setDuration($value)
    {
        if(empty($value)) throw new Exception("Le budget ne peut pas être vide.");
        $this->duration = $value;
    }

    public function finAllByTripId()
    {
        $sql = $this->db->prepare("SELECT * from `steps` WHERE trip_id = :id");
        $sql->bindValue(':id', $this->trip_id, PDO::PARAM_STR);
        $sql->execute(); 
        return $sql->fetch(PDO::FETCH_ASSOC);
    }

    public function setIdTrip($value)
    {
        if(empty($value)) throw new Exception("L'id ne peut pas être vide.");
        if(!preg_match('/[0-9]/', $value)) throw new Exception("L'id ne peut être qu'un chiffre.");
        $this->trip_id = $value;
    }

    public function create()
    {
        $sql = $this->db->prepare("INSERT INTO `steps`(`trip_id`, `destination`, `duration`) VALUES (:trip_id, :destination, :duration)");
        $sql->bindValue(':trip_id', $this->trip_id, PDO::PARAM_STR);
        $sql->bindValue(':destination', $this->destination, PDO::PARAM_STR);
        $sql->bindValue(':duration', $this->duration, PDO::PARAM_STR);
        $sql->execute(); 
    }

    public function deleteByTripId()
    {
        $sql = $this->db->prepare("DELETE FROM `steps` WHERE trip_id = :id");
        $sql->bindValue(':id', $this->id, PDO::PARAM_INT);
        $sql->execute();
    }
}