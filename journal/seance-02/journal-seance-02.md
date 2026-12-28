# Journal de la séance 2 : PHP à l'ancienne et SQLite

|  |  |
| :---- | :---- |
| **Numéro ETU** | 2440 |
| **Nom et prénom** | MAHARINA Mampianintsoa Ravalitera |
| **Date** | 23/12/2026 |
| **Durée réelle** |  |
| **Dépôt public** | https://github.com/MaharinaRavalitera/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** |  |
| **Système et version de PHP** | windows,  php  8.6.1 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

### Écrire du SQL (CREATE, INSERT, SELECT)
- [ ] 1
- [x] 2
- [x] 3
- [ ] 4

### Connexion et requêtes avec PDO
- [ ] 1
- [x] 2
- [ ] 3
- [ ] 4

### Requêtes préparées
- [x] 1
- [ ] 2
- [ ] 3
- [ ] 4

### Traitement d'un formulaire POST
- [ ] 1
- [x] 2
- [ ] 3
- [ ] 4

### Échappement et failles XSS
- [ ] 1
- [x] 2
- [ ] 3
- [ ] 4

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
|  | 1 | Complete schema.sql, inc/db.php, init.php | maintien de l'intégrité relationnelle et la cohérence des types sqLite | PRAGMA foreign_keys = ON + ERRMODE_EXCEPTION |
|  | 2 |  liste.php sur PDO, ajouté badges d'état et cas vide | Eviter l'injection HTML et les casts invalides | Usage systematique de e() et (int) $eq['id'] |
|  | 3 | validation serveur, filtrage Disponible et transaction POST |  |  |
|  | 4 | Créé detail.php, gestion 404, historique trié et mise à jour redirection | Garder le lien "Emprunter" conditionnel | Condition stricte sur $eq['etat'] === 'Disponible' |
|  | 5 | Factorisé inc/header.php et inc/footer.php ; compté les lignes dupliquées	 |  |  |
|  | 6 | Reproduit et corrigé SQLi (' OR '1'='1) et XSS stocké |  |  |
|  | 7 |  |  |  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : `PDO::ERRMODE_EXCEPTION` Lève une PDOException en cas d'erreur SQL. `.sqlite` n'est pas versionné parce que c'est un fichier binaire qui grossit vite.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : la difference entre <?= ... ?>` et `<?php echo ... ?>` est l'ecriture. `(int)` devant `$eq['id'] pour la securite (prévention des injections SQL)

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : apres un enregistrement, F5 recharge seulement liste.php. Sans redirection, le résultat serait différent. La page affichée serait la reponse au POST lui meme. Au F5, le navigateur demande s'il faut renvoyer le formulaire et, si on confirme, il rejoue le POST avec les memes donnees. 

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 33 lignes identiques 
la différence entre `include` et `require` est leur comportement en cas d'erreur.
Si le fichier demandé n'existe pas :
require lève une erreur fatale et stoppe immédiatement l'exécution du script. Rien de ce qui suit n'est exécuté.
include affiche un warning mais le script continue de s'exécuter.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non. Une requete preparee protege juste contre l'injection SQL, pour les valeurs passees en parametres. Elle ne fait rien contre le reste. Elle ne fait rien contre le reste comme l'acces no autorisé, des donnees incoherentes,...

---

## 3\. Tests du formulaire (partie 3\)

| Test | Résultat observé | Conforme au cahier des charges ? |
| :---- | :---- | :---- |
| Formulaire vide | erreur | oui |
| E-mail invalide | erreur | oui |
| Retour antérieur à la sortie | erreur | oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | prêt enregistré, état de l'équipement modifié | oui |
| Actualisation (F5) après enregistrement | sur la meme page | oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement |  |  |

---

## 4\. Expériences de sécurité (partie 6\)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :  SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference
- **Recherche normale** (valeur saisie et résultat) :  valeur saisie = cam, resultat= camera
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :  les 4 equipements s'affichent. le filtre ne filtre plus parce que le code pense que l'apostrophe ferme la chaine SQL et la suite est interprete comme du code 
- **Correction appliquée** (copiez la ligne de code) :  SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference
- **Résultat après correction** : apres ' OR '1'='1`, ça affiche aucun resulat

### Expérience B : faille XSS

- **Ligne de code sans échappement** :  <?= $pret['emprunteur'] ?> · 
- **Valeur enregistrée** :  rien
- **Comportement observé dans la page** :   boite de dialogue qui s'affiche 
- **Explication** :  le navigateur ne peut pas le distinguer du code de la page et execute la balise <script>
- **Correction appliquée et résultat** : <?= e($pret['emprunteur']) ?> ·  remettre l'echappement

---

## 5\. Journal IA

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

## 6\. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  
- **Démarche suivie** :  
- **Résultat** (captures dans `journal/seance-02/captures/`) :  
- **Limites constatées** :

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Différence entre GET et POST, avec un usage de chacun dans l'application**
GET sert à lire, et ses données passent dans l'URL. POST sert à créer, modifier ou supprimer, et ses données passent dans le corps de la requête.
GET affiche la fiche d'un équipement avec detail.php?id=1. On ne modifie rien, et le lien peut être partagé. $id = $_GET['id'] ?? null;
POST enregistre un prêt depuis formulaire.php. L'envoi ajoute une ligne dans prets et passe l'équipement à « Prêté ». $emprunteur = $_POST['emprunteur'] ?? '';

**2\. Pourquoi une requête préparée plutôt qu'une concaténation ?**
une requete preparee separe le code sql des données alors que la concatenation les melanges dans une seule chaine

**3\. Rôle de `htmlspecialchars`, et faille évitée**

**4\. Pourquoi rediriger après un POST réussi ?**
pour eviter que l'actualisation ne renvoie le formulaire, ne repete pas l'action (POST/ Redirect/ GET)

**5\. Différence entre `include` et `require`**
la différence entre `include` et `require` est leur comportement en cas d'erreur.
Si le fichier demandé n'existe pas :
require lève une erreur fatale et stoppe immédiatement l'exécution du script. Rien de ce qui suit n'est exécuté.
include affiche un warning mais le script continue de s'exécuter.

**6\. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

---

## 9\. Bilan

- **Une notion maintenant claire** :  
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3\) : 1\. 2\. 3\.  
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

### Écrire du SQL (CREATE, INSERT, SELECT)
- [ ] 1
- [ ] 2
- [x] 3
- [ ] 4

### Connexion et requêtes avec PDO
- [ ] 1
- [ ] 2
- [x] 3
- [ ] 4

### Requêtes préparées
- [ ] 1
- [ ] 2
- [x] 3
- [ ] 4

### Traitement d'un formulaire POST
- [ ] 1
- [ ] 2
- [ ] 3
- [x] 4

### Échappement et failles XSS
- [ ] 1
- [ ] 2
- [x] 3
- [ ] 4
---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-02/` du dépôt public  
- [x] Captures dans `journal/seance-02/captures/`  
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés  
- [ ] Tag `seance-02` créé et poussé