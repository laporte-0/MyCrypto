# TODO — Projet MyCrypto (Symfony)
---

##  1. Prise de connaissance du cahier des charges (OBLIGATOIRE — TP3)
✔ Cahier des charges lu et compris.

##  2. Initialisation du projet Symfony (OBLIGATOIRE — TP3)
✔ Projet Symfony créé et configuré.

##  3. Gestion du code source avec Git (RECOMMANDÉ)
✔ Dépôt Git en place + commits réguliers.

---

##  4. Modèle des données : [inventaire] & [objet] (OBLIGATOIRE — TP3)

### 4.1 ✔ Entité [inventaire] (Wallet)
### 4.2 ✔ Entité [objet] (CryptoAsset)
### 4.3 ✔ Association 1-N entre [inventaire] et [objet]
### 4.4 ✔ Propriétés non-essentielles des [objets] (OPTIONNEL)
→ Quelques propriétés ajoutées (symbol, quantity, image).

---

##  5. Fixtures (OBLIGATOIRE — TP3)
✔ Fixtures pour Wallets  
✔ Fixtures pour CryptoAssets  
✔ Fixtures pour Members  
✔ Fixtures pour Portfolios (galeries)  
✔ Relations M-N Portfolio ↔ CryptoAsset  
✔ Ajout d’un compte admin pour les tests

---

##  6. Front-office : pages des [inventaires]

### 6.1 ✔ Liste de tous les inventaires (OBLIGATOIRE — TP4)
### 6.2 ✔ Consultation d’une fiche d’inventaire (OBLIGATOIRE — TP4)

---

##  7. Gabarits Twig (OBLIGATOIRE — TP5)
✔ consultation d’un [objet]  
✔ liste des [objets] d’un [inventaire]  
✔ navigation [inventaire] → [objet]  

---

##  8. Mise en forme CSS avec Bootstrap (OBLIGATOIRE — TP6)
✔ Bootstrap intégré  
✔ Formulaires stylisés  
✔ Navbar stylisée  
✔ Index / show modernisés

---

##  9. Entité Member et lien Member → [inventaire] (OBLIGATOIRE — TP3/4)
✔ Entité Member  
✔ Relation 1-1 Member ↔ Wallet  

---

##  10. Intégration de menus de navigation (OBLIGATOIRE)
✔ Navbar Bootstrap complète avec routes sécurisées.

---

##  11. Ajout de l’entité [galerie] + association M-N avec [objet] (OBLIGATOIRE)
✔ Portfolio créé  
✔ Relation ManyToMany Portfolio ↔ CryptoAsset  
✔ Relation Portfolio ↔ Member  

---

##  12. Contrôleur CRUD pour [galerie] (OBLIGATOIRE — TP7)
✔ CRUD complet et contextualisé

---

##  13. Fonctions CRUD pour [objet] (OBLIGATOIRE)
✔ new / edit / delete  
✔ upload d’image  
✔ contextualisation via Wallet

---

##  14. Consultation des [objets] depuis les [galeries] publiques (OBLIGATOIRE)
✔ Consultation depuis Portfolio public  
✔ Route contextualisée

---

##  15. Consultation de la liste des seuls inventaires du membre (OBLIGATOIRE)
✔ Page Member → montre uniquement le Wallet du membre connecté  
✔ Admin → accès complet

---

##  16. Contextualisation de la création d’un [objet] (OBLIGATOIRE)
✔ `/crypto/asset/new/{walletId}`  
✔ Vérification stricte du propriétaire

---

##  17. Mise en ligne d’images pour les [objets] (OBLIGATOIRE — TP8)
✔ Upload  
✔ Validation  
✔ Stockage  
✔ Affichage dans show()

---

##  18. Ajout de l’authentification (OBLIGATOIRE — TP8)
✔ Login form  
✔ Hashing  
✔ Redirection  
✔ Protection par rôle

---

## 19. Affichage des seules galeries publiques (OBLIGATOIRE)
✔ Portfolios publics visibles  
✔ Privés cachés sauf créateur/admin

---

# Partie OPTIONNELLE

##  20. Contextualisation de la création d’une [galerie] (OPTIONNEL)
✔ Réalisé : new/{memberId} + contrôle d’accès

##  21. Contextualisation de l’ajout d’un [objet] à une [galerie] (OPTIONNEL)
✔ FormType Portfolio filtrant les CryptoAssets du membre

##  22. Messages flash CRUD (OPTIONNEL)
[x] À ajouter si nécessaire

##  23. Gestion de marque-pages / panier (OPTIONNEL — TP8)
[x] Non implémenté (pas requis)

##  24. Protection de l’accès aux données aux seuls propriétaires (OPTIONNEL — TP8)
✔ Entièrement réalisé  
✔ Vérification propriétaire dans show/edit/delete

##  25. Contextualisation du chargement des données (OPTIONNEL)
✔ findMemberAssets()  
✔ Filtrage dynamique selon app.user  
✔ Index contextualisés

