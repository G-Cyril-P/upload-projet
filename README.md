# Projet Upload de Fichiers — PHP/HTML

## Structure du projet

```
upload-projet/
├── index.php       ← Page 1 : Formulaire d'upload
├── upload.php      ← Page 2 : Traitement PHP + résultat
├── uploads/        ← Dossier créé automatiquement au premier envoi
└── README.md
```

## Fonctionnalités

| Fonctionnalité | Détail |
|---|---|
| Formulaire HTML | Bouton « Parcourir ses documents » + bouton « Envoyer » |
| Glisser-déposer | Zone drag & drop sur la page d'accueil |
| Restriction de formats | PDF, JPG, JPEG, PNG, GIF, DOC, DOCX |
| Vérification MIME | Contrôle côté serveur du vrai type de fichier |
| Taille max | 10 Mo |
| Nommage sécurisé | Nom unique généré côté serveur (`uniqid`) |
| Page de résultat | Succès ✅ ou erreur ❌ avec message explicite |
| Retour formulaire | Bouton « Déposer un autre fichier » |

## Déploiement sur votre espace

1. **Copier** les fichiers `index.php` et `upload.php` à la racine de votre hébergement (via FTP ou panneau de contrôle).
2. **Créer** le dossier `uploads/` sur le serveur et lui donner les droits **755**.
3. Accéder à votre site via `http://votre-domaine.fr/index.php`.

> **Important** : votre hébergeur doit avoir PHP activé (PHP 7.4+ recommandé) et l'extension `fileinfo` activée (activée par défaut sur la plupart des hébergeurs).

## Tester en local

Vous avez besoin d'un serveur PHP local (WAMP, XAMPP, Laragon, ou PHP intégré) :

```bash
# Depuis le dossier du projet
php -S localhost:8000
```

Puis ouvrir : [http://localhost:8000](http://localhost:8000)
