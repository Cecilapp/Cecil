<!--
title: "Options du site"
description: "title, baseurl, menus, taxonomies, theme, date, metatags, debug, etc."
date: 2026-03-27
updated: 2026-11-30
-->
# Options du site

Ces options définissent les réglages principaux du site : titre, URL, description, menus, taxonomies, thème, métadonnées, etc.

## title

Titre principal du site.

```yaml
title: "<site title>"
```

## baseline

Description courte (~ 20 caractères).

```yaml
baseline: "<baseline>"
```

## baseurl

URL de base.

```yaml
baseurl: <url>
```

_Exemple :_

```yaml
baseurl: http://localhost:8000/
```

:::important
`baseurl` doit se terminer par un slash final (`/`).
:::

## canonicalurl

Si la valeur est `true`, la fonction [`url()`](../templates/reference/1-functions.fr.md#url) renverra l’URL absolue (`false` par défaut).

```yaml
canonicalurl: <true|false> # false by default
```

## description

Description du site (~ 250 caractères).

```yaml
description: "<description>"
```

## menus

Les menus sont utilisés pour créer des [liens de navigation dans les templates](../templates/2-variables.fr.md#site-menus).

Un menu est une liste d’entrées, chacune définie par un identifiant unique et des propriétés (nom, URL, poids).

```yaml
menus:
  <name>:
    - id: <unique-id>   # unique identifier (required)
      name: "<name>"    # name displayed in templates
      url: <url>        # relative or absolute URL
      weight: <integer> # integer value used to sort entries (lighter first)
```

La configuration est validée à son chargement : une entrée sans `id`, ou une propriété d’un type invalide (par exemple un `weight` non entier), arrête la génération en indiquant le chemin de l’élément invalide.

_Exemple :_

```yaml
menus:
  main:
    - id: about
      name: "About"
      url: /about/
      weight: 1
  footer:
    - id: author
      name: The author
      url: https://arnaudligny.fr
      weight: 99
```

:::info
Un menu `main` est créé automatiquement avec l’entrée de la page d’accueil et les entrées des sections de premier niveau, sauf si elles définissent leur propre variable `menu` (voir la [gestion du contenu](../content/index.fr.md)).
:::

:::tip
Une page peut être ajoutée à un menu en définissant la variable [`menu`](../content/2-front-matter.fr.md#menu) dans son front matter.
:::

### Surcharger une entrée

Une entrée de menu de page peut être surchargée : utilisez l’ID de la page comme `id`.

L’ID d’une entrée de menu de page n’inclut pas le préfixe de langue (par exemple : `docs` pour la page `fr/docs`) : le même `id` cible l’entrée dans toutes les langues.

_Exemple :_

```yaml
menus:
  main:
    - id: index
      name: "My amazing homepage!"
      weight: 1
```

### Désactiver une entrée

Une entrée de menu peut être désactivée avec `enabled: false`.

_Exemple :_

```yaml
menus:
  main:
    - id: about
      enabled: false
```

## taxonomies

Liste des vocabulaires, associant une valeur au pluriel à une valeur au singulier.

```yaml
taxonomies:
  <plural>: <singular>
```

Chaque vocabulaire doit être une chaîne non vide (`disabled` pour désactiver un vocabulaire, par exemple déclaré par un thème).

_Exemple :_

```yaml
taxonomies:
  categories: category
  tags: tag
```

Vous pouvez ensuite utiliser ces vocabulaires dans le [front matter](../content/2-front-matter.fr.md#taxonomie) de votre contenu.

:::warning
Depuis la ++version 8.37.0++, les vocabulaires par défaut `category` et `tag` ont été supprimés. Vous devez les définir dans le fichier de configuration si vous souhaitez les utiliser.
:::

:::tip
Un vocabulaire peut être désactivé avec la valeur spéciale `disabled`. Exemple : `tags: disabled`.
:::

## theme

Thème à utiliser, ou liste de thèmes.

```yaml
theme: <theme> # theme name
# or
theme:
  - <theme1> # theme name
  - <theme2>
```

:::info
Le premier thème surcharge les suivants, et ainsi de suite.
:::

:::info
Un thème peut [requérir d’autres thèmes](../templates/7-extend.fr.md#themes-requis) : ils sont activés avec lui, après les thèmes de la liste.
:::

_Exemples :_

```yaml
theme: hyde
```

```yaml
theme:
  - pwa
  - hyde
```

:::info
Voir les [thèmes sur GitHub](https://github.com/Cecilapp?q=theme#org-repositories) ou la [section thèmes](https://cecil.app/themes/) du site.
:::

## date

Format de date et fuseau horaire.

```yaml
date:
  format: <format>     # date format (optional, `F j, Y` by default)
  timezone: <timezone> # date timezone (optional, local time zone by default)
```

- `format` : spécificateur de format de [date PHP](https://php.net/date)
- `timezone` : voir les [fuseaux horaires](https://php.net/timezones)

_Exemple :_

```yaml
date:
  format: 'j F, Y'
  timezone: 'Europe/Paris'
```

## metatags

Les _metatags_ sont des aides SEO et réseaux sociaux qui peuvent être injectées automatiquement dans le `<head>`, via le template [`partials/metatags.html.twig`](https://github.com/Cecilapp/Cecil/blob/main/resources/layouts/partials/metatags.html.twig).

*[SEO]: Optimisation pour les moteurs de recherche

Ce template ajoute les balises meta suivantes :

- Titre de page + titre du site, ou titre du site + baseline du site
- Description de la page/du site
- Mots-clés de la page/du site
- Auteur de la page/du site
- Directives des robots des moteurs de recherche (_robots_)
- Liens de favicon
- Liens de navigation (premier, précédent, suivant, dernier)
- URL canonique
- Liens alternatifs (ex. : flux RSS, autres langues)
- Liens [`rel=me`](https://developer.mozilla.org/docs/Web/HTML/Reference/Attributes/rel/me)
- [Open Graph](https://ogp.me)
- Identifiant de profil Facebook
- [Twitter/X Card](https://developer.x.com/docs/x-for-websites/cards/guides/getting-started)
- [Balise Fediverse](https://blog.joinmastodon.org/2024/07/highlighting-journalism-on-mastodon/)
- [Dublin Core](https://www.dublincore.org/specifications/dublin-core/dcmi-terms/)
- [Données structurées](https://developers.google.com/search/docs/appearance/structured-data/intro-structured-data) (JSON-LD)

### Options metatags

Cecil utilise le front matter de la page pour alimenter les balises meta, avec repli sur les options du site si nécessaire.

```yaml
title: "Page/Site title"              # used by title meta
description: "Page/Site description"  # used by description meta
tags: [tag1, tag2]                    # used by keywords meta
keywords: [keyword1, keyword2]        # obsolete in page front matter (use `tags`)
author:                               # used by author meta
  name: <name>                          # author name
  url: <url>                            # author URL
  email: <email>                        # author email
image: image.jpg                      # used by Open Graph and social networks cards
canonical:                            # used to override the generated canonical URL
  url: <URL>                            # absolute URL
  title: "<URL title>"                  # optional canonical title
social:                               # used by social networks meta
  twitter:                              # used by Twitter/X Card
    url: <URL>                            # used for `rel=me` link
    site: username                        # site username
    creator: username                     # page author username
  mastodon:                             # used by Mastodon meta
    url: <URL>                            # used for `rel=me` link
    creator: handle                       # page author account
  facebook:                             # used by Facebook meta
    url: <URL>                            # used for `rel=me` link
    id: 123456789                         # Facebook profile ID
    username: username                    # page author username
```

Dans la configuration, `author` (un nom ou une structure), `image` (un chemin ou une URL) et `social` (une liste de réseaux indexés par nom, chacun étant une structure) sont validés au chargement de la configuration : une propriété d’un type invalide arrête la génération en indiquant le chemin de l’élément invalide. Les autres propriétés sont acceptées.

:::tip
Si besoin, `title` et `image` peuvent être surchargés :

```twig
{{ include('partials/metatags.html.twig', {title: 'Custom title', image: 'images/og.png'}) }}
```

`image` accepte un chemin ou un [asset](../assets/index.fr.md).

:::

### Configuration metatags

```yaml
metatags:
  title:                   # title options
    divider: " &middot; "    # string between page title and site title
    only: false              # displays page title only (`false` by default)
    pagination:              # pagination options
      shownumber: true         # displays page number in title (`true` by default)
      label: "Page %s"         # how to display page number (`Page %s` by default)
  robots: "index,follow"   # web crawlers directives (`index,follow` by default)
  favicon:                 # favicon options (set `favicon: false` to disable)
    image: favicon.png       # path to favicon image (`favicon.png` by default)
    sizes:                   # sizes by device
      "icon": [32, 57, 76, 96, 128, 192, 228]  # web browsers
      "shortcut icon": [128, 196]              # Android
      "apple-touch-icon": [120, 152, 180]      # iOS
  navigation: true         # includes previous and next links (`true` by default)
  image: true              # includes image (`true` by default)
  og: true                 # includes Open Graph meta tags (`true` by default)
  articles: "blog"         # articles' section(s): a section or a list of sections (`blog` by default)
  twitter: true            # includes Twitter/X Card meta tags (`true` by default)
  mastodon: true           # includes Mastodon meta tags (`true` by default)
  dc: false                # includes Dublin Core meta tags (`false` by default)
  data: false              # includes JSON-LD structured data (`false` by default), see below for options
```

Ces options sont validées au chargement de la configuration : une option d’un type invalide (par exemple `og: yes`, ou une taille de favicon qui n’est pas un entier) arrête la génération en indiquant le chemin de l’élément invalide. Les autres options (par exemple utilisées par un thème) sont acceptées.

:::info
Les pages dont les directives `robots` (`metatags.robots` dans le front matter, ou l’option de site `metatags.robots` par défaut) contiennent `noindex` sont exclues du sitemap XML.
:::

### Données structurées

Lorsqu’elles sont activées, les données structurées sont ajoutées sous la forme d’un graphe [JSON-LD](https://json-ld.org) d’entités liées ([schema.org](https://schema.org)) :

- `WebSite` et son éditeur (`Organization` ou `Person`)
- `WebPage` (`CollectionPage` pour la page d’accueil, les sections et les pages de taxonomies), sauf pour la page 404
- `BreadcrumbList` : accueil, sections parentes (ou vocabulaire) et page courante
- `BlogPosting` pour les pages de la ou des sections d’articles (voir `metatags.articles`)
- `VideoObject` pour les pages avec une vidéo et une image (utilisée comme vignette)
- `ItemList` des entrées du menu principal

`metatags.data` accepte `true` ou un ensemble d’options :

```yaml
metatags:
  data:
    enabled: true            # enables JSON-LD structured data (`true` if `data` is a map)
    article: BlogPosting     # schema.org type of articles (`BlogPosting` by default, e.g. `NewsArticle`)
    publisher:               # entity that publishes the site
      type: Organization       # `Organization` (default) or `Person` (personal site)
      name: <name>             # site title by default (site author name for a `Person`)
      logo: logo.png           # favicon image (`favicon.png`) by default
      url: <url>               # site URL by default
      sameAs: [<url>, <url>]   # `url` of `social` entries by default
```

Le front matter d’une page peut surcharger certaines options :

```yaml
metatags:
  data:
    enabled: false           # disables structured data for this page
    type: AboutPage          # page type (e.g. `AboutPage`, `ContactPage`, `ProfilePage`, `FAQPage`)
    article: NewsArticle     # article type
```

:::info
L’auteur d’un article est construit à partir de `author` dans le front matter (`name`, `url`, `image`, `title`) et des entrées `social.*.url` de la page. Sans auteur, l’éditeur est utilisé.
:::

:::tip
En [mode debug](#debug), le JSON-LD est indenté pour être lisible (sauf si les fichiers HTML sont [optimisés](10-server.fr.md#optimisation)).
:::

## debug

Active le _mode debug_, utilisé pour afficher des informations de débogage comme des journaux très verbeux, le dump Twig, le profileur Twig, la sourcemap SCSS, etc.

```yaml
debug: true
```

Il existe deux autres façons d’activer le _mode debug_ :

1. Exécuter une commande avec l’option `-vvv`
2. Définir la variable d’environnement `CECIL_DEBUG` à `true`

---
