# Notes du binôme

**Binôme :** JAOFERA REGINALDO JOHANE(A) et RAKOTOZANANY Andriamanana Ny Aina Andy(B)
**Groupe / classe : P18 INFO**

## Répartition du travail

| Niveau | JOHANE | Andy |
|---|---|---|
| 1 | R1,R3,R4 | R2 | 
| 2 | R5,R6,R7 | R8 à R12 |
| 3 | R13,R14 | R15 |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).
1. Validation : les fonction pour la logique du metier comme  pour gerer la capaciter  ou voir qu'il y a un adulte minimum dans 1 reservation
2. Saisons: donne a saison d'une nuit et sert a gerer les coefficient de saison 
3. Tarif: gere  les detail par nuit  , le prix de nuit avec saison
4. Annulation : calcul les penaliter d'une annulation ,le remboursement.
5. Acompte: calcul de l'acompte à payer pour une réservation
6. Controller: contient les fonctions à exécuter pour chaque route
7. Disponibilite: détermine la disponibilité d'un bungalow (chevauchements)
8. Remise: calcule les remises à appliquer
9. Reservation: crée une réservation
10. Taxe: calcule le montant de la taxe de séjour pour une réservation

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Date d'arrivée dans le passé | Refuser | Test formulaire |
| 2 | R1 | Date inexistante | Refuser | Test curl |
| 3 | R4 | Séjours >= 31 nuits | Refuser | Test formulaire |
| 4 | R4 | Aucun adulte | Refuser | Test formulaire |
| 5 | R3 | Capacité dépassée | Refuser | Test formulaire |
| 6 | R2 | Dates qui se chevauchent | Refuser la 2eme réservation | Test formulaire |
| 7 | R2 | Arrivée le jour de départ | Accepter | Test formulaire |

## Table de décision de l'annulation

| Jours avant l'arrivée | Arrivée hors haute saison (R13) | Arrivée en haute saison (R14) |
|---|---:|---:|
| 14 jours ou plus / 28 jours ou plus | 0 % | 0 % |
| 7 à 13 jours / 14 à 27 jours | 30 % | 30 % |
| 2 à 6 jours / 4 à 13 jours | 70 % | 70 % |
| 0 à 1 jour, ou arrivée dépassée / 0 à 3 jours, ou arrivée dépassée | 100 % | 100 % |

## Réponses aux questions

1. Condition unique : `arrivee < autre.depart AND depart > autre.arrivee`.
2. Un client peut partir le matin et un autre arrive l'après-midi.
3. « non cumulable » : 2 remises sont applicables mais on ne peut en choisir qu'un. « non applicable » : on ne remise pas car une condition n'est pas remplie (haute saison)
4. La taxe ne compte que sur les 7 premières nuits pas sur les 14 nuits.
5. R14 ne regarde que la nuit d'arrivée.
6. `DELETE` perd l'historique : (1) la pénalité/remboursement/date d'annulation, (2) la réservation elle-même (donc le séjour annulé ne compte plus pour R9, et la gérante n'a plus de trace comptable).
7. Séquence : client A vérifie (libre) → client B vérifie (libre) > A insère > B insère > double réservation. BEGIN IMMEDIATE prend le verrou d'écriture dès le début : B attend (ou échoue) avant de vérifier, donc ne voit jamais « libre » tant que A n'a pas commité.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
