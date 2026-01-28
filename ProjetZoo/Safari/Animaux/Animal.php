<?php
// le namespace
namespace Safari\Animaux;

//la class
class Animal{
    protected $nom;
    protected $poids;
    protected $estMalade = false;

    public function __construct($n, $p){
        $this->nom = $n;
        $this->poids = $p;
    }

    public function getNom(){
        return $this->nom;
    }

    public function setMalade(){
        $this->estMalade = true;
    }

    public function manger(){
        return "l'animal mange.";
    }

    public function seSoigner(){
        if($this->estMalade){
            $this->estMalade = false;
            return $this->nom . " est soigné.";
        }else{
            return $this->nom . " n'est pas malade, mais il se sent aimé";
        }
    }

    public function crier(){
        return "ROAR !!!!";
    }
}