# Astral Cuisine

Thème WordPress premium pour `astral-cuisine.fr`.

## Aperçu

Astral Cuisine est une landing page WordPress éditable avec Gutenberg, pensée pour un univers cuisine lumineux, premium et subtil.

Le projet inclut :

- un thème WordPress complet dans `themes/astral-cuisine`
- une landing page découpée en sections et template-parts
- des patterns Gutenberg
- un loader `Orbital Kitchen Reveal`
- une section Conseils alimentée par les articles WordPress
- une configuration Docker locale

## Démarrage Local

```bash
cp .env.example .env
docker compose up -d
```

WordPress est ensuite disponible par défaut sur :

```text
http://localhost:8096
```

## Structure

```text
themes/astral-cuisine/
  assets/
  patterns/
  template-parts/
  functions.php
  front-page.php
  style.css
  theme.json
```

## Edition WordPress

La page d'accueil est éditable depuis l'admin WordPress via Gutenberg. Les articles affichés dans la section Conseils sont les derniers articles publiés.

## Plugins Recommandés

- Yoast SEO
- Easy WP SMTP

Les identifiants SMTP et les emails de réception doivent être configurés dans l'admin WordPress, pas dans le dépôt Git.
