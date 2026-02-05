# Gestion des Commandes - Laravel Many-to-Many

Application de gestion des commandes développée avec Laravel, illustrant la relation **Many-to-Many** entre les commandes et les produits.

## Contexte pédagogique

Ce projet est réalisé dans le cadre du **TP Many-to-Many** du module **Développer en Backend** de la formation **Développement Digital - Web Full Stack** à l'**ISTA Inzegane** (OFPPT).

## Objectifs pédagogiques

- Comprendre et manipuler une relation Many-to-Many
- Créer des migrations avec table pivot
- Définir des relations Eloquent (belongsToMany)
- Implémenter les opérations CRUD complètes
- Gérer les attributs pivot (quantité, prix)
- Utiliser les méthodes attach, detach, sync

## Architecture de la base de données

```
Client 1 ──── * Commande * ──── * Produit
                |
        commande_produit (pivot)
        - commande_id
        - produit_id
        - quantité
        - prix
        - total_ligne
```

## Modèles et Relations

### Client
- `hasMany(Commande::class)` - Un client a plusieurs commandes

### Produit
- `belongsToMany(Commande::class)->withPivot('quantite', 'prix', 'total_ligne')` - Un produit peut être dans plusieurs commandes

### Commande
- `belongsTo(Client::class)` - Une commande appartient à un client
- `belongsToMany(Produit::class)->withPivot('quantite', 'prix', 'total_ligne')` - Une commande contient plusieurs produits

## Fonctionnalités

### Gestion des Commandes
- ✅ Création de commandes avec sélection multiple de produits
- ✅ Affichage détaillé avec tous les produits associés
- ✅ Modification des informations générales
- ✅ Suppression avec soft delete
- ✅ Gestion du statut (brouillon → validée → livrée → clôturée)
- ✅ Annulation de commande avec remise en stock

### Gestion des Produits dans les Commandes (Many-to-Many)
- ✅ Ajouter un produit à une commande (`attach`)
- ✅ Modifier quantité/prix d'un produit (`updateExistingPivot`)
- ✅ Supprimer un produit de la commande (`detach`)
- ✅ Synchroniser tous les produits (`sync`)
- ✅ Calcul automatique des totaux (HT, TVA, TTC)

### Filtres et Recherche
- ✅ Filtrer par client, statut, date, montant
- ✅ Recherche avancée multi-critères
- ✅ Pagination des résultats

### Exports
- ✅ Export Excel/CSV des commandes
- ✅ Génération PDF (facture/bon de commande)
- ✅ Version imprimable

### Historique
- ✅ Suivi des changements de statut
- ✅ Timeline des événements

## Installation

### Prérequis
- PHP >= 8.1
- Composer
- MySQL ou MariaDB
- Node.js & NPM (optionnel)

### Étapes d'installation

1. **Cloner le projet**
```bash
cd laravel-commande-app
```

2. **Installer les dépendances**
```bash
composer install
```

3. **Configurer l'environnement**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configurer la base de données**
Modifiez le fichier `.env` avec vos informations de connexion :
```
DB_DATABASE=laravel_commandes
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

5. **Créer la base de données**
```bash
mysql -u root -p -e "CREATE DATABASE laravel_commandes;"
```

6. **Exécuter les migrations**
```bash
php artisan migrate
```

7. **Remplir la base de données (seeders)**
```bash
php artisan db:seed
```

8. **Lancer le serveur de développement**
```bash
php artisan serve
```

Accédez à l'application : http://localhost:8000

## Utilisation

### Navigation rapide

| Page | URL | Description |
|------|-----|-------------|
| Commandes | `/commandes` | Liste des commandes avec filtres |
| Nouvelle commande | `/commandes/create` | Créer une commande |
| Produits | `/produits` | Gestion du catalogue |
| Clients | `/clients` | Gestion des clients |

### Flux de travail typique

1. **Créer des clients** dans la section Clients
2. **Créer des produits** dans la section Produits
3. **Créer une commande** :
   - Sélectionner un client
   - Ajouter des produits avec quantités
   - La commande est créée en statut "brouillon"
4. **Valider la commande** pour la verrouiller
5. **Marquer comme livrée** après livraison
6. **Clôturer** la commande terminée

## Méthodes Many-to-Many utilisées

### Dans le modèle Commande

```php
// Ajouter un produit
$commande->produits()->attach($produitId, [
    'quantite' => 2,
    'prix' => 50.00,
    'total_ligne' => 100.00
]);

// Modifier un produit
$commande->produits()->updateExistingPivot($produitId, [
    'quantite' => 5
]);

// Supprimer un produit
$commande->produits()->detach($produitId);

// Synchroniser (remplace tous les produits)
$commande->produits()->sync([
    1 => ['quantite' => 2, 'prix' => 50],
    2 => ['quantite' => 1, 'prix' => 120]
]);

// Accéder aux données pivot
foreach ($commande->produits as $produit) {
    echo $produit->pivot->quantite;
    echo $produit->pivot->prix;
}
```

## Structure du projet

```
laravel-commande-app/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── CommandeController.php    # Contrôleur principal avec toutes les méthodes
│   │       ├── ProduitController.php
│   │       └── ClientController.php
│   └── Models/
│       ├── Commande.php                  # Modèle avec relations Many-to-Many
│       ├── Produit.php
│       └── Client.php
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000001_create_clients_table.php
│   │   ├── 2024_01_01_000002_create_produits_table.php
│   │   ├── 2024_01_01_000003_create_commandes_table.php
│   │   └── 2024_01_01_000004_create_commande_produit_table.php  # Table pivot
│   └── seeders/
│       ├── ClientSeeder.php
│       ├── ProduitSeeder.php
│       └── CommandeSeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── commandes/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   ├── show.blade.php
│       │   ├── history.blade.php
│       │   ├── print.blade.php
│       │   └── pdf.blade.php
│       ├── produits/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   └── show.blade.php
│       └── clients/
│           ├── index.blade.php
│           ├── create.blade.php
│           ├── edit.blade.php
│           └── show.blade.php
└── routes/
    └── web.php
```

## API Routes

Toutes les routes sont définies dans `routes/web.php` :

```php
// CRUD Commandes
GET    /commandes              -> index()
GET    /commandes/create       -> create()
POST   /commandes              -> store()
GET    /commandes/{id}         -> show()
GET    /commandes/{id}/edit    -> edit()
PUT    /commandes/{id}         -> update()
DELETE /commandes/{id}         -> destroy()

// Gestion des produits (Many-to-Many)
POST   /commandes/{id}/produits              -> addProduit()
PUT    /commandes/{id}/produits/{produitId}  -> updateProduit()
DELETE /commandes/{id}/produits/{produitId}  -> removeProduit()
POST   /commandes/{id}/sync-produits         -> syncProduits()

// Statuts
POST   /commandes/{id}/validate  -> validate()
POST   /commandes/{id}/cancel    -> cancel()
POST   /commandes/{id}/deliver   -> deliver()
POST   /commandes/{id}/close     -> close()

// Exports
GET    /commandes/{id}/export-pdf  -> exportPdf()
GET    /commandes/export-excel     -> exportExcel()
GET    /commandes/{id}/print       -> print()
```

## Screenshots

L'application comprend une interface moderne avec Bootstrap 5 :
- Design responsive
- Tableaux avec tri et pagination
- Formulaires avec validation
- Badges de statut colorés
- Actions contextuelles

## Auteur

Développé dans le cadre du TP Many-to-Many - OFPPT ISTA Inzegane

## Licence

Ce projet est open source et disponible sous la licence MIT.
