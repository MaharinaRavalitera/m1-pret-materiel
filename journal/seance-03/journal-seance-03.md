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

> Réponse :une seule fichier php est accessible depuis le navigateur. Les fichiers de src/ et templates/ sont hors de la racine du serveur.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : tout ce qui n'a pas besoin d'être demandé par le navigateur reste hors de la racine web

---

## 3\. Tests du routeur (partie 4\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `GET /` | 200<br>page accueil  |  |
| `GET /equipements/` | 200<br>page liste  |  |
| `GET /equipements/3?q=x | 200<br>fiche RP-003, q est ignoré |  |
| `GET /equipements/999` | 404<br>Équipement introuvable  |  |
| `GET /equipements/abc` | 404<br>Page introuvable (\d+ ne correspond pas)  |  |
| `POST /equipements` | 405 Method Not Allowed |  |
| `GET /prets/3/retour` | 405<br>la route n'accepte que POST (Méthode non autorisée pour cette adresse) |  |
| `POST /prets/3/retour` (prêt déjà rendu) | 302 Found |  |
| `GET /index.php` | Erreur 404<br>Page introuvable |  |

---

## 4\. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** :  seuls les fichiers destinés au navigateur vont dans public/. La base, le code de src/ et les gabarits restent en dehors.
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :  erreur 404
- **Explication du risque** :  
- **Règle d'architecture retenue** : tout ce qui n'a pas besoin d'être demandé par le navigateur reste hors de la racine web
Cette règle empêche l'accès direct par une adresse, mais ne suffit pas à elle seule : une injection SQL ou une page sans contrôle d'accès peut encore divulguer les données à travers l'application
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
  - **Démarche suivie** : ouverture session dans index.php, ajout des helpers de lecture/écriture (flash(string $message) enregistre le texte dans $_SESSION['flash'] juste avant la redirection. lire_flash() récupère la valeur actuelle (ou null), appelle unset($_SESSION['flash']) pour la consommer, puis la renvoie), affichage puis effacer le message dans le gabarit (layout.php), Déclencher le flash avant redirection (/actions.php/ action_enregistrer() et action_retour())
- **Résultat** (captures dans `journal/seance-03/captures/`) :  
- **Limites constatées** :

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**
Le point d'entrée unique est le seul script PHP appelé par le navigateur ( public/index.php). Il reçoit les requêtes destinées à l'application, charge le code commun puis confie la méthode et le chemin au routeur, qui choisit l'action. Le problème de la séance 2 : chaque page (liste.php, detail.php, formulaire.php, retour.php) était sa propre porte d'entrée. Chacune devait donc répéter la mise en place (inclusions, connexion, contrôle de la méthode, gestion des erreurs), avec le risque d'un oubli ou d'un comportement différent d'une page à l'autre.

**2\. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**
Cela protège contre l'accès direct aux fichiers parce que le serveur peut livrer ou exécuter tout fichier placé sous sa racine. On n'y met donc que ce que le navigateur a le droit de demander : index.php et les fichiers statiques (css, javascript, images).
Le reste (src/, templates/, data/, schema.sql, init.php) reste hors de portée d'une adresse. Un visiteur ne peut ni télécharger la base, ni lire le schéma, ni lancer init.php pour effacer les données. PHP continue d'y accéder depuis le disque avec require et PDO.

**3\. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**
$_SERVER['REQUEST_URI'] contient l'adresse demandée sans le protocole ni le nom du serveur. On isole le chemin avec parse_url

**4\. Quelle différence entre une erreur 404 et une erreur 405 ?**
404 Not Found : la ressource demandée n'existe pas. la route existe, mais pas l'équipement
405 Method Not Allowed : l'adresse existe, mais n'accepte pas cette méthode.

**5\. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**
Ils permettent de récupérer le HTML du gabarit dans une variable au lieu de l'envoyer tout de suite au navigateur.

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
- [x] 4

### Écrire une expression régulière simple
- [ ] 1
- [ ] 2
- [x] 3
- [ ] 4

### Organiser du code en plusieurs fichiers
- [ ] 1
- [ ] 2
- [ ] 3
- [x] 4

### Utiliser les fonctions de mise en tampon (`ob_start`)
- [ ] 1
- [ ] 2
- [x] 3
- [ ] 4

### Notions de sécurité d'un serveur web
- [ ] 1
- [ ] 2
- [x] 3
- [ ] 4

---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application  
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-03/` du dépôt public  
- [x] Captures dans `journal/seance-03/captures/`  
- [x] Sources placées dans `seance-03/`, commits poussés  
- [x] Tag `seance-03` créé et poussé