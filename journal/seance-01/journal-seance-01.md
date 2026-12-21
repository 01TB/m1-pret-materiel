# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003166 |
| **Nom et prénom** | RAMANANKIRAHINA Tsitohaina Berthin |
| **Date** | 21/12/2026 |
| **Durée réelle** | 2h20 |
| **Dépôt public** | https://github.com/01TB/renforcement-ETU003166 |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 18:41 | 1 | Squelette `liste.html` complété (8 trous), 3 équipements saisis, validateur W3C passé  | 4 erreur au validateur : `<link>` element is not permitted as content under `<header>` et `<content>` n'est pas une balise valide | `<link>` remplacer par `<nav>` et `<content>` remplacer par `<main>` |
| | 2 | | | |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` indique au navigateur mobile d'utiliser la largeur réelle de l'écran.Sans cette balise, le téléphone affiche la page comme sur un ordinateur, puis la réduit : tout devient minuscule. On sépare  `thead` et `tbody` afin de différencier le titre du tableau et son contenu.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id` sert au référence du style css quant à `name`, il sert au référencement de la donnée à transmettre par le formulaire. `name` servira à PHP

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse :

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 3
- **Essai seul avant le prompt** (durée, résultat) : 5mn. J'avais mis la couleur de cellule en vert pourtant elle ne s'affiche pas dans le tableau mais reste sans couleur.
- **Prompt envoyé** : Avec bootstrap 5.3, pourquoi est-ce que la cellule de tableau n'est pas coloré en pastille verte dans : <td class="theme-success">Disponible</td> ? Explique le moi sans donner le code.
- **Réponse retenue** (résumé) : Je me suis trompé de version de documentation de Bootstrap, en effet, j'utilisais la version bootstrap 5.3 alors que je lisais la documentation bootstrap 6
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :
- **Apprentissage** (une phrase, avec vos mots) : Vérifier la version de la documentation et de la tehnologie utilisée avant tout recoupage.

### Échange n° 2

- **Partie / niveau** : partie 6, niveau 3
- **Essai seul avant le prompt** : Test des thèmes dark avec Bootstrap 
- **Prompt envoyé** : Je souhaite que tu me guides et m'explique au fur et à mesure comment Activer data-bs-theme="dark" avec un bouton de bascule en JavaScript (une dizaine de lignes) sur ce code html sous bootstrap 5.3
- **Réponse retenue** : le mode sombre repose sur l’attribut data-bs-theme="dark" (par défaut light). Dans votre <header>, ajoutez un bouton avec un id clair (par exemple themeToggle) à côté de mes liens. 
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : par défaut, la valeur de l'attribut `data-bs-theme` est light dans la balise `<html>`, la changer en dark permet de tout changer automatiquement en thème sombre

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Couleur n'apparaissant pas | Erreur de version de bootstrap utilisé | Usage de la documentation bootstrap 5.3 au lieu de bootstrap 6 | Vérifier la version de la documentation |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : S'informer avec l'IA sur la démarche à suivre et pourquoi 
- **Résultat** (captures dans `journal/seance-01/captures/`) : `dark-details.png`
- **Limites constatées** :

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> `<header>` -> pour l'en-tête, `<main>` -> pour la section coeur de la page, `<footer>` -> pour le bas de page, `<table>` -> pour la construction d'un tableau.

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Afin d'associer le texte label à son input dédié.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

>  A 500px, l'élément de `col-md-6` rempli toute la page alors qu'à 900px celui-ci rempli à moitié, étant donné que 900px est supérieur à 768 px, le seuil de md.

**4. Différence entre `container` et `container-fluid`**

> `container` garde 100% de la largeur de l'écran avant le premier palier (xs) puis prends la largeur max de chaque palier au fur et à mesure. `container-fluid` garde toujours 100%

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> C'est le dernier fichier chargé qui est en priorité, par conséquent, cela dépend de l'ordre dans le code html.

**6. Intérêt et coût d'un framework CSS**

> Un framework CSS dépend de la connexion internet, elle doit soit être en local ou être constamment connecté.

---

## 7. Bilan

- **Une notion maintenant claire** : l'attribut `data-bs-theme` permettant le thème sombre
- **Une notion encore floue** : le responsive
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : <a class="sm:flex-fill sm:text-center nav-link active" href="index.html">Accueil</a>
- **Part du travail assistée par l'IA** (estimation en %) : 20
- **Question à poser en début de séance 2** : Comment rendre une page plus responsive

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☒ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
