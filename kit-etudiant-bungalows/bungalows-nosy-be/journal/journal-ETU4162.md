# Journal de bord individuel

**Nom et prénom :** JAOFERA REGINALDO JOHANE  
**Numéro étudiant :** ETU004162  
**Binôme :** RAKOTOZANANY Andriamanana Ny Aina Andy (ETU4028)

---

## 1. Journal de travail

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|:---:|:---:|:---:|---|:---:|---|---|
| 0 | 18 décembre, 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille : 2/5 places, refus de la demande. | Oubli de l'arrondi supérieur, corrigé. |
| 1 | 18 décembre, 11h44 | R1 | Création de `validation.php` et `DevisController` | `5a74462` | — | — |
| 2 | 18 décembre, 11h52 | R3 | Implémentation de la méthode `capacite()` et appel dans `controler()` | `12ca11f` | `curl -s -X POST localhost:8000/devis -d "id_bungalow=2&arrivee=2027-02-10&depart=2027-02-13&adultes=2&enfants=5&jour=2026-12-18" \| grep -o '<li>.*</li>'` | 5 places nécessaires pour un bungalow de 4 places. |
| 3 | 18 décembre, 12h04 | R4 | Implémentation des fonctions de vérification du nombre d'adultes et de la durée du séjour | `5295b8f` | Vérification d'un séjour de 31 nuits et d'une réservation sans adulte. | Résultats : séjour limité à 30 nuits et présence d'au moins un adulte obligatoire. |
| 5 | 18 décembre, 12h50 | R5 | Création de `src/Saisons.php` et `verif-saisons.php` | `4b2be1e` | `php -r "require 'vendor/autoload.php'; echo Bungalows\Saisons::coefficient('2027-07-15'), PHP_EOL;"` | Résultat attendu : `1.50`. |
| 6 | 18 décembre, 13h19 | R6 | Création de `src/tarif.php` et `verif-tarif.php` | `c2dc973` | `php verif-tarif.php` | OK : 9 cas vérifiés. Sous-total : 612000 (attendu : 612000). |
| 7 | 18 décembre, 13h35 | R7 | Ajout des fonctions `nuitsMinimum()` et `sejourMinimal()` dans `src/validation.php` | `1e243b5` | Vérification d'un séjour de 3 nuits pendant une période exigeant 5 nuits minimum, puis d'un séjour acceptable. | Résultats : séjour minimal de 5 nuits et deuxième demande acceptée. |
| 8 | 18 Decembre 14h13 |R13 |ajout dans src/annualation.php et verif-annulaion |``| | |
| 9| | | | | | |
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
| 3 | `niveau-3` | |

