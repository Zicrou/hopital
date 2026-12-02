# Clinique — Dossier patient partagé

Petit MVP Laravel pour gérer des fiches patient et leur historique de consultations. Plusieurs comptes du personnel peuvent consulter les mêmes fiches. Chaque consultation enregistre l’auteur et la date automatiquement. Une correction ajoute une nouvelle version avec son motif, son auteur et son horodatage ; elle ne remplace pas la note d’origine.

## Démarrer en local

Prérequis : PHP 8.3 ou plus récent, Composer, Node.js et npm.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Ouvrir `http://127.0.0.1:8000`.

## Comptes de démonstration

- `dr.ndiaye@hopital.test` — `demo1234!`
- `dr.ba@hopital.test` — `demo1234!`

Les fiches de démonstration sont entièrement fictives. Le seeder peut être relancé sans dupliquer ces comptes ou les consultations de démonstration.

## Ajouter un compte médecin

La création publique de comptes est désactivée. Pour ajouter un utilisateur de démonstration en local :

```bash
php artisan tinker
```

Puis dans Tinker :

```php
App\Models\User::create([
    'name' => 'Dr Prénom Nom',
    'email' => 'medecin@hopital.test',
    'role' => 'doctor',
    'password' => 'mot-de-passe-local',
]);
```

Laravel chiffre le mot de passe grâce au cast du modèle `User`.

## Fonctions incluses

- Recherche de patients par nom ou numéro de dossier ; création d’une fiche avec nom, prénom, date de naissance et coordonnées.
- Ajout de consultations avec observations et prescription ; l’utilisateur connecté devient l’auteur.
- Planification, modification, annulation et suivi des rendez-vous par patient et médecin.
- Rappels vocaux en français 24 h avant un rendez-vous, uniquement si le patient y a consenti.
- Historique chronologique partagé entre les comptes.
- Corrections versionnées : le texte initial, chaque version corrigée, le motif, l’auteur et la date restent consultables.
- Connexion individuelle ; les pages de dossiers sont réservées aux utilisateurs connectés.

## Appels de rappel Twilio

Pour activer les rappels, renseignez dans `.env` les identifiants d’un compte Twilio avec appels sortants et un numéro Twilio compatible voix :

```dotenv
APP_TIMEZONE=Europe/Paris
TWILIO_ACCOUNT_SID=AC...
TWILIO_AUTH_TOKEN=...
TWILIO_FROM_NUMBER=+...
QUEUE_CONNECTION=database
```

Le numéro du patient doit être au format international E.164 (`+` suivi des chiffres). Le personnel doit cocher le consentement au moment de créer ou modifier le rendez-vous. Les rappels sont vérifiés chaque minute par le planificateur et envoyés en file d’attente :

```bash
php artisan schedule:work
php artisan queue:work
```

En production, configurez le cron Laravel (`php artisan schedule:run` chaque minute) et un worker persistant (`php artisan queue:work`). Un compte Twilio d’essai peut limiter les numéros destinataires aux numéros vérifiés. Les appels peuvent entraîner des frais Twilio.

## Périmètre

C’est un prototype de départ, pas un système prêt pour des dossiers médicaux réels. Avant tout usage clinique, il faut notamment définir et appliquer les rôles et autorisations de l’hôpital, fermer les accès de démonstration, renforcer l’audit des consultations, configurer sauvegardes et chiffrement, et faire valider les obligations locales de protection des données de santé.
