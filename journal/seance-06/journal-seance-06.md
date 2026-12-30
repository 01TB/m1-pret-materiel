# Journal de la séance 6 : Docker

| | |
|---|---|
| **Numéro ETU** | ETU003166 |
| **Nom et prénom** | RAMANANKIRAHINA Tsitohaina Berthin |
| **Date** | 30/12/2026 |
| **Durée réelle** | 2h02 |
| **Dépôt public** | https://github.com/01TB/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** | |
| **Système et version de PHP** |  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☒ | ☐ | ☐ |
| Lire un `Dockerfile` | ☐ | ☐ | ☒ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☒ | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☒ | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☐ | ☒ | ☐ |

Notez le résultat de `docker --version` et de `docker run hello-world`, ou le message d'erreur exact en cas d'échec.

`docker --version` -> Docker version 27.5.1, build 9f9e405

`docker run hello-world` -> 
Hello from Docker!
This message shows that your installation appears to be working correctly.

To generate this message, Docker took the following steps:
 1. The Docker client contacted the Docker daemon.
 2. The Docker daemon pulled the "hello-world" image from the Docker Hub.
    (amd64)
 3. The Docker daemon created a new container from that image which runs the
    executable that produces the output you are currently reading.
 4. The Docker daemon streamed that output to the Docker client, which sent it
    to your terminal.

To try something more ambitious, you can run an Ubuntu container with:
 $ docker run -it ubuntu bash

Share images, automate workflows, and more with a free Docker ID:
 https://hub.docker.com/

For more examples and ideas, visit:
 https://docs.docker.com/get-started/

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

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

> Réponse : L'option `--rm` supprime automatiquement le conteneur dès qu'il s'arrête. L'option `-v` sert à monter un volume gérer par docker. La version de PHP du conteneur peut différer de celle de ma machine sans poser de problème puisque le conteneur éxécute le code dans son propre environnement différent de celui de ma machine.

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

> Réponse : On copier `composer.json` et `composer.lock` avant le reste du code afin d'installer les dépendances nécessaires sur le conteneur avant toute éxécution de code. A la deuxième construction sans modification, le conteneur est buildé. Apache sert  `public/` et pas la racine du projet afin de ne donner accès qu'aux fichiers autorisés ainsi qu'au point d'entrée unique index.php, tout cela afin de ne pas exposer le code source au navigateur.

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse : La configuration vient de l'environnement plutôt que du code pour que la configuration soit uniforme pour toutes les personnes installant l'app. `docker compose down` supprimer le conteneur et `docker compose down -v` les volumes en plus du conteneur ?

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Réponse : Docker stockeer le volume dans une machine virtuelle contenant la stucture de Docker. La persistence dans le fichier .sqlite pret.sqlite mérite un volume

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse : Si `COPY composer...` et `RUN composer install` venaient après `COPY . .` alors les dépendances seront incorrectes à chaque modification de code

---

## 3. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `docker compose up --build` : application accessible sur `http://localhost:8080` | | |
| Logs du premier démarrage : création de la base | | |
| Logs d'un second démarrage : pas de recréation | | |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? | | |
| `docker compose down -v` puis `docker compose up` : état de la base | | |
| Application lancée sans Docker (`php -S localhost:8000 -t public`) | | |
| `php tests/modeles.php` sur la machine hôte | | |

---

## 4. Expériences A et B (parties 4 et 5)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** :
- **Expérience B : durée de la 2e construction sans modification** :
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** :
- **Expérience B : taille de l'image et couche la plus lourde** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1
 
- **Partie / niveau** : 2.2 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : Dockerfile complété avant le prompt (durée : )
- **Prompt envoyé** : « Guide moi dans la mise en place de ce TP. Je suis actuellement à la partie 2.2. Est-ce que le Dockerfile que j'ai fait est correct » (+ énoncé, Dockerfile, arborescence)
- **Réponse retenue (résumé)** : Seul `EXPOSE 8000` était faux (Apache écoute sur le port 80 du conteneur). Risque signalé : fins de ligne CRLF de `entrypoint.sh`, à passer en LF. Créer `.dockerignore` avant de construire.
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : 
- **Apprentissage (une phrase, avec vos mots)** : 
 
### Échange n° 2
 
- **Partie / niveau** : 2.2 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** : « Donc pour le port : `EXPOSE 8000:80` ? »
- **Réponse retenue (résumé)** : Écrire `EXPOSE 80`. La correspondance machine:conteneur se choisit au lancement (`-p 8080:80` ou `ports:` dans Compose).
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : 
- **Apprentissage (une phrase, avec vos mots)** : 
 
### Échange n° 3
 
- **Partie / niveau** : 2.3 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : `.dockerignore` rédigé avant le prompt (durée : )
- **Prompt envoyé** : « Voila ce que j'ai mis dans .dockerignore » (+ contenu)
- **Réponse retenue (résumé)** : Les cinq éléments demandés sont présents. Retouche conseillée : `data/*.sqlite` (avec le point).
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : 
- **Apprentissage (une phrase, avec vos mots)** : 
 
### Échange n° 4
 
- **Partie / niveau** : 2.3 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : Image construite et lancée, erreur obtenue (durée : )
- **Prompt envoyé** : « Pourquoi la classe App\Core\Database n'est pas trouvée ? » (+ `init.php` et message d'erreur)
- **Réponse retenue (résumé)** : `init.php` ne chargeait pas l'autoloader : ajouter `require __DIR__ . '/vendor/autoload.php';`. Remplacer `'\schema.sql'` par `'/schema.sql'`, puis reconstruire l'image.
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : 
- **Apprentissage (une phrase, avec vos mots)** : 
 
### Échange n° 5
 
