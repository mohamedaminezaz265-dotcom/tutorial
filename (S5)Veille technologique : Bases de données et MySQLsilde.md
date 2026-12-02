# Veille technologique : Bases de données et MySQL

**Auteur :** Mohamed Amine Zaz  
**Session :** S5  
**Préparé pour :** S6 — Persistance des données et MySQL

## Présentation

**Lien Google Slides :** [presentation](https://docs.google.com/presentation/d/1LZIDoRS2RAQndgVSvdz4eWJpzj_ZV0MZthAWnMBwhK4/edit?usp=sharing)

## 1. Définition

MySQL est un Système de Gestion de Base de Données Relationnelle (SGBDR) qui permet de stocker, organiser et gérer des données dans des tables reliées entre elles.

## 2. Problème technique résolu

Dans une application Blog, stocker les articles uniquement dans des variables PHP ou dans la RAM pose un problème : ces données sont temporaires et peuvent être perdues lorsque le programme s'arrête.

MySQL permet de conserver les données de manière persistante dans une base de données, même après le redémarrage du serveur.

## 3. Les trois mots-clés

- **SGBDR — MySQL :** organise les données dans des tables relationnelles.
- **SQL :** langage permettant de lire, ajouter, modifier et supprimer les données.
- **PDO :** extension PHP permettant de se connecter à une base de données et d'exécuter des requêtes préparées pour réduire les risques d'injection SQL.

## Conclusion

MySQL permet de passer d'un stockage temporaire à une gestion persistante et structurée des données dans notre application Blog.
