# Notes du binôme

**Binôme :** RAMANANDRAISOA Andrianina Anthony
**Groupe / classe :** B

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | ETU004108| |
| 2 | ETU004108| |
| 3 | ETU004108| |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. Deux sejours se chevauchent si et seulement si arrivee1 < depart2 et arrivee2 < depart1, les inegalites sont strictes : une arrivee le jour d'un depart ne partage aucune nuit, donc ne chevauche pas. En SQL : WHERE arrivee < :depart AND depart > :arrivee


2. Une arrivee le jour d'un depart doit etre acceptee parce que le jour du depart n'est pas une nuit occupee, exemple reel : un client quitte le bungalow le 14 janvier au matin (depart le 14), et un autre client arrive le 14 janvier a midi, le bungalow est libre la nuit du 14 : les deux sejours ne partagent aucune nuit, donc ils ne se chevauchent pas, refuser cette arrivee ferait perdre une nuit de location a chaque rotation entre deux clients

3. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
