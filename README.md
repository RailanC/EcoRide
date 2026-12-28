# EcoRide

Application web de covoiturage développée avec Symfony : publication et réservation de trajets, gestion de crédits, avis et incidents.

**Démo en ligne :** https://ecoride-production-cff6.up.railway.app/

## Aperçu
### Ordinateur
<img width="1201" height="720" alt="Capture ordinateur recherche" src="https://github.com/user-attachments/assets/9427a22c-b59c-431d-9823-df81620af572" />
<img width="1208" height="591" alt="Capture ordinateur détail d’un trajet" src="https://github.com/user-attachments/assets/d474ca28-c981-4e96-97a6-d7efb81e2958" />
<img width="1167" height="706" alt="Capture ordinateur profil" src="https://github.com/user-attachments/assets/b7b91eb2-b065-4953-8f04-6a23cbdf1f15" />

### Mobile
<img width="386" height="580" alt="Capture mobile recherche" src="https://github.com/user-attachments/assets/f516cd3d-db85-4558-9904-dd34a88d721d" />
<img width="386" height="628" alt="Capture mobile détail d’un trajet" src="https://github.com/user-attachments/assets/0587d147-358a-41af-9845-d3f8c8b2f4f3" />
<img width="388" height="601" alt="Capture mobile profil" src="https://github.com/user-attachments/assets/8dde4b76-aca7-4d90-9593-b3290259627f" />

## Fonctionnalités

- **Compte** : inscription avec vérification de l’e-mail, connexion, profil et véhicules
- **Trajets** : publication, recherche avec filtres, aperçu de l’itinéraire
- **Réservation** : participation, annulation avec remboursement, historique
- **Après le trajet** : validation par les passagers, avis, incidents et modération

## Technologies

| Domaine | Outils |
|---|---|
| Back-end | PHP 8.4, Symfony 8, Doctrine ORM |
| Base de données | PostgreSQL |
| Front-end | Twig, JavaScript, CSS |
| Services | Symfony Messenger et Mailer, OpenRouteService |
| Tests | PHPUnit |
| Hébergement | Railway |

## Points techniques

- Logique métier dans des services (`src/Service`), séparée des contrôleurs
- Réservation dans une transaction avec verrouillage pessimiste
- Contrôle d’accès par rôles, protection CSRF, mots de passe hachés
- Liens d’annulation signés et e-mails envoyés en asynchrone

## Installation locale

Prérequis : PHP 8.4+, Composer, Symfony CLI, Docker et Node.js/npm.

```bash
git clone https://github.com/RailanC/EcoRide.git
cd EcoRide
composer install
npm install
docker compose up -d
```

Créer un fichier `.env.local` (jamais versionné) avec :

`APP_SECRET`, `DEFAULT_URI`, `DATABASE_URL`, `MESSENGER_TRANSPORT_DSN`, `MAILER_DSN`, `MAILER_FROM_ADDRESS`, `MAILER_FROM_NAME`, `OPENROUTESERVICE_API_KEY`

```bash
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load   # données de démonstration, efface la base
symfony server:start
php bin/console messenger:consume async -vv   # dans un second terminal
```

## Tests

```bash
php bin/phpunit
```

## Auteur

Railan Guimarães, projet réalisé pendant la formation Studi (Développeur Web Full Stack).
