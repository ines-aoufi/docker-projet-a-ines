# Band Names Generator

Générateur aléatoire de noms groupes de musique, entièrement conteneurisé avec Docker Compose.

## Table des matières
- [Band Names Generator](#band-names-generator)
  - [Table des matières](#table-des-matières)
  - [Description](#description)
  - [Lancer le projet](#lancer-le-projet)
    - [1) Cloner et configurer l’environnement](#1-cloner-et-configurer-lenvironnement)
    - [2) Démarrer l’environnement de développement](#2-démarrer-lenvironnement-de-développement)
    - [3) Construire l’image pour la production](#3-construire-limage-pour-la-production)
  - [Liens utiles](#liens-utiles)
  - [Sources du projet](#sources-du-projet)


## Description

L’application permet :
- De tester la connexion à MySQL  
- De générer 10 noms aléatoires de groupes via : **The {adjective} {noun}**

Les données sont stockées en base MySQL au démarrage du conteneur.


## Lancer le projet

### 1) Cloner et configurer l’environnement

```bash
cp .env.dist .env
```
Éditer .env selon vos besoins.

### 2) Démarrer l’environnement de développement

```bash
docker compose up --build
```

Le site : http://localhost:8085
Adminer : http://localhost:8086

### 3) Construire l’image pour la production

```bash
docker build -t bandnamesgenerator:1.0.0 -f docker/web/Dockerfile .
```

## Liens utiles

- Documentation Docker Compose
- Documentation image MySQL
- Documentation phpMyAdmin

## Sources du projet

- db/init.sql
- docker/web/Dockerfile
- src/index.php
- .env.dist
- compose.yaml
- README.md