- **Partie / niveau** : 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** : « Je suis actuellement à la partie 3, quelles sont les étapes à suivre pour le faire ? »
- **Réponse retenue (résumé)** : Lire `DB_FILE` avec `getenv()` et une valeur par défaut, écrire le service `web` (build, ports, environment, volumes), déclarer le volume, puis tester avec et sans Docker.
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : 
- **Apprentissage (une phrase, avec vos mots)** : 
 
### Échange n° 6
 
- **Partie / niveau** : 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : `config/config.php` modifié avant le prompt (durée : )
- **Prompt envoyé** : « Voici le contenu initial de config.php [...] et voici ma modification » (+ code)
- **Réponse retenue (résumé)** : `getenv(...) ?: define(...)` ne définissait pas la constante quand la variable existait. Garder `defined('DB_FILE') ||` et utiliser `?:` pour choisir la valeur.
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : 
- **Apprentissage (une phrase, avec vos mots)** : 
 
### Échange n° 7
 
- **Partie / niveau** : 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : Nouvelle version écrite avant le prompt (durée : )
- **Prompt envoyé** : « Voici d'abord config.php » (+ code)
- **Réponse retenue (résumé)** : Ajouter `RACINE .` devant le chemin par défaut `'/data/pret.sqlite'`.
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : 
- **Apprentissage (une phrase, avec vos mots)** : 
 
### Échange n° 8
 
- **Partie / niveau** : 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : `docker-compose.yml` rédigé avant le prompt (durée : )
- **Prompt envoyé** : « Voici mon docker-compose.yml. Est-ce qu'il est en accord avec la structure du projet ? »
- **Réponse retenue (résumé)** : Trois erreurs : port 8000 au lieu de 8080, noms de volume différents (`stockage` / `donnees`), ligne en trop dans la déclaration du volume.
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : 
- **Apprentissage (une phrase, avec vos mots)** : 
 
### Échange n° 9
 
- **Partie / niveau** : 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : Fichier corrigé avant le prompt (durée : )
- **Prompt envoyé** : « Le docker-compose.yml devient alors » (+ fichier)
- **Réponse retenue (résumé)** : Remettre le port 8080 et déclarer le volume `donnees` (et non `services`) en bas du fichier.
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : 
- **Apprentissage (une phrase, avec vos mots)** : 
 
### Échange n° 10
 
- **Partie / niveau** : 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : Fichier corrigé avant le prompt (durée : )
- **Prompt envoyé** : « Donc ceci » (+ fichier)
- **Réponse retenue (résumé)** : Fichier validé : port `8080:80`, `DB_FILE` en chemin absolu, volume nommé `donnees`.
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : 
- **Apprentissage (une phrase, avec vos mots)** : 
 
### Échange n° 11
 
- **Partie / niveau** : 4 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** : « Je suis maintenant à la partie 4 »
- **Réponse retenue (résumé)** : Protocole de l'expérience A : avec volume, après `down -v`, sans volume ; puis `docker volume inspect`.
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : 
- **Apprentissage (une phrase, avec vos mots)** : 
 
### Échange n° 12
 
- **Partie / niveau** : 5 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** : « je suis à la partie 5 maintenant »
- **Réponse retenue (résumé)** : Protocole de l'expérience B : reconstruire sans modification, après une vue, après `composer.json` ; puis `docker history` et `docker images`.
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : 
- **Apprentissage (une phrase, avec vos mots)** : 
 
### Échange n° 13
 
- **Partie / niveau** : Journal IA
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** : « Complète le journal IA pour moi avec les solutions retenues » (+ journal)
- **Réponse retenue (résumé)** : Section 5 rédigée par l'IA à partir des échanges ; champs personnels laissés à compléter.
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
- **Résultat** (captures dans `journal/seance-06/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre une image et un conteneur**

> Une image peut être considéré comme le modèle/classe et le conteneur contient différentes instances de ces modèles/classes

**2. Rôle d'un volume et exemple de donnée à y placer**

> Un volume est l'espace de stockage attribué sur Docker, on y place souvent la base de données ou des données à persister.

**3. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

> L'ordre des instructions d'un `Dockerfile` influence la durée de construction parce que Docker construit les images étape par étape et applique un cache séquentiel.

**4. Pourquoi lire la configuration dans les variables d'environnement ?**

> Il faut lire la configuration dans les variables d'environnement afin de de rendre ces variables récupérables et utilisables par tous les utilisateur tirant et éxécutant le projet.

**5. À quoi sert un fichier `.dockerignore` ?**

> Un fichier `.dockerignore` sert à mettre les fichiers à ignorer par docker.

**6. Un avantage et une limite de Docker pour un projet d'étudiant**

> L'avantage de Docker est qu'il permet d'avoir une application fonctionnant sur toute plateforme ayant Docker. Une limite serait la lourde configuration et le CI/CD.

---

## 9. Bilan

- **Une notion maintenant claire** : Distinction d'usage de Dockerfile et docker-compose.yml
- **Une notion encore floue** : La configuration de ces 2 fichiers
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 50%
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)** :
  1. SQLite en 1 seule fichier, serverless
  2. SQLite n'a pas besoin d'administration
  3.
- **Question à poser en début de séance 7** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☒ | ☐ |
| Lire un `Dockerfile` | ☐ | ☒ | ☐ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☒ | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☒ | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `docker compose up --build` démarre l'application sur `http://localhost:8080`
- [ ] Données conservées après `docker compose down`, supprimées par `docker compose down -v`
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-06/` du dépôt public
- [ ] Captures dans `journal/seance-06/captures/`
- [ ] Sources placées dans `seance-06/`, commits poussés
- [ ] Tag `seance-06` créé et poussé
