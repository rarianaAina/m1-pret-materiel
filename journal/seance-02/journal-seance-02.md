# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU000739 |
| **Nom et prénom** | |
| **Date** | |
| **Durée réelle** | |
| **Dépôt public** | |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
| **Système et version de PHP** | Windows 10 Pro 64 bits, PHP 8.4.29 (NTS, x64) |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☒ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☒ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 22:30 | 1 | Mise en place : `seance-01` copié en `seance-02`, pages renommées en `.php`, dossiers `data/` et `inc/`, `.gitignore` avec `data/*.sqlite` (faite par l'IA à ma demande). Trous de `schema.sql`, `inc/db.php` et `init.php` complétés ; `php init.php` lancé deux fois : 4 équipements à chaque fois ; `data/pret.sqlite` absent de `git status` | Documentation sur l'utilisation de SQLite | Lecture de la documentation |
| 23:00 | 2 | `liste.php` alimentée par la base : requête `SELECT` avec `query()` et `fetchAll()`, boucle `foreach`, textes échappés avec `e()`, pastille de couleur selon l'état (`if` / `elseif` / `else`), lien « Voir » vers `detail.php?id=…` avec `(int)`, message « Aucun équipement » si la liste est vide ; liste pleine et liste vide testées, HTML validé : aucune erreur | C'est de vraiment revoir comment écrire du PHP, comment faire des conditions | Message « Aucun équipement » ajouté après relecture par l'IA |
| 22:00 à 23:30 | 3 | `formulaire.php` : même page pour l'affichage (GET) et le traitement (POST) ; liste déroulante des seuls équipements disponibles, lue dans la base, présélection par `?equipement=` ; validation côté serveur (nom, e-mail avec `filter_var`, dates avec `DateTime::createFromFormat`, retour non antérieur à la sortie, équipement disponible) ; toutes les erreurs listées, valeurs saisies conservées et échappées ; transaction : passage à « Prêté » (`UPDATE` avec contrôle de `rowCount()`) puis `INSERT` du prêt, requêtes préparées, `rollBack()` en cas d'erreur ; redirection vers `liste.php` | Comment mettre des fonctions PHP, comment utiliser la documentation officielle et ses codes en fonction de ce dont j'ai besoin | Documentation officielle de PHP ; ligne vide avant `<?php` supprimée après relecture par l'IA |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |
| | 7 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : j'ai relancé 2 fois la commande `php init.php` et j'ai 4 équipements de nouveau car dans le script, j'ai `DROP TABLE IF EXISTS` donc tout est recréé. `ERRMODE_EXCEPTION` est une gestion d'exception pour que PHP retourne une exception pour une erreur constatée. Le fichier `.sqlite` est la base de données donc il ne faut pas le versionner.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : la différence est juste syntaxique car les deux affichent la même chose. `(int)` sert à parser en entier, donc il faut d'abord parser l'id avant de le mettre dans l'URL.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : avec la redirection, F5 ne recrée pas de prêt. Sans la redirection, l'utilisateur reste sur `formulaire.php` mais le prêt est enregistré.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Alerte listant toutes les erreurs (nom, e-mail, deux dates, équipement) | Oui |
| E-mail invalide | Erreur « L'adresse e-mail est invalide. », valeurs saisies conservées | Oui |
| Retour antérieur à la sortie | Erreur « La date de retour ne peut pas être antérieure à la date de sortie. » | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Redirection vers la liste, l'équipement passe à « Prêté » | Oui |
| Actualisation (F5) après enregistrement | F5 ne recrée pas de prêt | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Message « Cet équipement n'existe pas ou n'est plus disponible. », aucun prêt enregistré | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :
- **Recherche normale** (valeur saisie et résultat) :
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
- **Correction appliquée** (copiez la ligne de code) :
- **Résultat après correction** :

### Expérience B : faille XSS

- **Ligne de code sans échappement** :
- **Valeur enregistrée** :
- **Comportement observé dans la page** :
- **Explication** :
- **Correction appliquée et résultat** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** :
- **Réponse retenue** (résumé) :
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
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

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> 

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> 

**3. Rôle de `htmlspecialchars`, et faille évitée**

> 

**4. Pourquoi rediriger après un POST réussi ?**

> 

**5. Différence entre `include` et `require`**

> 

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.
  2.
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
