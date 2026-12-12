<!--
title: "Pages"
description: "Dossier des pages, tri, pagination, chemins, corps, pages par défaut, générateurs, etc."
date: 2026-03-27
updated: 2026-12-12
-->
# Pages

Ces options contrôlent la façon dont les pages sont chargées, triées, paginées, routées et générées.

## pages.dir

Répertoire source des pages (`pages` par défaut).

```yaml
pages:
  dir: pages
```

## pages.ext

Extensions des fichiers de pages.

```yaml
pages:
  ext: [md, markdown, mdown, mkdn, mkd, text, txt]
```

## pages.exclude

Répertoires, chemins et noms de fichiers à exclure (accepte les globs, les chaînes et les expressions régulières).

```yaml
pages:
  exclude: ['vendor', 'node_modules', '*.scss', '/\.bck$/']
```

## pages.prefix.separator

Liste des caractères utilisés comme séparateur entre un préfixe de nom de fichier (`date` ou `weight`) et le slug.

```yaml
pages:
  prefix:
    separator: ['-', '_']
```

## pages.sortby

Méthode de tri par défaut des collections.

```yaml
pages:
  sortby: date # `date`, `updated`, `title` ou `weight`
  # ou
  sortby:
    variable: date    # `date`, `updated`, `title` ou `weight`
    desc_title: false # tri par titre décroissant
    reverse: false    # inverse l’ordre de tri
```

## pages.pagination

La pagination est disponible pour les pages de liste (_type_ `homepage`, `section` ou `term`).

```yaml
pages:
  pagination:
    max: 5     # nombre maximum d’entrées par page
    path: page # chemin de la page paginée
```

### Désactiver la pagination

La pagination peut être désactivée :

```yaml
pages:
  pagination: false
```

Ou :

```yaml
pages:
  pagination:
    enabled: false
```

