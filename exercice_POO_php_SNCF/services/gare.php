<?php


// **Gare :**
//    - Méthodes statiques :
//      - Afficher les informations sur les plates-formes de départ avec les trains correspondants.

// >> INFORMATIONS DE LA GARE : 
// === Train n°1 | Destination : Barcelone | Départ : 12h00 | Plateforme : A ===
//  - Passager : Pedri
//  - Passager : Gavi
// === Train n°2 | Destination : Madrid | Départ : 10h00 | Plateforme : B ===
//  - Passager : Rodrigo
// === Train n°3 | Destination : Paris | Départ : 14h30 | Plateforme : C ===
//  Aucun passager assigné.



require_once 'model/passager.php';
require_once 'model/train.php';

class Gare
{



    public static function infos()
    {


        foreach (Train::tableauTrain() as $train) {

            echo "\nTrain numero $train->idTrain | Destination : $train->destination | départ : $train->heureDepart | Plateforme $train->quai ===\n";

            $passagers = false;

            foreach (Passager::tableauPassager() as $passager) {

                if ($passager->assignationTrain === $train->idTrain) {
                    echo "Passager : $passager->nom\n";
                    $passagers = true;
                }
            }
            if ($passagers === false) {
                echo "Aucun passager assigné\n";
            }
        }
    }
}
