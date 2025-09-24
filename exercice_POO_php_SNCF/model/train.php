<?php


// **Train :**
//    - Propriétés :
//      - Identifiant du train
//      - Destination
//      - Heure de départ
//    - Méthodes statiques :
//      - Ajouter un train
//      - Afficher tous les trains avec leur destination et heure de départ

class Train
{

    public $idTrain;
    public $destination;
    public $heureDepart;
    public $quai;

    private static $tableauTrain = [];

    public static function tableauTrain()
    {
        return self::$tableauTrain;
    }


    function __construct(int $idTrain, string $destination, string $heureDepart, string $quai)
    {

        $this->idTrain = $idTrain;
        $this->destination = $destination;
        $this->heureDepart = $heureDepart;
        $this->quai = $quai;
    }

    public static function ajouterTrain(Train $newtrain)
    {

        self::$tableauTrain[] = $newtrain;
    }


    public static function afficherTrain()
    {

        foreach (self::$tableauTrain as $train) {


            echo "\nTrain numero {$train->idTrain}\nDestination : {$train->destination}\nHeure de départ : {$train->heureDepart}\nQuai {$train->quai}\n";
            echo "\n==================================\n";
        }
    }
}
