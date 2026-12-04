<?php

namespace Models;

use Exception;
use PDO;

class Trip extends Database {
    private $id;
    private $title;
    private $description;
    private $budget;
    private $season;
    private $created_at;

    public function finAll()
    {
        $sql = $this->db->prepare('SELECT * FROM `trips` WHERE 1 ORDER BY created_at DESC');
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function setId($value)
    {
        if(empty($value)) throw new Exception("L'id ne peut pas être vide.");
        if(!preg_match('/[0-9]/', $value)) throw new Exception("L'id ne peut être qu'un chiffre.");
        $this->id = $value;
    }

    public function getId()
    {
        return $this->id;
    }

    public function finById()
    { 
        $sql = $this->db->prepare('SELECT * FROM `trips` t JOIN `steps` s on s.trip_id = t.id WHERE t.id = :id');
        $sql->bindValue(':id', $this->id, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_ASSOC);
    }

    public function finStepById(){
        $sql = $this->db->prepare('SELECT * FROM `steps` s JOIN `trips` t ON s.trip_id = t.id WHERE t.id = :id');
        $sql->bindValue(':id', $this->id, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function setTitle(string $value)
    {
        if(empty($value)) throw new Exception("Le titre ne peut pas être vide.");
        if(!preg_match('/[a-zA-z]/', $value)) throw new Exception("Le titre peut comporter que des lettres.");
        $this->title = $value;
    }

    public function setDesc(string $value)
    {
        if(empty($value)) throw new Exception("La description ne peut pas être vide.");
        if(!preg_match('/[a-zA-z]/', $value)) throw new Exception("La description peut comporter que des lettres.");
        $this->description = $value;
    }

    public function setSeason(string $value)
    {
        if(empty($value)) throw new Exception("la saison ne peut pas être vide.");
        if(!preg_match('/[a-zA-z]/', $value)) throw new Exception("La saison peut comporter que des lettres.");
        $this->season = $value;
    }

    public function setBudget(int $value)
    {
        if(empty($value)) throw new Exception("Le budget ne peut pas être vide.");
        if(!preg_match('/[0-9]/', $value)) throw new Exception("Le budget ne peut être qu'un chiffre.");
        $this->budget = $value;
    }
    
    public function create()
    {
        $sql = $this->db->prepare("INSERT INTO `trips`(`title`, `description`, `budget`, `season`) VALUES (:title, :description, :budget, :season)");
        $sql->bindValue(':title', $this->title, PDO::PARAM_STR);
        $sql->bindValue(':description', $this->description, PDO::PARAM_STR);
        $sql->bindValue(':budget', $this->budget, PDO::PARAM_INT);
        $sql->bindValue(':season', $this->season, PDO::PARAM_STR);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_ASSOC);
    }

    public function getNew()
    {
        $sql = $this->db->prepare("SELECT `id` FROM `trips` ORDER BY created_at DESC LIMIT 1");
        $sql->execute();
        return $sql->fetch(PDO::FETCH_COLUMN);
    }

    public function update()
    { 
        $sql = $this->db->prepare("INSERT `trips` SET `title` = ':title', `description` = ':description', `budget` = ':budget', `season` = ':season'");
        $sql->bindValue(':title', $this->title, PDO::PARAM_STR);
        $sql->bindValue(':description', $this->description, PDO::PARAM_STR);
        $sql->bindValue(':budget', $this->budget, PDO::PARAM_INT);
        $sql->bindValue(':season', $this->season, PDO::PARAM_STR);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_ASSOC);
    }

    public function delete()
    { 
        $sql = $this->db->prepare("DELETE FROM `trips` WHERE id = :id");
        $sql->bindValue(':id', $this->id, PDO::PARAM_INT);
        $sql->execute();
    }

    
}