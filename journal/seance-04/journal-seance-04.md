# Journal de la séance 4 : MVC fait maison

|  |  |
| :---- | :---- |
| **Numéro ETU** | 2440 |
| **Nom et prénom** | MAHARINA Mampianintsoa Ravalitera |
| **Date** | 31/12/2026 |
| **Durée réelle** |  |
| **Dépôt public** | https://github.com/MaharinaRavalitera/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** |  |
| **Système et version de PHP** | windows |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

|### Écrire une classe PHP (méthodes, propriétés, `static`)
- [ ] 1
- [ ] 2
- [x] 3
- [ ] 4

### Utiliser les espaces de noms et le chargement automatique
- [ ] 1
- [x] 2
- [ ] 3
- [ ] 4

### Séparer modèle, vue et contrôleur
- [ ] 1
- [ ] 2
- [x] 3
- [ ] 4

### Écrire un test automatisé simple
- [ ] 1
- [x] 2
- [ ] 3
- [ ] 4

### Expliquer une règle de dépendance entre couches
- [ ] 1
- [x] 2
- [ ] 3
- [ ] 4
Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
|  | 1 |  |  |  |
|  | 2 |  |  |  |
|  | 3 |  |  |  |
|  | 4 |  |  |  |
|  | 5 |  |  |  |
|  | 6 |  |  |  |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : static permet d'utiliser une fonction d'une classe sans fabriquer d'objet. la connexion est conservée dans une propriété statique pour n'ouvrir la connexion qu'une fois par requête et la partager entre toutes les méthodes. self:: désigne la classe, $this-> désigne l'objet courant.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP l'appelle au moment où il a besoin d'une classe qu'il ne connaît pas encore comme un appel statique, comme Equipement::tous() ; la création d'un objet, comme new Request() ; une classe qui hérite d'une autre ou implémente une interface encore inconnue. Le chargeur construit un chemin à partir du nom de la classe. S'il ne trouve pas ce fichier, is_file renvoie false, rien n'est chargé, et PHP s'arrête si le nom du fichier ne correspond pas au nom de la classe.

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse :

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : le script appelle directement les modèles. Il ne teste donc pas ce qui dépend d'une requête HTTP. La cause principale est que ces parties dépendent d'un état global et produisent des effets directs (header, echo, exit) au lieu de renvoyer un résultat. Database et ses appels statiques compliquent aussi le remplacement par une version d'essai, même si notre DB_FILE temporaire contourne le problème.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : un seul fichier (app/Models/Pret.php)

---

## 3\. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| Nombre de vérifications écrites et nombre réussies |  |  |
| `grep -rn "Database" app/Controllers app/Views` |  |  |
| \`grep \-rnE "echo   \<html \| \<div" app/Models |  |  |
| \`grep \-rnE "\$\_GET \$\_POST" app/Models app/Views |  |  |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302\) |  |  |

---

## 4\. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** :  un seul fichier (app/Models/Pret.php)
- **Même modification dans la séance 2 : fichiers concernés** :  
- **Conclusion sur la séparation des responsabilités** :

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  
- **Essai seul avant le prompt (durée, résultat)** :  
- **Prompt envoyé** :  
- **Réponse retenue (résumé)** :  
- **Réponse rejetée ou modifiée, avec la raison** :  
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

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  B
- **Démarche suivie** :  Définir la règle. Un prêt est en retard s'il n'est pas rendu (date_retour_effective IS NULL) et si sa date prévue est strictement antérieure à aujourd'hui, modèle. Pret::enRetard(), route GET /prets/retards vers PretController::retards, Écrire le contrôleur. Il appelle le modèle et transmet le résultat à la vue, sans SQL, vue retards.php, 
- **Résultat** (captures dans `journal/seance-04/captures/`) :  
- **Limites constatées** :

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**
Le modèle lit et écrit les données et applique les règles de gestion. Il ne connaît ni HTML ni requête HTTP.
La vue affiche en HTML les données qu'elle reçoit, en les échappant, sans interroger la base.
Le contrôleur reçoit la requête, appelle le modèle, choisit la vue et lui transmet les données.

**2\. Deux règles de dépendance entre modèle, vue et contrôleur**

**3\. Rôle du chargeur automatique et association d'une classe à un fichier**
Le chargeur automatique, enregistré avec spl_autoload_register, charge le fichier d'une classe au moment où PHP en a besoin et ne la connaît pas encore, ce qui évite un require par classe.

**4\. Pourquoi tester un modèle sans passer par le navigateur ?**
tester un modèle sans passer par le navigateur Pour vérifier les règles métier vite, automatiquement et isolément

**5\. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**
Une méthode static appartient à la classe et s'appelle avec ::, sans créer d'objet ; une méthode d'instance s'appelle avec -> sur un objet créé par new, et peut utiliser $this.

**6\. Deux limites de ce MVC fait maison**
Les dépendances sont codées en dur
Il n'y a ni authentification, ni protection CSRF, ni gestion centralisée des exceptions (une erreur SQL imprévue n'a pas de page d'erreur propre), et le routage repose sur des expressions régulières écrites à la main. Il faut les développer et les maintenir soi-même.

---

## 9\. Bilan

- **Une notion maintenant claire** :  
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5\)** : 1\. 2\. 3\.  
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

|### Écrire une classe PHP (méthodes, propriétés, `static`)
- [ ] 1
- [ ] 2
- [x] 3
- [ ] 4

### Utiliser les espaces de noms et le chargement automatique
- [ ] 1
- [ ] 2
- [x] 3
- [ ] 4

### Séparer modèle, vue et contrôleur
- [ ] 1
- [ ] 2
- [ ] 3
- [x] 4

### Écrire un test automatisé simple
- [ ] 1
- [ ] 2
- [x] 3
- [ ] 4

### Expliquer une règle de dépendance entre couches
- [ ] 1
- [ ] 2
- [x] 3
- [ ] 4
---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent  
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-04/` du dépôt public  
- [x] Captures dans `journal/seance-04/captures/`  
- [x] Sources placées dans `seance-04/`, commits poussés  
- [x] Tag `seance-04` créé et poussé