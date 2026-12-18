# Journal de bord individuel (exemple rempli)

**Nom et prénom :** JAOFERA REGINALDO JOHANE
**Numéro étudiant :** ETU004162
**Binôme avec :** RAKOTOZANANY Andriamanana Ny Aina Andy (ETU4028)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 |18 decembre 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 |18 decembre 11h 44  |R1 | validation.php et DevisController| `5a74462` || |
| 2 |18 decembre 11h 52|R3 | method capacite() , appel dans controler()| `12ca11f` | curl -s -X POST localhost:8000/devis -d "id_bungalow=2&arrivee=2027-02-10&depart=2027-02-13&adultes=2&enfants=5&jour=2026-12-18" | grep -o '<li>.*</li>' 5 places nécessaires pour un bungalow de 4 places| |
| 3 |18 decembre 12h04 |R4|fonction adulte et duree |`5295b8f`|curl -s -X POST localhost:8000/devis -d "id_bungalow=2&arrivee=2027-02-10&depart=2027-03-13&adultes=2&enfants=0&jour=2026-12-18" | grep -o '<li>.*</li>'
curl -s -X POST localhost:8000/devis -d "id_bungalow=2&arrivee=2027-02-10&depart=2027-02-13&adultes=0&enfants=1&jour=2026-12-18" | grep -o '<li>.*</li>'
<li>Le séjour dure 31 nuits : 30 nuits au plus.</li>
<li>Il faut au moins un adulte.</li>| |
| 5 |18 decembre 12h50|R5|src/Saisons.php et verif-saisons.php| `4b2be1e`|php -r "require 'vendor/autoload.php'; echo Bungalows\Saisons::coefficient('2027-07-15'), PHP_EOL;""150| |
| 6 |18 Decembre 13h19| R6|src/tarif.php et verif-tarif.php|`c2dc973`| php verif-tarif.php  OK : 9 cas Sous-total : 612000 (attendu 612000)| |
| 7 |18 decembre 13h35 |R7| src/validation: function nuitsMinimum et sejourMinimal|``|curl -s -X POST localhost:8000/devis -d "id_bungalow=2&arrivee=2027-12-24&depart=2027-12-27&adultes=2&enfants=0&jour=2026-12-18" | grep -o '<li>.*</li>'
<li>Séjour minimal : 5 nuits sur cette période (3 demandées).</li> et curl -s -X POST localhost:8000/devis -d "id_bungalow=2&arrivee=2027-12-20&depart=2027-12-23&adultes=2&enfants=0&jour=2026-12-18" | grep -o '<li>.*</li>\|Demande acceptable'
Demande acceptable | |
| 8 | | | | | | |
## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | | | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |
