# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU003166 |
| **Nom et prénom** | RAMANANKIRAHINA Tsitohaina Berthin |
| **Date** | 28/12/2026 |
| **Durée réelle** | 3h12 |
| **Dépôt public** | https://github.com/01TB/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | |
| **Système et version de PHP** |  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☒ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☐ | ☒ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☒ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

La séance 4 doit traiter la séparation de la logique métier des pages d'affichage.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 | | | |
| | 2 | | | |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : `static` signigie que l'appel de la fonction ou de la variable de la classe n'a pas besoin d'instance de cette classe mais directement en la référent par la classe. La connexion est conservée dans une propriété statique puisqu'elle est utilisée à plusieurs reprise. `self::` sert à référencer la classe en général pour une fonction/variable statique de cette classe en son sein et `$this->` sert à accéder à une variable ou fonction interne à l'instance de cette classe.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP appelle la fonction du chargeur Aau moment où le code a besoin d'une classe qui n'est pas encore chargée : comme pour Equipement::tous(). Si le nom du fichier ne correspond pas au nom de la classe alors rien n'est chargé et une erreur PHP est relevé.

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : La méthode `erreur()` du contrôleur de base est publique afin de généraliser l'affichage des erreurs pour chaque controller et ne pas faire d'erreur personnalisé pour chaque controller. En regroupant la validation dans le modèle, on associe de la cohésion et de la logique entre la logique business/métier et le modèle/entité concerné.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : Tout ce qui dépend de la requête HTTP ou du navigateur restent impossibles à tester ainsi puisque les modèles reçoivent leurs données en paramètres et donnent un restultat, ils sont donc testables.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : La règle des 14 jours n'a demandé de modifier qu'un seul fichier, Pret.php contenant la gestion métier. L'effort est bien minime comparé à la séance 2.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | | |
| `grep -rn "Database" app/Controllers app/Views` | | |
| `grep -rnE "echo|<html|<div" app/Models` | | |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | | |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | | |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : Pret.php
- **Même modification dans la séance 2 : fichiers concernés** : formulaire.php et liste.php
- **Conclusion sur la séparation des responsabilités** : Segmenter en différentes couches et règles métiers est nécessaires

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1
 
- **Partie / niveau** : Mise en place / niveau 1
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : « Je souhaite que tu me guides dans la mise en place de ce TP. Voici la structure actuelle de mon projet (tiré de seance 3) (+ énoncé) »
- **Réponse retenue (résumé)** : Commandes de mise en place, correspondance des fichiers séance 3 → 4, alerte sur la base dans `public/`, indices pour la partie 1
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :
 
### Échange n° 2
 
- **Partie / niveau** : 1 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : durée 18mn ; travail joint : `Database.php`, `Equipement.php`
- **Prompt envoyé** : « Voici Database.php et Equipement.php »
- **Réponse retenue (résumé)** : Espace de noms à remplir, clé `:recherche`, signature de `tous`, format de `decompte`, guillemets SQL, types de retour
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Corrections visibles dans la version suivante de `Equipement.php`
- **Apprentissage (une phrase, avec vos mots)** :
 
### Échange n° 3
 
- **Partie / niveau** : 1 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : durée 15mn ; travail joint : `Equipement.php`
- **Prompt envoyé** : « Et maintenant »
- **Réponse retenue (résumé)** : Seul `decompte` restait à corriger ; piste `PDO::FETCH_KEY_PAIR`
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :
 
### Échange n° 4
 
- **Partie / niveau** : 1 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : durée ; travail joint : `decompte()`
- **Prompt envoyé** : « (envoi de la méthode `decompte` réécrite) »
- **Réponse retenue (résumé)** : Méthode validée ; alias SQL et `FETCH_KEY_PAIR` proposés en option
- **Réponse rejetée ou modifiée, avec la raison** : `FETCH_KEY_PAIR` non retenu : boucle conservée ; alias `total` ajouté ensuite
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :
 
### Échange n° 5
 
- **Partie / niveau** : 2 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : travail joint : `config.php`, `index.php`, `autoload.php`
- **Prompt envoyé** : « Voici config/config.php, public/index.php et app/autoload.php [...] Comment faire alors »
- **Réponse retenue (résumé)** : Erreur normale (classes pas encore écrites) ; base à déplacer dans `data/` ; signatures de `Request` et ordre d'écriture
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : `config.php` pointe ensuite vers `data/`
- **Apprentissage (une phrase, avec vos mots)** :
 
### Échange n° 6
 
- **Partie / niveau** : 2 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : « Comment répondre à la question : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ? »
- **Réponse retenue (résumé)** : Explication du chargement à la demande et de l'erreur `Class not found` ; expérience proposée avec un `echo`
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :
 
### Échange n° 7
 
- **Partie / niveau** : 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : travail joint : `Request.php`, `router.php`
- **Prompt envoyé** : « Voici Request.php avec mon ancien router.php »
- **Réponse retenue (résumé)** : `Request` validé ; squelette de la classe `Router` et route d'accueil
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : Ajout de la règle métier dans Pret.php, la page dans View, le controller dans PretController.php et le routage dans config/routes.php
- **Résultat** (captures dans `journal/seance-04/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

>  Le modèle contient le typage des données et les règles métiers, le controlleur associe la requête, les données et l'affichage.

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> La Vue ne dépend ni du Modèle (SQL/PDO) ni du contrôle de flux métier et Le Modèle ne dépend ni du Contrôleur ni de la Vue.

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Le chargeur automatique permet de rechercher un fichier automatiquement selon la namespace et l'association d'une classe à un fichier permet d'avoi de la clarté sur la segmentation du code.

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> Afin de tester la logique métier.

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> La méthode `static` ne nécessite pas une instance de la classe comparé à une méthode d'instance. 

**6. Deux limites de ce MVC fait maison**

> Je n'en vois pas

---

## 9. Bilan

- **Une notion maintenant claire** : Le design pattern MVC
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 60%
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. 
  2.
  3.
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | ☒ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☐ | ☒ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☐ | ☒ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-04/` du dépôt public
- [ ] Captures dans `journal/seance-04/captures/`
- [ ] Sources placées dans `seance-04/`, commits poussés
- [ ] Tag `seance-04` créé et poussé
