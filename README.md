# 🏨 Hotel AOB - Système de Gestion Hôtelière

Une application professionnelle de gestion hôtelière construite avec **Symfony 7**, offrant une interface moderne, réactive et sécurisée avec une gestion des rôles avancée.

## 🌟 Fonctionnalités principales

### 📊 Tableau de Bord Intelligent
- **Vue Admin/Réception** : Statistiques en temps réel sur l'occupation, les revenus mensuels et les mouvements du jour.
- **État du Parc** : Suivi visuel des chambres (Disponibles, Occupées, Maintenance).
- **Graphiques** : Visualisation de la fréquentation via Chart.js.

### 👥 Gestion des Rôles (RBAC)
- **Administrateur** : Contrôle total sur les utilisateurs, accès aux rapports financiers et paramètres système.
- **Réceptionniste** : Gestion opérationnelle (Chambres, Réservations, Clients, Facturation).
- **Client** : Espace personnel dédié pour consulter l'historique des séjours et les factures.

### 🛏️ Gestion Opérationnelle
- **Chambres** : Gestion par type (Simple, Double, Suite) et par étage.
- **Réservations** : Système complet d'enregistrement avec calcul automatique des montants.
- **Facturation** : Génération de factures liées aux réservations et suivi des paiements.

---

## 🚀 Installation et Configuration

### Pré-requis
- PHP 8.2 ou supérieur
- Composer
- MySQL ou MariaDB
- Symfony CLI (optionnel mais recommandé)

### Étapes d'installation

1. **Extraction / Clonage**
   ```bash
   # Extraire l'archive ou cloner le projet
   ```

2. **Installation des dépendances**
   ```bash
   composer install
   ```

3. **Configuration de la base de données**
   Modifier le fichier `.env` à la racine :
   ```env
   DATABASE_URL="mysql://USER:PASSWORD@127.0.0.1:3306/hotel_aob_sf?serverVersion=8.0&charset=utf8mb4"
   ```

4. **Initialisation de la base de données**
   ```bash
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate
   ```

5. **Lancement du serveur**
   ```bash
   symfony serve
   # OU
   php -S localhost:8000 -t public
   ```

6. **Initialisation des comptes de test**
   Visitez la page suivante pour créer les comptes de démonstration :
   `http://localhost:8000/seed-test-user`

---

## 🔑 Identifiants de Test

| Rôle | Email | Mot de passe |
| :--- | :--- | :--- |
| **Admin** | admin@hotel.com | password |
| **Réception** | recep@hotel.com | password |
| **Client** | jean@email.com | password |

---

## 🛠️ Stack Technique
- **Backend** : Symfony 7.x / PHP 8.2
- **Database** : Doctrine ORM / MySQL
- **Frontend** : Twig, CSS3 (Modern Glassmorphism), JavaScript (Vanilla)
- **Charts** : Chart.js

---
*Développé avec ❤️ pour une expérience hôtelière premium.*
