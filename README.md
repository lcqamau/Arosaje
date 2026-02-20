<p align="center">
  <img src="./assets/icon.png" alt="Arosaje Logo" width="120" height="120" style="border-radius: 24px;" />
</p>

<h1 align="center">🌿 Arosaje</h1>

<p align="center">
  <em>La communauté qui prend soin de vos plantes quand vous n'êtes pas là.</em>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/React_Native-0.73-61DAFB?style=for-the-badge&logo=react&logoColor=white" alt="React Native" />
  <img src="https://img.shields.io/badge/Expo-50-000020?style=for-the-badge&logo=expo&logoColor=white" alt="Expo" />
  <img src="https://img.shields.io/badge/Symfony-6.4-000000?style=for-the-badge&logo=symfony&logoColor=white" alt="Symfony" />
  <img src="https://img.shields.io/badge/API_Platform-3.2-38A3A5?style=for-the-badge" alt="API Platform" />
  <img src="https://img.shields.io/badge/JWT-Auth-F7B731?style=for-the-badge&logo=jsonwebtokens&logoColor=white" alt="JWT" />
  <img src="https://img.shields.io/badge/WebSocket-Ratchet-8E44AD?style=for-the-badge" alt="WebSocket" />
</p>

---

## 📖 À propos

**Arosaje** est une application mobile communautaire dédiée à l'entraide autour des plantes d'intérieur et d'extérieur. Vous partez en vacances et personne n'est disponible pour arroser vos plantes ? Arosaje vous met en relation avec des voisins de confiance prêts à s'en occuper. Postez une annonce, consultez une carte interactive, et échangez en temps réel grâce au chat intégré.

---

## ✨ Fonctionnalités

| Fonctionnalité | Description |
|---|---|
| 🌱 **Catalogue de plantes** | Gérez votre collection personnelle de plantes avec photos et descriptions |
| 📢 **Annonces** | Publiez et consultez des annonces de garde de plantes |
| 🗺️ **Carte interactive** | Retrouvez les annonces proches de chez vous sur une carte |
| 💬 **Chat en temps réel** | Échangez via WebSocket avec d'autres utilisateurs |
| 📷 **Galerie photo** | Ajoutez des photos depuis votre galerie ou votre appareil photo |
| 🔐 **Authentification JWT** | Connexion et inscription sécurisées |
| 👤 **Profil utilisateur** | Gérez vos informations personnelles |

---

## 🏗️ Architecture

Le projet est structuré en deux parties indépendantes :

```
arosaje/
├── ArosajeNative/front/   # 📱 Application mobile (React Native / Expo)
└── ArosajeBack/           # ⚙️  API REST (Symfony 6.4 / API Platform)
```

### 📱 Frontend — React Native (Expo)

```
front/
├── src/
│   ├── screens/           # Écrans principaux (Home, Plantes, Map, Profil…)
│   ├── components/        # Composants réutilisables
│   ├── navigation/        # Configuration React Navigation
│   └── services/          # Appels API (Axios)
├── assets/                # Icônes, splash screen
└── App.js                 # Point d'entrée
```

### ⚙️ Backend — Symfony 6.4

```
ArosajeBack/
├── src/
│   ├── Entity/            # User, Plante, Annonce, Chat, Photo
│   ├── Controller/        # Contrôleurs REST
│   ├── Repository/        # Accès base de données (Doctrine ORM)
│   ├── ApiResource/       # Ressources exposées via API Platform
│   ├── WebSocket/         # Serveur WebSocket (Ratchet)
│   └── EventListener/     # Écouteurs d'événements
├── migrations/            # Migrations Doctrine
└── config/                # Configuration des bundles
```

---

## 🚀 Installation & Lancement

### Prérequis

- **Node.js** ≥ 18 & **npm**
- **PHP** ≥ 8.1 & **Composer**
- **Docker** & **Docker Compose** (optionnel mais recommandé)
- **Expo CLI** (`npm install -g expo-cli`)

---

### 📱 Frontend

```bash
# Accéder au dossier frontend
cd ArosajeNative/front

# Installer les dépendances
npm install

# Lancer l'application
npm start          # Démarrer Expo (scanner le QR code avec Expo Go)
npm run android    # Lancer sur un émulateur Android
npm run ios        # Lancer sur un simulateur iOS
npm run web        # Lancer dans le navigateur
```

---

### ⚙️ Backend

```bash
# Accéder au dossier backend
cd ArosajeBack

# Installer les dépendances PHP
composer install

# Configurer les variables d'environnement
cp .env .env.local
# → Modifier DATABASE_URL, JWT_SECRET, etc.

# Créer la base de données et appliquer les migrations
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate

# Lancer le serveur de développement
symfony server:start

# (Optionnel) Lancer via Docker
docker compose up -d
```

---

## 🛠️ Stack technique

### Frontend
| Technologie | Rôle |
|---|---|
| React Native `0.73` | Framework mobile cross-platform |
| Expo `50` | Toolchain & build |
| React Navigation `6` | Navigation entre écrans |
| Axios | Requêtes HTTP vers l'API |
| Firebase | Stockage des images |
| SWR | Cache & synchronisation des données |
| AsyncStorage | Persistance du token JWT |
| react-native-paper | Composants UI Material Design |
| Moment.js | Gestion des dates |

### Backend
| Technologie | Rôle |
|---|---|
| Symfony `6.4` | Framework PHP |
| API Platform `3.2` | Génération automatique de l'API REST |
| Doctrine ORM | Accès et gestion de la base de données |
| Lexik JWT Bundle | Authentification par token JWT |
| Ratchet | Serveur WebSocket pour le chat temps réel |
| Nelmio CORS | Gestion des headers CORS |
| PHPUnit | Tests unitaires |

---

## 🔌 API

L'API REST est auto-documentée grâce à **API Platform**. Une fois le serveur lancé, la documentation interactive est disponible à :

```
http://localhost:8000/api
```

### Principales ressources

| Ressource | Endpoint | Description |
|---|---|---|
| 🔐 Auth | `POST /api/login_check` | Obtenir un token JWT |
| 👤 Users | `/api/users` | Gestion des utilisateurs |
| 🌱 Plantes | `/api/plantes` | CRUD des plantes |
| 📢 Annonces | `/api/annonces` | CRUD des annonces |
| 💬 Chats | `/api/chats` | Messages du chat |
| 📷 Photos | `/api/photos` | Gestion des photos |

---

## 📱 Écrans de l'application

- **Login / Register** — Connexion et création de compte sécurisés
- **Home** — Fil d'annonces disponibles dans votre zone
- **Plantes** — Votre catalogue de plantes personnelles
- **Ajouter** — Création d'une annonce ou ajout d'une plante
- **Map** — Carte interactive des annonces géolocalisées
- **Profil** — Gestion de votre compte et de vos informations

---

## 🤝 Contribuer

Les contributions sont les bienvenues ! Pour contribuer :

1. Forkez le projet
2. Créez une branche pour votre fonctionnalité (`git checkout -b feature/ma-fonctionnalite`)
3. Committez vos changements (`git commit -m 'feat: ajout de ma fonctionnalité'`)
4. Poussez votre branche (`git push origin feature/ma-fonctionnalite`)
5. Ouvrez une **Pull Request**

---

## 📄 Licence

Ce projet est sous licence **propriétaire** — tous droits réservés.

---

<p align="center">
  Fait avec 💚 pour les amoureux des plantes
</p>
