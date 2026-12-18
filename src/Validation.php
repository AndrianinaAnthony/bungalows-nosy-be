<?php
declare(strict_types=1);

namespace Bungalows;

/** Contrôles de validité d'une demande de séjour (R1, R3, R4). */
final class Validation
{
    /**
     * Retourne la liste des erreurs de la demande.
     * @param array{id_bungalow:int, arrivee:string, depart:string, adultes:int, enfants:int} $d
     * @param array{id:int, nom:string, capacite:int, prix_base:int} $bungalow
     * @return string[]
     */
    public static function erreurs(array $d, array $bungalow, string $jour): array
    {
        $erreurs = [];

        // R1 : dates réelles au format AAAA-MM-JJ
        $arrivee = Dates::lire($d['arrivee']);
        $depart  = Dates::lire($d['depart']);

        if ($arrivee === null) {
            $erreurs[] = "La date d'arrivee n'est pas une date valide (format AAAA-MM-JJ)";
        }
        if ($depart === null) {
            $erreurs[] = "La date de depart n'est pas une date valide (format AAAA-MM-JJ)";
        }

        // Si une date est invalide, on s'arrête là (seul ce refus s'affiche)
        if ($erreurs !== []) {
            return $erreurs;
        }

        // R1 : arrivée pas dans le passé (arriver le jour même est permis)
        if ($d['arrivee'] < $jour) {
            $erreurs[] = "La date d'arrivee est dans le passe.";
        }

        // R1 : départ strictement après l'arrivée
        if ($d['depart'] <= $d['arrivee']) {
            $erreurs[] = "La date de depart doit être strictement après la date d'arrivee";
        }

        // R4 : au moins un adulte
        if ($d['adultes'] < 1) {
            $erreurs[] = "Il faut au moins un adulte";
        }

        // R4 : 30 nuits au plus
        if ($d['depart'] > $d['arrivee']) {
            $nuits = Dates::ecartJours($d['arrivee'], $d['depart']);
            if ($nuits > 30) {
                $erreurs[] = "Un sejour dure 30 nuits au plus (demande : $nuits)";
            }
        }

        // R3 : capacité (adultes + enfants/2 arrondi à l'entier supérieur)
        $places = $d['adultes'] + (int) ceil($d['enfants'] / 2);
        if ($places > $bungalow['capacite']) {
            $erreurs[] = "Capacite dépassee : $places places demandees pour {$bungalow['capacite']}";
        }

        // R7 : sjour minimal
        if ($erreurs === []) {
            $nuits = Dates::nuits($d['arrivee'], $d['depart']);
            $min = Tarification::sejourMinimal($nuits);
            if (count($nuits) < $min) {
                $erreurs[] = "Séjour minimal : $min nuits.";
            }
        }


        return $erreurs;

        
    }

    
}