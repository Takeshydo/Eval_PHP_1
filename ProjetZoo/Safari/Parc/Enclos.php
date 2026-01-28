<?php

namespace Safari\Parc;


class Enclos{
    private $animaux = [];
    private $CapaciteMax = 2;
    private $proprete = "sale"; //string


    public function ajouterAnimal($nouvelAnimal){
        if(count($this->animaux) > $this->CapaciteMax){
            return "Erreur : Enclos plein";
        }else{
            $this->animaux[] = $nouvelAnimal;
            return "Bienvenue à " . $nouvelAnimal->getNom() . "<br>" . " il à été ajouté.";
        }
    }

    public function entretenir(){
        return "Nettoyage en cours.";
        $this->proprete = "Propre";
    }

    public function visiteGuidee()
    {
        foreach ($this->animaux as $animal => $animalAction) {
            echo $animalAction->crier() . "<br>";
        }
    }

}