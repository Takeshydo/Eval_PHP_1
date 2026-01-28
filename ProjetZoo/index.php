<?php

spl_autoload_register(function($class){
    $file = str_replace('\\', DIRECTORY_SEPARATOR, $class) . '.php';
    if (file_exists($file)) require $file;
});

use Safari\Animaux\Animal;
use Safari\Animaux\Lion;
use Safari\Animaux\Perroquet;
use Safari\Parc\Enclos;

//Création d'un enclos
$Enclos1 = new Enclos();

//Création des Animaux
$Lion1 = new Lion("Simba", 150);
$Perroquet1 = new Perroquet("Rio", 2);
$Perroquet2 = new Perroquet("Jago", 3);
$Lion2 = new Lion("Moufassa", 160);

//Test
echo $Enclos1->ajouterAnimal($Lion1). "<br>";
echo $Enclos1->ajouterAnimal($Perroquet1). "<br>";
echo $Enclos1->ajouterAnimal($Perroquet2). "<br>";
echo $Enclos1->ajouterAnimal($Lion2). "<br>";

echo $Enclos1->visiteGuidee(). "<br>";

$Lion1->setMalade() . "<br>";
echo $Lion1->seSoigner() . "<br>";
echo $Perroquet1->seSoigner() . "<br>";
