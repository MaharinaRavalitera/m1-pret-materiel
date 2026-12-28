# Journal de la séance 3 : point d'entrée unique et routage

|  |  |
| :---- | :---- |
| **Numéro ETU** | 2440 |
| **Nom et prénom** | MAHARINA Mampianintsoa Ravalitera |
| **Date** | 29/12/2026 |
| **Durée réelle** |  |
| **Dépôt public** | https://github.com/MaharinaRavalitera/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** |  |
| **Système et version de PHP** | windows |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

### Lire une requête HTTP (méthode, chemin)
- [ ] 1
- [ ] 2
- [x] 3
- [ ] 4

### Écrire une expression régulière simple
- [ ] 1
- [x] 2
- [ ] 3
- [ ] 4

### Organiser du code en plusieurs fichiers
- [ ] 1
- [ ] 2
- [x] 3
- [ ] 4

### Utiliser les fonctions de mise en tampon (`ob_start`)
- [ ] 1
- [x] 2
- [ ] 3
- [ ] 4

### Notions de sécurité d'un serveur web
- [ ] 1
- [x] 2
- [ ] 3
- [ ] 4

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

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

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : sans rtrim, un routeur qui teste $chemin === '/equipements' reconnaît la première, mais renvoie un 404 pour la seconde. Avec rtrim, les deux mènent à la même page. L'adresse affichée dans le navigateur ne change pas, car rtrim ne modifie que la valeur utilisée par PHP et ne redirige pas.
 public/ est passé en racine du serveur plutôt que seance-03/ pour question de securité. Le serveur peut livrer directement les fichiers placés sous sa racine.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : L'opérateur ... décompose un tableau en arguments séparés. La distinction de 404 et 405 aide le client sur ce qu'il doit corriger, l'adresse ou la méthode, et facilite le débogage.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse :

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :

---

## 3\. Tests du routeur (partie 4\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `GET /` | Méthode : GET<br>URI      : /<br>Chemin   : /<br>Requête  :  |  |
| `GET /equipements/` | Méthode : GET<br>URI      : /equipements<br>Chemin   : /equipements<br>Requête  :  |  |
| `GET /equipements/3?q=x` | Méthode : GET<br>URI      : /equipements/3?q=x<br>Chemin   : /equipements/3<br>Requête  : q=x |  |
| `GET /equipements/999` | Méthode : GET<br>URI      : /equipements/999<br>Chemin   : /equipements/999<br>Requête  :  |  |
| `GET /equipements/abc` | Méthode : GET<br>URI      : /equipements/abc<br>Chemin   : /equipements/abc<br>Requête  :  |  |
| `POST /equipements` |  |  |
| `GET /prets/3/retour` |  |  |
| `POST /prets/3/retour` (prêt déjà rendu) |  |  |
| `GET /index.php` |  |  |

---

## 4\. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** :  
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :  
- **Explication du risque** :  
- **Règle d'architecture retenue** :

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

- **Défi choisi** (A, B, C ou D) :  
- **Démarche suivie** :  
- **Résultat** (captures dans `journal/seance-03/captures/`) :  
- **Limites constatées** :

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

**2\. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

**3\. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

**4\. Quelle différence entre une erreur 404 et une erreur 405 ?**

**5\. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

**6\. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

---

## 9\. Bilan

- **Une notion maintenant claire** :  
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  
- **Trois limites de mon code actuel (pour la séance 4\)** : 1\. 2\. 3\.  
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

### Lire une requête HTTP (méthode, chemin)
- [ ] 1
- [ ] 2
- [ ] 3
- [ ] 4

### Écrire une expression régulière simple
- [ ] 1
- [ ] 2
- [ ] 3
- [ ] 4

### Organiser du code en plusieurs fichiers
- [ ] 1
- [ ] 2
- [ ] 3
- [ ] 4

### Utiliser les fonctions de mise en tampon (`ob_start`)
- [ ] 1
- [ ] 2
- [ ] 3
- [ ] 4

### Notions de sécurité d'un serveur web
- [ ] 1
- [ ] 2
- [ ] 3
- [ ] 4

---

## 10\. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application  
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement  
- [ ] Numéro ETU renseigné en tête de journal  
- [ ] Journal placé dans `journal/seance-03/` du dépôt public  
- [ ] Captures dans `journal/seance-03/captures/`  
- [ ] Sources placées dans `seance-03/`, commits poussés  
- [ ] Tag `seance-03` créé et poussé