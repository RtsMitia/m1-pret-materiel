# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003363 |
| **Nom et prénom** | RATSITO Oelirivo Mitia |
| **Date** | |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/RtsMitia/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☑ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☑ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☑ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☑ | ☐ | ☐ |
| Tests responsive | ☐ | ☑ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 20:20 | 1 | liste.html complété, 3 équipements ajoutés , page ouverte dans le navigateur et validateur W3C vérifié | | |
| 20:46 | 2 | Formulaire complété, validation native testée (champ vide et e-mail incorrect), focus vérifié via label | | |
| | 3 | Bootstrap 5.3 intégré, navigation responsive, mise en page, tableau stylisé, boutons, formulaire et pied de page réalisé | | |
| | 4 | Responsive testé à 360 px, 768 px et 1280 px, captures enregistrées et débordement du tableau corrigé sur mobile | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : Meta viewport permet d’adapter la largeur de la page à celle de l’écran de l’appareil. Thead et tbody permettent de séparer les en-têtes du tableau de son contenu pour mieux structurer les données.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : Id identifie de manière unique un élément HTML. Name définit le nom d'un champ utilisé lors de l'envoi d'un formulaire. c'est name qui servira à récupérer les valeurs envoyées via post ou get

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : la navigation se replie sous 768 px, et c'est la classe navbar-expand-md qui commande ce seuil

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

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

> Header: Définit un en-tête pour un document, Nav: Définit des liens de navigation, Main: Définit le contenu principal d'un document, Footer: Définit un pied de page pour un document

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> indiquer explicitement à quel champ correspond le label

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> À 500 px, la classe col-md-6 n'a aucun effet. À 900 px, l'élément possédant cette classe occupera 6 colonnes sur les 12 de la ligne parente.

**4. Différence entre `container` et `container-fluid`**

> container limite la largeur du contenu pour faciliter la lecture, tandis que container-fluid utilise toute la largeur disponible

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

>  Priorité style.css

**6. Intérêt et coût d'un framework CSS**

> un framework CSS permet de faciliter et d'accélérer le développement de l'interface d'un site web

---

## 7. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☑ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☑ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☑ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☑ | ☐ |
| Tests responsive | ☐ | ☐ | ☑ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
