<?php


require_once 'model/passager.php';
require_once 'model/train.php';
require_once 'services/gare.php';

$train1 = new Train(1, "le cul d'une poule", "15h30", "A");
$train2 = new Train(2, "Paris", "10h20", "B");
$train3 = new Train(3, "Toulouse", "18h49", "C");



Train::ajouterTrain($train1);
Train::ajouterTrain($train2);
Train::ajouterTrain($train3);

// Train::afficherTrain();

$passager1 = new Passager("DAMIEN", "B32549", 1);
$passager2 = new Passager("Jordan", "B9595", 2);
$passager3 = new Passager("Valentin", "B5995", 2);


Passager::ajouterPassager($passager1);
Passager::ajouterPassager($passager2);
Passager::ajouterPassager($passager3);

// Passager::afficherPassager();


Gare::infos();
