<!--
title: "new:page"
description: "Créer une nouvelle page, éventuellement à partir d’un modèle."
date: 2026-03-27
updated: 2026-12-12
path: documentation/commandes/new-page
-->
# new:page

Crée une nouvelle page.

## Utilisation

```plaintext
Description:
  Creates a new page

Usage:
  new:page [options] [--] [<path>]

Arguments:
  path                        Use the given path as working directory

Options:
      --name=NAME             Page path name
      --slugify|--no-slugify  Slugify file name (or disable --no-slugify)
  -p, --prefix                Prefix the file name with the current date (`YYYY-MM-DD`)
      --model=MODEL           Use this model of the `models` directory instead of the one of the section
  -f, --force                 Override the file if already exist
  -o, --open                  Open editor automatically
      --editor=EDITOR         Editor to use with open option
  -h, --help                  Display help for the given command. When no command is given display help for the list command
      --silent                Do not output any message
  -q, --quiet                 Only errors are displayed. All other output is suppressed
  -V, --version               Display this application version
      --ansi|--no-ansi        Force (or disable --no-ansi) ANSI output
  -n, --no-interaction        Do not ask any interactive question
  -v|vv|vvv, --verbose        Increase the verbosity of messages: 1 for normal output, 2 for more verbose output and 3 for debug

Help:
  The new:page command creates a new page file.
  If you run this command without any options, it will ask you for the page name and other options.

    cecil.phar new:page
    cecil.phar new:page --name=path/to/a-page.md
    cecil.phar new:page --name=path/to/A Page.md --slugify

  To create a new page with a date prefix (i.e: `YYYY-MM-DD`), run:

    cecil.phar new:page --prefix

  To create a new page from another model than the one of its section (e.g. `models/event.md`), run:

    cecil.phar new:page --name=blog/my-party.md --model=event

  To create a new page and open it with an editor, run:

    cecil.phar new:page --open --editor=editor

  To override an existing page, run:

    cecil.phar new:page --force
```

## Modèles de page

Vous pouvez définir vos propres modèles pour vos nouvelles pages dans le répertoire `models` :

1. Le modèle d’une section doit porter le nom de la section (par exemple `blog.md` pour les pages créées dans `blog/`)
2. Le modèle des pages racine doit être nommé `default.md`

Une page créée dans une section sans modèle utilise le modèle intégré.

Pour créer une page à partir d’un autre modèle du répertoire `models`, indiquez son nom avec l’option `--model` (par exemple `--model=event` pour `models/event.md`) : la page garde son chemin et sa section.

Un modèle est un template [Twig](https://twig.symfony.com), rendu lors de la création de la page. Les variables suivantes sont disponibles :

| Variable        | Description                                                                                                         |
| --------------- | ------------------------------------------------------------------------------------------------------------------- |
| `{{ title }}`   | Le titre, déduit du nom du fichier (sans extension, tirets remplacés par des espaces, première lettre en majuscule) |
| `{{ date }}`    | La date actuelle (`AAAA-MM-JJ`)                                                                                     |
| `{{ name }}`    | Le nom du fichier, sans extension                                                                                   |
| `{{ section }}` | La section (premier répertoire du chemin de la page), vide pour les pages racine                                    |
| `{{ path }}`    | Le chemin du fichier de la page, relatif au répertoire des pages                                                    |
| `{{ site }}`    | La configuration du site (par exemple `{{ site.author.name }}`)                                                     |

Tous les filtres et fonctions natifs de Twig sont utilisables (par exemple `{{ date|date('d/m/Y') }}`), ainsi que deux filtres supplémentaires :

- `yaml_encode` : encode une valeur pour le front matter, en l’entourant de guillemets si nécessaire (par exemple un titre contenant `:` ou `#`)
- `slugify` : convertit une chaîne en slug

Exemple de modèle `models/blog.md` :

```twig
---
title: {{ title|yaml_encode }}
date: {{ date }}
author: {{ site.author.name|default('Anonyme') }}
tags: [{{ section }}]
---
_Votre contenu ici_
```

Une variable non définie provoque une erreur. Pour conserver telle quelle une syntaxe Twig dans la page créée, entourez-la d’un bloc `{% verbatim %}`.

:::info
Les marqueurs `%title%` et `%date%` des versions précédentes sont toujours pris en charge mais dépréciés : remplacez-les par `{{ title }}` et `{{ date }}`.
:::

## Ouvrir avec votre éditeur

Avec l’option `--open`, la page est ouverte automatiquement avec l’éditeur défini par la clé `editor` de votre fichier de configuration (par exemple `editor: typora`), ou avec celui indiqué par l’option `--editor`.
