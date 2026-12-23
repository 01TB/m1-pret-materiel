# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003166 |
| **Nom et prénom** | RAMANANKIRAHINA Tsitohaina Berthin |
| **Date** | 23/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/01TB/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | |
| **Système et version de PHP** |  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☒ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☒ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

---

- La logique métier est condensée dans chaque fichier d'affichage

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

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Avant `rtrim`, `/equipements` donnait accès à la page et après, `/equipements/` y donne maintenant accès. `public/` est passé en racine du serveur plutôt que `seance-03/` puisque `public` le  projet est en `seance-03`.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : L'opérateur `...` dans `$action(...)` déroule le tableau pour que chaque élément du tableau devienne un argument de la fonction. Il faut distinguer 404 qui est une ressource introuvable et 405 qui est une erreur de méthode URL mais le chemin est correct. L'intérêt de convertir les paramètres en entier à cet endroit est de convertir le texte de l'URL en int une seul fois au lieu de le faire dans les actions.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : 2 fichiers PHP sont accessibles directement depuis le navigateur, soit le nombre de fichiers php dans /public. Chaque ancienne page contenait autrefois le head ainsi que l'insertion du footer et du header. A présent, chaque page contient que le contenu du main.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Lorsque les fichiers de configuration, les mots de passe et les bases de données sont dans le dossier public, ceux-ci sont accessibles et récupérable par n'importe quel visiteur et sont donc vulnérables. La configuration, les mots de passe et les bases de données doivent donc rester hors de ce dossier.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | Page d'accueil | Oui |
| `GET /equipements/` | Liste des équipement | Oui |
| `GET /equipements/3?q=x` | Détails de l'équipement ID 3 | Oui |
| `GET /equipements/999` | Erreur 404, Equipement introuvable | Oui |
| `GET /equipements/abc` | Erreur 404, Equipement introuvable | Oui |
| `POST /equipements` | Erreur 405 | Oui |
| `GET /prets/3/retour` | Erreur 405 | Oui |
| `POST /prets/3/retour` (prêt déjà rendu) | Erreur 302 vers la fiche, sans modification | Oui |
| `GET /index.php` | Erreur 404 | Oui |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : fichier pret.sqlite téléchargé
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :
- **Explication du risque** : Les données sensibles comme celles de la base de données peuvent être accessibles aux visiteurs
- **Règle d'architecture retenue** : mettre la configuration, les mots de passe et les bases de données hors de public

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 1
- **Essai seul avant le prompt (durée, résultat)** : complétion de helpers.php
- **Prompt envoyé** : 1.2 Isoler le chemin demandé
Dans `src/helpers.php`, complétez la fonction qui renvoie le chemin demandé sans paramètres ni barre finale (`/equipements/` doit donner `/equipements`, et `/` doit rester `/`) :

```php
<?php
function chemin_courant(): string
{
    $chemin = ___($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : ___($chemin, '/');
}
```

1.3 Configuration et connexion
Dans `src/config.php`, déclarez les constantes `RACINE`, `DB_FILE` et `NOM_APPLICATION`. Déplacez la connexion PDO de `inc/db.php` vers `src/db.php` et faites en sorte que la connexion ne soit ouverte qu'une seule fois par requête, quel que soit le nombre d'appels à `connecter()`.
Questions pour le journal : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?
- **Réponse retenue (résumé)** : fontion `chemin_courant` et `config.php`
- **Réponse rejetée ou modifiée, avec la raison** : `config.php` puisque les information dedans ne sont pas en accord avec le sujet
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Un point d'entrer unique est l'endroit où toutes les requêtes passent. Le problème de la séance 2 qu'il résoud est une répititivité du code, maintenant, possibilité de refactorisation en templates des anciennes pages.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> `public/` est le seul dossier exposé par le serveur pour protéger les informations sensibles comme la bdd, la configuration, etc...

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> `$_SERVER['REQUEST_URI']` renvoie ce qui a été demandé au serveur, en l'occurence l'URI. On isole le chemin en parsant l'URL et en fait rtrim

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> Erreur 404 correspond à une ressource introuvable quant à 405, c'est une erreur de méthode.

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> `ob_start()` et `ob_get_clean()` servent à reccueillir le HTML produit par le $gabarit.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> Lorsque l'on change le nom de table, on doit tout changer dans les fichiers. Segmentation des logiques métiers nécessaire

---

## 9. Bilan

- **Une notion maintenant claire** : point d'entrée unique
- **Une notion encore floue** : 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 55%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Changement de nom de table
  2. 
  3.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☒ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☒ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☒ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
