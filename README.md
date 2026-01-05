# MyCrypto — Application Symfony de gestion de portefeuilles crypto

Application web réalisée avec **Symfony 6** permettant de gérer des **wallets**, des **crypto-actifs**, des **portfolios publics/privés**, ainsi que l’**upload d’images** pour chaque actif.  
L’application reproduit l’ensemble du fil rouge Symfony CSC4101, avec authentification, contrôle d’accès et contextualisation complète.

## 1. Auteur
- **Étudiant** : Zaabar Azer Hassine  
- **Encadrant** : Olivier Berger  
- **Projet pédagogique** : CSC4101 — Symfony

---

# 2. Description générale

MyCrypto permet à un utilisateur :

- de gérer son **compte membre** ;
- d’accéder à son **wallet personnel** ;
- d’y créer / modifier / supprimer ses **crypto-actifs** ;
- d’organiser ses actifs dans des **portfolios** publics ou privés ;
- d’uploader une **image** pour chaque crypto-actif ;
- de consulter les **portfolios publics** des autres membres ;
- de bénéficier d’un système d’**authentification** et de **contrôle d’accès**.

Toute la navigation est contextualisée :  
**un membre n’accède qu’à ses données**, sauf pour les portfolios publics.

---

# 3. Modèle de données

## **Member**
- `email`, `password`
- `nom`, `description`
- `wallet` (OneToOne)
- `portfolios` (OneToMany)

## **Wallet**
- `name`, `description`
- `member` (OneToOne)
- `cryptoAssets` (OneToMany)

## **CryptoAsset**
- `name`, `symbol`, `quantity`
- `imageFilename` (optionnel)
- `wallet` (ManyToOne, obligatoire)
- `portfolios` (ManyToMany)

## **Portfolio**
- `description`
- `publiee` (boolean)
- `createur` (ManyToOne → Member)
- `cryptoAssets` (ManyToMany)

---

# 4. Structure du projet

## Contrôleurs
- `MemberController` — consultation d’un membre
- `WalletController` — espace personnel, affichage contextualisé
- `CryptoAssetController` — CRUD contextualisé + upload d’images
- `PortfolioController` — CRUD contextualisé + affichage public

## Entités
- `Member`
- `Wallet`
- `CryptoAsset`
- `Portfolio`

## Form Types
- `CryptoAssetType` — upload d’image + champs de l’actif
- `PortfolioType` — choix des crypto-actifs via `query_builder`

## Repositories
- `MemberRepository`
- `WalletRepository`
- `CryptoAssetRepository` (avec `findMemberAssets`)
- `PortfolioRepository`

## Fixtures

- **MemberFixtures** — création des utilisateurs de test  
- **AppFixtures** — génération des wallets, crypto-actifs et portfolios

### Comptes fournis

Les utilisateurs créés automatiquement via les fixtures sont :

- **alice@localhost**  
  - Mot de passe : `123456`  
  - Rôle : `ROLE_USER`

- **bob@localhost**  
  - Mot de passe : `123456`  
  - Rôle : `ROLE_USER`

- **charlie@localhost**  
  - Mot de passe : `123456`  
  - Rôle : `ROLE_USER`
  
- **admin@localhost**  
  - Mot de passe : `admin123`  
  - Rôle : `ROLE_ADMIN`


---

# 5. Installation

### Installer les dépendances :
```bash
composer install
```

### Créer la base :
```bash
symfony console doctrine:database:create
symfony console doctrine:schema:create
```

### Charger les fixtures (optionnel) :
```bash
symfony console doctrine:fixtures:load
```

### Démarrer le serveur :
```bash
symfony server:start
```

---

# 6. Navigation dans l’application

### a. Authentification
- `/login` — connexion  
- `/logout` — déconnexion  
L’accès aux routes internes est protégé et nécessite une authentification.

---

### b. Membre
- `/member/{id}` — profil détaillé d’un membre  
Accès limité : seul l’utilisateur ou l’admin peut consulter ses données privées.

---

### c. Wallet
- `/wallet/{id}` — affichage du wallet personnel  
N’affiche **que le wallet du membre connecté**, grâce à la contextualisation et au contrôle d’accès.

---

### d. CryptoAsset
- `/crypto/asset/new/{walletId}` — création contextualisée d’un crypto-actif  
- `/crypto/asset/{id}` — page détaillée d’un actif

Fonctionnalités :
- Upload d’image (PNG/JPG)
- Validation
- Stockage dans `public/uploads/crypto_assets/`

---

### e. Portfolio
- `/portfolio/{id}` — page d’un portfolio  
  - **public** → consultable par tous  
  - **privé** → visible uniquement par son propriétaire ou un admin  

Fonctionnalités :
- Ajout/suppression d’actifs via **ManyToMany**  
- Filtrage automatique : **seuls les actifs du membre connecté sont affichés dans le formulaire**  
- Affichage différent selon que le portfolio est public ou privé

---

# 7. Fonctionnalités essentielles implémentées

### ✔ Authentification complète
- Formulaire de login
- Stockage sécurisé des mots de passe (hash)
- Redirection personnalisée après connexion
- Protection de toutes les routes internes

---

### ✔ Contrôle d’accès (Étape 19)
Un utilisateur ne peut voir que ses propres données :

- Wallets  
- CryptoAssets  
- Portfolios privés  

Exceptions :
- Les **portfolios publiés** sont accessibles à tous
- L’admin peut tout consulter

Toutes les actions sont sécurisées :
- `show()`, `edit()`, `new()`, `delete()`

---

### ✔ Contextualisation (Étape 20)
- Les pages **index** n’affichent que les données liées au membre connecté
- Méthode `findMemberAssets()` pour filtrer les crypto-actifs
- Les formulaires de portfolio affichent seulement les actifs du membre

---

### ✔ Gestion des images (Étape 17)
- Upload des images
- Renommage + validation
- Stockage dans `public/uploads/crypto_assets/`
- Affichage dans toutes les pages concernées

---

### ✔ ManyToMany Portfolio ↔ CryptoAsset
- Ajout / retrait d’actifs dans un portfolio
- Relation bidirectionnelle cohérente
- Nettoyage automatique lors des suppressions

---

### ✔ Suppression propre (Étape 21)
- Suppression d’un wallet → supprime tous ses crypto-actifs  
- Suppression d’un crypto-actif → supprime proprement toutes les liaisons ManyToMany  
- Zéro scorie en base grâce aux suppressions explicites via les repositories

---

## 8. Dépannage

### Lister les routes
```bash
symfony console debug:router
```

### Valider le schéma Doctrine
```bash
symfony console doctrine:schema:validate
```

### Vider le cache
```bash
symfony console cache:clear
```