:::tip
Lorsque la pagination est désactivée globalement, une page de liste peut tout de même l’activer dans son [front matter](../content/1-pages.fr.md#pagination) avec `pagination.enabled: true`.
:::

## pages.paths

Applique un [`path`](../content/2-front-matter.fr.md#variables-predefinies) personnalisé à toutes les pages d’une **_section_**.

```yaml
pages:
  paths:
    - section: <section’s ID>
      path: <path of pages>
```

### Variables de chemin

- `:year`
- `:month`
- `:day`
- `:section`
- `:slug`

_Exemple :_

```yaml
pages:
  paths:
    - section: Blog
      path: :section/:year/:month/:day/:slug # ex. : /blog/2020/12/01/my-post/
# localized
languages:
  - code: fr
    name: Français
    locale: fr_FR
    config:
      pages:
        paths:
          - section: Blog
            path: blogue/:year/:month/:day/:slug # ex. : /blogue/2020/12/01/mon-billet/
```

## pages.frontmatter

Format du front matter des pages (`yaml` par défaut, accepte aussi `ini`, `toml` et `json`).

```yaml
pages:
  frontmatter: yaml
```

## pages.validation

Comportement lorsque le front matter d’une page ne respecte pas son [schéma](#pages-schema) :

- `warning` : journalise un avertissement et conserve la page ;
- `error` (par défaut) : journalise une erreur et ignore la page ;
- `strict` : le build échoue ;
- `false` : désactive la validation.

```yaml
pages:
  validation: error
```

Pour contrôler les pages avec leurs schémas sans construire le site, lancer [`cecil doctor:frontmatter`](../commands/5-doctor.fr.md#doctor-frontmatter).

:::info
Les [variables prédéfinies](../content/2-front-matter.fr.md#variables-predefinies) (`date`, `menu`, `schedule`, `output`, etc.) sont toujours contrôlées par un schéma interne, même sans `pages.schema`.
:::

## pages.schema

Schémas du front matter, par _Section_ ou par [page](#schema-dune-page) (`*` s’applique à toutes les pages).

Les schémas peuvent aussi être écrits dans le [dossier `schemas`](#repertoire-des-schemas), un fichier par _Section_ ou par page.

Chaque variable est définie par son type, ou par un ensemble de règles :

| Règle         | Description                                                                                                                                 |
| ------------- | ------------------------------------------------------------------------------------------------------------------------------------------- |
| `type`        | `string`, `int`, `number`, `bool`, `date`, `list`, `map`, `scalar` ou `mixed` (par défaut).                                                 |
| `required`    | La variable doit être définie (`false` par défaut).                                                                                         |
| `enum`        | Liste des valeurs autorisées.                                                                                                               |
| `pattern`     | Expression régulière que la valeur doit respecter (`string` et `scalar`).                                                                   |
| `min`         | Valeur (`int`, `number`), longueur (`string`) ou nombre d’éléments (`list`, `map`) minimum.                                                 |
| `max`         | Valeur (`int`, `number`), longueur (`string`) ou nombre d’éléments (`list`, `map`) maximum.                                                 |
| `items`       | Type ou définition des éléments d’une `list` (voir [listes et maps](#listes-et-maps)).                                                      |
| `fields`      | Définitions des variables d’une `map` (voir [listes et maps](#listes-et-maps)).                                                             |
| `default`     | Valeur appliquée lorsque la variable n’est pas définie.                                                                                     |
| `when`        | Condition sur les valeurs d’autres variables de la même map (voir [variables conditionnelles](#variables-conditionnelles)).                 |
| `format`      | Ce que contient une `string` : `text`, `markdown`, `url`, `email` ou `path` (voir [description des variables](#description-des-variables)). |
| `label`       | Nom de la variable, pour les outils qui éditent le front matter.                                                                            |
| `description` | Texte d’aide de la variable, pour les outils qui éditent le front matter.                                                                   |

```yaml
pages:
  schema:
    '*':
      title:
        type: string
        required: true
    blog:
      author: string # raccourci de type
      rating:
        type: int
        min: 1
        max: 5
      category:
        type: string
        enum: [news, tutorial]
        default: news
      tags:
        type: list
        items: string
        max: 5
```

La longueur d’une chaîne (règles `min` et `max`) est comptée en caractères, et non en octets.

:::info
Les schémas sont ouverts : les variables non déclarées sont autorisées. Les variables d’une section surchargent celles de `*`, et celles d’une page surchargent les deux. Une variable facultative peut être vide (`null`).
:::

### Listes et maps

La structure d’une `map` et des éléments d’une `list` peut être validée, à toute profondeur :

- `fields` : définitions des variables d’une `map`, avec la même syntaxe que les variables d’une page (raccourci de type ou ensemble de règles, `fields` et `items` compris). Comme une page, une map est ouverte : les variables non déclarées sont autorisées.
- `items` : le type des éléments (`items: string`), ou la définition des éléments (`items: {type: map, fields: …}`).

Portée des règles :

- Avec un type d’éléments (`items: string`), les règles `enum` et `pattern` de la liste s’appliquent à ses éléments.
- Avec une définition d’éléments, seules les règles de cette définition s’appliquent aux éléments (`min` et `max` de la définition s’appliquent à chaque élément : longueur d’une chaîne, valeur d’un nombre, etc.). Un élément ne peut pas être vide (`null`), sauf avec `items: mixed`, et les règles `required` et `default` ne s’appliquent pas aux éléments.
- Les règles `min` et `max` d’une liste s’appliquent à son nombre d’éléments.
- Une `map` avec `fields` n’accepte pas les règles `min`, `max`, `enum` et `pattern` (sans `fields`, `min` et `max` s’appliquent à son nombre de variables).
- La valeur `default` d’une variable d’une map est appliquée lorsque la map est définie mais pas la variable (une map absente n’est pas créée), y compris dans chaque élément d’une liste.

Exemple : chaque image d’une illustration doit avoir un nom de fichier et un texte alternatif d’au moins 20 caractères.

```yaml
pages:
  schema:
    illustrations:
      description: {type: string, required: true}
      images:
        type: list
        min: 1
        items:
          type: map
          fields:
            file: {type: string, required: true, pattern: '^[\w-]+\.(png|jpe?g|gif|webp)$'}
            alt: {type: string, required: true, min: 20}
```

Une erreur donne le chemin de la variable invalide, à partir de `0` pour le premier élément d’une liste : `The mandatory variable 'images › 1 › alt' is missing.` (texte alternatif de la deuxième image).

### Variables conditionnelles

La règle `when` n’autorise une variable que lorsque d’autres variables de la même map (ou de la page) ont les valeurs indiquées :

- `when: {type: links}` : la variable n’est autorisée que si `type` vaut `links` ;
- `when: {type: [links, gallery]}` : seulement si `type` vaut `links` ou `gallery` ;
- `when: {type: links, featured: true}` : seulement si les deux conditions sont remplies.

Comportement :

- Si la variable est définie (non `null` : une liste ou une chaîne vide est définie) alors que la condition n’est pas remplie, la validation échoue : ``The variable 'blocks › 2 › items' is allowed only when `type` is `links`.``
- La règle `required` ne s’applique que lorsque la condition est remplie, et la valeur `default` n’est appliquée que lorsque la condition est remplie.
- La condition ne porte que sur les autres variables de la même map (ou sur les variables de la page, pour une variable de la page), telles que définies dans le front matter : une variable absente ou vide (`null`) ne la remplit pas, et les valeurs `default` des autres variables ne sont pas prises en compte. Les valeurs sont comparées strictement (`1` n’est pas `'1'`), sauf les chaînes booléennes (`yes`, `no`, `true`, `false`, `on`, `off`), qui valent des booléens.
- La règle `when` n’est pas autorisée sur la définition des éléments d’une liste (`items: {…}`) : elle s’applique aux variables d’une map.
- Les conditions d’une map sont vérifiées une fois ses variables valides : une erreur de condition peut apparaître après la correction des autres erreurs de la map.

Exemple : les blocs de la page d’accueil, chacun rendu par son propre template ; seuls les blocs `links` acceptent `items` et `options`.

```yaml
pages:
  schema:
    index:
      blocks:
        type: list
        items:
          type: map
          fields:
            type: {type: string, required: true, enum: [content, links, social]}
            items:
              type: list
              when: {type: links}
              required: true # obligatoire pour les blocs `links` uniquement
              items: {type: map, fields: {title: string, url: {type: string, format: url}}}
            options:
              type: map
              when: {type: links}
              fields: {columns: int}
```

Les outils qui éditent le front matter peuvent s’appuyer sur la règle `when` pour n’afficher que les variables pertinentes.

### Schéma d’une page

Une clé de `pages.schema` peut aussi être une page, pour les pages qui ont leurs propres variables (une page d’accueil, un CV, etc.). La clé est l’identifiant de la page, sans sa langue : le chemin de son fichier dans le dossier des pages, sans préfixe, langue ni extension.

| Fichier                   | Clé          |
| ------------------------- | ------------ |
| `index.md`                | `index`      |
| `cv.md`, `cv.en.md`       | `cv`         |
| `1-Mon projet.md`         | `mon-projet` |
| `blog/2024-05-01_post.md` | `blog/post`  |
| `blog/index.md`           | `blog/index` |

Les variables sont celles de `*`, puis de la section de la page, puis de la page : les dernières surchargent les autres.

```yaml
pages:
  schema:
    blog:        # pages de la section « blog »
      author: {type: string, required: true}
    blog/index:  # index de la section « blog »
      intro: string
    cv:          # page « cv.md », et ses traductions
      skills:
        type: list
        items:
          type: map
          fields:
            name: {type: string, required: true}
            level: {type: int, min: 0, max: 100}
```

:::info
Le schéma d’une section s’applique à ses pages, pas à son index (`blog/index.md`), qui a sa propre clé (`blog/index`).
:::

### Description des variables

Les règles `format`, `label` et `description` décrivent une variable aux outils qui éditent le front matter (par exemple, [Cecil Desktop](https://desktop.cecil.app) construit son formulaire à partir du schéma). Elles sont acceptées sur toute variable, y compris dans `fields` et `items`.

`format` indique ce que contient une `string` :

| Format     | Description                                                             |
| ---------- | ----------------------------------------------------------------------- |
| `text`     | Texte de plusieurs lignes.                                              |
| `markdown` | Texte de plusieurs lignes, rendu en Markdown par le template.           |
| `url`      | URL absolue (`https://cecil.app`) : validée.                            |
| `email`    | Adresse e-mail : validée.                                               |
| `path`     | Chemin d’un fichier du site (asset ou fichier statique) : non contrôlé. |

```yaml
pages:
  schema:
    cv:
      intro:
        type: string
        format: markdown
        label: Introduction
        description: Affichée sous le titre de la page.
      website: {type: string, format: url}
      photo: {type: string, format: path, label: Photo}
```

`label` et `description` n’ont aucun effet sur la validation, pas plus que les formats `text`, `markdown` et `path`.

### Répertoire des schémas

Plutôt que dans la configuration, les schémas peuvent être écrits dans le dossier `schemas`, à la racine du site : un fichier YAML (`.yml` ou `.yaml`) par clé de `pages.schema`, chargé automatiquement.

```plaintext
<monsiteweb>
├─ pages
└─ schemas
   ├─ _all.yml        <- '*' : toutes les pages
   ├─ blog.yml        <- section « blog »
   ├─ cv.yml          <- page « cv.md »
   ├─ index.yml       <- page d’accueil
   └─ blog
      └─ index.yml    <- page « blog/index.md » (clé « blog/index »)
```

- Le chemin d’un fichier dans le dossier, sans son extension, est la clé du schéma : une _Section_, ou une [page](#schema-dune-page) (`schemas/blog/billet-1.yml` est le schéma de la page `blog/billet-1`).
- Le schéma de toutes les pages (`*`) est le fichier `_all.yml`.
- Une clé ne peut pas avoir deux fichiers (`blog.yml` et `blog.yaml`) : c’est une erreur.
- Un fichier contient directement les variables, comme sous `pages.schema.<clé>`, et un fichier vide est un schéma vide.

```yaml
# schemas/cv.yml
sections:
  label: Sections
  type: list
  items:
    type: map
    fields:
      title: {type: string, required: true}
      text: {type: string, format: markdown}
```

équivaut à :

```yaml
pages:
  schema:
    cv:
      sections:
        # …
```

Chaque fichier est validé au chargement de la configuration : une erreur donne le nom du fichier et le chemin de la variable invalide dans ce fichier (ex. `Invalid schema file "schemas/cv.yml"`). Comme dans `pages.schema`, un fichier dont la clé ne correspond à aucune _Section_ ni à aucune page est ignoré.

Un [thème](../templates/7-extend.fr.md#theme) peut aussi avoir un dossier `schemas`, pour les variables attendues par ses templates. Les schémas sont fusionnés de la plus faible à la plus forte priorité :

1. dossiers `schemas` des thèmes (un thème surcharge les thèmes qui le suivent dans la liste) ;
2. `pages.schema` du `config.yml` des thèmes (un thème surcharge les thèmes qui le suivent dans la liste) ;
3. dossier `schemas` du site ;
4. `pages.schema` de la configuration du site.

Pour une même clé, les variables sont fusionnées une à une, à chaque niveau et entre thèmes : la définition d’une variable remplace entièrement sa définition précédente (ses règles ne sont pas fusionnées et les listes `enum` ne sont pas cumulées), les autres variables sont conservées.

```yaml
# schemas/blog.yml
author: {type: string, required: true}
tags: {type: list, items: string}
```

```yaml
# cecil.yml
pages:
  schema:
    blog:
      author: string # « author » devient facultatif, « tags » est conservé
```

:::info
Avec `cecil serve`, une modification dans un dossier `schemas` reconstruit tout le site, avec les schémas rechargés.
:::

### Traduction des descriptions

Les règles `label` et `description` peuvent être traduites, pour les outils qui éditent le front matter d’une page dans une autre langue (par exemple, un thème dont les schémas sont écrits en anglais, utilisé par un site en français).

Le texte d’une règle, tel qu’écrit dans le schéma, est la clé de sa traduction dans un fichier `schemas.<locale>.<ext>` (ex. `schemas.fr.yaml`) du dossier [`translations`](7-layouts.fr.md#layouts-translations) du site ou d’un thème : un domaine distinct des `messages` des templates.

```yaml
# themes/links/schemas/index.yml
blocks:
  type: list
  label: Blocks
  description: Blocks of the page, rendered in order.
```

```yaml
# themes/links/translations/schemas.fr.yaml
Blocks: Blocs
'Blocks of the page, rendered in order.': Blocs de la page, affichés dans l’ordre.
```

- Comme pour les templates, le fichier `schemas.<langue>.<ext>` est aussi chargé pour une locale avec région (`schemas.fr.yaml` pour `fr_FR`).
- Le site surcharge les thèmes, et un thème surcharge les thèmes qui le suivent dans la liste.
- Un texte sans traduction est conservé tel qu’écrit : il n’y a pas de repli sur la langue par défaut.
- Les traductions n’ont pas d’effet sur la génération : elles sont utilisées par les outils, via la classe `Cecil\Config\SchemaTranslator`.

Les textes à traduire sont extraits par la commande [`util:translations:extract`](../commands/index.fr.md), avec les chaînes des templates :

```bash
php cecil.phar util:translations:extract --locale=fr --save
```

## pages.converter

Classe utilisée pour convertir le front matter et le corps Markdown des pages (`Cecil\Converter\Converter` par défaut).

```yaml
pages:
  converter: Cecil\Converter\Converter
```

Voir [Convertisseur Markdown](../developers/1-extend.fr.md#convertisseur-markdown) pour utiliser le vôtre.

## pages.body

Options du corps des pages.

:::info
Pour savoir comment ces options influencent votre contenu, voir la documentation _[Contenu > Markdown](../content/3-markdown.fr.md)_.
:::

### pages.body.parser

Classe de l’analyseur Markdown (`Cecil\Converter\Parsedown` par défaut). Elle doit hériter de `Cecil\Converter\Parsedown` : voir [Analyseur Markdown](../developers/1-extend.fr.md#analyseur-markdown) pour ajouter votre propre syntaxe.

```yaml
pages:
  body:
    parser: Cecil\Converter\Parsedown
```

### pages.body.toc

En-têtes utilisés pour construire la table des matières (`[h2, h3]` par défaut).

```yaml
pages:
  body:
    toc: [h2, h3]
```

### pages.body.anchors

Titres avec un lien d’ancre (`[h2, h3]` par défaut) : un élément `<a class="heading-anchor" href="#<id>">` vide est ajouté à la fin de chacun de ces titres ayant un ID, pour être stylé par les templates (ex. : un `#` affiché au survol).

```yaml
pages:
  body:
    anchors: [h2, h3] # false pour désactiver les ancres
```

### pages.body.highlight

Active la coloration syntaxique du code (`true` par défaut).

```yaml
pages:
  body:
    highlight: false # `false` pour désactiver la coloration syntaxique
```

Le moteur de coloration peut être changé avec l’option `engine` :

```yaml
pages:
  body:
    highlight:
      enabled: true    # `true` par défaut
      engine: tempest  # `highlightjs` (par défaut) ou `tempest`
```

- `highlightjs` : [highlight.php](https://github.com/scrivo/highlight.php), un portage PHP de highlight.js (plus de 190 langages, classes CSS `hljs-*`)
- `tempest` : [tempest/highlight](https://github.com/tempestphp/highlight), un moteur de coloration rapide côté serveur (langages du web : PHP, HTML, CSS, JavaScript, JSON, YAML, Twig, SQL, XML, etc., classes CSS `hl-*`)

:::info
Ces options ne s’appliquent qu’au contenu Markdown : le filtre [`highlight`](../templates/reference/3-filters.fr.md#highlight) des templates utilise l’option [`layouts.highlight.engine`](7-layouts.fr.md#layouts-highlight).
:::

### pages.body.images

Options de gestion des images.

```yaml
pages:
  body:
    images:
      formats: []       # ajoute des formats d’image alternatifs comme `source` (ex. `[avif, webp]`, tableau vide par défaut)
      resize: 0         # redimensionne toutes les images à <width> (en pixels, `0` pour désactiver)
      responsive: false # ajoute des variantes responsives à l’attribut `srcset` (`false` par défaut)
      lazy: true        # ajoute l’attribut `loading="lazy"` (`true` par défaut)
      decoding: true    # ajoute l’attribut `decoding="async"` (`true` par défaut)
      caption: false    # place l’image dans un élément <figure> et ajoute une <figcaption> contenant le titre (`false` par défaut)
      placeholder: ''   # remplit l’arrière-plan de <img> avant le chargement ('color' ou 'lqip', vide par défaut)
      class: ''         # définit une classe par défaut sur chaque image (vide par défaut)
      dark_suffix: ~    # suffixe de l’image variante sombre (ex. `.dark`), désactivé par défaut
      mobile_suffix: ~  # suffixe de l’image variante mobile (ex. `.mobile`), désactivé par défaut
      mobile_media_query: '(max-width: 767px)' # media query de la `<source>` de la variante mobile
      remote:           # traitement des images distantes (mettre à `false` pour désactiver)
        fallback:         # chemin de l’image de secours, stockée dans le répertoire assets (vide par défaut)
```

:::warning
Depuis la version ++8.41.0++, l’option `pages.body.images.resize` sert à redimensionner les images à une largeur précise, et non plus à activer la fonctionnalité de redimensionnement (activée systématiquement).
:::

:::important
Les options globales, comme les largeurs et tailles des images responsives, sont configurables dans la section [`assets.images`](6-assets.fr.md#assets-images).
:::

:::info
Les images distantes sont téléchargées et converties en _Assets_ pour être manipulées. Vous pouvez désactiver ce comportement en définissant l’option `pages.body.images.remote.enabled` à `false`.
:::

:::tip
Lorsque `dark_suffix` est défini (par ex. `dark_suffix: .dark`), Cecil cherche automatiquement une variante sombre de chaque image (par ex. `photo.dark.jpg` à côté de `photo.jpg`). Si elle est trouvée, l’image est entourée d’un élément `<picture>` avec une balise `<source media="(prefers-color-scheme: dark)">` pour un basculement automatique clair/sombre. Cela fonctionne avec `formats` et `responsive`.

De la même manière, lorsque `mobile_suffix` est défini (par ex. `mobile_suffix: .mobile`), Cecil cherche une variante mobile de chaque image (par ex. `photo.mobile.jpg` à côté de `photo.jpg`) et ajoute une balise `<source>` avec la media query `mobile_media_query` (`(max-width: 767px)` par défaut). Si `dark_suffix` est également défini, la variante sombre de l’image mobile (par ex. `photo.mobile.dark.jpg`) est utilisée sur mobile en mode sombre. Les sources mobiles sont placées avant les sources sombres, afin que la variante mobile soit prioritaire.
:::

### pages.body.links

Options de gestion des liens.

```yaml
pages:
  body:
    links:
      embed:
        enabled: false     # transforme les liens en contenu embarqué si possible (`false` par défaut)
        video: [mp4, webm] # extensions des fichiers vidéo
        audio: [mp3, ogg, wav] # extensions des fichiers audio
      external:
        blank: false     # si `true`, ouvre le lien externe dans un nouvel onglet
        noopener: true   # si `true`, ajoute `noopener` à l’attribut `rel`
        noreferrer: true # si `true`, ajoute `noreferrer` à l’attribut `rel`
        nofollow: false  # si `true`, ajoute `nofollow` à l’attribut `rel`
```

### pages.body.excerpt

Options de gestion des extraits.

```yaml
pages:
  body:
    excerpt:
      separator: excerpt|break # chaîne utilisée comme séparateur (`excerpt|break` par défaut)
      capture: before          # partie à capturer, `before` ou `after` le séparateur (`before` par défaut)
```

## pages.default

Les pages par défaut sont des pages sans fichier de contenu (**front matter uniquement**), indexées par ID, chacune avec un `path` et quelques variables de front matter.

Cecil fournit des pages par défaut intégrées (à partir de templates intégrés) :

```yaml
pages:
  default:
    index:
      path: ''
      title: Home
      published: true
    404:
      path: 404
      title: Page not found
      layout: 404
      uglyurl: true
      published: true
      excluded: true
    robots:
      path: robots
      title: Robots.txt
      layout: robots
      output: txt
      published: true
      excluded: true
      multilingual: false
    sitemap:
      path: sitemap
      title: XML sitemap
      layout: sitemap
      output: xml
      changefreq: monthly
      priority: 0.5
      published: true
      excluded: true
      multilingual: false
    xsl/sitemap:
      path: xsl/sitemap
      layout: sitemap
      output: xsl
      uglyurl: true
      published: true
      excluded: true
    xsl/atom:
      path: xsl/atom
      layout: feed
      output: xsl
      uglyurl: true
      published: true
      excluded: true
    xsl/rss:
      path: xsl/rss
      layout: feed
      output: xsl
      uglyurl: true
      published: false
      excluded: true
```

Chaque page peut être :

1. désactivée : `published: false`
2. exclue des pages de liste : `excluded: true`
3. exclue de la localisation : `multilingual: false`

Vous pouvez aussi ajouter vos propres pages (un thème peut faire de même dans son `config.yml`) :

```yaml
pages:
  default:
    code:
      path: code
      redirect: https://github.com/ArnaudLigny
```

Comme toute autre page, une page par défaut est listée (par exemple dans `site.pages.showable`, dans le sitemap, sur la page d’accueil) : utilisez `excluded: true` pour exclure des listes une page technique (index JSON, manifeste, etc.).

:::important
Depuis la version ++9.19.0++, `pages.virtual` est supprimée : déplacez ses pages dans `pages.default`, indexées par ID (par exemple le chemin de la page). Les pages sans fichier de contenu ne sont plus exclues des listes par défaut.
:::

:::tip
Depuis la version ++8.68.0++, vous pouvez surcharger la page `robots.txt` par défaut en créant une page avec le même `path` :

_pages/robots.md_

```yaml
---
layout: robots
output: txt
---
User-agent: AI-bot
Disallow: /
```

:::

## pages.generators

Cecil utilise les générateurs pour créer des pages supplémentaires (par ex. sitemap, flux, pagination, etc.) à partir de pages existantes, ou à partir d’autres sources comme le fichier de configuration ou des sources externes.

Les générateurs sont indexés par nom et exécutés par ordre croissant de priorité. Voici la liste des générateurs fournis par Cecil :

```yaml
pages:
  generators:
    DefaultPages: { class: Cecil\Generator\DefaultPages, priority: 10 }
    ExternalBody: { class: Cecil\Generator\ExternalBody, priority: 30 }
    Section:      { class: Cecil\Generator\Section, priority: 40 }
    Taxonomy:     { class: Cecil\Generator\Taxonomy, priority: 50 }
    Homepage:     { class: Cecil\Generator\Homepage, priority: 60 }
    Pagination:   { class: Cecil\Generator\Pagination, priority: 70 }
    Alias:        { class: Cecil\Generator\Alias, priority: 80 }
    Redirect:     { class: Cecil\Generator\Redirect, priority: 90 }
```

Un générateur intégré peut être désactivé ou déplacé par son nom :

```yaml
pages:
  generators:
    Redirect: false            # désactivé
    Section: { priority: 45 }  # déplacé
```

Voir [Extensions](../developers/1-extend.fr.md#configuration) pour la syntaxe complète.

:::tip
Vous pouvez étendre Cecil avec un [générateur de pages](../developers/1-extend.fr.md#generateurs-de-pages).
:::

## pages.subsets

Les sous-ensembles servent à générer une partie de la collection de pages, selon un chemin, une langue ou un format de sortie spécifique, avec la commande :

```bash
cecil build --render-subset=<name>
```

```yaml
pages:
  subsets:
    <name>:
      path: <path> # chemin glob ou chaîne (ex. `blog/*`, `blog`)
      language: <language> # code de langue (ex. `en`, `fr`)
      output: <output> # format de sortie (ex. `html`, `atom`)
```

_Exemple :_

```yaml
pages:
  subsets:
    blog_en:
      path: blog
      language: en
      output: html
    search_index:
      path: '*'
      output: json
```

---
