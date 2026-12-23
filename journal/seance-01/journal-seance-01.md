# Journal de la séance 1 : HTML, CSS et Bootstrap

|  |  |
| :---- | :---- |
| **Numéro ETU** | 2440 |
| **Nom et prénom** | MAHARINA Mampianintsoa Ravalitera  |
| **Date** | 22/12/2026 |
| **Durée réelle** | 2h |
| **Dépôt public** | https://github.com/MaharinaRavalitera/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | 22/12/2026 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

### Structure d'une page HTML
- [ ] 1
- [ ] 2
- [ ] 3
- [x] 4

### Formulaire HTML
- [ ] 1
- [ ] 2
- [x] 3
- [ ] 4

### CSS (sélecteurs, boîte, priorité)
- [ ] 1
- [ ] 2
- [x] 3
- [ ] 4

### Grille Bootstrap
- [ ] 1
- [x] 2
- [ ] 3
- [ ] 4

### Tests responsive
- [ ] 1
- [x] 2
- [ ] 3
- [ ] 4
---

## 2\. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 0,083 | 1 | Mise en place |  |  |
| 0.25 | 2 | liste.html (remplissage, ajout 3 equip + etat) |  |  |
| 0.25 | 3 | formulaire.html  |  |  |
| 1 | 4 | habillage avec Bootstrap | sur les composants bootstrap  | documentation officielle de bootstrap   |
| 0.25 | 5 | test responsive |  |  |
| 0.33 | 6 | detail.html |  |  |
| 0.5     | 7  | defis (theme sombre)            | le bouton ne réagit pas | id different dans html et fichier js |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : meta viewport sert à indiquer aux téléphones de mettre la page en page à la largeur de l'écran plutôt qu'à une largeur d'ordinateur. Il faut separer thead et tbody pour distinguer les titres des données et pour ne pas repeter automatiquement les titres en haut de chaque page sur un long tableau.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : id identifie un élément de façon unique sur la page, tandis que name sert surtout à nommer les champs envoyés au serveur lors de la soumission d'un formulaire. name servira donc à PHP .

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse :

---

## 3\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 
- **Essai seul avant le prompt** (durée, résultat) :  
- **Prompt envoyé** :  
- **Réponse retenue** (résumé) :  
- **Réponse rejetée ou modifiée**, avec la raison :  
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :  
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

## 4\. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 5\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  A
- **Démarche suivie** :  ajout bouton dans barre de navigation,  script theme.sj 
- **Résultat** (captures dans `journal/seance-01/captures/`) :  
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
| :---- | :---- | :---- |
| Nombre de classes sur la page liste |  |  |
| Lisibilité du HTML |  |  |
| Rapidité pour obtenir un premier résultat |  |  |
| Liberté de personnalisation |  |  |

---

## 6\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Quatre balises sémantiques de structure et leur rôle**
header : en tête de la page (logo, titre)
nav : regroupe liens de navigations (menu du site)
main : contenu central d'une page
footer : pied de la page (copyright, contact, lien rapides)

**2\. Pourquoi associer `label` et champ avec `for` et `id` ?**
pour ameliorer l'accessibilité 

**3\. Effet de `col-md-6` à 500 px, puis à 900 px**

**4\. Différence entre `container` et `container-fluid`**
.container  a une largeur fixe qui varie selon la taille de l'écran tandis que .container-fluid s'étend toujours sur 100% de la largeur de la fenêtre, quelle que soit sa taille.

**5\. Priorité entre `style.css` et Bootstrap pour une même propriété**
selon l'ordre de chargement

**6\. Intérêt et coût d'un framework CSS**

---

## 7\. Bilan

- **Une notion maintenant claire** :  composant bootstrap
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  0
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

### Structure d'une page HTML
- [ ] 1
- [ ] 2
- [ ] 3
- [x] 4

### Formulaire HTML
- [ ] 1
- [ ] 2
- [ ] 3
- [x] 4

### CSS (sélecteurs, boîte, priorité)
- [ ] 1
- [ ] 2
- [x] 3
- [ ] 4

### Grille Bootstrap
- [ ] 1
- [ ] 2
- [x] 3
- [ ] 4

### Tests responsive
- [ ] 1
- [ ] 2
- [ ] 3
- [x] 4
---

## 8\. Liste de contrôle avant rendu

- [x] Pages validées sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-01/` du dépôt public  
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`  
- [x] Sources placées dans `seance-01/`, commits poussés  
- [x] Tag `seance-01` créé et poussé