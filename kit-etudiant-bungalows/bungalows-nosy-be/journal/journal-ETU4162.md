# Journal de bord individuel

**Nom et prénom :** JAOFERA REGINALDO JOHANE  
**Numéro étudiant :** ETU004162  
**Binôme :** RAKOTOZANANY Andriamanana Ny Aina Andy (ETU4028)

---

## 1. Journal de travail

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
| -- | ------------- | ------ | -------------- | -------------- | ------------------- | -------- |
| 1 | 18/12 11h44 | 1 | Validation des dates (R1) et route `POST /devis` | `5a74462` | 30 fév. 2027 : refus (date invalide) ; 10→10 fév. : refus (départ pas après l'arrivée) ; 10→12 déc. 2026 : refus (arrivée dans le passé) ; 10→13 fév. : accepté | Un refus sur les dates s'affiche seul (section 2.4) ; `2027-2-5` refusé comme date invalide |
| 2 | 18/12 12h04 | 1 | Contrôle de capacité (R3) | `12ca11f` | Ylang 2/1 : refus (3 places pour 2) ; Vanille 2/4 : accepté ; Vanille 2/5 : refus (5 places pour 4) | Arrondi supérieur des enfants fait avec `intdiv(enfants + 1, 2)`, sans virgule |
| 3 | 18/12 12h04 | 1 | Contrôles de durée et d'adulte (R4) | `5295b8f` | Vanille 0/1 : refus (au moins un adulte) ; 10 fév.→13 mars 2027 : refus (31 nuits) ; 10 fév.→12 mars 2027 : accepté (30 nuits) | Le départ n'est pas une nuit : 30 nuits pile sont acceptées ; durée, adulte et capacité s'affichent ensemble |
| 4 | 18/12 12h50 | 2 | Saisons de chaque nuit (R5) | `4b2be1e` | 17 dates dont toutes les bornes (14 et 15 juil., 15 et 16 sept., 30 nov., 1er et 14 déc., 15 déc., 5 et 6 janv.) : `verif-saisons.php` OK | La haute saison traverse le nouvel an : test sur `12-15` ou `01-05` |
| 5 | 18/12 13h19 | 2 | Prix d'une nuit avec majoration du week-end (R6) | `c2dc973` | Vanille : jeudi 4 fév. 180 000 ; vendredi 5 fév. 216 000 ; vendredi 16 juil. 324 000 ; sous-total 4→7 fév. 612 000 : `verif-tarif.php` OK | Arrondi avec `intdiv(valeur + 5000, 10000)`, une seule division à la fin |
| 6 | 18/12 13h35 | 2 | Contrôle du séjour minimal (R7) | `1e243b5` | 24→27 déc. 2027 : refus (5 nuits) ; 14→16 juil. 2027 : refus (3 nuits) ; 20→23 déc. 2027 : accepté | Test sur toutes les nuits ; la zone des 5 nuits (24 déc.→1er janv.) est plus étroite que la haute saison |
| 7 | 18/12 14h13 | 3 | Pénalité d'annulation (R13) | `93c739a` | Rakoto (net 456 000, versé 137 000) : 27 déc. 2026 → 0 / remb. 137 000 ; 3 janv. 2027 → 136 800 / remb. 200 ; 5 janv. 2027 → 319 200 / reste dû 182 200 : `verif-annulation.php` OK | Bornes 13, 6, 2, 1 et 0 jour vérifiées ; arrivée dépassée = 100 % |
| 8 | 18/12 HHhMM | 3 | Seuils d'annulation doublés en haute saison (R14) | `ab17606` | Vanille 10→15 août 2027 (net 1 458 000, versé 438 000) : 13 juil. 28 j → 0, remb. 438 000 ; 28 juil. 13 j → 1 020 600, reste dû 582 600 ; 6 août 4 j → 1 020 600 ; 7 août 3 j → 1 458 000, reste dû 1 020 000 | Seule la nuit d'arrivée compte : arrivée le 14 juillet = seuils normaux, arrivée le 15 juillet = seuils doublés |

---

## 2. Relectures croisées

À la fin de chaque niveau, le code du binôme est relu afin de vérifier son fonctionnement et de proposer des améliorations.

| Niveau | Hash du commit relu | Remarque faite au binôme | Suite donnée (hash) |
|:---:|:---:|---|:---:|
| 1 | — | — | — |
| 2 | — | — | — |
| 3 | — | — | — |

---

## 3. Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash du commit |
|:---:|:---:|:---:|
| 1 | `niveau-1` | `1e243b5` |
| 2 | `niveau-2` | `1e243b5` |
| 3 | `niveau-3` | `ab17606`|

