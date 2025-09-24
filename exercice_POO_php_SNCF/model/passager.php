<?php

// **Passager :**
//    - Propriétés :
//      - Nom du passager
//      - Numéro de billet
//      - Train auquel le passager est assigné
//    - Méthodes statiques :
//      - Ajouter un passager à un train
//      - Afficher tous les passagers avec leur train et numéro de billet

class Passager
{

    public $nom;
    public $numBillet;
    public $assignationTrain;

    private static $tableauPassager = [];

    public static function tableauPassager()
    {
        return self::$tableauPassager;
    }

    function __construct(string $nom, string $numBillet, int $assignationTrain)
    {

        $this->nom = $nom;
        $this->numBillet = $numBillet;
        $this->assignationTrain = $assignationTrain;
    }

    public static function ajouterPassager(Passager $passager)
    {

        self::$tableauPassager[] = $passager;
    }

    public static function afficherPassager()
    {

        foreach (self::$tableauPassager as $passager) {


            echo "\nMonsieur {$passager->nom}\nBillet numero {$passager->numBillet}\nTrain numero {$passager->assignationTrain}\n";
            echo "\n==================================\n";
        }
    }
}
