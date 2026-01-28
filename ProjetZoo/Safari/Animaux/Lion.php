<?php

namespace Safari\Animaux;

class Lion extends Animal{
    protected $niveauAgrssivite = 6;

    public function __construct($n, $p)
    {
        parent::__construct($n, $p);
    }

    public function crier()
    {
        return "ROAAAAR !! " . $this->nom . " rugit férocement.";
    }

    public function chasser(){
        return $this->nom . "part en chasser";
    }
}
