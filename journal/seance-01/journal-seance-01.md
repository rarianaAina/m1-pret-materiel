# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU000739 |
| **Nom et prénom** | ANDRIAMIADANA Rariana Aina |
| **Date** | 22 Décembre 2026 |
| **Durée réelle** |  |
| **Dépôt public** | https://github.com/rarianaAina/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 21:40 | 1 | Trous de `liste.html` complétés, 3 équipements ajoutés (Prêté, En panne), page validée avec le Nu HTML Checker en local : aucune erreur | Je ne savais pas par où commencer ; j'avais mis des `div class="header"`, `nav`, `content`, `footer` au lieu des balises sémantiques ; états « En prêt » et « En réparation » non conformes ; validateur W3C en ligne hors service | Indices et relecture par l'IA (voir journal IA) ; balises remplacées par `header`, `nav`, `main`, `footer` ; états corrigés ; validateur local `vnu.jar` |
| 22:00 | 2 | Trous de `formulaire.html` complétés, squelette de `liste.html` copié (en-tête, navigation, `main`, pied de page), validation native testée dans le navigateur (champ vide, e-mail incorrect, clic sur un `label`), page validée avec le Nu HTML Checker : aucune erreur | Première version sans le squelette de la page ; MIC-004 absent de la liste déroulante | Squelette repris de `liste.html`, MIC-004 ajouté, après relecture par l'IA |
| 22:20 | 3 | Bootstrap 5.3 ajouté (CSS et JS par CDN) dans `liste.html` et `formulaire.html` : barre de navigation repliable avec lien actif, contenu dans un `container`, tableau rayé avec survol et pastilles d'état (vert, orange, rouge), bouton « Voir » petit à contour bleu, champs `form-control`, dates côte à côte dès `md` (`col-md-6`), bouton plein, pied de page discret et centré. Pages validées : aucune erreur | Rechercher une nouvelle fois les classes Bootstrap ; avertissement du validateur (pas de titre `h1`) ; lien de la marque différent entre les deux pages | Titres principaux passés en `h1`, marque pointant vers `index.html` sur les deux pages, après relecture par l'IA |
| 19:40 | 4 | Captures de `liste.html` et `formulaire.html` à 360, 768 et 1280 px (mode appareil de Chrome), rangées dans `captures/` (`liste-360.png`…). À 360 px, le tableau défile sur le côté grâce à `table-responsive` : pas de débordement de la page | Je ne savais pas comment faire les captures ; noms de fichiers automatiques illisibles | Étapes de capture données par l'IA (F12, Ctrl+Maj+M, « capture en taille réelle ») ; fichiers renommés avec leur largeur |
| 20:10 | 5 | `detail.html` construite d'après la maquette : lien de retour à la liste, carte de l'équipement (VP-001, salle B12, pastille Disponible, acheté en 2023) avec bouton « Emprunter » vers le formulaire, historique des prêts en tableau ; page validée avec le Nu HTML Checker : aucune erreur | Aucune | — |
| 21:00 | 6 | Défi B (charte ITU) : dans `css/style.css`, couleurs primaire (bleu `#222E76`) et succès (vert `#76B729`) redéfinies par les variables CSS de Bootstrap (`--bs-primary`, `--bs-success` et leurs versions `-rgb`), puis variables `--bs-btn-*` des boutons `.btn-primary`, `.btn-outline-primary` et `.btn-success` ; fichier validé avec le Nu HTML Checker : aucune erreur | Les boutons restaient bleu Bootstrap : ils ont leurs propres variables ; il fallait vérifier dans la documentation de Bootstrap | Indice de l'IA (variables `--bs-btn-*`), puis documentation de Bootstrap (page Buttons, section CSS variables). Choix du défi : vraiment savoir utiliser Bootstrap et prendre la bonne habitude de lire la documentation avant de demander à une IA |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : meta viewport sert surtout à gérer la taille de l'écran surtout sur smartphone. On sépare thead et tbody pour séparer les titres et les données. 

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id` sert à identifier un élément unique sur la page, tandis que `name` sert surtout à nommer un champ lors de l'envoi d'un formulaire. C'est le `name` qui servira à PHP.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : la navigation se replie à 991 px et en dessous (dès 992 px elle s'affiche en entier). C'est la classe `navbar-expand-lg` qui commande ce seuil.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

Outil utilisé : Claude (Claude Code dans VS Code).

### Échange n° 1

- **Partie / niveau** : partie 1, niveau 1
- **Essai seul avant le prompt** (durée, résultat) : aucun essai seul, je ne savais pas par où commencer.
- **Prompt envoyé** : « Mais moi je ne sais pas le faire »
- **Réponse retenue** (résumé) : un indice par trou, sans la réponse complète : code de langue en 2 lettres, encodage UTF-8, balises d'en-tête, de navigation, de contenu principal et de pied de page, lien « Voir » vers la page détail.
- **Réponse rejetée ou modifiée**, avec la raison : aucune.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : page ouverte dans le navigateur.
- **Apprentissage** (une phrase, avec vos mots) :
Il faut vraiment avoir de l'initiative quand même avant de discuter avec l'IA
### Échange n° 2

- **Partie / niveau** : partie 1, niveau 1
- **Essai seul avant le prompt** : page complétée seul avec les indices.
- **Prompt envoyé** : « Liste est complété » (demande de relecture), puis deux relectures après correction.
- **Réponse retenue** : remplacer les `div` par `header`, `nav`, `main`, `footer` ; compléter le lien `detail.html` ; ajouter 3 équipements ; utiliser les états exacts « Prêté » et « En panne » imposés par le TP.
- **Réponse rejetée ou modifiée** : aucune.
- **Vérification effectuée** : relecture du fichier, puis validateur.
- **Apprentissage** :
Je ne m'étais pas souvenu qu'il fallait mettre les noms comme footer comme nom de balise directement.
### Échange n° 3

- **Partie / niveau** : partie 1, niveau 1
- **Essai seul avant le prompt** : validator.w3.org ouvert : service hors ligne (incident de sécurité des 19 et 20 décembre 2026).
- **Prompt envoyé** : capture de la page d'incident du W3C.
- **Réponse retenue** : utiliser le Nu HTML Checker (même moteur que le validateur du W3C) en local : `java -jar F:\outils\vnu\vnu.jar seance-01\liste.html`. Installation faite par l'IA.
- **Réponse rejetée ou modifiée** : aucune.
- **Vérification effectuée** : commande lancée moi-même, aucune erreur affichée.
- **Apprentissage** :
Qu'on pouvait avoir ce check hors ligne pour tester nos codes

### Échange n° 4

- **Partie / niveau** : partie 1, niveau 1
- **Essai seul avant le prompt** : Je savais déjà que le thead et tbody étaient dans un tableau mais je voulais m'assurer
- **Prompt envoyé** : « Tu peux me confirmer ces réponses ? » (questions du TP sur `meta viewport`, `thead` et `tbody`)
- **Réponse retenue** : `meta viewport` fait prendre à la page la vraie largeur de l'écran du téléphone, au lieu d'une largeur d'ordinateur réduite ; `thead` et `tbody` séparent les titres des colonnes et les données (accessibilité, CSS, impression, remplissage par PHP en séance 2).
- **Réponse rejetée ou modifiée** : réponse réécrite avec mes mots, plus courte.
- **Vérification effectuée** : J'ai donc demandé à une IA et fais les tests dans le navigateur
- **Apprentissage** : 
Avoir un peu de confiance et revérifier les bases

### Échange n° 5

- **Partie / niveau** : partie 2, niveau 1
- **Essai seul avant le prompt** : trous du formulaire complétés seul, page testée dans le navigateur, réponse sur `id` et `name` écrite seul.
- **Prompt envoyé** : « J'ai rempli le formulaire et j'ai testé sur un navigateur » (demande de relecture), puis une deuxième relecture après correction.
- **Réponse retenue** : les 4 trous étaient justes ; il manquait le squelette de la page (`DOCTYPE`, `head`, `header`, `nav`, `main`, `footer`) et MIC-004 dans la liste ; il manquait aussi la 2e partie de la question (lequel sert à PHP). L'IA a donné un indice, j'ai trouvé `name`, puis elle a confirmé : PHP lit les valeurs avec `$_POST['email']`.
- **Réponse rejetée ou modifiée** : aucune.
- **Vérification effectuée** : Dans le navigateur
- **Apprentissage** : Rappel surtout de ce qui a été appris avant

### Échange n° 6

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt** : `liste.html` et `formulaire.html` habillés avec Bootstrap, en recherchant les classes.
- **Prompt envoyé** : « C'est fait, relis liste.html et formulaire.html » (demande de relecture), puis deux relectures après correction.
- **Réponse retenue** : les 7 points du cahier des charges sont respectés ; corriger le lien de la marque (`#` dans `formulaire.html`, `index.html` dans `liste.html`) ; passer le titre principal en `h1` pour supprimer l'avertissement du validateur.
- **Réponse rejetée ou modifiée** : aucune.
- **Vérification effectuée** : validateur local (`vnu.jar`) : aucune erreur ni avertissement sur les deux pages.
- **Apprentissage** : Revue de bootstrap

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Structure faite avec `div class="header"`, `nav`, `content`, `footer` | Balises sémantiques HTML5 non connues | Remplacées par `header`, `nav`, `main`, `footer` | Il faut vraiment revoir les capacités de base |
| États « En prêt » et « En réparation » dans le tableau | Valeurs inventées, différentes de celles du TP | Remplacées par « Prêté » et « En panne » | Relire l'énoncé et reprendre exactement les valeurs imposées |
| validator.w3.org indisponible | Service du W3C coupé après une intrusion | Nu HTML Checker en local (`vnu.jar`) | Garder le validateur local comme solution de secours |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, charte ITU.
- **Démarche suivie** : redéfinition dans `css/style.css` des variables CSS de Bootstrap `--bs-primary` (bleu `#222E76`) et `--bs-success` (vert `#76B729`), avec leurs versions `-rgb` ; constat que les boutons restaient bleu Bootstrap ; lecture de la documentation (page Buttons, section CSS variables) puis redéfinition des variables `--bs-btn-*` sur `.btn-primary`, `.btn-outline-primary` et `.btn-success` ; fichier validé avec le Nu HTML Checker.
- **Résultat** (captures dans `journal/seance-01/captures/`) : boutons « Voir », « Emprunter » et « Enregistrer le prêt » en bleu ITU, survol compris ; pastilles « Disponible » en vert ITU, sur les trois pages (capture `defi-b-1280.png`).
- **Limites constatées** : la bordure de `.btn-primary` reste bleu Bootstrap au moment du clic (`--bs-btn-active-border-color` non redéfinie) ; le lien « Retour à la liste » reste bleu Bootstrap (`--bs-link-color` non redéfinie) ; la règle `.btn-success` ne sert à aucun bouton des pages.

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> - `header` : c'est pour l'en-tête d'une page
> - `nav` : c'est pour des liens de navigation
> - `main` : c'est là où se trouve le conenu principal de la page
> - `footer` : c'est la partie du pied de page

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> C'est pour l'utilisation des formulaires, dans des formulaires par exemples cela facilite les selections et l'utilisations des données dans les champs.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> À 500 px : cela n'a aucun effet sur l'écran.
>
> À 900 px : l'élement occupe 6 colonnes sur 12 de l'écran car Bootstrap utilise un système de grille à 12 colonnes.

**4. Différence entre `container` et `container-fluid`**

> Encore à apprendre.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> Ça dépend de la déclaration, il y a par exemple la mention `!important` qui prime sur les 2, la spécificité de la classe. Et si les deux ont les mêmes importances, c'est la dernière classe déclarée qui l'emporte.

**6. Intérêt et coût d'un framework CSS**

> Intérêts : rapidité de développement, réutilisation des classes.
>
> Inconvénients : personnalisation assez difficile parfois, donc des interfaces assez monotones.

---

## 7. Bilan

- **Une notion maintenant claire** : une revue de structure d'une page HTML. Réutilisation manuelle de Bootstrap. Savoir lire les documentations et devoir comprendre ce que l'IA répond.
- **Une notion encore floue** : il faut revoir Bootstrap.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : aucune.
- **Part du travail assistée par l'IA** (estimation en %) : 40 % (vu que l'écriture du journal se fait par l'IA pour garder les bonnes mises en page).
- **Question à poser en début de séance 2** : aucune.

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
