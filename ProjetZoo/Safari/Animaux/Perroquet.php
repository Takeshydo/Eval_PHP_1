<?php

namespace Safari\Animaux;

class Perroquet extends Animal{
    protected $niveauAgressivite = 2;

    public function __construct($n, $p){
        parent::__construct($n, $p);
    }

    public function crier()
    {
        return "Coco veut un gâteau ! " . "(" . $this->nom. " siffle" . ")";
    }

    public function voler(){
        return $this->nom . " s'envole.";
    }
}
