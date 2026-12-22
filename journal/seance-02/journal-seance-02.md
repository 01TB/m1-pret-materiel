# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003166 |
| **Nom et prénom** | RAMANANKIRAHINA Tsitohaina Berthin |
| **Date** | 22/12/2026 |
| **Durée réelle** | 3h |
| **Dépôt public** | https://github.com/01TB/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
| **Système et version de PHP** | Windows 11 et PHP 8.2.12 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☒ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 09:45 | 1 | Initialisation de la Base de données | Chemin vers les fichiers mal rédigé | |
| | 2 | | | |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |
| | 7 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : `php init.php` lancé une première fois crée initialement la base et une seconde fois elle écrase la précédente. `PDO::ERRMODE_EXCEPTION` remonte les excpetions lors des requêtes SQL. Le fichier `.sqlite` n'est pas versionné puisque le fichier `pret.sqlite` est écrasé à chaque création de base.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : `<?= ... ?>` permet d'afficher directement une valeur alors que  `<?php echo ... ?>` serait nécessairement plus long. `(int)` doit être devant `$eq['id']` puisqu'il doit encore être parsé en integer. 

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : L'équipement qui était disponible ne l'est plus. Le résultat serait le même sans redirection.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 122 lignes étaient identiques entre vos pages avant la factorisation. `include` affiche un avertissement si le fichier n'est pas trouvé et `require` affiche quant à lui une erreur.  Le partage de variables entre fichiers entraîne le fait qu'une varaible du fichier includé peut être modifié par le fichier récent.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Une requête préparée ne suffit pas à elle seule à protéger l'application. L'échappement HTML et la requête préparée ne sont pas interchangeables, l'échappement HTML doit être avant la requête préparée.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | | |
| E-mail invalide | | |
| Retour antérieur à la sortie | | |
| Prêt valide : prêt enregistré, état de l'équipement modifié | | |
| Actualisation (F5) après enregistrement | | |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | | |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : $sql = "SELECT * FROM livres WHERE titre LIKE '%$q%'";
- **Recherche normale** (valeur saisie et résultat) : "Vidé" donne "Vidéoprojecteur"
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : donne toutes les lignes de la table équipements puisque `' OR '1'='1` donne `SELECT * FROM equipements WHERE designation LIKE '' OR '1'='1'` et comme `LIKE ''` et `'1'='1'` sont toujours vrais, cela donne accès à toutes les lgines de la table
- **Correction appliquée** (copiez la ligne de code) $stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY designation');
- **Résultat après correction** : Toutes les lignes de la table ne sont pas affichées après une injection SQL

### Expérience B : faille XSS

- **Ligne de code sans échappement** : <td><?= $emprunt['emprunteur'] ?></td>
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : affichage d'un pop up 
- **Explication** : L'affichage du pop up se fait après l'insertion de `<script>alert('XSS')</script>` en base de donnée, le nom de l'emprunteur `<script>alert('XSS')</script>` n'est pas affichée dans la liste des emprunteurs puisque `<script>alert('XSS')</script>` est un <script></script> n'est pas affiché comme du texte
- **Correction appliquée et résultat** : Mettre l'échappement

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3 (formulaire de prêt), niveau 2
- **Essai seul avant le prompt** (durée, résultat) : Créa
- **Prompt envoyé** : « Je souhaite que tu me guides dans la complétion de la Partie 3 » et la section « Échange n° 1 » du journal (joints : sujet du TP, journal, `formulaire.php`, `db.php`, arborescence du projet)
- **Réponse retenue** (résumé) : l'IA n'a pas généré la page, interdit au niveau 2. Elle a relu `formulaire.php` et `db.php`, puis expliqué les étapes et les fonctions PHP utiles.
- **Réponse rejetée ou modifiée**, avec la raison : Usage de prêt de livres plutôt que d'équipement
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : Vérification des tables utilisées
- **Apprentissage** (une phrase, avec vos mots) : Transaction en php PDO

### Échange n° 2
 
- **Partie / niveau** : Partie 4, niveau 2
- **Essai seul avant le prompt** : Création de la page détails à la main mais chronophage
- **Prompt envoyé** : « A présent, complète la Partie 4 », puis envoi de mes versions de `detail.php`
- **Réponse retenue** : pas de page générée. Exemples (code 404, lecture des prêts) et relecture de mon code.
- **Réponse rejetée ou modifiée** : 
- **Vérification effectuée** : tables utilisée
- **Apprentissage** : Usage du code 404
 
### Échange n° 3
 
- **Partie / niveau** : Partie 5, niveau 2
- **Essai seul avant le prompt** : Création du footer dynamiquement
- **Prompt envoyé** : « voici la partie que je souhaite rendre dynamique selon la page, comment le faire » (navigation)
- **Réponse retenue** : variables `$titre` et `$page` définies avant `require` de `header.php`, classe `active` conditionnelle.
- **Réponse rejetée ou modifiée** : 
- **Vérification effectuée** : 
- **Apprentissage** : Current nav dynamique
 
### Échange n° 4
 
- **Partie / niveau** : Partie 7, défi A, niveau 3
- **Essai seul avant le prompt** : Création du bouton de retour et initialisation de la page de traitement
- **Prompt envoyé** : « Je continue avec la partie 7 » (joints : `detail.php`, `retour.php`)
- **Réponse retenue** : brouillon corrigé de `retour.php` **généré par l'IA** (POST seul, date en PHP, requêtes préparées, transaction) et formulaire du bouton de retour pour `detail.php`.
- **Réponse rejetée ou modifiée** : 
- **Vérification effectuée** : Validation des données et gestions des erreurs
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : Création du bouton de retour et la page de traitement avant de revenir dans detail
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** : 

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET permet d'apercevoir les données passées entre les pages dans l'URL alors que POST non. Dans l'application, les données passées entre les liens sont envoyés en GET alors que les données sensibles comme l'emprunt en POST.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Une requête préparée empêche l'insertion frauduleuse de requêtes SQL permettant d'accéder aux données confidentielles d'une table contrairement à la concaténation.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> Avec `htmlspecialchars`, on échappe un texte avant affichage afin d'éviter les script dangereux. 

**4. Pourquoi rediriger après un POST réussi ?**

> On redirige après un POST réussi pour pouvoir revenir sur la page initiale.

**5. Différence entre `include` et `require`**

> `include` affiche un avertissement si le fichier n'existe pas alors que `require` affiche une erreur et interrompt le script.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Réutilisation de plusieurs composantes non possible et le débogage est rendu plus difficile.

---

## 9. Bilan

- **Une notion maintenant claire** : Traitement et vérifications des données avant insertion ou recherche
- **Une notion encore floue** : Les différentes failles de sécurité
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 40
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Oublie de la transaction
  2. Préparer des requêtes avec PDO
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
