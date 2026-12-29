# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU003166 |
| **Nom et prénom** | RAMANANKIRAHINA Tsitohaina Berthin |
| **Date** | 29/12/2026 |
| **Durée réelle** | 3h12 |
| **Dépôt public** | https://github.com/01TB/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-04.md` |
| **Dernier commit** | |
| **Système et version de PHP** |  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☒ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☒ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☒ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☒ | ☐ |
| Comparer code maison et framework | ☐ | ☒ | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.
Les modèles, les vues et les controllers.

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

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : `composer.lock` contient les bibliothèques de dépendances utilisées dans l'app, on le versionne puisqu'elle indique les outils nécessaires au développemnt de l'app. `composer install` fait une installation de dépendance et `composer update` fait une mise à jour de dépendance.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : Mon code crée le contrôleur. Si une méthode de contrôleur déclare un paramètre `int $id` ce paramètre restera en string puisque Flight MVC ne parse pas automatiquement : Argument #1 ($id) must be of type int, string given

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse :Le micro-framework s'occuper déjà de la récupération des paramètre GET et POST, de la redirection ainsi que du rendering de page. Il ne crée malheureusement pas de controller automatiquement avec de l'injection de dépendance.

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse :

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | Page d'accueil | OUI |
| `GET /equipements/2` | Détails d'équipement | OUI |
| `GET /equipements/abc` | Erreur 404 | OUI |
| `GET /equipements/999` | Erreur 404 | OUI |
| `POST /prets/nouveau` avec des données invalides | Erreur 404 | OUI |
| `POST /prets/nouveau` avec des données valides (code de redirection) | Nouveau prêt | OUI |
| `GET /prets/3/retour` (route déclarée en POST seulement) | Retour de pret | OUI |
| `php tests/modeles.php` | | |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : $regex = preg_replace_callback(
            '#@([\w]+)(:([^/\(\)]*))?#',
            static function ($matches) use (&$ids) {
                $ids[$matches[1]] = null;
                if (isset($matches[3])) {
                    return '(?P<' . $matches[1] . '>' . $matches[3] . ')';
                }

                return '(?P<' . $matches[1] . '>[^/\?]+)';
            },
            $regex
        );
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : if (!preg_match('#^' . $regex . '(?:\?[\s\S]*)?$#' . (($caseSensitive) ? '' : 'i'), $url, $matches)) {
            return false;
        }

        foreach (array_keys($ids) as $k) {
            $this->params[$k] = (\array_key_exists($k, $matches)) ? urldecode($matches[$k]) : null;
        }
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1
 
- **Partie / niveau** : 2.3 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : Guide moi dans la mise en place de ce tp, j'en suis à 2.3 Lire la requête
- **Réponse retenue (résumé)** : Explication de `Flight::request()`, de `??` et de `trim()`. Pièges signalés : `use Flight;` dans un namespace et héritage de `Controller`.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :
 
### Échange n° 2
 
- **Partie / niveau** : 2.3 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : Récupération par GET selon flight
- **Prompt envoyé** : Je peux pas faire : `$q = Flight::request()->$_GET['q'] ?? '';` ?
- **Réponse retenue (résumé)** : Non : syntaxe incorrecte et lecture directe de `$_GET` interdite. Choisir entre les propriétés `query` et `data`.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Le contrôleur envoyé ensuite utilise `query->q`.
- **Apprentissage (une phrase, avec vos mots)** :
  
### Échange n° 3
 
- **Partie / niveau** : 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : Est-ce que ceci est correct dans helpers (fichier joint)
- **Réponse retenue (résumé)** : Le 3e argument de `render()` dans `erreur()` doit être `'contenu'`. `chemin_courant()` doit passer par `Flight::request()->url`.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Les deux corrections figurent dans le fichier renvoyé.
- **Apprentissage (une phrase, avec vos mots)** :
 
### Échange n° 4
 
- **Partie / niveau** : 2 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : J'ai cette erreur lorsque je souhaite accéder aux détails d'un équipement [...] à cause de mon routage ?
- **Réponse retenue (résumé)** : Le routage est correct. Flight transmet une chaîne et `Dispatcher.php` est en `strict_types` : recevoir `string $id` puis convertir.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :
 
### Échange n° 5
 
- **Partie / niveau** : 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : Pourquoi lorsque je vais sur GET equipements/900 j'ai cette erreur [...] Undefined variable $code
- **Réponse retenue (résumé)** : `trouver()` renvoie bien `false` ; la vue `erreur.php` attend `$code`, à passer à `render()`.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :
 
### Échange n° 6
 
- **Partie / niveau** : 5 (journal)
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : Complète le journal IA (fichier joint)
- **Réponse retenue (résumé)** : Retranscription des échanges dans la section 5 ; champs personnels laissés à compléter.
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

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-05/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> Injection de dépendance

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> Afin de ne pas surchager le code source par `vendor` et d'installer les dépendances par `composer.lock`

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> Flight associe une route à une méthode de controleur en associé la méthode de controlleur et le controlleur à la route

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> 

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> Injection de dépendance par annotation

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> Le micro-framework dispose d'outil de routage et d'accès aux paramètres internes.

---

## 9. Bilan

- **Une notion maintenant claire** : Flight MVC
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 60%
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1.
  2.
  3.
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☒ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☒ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☒ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☒ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-05/` du dépôt public
- [ ] Captures dans `journal/seance-05/captures/`
- [ ] Sources placées dans `seance-05/`, commits poussés
- [ ] Tag `seance-05` créé et poussé
