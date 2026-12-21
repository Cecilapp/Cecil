### Changelog

All notable changes to this project will be documented in this file. Dates are displayed in UTC.

#### [9.39.0](https://github.com/Cecilapp/Cecil/compare/9.38.2...9.39.0)

> 19 December 2026

- docs(api): regenerate API docs after collections performance changes [`#2655`](https://github.com/Cecilapp/Cecil/pull/2655)
- perf(twig): index pages for the `filter_by` filter [`#2654`](https://github.com/Cecilapp/Cecil/pull/2654)
- perf(renderer): memoize `site.pages` [`#2653`](https://github.com/Cecilapp/Cecil/pull/2653)
- perf(collection): index items positions by identifier [`#2651`](https://github.com/Cecilapp/Cecil/pull/2651)
- fix(collection): usort() must not alter the collection [`#2652`](https://github.com/Cecilapp/Cecil/pull/2652)
- chore(agents): remove unused address-pr-comments skill [`#2649`](https://github.com/Cecilapp/Cecil/pull/2649)

#### [9.38.2](https://github.com/Cecilapp/Cecil/compare/9.38.1...9.38.2)

> 14 December 2026

- Merge commit from fork [`717b702`](https://github.com/Cecilapp/Cecil/commit/717b7025c337b45f427c7b5eeb9177cacc56e114)

#### [9.38.1](https://github.com/Cecilapp/Cecil/compare/9.38.0...9.38.1)

> 14 December 2026

- docs(skills): describe the INFO status of the doctor command [`#2648`](https://github.com/Cecilapp/Cecil/pull/2648)
- fix(doctor): don't warn about missing optional directories [`#2647`](https://github.com/Cecilapp/Cecil/pull/2647)

#### [9.38.0](https://github.com/Cecilapp/Cecil/compare/9.37.0...9.38.0)

> 12 December 2026

- feat(doctor:frontmatter): check the front matter against the schemas [`#2646`](https://github.com/Cecilapp/Cecil/pull/2646)

#### [9.37.0](https://github.com/Cecilapp/Cecil/compare/9.36.2...9.37.0)

> 12 December 2026

- feat(new:page): add a --model option to use another model [`#2645`](https://github.com/Cecilapp/Cecil/pull/2645)
- ci: profile only the main build test with Blackfire [`#2644`](https://github.com/Cecilapp/Cecil/pull/2644)
- ci: run Dependabot auto-merge on pull_request event [`#2643`](https://github.com/Cecilapp/Cecil/pull/2643)

#### [9.36.2](https://github.com/Cecilapp/Cecil/compare/9.36.1...9.36.2)

> 11 December 2026

- fix(renderer): recompute asset filters on expired cache [`#2540`](https://github.com/Cecilapp/Cecil/pull/2540)
- perf(builder): use constant-time asset deduplication [`#2496`](https://github.com/Cecilapp/Cecil/pull/2496)

#### [9.36.1](https://github.com/Cecilapp/Cecil/compare/9.36.0...9.36.1)

> 11 December 2026

- fix(generator): remove no-op SplPriorityQueue::top() call [`#2642`](https://github.com/Cecilapp/Cecil/pull/2642)
- fix(new:page): use section model for pages in subfolders on Windows [`#2641`](https://github.com/Cecilapp/Cecil/pull/2641)
- fix(asset): shorten the whole local path of remote assets [`#2640`](https://github.com/Cecilapp/Cecil/pull/2640)
- fix(new:page): use section model for pages in subfolders on Windows (#2641) [`#2631`](https://github.com/Cecilapp/Cecil/issues/2631)
- fix(asset): shorten the whole local path of remote assets (#2640) [`#2615`](https://github.com/Cecilapp/Cecil/issues/2615)
- chore(deps): update composer dependencies [`13a02de`](https://github.com/Cecilapp/Cecil/commit/13a02de9ee05c373ebc43e6842b5006860df0c33)

#### [9.36.0](https://github.com/Cecilapp/Cecil/compare/9.35.1...9.36.0)

> 11 December 2026

- ci(changelog): only ignore changelog updates [`#2639`](https://github.com/Cecilapp/Cecil/pull/2639)
- ci(release): only exclude changelog updates from release notes [`#2638`](https://github.com/Cecilapp/Cecil/pull/2638)
- ci(release): keep security fix merges in release changelog [`#2637`](https://github.com/Cecilapp/Cecil/pull/2637)
- Merge commit from fork [`3b82941`](https://github.com/Cecilapp/Cecil/commit/3b8294102935c3fa980aa0062e66f743028ab874)

#### [9.35.1](https://github.com/Cecilapp/Cecil/compare/9.35.0...9.35.1)

> 11 December 2026

- Merge commit from fork [`ed74ed9`](https://github.com/Cecilapp/Cecil/commit/ed74ed93076a064ddeda22997e0425cdd095c3c1)

#### [9.35.0](https://github.com/Cecilapp/Cecil/compare/9.34.0...9.35.0)

> 4 December 2026

- feat(schema): translate labels and descriptions of front matter schemas [`#2630`](https://github.com/Cecilapp/Cecil/pull/2630)
- docs(skills): mention PHP versions tested, including 8.6 [`#2629`](https://github.com/Cecilapp/Cecil/pull/2629)
- docs: mention PHP versions tested, including 8.6 [`#2628`](https://github.com/Cecilapp/Cecil/pull/2628)
- chore: add PHP 8.6 support in composer.json [`#2627`](https://github.com/Cecilapp/Cecil/pull/2627)
- ci: add PHP 8.6 to the test matrix [`#2626`](https://github.com/Cecilapp/Cecil/pull/2626)
- chore(vscode): remove window title setting [`fb921e8`](https://github.com/Cecilapp/Cecil/commit/fb921e838608fcf8d5b054e542e7fad4bef578bc)

#### [9.34.0](https://github.com/Cecilapp/Cecil/compare/9.33.0...9.34.0)

> 1 December 2026

- feat: render page models with Twig [`#2625`](https://github.com/Cecilapp/Cecil/pull/2625)
- chore(deps): bump twig/cache-extra from 3.28.0 to 3.31.1 [`#2624`](https://github.com/Cecilapp/Cecil/pull/2624)
- chore(deps-dev): bump vincentlanglet/twig-cs-fixer from 4.1.2 to 4.2.0 [`#2623`](https://github.com/Cecilapp/Cecil/pull/2623)
- chore(deps-dev): bump ergebnis/composer-normalize from 2.58.0 to 2.59.0 [`#2622`](https://github.com/Cecilapp/Cecil/pull/2622)
- chore(deps): bump intervention/image from 4.4.1 to 4.4.2 [`#2621`](https://github.com/Cecilapp/Cecil/pull/2621)

#### [9.33.0](https://github.com/Cecilapp/Cecil/compare/9.32.0...9.33.0)

> 30 November 2026

- docs(agents): CHANGELOG is generated, use release notes instead [`#2620`](https://github.com/Cecilapp/Cecil/pull/2620)
- feat(schema): add `when` rule for conditional fields [`#2619`](https://github.com/Cecilapp/Cecil/pull/2619)

#### [9.32.0](https://github.com/Cecilapp/Cecil/compare/9.31.2...9.32.0)

> 30 November 2026

- feat(config): validate site, menus, taxonomies and metatags options [`#2616`](https://github.com/Cecilapp/Cecil/pull/2616)

#### [9.31.2](https://github.com/Cecilapp/Cecil/compare/9.31.1...9.31.2)

> 29 November 2026

- fix(assets): avoid cache collision when resizing a cropped image [`#2614`](https://github.com/Cecilapp/Cecil/pull/2614)
- fix(cache): keep long cache keys unique instead of truncating them [`#2613`](https://github.com/Cecilapp/Cecil/pull/2613)
- fix(assets): avoid cache collision when resizing a cropped image (#2614) [`#2611`](https://github.com/Cecilapp/Cecil/issues/2611)
- fix(cache): keep long cache keys unique instead of truncating them (#2613) [`#2612`](https://github.com/Cecilapp/Cecil/issues/2612)

#### [9.31.1](https://github.com/Cecilapp/Cecil/compare/9.31.0...9.31.1)

> 28 November 2026

- chore(deps): bump twig/intl-extra from 3.30.0 to 3.31.0 [`#2610`](https://github.com/Cecilapp/Cecil/pull/2610)
- chore(deps): bump vlucas/phpdotenv from 5.8.0 to 5.8.1 [`#2609`](https://github.com/Cecilapp/Cecil/pull/2609)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.95.31 to 3.95.32 [`#2608`](https://github.com/Cecilapp/Cecil/pull/2608)
- chore(deps-dev): bump phpstan/phpstan from 2.3.6 to 2.3.7 [`#2607`](https://github.com/Cecilapp/Cecil/pull/2607)
- chore(deps-dev): bump ergebnis/composer-normalize from 2.57.0 to 2.58.0 [`#2606`](https://github.com/Cecilapp/Cecil/pull/2606)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.95.30 to 3.95.31 [`#2605`](https://github.com/Cecilapp/Cecil/pull/2605)
- chore(deps-dev): bump phpstan/phpstan from 2.3.5 to 2.3.6 [`#2604`](https://github.com/Cecilapp/Cecil/pull/2604)
- chore(deps-dev): bump vincentlanglet/twig-cs-fixer from 4.1.1 to 4.1.2 [`#2603`](https://github.com/Cecilapp/Cecil/pull/2603)
- chore(deps-dev): bump ergebnis/composer-normalize from 2.56.0 to 2.57.0 [`#2602`](https://github.com/Cecilapp/Cecil/pull/2602)
- Merge commit from fork [`006d3cb`](https://github.com/Cecilapp/Cecil/commit/006d3cb17c7011218a352f7ccb9c6580186c87b6)
- chore(vscode): update window title to show repo and branch [`e70c7db`](https://github.com/Cecilapp/Cecil/commit/e70c7db79d5a93aa40a7c3662de707f4acf21b81)

#### [9.31.0](https://github.com/Cecilapp/Cecil/compare/9.30.1...9.31.0)

> 15 November 2026

- feat(config): load front matter schemas from a schemas/ directory [`#2600`](https://github.com/Cecilapp/Cecil/pull/2600)
- refactor(assets): extract bundle type check from the constructor [`#2601`](https://github.com/Cecilapp/Cecil/pull/2601)
- docs(agents): add parallel work with worktrees section [`8ee6837`](https://github.com/Cecilapp/Cecil/commit/8ee6837ec2f017c63991c0071f48bf1137d98a98)
- chore(vscode): set window title [`12c7129`](https://github.com/Cecilapp/Cecil/commit/12c7129243fa61dde332d5d7180f189fb9de64d8)

#### [9.30.1](https://github.com/Cecilapp/Cecil/compare/9.30.0...9.30.1)

> 15 November 2026

- fix(feeds): make item content URLs absolute [`#2599`](https://github.com/Cecilapp/Cecil/pull/2599)
- fix(url): resolve page IDs already prefixed with the current language [`#2598`](https://github.com/Cecilapp/Cecil/pull/2598)
- fix(assets): add a line break between bundled files [`#2597`](https://github.com/Cecilapp/Cecil/pull/2597)
- fix(layouts): output hreflang x-default with a prefixed main language [`#2596`](https://github.com/Cecilapp/Cecil/pull/2596)
- fix(url): resolve page IDs already prefixed with the current language (#2598) [`#2592`](https://github.com/Cecilapp/Cecil/issues/2592)
- fix(layouts): output hreflang x-default with a prefixed main language (#2596) [`#2593`](https://github.com/Cecilapp/Cecil/issues/2593)
- docs(skills): add ogimage to official component themes [`1c4c2a5`](https://github.com/Cecilapp/Cecil/commit/1c4c2a509158aac5f78f9199be6ddd624f5157d4)

#### [9.30.0](https://github.com/Cecilapp/Cecil/compare/9.29.0...9.30.0)

> 14 November 2026

- feat(pages): front matter schema by page, and field descriptions [`#2590`](https://github.com/Cecilapp/Cecil/pull/2590)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.95.29 to 3.95.30 [`#2588`](https://github.com/Cecilapp/Cecil/pull/2588)
- feat(pages): front matter schema by page, and field descriptions (#2590) [`#2589`](https://github.com/Cecilapp/Cecil/issues/2589)

#### [9.29.0](https://github.com/Cecilapp/Cecil/compare/9.28.0...9.29.0)

> 13 November 2026

- feat(config): load the configuration of themes required by a theme [`#2587`](https://github.com/Cecilapp/Cecil/pull/2587)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.95.28 to 3.95.29 [`#2586`](https://github.com/Cecilapp/Cecil/pull/2586)

#### [9.28.0](https://github.com/Cecilapp/Cecil/compare/9.27.0...9.28.0)

> 5 November 2026

- fix(pages): count string length in characters in front matter schema [`#2585`](https://github.com/Cecilapp/Cecil/pull/2585)
- feat(pages): validate nested maps and list items in front matter schema [`#2584`](https://github.com/Cecilapp/Cecil/pull/2584)

#### [9.27.0](https://github.com/Cecilapp/Cecil/compare/9.26.1...9.27.0)

> 5 November 2026

- feat(pages): validate front matter against a schema [`#2583`](https://github.com/Cecilapp/Cecil/pull/2583)
- chore(deps): bump DavidAnson/markdownlint-cli2-action from 24 to 25 [`#2568`](https://github.com/Cecilapp/Cecil/pull/2568)
- feat(config): extend schema validation of configuration [`#2582`](https://github.com/Cecilapp/Cecil/pull/2582)
- chore(deps): bump intervention/image from 4.4.0 to 4.4.1 [`#2581`](https://github.com/Cecilapp/Cecil/pull/2581)
- chore(deps): bump james-heinrich/getid3 from 1.9.27 to 1.9.28 [`#2580`](https://github.com/Cecilapp/Cecil/pull/2580)
- chore(deps-dev): bump ergebnis/composer-normalize from 2.54.0 to 2.56.0 [`#2579`](https://github.com/Cecilapp/Cecil/pull/2579)
- chore(deps): bump symfony/polyfill-intl-icu from 1.43.0 to 1.43.3 [`#2578`](https://github.com/Cecilapp/Cecil/pull/2578)
- chore(deps-dev): bump phpstan/phpstan from 2.3.2 to 2.3.4 [`#2577`](https://github.com/Cecilapp/Cecil/pull/2577)
- docs: move the Deploy section to the website [`#2576`](https://github.com/Cecilapp/Cecil/pull/2576)
- chore(deps): update composer dependencies [`110dc06`](https://github.com/Cecilapp/Cecil/commit/110dc06bf7e19b94f32ce4ba3fc7d5aa8ede1831)

#### [9.26.1](https://github.com/Cecilapp/Cecil/compare/9.26.0...9.26.1)

> 31 October 2026

- fix(cache): keep content file shared with another entry on prune [`#2575`](https://github.com/Cecilapp/Cecil/pull/2575)
- test(parsedown): embedded media not processed as assets [`#2574`](https://github.com/Cecilapp/Cecil/pull/2574)
- fix(scoop): use cmd wrapper to run cecil.phar via PHP [`5bad85a`](https://github.com/Cecilapp/Cecil/commit/5bad85a2005deddf89c24d26d58c97320f82758b)

#### [9.26.0](https://github.com/Cecilapp/Cecil/compare/9.25.2...9.26.0)

> 30 October 2026

- fix(parsedown): close embedded video and audio, title embedded iframes [`#2573`](https://github.com/Cecilapp/Cecil/pull/2573)
- feat(converter): convert Markdown outside of a build [`#2572`](https://github.com/Cecilapp/Cecil/pull/2572)

#### [9.25.2](https://github.com/Cecilapp/Cecil/compare/9.25.1...9.25.2)

> 29 October 2026

- fix(deps): require tempest/highlight ^2.12.1 for PHP 8.3 [`#2571`](https://github.com/Cecilapp/Cecil/pull/2571)
- chore(deps): bump vlucas/phpdotenv from 5.7.0 to 5.8.0 [`#2569`](https://github.com/Cecilapp/Cecil/pull/2569)
- chore(deps-dev): bump phpstan/phpstan from 2.3.1 to 2.3.2 [`#2567`](https://github.com/Cecilapp/Cecil/pull/2567)

#### [9.25.1](https://github.com/Cecilapp/Cecil/compare/9.25.0...9.25.1)

> 28 October 2026

- fix(parsedown): close embedded script tag [`#2566`](https://github.com/Cecilapp/Cecil/pull/2566)
- docs(ai): document the Claude Code plugin install [`#2565`](https://github.com/Cecilapp/Cecil/pull/2565)
- docs(architecture): add extensions and overview diagrams [`94c5617`](https://github.com/Cecilapp/Cecil/commit/94c561744f248c982e63719093537656682d929c)
- docs(ai): remove GitHub CLI skill install instructions [`4f2cee1`](https://github.com/Cecilapp/Cecil/commit/4f2cee1ef3ee974f1e4f8d0a18f9d280fd411d8d)
- docs(agents): document extensions, events and plugins [`47610bd`](https://github.com/Cecilapp/Cecil/commit/47610bd627497f6657b77299ab914626ed4367b1)
- docs(readme): remove gh skill install instructions [`3104dd4`](https://github.com/Cecilapp/Cecil/commit/3104dd45b2f68f36973b373e9d858b8f36eec85f)
- docs(agents): sync agent and review guidelines [`eea6ef7`](https://github.com/Cecilapp/Cecil/commit/eea6ef71466ff30e84d7bae5c839abb9c431d46d)
- docs(demo): update demo GIFs and video [`332c7b9`](https://github.com/Cecilapp/Cecil/commit/332c7b937dd77610582ff7c8f4990ff8ff834cc1)

#### [9.25.0](https://github.com/Cecilapp/Cecil/compare/9.24.2...9.25.0)

> 26 October 2026

- feat(extensions): rework the extension mechanism [`#2564`](https://github.com/Cecilapp/Cecil/pull/2564)

#### [9.24.2](https://github.com/Cecilapp/Cecil/compare/9.24.1...9.24.2)

> 25 October 2026

- fix(url): add trailing slash to the base URL of an empty value [`#2554`](https://github.com/Cecilapp/Cecil/pull/2554)
- feat(scripts): support GitLab and GitHub Actions in cecil-build [`#2553`](https://github.com/Cecilapp/Cecil/pull/2553)
- fix(scripts): fix Netlify base URL and verify downloads in cecil-build [`#2552`](https://github.com/Cecilapp/Cecil/pull/2552)
- docs(architecture): fix build pipeline diagram and add technical architecture diagram [`#2551`](https://github.com/Cecilapp/Cecil/pull/2551)
- fix(scripts): keep config baseurl in production on CF Pages and Render [`3b3090a`](https://github.com/Cecilapp/Cecil/commit/3b3090aae84180444dadda31fff4bfee532a998f)
- feat(scripts): show base URL used by cecil-build [`1bdae49`](https://github.com/Cecilapp/Cecil/commit/1bdae49abb8e1de6eebd4b58b4b0167055386885)

#### [9.24.1](https://github.com/Cecilapp/Cecil/compare/9.24.0...9.24.1)

> 24 October 2026

- feat(layouts): complete hreflang alternates in HTML and sitemap [`#2550`](https://github.com/Cecilapp/Cecil/pull/2550)

#### [9.24.0](https://github.com/Cecilapp/Cecil/compare/9.23.1...9.24.0)

> 24 October 2026

- feat(layouts): improve default layouts rendering [`#2549`](https://github.com/Cecilapp/Cecil/pull/2549)
- feat(new:site): improve the new site skeleton [`#2548`](https://github.com/Cecilapp/Cecil/pull/2548)

#### [9.23.1](https://github.com/Cecilapp/Cecil/compare/9.23.0...9.23.1)

> 24 October 2026

- fix(converter): keep Markdown definitions when rendering notes [`#2547`](https://github.com/Cecilapp/Cecil/pull/2547)
- docs(skills): split skills into references and fill doc gaps [`da7f9ed`](https://github.com/Cecilapp/Cecil/commit/da7f9edcb0b75217f4e56443b6f63906ee995dcf)
- chore(deps): update composer dependencies [`b0660c2`](https://github.com/Cecilapp/Cecil/commit/b0660c2355964d4b27db6aa6ada2924c8868fa76)
- docs(ai): add HTTP headers section to llms page [`0e1f93a`](https://github.com/Cecilapp/Cecil/commit/0e1f93a92c3d9a593d9c0a84460773ac7c587637)
- docs(ai): add Markdown pages noindex header guide [`3c782a4`](https://github.com/Cecilapp/Cecil/commit/3c782a4e9d9f176554a5cffafaf54e86f7afd680)
- docs: update npx skills link to skills.sh [`de7dce3`](https://github.com/Cecilapp/Cecil/commit/de7dce3967ed3779fd3823d701202412f673cf1b)
- docs(configuration): rename serviceworker theme to pwa [`01dc00a`](https://github.com/Cecilapp/Cecil/commit/01dc00aa9df45395cfacc4fde6489573130d13fa)
- test(config): fix expected locale in language test [`1788d5d`](https://github.com/Cecilapp/Cecil/commit/1788d5d9fe83401f40f2ef7e43a76a4c84930bf8)
- fix(config): correct English locale to en_US [`1c5d321`](https://github.com/Cecilapp/Cecil/commit/1c5d321829cbedcf612237114ccf5bdce7be6100)

#### [9.23.0](https://github.com/Cecilapp/Cecil/compare/9.22.2...9.23.0)

> 23 October 2026

- feat(twig): add `external` test for URLs and menu entries [`#2546`](https://github.com/Cecilapp/Cecil/pull/2546)
- docs(ai): add AI documentation section [`87c2814`](https://github.com/Cecilapp/Cecil/commit/87c2814f351ed1c36b0fe07ee93501983eeaf5a9)
- docs(skills): align cecil-theme with theme-installer 2.1 [`d72231a`](https://github.com/Cecilapp/Cecil/commit/d72231aa4ab5d41f13981242070d3bd414f2fa9a)
- docs(agents): clarify native function prefix rule [`a7e3bf4`](https://github.com/Cecilapp/Cecil/commit/a7e3bf4b29043b136bfac37adee99a9be7680761)

#### [9.22.2](https://github.com/Cecilapp/Cecil/compare/9.22.1...9.22.2)

> 22 October 2026

- fix(themes): support themes without layouts and load theme data [`56c8c6c`](https://github.com/Cecilapp/Cecil/commit/56c8c6c37f620c265726dfd6f885dc572744d64a)
- chore(agents): migrate AI tooling config to Claude [`7944bed`](https://github.com/Cecilapp/Cecil/commit/7944bed4791a5123d810c311bf2729f49f655b8c)
- docs(skills): sync cecil and cecil-theme skills with current Cecil [`f326856`](https://github.com/Cecilapp/Cecil/commit/f3268562fb1d0c26cfca9d2c0f239278a6c8663d)
- chore(github): improve issue templates [`32b43de`](https://github.com/Cecilapp/Cecil/commit/32b43deb889c7d7e20a45864fc5caa1d4058c398)
- chore(github): expand pull request template [`99896d0`](https://github.com/Cecilapp/Cecil/commit/99896d047949b3144e9cd50e57da20264eb7b115)
- docs(skills): clarify option guards and Cecil website links in cecil-theme [`fcea194`](https://github.com/Cecilapp/Cecil/commit/fcea1945b48972b082b4186974017bafc71c86f3)

#### [9.22.1](https://github.com/Cecilapp/Cecil/compare/9.22.0...9.22.1)

> 21 October 2026

- fix(url): prevent doubled language prefix with base path [`b70b75a`](https://github.com/Cecilapp/Cecil/commit/b70b75a3bd10f02aaf17270683350fb637f2c169)

#### [9.22.0](https://github.com/Cecilapp/Cecil/compare/9.21.0...9.22.0)

> 21 October 2026

- Rework JSON-LD structured data as a graph of linked entities [`#2544`](https://github.com/Cecilapp/Cecil/pull/2544)

#### [9.21.0](https://github.com/Cecilapp/Cecil/compare/9.20.2...9.21.0)

> 21 October 2026

- Allow a list page to enable pagination when it is disabled globally [`#2543`](https://github.com/Cecilapp/Cecil/pull/2543)

#### [9.20.2](https://github.com/Cecilapp/Cecil/compare/9.20.1...9.20.2)

> 20 October 2026

- Fix bundles sharing the default filename in assets cache [`#2542`](https://github.com/Cecilapp/Cecil/pull/2542)

#### [9.20.1](https://github.com/Cecilapp/Cecil/compare/9.20.0...9.20.1)

> 20 October 2026

- Skip image formats not supported by the driver in html function [`#2541`](https://github.com/Cecilapp/Cecil/pull/2541)

#### [9.20.0](https://github.com/Cecilapp/Cecil/compare/9.19.2...9.20.0)

> 20 October 2026

- Show alternates and video badges in the sitemap XSL stylesheet [`dd797a5`](https://github.com/Cecilapp/Cecil/commit/dd797a55566f204a104c552a7bd51a01a318fb4d)
- Exclude noindex pages from the XML sitemap [`081cf8b`](https://github.com/Cecilapp/Cecil/commit/081cf8bc14d766cbceff32bba0fd7576be12b86b)
- Add "generated by" footer to the sitemap XSL stylesheet [`fc91f64`](https://github.com/Cecilapp/Cecil/commit/fc91f64fbc073063e1dd7d8ab3fe2892dcc93843)
- Show entry date on the same line as the title in the feed XSL stylesheet [`0224d00`](https://github.com/Cecilapp/Cecil/commit/0224d00fec46aa1c5d1dd039fe8b7a9ac5dd3d08)

#### [9.19.2](https://github.com/Cecilapp/Cecil/compare/9.19.1...9.19.2)

> 19 October 2026

- Update generated list pages in place instead of cloning them [`#2539`](https://github.com/Cecilapp/Cecil/pull/2539)
- chore(deps): update intervention/image packages [`a6e3913`](https://github.com/Cecilapp/Cecil/commit/a6e3913ebb804c2dcef5646883f3f8d46c92f076)

#### [9.19.1](https://github.com/Cecilapp/Cecil/compare/9.19.0...9.19.1)

> 19 October 2026

- Update redirect pages in place instead of cloning them [`#2538`](https://github.com/Cecilapp/Cecil/pull/2538)

#### [9.19.0](https://github.com/Cecilapp/Cecil/compare/9.18.2...9.19.0)

> 19 October 2026

- Replace virtual pages with generated pages [`#2537`](https://github.com/Cecilapp/Cecil/pull/2537)

#### [9.18.2](https://github.com/Cecilapp/Cecil/compare/9.18.1...9.18.2)

> 19 October 2026

- Invalidate compiled templates when autoescape changes [`#2536`](https://github.com/Cecilapp/Cecil/pull/2536)

#### [9.18.1](https://github.com/Cecilapp/Cecil/compare/9.18.0...9.18.1)

> 19 October 2026

- Declare minify and inline filters as safe [`#2535`](https://github.com/Cecilapp/Cecil/pull/2535)
- docs(skills): document deprecated config options errors [`3246515`](https://github.com/Cecilapp/Cecil/commit/32465154574a46458be59a4be7a55295eb7e2a94)
- docs(front-matter): clarify schedule expiry and combined dates [`df9e9ff`](https://github.com/Cecilapp/Cecil/commit/df9e9ffd8da615f791b8472ee143d2659bcd3dc9)
- docs(config): clarify main menu auto-generation rules [`2b28dfa`](https://github.com/Cecilapp/Cecil/commit/2b28dfa85bb65c3c57c4236f3264ef809cd6f911)
- docs(assets): update dominant color format description [`15bcea2`](https://github.com/Cecilapp/Cecil/commit/15bcea2e26b3febe05a37fd6821a95525019c29b)

#### [9.18.0](https://github.com/Cecilapp/Cecil/compare/9.17.1...9.18.0)

> 18 October 2026

- feat(config): layered configuration, lists merging and deprecations reporting [`#2531`](https://github.com/Cecilapp/Cecil/pull/2531)

#### [9.17.1](https://github.com/Cecilapp/Cecil/compare/9.17.0...9.17.1)

> 18 October 2026

- feat(renderer): highlight filter engine via layouts.highlight.engine option [`#2534`](https://github.com/Cecilapp/Cecil/pull/2534)

#### [9.17.0](https://github.com/Cecilapp/Cecil/compare/9.16.0...9.17.0)

> 18 October 2026

- feat(converter): highlighter interface with tempest/highlight engine [`#2530`](https://github.com/Cecilapp/Cecil/pull/2530)

#### [9.16.0](https://github.com/Cecilapp/Cecil/compare/9.15.0...9.16.0)

> 18 October 2026

- feat(command): add --key option to show:config [`#2533`](https://github.com/Cecilapp/Cecil/pull/2533)

#### [9.15.0](https://github.com/Cecilapp/Cecil/compare/9.14.0...9.15.0)

> 17 October 2026

- feat(layouts): modernize feed and sitemap XSL stylesheets [`#2532`](https://github.com/Cecilapp/Cecil/pull/2532)

#### [9.14.0](https://github.com/Cecilapp/Cecil/compare/9.13.1...9.14.0)

> 16 October 2026

- refactor: replace cecil/resource-watcher with internal FileWatcher [`#2529`](https://github.com/Cecilapp/Cecil/pull/2529)
- chore(deps): upgrade phpmd/phpmd to 3.0 [`#2528`](https://github.com/Cecilapp/Cecil/pull/2528)
- chore(deps): upgrade laravel-zero/phar-updater to 2.0 [`#2527`](https://github.com/Cecilapp/Cecil/pull/2527)
- chore(deps): update dependencies [`#2526`](https://github.com/Cecilapp/Cecil/pull/2526)
- docs: review assets and developers [`#2525`](https://github.com/Cecilapp/Cecil/pull/2525)
- docs: review templates and Twig reference [`#2524`](https://github.com/Cecilapp/Cecil/pull/2524)
- docs: review content [`#2523`](https://github.com/Cecilapp/Cecil/pull/2523)
- docs: review configuration [`#2522`](https://github.com/Cecilapp/Cecil/pull/2522)
- docs: review getting started, commands and deploy [`#2521`](https://github.com/Cecilapp/Cecil/pull/2521)
- chore: new:page help typos and default config comment [`#2520`](https://github.com/Cecilapp/Cecil/pull/2520)

#### [9.13.1](https://github.com/Cecilapp/Cecil/compare/9.13.0...9.13.1)

> 16 October 2026

- fix(layouts): valid RSS 2.0 feed and favicon enabled option [`#2519`](https://github.com/Cecilapp/Cecil/pull/2519)
- fix(page): schedule dates and custom prefix separator [`#2518`](https://github.com/Cecilapp/Cecil/pull/2518)
- fix(image): LQIP and colors resize, cover filter [`#2517`](https://github.com/Cecilapp/Cecil/pull/2517)
- fix(asset): send local images to the CDN [`#2516`](https://github.com/Cecilapp/Cecil/pull/2516)
- fix: sort by title and desc_title option [`#2515`](https://github.com/Cecilapp/Cecil/pull/2515)
- docs: use notes templates (steps, tabs, code group) [`#2514`](https://github.com/Cecilapp/Cecil/pull/2514)
- docs(install): split global install tabs by OS [`11d8a74`](https://github.com/Cecilapp/Cecil/commit/11d8a746199e4256d8d16f859d315e40d0a85334)

#### [9.13.0](https://github.com/Cecilapp/Cecil/compare/9.12.1...9.13.0)

> 16 October 2026

- feat(converter): nested notes with longer fences [`#2513`](https://github.com/Cecilapp/Cecil/pull/2513)

#### [9.12.1](https://github.com/Cecilapp/Cecil/compare/9.12.0...9.12.1)

> 16 October 2026

- fix(renderer): refresh translations cache when a translation file is updated [`#2512`](https://github.com/Cecilapp/Cecil/pull/2512)

#### [9.12.0](https://github.com/Cecilapp/Cecil/compare/9.11.1...9.12.0)

> 15 October 2026

- feat(converter): render notes with a template by type [`#2510`](https://github.com/Cecilapp/Cecil/pull/2510)
- docs(menus): page menu entry ID has no language prefix [`#2509`](https://github.com/Cecilapp/Cecil/pull/2509)
- chore(deps-dev): bump intervention/image-driver-vips from 4.1.5 to 4.1.6 [`#2508`](https://github.com/Cecilapp/Cecil/pull/2508)

#### [9.11.1](https://github.com/Cecilapp/Cecil/compare/9.11.0...9.11.1)

> 14 October 2026

- fix(converter): close a note block only on a `:::` line [`#2507`](https://github.com/Cecilapp/Cecil/pull/2507)
- docs(deploy): Render works with the standalone binary [`#2506`](https://github.com/Cecilapp/Cecil/pull/2506)
- feat(build): use the standalone binary when PHP is not available [`#2505`](https://github.com/Cecilapp/Cecil/pull/2505)
- style(skills): align markdown table columns [`42da6b6`](https://github.com/Cecilapp/Cecil/commit/42da6b62a642f0b777deec14ab583a14bcdf025b)
- docs(readme): add documentation source README and exclude it from deploy [`722c245`](https://github.com/Cecilapp/Cecil/commit/722c245328af631ef69d979bc005f0e35d3efdc1)
- docs(readme): split PHAR and binaries build instructions [`1d7f1e5`](https://github.com/Cecilapp/Cecil/commit/1d7f1e52eb666a8d601cd7891552b2ad6b898a3d)
- docs(deploy): update Render config to new blueprint syntax [`b70ec18`](https://github.com/Cecilapp/Cecil/commit/b70ec18f0c6b4e7350302bb4493b1e579871af05)
- docs(deploy): update Cloudflare Pages link [`ee9db2a`](https://github.com/Cecilapp/Cecil/commit/ee9db2a9c6d183dc0aba8c6cbf66e9d65f5a07bf)

#### [9.11.0](https://github.com/Cecilapp/Cecil/compare/9.10.3...9.11.0)

> 13 October 2026

- fix: standalone binaries follow-up (serve, new:site, release memory) [`#2504`](https://github.com/Cecilapp/Cecil/pull/2504)
- feat: build, test and publish standalone binaries with phpacker [`#2503`](https://github.com/Cecilapp/Cecil/pull/2503)

#### [9.10.3](https://github.com/Cecilapp/Cecil/compare/9.10.2...9.10.3)

> 13 October 2026

- chore(deps-dev): bump phpstan/phpstan from 2.3.0 to 2.3.1 [`#2501`](https://github.com/Cecilapp/Cecil/pull/2501)
- refactor(doctor): render findings with shared table trait [`3933471`](https://github.com/Cecilapp/Cecil/commit/3933471196b6fc5df1c7e41c1f0703ffa7282646)

#### [9.10.2](https://github.com/Cecilapp/Cecil/compare/9.10.1...9.10.2)

> 12 October 2026

- feat(layouts): add main menu links to llms home template [`8b1cadb`](https://github.com/Cecilapp/Cecil/commit/8b1cadbf117096e67e0d5bdf9a4f6a7dc1ee66a6)

#### [9.10.1](https://github.com/Cecilapp/Cecil/compare/9.10.0...9.10.1)

> 12 October 2026

- fix(converter): resolve local media links to asset URLs [`6f061d0`](https://github.com/Cecilapp/Cecil/commit/6f061d097c2ed6222a8c9cd45c4ce267da82fa80)

#### [9.10.0](https://github.com/Cecilapp/Cecil/compare/9.9.2...9.10.0)

> 12 October 2026

- feat(doctor): add doctor:links command and --fail-on option [`#2500`](https://github.com/Cecilapp/Cecil/pull/2500)
- docs(conduct): update code of conduct with community terms [`714e9d4`](https://github.com/Cecilapp/Cecil/commit/714e9d4f9d28316fa3e89f5c2f8cccc8c580bf60)
- docs(contributing): expand contributing guide with setup and guidelines [`006ef8e`](https://github.com/Cecilapp/Cecil/commit/006ef8eae5e6352ca930383864d6bdac02a0b918)
- docs(scripts): add README describing build and deploy scripts [`179348a`](https://github.com/Cecilapp/Cecil/commit/179348abfb7eea8563eb58ee96ec11326de85e4f)
- docs(readme): rewrite intro, add features and quick start [`2fcdfba`](https://github.com/Cecilapp/Cecil/commit/2fcdfba92442ab03abca60c9abbe3808cc6220fc)
- docs(readme): rewrite resources README with lookup order and contents table [`1adeaad`](https://github.com/Cecilapp/Cecil/commit/1adeaada6dc42ff55d40fe8d5b2c6e2a02e29e87)
- docs(agents): update doc links, test commands and conventions [`cb88d58`](https://github.com/Cecilapp/Cecil/commit/cb88d58ec0d3c25b9615238cd8475d119b9d3d6b)
- docs(security): update supported versions table [`7a8d6e4`](https://github.com/Cecilapp/Cecil/commit/7a8d6e4d4da12a96dbb73c7804545dd30388787f)
- chore(phpmd): rename phpmd config and update scripts [`eb1e1be`](https://github.com/Cecilapp/Cecil/commit/eb1e1be68ddd9172c27bf2021b771a8f5465a845)
- Fix casing in installation commands for Cecil [`087ce6b`](https://github.com/Cecilapp/Cecil/commit/087ce6bc21dc31202d97a7892df6e03fc8eefe72)
- chore(cecil): exclude node_modules, skills, AGENTS.md from build [`850c67a`](https://github.com/Cecilapp/Cecil/commit/850c67a1b523f0c4d57547715b81f6799bb7043f)

#### [9.9.2](https://github.com/Cecilapp/Cecil/compare/9.9.1...9.9.2)

> 11 October 2026

- chore(deploy): target the website `main` branch instead of `master` [`#2498`](https://github.com/Cecilapp/Cecil/pull/2498)
- docs(content): add dynamic content layout and examples [`b2f6025`](https://github.com/Cecilapp/Cecil/commit/b2f6025c09bb5dcbf1e96ae0180ecbeceab26cd3)
- docs(cecil-theme): document component theme installation and metatags usage [`cb32490`](https://github.com/Cecilapp/Cecil/commit/cb324909b27ea613b48cf0354b164e3ef1126e9e)
- docs(commands): add usage headings and update docs dates [`751be6f`](https://github.com/Cecilapp/Cecil/commit/751be6f679245a9ea0804287e30b3d3168f8cdb0)
- fix(image): dedupe missing variant warnings per build [`9f0e45d`](https://github.com/Cecilapp/Cecil/commit/9f0e45d805b551a77dd463b6813e84ddcac377ba)
- docs(contributors): update Franck Matsos profile URL and add Olivier Dolbeau [`9da0b90`](https://github.com/Cecilapp/Cecil/commit/9da0b907f60072ec8bd5f71b0052a2744366f187)
- Simplify installation command in README [`a8d2362`](https://github.com/Cecilapp/Cecil/commit/a8d2362af8f8d7f5beed0c4a5269b0939795cb6f)

#### [9.9.1](https://github.com/Cecilapp/Cecil/compare/9.9.0...9.9.1)

> 6 October 2026

- fix(converter): keep indentation and blank lines in note blocks [`#2497`](https://github.com/Cecilapp/Cecil/pull/2497)
- chore(docs): renumber documentation files for sequential ordering [`da6a986`](https://github.com/Cecilapp/Cecil/commit/da6a98606508bdcbb7721a628b0de0c14e4249af)

#### [9.9.0](https://github.com/Cecilapp/Cecil/compare/9.8.0...9.9.0)

> 6 October 2026

- feat(generator): page navigation (prev/next) follows the sections tree [`#2495`](https://github.com/Cecilapp/Cecil/pull/2495)
- Restructure documentation into sub-sections [`#2494`](https://github.com/Cecilapp/Cecil/pull/2494)
- docs(api): regenerate API documentation with updated formatting [`231724a`](https://github.com/Cecilapp/Cecil/commit/231724a010dc9ed649e7948455c989de4db21a0b)
- chore(deps): update composer dependencies [`bef1aad`](https://github.com/Cecilapp/Cecil/commit/bef1aadfa42773b224fb0e768cb9b6549a14d007)

#### [9.8.0](https://github.com/Cecilapp/Cecil/compare/9.7.4...9.8.0)

> 6 October 2026

- feat(renderer): sub-section falls back to the layouts of its parent sections [`#2493`](https://github.com/Cecilapp/Cecil/pull/2493)

#### [9.7.4](https://github.com/Cecilapp/Cecil/compare/9.7.3...9.7.4)

> 6 October 2026

- fix(generator): do not override a page with a custom path by an alias [`#2492`](https://github.com/Cecilapp/Cecil/pull/2492)

#### [9.7.3](https://github.com/Cecilapp/Cecil/compare/9.7.2...9.7.3)

> 6 October 2026

- fix(generator): resolve translated sub-section with a custom path [`#2491`](https://github.com/Cecilapp/Cecil/pull/2491)

#### [9.7.2](https://github.com/Cecilapp/Cecil/compare/9.7.1...9.7.2)

> 6 October 2026

- fix: resolve relative Markdown links from the source file folder [`#2490`](https://github.com/Cecilapp/Cecil/pull/2490)

#### [9.7.1](https://github.com/Cecilapp/Cecil/compare/9.7.0...9.7.1)

> 5 October 2026

- fix(renderer): reorder picture source elements for correct precedence [`57c26c1`](https://github.com/Cecilapp/Cecil/commit/57c26c1906330b0108382bfe98b8a81e2de65af0)

#### [9.7.0](https://github.com/Cecilapp/Cecil/compare/9.6.3...9.7.0)

> 5 October 2026

- feat: add mobile image variant sources to pictures [`#2433`](https://github.com/Cecilapp/Cecil/pull/2433)
- chore: raise PHPStan level to 8 [`#2489`](https://github.com/Cecilapp/Cecil/pull/2489)
- chore: raise PHPStan level to 7 [`#2488`](https://github.com/Cecilapp/Cecil/pull/2488)
- chore: raise PHPStan level to 6 [`#2487`](https://github.com/Cecilapp/Cecil/pull/2487)
- chore: raise PHPStan level to 5 [`#2486`](https://github.com/Cecilapp/Cecil/pull/2486)
- refactor(release): decouple scoop manifest generation from deployment [`9610ed3`](https://github.com/Cecilapp/Cecil/commit/9610ed3f9fdbdfe2a7e2b8004a78d229e7c6b49c)
- chore: update dependencies to latest versions [`b8ad5ca`](https://github.com/Cecilapp/Cecil/commit/b8ad5ca7a38cdcb2f6d859eebb82024ae13f0eea)
- chore(deps): update composer.lock [`3b2517a`](https://github.com/Cecilapp/Cecil/commit/3b2517aaa1369e42b2ac79fe1a59d547cb0bbeae)
- chore(release): verify GPG signature of PHAR archive [`770f0c3`](https://github.com/Cecilapp/Cecil/commit/770f0c3fc102586411fa9d0159bc8be0e76ae2f0)

#### [9.6.3](https://github.com/Cecilapp/Cecil/compare/9.6.2...9.6.3)

> 4 October 2026

- docs: fix pagination example and update data access syntax [`be069c2`](https://github.com/Cecilapp/Cecil/commit/be069c28fc8acf693a556f9d4eab05c23fa8138f)
- fix(asset): better URL generation logic [`c0b4328`](https://github.com/Cecilapp/Cecil/commit/c0b43285f925703dabdfdec51aff6b9a4f999aa9)
- chore(release): add SHA1 checksum to release workflow and fix echo output [`e159dd9`](https://github.com/Cecilapp/Cecil/commit/e159dd9b28b9bf325031d4934a2c51ad9464dfca)
- chore(release): enable GPG signing with armor format [`6813ba4`](https://github.com/Cecilapp/Cecil/commit/6813ba4cf875649db053b3cf56053ab50c9e240c)
- fix(release): check file existence instead of ignoring errors [`0ae553f`](https://github.com/Cecilapp/Cecil/commit/0ae553fe8b41f42ca9c520283ac28030fc19c161)

#### [9.6.2](https://github.com/Cecilapp/Cecil/compare/9.6.1...9.6.2)

> 3 October 2026

- fix(image): validate Imagick format support before using driver [`39f7c63`](https://github.com/Cecilapp/Cecil/commit/39f7c6395ec0d80ad1ab29ec861b65d34aa0d085)
- fix(asset): disable animation in image resize operation [`305daa8`](https://github.com/Cecilapp/Cecil/commit/305daa8f2b6b583fd7eb9ea629c993d9bad83147)

#### [9.6.1](https://github.com/Cecilapp/Cecil/compare/9.6.0...9.6.1)

> 3 October 2026

- chore(deps): move vips driver to dev dependencies and document setup [`0b0613b`](https://github.com/Cecilapp/Cecil/commit/0b0613bc1a509991af6925a9efb61b40846d3db8)

#### [9.6.0](https://github.com/Cecilapp/Cecil/compare/9.5.0...9.6.0)

> 3 October 2026

- feat(image): add ICO file support with resize and extraction methods [`#2483`](https://github.com/Cecilapp/Cecil/pull/2483)
- feat(image): prefer Imagick, then Vips, then GD as fallback [`#2484`](https://github.com/Cecilapp/Cecil/pull/2484)
- refactor: modernize PHP 8.3 typing, fix sorting/TOC bugs and drop Scrutinizer [`#2462`](https://github.com/Cecilapp/Cecil/pull/2462)
- test: add unit tests for converter and doctor classes [`ba86cd7`](https://github.com/Cecilapp/Cecil/commit/ba86cd718bfbb411d3a66a708dabab9436a2a1a4)
- feat(image): replace ext-vips with FFI-based libvips driver [`7b6c041`](https://github.com/Cecilapp/Cecil/commit/7b6c04140e6c02b7e51853e0ccc8901358215098)
- docs(api): regenerate Platform class documentation [`4b26dd3`](https://github.com/Cecilapp/Cecil/commit/4b26dd3ee3ddabaaa2f064e15a0049e88bdf9729)
- docs(api): update Cecil Asset Image class line numbers for isVipsAvailable method [`3e1b228`](https://github.com/Cecilapp/Cecil/commit/3e1b228e51bd347e5c871142d58da7b9e822e891)
- refactor(platform): extract browser opening logic and simplify OS detection [`1215acb`](https://github.com/Cecilapp/Cecil/commit/1215acbef9cbb3cf69b2946fcbf9a852f1ef1a2e)
- fix(metatags): use non-canonical URLs for favicon assets + ico last [`37d5ead`](https://github.com/Cecilapp/Cecil/commit/37d5eadb94c0b6352448dcd6f4540c2054577953)
- fix(converter): simplify JSON parsing and remove unused file parameter [`117388e`](https://github.com/Cecilapp/Cecil/commit/117388ebfe59ff75d8ed0e49854fa45199e57cd0)
- fix(assets): skip asset if file already exists in output [`52a8c48`](https://github.com/Cecilapp/Cecil/commit/52a8c48efd3b72403bbee4aefa00fa88c146bedb)
- chore(test): enable coverage for unit and integration tests [`416d7ba`](https://github.com/Cecilapp/Cecil/commit/416d7baa67e4ebc2813013573825bc991f376103)
- fix(metatags): remove unnecessary image resize filter [`2ade082`](https://github.com/Cecilapp/Cecil/commit/2ade0825c1c809198a76b8eb0d3cac17dc373428)
- fix(platform): use named argument for exec result code [`9d8d64c`](https://github.com/Cecilapp/Cecil/commit/9d8d64c39514c961eec569069da37c0f04272301)

#### [9.5.0](https://github.com/Cecilapp/Cecil/compare/9.4.3...9.5.0)

> 2 October 2026

- chore(deps): bump symfony/polyfill-intl-icu from 1.38.0 to 1.43.0 [`#2481`](https://github.com/Cecilapp/Cecil/pull/2481)
- feat(skills): add cecil-theme skill and update documentation [`6c58bd4`](https://github.com/Cecilapp/Cecil/commit/6c58bd410e5d7fa4010923e9699e2772b4ce00d4)
- feat(taxonomy): add term layout template and URL encoding [`ace283f`](https://github.com/Cecilapp/Cecil/commit/ace283fba5520e5f46aac737a5650f39cbb4a748)
- docs: update page descriptions and timestamps [`7cee9b7`](https://github.com/Cecilapp/Cecil/commit/7cee9b75ca2d38c571421cb4c59560c01c2af865)
- docs(layouts): update README with new templates and reorganize structure [`42d67da`](https://github.com/Cecilapp/Cecil/commit/42d67da032033e7c0e77e6b0d29cda69d9446c30)

#### [9.4.3](https://github.com/Cecilapp/Cecil/compare/9.4.2...9.4.3)

> 30 September 2026

- fix(asset): normalize Windows path separators in dark asset path [`0c75e14`](https://github.com/Cecilapp/Cecil/commit/0c75e14bd062e0734c4c5433d07a1ce2748efd10)

#### [9.4.2](https://github.com/Cecilapp/Cecil/compare/9.4.1...9.4.2)

> 29 September 2026

- fix(assets): build images srcset and sources URLs with Url [`#2480`](https://github.com/Cecilapp/Cecil/pull/2480)

#### [9.4.1](https://github.com/Cecilapp/Cecil/compare/9.4.0...9.4.1)

> 28 September 2026

- fix(asset): truncate long filenames to filesystem limit [`420a62c`](https://github.com/Cecilapp/Cecil/commit/420a62c3b0ae7ede5ca57b27d497aaa10d3004c6)
- fix(util): remove isRemoteExists method and simplify remote file validation [`5aa530f`](https://github.com/Cecilapp/Cecil/commit/5aa530fda992f556ebb7fee397799223b3dfb12f)
- docs(cecil): clarify build steps, template lookup, and add extensions documentation [`f22bf76`](https://github.com/Cecilapp/Cecil/commit/f22bf76cb878eaa4dabe7f8e904b7e508bd382de)

#### [9.4.0](https://github.com/Cecilapp/Cecil/compare/9.3.1...9.4.0)

> 28 September 2026

- feat(image_from_website): add image fallbacks and cache resolved image URL [`#2479`](https://github.com/Cecilapp/Cecil/pull/2479)
- docs(api): remove normalizeString method documentation [`21847f5`](https://github.com/Cecilapp/Cecil/commit/21847f56875fd705300679ae29a1242622ac651d)

#### [9.3.1](https://github.com/Cecilapp/Cecil/compare/9.3.0...9.3.1)

> 28 September 2026

- chore(deps): update parsedown-toc, intervention/image, and cpu-core-counter [`5efb29b`](https://github.com/Cecilapp/Cecil/commit/5efb29b23d67e2781e6aa7b6d899ec39c8700a45)
- refactor(parsedown): remove redundant normalizeString override [`059ad09`](https://github.com/Cecilapp/Cecil/commit/059ad09583986cce042df7960fd29dc3d28e7d3a)
- chore(readme): remove trailing blank line [`bd2e1e0`](https://github.com/Cecilapp/Cecil/commit/bd2e1e04f04ecc6258aef28bb88b68e46b4bce62)

#### [9.3.0](https://github.com/Cecilapp/Cecil/compare/9.2.1...9.3.0)

> 28 September 2026

- feat(html): add image placeholder option to html function [`#2477`](https://github.com/Cecilapp/Cecil/pull/2477)
- chore: update default branch references from master to main [`b8900da`](https://github.com/Cecilapp/Cecil/commit/b8900da6feb241160a53ca197b32d81be37403f8)

#### [9.2.1](https://github.com/Cecilapp/Cecil/compare/9.2.0...9.2.1)

> 26 September 2026

- chore(deps): upgrade Twig and dev dependencies [`1c50655`](https://github.com/Cecilapp/Cecil/commit/1c50655172a2bdc898e2751443c289430605986d)
- fix(jsonld): use ISO 8601 date format [`0063b30`](https://github.com/Cecilapp/Cecil/commit/0063b30c571dbe03c2d79f563c9298d27cd21d08)

#### [9.2.0](https://github.com/Cecilapp/Cecil/compare/9.1.6...9.2.0)

> 25 September 2026

- perf: reduce build memory usage [`#2476`](https://github.com/Cecilapp/Cecil/pull/2476)
- chore(phpunit): increase memory limit [`2f52480`](https://github.com/Cecilapp/Cecil/commit/2f5248028a454148a9c1e2a72cd31ee89cbe1a84)

#### [9.1.6](https://github.com/Cecilapp/Cecil/compare/9.1.5...9.1.6)

> 24 September 2026

- docs(api): regenerate API documentation [`64807d4`](https://github.com/Cecilapp/Cecil/commit/64807d4240aacee17e5163dfaa5b4367ad950567)
- chore(deps): update dependencies [`6b6aaef`](https://github.com/Cecilapp/Cecil/commit/6b6aaef0016fc5e685b4dbeeb3d2e74ee6825a18)
- chore(composer): update php-cs-fixer to v3.95.27 [`22c61c4`](https://github.com/Cecilapp/Cecil/commit/22c61c4e79797b8f6df9a1f154e3ef95ea3e04b5)
- refactor(jsonld): extract image to template parameter [`cede999`](https://github.com/Cecilapp/Cecil/commit/cede999992e420da51fe5171e7cc20df0d26da3b)

#### [9.1.5](https://github.com/Cecilapp/Cecil/compare/9.1.4...9.1.5)

> 22 September 2026

- refactor(twig): implement locale-aware date formatter [`5f19a36`](https://github.com/Cecilapp/Cecil/commit/5f19a36a9c0370ca21197322c82c1c93cdf22157)
- style: remove \ prefix from native PHP functions [`dad1420`](https://github.com/Cecilapp/Cecil/commit/dad142040de39a769cbc9ba41e216192b9ef5fcc)

#### [9.1.4](https://github.com/Cecilapp/Cecil/compare/9.1.3...9.1.4)

> 21 September 2026

- ci: replace blobless checkout with explicit HTTPS clone [`#2474`](https://github.com/Cecilapp/Cecil/pull/2474)
- ci: rename default branch from master to main [`#2472`](https://github.com/Cecilapp/Cecil/pull/2472)
- fix(twig): readtime() returns "0" for texts shorter than 200 words [`#2473`](https://github.com/Cecilapp/Cecil/pull/2473)
- chore(deps): bump twig/intl-extra from 3.26.0 to 3.29.0 [`#2471`](https://github.com/Cecilapp/Cecil/pull/2471)
- feat(feed): add dark mode support [`ef59097`](https://github.com/Cecilapp/Cecil/commit/ef5909780e624c1b85997243a591b708237c4eaa)
- chore(deps): update twig and php-cs-fixer [`a6e060b`](https://github.com/Cecilapp/Cecil/commit/a6e060b3d541cbf1503eab7cf7c6bc20974ae0d2)
- Update README.md [`5be79ad`](https://github.com/Cecilapp/Cecil/commit/5be79adafbcc5f0c99745ab6f1cf8b5862b70dd3)
- chore(circleci): upgrade config to version 2.1 [`2b56a23`](https://github.com/Cecilapp/Cecil/commit/2b56a23b9afe6c94d4cb3a60fec6d0c51ddba924)
- chore(builder): update version to 9.x-dev [`b70db29`](https://github.com/Cecilapp/Cecil/commit/b70db29686eb6b727489da94c57372b04c4807e9)

#### [9.1.3](https://github.com/Cecilapp/Cecil/compare/9.1.2...9.1.3)

> 18 September 2026

- refactor(output): move rel attribute to config [`2c6c167`](https://github.com/Cecilapp/Cecil/commit/2c6c167ceb9bc05939fd5b19a034c50563d6d561)
- docs: Update README.md [`0a638aa`](https://github.com/Cecilapp/Cecil/commit/0a638aa44c58b00135e0c492811a85296a55c233)

#### [9.1.2](https://github.com/Cecilapp/Cecil/compare/9.1.1...9.1.2)

> 17 September 2026

- feat(parsedown): fix heading anchor character encoding [`9b88deb`](https://github.com/Cecilapp/Cecil/commit/9b88deb95a96fd24b2143aa1922ca848e89f2cb7)

#### [9.1.1](https://github.com/Cecilapp/Cecil/compare/9.1.0...9.1.1)

> 16 September 2026

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.95.24 to 3.95.25 [`#2469`](https://github.com/Cecilapp/Cecil/pull/2469)
- chore(deps-dev): bump vincentlanglet/twig-cs-fixer from 4.1.0 to 4.1.1 [`#2467`](https://github.com/Cecilapp/Cecil/pull/2467)
- chore(deps): bump james-heinrich/getid3 from 1.9.25 to 1.9.26 [`#2466`](https://github.com/Cecilapp/Cecil/pull/2466)
- perf: Cache front matter format lookup [`#2460`](https://github.com/Cecilapp/Cecil/pull/2460)
- chore: update deps [`a9c438f`](https://github.com/Cecilapp/Cecil/commit/a9c438f23d66b96bc34523e8e79b6fb7b620304a)
- refactor(home): add recursive page listing macros [`c2c003d`](https://github.com/Cecilapp/Cecil/commit/c2c003da27cde5f450f5a006462a01a7502f062b)
- Update all-contributors table and config [`f619e78`](https://github.com/Cecilapp/Cecil/commit/f619e78115e75f93615f91aad6aa141b0f373d57)
- Update all-contributors docs [`459f943`](https://github.com/Cecilapp/Cecil/commit/459f9436ec0ceb7307f65ccb7045f46cba25e9d2)
- Clarify README licensing information [`e0d643f`](https://github.com/Cecilapp/Cecil/commit/e0d643fab702740d171e5f8e319d38c4072aad6d)

#### [9.1.0](https://github.com/Cecilapp/Cecil/compare/9.0.3...9.1.0)

> 6 September 2026

- feat: use Nette schema for config validation [`#2464`](https://github.com/Cecilapp/Cecil/pull/2464)

#### [9.0.3](https://github.com/Cecilapp/Cecil/compare/9.0.2...9.0.3)

> 5 September 2026

- refactor: normalize page menu parsing in menu step [`55f79bc`](https://github.com/Cecilapp/Cecil/commit/55f79bc070cfc0d47a5f51d6dde005554dd7c178)
- chore: update deps [`54d6a3c`](https://github.com/Cecilapp/Cecil/commit/54d6a3cee669ccb14540cf7c695a072f540b7f77)
- chore: update deps [`1d7bbca`](https://github.com/Cecilapp/Cecil/commit/1d7bbca504160fc6aeab6a0a1a51103737edb1eb)
- fix: skip disabled-language pages earlier [`82edce7`](https://github.com/Cecilapp/Cecil/commit/82edce7c50c51a5fd7f8c7910afb151205177a46)
- Add license header to Twig CS fixer [`4eddfdf`](https://github.com/Cecilapp/Cecil/commit/4eddfdfa1bf457f69b70976295653de54a20bdb4)
- refactor: enhance menu entry logging details [`ea5eb4b`](https://github.com/Cecilapp/Cecil/commit/ea5eb4b63aa6b4a0c99e35a5ccc60464752ae33d)
- fix: Twig include hash argument syntax [`5dc153c`](https://github.com/Cecilapp/Cecil/commit/5dc153c81f0197bac1e5d7517f85ce0336efc26f)
- fix: use canonical section in Section generator [`d2f6995`](https://github.com/Cecilapp/Cecil/commit/d2f699570d326ec23f7aa89d0528455758b038de)

#### [9.0.2](https://github.com/Cecilapp/Cecil/compare/9.0.1...9.0.2)

> 31 August 2026

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.95.22 to 3.95.23 [`#2461`](https://github.com/Cecilapp/Cecil/pull/2461)
- chore: update deps [`a3d6916`](https://github.com/Cecilapp/Cecil/commit/a3d691670bd0a842cf41b1f822871620446c15a3)
- Add Twig CS Fixer to code quality pipeline [`7a0f4b2`](https://github.com/Cecilapp/Cecil/commit/7a0f4b2c88eb704b790a945065b571b4b73f959f)
- refactor: Normalize Twig hash syntax in templates [`34754a7`](https://github.com/Cecilapp/Cecil/commit/34754a7a8ea451beb09c700528794ac1c6da7fcd)
- docs: Regenerate Page API doc line references [`e41bb1e`](https://github.com/Cecilapp/Cecil/commit/e41bb1ec9d1b7a432747f6b1c0969d3ffffcf52a)
- docs: Polish Cecil skill docs [`19e7676`](https://github.com/Cecilapp/Cecil/commit/19e767677762f3bc9513721f9d6aca669b7f96be)
- docs: Document AI agent skill installation [`e02a263`](https://github.com/Cecilapp/Cecil/commit/e02a263634d3b0df46ec1331692953c7a785ed0d)
- ai: Tighten agent instructions [`396dcd4`](https://github.com/Cecilapp/Cecil/commit/396dcd4e088738ba53e91512740c1a477afb26f3)
- fix: adjust header subtitle alignment responsively [`82d122e`](https://github.com/Cecilapp/Cecil/commit/82d122e1875e85b52f770ea780b310e7a0c8f7f3)
- chore: add .twig-cs-fixer.cache to gitignore [`0d00c27`](https://github.com/Cecilapp/Cecil/commit/0d00c27dbd2fed0b8c9404a1842f097fb07116d2)

#### [9.0.1](https://github.com/Cecilapp/Cecil/compare/9.0.0...9.0.1)

> 27 August 2026

- docs: split nested section variables in docs [`375d5f3`](https://github.com/Cecilapp/Cecil/commit/375d5f3c9875ecb0365dda0ce5a60ab7a60d842d)
- fix: handle localized README pages as index [`887c80a`](https://github.com/Cecilapp/Cecil/commit/887c80afaab127f00497414b63b07a0cb562403e)
- chore: use shared Slugifier in Page class [`da0243a`](https://github.com/Cecilapp/Cecil/commit/da0243abf9ec61e330fcf540f4aa3824f9a97bed)

### [9.0.0](https://github.com/Cecilapp/Cecil/compare/8.120.0...9.0.0)

> 26 August 2026

- feat: add nested section hierarchy and breadcrumbs [`#2457`](https://github.com/Cecilapp/Cecil/pull/2457)
- Drop PHP 8.2 and migrate to Image v4 API [`#2438`](https://github.com/Cecilapp/Cecil/pull/2438)
- test: adds comprehensive unit tests for several core classes [`#2455`](https://github.com/Cecilapp/Cecil/pull/2455)
- chore: normalize markdown table alignment in docs [`b736195`](https://github.com/Cecilapp/Cecil/commit/b736195fdb251063c608b6192e472c2ebae2be55)
- fix: Fix nested markup in list templates [`10b13b2`](https://github.com/Cecilapp/Cecil/commit/10b13b278b0d2a7bd487c91e07b631549be82ce0)

#### [8.120.0](https://github.com/Cecilapp/Cecil/compare/8.119.2...8.120.0)

> 26 August 2026

- refactor: replace Page::slugify() with Util\Slugifier::slugify() [`94365e2`](https://github.com/Cecilapp/Cecil/commit/94365e2cd1b624081b6453151fca59f7fb6e1745)
- chore: update deps [`9ecd149`](https://github.com/Cecilapp/Cecil/commit/9ecd1498c676e78a5badac5a44e543da59ded0a3)
- refactor: remove unused Builder import [`09564b2`](https://github.com/Cecilapp/Cecil/commit/09564b27a6546b49cc9f46bd9572bfe313739ad5)
- fix: Fix cache directory error message [`c1a869f`](https://github.com/Cecilapp/Cecil/commit/c1a869f657e9f8c74f03aba46994f134f084272c)
- fix: Fix JSON-LD cache tag whitespace control [`333f607`](https://github.com/Cecilapp/Cecil/commit/333f6070eeebe64195d6deac5b6519d70678fbea)

#### [8.119.2](https://github.com/Cecilapp/Cecil/compare/8.119.1...8.119.2)

> 18 August 2026

- chore(deps): bump actions/setup-node from 6 to 7 [`#2440`](https://github.com/Cecilapp/Cecil/pull/2440)
- perf: Cache language codes before filters in Steps [`#2452`](https://github.com/Cecilapp/Cecil/pull/2452)
- chore: update deps [`cc1e753`](https://github.com/Cecilapp/Cecil/commit/cc1e753a666fa7394db4428ef9a5f3394725b122)
- fix: skip dark image variant lookup for URL assets [`3659e0f`](https://github.com/Cecilapp/Cecil/commit/3659e0f1426a315d85517eacbdd7941858fb172e)

#### [8.119.1](https://github.com/Cecilapp/Cecil/compare/8.119.0...8.119.1)

> 18 August 2026

- fix: stop double-escaping title in auto JSON-LD blocks [`#2450`](https://github.com/Cecilapp/Cecil/pull/2450)

#### [8.119.0](https://github.com/Cecilapp/Cecil/compare/8.118.0...8.119.0)

> 18 August 2026

- feat: optional Dublin Core metatags support [`#2453`](https://github.com/Cecilapp/Cecil/pull/2453)
- chore: remove experimental PHP 8.5 CI matrix entry [`#2454`](https://github.com/Cecilapp/Cecil/pull/2454)

#### [8.118.0](https://github.com/Cecilapp/Cecil/compare/8.117.2...8.118.0)

> 13 August 2026

- feat: add theme toggle to site navigation [`#2449`](https://github.com/Cecilapp/Cecil/pull/2449)

#### [8.117.2](https://github.com/Cecilapp/Cecil/compare/8.117.1...8.117.2)

> 13 August 2026

- fix: handle backslack in jsonld [`#2448`](https://github.com/Cecilapp/Cecil/pull/2448)
- chore(deps-dev): bump phpstan/phpstan from 2.2.7 to 2.2.8 [`#2447`](https://github.com/Cecilapp/Cecil/pull/2447)
- chore(deps-dev): bump squizlabs/php_codesniffer from 4.0.1 to 4.0.4 [`#2446`](https://github.com/Cecilapp/Cecil/pull/2446)
- chore(deps): bump MinoruSekine/setup-scoop from 5.0.0 to 5.0.1 [`#2445`](https://github.com/Cecilapp/Cecil/pull/2445)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.95.17 to 3.95.18 [`#2444`](https://github.com/Cecilapp/Cecil/pull/2444)
- chore(deps-dev): bump phpstan/phpstan from 2.2.6 to 2.2.7 [`#2443`](https://github.com/Cecilapp/Cecil/pull/2443)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.95.15 to 3.95.17 [`#2442`](https://github.com/Cecilapp/Cecil/pull/2442)
- chore(deps-dev): bump phpstan/phpstan from 2.2.5 to 2.2.6 [`#2441`](https://github.com/Cecilapp/Cecil/pull/2441)
- chore: update deps [`bb611af`](https://github.com/Cecilapp/Cecil/commit/bb611af48835ef642e2a490f349fd954ab9a0d4e)
- docs: regenerate API docs for renderer updates [`0615d8a`](https://github.com/Cecilapp/Cecil/commit/0615d8a06f60bb831522f600afc1d4fc437e0cdd)
- fix: remove unused serve build output arg [`81b4b6f`](https://github.com/Cecilapp/Cecil/commit/81b4b6f7f3a05705884292ec89ef656d3f054aee)
- Silence headers.ini write message in serve [`4ece039`](https://github.com/Cecilapp/Cecil/commit/4ece03910479d77639abfa17affe1e71ef7db37b)

#### [8.117.1](https://github.com/Cecilapp/Cecil/compare/8.117.0...8.117.1)

> 24 July 2026

- fix: Removes the default `content_template` [`5eeabdd`](https://github.com/Cecilapp/Cecil/commit/5eeabdd2d46d10e1864e46bb6d09948cf4c69622)

#### [8.117.0](https://github.com/Cecilapp/Cecil/compare/8.116.2...8.117.0)

> 24 July 2026

- refactor: drop shortcode templates from layouts [`34b1fb8`](https://github.com/Cecilapp/Cecil/commit/34b1fb8e87db391a3bd815dd6f50982cac374574)
- refactor: unify shortcode template naming in fixtures [`a692caa`](https://github.com/Cecilapp/Cecil/commit/a692caa25a739ca237029a9d003c300ea38ce225)

#### [8.116.2](https://github.com/Cecilapp/Cecil/compare/8.116.1...8.116.2)

> 21 July 2026

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.95.13 to 3.95.15 [`#2439`](https://github.com/Cecilapp/Cecil/pull/2439)
- chore(deps): bump DavidAnson/markdownlint-cli2-action from 23 to 24 [`#2435`](https://github.com/Cecilapp/Cecil/pull/2435)
- chore: update deps [`c8ad893`](https://github.com/Cecilapp/Cecil/commit/c8ad893fc2207dd914944ca3682113004a309bd0)
- fix: disable highlight.js background colors [`6d35b14`](https://github.com/Cecilapp/Cecil/commit/6d35b148ec65ed0a46ea2b5ce51b32cff4969ede)
- Change locale export to C.UTF-8 [`24b9315`](https://github.com/Cecilapp/Cecil/commit/24b9315b96de715f34214c7e71342ba4a673492b)

#### [8.116.1](https://github.com/Cecilapp/Cecil/compare/8.116.0...8.116.1)

> 11 July 2026

- fix: require locale for translation extraction [`6995f33`](https://github.com/Cecilapp/Cecil/commit/6995f334703dd36bd6bff422aed2d27db44537fb)

#### [8.116.0](https://github.com/Cecilapp/Cecil/compare/8.115.0...8.116.0)

> 10 July 2026

- feat: support custom translation loaders [`#2437`](https://github.com/Cecilapp/Cecil/pull/2437)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.95.12 to 3.95.13 [`#2436`](https://github.com/Cecilapp/Cecil/pull/2436)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.95.11 to 3.95.12 [`#2434`](https://github.com/Cecilapp/Cecil/pull/2434)
- chore(deps): bump MinoruSekine/setup-scoop from 4.0.2 to 5.0.0 [`#2428`](https://github.com/Cecilapp/Cecil/pull/2428)
- chore(deps): bump vlucas/phpdotenv from 5.6.3 to 5.6.4 [`#2432`](https://github.com/Cecilapp/Cecil/pull/2432)
- Optimize page parser file reads [`#2431`](https://github.com/Cecilapp/Cecil/pull/2431)

#### [8.115.0](https://github.com/Cecilapp/Cecil/compare/8.114.2...8.115.0)

> 6 July 2026

- docs: update API documentation [`45bb3bd`](https://github.com/Cecilapp/Cecil/commit/45bb3bd4d060ef33f004c94fc415080f5037500c)
- feat: add doctor:cache command for cache metrics [`cbba83a`](https://github.com/Cecilapp/Cecil/commit/cbba83a6ba03a8dc36fd988381b6324080af70b9)
- refactor: group cmd classes by feature namespace [`8e2302b`](https://github.com/Cecilapp/Cecil/commit/8e2302be076a61137fb084f71d75d49833c8c8bd)
- chore: update deps [`f769270`](https://github.com/Cecilapp/Cecil/commit/f7692703101e12566eadf2bdc402bf1c25d5f016)

#### [8.114.2](https://github.com/Cecilapp/Cecil/compare/8.114.1...8.114.2)

> 5 July 2026

- fix: trim markdown template content output [`b7a11c1`](https://github.com/Cecilapp/Cecil/commit/b7a11c1c0d80f57429b35257056fb5141b8d2d0c)

#### [8.114.1](https://github.com/Cecilapp/Cecil/compare/8.114.0...8.114.1)

> 5 July 2026

- fix: fix section/page filtering in markdown listings [`bd6f20e`](https://github.com/Cecilapp/Cecil/commit/bd6f20e4e84cf4109ccb7e72a212c092d23e9cad)
- chore: refresh French translation files [`4a98b5f`](https://github.com/Cecilapp/Cecil/commit/4a98b5ff8353e1cfa1032cfe35ef5072cdb395c3)
- Fix LLM home links to markdown output [`8b04936`](https://github.com/Cecilapp/Cecil/commit/8b04936ffd8a1835db38bbc7eef26b2d34075d43)

#### [8.114.0](https://github.com/Cecilapp/Cecil/compare/8.113.0...8.114.0)

> 4 July 2026

- chore(deps-dev): bump phpstan/phpstan from 2.2.3 to 2.2.4 [`#2430`](https://github.com/Cecilapp/Cecil/pull/2430)
- feat: add Markdown output format and templates [`2ab2044`](https://github.com/Cecilapp/Cecil/commit/2ab2044cd1c2c5c5991774754105d1642457a704)
- chore: update deps [`5a4bd14`](https://github.com/Cecilapp/Cecil/commit/5a4bd143659e82b4ca02ddf3c1ace82d011218cd)
- feat: add llms.txt output format support [`ed593cd`](https://github.com/Cecilapp/Cecil/commit/ed593cdfb2cb8d4697ae459e8d9ea360c798e57f)
- chore: update deps [`a230985`](https://github.com/Cecilapp/Cecil/commit/a230985a8bdfd48b3a6f3e3e219a325acc0c33ff)
- test: update output format index in ConfigTest [`60cdafc`](https://github.com/Cecilapp/Cecil/commit/60cdafc2229890aced0b1b5f4057aa31634d1d71)
- test: use verbose logger in CacheTest builder [`da51983`](https://github.com/Cecilapp/Cecil/commit/da51983f5b1d589c54c866ca7b55b39372bdec2c)
- test: fix expected output format index in test [`ffcd01f`](https://github.com/Cecilapp/Cecil/commit/ffcd01f9d3e99a039f8fdad1a5b9cd7176daf45d)

#### [8.113.0](https://github.com/Cecilapp/Cecil/compare/8.112.1...8.113.0)

> 2 July 2026

- Enable default syntax highlighting and update documentation [`#2429`](https://github.com/Cecilapp/Cecil/pull/2429)
- chore(deps-dev): bump phpstan/phpstan from 2.2.2 to 2.2.3 [`#2427`](https://github.com/Cecilapp/Cecil/pull/2427)
- chore(deps): bump actions/cache from 5 to 6 [`#2423`](https://github.com/Cecilapp/Cecil/pull/2423)
- chore(deps): bump actions/checkout from 6 to 7 [`#2422`](https://github.com/Cecilapp/Cecil/pull/2422)
- Optimize page loader sorting path comparisons [`#2426`](https://github.com/Cecilapp/Cecil/pull/2426)
- chore(deps): bump spatie/image-optimizer from 1.9.0 to 1.10.0 [`#2425`](https://github.com/Cecilapp/Cecil/pull/2425)
- chore: update deps [`d9e3cc1`](https://github.com/Cecilapp/Cecil/commit/d9e3cc1aba648c0162cfd0e841391f74347fafd9)
- Update SKILL.md [`17756a3`](https://github.com/Cecilapp/Cecil/commit/17756a37f0aeac948ab0e09d63ccb7859a4b0a37)
- Update Scoop manifest license to EUPL-1.2 [`386d32f`](https://github.com/Cecilapp/Cecil/commit/386d32f1c9f7ac633b77033df2a7403be3b163ce)

#### [8.112.1](https://github.com/Cecilapp/Cecil/compare/8.112.0...8.112.1)

> 26 June 2026

- refactor: bump image-optimizer, add error logging [`6d6e1b6`](https://github.com/Cecilapp/Cecil/commit/6d6e1b6495efb7d221ad54dd66c65d98f21b4b7f)
- chore: update composer.lock [`2842af0`](https://github.com/Cecilapp/Cecil/commit/2842af0b74022c28740b59ca3d3823e372881cd4)

#### [8.112.0](https://github.com/Cecilapp/Cecil/compare/8.111.2...8.112.0)

> 25 June 2026

- feat: add serve:background and serve:log commands [`#2424`](https://github.com/Cecilapp/Cecil/pull/2424)

#### [8.111.2](https://github.com/Cecilapp/Cecil/compare/8.111.1...8.111.2)

> 23 June 2026

- chore: update deps [`0044096`](https://github.com/Cecilapp/Cecil/commit/004409600a24b31ec64fcaeb40daaeb34b840b87)
- fix: adjust OpenGraph image resize height to 628 [`0d00f6c`](https://github.com/Cecilapp/Cecil/commit/0d00f6c7d7c489bc6e3622f71d2e20c361512849)

#### [8.111.1](https://github.com/Cecilapp/Cecil/compare/8.111.0...8.111.1)

> 23 June 2026

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.95.8 to 3.95.9 [`#2421`](https://github.com/Cecilapp/Cecil/pull/2421)
- chore: update deps [`e4c9463`](https://github.com/Cecilapp/Cecil/commit/e4c9463ade031a0fd74d4083af90504709b849f8)
- style: change app header [`d0cc045`](https://github.com/Cecilapp/Cecil/commit/d0cc0454bf422a22f3575285e13f375526f64aa6)
- fix: remove Parsedown caching in Converter [`1f6243b`](https://github.com/Cecilapp/Cecil/commit/1f6243b9847c99c4ac2638e1e25d45cafe8ba174)
- dos: minor update [`d268863`](https://github.com/Cecilapp/Cecil/commit/d268863351d923e350ed922b3adbcbe03742abe1)
- docs: minor fix [`171fc48`](https://github.com/Cecilapp/Cecil/commit/171fc48e583d7e48819163768d8a0c4383cd1fec)

#### [8.111.0](https://github.com/Cecilapp/Cecil/compare/8.110.0...8.111.0)

> 19 June 2026

- feat: add incremental build option to serve [`#2420`](https://github.com/Cecilapp/Cecil/pull/2420)
- docs: add starter kits to Quick Start [`ec66601`](https://github.com/Cecilapp/Cecil/commit/ec6660169a6372a53e180acbaf145cde8baeb609)
- docs: link starter kits [`8721a8e`](https://github.com/Cecilapp/Cecil/commit/8721a8e7993c601e8ca2107bf8038189435cbed5)
- ci: update checkout action to fetch full history [`82271db`](https://github.com/Cecilapp/Cecil/commit/82271db75ae720cdb5da75a73f948e39c06152fa)

#### [8.110.0](https://github.com/Cecilapp/Cecil/compare/8.109.0...8.110.0)

> 17 June 2026

- perf: record layout cache stats and display metrics [`#2419`](https://github.com/Cecilapp/Cecil/pull/2419)

#### [8.109.0](https://github.com/Cecilapp/Cecil/compare/8.108.3...8.109.0)

> 17 June 2026

- perf: cache Parsedown/highlighter/image processing and add asset dedup metrics [`#2418`](https://github.com/Cecilapp/Cecil/pull/2418)
- docs: update deployment docs and CI workflow versions [`ca7f475`](https://github.com/Cecilapp/Cecil/commit/ca7f4751c01249c90e544dc39e13a3f1c651fb01)
- ci: clean up workflows and remove fetch-depth [`3b46a2c`](https://github.com/Cecilapp/Cecil/commit/3b46a2c1a084d5214a55d24a658294e2b37305be)

#### [8.108.3](https://github.com/Cecilapp/Cecil/compare/8.108.2...8.108.3)

> 16 June 2026

- refactor: ShowContent to use TreeHelper [`9b61b00`](https://github.com/Cecilapp/Cecil/commit/9b61b00f2c4fa864686de8c701b6b7ea0e36497f)

#### [8.108.2](https://github.com/Cecilapp/Cecil/compare/8.108.1...8.108.2)

> 16 June 2026

- fix: sorts show:content command results [`157ccaa`](https://github.com/Cecilapp/Cecil/commit/157ccaa0f05b52c53561167ac094fa46357c7961)

#### [8.108.1](https://github.com/Cecilapp/Cecil/compare/8.108.0...8.108.1)

> 16 June 2026

- docs: add DoctorFrontmatter docs and update API docs [`2c1e46d`](https://github.com/Cecilapp/Cecil/commit/2c1e46d0170efa85ee3ee46c128f31e41a39569f)
- fix: conditionally include feedback row in summary [`f438673`](https://github.com/Cecilapp/Cecil/commit/f438673b6dba8f52db53b77383f864813823b8cf)
- chore: update deps [`2e1a117`](https://github.com/Cecilapp/Cecil/commit/2e1a1172ceb229b051995a5ffb0c9b326b089a36)
- ci: add token input to gh-release workflow [`a880fc2`](https://github.com/Cecilapp/Cecil/commit/a880fc21f901789b3149c57815f2f7ec9a5463d9)
- docs: add @param string $level to DoctorSeo docblock [`5657a29`](https://github.com/Cecilapp/Cecil/commit/5657a29112d30548db75e5b64e0bb5a5421ed640)
- Add phpdoc instruction for src API updates [`a6ee20f`](https://github.com/Cecilapp/Cecil/commit/a6ee20f66fc9b2b1f9b2c4584867d0f8aa744c12)

#### [8.108.0](https://github.com/Cecilapp/Cecil/compare/8.107.3...8.108.0)

> 15 June 2026

- feat: add --feedback option to doctor:seo command [`dc6924e`](https://github.com/Cecilapp/Cecil/commit/dc6924e360df6060ab88770f93bf2e698bd5eb6b)

#### [8.107.3](https://github.com/Cecilapp/Cecil/compare/8.107.2...8.107.3)

> 15 June 2026

- docs: minor changes [`1359600`](https://github.com/Cecilapp/Cecil/commit/13596001f0210a835f6b63969e689fc5830bc956)
- refactor: truncate long page labels in SEO command [`266361a`](https://github.com/Cecilapp/Cecil/commit/266361a32cb0888309c6d70aba246d4067b79f8a)

#### [8.107.2](https://github.com/Cecilapp/Cecil/compare/8.107.1...8.107.2)

> 15 June 2026

- fix: require delimiters on own line in Parser regex [`e5a0d33`](https://github.com/Cecilapp/Cecil/commit/e5a0d33f0e21f0d643e6b59f02a493bec111f8af)

#### [8.107.1](https://github.com/Cecilapp/Cecil/compare/8.107.0...8.107.1)

> 15 June 2026

- docs: group commands [`340bf4b`](https://github.com/Cecilapp/Cecil/commit/340bf4b3aec81dd13cc6d3c9b0d1d08d68dac867)
- fix: wrap frontmatter details to limit width [`307d8d3`](https://github.com/Cecilapp/Cecil/commit/307d8d321879879f84fc0861ab60133dbf8530e1)

#### [8.107.0](https://github.com/Cecilapp/Cecil/compare/8.106.6...8.107.0)

> 15 June 2026

- feat: add doctor:frontmatter command [`#2417`](https://github.com/Cecilapp/Cecil/pull/2417)
- Enhance Cecil docs: templates, i18n, pagination [`51859d3`](https://github.com/Cecilapp/Cecil/commit/51859d33f2083b76ed6486bb68edeb498a8b697d)
- chore: rename command to clear:temporary and add alias [`aa0a824`](https://github.com/Cecilapp/Cecil/commit/aa0a824133284f90eca7f3fa6c068c0660fde172)

#### [8.106.6](https://github.com/Cecilapp/Cecil/compare/8.106.5...8.106.6)

> 15 June 2026

- fix: default-language page for x-default alternate [`91e7436`](https://github.com/Cecilapp/Cecil/commit/91e743666df58fcbad2a7c084c0091624b55f858)

#### [8.106.5](https://github.com/Cecilapp/Cecil/compare/8.106.4...8.106.5)

> 14 June 2026

- docs: update API docs [`3b1d2cf`](https://github.com/Cecilapp/Cecil/commit/3b1d2cfe1410761761edb57407bc41f951b33e4c)
- refactor: load PHP requirements from composer.json [`5df9d7d`](https://github.com/Cecilapp/Cecil/commit/5df9d7d4df1d5217ceeae92897392a07367e19cb)
- fix: adjust PHAR composer path and Box config [`9e0fce5`](https://github.com/Cecilapp/Cecil/commit/9e0fce5b277ec487d761a961edca8f9cc98164aa)
- docs: minor fix [`b1c57c1`](https://github.com/Cecilapp/Cecil/commit/b1c57c1b082794e99d110631a44a0d39136b9c3f)

#### [8.106.4](https://github.com/Cecilapp/Cecil/compare/8.106.3...8.106.4)

> 13 June 2026

- Apply fixes from StyleCI [`#2415`](https://github.com/Cecilapp/Cecil/pull/2415)
- style: use CecilStyle console helper [`cb48a29`](https://github.com/Cecilapp/Cecil/commit/cb48a29a73d5e6097e3fbe5f02718f5220978b8a)
- chore: update French translations metadata [`ff5c8ff`](https://github.com/Cecilapp/Cecil/commit/ff5c8ff3c380f12642d4c899c090e60e645fc43c)
- chore: cleaning code [`fe4f898`](https://github.com/Cecilapp/Cecil/commit/fe4f89843de8559e836f191facfee722dda75a5e)

#### [8.106.3](https://github.com/Cecilapp/Cecil/compare/8.106.2...8.106.3)

> 13 June 2026

- refactor: add Doctor services and refactor commands [`#2414`](https://github.com/Cecilapp/Cecil/pull/2414)
- refactor: add clear:output and clear:tmp commands [`#2413`](https://github.com/Cecilapp/Cecil/pull/2413)
- chore: cleaning files [`79da630`](https://github.com/Cecilapp/Cecil/commit/79da6308468a7a3d30bd998b9f3cc009246f8ba0)
- chore: update deps [`d34825a`](https://github.com/Cecilapp/Cecil/commit/d34825a4814475de69359eeba9e056fb30ae630d)
- refactor: path resolution and realpath usage [`8efa004`](https://github.com/Cecilapp/Cecil/commit/8efa004f24353c6b6a99fb9475a137c780b50098)
- fix: path argument in site existence check [`ef130d9`](https://github.com/Cecilapp/Cecil/commit/ef130d9fbb999edb4e58c56442b99b279e2ff358)
- fix: remove title output from Clear command [`0c84088`](https://github.com/Cecilapp/Cecil/commit/0c8408820cccb82948408549027aa13e1081d063)

#### [8.106.2](https://github.com/Cecilapp/Cecil/compare/8.106.1...8.106.2)

> 13 June 2026

- refactor: use SymfonyStyle titles and success messages [`#2412`](https://github.com/Cecilapp/Cecil/pull/2412)
- test: add CLI 'about' integration test [`eed39cd`](https://github.com/Cecilapp/Cecil/commit/eed39cd6f2c0559ff10430f6b79d8dd22f4ed39a)

#### [8.106.1](https://github.com/Cecilapp/Cecil/compare/8.106.0...8.106.1)

> 13 June 2026

- doc: document loading of .env at startup [`a635e10`](https://github.com/Cecilapp/Cecil/commit/a635e10956e5930892522213504067a148710013)
- test: remove debug echo output from CLI tests [`5293525`](https://github.com/Cecilapp/Cecil/commit/5293525b9731f9a146177119aa112c94c534e78a)
- fix: check for 'path' argument before access [`75ceae4`](https://github.com/Cecilapp/Cecil/commit/75ceae46199e968c2acd4eb7f5dc84bdeb313b9d)

#### [8.106.0](https://github.com/Cecilapp/Cecil/compare/8.105.0...8.106.0)

> 13 June 2026

- feat: add dotenv support and load .env [`#2411`](https://github.com/Cecilapp/Cecil/pull/2411)

#### [8.105.0](https://github.com/Cecilapp/Cecil/compare/8.104.2...8.105.0)

> 13 June 2026

- feat: add doctor:seo command with docs and tests [`#2408`](https://github.com/Cecilapp/Cecil/pull/2408)

#### [8.104.2](https://github.com/Cecilapp/Cecil/compare/8.104.1...8.104.2)

> 12 June 2026

- refactor: rename stop command to serve:stop [`#2409`](https://github.com/Cecilapp/Cecil/pull/2409)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.95.4 to 3.95.5 [`#2407`](https://github.com/Cecilapp/Cecil/pull/2407)
- docs: add doctor command and reorganize commands [`943bd25`](https://github.com/Cecilapp/Cecil/commit/943bd25f757c2fa66c94f76b29cad9989d1bd576)
- docs: tweak metatags section and bump date [`b123b1a`](https://github.com/Cecilapp/Cecil/commit/b123b1a445733aec110b727cd0c068f3d97687bc)
- Remove pages.prefix.separator from config docs [`924a223`](https://github.com/Cecilapp/Cecil/commit/924a2239e1ff863b4a86bab0ae1aa39ba713d59b)
- Add workflow_dispatch trigger to changelog workflow [`41eb9ca`](https://github.com/Cecilapp/Cecil/commit/41eb9ca389a91b0930cdaeec8994e8ebb10d3a46)

#### [8.104.1](https://github.com/Cecilapp/Cecil/compare/8.104.0...8.104.1)

> 9 June 2026

- doc: add English architecture doc; update French doc [`fa1c352`](https://github.com/Cecilapp/Cecil/commit/fa1c3522bdc3c446d263fdde3802f1d1b3acd0ef)
- doc: document 'stop' command and background option [`228ca49`](https://github.com/Cecilapp/Cecil/commit/228ca49dc5208b4fce9cb1038aef68c2a25495ed)
- test: refactor CLI tests logging and names [`3c504fe`](https://github.com/Cecilapp/Cecil/commit/3c504fe9327653ed8fe6ecb46ecc57b78f316502)
- chore: update deps [`72ac2c3`](https://github.com/Cecilapp/Cecil/commit/72ac2c37e8cda4d493f0f30171ae819b1de35f98)
- refactor: remove log file redirection from detached server start [`fa2ea99`](https://github.com/Cecilapp/Cecil/commit/fa2ea99ab6071897f767acf4dc2ed5f9659cda7c)
- test: Make CLI tests Windows-compatible [`c4e9aaf`](https://github.com/Cecilapp/Cecil/commit/c4e9aafdc800a834115700ec3df71fc646b93c0a)
- chore: update deps [`37281bb`](https://github.com/Cecilapp/Cecil/commit/37281bb3e6194b831916d305a7664b832d3c3105)
- Update AGENTS.md with workflow and docs rules [`63a06a5`](https://github.com/Cecilapp/Cecil/commit/63a06a573977e53ecb212323c3b0fefdaf046fe9)
- fix: remove explicit nohup output redirection [`1ce3c49`](https://github.com/Cecilapp/Cecil/commit/1ce3c4995f05f0e06823e74cd1d744d2c0401eb6)
- test: skip flaky serve background test in CI [`a3358d5`](https://github.com/Cecilapp/Cecil/commit/a3358d5f5cf3fcdd2fadcbb788ba28d76e7d6ea3)

#### [8.104.0](https://github.com/Cecilapp/Cecil/compare/8.103.0...8.104.0)

> 9 June 2026

- feat: add background serve mode and stop command [`#2403`](https://github.com/Cecilapp/Cecil/pull/2403)

#### [8.103.0](https://github.com/Cecilapp/Cecil/compare/8.102.1...8.103.0)

> 6 June 2026

- feat: enhance Doctor checks and diagnostics [`#2402`](https://github.com/Cecilapp/Cecil/pull/2402)
- chore(deps-dev): bump phpstan/phpstan from 2.2.1 to 2.2.2 [`#2401`](https://github.com/Cecilapp/Cecil/pull/2401)
- ci: Pin CI runners to specific OS versions [`9911bd9`](https://github.com/Cecilapp/Cecil/commit/9911bd9b97a879b8cf28a9c8b36edd13c222bd6e)

#### [8.102.1](https://github.com/Cecilapp/Cecil/compare/8.102.0...8.102.1)

> 4 June 2026

- fix: log and skip unsupported/empty data files [`#2400`](https://github.com/Cecilapp/Cecil/pull/2400)

#### [8.102.0](https://github.com/Cecilapp/Cecil/compare/8.101.0...8.102.0)

> 4 June 2026

- refactor: extract metrics and pages display [`69c0e88`](https://github.com/Cecilapp/Cecil/commit/69c0e88fd89034aa8a2ab6bd15451c2421cfd8a8)
- fix: restore original logger and guard progress bar [`a915848`](https://github.com/Cecilapp/Cecil/commit/a9158488865e5fe314c40142fe436ca8ec8d47b9)
- fix: normalize build output and clear progress bar [`fd886dc`](https://github.com/Cecilapp/Cecil/commit/fd886dc7690cedd4051c9c357b54a2cebf51e5f1)
- fix: support --no-ansi in Serve command [`5d8a1d9`](https://github.com/Cecilapp/Cecil/commit/5d8a1d95e7f1abb064818ec5db1221852d69d005)

#### [8.101.0](https://github.com/Cecilapp/Cecil/compare/8.100.0...8.101.0)

> 4 June 2026

- feat: add total duration row with diff to metrics [`#2397`](https://github.com/Cecilapp/Cecil/pull/2397)
- feat: show progress bar during build [`#2398`](https://github.com/Cecilapp/Cecil/pull/2398)
- chore: update deps [`6f3d130`](https://github.com/Cecilapp/Cecil/commit/6f3d130e79cc7b85267dcd0ca9b6a9791ad9bf2e)

#### [8.100.0](https://github.com/Cecilapp/Cecil/compare/8.99.0...8.100.0)

> 3 June 2026

- Doctor, improve cache cleanup and config validation [`#2396`](https://github.com/Cecilapp/Cecil/pull/2396)
- feat: add commit message generation instructions for Copilot [`4b45f1f`](https://github.com/Cecilapp/Cecil/commit/4b45f1fb1c98a4fab675ec2fc4b5052acebf6ec0)
- Update demo GIFs [`c401fd8`](https://github.com/Cecilapp/Cecil/commit/c401fd851620f7accd3c80abac6fe5c1a2278aa1)
- doc: Update demo media assets [`c3c0717`](https://github.com/Cecilapp/Cecil/commit/c3c0717b6e508f482ea11bb2101e994056d2bacc)

#### [8.99.0](https://github.com/Cecilapp/Cecil/compare/8.98.0...8.99.0)

> 31 May 2026

- perf: Build translations index [`#2395`](https://github.com/Cecilapp/Cecil/pull/2395)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.95.2 to 3.95.3 [`#2394`](https://github.com/Cecilapp/Cecil/pull/2394)
- chore(deps-dev): bump phpstan/phpstan from 2.2.0 to 2.2.1 [`#2392`](https://github.com/Cecilapp/Cecil/pull/2392)
- Add Cecil review agent, PHP rules & PR workflow [`f6800fd`](https://github.com/Cecilapp/Cecil/commit/f6800fd1dfd9fdbdfc221785f0b53254333d2d77)
- test: add Collection tests; bump scripts [`cbe5a71`](https://github.com/Cecilapp/Cecil/commit/cbe5a71557483812ccd14139b8620e8b05edf9c6)
- refactor: use single Cache instance in Asset [`d6d8d0a`](https://github.com/Cecilapp/Cecil/commit/d6d8d0aa468622dac88bf3370ac7895af3ab4ffe)
- Update README.md [`c25fa57`](https://github.com/Cecilapp/Cecil/commit/c25fa575f3817b61322291b1abcdf738730234a8)
- Create AGENTS.md [`45ad28d`](https://github.com/Cecilapp/Cecil/commit/45ad28d2763c01c69aee1c277197c48211e9050c)
- Delete AGENTS.md [`7ba7c7a`](https://github.com/Cecilapp/Cecil/commit/7ba7c7adb41044bd9d1b33d0468d12face2efc29)
- refactor: rebuild missing asset cache file [`1718d9e`](https://github.com/Cecilapp/Cecil/commit/1718d9e26701503492a1bb40455a6bef8b93afa9)
- refactor: consolidate asset cache logic [`bbadfaa`](https://github.com/Cecilapp/Cecil/commit/bbadfaa5524966af303e9e7f4fdd0c5ba041d496)
- chore: update deps [`2ca01f8`](https://github.com/Cecilapp/Cecil/commit/2ca01f8b27868d3357c7e6a7d8394d86842af334)
- Enhance PR response skill template [`0f2110c`](https://github.com/Cecilapp/Cecil/commit/0f2110c6de4250605397002fb2c8dc982df945c3)
- Update dependabot.yml [`fb909f4`](https://github.com/Cecilapp/Cecil/commit/fb909f474fa8c9e0152cd9ef48ad0fa2535008cd)
- Set review agent to strict mode and expand checks [`6473689`](https://github.com/Cecilapp/Cecil/commit/6473689978c96d1e85ca8b07222bc45b2b6b5f43)
- Refactor release section and update sponsor links [`77f872c`](https://github.com/Cecilapp/Cecil/commit/77f872c8f2019aaa6ca7d781b7900b3c6581dca4)
- refactor: remove ReturnTypeWillChange attributes [`d57e3a9`](https://github.com/Cecilapp/Cecil/commit/d57e3a94d2aefa446c3762b2fb9a6945b57add3f)

#### [8.98.0](https://github.com/Cecilapp/Cecil/compare/8.97.0...8.98.0)

> 29 May 2026

- feat: disable translation for inline and fenced code [`#2390`](https://github.com/Cecilapp/Cecil/pull/2390)
- doc: minor fix [`40be730`](https://github.com/Cecilapp/Cecil/commit/40be730e8eef0ed64b8448c565d14b4f941c23c4)

#### [8.97.0](https://github.com/Cecilapp/Cecil/compare/8.96.1...8.97.0)

> 29 May 2026

- feat: add layouts.autoescape option [`#2388`](https://github.com/Cecilapp/Cecil/pull/2388)
- chore(deps): bump twig/twig from 3.26.0 to 3.27.0 [`#2387`](https://github.com/Cecilapp/Cecil/pull/2387)
- chore(deps-dev): bump phpstan/phpstan from 2.1.56 to 2.2.0 [`#2386`](https://github.com/Cecilapp/Cecil/pull/2386)
- chore(deps-dev): bump phpstan/phpstan from 2.1.55 to 2.1.56 [`#2385`](https://github.com/Cecilapp/Cecil/pull/2385)
- doc: expand configuration docs: pages & assets [`f8eb0b0`](https://github.com/Cecilapp/Cecil/commit/f8eb0b08cc25f2b5ac4d03d8979ea6563223df9c)
- chore: update deps [`ac90936`](https://github.com/Cecilapp/Cecil/commit/ac90936111ad1be337f78a02cfb464608a9e5cec)
- doc: add architecture diagram and docs [`8970a08`](https://github.com/Cecilapp/Cecil/commit/8970a08ba38c5b6c93269e796638b3cd64fd04aa)
- docs: rename and reformat architecture doc [`ae80880`](https://github.com/Cecilapp/Cecil/commit/ae80880b2913a27b2123b8ca1423e19559dcc375)
- doc: add dark-image variant note and bump dates [`4ba4b8c`](https://github.com/Cecilapp/Cecil/commit/4ba4b8ccb869c6b5692e290d0ffd7a995602425b)

#### [8.96.1](https://github.com/Cecilapp/Cecil/compare/8.96.0...8.96.1)

> 26 May 2026

- fix: use _path key for dark asset lookup [`eb4fbfd`](https://github.com/Cecilapp/Cecil/commit/eb4fbfd34c1955529c587f73ff083d748cf942f9)

#### [8.96.0](https://github.com/Cecilapp/Cecil/compare/8.95.1...8.96.0)

> 25 May 2026

- refactor: asset handling and add renderer extensions [`#2383`](https://github.com/Cecilapp/Cecil/pull/2383)
- chore(deps): bump symfony/polyfill-intl-icu from 1.37.0 to 1.38.0 [`#2384`](https://github.com/Cecilapp/Cecil/pull/2384)
- docs: update API documentation [`944336a`](https://github.com/Cecilapp/Cecil/commit/944336ac9fa51a47be8ab585829cac4193c6bf3b)

#### [8.95.1](https://github.com/Cecilapp/Cecil/compare/8.95.0...8.95.1)

> 25 May 2026

- Set permissions for copied server files [`7f5770e`](https://github.com/Cecilapp/Cecil/commit/7f5770e19a0b24692e926e97efe4ec5dde147f8b)

#### [8.95.0](https://github.com/Cecilapp/Cecil/compare/8.94.5...8.95.0)

> 25 May 2026

- feat: add dark-mode image variant support [`#2377`](https://github.com/Cecilapp/Cecil/pull/2377)
- Use flex layout for nav and allow wrapping [`757f0db`](https://github.com/Cecilapp/Cecil/commit/757f0db86a330af0e84e0d83ce5c1db19495a004)

#### [8.94.5](https://github.com/Cecilapp/Cecil/compare/8.94.4...8.94.5)

> 25 May 2026

- Update composer.json and composer.lock [`139478b`](https://github.com/Cecilapp/Cecil/commit/139478b4a1c6a5824119e03f49b2e1019228ee5e)
- fix: Write config after mkdir and chmod subdirs [`7a7666e`](https://github.com/Cecilapp/Cecil/commit/7a7666e78a2d424ffdcaf33fc5c455b2f4857578)
- Update cecil-newsite.png [`68dd5b4`](https://github.com/Cecilapp/Cecil/commit/68dd5b4f759560012f42e49a2fce8c99acce80f7)

#### [8.94.4](https://github.com/Cecilapp/Cecil/compare/8.94.3...8.94.4)

> 23 May 2026

- Add VSCode tasks for common composer commands [`7f7281b`](https://github.com/Cecilapp/Cecil/commit/7f7281bcef86904c200dda76ca37d379bdc0eb92)
- refactor: Reorder and update .gitignore entries [`db1a177`](https://github.com/Cecilapp/Cecil/commit/db1a1772cf7be881ee3e2ced129d1a9a2c742de4)
- Fix misplaced endblock for head in page template [`f604dcc`](https://github.com/Cecilapp/Cecil/commit/f604dccba73e83af1d2639fa6ac3a7f6cab4118f)
- Move SKILL.md to skills/cecil [`31c1e5f`](https://github.com/Cecilapp/Cecil/commit/31c1e5fd2eb5f716d10920fb5c4202f06b7bebbb)

#### [8.94.3](https://github.com/Cecilapp/Cecil/compare/8.94.2...8.94.3)

> 21 May 2026

- fix: Create tmp server dir and improve error msg [`8c7ed11`](https://github.com/Cecilapp/Cecil/commit/8c7ed119ffbad61a2d02849fcf86f5840fac82d4)

#### [8.94.2](https://github.com/Cecilapp/Cecil/compare/8.94.1...8.94.2)

> 20 May 2026

- chore(deps): bump twig/intl-extra from 3.24.0 to 3.26.0 [`#2374`](https://github.com/Cecilapp/Cecil/pull/2374)
- chore(deps): bump twig/twig from 3.25.0 to 3.26.0 [`#2373`](https://github.com/Cecilapp/Cecil/pull/2373)
- fix: Add bottom margin for images in page layout [`7e7741f`](https://github.com/Cecilapp/Cecil/commit/7e7741f4b5b1859a3c170dbd5aaedd636af90eb6)

#### [8.94.1](https://github.com/Cecilapp/Cecil/compare/8.94.0...8.94.1)

> 20 May 2026

- Constrain page content width to 700px [`58c2c3a`](https://github.com/Cecilapp/Cecil/commit/58c2c3a0a48c5b044ec1f0f5805183fa77784450)

#### [8.94.0](https://github.com/Cecilapp/Cecil/compare/8.93.1...8.94.0)

> 19 May 2026

- Replace new.css by Pico CSS [`#2372`](https://github.com/Cecilapp/Cecil/pull/2372)
- chore(deps-dev): bump phpstan/phpstan from 2.1.54 to 2.1.55 [`#2371`](https://github.com/Cecilapp/Cecil/pull/2371)
- chore(deps): bump twig/twig from 3.24.0 to 3.25.0 [`#2369`](https://github.com/Cecilapp/Cecil/pull/2369)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.95.1 to 3.95.2 [`#2368`](https://github.com/Cecilapp/Cecil/pull/2368)
- Harmonize EN documentation quality and align FR counterparts [`#2367`](https://github.com/Cecilapp/Cecil/pull/2367)
- chore(deps-dev): bump phpstan/phpstan from 2.1.53 to 2.1.54 [`#2365`](https://github.com/Cecilapp/Cecil/pull/2365)
- chore(deps-dev): bump phpstan/phpstan from 2.1.51 to 2.1.53 [`#2364`](https://github.com/Cecilapp/Cecil/pull/2364)
- Regenerate API docs [`5d61780`](https://github.com/Cecilapp/Cecil/commit/5d617803ccfbac662f6102b200bc85798c4b6e8f)
- Add SKILL.md: Cecil site builder docs [`207e7d4`](https://github.com/Cecilapp/Cecil/commit/207e7d4843eb52819b65c19f1a03dc69c778d9b5)
- chore: update deps [`59fbe2a`](https://github.com/Cecilapp/Cecil/commit/59fbe2ac17cf182cfdd53bbc4bd230bde97a57f1)
- Add French docs: CDN providers and locale codes [`bf123c6`](https://github.com/Cecilapp/Cecil/commit/bf123c64424e0a4761a62cb8e1e08621723ff6d3)
- docs: Add layouts README and update templates docs [`535380e`](https://github.com/Cecilapp/Cecil/commit/535380e651f28b35f4c4e0715684a705316a948c)
- docs: Reformat layouts README list entries [`2031caa`](https://github.com/Cecilapp/Cecil/commit/2031caaa4816f446919ca6054a148194d17b16ce)
- Add README files for resources folders [`f1aac2b`](https://github.com/Cecilapp/Cecil/commit/f1aac2bd15318d083d6b6107ee09f612f7e348dd)
- Polish templates docs and example layout tree [`c855b12`](https://github.com/Cecilapp/Cecil/commit/c855b1277e7ae091fb40ad20a9cc531e516e5415)
- Bump Symfony deps and add intl Twig fixture [`3533f59`](https://github.com/Cecilapp/Cecil/commit/3533f59ff1a97f52338d0601c1385114f1d29caf)
- docs: Update Copilot instructions and PHP development guidelines for clarity and detail [`5d1b1f4`](https://github.com/Cecilapp/Cecil/commit/5d1b1f40f7379e681658e7aeec6f5220032eec0a)
- chore: update deps [`656ae33`](https://github.com/Cecilapp/Cecil/commit/656ae336095ce31faab19a1da58fa0bd9c65f2b3)
- Enhance Copilot instructions with agents intro [`006b823`](https://github.com/Cecilapp/Cecil/commit/006b823c333f550b62862ea709090c690b1c38a6)
- docs: Remove redundant heading from Templates (FR) [`53574bd`](https://github.com/Cecilapp/Cecil/commit/53574bd67cf3d46178d7b2115687b975e1c0f775)
- ci: Use joutvhu/get-release in workflow [`bd67d9d`](https://github.com/Cecilapp/Cecil/commit/bd67d9dec5e15ecf3373088d35e86011cb3ad122)
- Add AGENTS.md symlink to Copilot instructions [`445af5c`](https://github.com/Cecilapp/Cecil/commit/445af5cc4d8bd7529740ed3bae38e5dba30f4380)

#### [8.93.1](https://github.com/Cecilapp/Cecil/compare/8.93.0...8.93.1)

> 27 April 2026

- Bump deps and use Parsedown base_url option [`#2363`](https://github.com/Cecilapp/Cecil/pull/2363)
- chore(deps): bump symfony/polyfill-intl-icu from 1.36.0 to 1.37.0 [`#2362`](https://github.com/Cecilapp/Cecil/pull/2362)
- chore(deps-dev): bump phpstan/phpstan from 2.1.50 to 2.1.51 [`#2360`](https://github.com/Cecilapp/Cecil/pull/2360)
- chore: update deps [`a47c73c`](https://github.com/Cecilapp/Cecil/commit/a47c73c907e640d2804224a9e73d67060e951c24)
- Add documentation guidelines to instructions [`b46f279`](https://github.com/Cecilapp/Cecil/commit/b46f27996117e8c6c785b817b23c1b96d04b3286)

#### [8.93.0](https://github.com/Cecilapp/Cecil/compare/8.92.0...8.93.0)

> 21 April 2026

- Preserve dash-separated numeric filenames in page URLs [`#2355`](https://github.com/Cecilapp/Cecil/pull/2355)
- chore(deps): bump dependabot/fetch-metadata from 3.0.0 to 3.1.0 [`#2358`](https://github.com/Cecilapp/Cecil/pull/2358)
- chore(deps-dev): bump phpstan/phpstan from 2.1.49 to 2.1.50 [`#2357`](https://github.com/Cecilapp/Cecil/pull/2357)
- docs: simplify localized image headings in docs [`d4a9f4a`](https://github.com/Cecilapp/Cecil/commit/d4a9f4a4bd5dd5db658dc808bacae329513d7ba5)

#### [8.92.0](https://github.com/Cecilapp/Cecil/compare/8.91.0...8.92.0)

> 20 April 2026

- Localize Markdown image assets for translated pages, document behavior, and harden cache pruning shard mapping [`#2353`](https://github.com/Cecilapp/Cecil/pull/2353)

#### [8.91.0](https://github.com/Cecilapp/Cecil/compare/8.90.0...8.91.0)

> 20 April 2026

- Add libvips support to image processing driver selection [`#2356`](https://github.com/Cecilapp/Cecil/pull/2356)
- chore(deps-dev): bump phpstan/phpstan from 2.1.47 to 2.1.49 [`#2354`](https://github.com/Cecilapp/Cecil/pull/2354)
- chore(deps): bump symfony/polyfill-intl-icu from 1.35.0 to 1.36.0 [`#2351`](https://github.com/Cecilapp/Cecil/pull/2351)
- chore: update deps [`fb0ecd3`](https://github.com/Cecilapp/Cecil/commit/fb0ecd3e01538aa777e54c63c4ec6f191db2078e)

#### [8.90.0](https://github.com/Cecilapp/Cecil/compare/8.89.0...8.90.0)

> 15 April 2026

- Add support for `name` property in front matter menu definitions [`#2349`](https://github.com/Cecilapp/Cecil/pull/2349)
- chore(deps-dev): bump ergebnis/composer-normalize from 2.50.0 to 2.51.0 [`#2350`](https://github.com/Cecilapp/Cecil/pull/2350)
- chore(deps): bump symfony/polyfill-intl-icu from 1.34.0 to 1.35.0 [`#2346`](https://github.com/Cecilapp/Cecil/pull/2346)
- docs: clarify vocabularies and examples [`0bdef51`](https://github.com/Cecilapp/Cecil/commit/0bdef518598a167bdf281932631ebb851829f144)

#### [8.89.0](https://github.com/Cecilapp/Cecil/compare/8.88.1...8.89.0)

> 13 April 2026

- Replace cocur/slugify with Symfony String [`#2342`](https://github.com/Cecilapp/Cecil/pull/2342)
- chore(deps): bump softprops/action-gh-release from 2 to 3 [`#2345`](https://github.com/Cecilapp/Cecil/pull/2345)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.94.2 to 3.95.1 [`#2344`](https://github.com/Cecilapp/Cecil/pull/2344)
- chore(deps): bump symfony/polyfill-intl-icu from 1.33.0 to 1.34.0 [`#2343`](https://github.com/Cecilapp/Cecil/pull/2343)
- chore(deps): bump dependabot/fetch-metadata from 2.5.0 to 3.0.0 [`#2338`](https://github.com/Cecilapp/Cecil/pull/2338)
- chore: update deps [`1c181bc`](https://github.com/Cecilapp/Cecil/commit/1c181bc811ad4135ef59901f5dfa965dd386710e)
- chore: update deps [`f29c273`](https://github.com/Cecilapp/Cecil/commit/f29c27360e730f22de5c17a5762a12626b785a6e)
- docs: some fix [`939d731`](https://github.com/Cecilapp/Cecil/commit/939d731e9ed6b1665962fa629c3eda6a1ffe86d9)
- ci: remove contact info from CI commit messages [`96f5c5e`](https://github.com/Cecilapp/Cecil/commit/96f5c5e0403b3874f6e038d3a1492b50d410dc27)
- Update blog fixture date and tags [`4cccecb`](https://github.com/Cecilapp/Cecil/commit/4cccecb7566da0cd50549a5ae2e3ce94ca2b05e1)

#### [8.88.1](https://github.com/Cecilapp/Cecil/compare/8.88.0...8.88.1)

> 1 April 2026

- chore(deps-dev): bump phpstan/phpstan from 2.1.45 to 2.1.46 [`#2341`](https://github.com/Cecilapp/Cecil/pull/2341)
- chore(deps-dev): bump phpstan/phpstan from 2.1.44 to 2.1.45 [`#2340`](https://github.com/Cecilapp/Cecil/pull/2340)
- docs: traduction de la documentation en français [`47aa8ff`](https://github.com/Cecilapp/Cecil/commit/47aa8ffd551fd1b924082818db002d01b0f21767)
- chore: update deps [`8d7eaa4`](https://github.com/Cecilapp/Cecil/commit/8d7eaa405168ae5678651cb2122e5b8fb88a4141)
- docs: fix [`0d02557`](https://github.com/Cecilapp/Cecil/commit/0d0255750cedec0d2163b61f013b84414aedfc07)
- docs: fix french [`6bc6445`](https://github.com/Cecilapp/Cecil/commit/6bc6445c83c4948bbffb1ce3e51094ce9c338c78)
- docs: fix files [`f1af52d`](https://github.com/Cecilapp/Cecil/commit/f1af52d967bab1491e1cac306e41ad31e92c02e7)
- chore: use cecil-bot Git identity in scripts [`f360bc1`](https://github.com/Cecilapp/Cecil/commit/f360bc1afbd74fb5529b7627602134dae29d375f)
- docs: clarify fragments cache usage [`94f5bbe`](https://github.com/Cecilapp/Cecil/commit/94f5bbeedf8ff82756f084f6e416ec24b20cd249)
- docs: clarify fragments cache key hashing [`7f4b9ce`](https://github.com/Cecilapp/Cecil/commit/7f4b9ceb5ef97302df4056d2b353881a771e7026)

#### [8.88.0](https://github.com/Cecilapp/Cecil/compare/8.87.2...8.88.0)

> 26 March 2026

- chore(deps): bump DavidAnson/markdownlint-cli2-action from 22 to 23 [`#2336`](https://github.com/Cecilapp/Cecil/pull/2336)
- chore(deps-dev): bump phpstan/phpstan from 2.1.42 to 2.1.43 [`#2335`](https://github.com/Cecilapp/Cecil/pull/2335)
- docs: add hash docs and fix object hashing [`71ac3b0`](https://github.com/Cecilapp/Cecil/commit/71ac3b0c770c477c11a9c07243948f67f243499a)
- feat: add cache_key Twig helper [`8342252`](https://github.com/Cecilapp/Cecil/commit/8342252fb6d6999de14583b6b87eb278615e9f35)
- chore: update deps [`369b709`](https://github.com/Cecilapp/Cecil/commit/369b7096955658fe68e3b6b7768b412863da3f8d)
- docs: clarify hash docs: support objects, arrays [`860911a`](https://github.com/Cecilapp/Cecil/commit/860911a6553b59bdefadafa6fe8270f2f0a3fb19)

#### [8.87.2](https://github.com/Cecilapp/Cecil/compare/8.87.1...8.87.2)

> 24 March 2026

- fix: remove serve output files instead of tmp dir [`6e99209`](https://github.com/Cecilapp/Cecil/commit/6e992099cca9d486d043e4af770247fe1cde8cbf)

#### [8.87.1](https://github.com/Cecilapp/Cecil/compare/8.87.0...8.87.1)

> 23 March 2026

- ci: use mkdir -p for HOME dir in scripts [`70fd520`](https://github.com/Cecilapp/Cecil/commit/70fd5206eefa74cbbb61d51d888e6e9b9b7620cd)

#### [8.87.0](https://github.com/Cecilapp/Cecil/compare/8.86.0...8.87.0)

> 23 March 2026

- feat: add raw timings, diffs and save metrics [`#2333`](https://github.com/Cecilapp/Cecil/pull/2333)
- chore(deps): bump mislav/bump-homebrew-formula-action from 3 to 4 [`#2332`](https://github.com/Cecilapp/Cecil/pull/2332)
- chore(deps): bump crazy-max/ghaction-import-gpg from 6 to 7 [`#2325`](https://github.com/Cecilapp/Cecil/pull/2325)
- Regenerate API docs: image srcset & HTML util [`68dc101`](https://github.com/Cecilapp/Cecil/commit/68dc101b2a5d78d7e9441491401f18a78bf78ca2)
- Add Copilot instructions file [`e433745`](https://github.com/Cecilapp/Cecil/commit/e43374570299398945fea43d2e77c2ef4f2e6010)
- Add PHP development skill guide [`e78ea37`](https://github.com/Cecilapp/Cecil/commit/e78ea37a0ce0e4bf6b098de911cfc0ea754262a2)

#### [8.86.0](https://github.com/Cecilapp/Cecil/compare/8.86.0-beta-7...8.86.0)

> 23 March 2026

- chore(deps): bump twig/twig from 3.23.0 to 3.24.0 [`#2329`](https://github.com/Cecilapp/Cecil/pull/2329)
- chore(deps): bump twig/cache-extra from 3.23.0 to 3.24.0 [`#2328`](https://github.com/Cecilapp/Cecil/pull/2328)
- chore(deps): bump twig/string-extra from 3.23.0 to 3.24.0 [`#2327`](https://github.com/Cecilapp/Cecil/pull/2327)
- chore(deps-dev): bump phpstan/phpstan from 2.1.40 to 2.1.41 [`#2326`](https://github.com/Cecilapp/Cecil/pull/2326)
- chore(deps): bump actions/download-artifact from 7 to 8 [`#2324`](https://github.com/Cecilapp/Cecil/pull/2324)
- chore(deps): bump actions/upload-artifact from 6 to 7 [`#2323`](https://github.com/Cecilapp/Cecil/pull/2323)
- Replace MIT license with EUPL 1.2 [`f999b1c`](https://github.com/Cecilapp/Cecil/commit/f999b1cacf18af77180001ecad658ee3faa0c9a5)
- chore: update deps [`e5e8d8f`](https://github.com/Cecilapp/Cecil/commit/e5e8d8ff99a13009cce677d0bdbee6585793f26b)
- Regenerate CHANGELOG and hide empty releases [`0cdb118`](https://github.com/Cecilapp/Cecil/commit/0cdb118c9be8319e22fae344179133bdc539e2ea)
- chore: update deps [`5a1a479`](https://github.com/Cecilapp/Cecil/commit/5a1a47961ccff9fcfcec5decf4fa6bc0e0b39687)
- Use GitHub noreply email and annotate commits [`c5eb389`](https://github.com/Cecilapp/Cecil/commit/c5eb389a28f7f644efa6def4b4e5f3882c6dd818)
- chore: update deps [`db74b6d`](https://github.com/Cecilapp/Cecil/commit/db74b6d6ecf6856407ddf41d5a4b225906ad04ee)
- chore: Skip git user config; append on-behalf note [`69a1773`](https://github.com/Cecilapp/Cecil/commit/69a17730c1ff628acda34fb85b14478d6d46ca9e)
- Use GitHub Actions actor for git config [`f5eca82`](https://github.com/Cecilapp/Cecil/commit/f5eca82b5c141f435bece8200400d55b16cbb80b)
- docs: Format robots.txt example in docs [`6d6244f`](https://github.com/Cecilapp/Cecil/commit/6d6244f1736a2c58c2cf8b75bf3889ec7ed7e354)
- Use GitHub Actions env vars for git config [`83cbe57`](https://github.com/Cecilapp/Cecil/commit/83cbe57f28e28127f89160730500fa647898ee4d)
- Use cecil-preview for preview Formula [`7560b6e`](https://github.com/Cecilapp/Cecil/commit/7560b6e765e8ac408751628157d0865d82603b59)

#### [8.86.0-beta.8](https://github.com/Cecilapp/Cecil/compare/8.86.0-beta.7...8.86.0-beta.8)

> 27 February 2026

- Use cecil-preview for preview Formula [`7560b6e`](https://github.com/Cecilapp/Cecil/commit/7560b6e765e8ac408751628157d0865d82603b59)

#### [8.86.0-beta.3](https://github.com/Cecilapp/Cecil/compare/8.86.0-beta.2...8.86.0-beta.3)

> 26 February 2026

- feat: add sub-section support for pages [`8e3c786`](https://github.com/Cecilapp/Cecil/commit/8e3c78678931ae9d147bf254306eb9cda0662d4a)
- chore: update deps [`28702da`](https://github.com/Cecilapp/Cecil/commit/28702daa349bf9d1017cfdd3b523a6e320b03cc5)
- Refactor section path handling and tree build [`5c4cbbd`](https://github.com/Cecilapp/Cecil/commit/5c4cbbd65529fbc470dc2ef8137bf91c8f759200)
- Only prepend section layouts when section exists [`afdaec0`](https://github.com/Cecilapp/Cecil/commit/afdaec0a9724fb249258852a6160693e55d1f416)

#### [8.86.0-beta.2](https://github.com/Cecilapp/Cecil/compare/8.86.0-beta.1...8.86.0-beta.2)

> 26 February 2026

- chore(deps): bump actions/attest-build-provenance from 3 to 4 [`#2322`](https://github.com/Cecilapp/Cecil/pull/2322)
- Add release instructions to README [`faeba8e`](https://github.com/Cecilapp/Cecil/commit/faeba8e16b0ae3783d1b431e28174d7657c3bd40)
- Support alpha/beta tags and mark prereleases [`4f38b8a`](https://github.com/Cecilapp/Cecil/commit/4f38b8a992a5838eed1611e8313a590a1fb1971c)

#### [8.86.0-beta.1](https://github.com/Cecilapp/Cecil/compare/8.85.3...8.86.0-beta.1)

> 26 February 2026

- chore(deps-dev): bump phpstan/phpstan from 2.1.39 to 2.1.40 [`#2320`](https://github.com/Cecilapp/Cecil/pull/2320)
- feat: add sub-section support for pages [`8e3c786`](https://github.com/Cecilapp/Cecil/commit/8e3c78678931ae9d147bf254306eb9cda0662d4a)
- chore: update deps [`28702da`](https://github.com/Cecilapp/Cecil/commit/28702daa349bf9d1017cfdd3b523a6e320b03cc5)
- Refactor section path handling and tree build [`5c4cbbd`](https://github.com/Cecilapp/Cecil/commit/5c4cbbd65529fbc470dc2ef8137bf91c8f759200)
- docs: clarify filters and examples [`6cdfb3e`](https://github.com/Cecilapp/Cecil/commit/6cdfb3eff9421bc787e143ff2f7fbcb1b1147af8)
- Only prepend section layouts when section exists [`afdaec0`](https://github.com/Cecilapp/Cecil/commit/afdaec0a9724fb249258852a6160693e55d1f416)

#### [8.85.3](https://github.com/Cecilapp/Cecil/compare/8.85.2...8.85.3)

> 23 February 2026

- Improve editor handling, parsing, and output [`2c0df24`](https://github.com/Cecilapp/Cecil/commit/2c0df24b3e974675eaa88a898014776fbecb9278)

#### [8.85.2](https://github.com/Cecilapp/Cecil/compare/8.85.1...8.85.2)

> 23 February 2026

- Update prompt messages for new:site|page creation [`#2293`](https://github.com/Cecilapp/Cecil/pull/2293)

#### [8.85.1](https://github.com/Cecilapp/Cecil/compare/8.85.0...8.85.1)

> 23 February 2026

- fix: Handle root path parse_url results [`935fb9b`](https://github.com/Cecilapp/Cecil/commit/935fb9b0b65a04177d880bb0edf13c2fd3b4e1c6)

#### [8.85.0](https://github.com/Cecilapp/Cecil/compare/8.84.1...8.85.0)

> 23 February 2026

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.94.0 to 3.94.1 [`#2319`](https://github.com/Cecilapp/Cecil/pull/2319)
- Update Parsedown packages and converter [`0cc467d`](https://github.com/Cecilapp/Cecil/commit/0cc467d81f50f0d9ec34b550853375aa1737c169)
- Update composer.lock [`32151e7`](https://github.com/Cecilapp/Cecil/commit/32151e778b5a780d8e597d167e1f47ae0f3dfb09)

#### [8.84.1](https://github.com/Cecilapp/Cecil/compare/8.84.0...8.84.1)

> 16 February 2026

- Handle domain-only paths; fetch HTML via Asset [`7d1bf5d`](https://github.com/Cecilapp/Cecil/commit/7d1bf5d8ef2cd1f765f6eca571ba89b10bada797)
- Add isMissing() helper to Asset [`5abb967`](https://github.com/Cecilapp/Cecil/commit/5abb967634bf78e4de9c603b47a21116a52306c2)
- Remove debug log when adding assets [`be5969e`](https://github.com/Cecilapp/Cecil/commit/be5969e14ddd417b58259fd10d3336aa669292d8)

#### [8.84.0](https://github.com/Cecilapp/Cecil/compare/8.83.3...8.84.0)

> 15 February 2026

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.93.1 to 3.94.0 [`#2318`](https://github.com/Cecilapp/Cecil/pull/2318)
- Remove parallel convert & file-based asset list [`73fa14f`](https://github.com/Cecilapp/Cecil/commit/73fa14f080b6e2623641ef896d331b9102a312ca)
- chore: update deps [`6a3cdfc`](https://github.com/Cecilapp/Cecil/commit/6a3cdfc47da34661ed45ec4a0e39138f2c7cec48)
- chore: Tidy Twig templates: trim whitespace [`6b1c0b8`](https://github.com/Cecilapp/Cecil/commit/6b1c0b8c54811fe2f552c9382a021de96ad687db)

#### [8.83.3](https://github.com/Cecilapp/Cecil/compare/8.83.2...8.83.3)

> 11 February 2026

- Fix asset de-duplication and ensure temp directory exists [`#2315`](https://github.com/Cecilapp/Cecil/pull/2315)

#### [8.83.2](https://github.com/Cecilapp/Cecil/compare/8.83.1...8.83.2)

> 11 February 2026

- Require pages.parallel for pcntl-based conversion [`d32e30e`](https://github.com/Cecilapp/Cecil/commit/d32e30eebfda3facaad58698876912795cf207aa)

#### [8.83.1](https://github.com/Cecilapp/Cecil/compare/8.83.0...8.83.1)

> 11 February 2026

- chore: update deps [`a498527`](https://github.com/Cecilapp/Cecil/commit/a498527f68799c75997dbb4c6fcc90279e373985)

#### [8.83.0](https://github.com/Cecilapp/Cecil/compare/8.82.1...8.83.0)

> 11 February 2026

- Parallelize page conversion using pcntl [`#2313`](https://github.com/Cecilapp/Cecil/pull/2313)
- chore(deps-dev): bump ergebnis/composer-normalize from 2.49.0 to 2.50.0 [`#2312`](https://github.com/Cecilapp/Cecil/pull/2312)

#### [8.82.1](https://github.com/Cecilapp/Cecil/compare/8.82.0...8.82.1)

> 10 February 2026

- fix Cache getFile [`c0ff729`](https://github.com/Cecilapp/Cecil/commit/c0ff7291d896e8e4945822ba05133e21bc9150ed)
- Remove MD5 mention from Asset hash comment [`883785c`](https://github.com/Cecilapp/Cecil/commit/883785c412f488c9178bd4a3d00c40f9e7154969)

#### [8.82.0](https://github.com/Cecilapp/Cecil/compare/8.81.0...8.82.0)

> 9 February 2026

- Refactor cache API and content file handling [`ecac1c0`](https://github.com/Cecilapp/Cecil/commit/ecac1c0376e67b509b7d4306d71ee03203abc975)

#### [8.81.0](https://github.com/Cecilapp/Cecil/compare/8.80.7...8.81.0)

> 9 February 2026

- refactor!: Remove leading_slash asset option [`aaa2e5f`](https://github.com/Cecilapp/Cecil/commit/aaa2e5fb8453d42c2d78ec0e77a8235283565237)

#### [8.80.7](https://github.com/Cecilapp/Cecil/compare/8.80.6...8.80.7)

> 9 February 2026

- Replace md5 Twig filter with xxh128 hash [`a005333`](https://github.com/Cecilapp/Cecil/commit/a005333823744839603966b1337b5030165b7ee5)
- Use xxh128 for asset hashing [`57f7e8f`](https://github.com/Cecilapp/Cecil/commit/57f7e8fcca3d0c9978f47461e283f73b8676181c)
- Change default hash algo to xxh128 [`d09987e`](https://github.com/Cecilapp/Cecil/commit/d09987e72833389527f98819a27b1dbf37882b35)
- Use xxh128 for ETag hashing [`2b38091`](https://github.com/Cecilapp/Cecil/commit/2b380919d41d24b9e0605fab8f19b277d02d21e7)
- Add Last-Modified header for served files [`8d9ba2c`](https://github.com/Cecilapp/Cecil/commit/8d9ba2c29d73d1f38b642e0b0d20faade4d6b35f)

#### [8.80.6](https://github.com/Cecilapp/Cecil/compare/8.80.5...8.80.6)

> 6 February 2026

- chore(deps): bump actions/cache from 4 to 5 [`#2261`](https://github.com/Cecilapp/Cecil/pull/2261)
- chore(deps): bump DavidAnson/markdownlint-cli2-action from 21 to 22 [`#2260`](https://github.com/Cecilapp/Cecil/pull/2260)
- chore(deps): bump actions/upload-artifact from 4 to 6 [`#2264`](https://github.com/Cecilapp/Cecil/pull/2264)
- chore(deps): bump actions/download-artifact from 6 to 7 [`#2263`](https://github.com/Cecilapp/Cecil/pull/2263)
- refactor: normalize cache keys in templates [`a431b37`](https://github.com/Cecilapp/Cecil/commit/a431b37cf5049a52365cc5e75660ff55e01b83b0)

#### [8.80.5](https://github.com/Cecilapp/Cecil/compare/8.80.4...8.80.5)

> 4 February 2026

- refactor: centralize TMP_DIR in Builder [`b83f650`](https://github.com/Cecilapp/Cecil/commit/b83f65051e4bd6516c032fe39bdfb91a069226eb)
- refactor: add site.build and switch cache keys [`669b5aa`](https://github.com/Cecilapp/Cecil/commit/669b5aace7aef450f5a9433ad2e5e5fe45cc3bdc)
- Persist assets to temp file in debug mode [`1089aa3`](https://github.com/Cecilapp/Cecil/commit/1089aa32d3615397314bcefd765c738014ed7151)

#### [8.80.4](https://github.com/Cecilapp/Cecil/compare/8.80.3...8.80.4)

> 4 February 2026

- refactor: simplify pagination logic [`e8591fb`](https://github.com/Cecilapp/Cecil/commit/e8591fba2d5aff100c59fde629a61ec6fe1b6486)
- docs: minor changes [`7530ab7`](https://github.com/Cecilapp/Cecil/commit/7530ab72ec4b30c5555de046cfa6853b8ae26982)

#### [8.80.3](https://github.com/Cecilapp/Cecil/compare/8.80.2...8.80.3)

> 4 February 2026

- docs: clarify showable pages [`d08f2d8`](https://github.com/Cecilapp/Cecil/commit/d08f2d8cd0f73591bb38be9e9315e1fb303e9667)
- Add public() alias for showable() [`2f1cb4f`](https://github.com/Cecilapp/Cecil/commit/2f1cb4f63b37dd549e0e92f464cd39e4b67b4ea7)
- refactor: use Adler-32 hash for build ID [`36b9b2d`](https://github.com/Cecilapp/Cecil/commit/36b9b2d2cca9b79a9dcfdbbfc8adce64e346103f)

#### [8.80.2](https://github.com/Cecilapp/Cecil/compare/8.80.1...8.80.2)

> 3 February 2026

- Include build id in caches and expose build ID [`#2309`](https://github.com/Cecilapp/Cecil/pull/2309)
- Update 1-Quick Start.fr.md [`859f048`](https://github.com/Cecilapp/Cecil/commit/859f048bf7a147889c223d5620a0b19f6c2e49ee)
- Update 1-Quick Start.md [`93b7af8`](https://github.com/Cecilapp/Cecil/commit/93b7af88094bdda6aad5d5d7dc9d232fdcd97e1f)
- Update 2-Content.md [`14f12bd`](https://github.com/Cecilapp/Cecil/commit/14f12bd9b3898f2f90c0ba93e822db05154e22c9)

#### [8.80.1](https://github.com/Cecilapp/Cecil/compare/8.80.0...8.80.1)

> 3 February 2026

- Feed templates: `items` instead of `pages` + optional `updated` [`#2307`](https://github.com/Cecilapp/Cecil/pull/2307)

#### [8.80.0](https://github.com/Cecilapp/Cecil/compare/8.79.6...8.80.0)

> 2 February 2026

- Add page status + feed/template improvements [`#2306`](https://github.com/Cecilapp/Cecil/pull/2306)
- chore(deps-dev): bump phpstan/phpstan from 2.1.37 to 2.1.38 [`#2305`](https://github.com/Cecilapp/Cecil/pull/2305)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.93.0 to 3.93.1 [`#2303`](https://github.com/Cecilapp/Cecil/pull/2303)

#### [8.79.6](https://github.com/Cecilapp/Cecil/compare/8.79.5...8.79.6)

> 28 January 2026

- Refactor and enhance asset preload handling [`b7eb05b`](https://github.com/Cecilapp/Cecil/commit/b7eb05bd1687d79eae9ae0fea2d6b68da28122c9)

#### [8.79.5](https://github.com/Cecilapp/Cecil/compare/8.79.4...8.79.5)

> 28 January 2026

- Update assets target directory to empty string [`c77fab2`](https://github.com/Cecilapp/Cecil/commit/c77fab2b52890b69b571fca56692061fbc2a8bd0)

#### [8.79.4](https://github.com/Cecilapp/Cecil/compare/8.79.3...8.79.4)

> 28 January 2026

- Ensure assets are saved before usage [`3d467e0`](https://github.com/Cecilapp/Cecil/commit/3d467e0e1414029d64d1cc87261f3e9d6e207465)

#### [8.79.3](https://github.com/Cecilapp/Cecil/compare/8.79.2...8.79.3)

> 28 January 2026

- chore(deps-dev): bump ergebnis/composer-normalize from 2.48.2 to 2.49.0 [`#2301`](https://github.com/Cecilapp/Cecil/pull/2301)
- chore: update deps [`6bcf363`](https://github.com/Cecilapp/Cecil/commit/6bcf3639474874f548f494d7189e19ea72b488d6)
- Refactor asset list management methods [`4d5770d`](https://github.com/Cecilapp/Cecil/commit/4d5770db00800cc1b60d2e2bde1255cfe83a5b63)
- Fix image resize logic for equal dimensions [`440f4c0`](https://github.com/Cecilapp/Cecil/commit/440f4c0d85bd40f4f976194d3d82606232acba1e)
- Set asset target directory and update remote asset path [`d898960`](https://github.com/Cecilapp/Cecil/commit/d89896083cd3c7e9f8d2a7f5fea9fee0d90fc9e7)

#### [8.79.2](https://github.com/Cecilapp/Cecil/compare/8.79.1...8.79.2)

> 26 January 2026

- fix absolute cache path [`#2300`](https://github.com/Cecilapp/Cecil/pull/2300)
- chore(deps): bump twig/string-extra from 3.22.1 to 3.23.0 [`#2299`](https://github.com/Cecilapp/Cecil/pull/2299)
- chore(deps-dev): bump phpstan/phpstan from 2.1.36 to 2.1.37 [`#2298`](https://github.com/Cecilapp/Cecil/pull/2298)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.92.5 to 3.93.0 [`#2297`](https://github.com/Cecilapp/Cecil/pull/2297)
- chore(deps): bump twig/intl-extra from 3.22.1 to 3.23.0 [`#2296`](https://github.com/Cecilapp/Cecil/pull/2296)
- chore(deps): bump twig/cache-extra from 3.22.1 to 3.23.0 [`#2295`](https://github.com/Cecilapp/Cecil/pull/2295)
- chore(deps): bump twig/twig from 3.22.2 to 3.23.0 [`#2294`](https://github.com/Cecilapp/Cecil/pull/2294)

#### [8.79.1](https://github.com/Cecilapp/Cecil/compare/8.79.0...8.79.1)

> 23 January 2026

- chore(deps-dev): bump phpstan/phpstan from 2.1.34 to 2.1.35 [`#2292`](https://github.com/Cecilapp/Cecil/pull/2292)
- chore(deps-dev): bump phpstan/phpstan from 2.1.33 to 2.1.34 [`#2291`](https://github.com/Cecilapp/Cecil/pull/2291)
- chore: update deps [`6465fef`](https://github.com/Cecilapp/Cecil/commit/6465fef154a3760f827abf8a640cb1ff4501a215)
- chore: update deps [`a374c29`](https://github.com/Cecilapp/Cecil/commit/a374c29379c2a424a62409c09b307a62e5dda33c)
- feat: add URL option to desktop notifications [`2c01131`](https://github.com/Cecilapp/Cecil/commit/2c011316a921514bd528be625297cf31413c1236)
- fix: favicon link tags for broader compatibility [`8b13d2f`](https://github.com/Cecilapp/Cecil/commit/8b13d2f2bf21716e25315f416bc7d9bb64a02ca2)
- Update release workflow update instructions [`878eab6`](https://github.com/Cecilapp/Cecil/commit/878eab64033b19fa8533afbfc785ba2bd5484864)

#### [8.79.0](https://github.com/Cecilapp/Cecil/compare/8.78.1...8.79.0)

> 14 January 2026

- feat: support Chinese slugify ruleset [`#2281`](https://github.com/Cecilapp/Cecil/pull/2281)
- doc: update deployment docs for PHP version [`896557e`](https://github.com/Cecilapp/Cecil/commit/896557e92e5ddf2d8bd3644f497058e5c6e0bab7)

#### [8.78.1](https://github.com/Cecilapp/Cecil/compare/8.78.0...8.78.1)

> 14 January 2026

- fix: refine image resize logic in Asset class [`739cf18`](https://github.com/Cecilapp/Cecil/commit/739cf188148d38799e1341a1433423a258367526)

#### [8.78.0](https://github.com/Cecilapp/Cecil/compare/8.77.1...8.78.0)

> 14 January 2026

- refactor: rename image_from_url to image_from_website [`4861671`](https://github.com/Cecilapp/Cecil/commit/4861671fac4eed39f32091df012139e395e23a14)
- feat: option to remove animation in image resize [`29b9f34`](https://github.com/Cecilapp/Cecil/commit/29b9f3498a16b677eb00f17cbfbf8a1e69b25e9b)
- doc: update image resize filter documentation [`8195447`](https://github.com/Cecilapp/Cecil/commit/8195447619c85ee3214f0c3a74d6c0ecae28b6b2)

#### [8.77.1](https://github.com/Cecilapp/Cecil/compare/8.77.0...8.77.1)

> 14 January 2026

- fix: add 'cover' Twig filter as alias for 'resize' [`04232a4`](https://github.com/Cecilapp/Cecil/commit/04232a4973b7acb8c5af8f882de03265e31ad2b5)

#### [8.77.0](https://github.com/Cecilapp/Cecil/compare/8.76.3...8.77.0)

> 14 January 2026

- refactor: rebuilding images processing [`#2277`](https://github.com/Cecilapp/Cecil/pull/2277)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.92.4 to 3.92.5 [`#2274`](https://github.com/Cecilapp/Cecil/pull/2274)
- chore: cleaning code [`9cfdf4a`](https://github.com/Cecilapp/Cecil/commit/9cfdf4a0d2b127737287c7deca09e0c151793648)

#### [8.76.3](https://github.com/Cecilapp/Cecil/compare/8.76.2...8.76.3)

> 7 January 2026

- Fix remote asset caching logic [`d70b685`](https://github.com/Cecilapp/Cecil/commit/d70b685526048f2c08ac1addaff7526911bfeb75)

#### [8.76.2](https://github.com/Cecilapp/Cecil/compare/8.76.1...8.76.2)

> 6 January 2026

- fix notifications icon [`e44bd19`](https://github.com/Cecilapp/Cecil/commit/e44bd19395e753c485a40be3a022616372ca87aa)

#### [8.76.1](https://github.com/Cecilapp/Cecil/compare/8.76.0...8.76.1)

> 6 January 2026

- refactor: enhance notifications [`#2273`](https://github.com/Cecilapp/Cecil/pull/2273)
- chore(deps): bump dependabot/fetch-metadata from 2.4.0 to 2.5.0 [`#2272`](https://github.com/Cecilapp/Cecil/pull/2272)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.92.3 to 3.92.4 [`#2271`](https://github.com/Cecilapp/Cecil/pull/2271)
- fix: Make bin/cecil executable again [`#2270`](https://github.com/Cecilapp/Cecil/pull/2270)
- doc: Update GitLab CI config [`f545156`](https://github.com/Cecilapp/Cecil/commit/f545156648e2f0035d366e985019e3c8fd12c363)
- Modify cecil-build.sh for new hosting and caching [`54f6655`](https://github.com/Cecilapp/Cecil/commit/54f665530a6a33befb1cae71368c4f4d80c5135d)
- Add condition for GitLab CI environment [`2d4ce94`](https://github.com/Cecilapp/Cecil/commit/2d4ce944f915763da4f2d177a375cbfc33708b15)

#### [8.76.0](https://github.com/Cecilapp/Cecil/compare/8.75.4...8.76.0)

> 31 December 2025

- feat: new features and drop support of PHP 8.1 [`#2226`](https://github.com/Cecilapp/Cecil/pull/2226)
- chore(deps): bump intervention/image from 3.11.5 to 3.11.6 [`#2269`](https://github.com/Cecilapp/Cecil/pull/2269)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.92.2 to 3.92.3 [`#2268`](https://github.com/Cecilapp/Cecil/pull/2268)
- docs: minor updates [`84d9ed5`](https://github.com/Cecilapp/Cecil/commit/84d9ed5da78d91aba97602ca0a5b8919ba18d074)
- docs: update ToC filter description [`6bb0164`](https://github.com/Cecilapp/Cecil/commit/6bb01641d4adf9e11553b8d9b121e298416305fd)
- Update composer.lock [`f672493`](https://github.com/Cecilapp/Cecil/commit/f672493c77c47c48903ba7a8ddb7076fd760b08e)
- chore: update deps [`a260d6a`](https://github.com/Cecilapp/Cecil/commit/a260d6a4912c7c00d8a700efda408134d7004c6a)
- fix CI [`33dd992`](https://github.com/Cecilapp/Cecil/commit/33dd992cba9fa2db2b5f8614bcd954b30bcc1c01)

#### [8.75.4](https://github.com/Cecilapp/Cecil/compare/8.75.3...8.75.4)

> 18 December 2025

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.92.1 to 3.92.2 [`#2267`](https://github.com/Cecilapp/Cecil/pull/2267)
- refactor: Improve remote file existence check [`c9cae77`](https://github.com/Cecilapp/Cecil/commit/c9cae772469b8fc5241556f3270a55ff62ac497f)
- fix JSON-LD [`e9a8bca`](https://github.com/Cecilapp/Cecil/commit/e9a8bca5cc20df05a4a52d05cacf2247c4b72a2f)
- chore: rollback "@"... [`a65903c`](https://github.com/Cecilapp/Cecil/commit/a65903cb656b7abae3ce776ec1fa807e6d76e3ac)

#### [8.75.3](https://github.com/Cecilapp/Cecil/compare/8.75.2...8.75.3)

> 17 December 2025

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.92.0 to 3.92.1 [`#2266`](https://github.com/Cecilapp/Cecil/pull/2266)
- feat: local server new support PDF files [`fb9f34a`](https://github.com/Cecilapp/Cecil/commit/fb9f34af290a5e4d7e50e0594feef4c306f6a48b)
- Fix image height attribute handling in html() [`0ff0c0c`](https://github.com/Cecilapp/Cecil/commit/0ff0c0cec77dffd42d30e68066b169ac2362a376)

#### [8.75.2](https://github.com/Cecilapp/Cecil/compare/8.75.1...8.75.2)

> 15 December 2025

- chore(deps): bump twig/twig from 3.22.1 to 3.22.2 [`#2262`](https://github.com/Cecilapp/Cecil/pull/2262)
- chore: update deps [`0b11581`](https://github.com/Cecilapp/Cecil/commit/0b115818bf91b0dc44519ae403e23c3e00b5fb71)
- fix: add lazy loading to embedded iframes [`91d765a`](https://github.com/Cecilapp/Cecil/commit/91d765a813152af547e7ee0969d9773920b142e2)

#### [8.75.1](https://github.com/Cecilapp/Cecil/compare/8.75.0...8.75.1)

> 13 December 2025

- Update 3-Templates.md [`17cf279`](https://github.com/Cecilapp/Cecil/commit/17cf279afca4ebb0e113ad650d332653da4a22c7)
- Update 4-Configuration.md [`4adef6d`](https://github.com/Cecilapp/Cecil/commit/4adef6db9187442ea5a8b7a5ba2a565a67d46321)
- Update 3-Templates.md [`30cadaf`](https://github.com/Cecilapp/Cecil/commit/30cadaf525b7749b7e8ac99f7ad17316a2b420e2)
- Update 4-Configuration.md [`dd0a319`](https://github.com/Cecilapp/Cecil/commit/dd0a3199f76fb6f176fd2ba99ee6b5376617caa9)
- fix: template resolution order for section pages [`4b6869c`](https://github.com/Cecilapp/Cecil/commit/4b6869c012d36df1f27295fa15c4f413bc056ea1)
- Update 3-Templates.md [`a6a07f1`](https://github.com/Cecilapp/Cecil/commit/a6a07f1fd05263fb368d7c12094d0a65c1e7f996)

#### [8.75.0](https://github.com/Cecilapp/Cecil/compare/8.74.1...8.75.0)

> 9 December 2025

- refactor: Asset() [`#2258`](https://github.com/Cecilapp/Cecil/pull/2258)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.91.2 to 3.91.3 [`#2259`](https://github.com/Cecilapp/Cecil/pull/2259)
- chore: update deps [`8cbe646`](https://github.com/Cecilapp/Cecil/commit/8cbe646fdf807cb9f390bd83501e4e110e67a025)

#### [8.74.1](https://github.com/Cecilapp/Cecil/compare/8.74.0...8.74.1)

> 2 December 2025

- Refactor embedded content detection for links [`#2254`](https://github.com/Cecilapp/Cecil/pull/2254)
- Apply fixes from StyleCI [`#2257`](https://github.com/Cecilapp/Cecil/pull/2257)
- refactor: image attribute handling in htmlImage [`e960d79`](https://github.com/Cecilapp/Cecil/commit/e960d79220fe803ba2d521e8feb06e182f203a71)

#### [8.74.0](https://github.com/Cecilapp/Cecil/compare/8.73.0...8.74.0)

> 2 December 2025

- feat: image_from_url Twig function [`#2256`](https://github.com/Cecilapp/Cecil/pull/2256)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.91.1 to 3.91.2 [`#2255`](https://github.com/Cecilapp/Cecil/pull/2255)
- chore: update deps [`eef8ca4`](https://github.com/Cecilapp/Cecil/commit/eef8ca443d5bc52796c1546637ac3cd7bcda2035)
- chore: update deps [`c57e634`](https://github.com/Cecilapp/Cecil/commit/c57e634634c0a961f4779ac77ee0658e1a0d8ca5)
- fix docs markdown [`e7fd6e1`](https://github.com/Cecilapp/Cecil/commit/e7fd6e13a95ad55f60fa2184ef1d7f8f46a41fe4)
- refactor: better code [`16a8bc3`](https://github.com/Cecilapp/Cecil/commit/16a8bc31c68192883fba854c3de8d650015e0e42)
- chore: update deps [`1e2dfb3`](https://github.com/Cecilapp/Cecil/commit/1e2dfb330b737d7b126af063c4b191292c679093)
- Update 2-Content.md [`ed034b1`](https://github.com/Cecilapp/Cecil/commit/ed034b17e6ae115360767531ac25cd293155b60f)
- Update 3-Templates.md [`d122a4a`](https://github.com/Cecilapp/Cecil/commit/d122a4a44a7fb54fcda3019339751acd8804b915)

#### [8.73.0](https://github.com/Cecilapp/Cecil/compare/8.72.3...8.73.0)

> 28 November 2025

- chore(deps): bump spatie/image-optimizer from 1.8.0 to 1.8.1 [`#2253`](https://github.com/Cecilapp/Cecil/pull/2253)
- chore(deps): bump DavidAnson/markdownlint-cli2-action from 20 to 21 [`#2248`](https://github.com/Cecilapp/Cecil/pull/2248)
- chore(deps): bump actions/checkout from 5 to 6 [`#2251`](https://github.com/Cecilapp/Cecil/pull/2251)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.89.2 to 3.90.0 [`#2250`](https://github.com/Cecilapp/Cecil/pull/2250)
- chore: update deps [`e13cf79`](https://github.com/Cecilapp/Cecil/commit/e13cf79ae5f0bb55d26ab045f42045725758f606)
- Update 1-Quick Start.md [`5b229d1`](https://github.com/Cecilapp/Cecil/commit/5b229d1500bd3795af857d3ccdfad52a1f144e89)
- Update 1-Quick Start.fr.md [`79c373b`](https://github.com/Cecilapp/Cecil/commit/79c373b4f146f2c5c8d57c933e56c35bdc300aaf)
- chore: update deps [`fdb471c`](https://github.com/Cecilapp/Cecil/commit/fdb471c2722125c9dd88e8b9f08fee3c37cbb989)
- test: update video asset URLs in test fixture [`a7bd1a9`](https://github.com/Cecilapp/Cecil/commit/a7bd1a94c6210101d44b3ddfef0d7e6a081e19f0)
- Update continuous-integration.yml [`de3aa8e`](https://github.com/Cecilapp/Cecil/commit/de3aa8e8031775b3cf44dbe903d4985b0db84c03)
- Update continuous-integration.yml [`1044058`](https://github.com/Cecilapp/Cecil/commit/1044058647080bfda958b97e49e9e32d6364dd62)
- feat: Add label option to language switcher [`99be560`](https://github.com/Cecilapp/Cecil/commit/99be560a15f8b62d1e3eb74a61e58f9d9fa39c6b)
- chore: update composer lock [`d5727be`](https://github.com/Cecilapp/Cecil/commit/d5727becb0b5acf0d162d0ca47d0c188d0ac24c8)
- Add PHP 8.5 support in composer.json [`0bbdc6d`](https://github.com/Cecilapp/Cecil/commit/0bbdc6d10ce4edb2e2b806ae2243ab8f2c958a98)
- Remove PHIVE installation option from Quick Start [`58477cd`](https://github.com/Cecilapp/Cecil/commit/58477cdf5e0a079dd40170173cecb1ed86040f4a)

#### [8.72.3](https://github.com/Cecilapp/Cecil/compare/8.72.2...8.72.3)

> 20 November 2025

- Apply fixes from StyleCI [`#2249`](https://github.com/Cecilapp/Cecil/pull/2249)
- refactor: html functions [`ed35fca`](https://github.com/Cecilapp/Cecil/commit/ed35fca5fabd944c285dd0f47ba1b080c316fd18)

#### [8.72.2](https://github.com/Cecilapp/Cecil/compare/8.72.1...8.72.2)

> 20 November 2025

- fix: temporary downgrade league/uri [`2cbc4b0`](https://github.com/Cecilapp/Cecil/commit/2cbc4b05dd1a4ef6f8b3be0ea927c53024f45727)

#### [8.72.1](https://github.com/Cecilapp/Cecil/compare/8.72.0...8.72.1)

> 20 November 2025

- fix: html function [`cb61595`](https://github.com/Cecilapp/Cecil/commit/cb615950a98d851b90557bfcbc8de24b4567dc1f)

#### [8.72.0](https://github.com/Cecilapp/Cecil/compare/8.71.0...8.72.0)

> 20 November 2025

- chore(deps): bump twig/cache-extra from 3.22.0 to 3.22.1 [`#2247`](https://github.com/Cecilapp/Cecil/pull/2247)
- chore(deps): bump twig/string-extra from 3.22.0 to 3.22.1 [`#2245`](https://github.com/Cecilapp/Cecil/pull/2245)
- chore: update deps [`0d72395`](https://github.com/Cecilapp/Cecil/commit/0d72395cfa457980fb94c6a68f5a972e2d22a082)
- feat: add video support to html function [`dc3f7ed`](https://github.com/Cecilapp/Cecil/commit/dc3f7ed6e54ef3159c4106f777a20e19d4534faf)
- feat: add support of Dailymotion embed [`3fa5154`](https://github.com/Cecilapp/Cecil/commit/3fa5154d9cab4ea7401917355273925e1ff35b6a)
- refactor: cleaning code [`41c18e9`](https://github.com/Cecilapp/Cecil/commit/41c18e91e742158bb901e1c2c7daff274069faa4)
- chore: update dev deps [`0a9706c`](https://github.com/Cecilapp/Cecil/commit/0a9706c312f655bac975310c4c554ccd36b0ea6f)

#### [8.71.0](https://github.com/Cecilapp/Cecil/compare/8.70.5...8.71.0)

> 14 November 2025

- feat: pixels density support for responsive images [`#2244`](https://github.com/Cecilapp/Cecil/pull/2244)
- chore: update deps [`c5d9f5e`](https://github.com/Cecilapp/Cecil/commit/c5d9f5ef9aa74813957014f15c69ce8a2a157581)
- Update .php-cs-fixer.php [`cc3fad1`](https://github.com/Cecilapp/Cecil/commit/cc3fad18a105fc6aaebbcf2acf7eefc49c7b0974)

#### [8.70.5](https://github.com/Cecilapp/Cecil/compare/8.70.4...8.70.5)

> 10 November 2025

- fix: background color of maskable function [`60346aa`](https://github.com/Cecilapp/Cecil/commit/60346aafa56d86f7f8ae088e4b31e6ce85c6cd44)

#### [8.70.4](https://github.com/Cecilapp/Cecil/compare/8.70.3...8.70.4)

> 9 November 2025

- fix: better way to handle image formats [`c42ddc3`](https://github.com/Cecilapp/Cecil/commit/c42ddc35a6a68f659867a381bad496b5d2ce744b)

#### [8.70.3](https://github.com/Cecilapp/Cecil/compare/8.70.2...8.70.3)

> 9 November 2025

- fix: embed no cookies YouTube video [`9547461`](https://github.com/Cecilapp/Cecil/commit/9547461d25574d2964fc378d56268a27c2ac411a)

#### [8.70.0](https://github.com/Cecilapp/Cecil/compare/8.69.4...8.70.0)

> 23 March 2026

- feat: add raw timings, diffs and save metrics [`#2333`](https://github.com/Cecilapp/Cecil/pull/2333)
- chore(deps): bump mislav/bump-homebrew-formula-action from 3 to 4 [`#2332`](https://github.com/Cecilapp/Cecil/pull/2332)
- chore(deps): bump crazy-max/ghaction-import-gpg from 6 to 7 [`#2325`](https://github.com/Cecilapp/Cecil/pull/2325)
- chore(deps): bump twig/twig from 3.23.0 to 3.24.0 [`#2329`](https://github.com/Cecilapp/Cecil/pull/2329)
- chore(deps): bump twig/cache-extra from 3.23.0 to 3.24.0 [`#2328`](https://github.com/Cecilapp/Cecil/pull/2328)
- chore(deps): bump twig/string-extra from 3.23.0 to 3.24.0 [`#2327`](https://github.com/Cecilapp/Cecil/pull/2327)
- chore(deps-dev): bump phpstan/phpstan from 2.1.40 to 2.1.41 [`#2326`](https://github.com/Cecilapp/Cecil/pull/2326)
- chore(deps): bump actions/download-artifact from 7 to 8 [`#2324`](https://github.com/Cecilapp/Cecil/pull/2324)
- chore(deps): bump actions/upload-artifact from 6 to 7 [`#2323`](https://github.com/Cecilapp/Cecil/pull/2323)
- chore(deps): bump actions/attest-build-provenance from 3 to 4 [`#2322`](https://github.com/Cecilapp/Cecil/pull/2322)
- chore(deps-dev): bump phpstan/phpstan from 2.1.39 to 2.1.40 [`#2320`](https://github.com/Cecilapp/Cecil/pull/2320)
- Update prompt messages for new:site|page creation [`#2293`](https://github.com/Cecilapp/Cecil/pull/2293)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.94.0 to 3.94.1 [`#2319`](https://github.com/Cecilapp/Cecil/pull/2319)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.93.1 to 3.94.0 [`#2318`](https://github.com/Cecilapp/Cecil/pull/2318)
- Fix asset de-duplication and ensure temp directory exists [`#2315`](https://github.com/Cecilapp/Cecil/pull/2315)
- Parallelize page conversion using pcntl [`#2313`](https://github.com/Cecilapp/Cecil/pull/2313)
- chore(deps-dev): bump ergebnis/composer-normalize from 2.49.0 to 2.50.0 [`#2312`](https://github.com/Cecilapp/Cecil/pull/2312)
- chore(deps): bump actions/cache from 4 to 5 [`#2261`](https://github.com/Cecilapp/Cecil/pull/2261)
- chore(deps): bump DavidAnson/markdownlint-cli2-action from 21 to 22 [`#2260`](https://github.com/Cecilapp/Cecil/pull/2260)
- chore(deps): bump actions/upload-artifact from 4 to 6 [`#2264`](https://github.com/Cecilapp/Cecil/pull/2264)
- chore(deps): bump actions/download-artifact from 6 to 7 [`#2263`](https://github.com/Cecilapp/Cecil/pull/2263)
- Include build id in caches and expose build ID [`#2309`](https://github.com/Cecilapp/Cecil/pull/2309)
- Feed templates: `items` instead of `pages` + optional `updated` [`#2307`](https://github.com/Cecilapp/Cecil/pull/2307)
- Add page status + feed/template improvements [`#2306`](https://github.com/Cecilapp/Cecil/pull/2306)
- chore(deps-dev): bump phpstan/phpstan from 2.1.37 to 2.1.38 [`#2305`](https://github.com/Cecilapp/Cecil/pull/2305)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.93.0 to 3.93.1 [`#2303`](https://github.com/Cecilapp/Cecil/pull/2303)
- chore(deps-dev): bump ergebnis/composer-normalize from 2.48.2 to 2.49.0 [`#2301`](https://github.com/Cecilapp/Cecil/pull/2301)
- fix absolute cache path [`#2300`](https://github.com/Cecilapp/Cecil/pull/2300)
- chore(deps): bump twig/string-extra from 3.22.1 to 3.23.0 [`#2299`](https://github.com/Cecilapp/Cecil/pull/2299)
- chore(deps-dev): bump phpstan/phpstan from 2.1.36 to 2.1.37 [`#2298`](https://github.com/Cecilapp/Cecil/pull/2298)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.92.5 to 3.93.0 [`#2297`](https://github.com/Cecilapp/Cecil/pull/2297)
- chore(deps): bump twig/intl-extra from 3.22.1 to 3.23.0 [`#2296`](https://github.com/Cecilapp/Cecil/pull/2296)
- chore(deps): bump twig/cache-extra from 3.22.1 to 3.23.0 [`#2295`](https://github.com/Cecilapp/Cecil/pull/2295)
- chore(deps): bump twig/twig from 3.22.2 to 3.23.0 [`#2294`](https://github.com/Cecilapp/Cecil/pull/2294)
- chore(deps-dev): bump phpstan/phpstan from 2.1.34 to 2.1.35 [`#2292`](https://github.com/Cecilapp/Cecil/pull/2292)
- chore(deps-dev): bump phpstan/phpstan from 2.1.33 to 2.1.34 [`#2291`](https://github.com/Cecilapp/Cecil/pull/2291)
- feat: support Chinese slugify ruleset [`#2281`](https://github.com/Cecilapp/Cecil/pull/2281)
- refactor: rebuilding images processing [`#2277`](https://github.com/Cecilapp/Cecil/pull/2277)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.92.4 to 3.92.5 [`#2274`](https://github.com/Cecilapp/Cecil/pull/2274)
- refactor: enhance notifications [`#2273`](https://github.com/Cecilapp/Cecil/pull/2273)
- chore(deps): bump dependabot/fetch-metadata from 2.4.0 to 2.5.0 [`#2272`](https://github.com/Cecilapp/Cecil/pull/2272)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.92.3 to 3.92.4 [`#2271`](https://github.com/Cecilapp/Cecil/pull/2271)
- fix: Make bin/cecil executable again [`#2270`](https://github.com/Cecilapp/Cecil/pull/2270)
- feat: new features and drop support of PHP 8.1 [`#2226`](https://github.com/Cecilapp/Cecil/pull/2226)
- chore(deps): bump intervention/image from 3.11.5 to 3.11.6 [`#2269`](https://github.com/Cecilapp/Cecil/pull/2269)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.92.2 to 3.92.3 [`#2268`](https://github.com/Cecilapp/Cecil/pull/2268)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.92.1 to 3.92.2 [`#2267`](https://github.com/Cecilapp/Cecil/pull/2267)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.92.0 to 3.92.1 [`#2266`](https://github.com/Cecilapp/Cecil/pull/2266)
- chore(deps): bump twig/twig from 3.22.1 to 3.22.2 [`#2262`](https://github.com/Cecilapp/Cecil/pull/2262)
- refactor: Asset() [`#2258`](https://github.com/Cecilapp/Cecil/pull/2258)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.91.2 to 3.91.3 [`#2259`](https://github.com/Cecilapp/Cecil/pull/2259)
- Refactor embedded content detection for links [`#2254`](https://github.com/Cecilapp/Cecil/pull/2254)
- Apply fixes from StyleCI [`#2257`](https://github.com/Cecilapp/Cecil/pull/2257)
- feat: image_from_url Twig function [`#2256`](https://github.com/Cecilapp/Cecil/pull/2256)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.91.1 to 3.91.2 [`#2255`](https://github.com/Cecilapp/Cecil/pull/2255)
- chore(deps): bump spatie/image-optimizer from 1.8.0 to 1.8.1 [`#2253`](https://github.com/Cecilapp/Cecil/pull/2253)
- chore(deps): bump DavidAnson/markdownlint-cli2-action from 20 to 21 [`#2248`](https://github.com/Cecilapp/Cecil/pull/2248)
- chore(deps): bump actions/checkout from 5 to 6 [`#2251`](https://github.com/Cecilapp/Cecil/pull/2251)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.89.2 to 3.90.0 [`#2250`](https://github.com/Cecilapp/Cecil/pull/2250)
- Apply fixes from StyleCI [`#2249`](https://github.com/Cecilapp/Cecil/pull/2249)
- chore(deps): bump twig/cache-extra from 3.22.0 to 3.22.1 [`#2247`](https://github.com/Cecilapp/Cecil/pull/2247)
- chore(deps): bump twig/string-extra from 3.22.0 to 3.22.1 [`#2245`](https://github.com/Cecilapp/Cecil/pull/2245)
- feat: pixels density support for responsive images [`#2244`](https://github.com/Cecilapp/Cecil/pull/2244)
- chore(deps): bump actions/setup-node from 4 to 6 [`#2231`](https://github.com/Cecilapp/Cecil/pull/2231)
- chore(deps): bump actions/download-artifact from 5 to 6 [`#2239`](https://github.com/Cecilapp/Cecil/pull/2239)
- feat: Add support of array of assets to html() function [`#2235`](https://github.com/Cecilapp/Cecil/pull/2235)
- chore(deps): bump twig/twig from 3.21.1 to 3.22.0 [`#2243`](https://github.com/Cecilapp/Cecil/pull/2243)
- chore(deps): bump twig/cache-extra from 3.21.0 to 3.22.0 [`#2242`](https://github.com/Cecilapp/Cecil/pull/2242)
- chore(deps): bump twig/string-extra from 3.21.0 to 3.22.0 [`#2241`](https://github.com/Cecilapp/Cecil/pull/2241)
- chore(deps): bump twig/intl-extra from 3.21.0 to 3.22.0 [`#2240`](https://github.com/Cecilapp/Cecil/pull/2240)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.89.0 to 3.89.1 [`#2237`](https://github.com/Cecilapp/Cecil/pull/2237)
- Regenerate API docs: image srcset & HTML util [`68dc101`](https://github.com/Cecilapp/Cecil/commit/68dc101b2a5d78d7e9441491401f18a78bf78ca2)
- Remove parallel convert & file-based asset list [`73fa14f`](https://github.com/Cecilapp/Cecil/commit/73fa14f080b6e2623641ef896d331b9102a312ca)
- Replace MIT license with EUPL 1.2 [`f999b1c`](https://github.com/Cecilapp/Cecil/commit/f999b1cacf18af77180001ecad658ee3faa0c9a5)
- chore: update deps [`e5e8d8f`](https://github.com/Cecilapp/Cecil/commit/e5e8d8ff99a13009cce677d0bdbee6585793f26b)
- chore: update deps [`6bcf363`](https://github.com/Cecilapp/Cecil/commit/6bcf3639474874f548f494d7189e19ea72b488d6)
- test: better fixtures [`c0d5f73`](https://github.com/Cecilapp/Cecil/commit/c0d5f73c2af1922f66bcd51d874708b7dfd1bf14)
- Regenerate CHANGELOG and hide empty releases [`0cdb118`](https://github.com/Cecilapp/Cecil/commit/0cdb118c9be8319e22fae344179133bdc539e2ea)
- Refactor cache API and content file handling [`ecac1c0`](https://github.com/Cecilapp/Cecil/commit/ecac1c0376e67b509b7d4306d71ee03203abc975)
- chore: update deps [`e13cf79`](https://github.com/Cecilapp/Cecil/commit/e13cf79ae5f0bb55d26ab045f42045725758f606)
- chore: update deps [`0d72395`](https://github.com/Cecilapp/Cecil/commit/0d72395cfa457980fb94c6a68f5a972e2d22a082)
- feat: add video support to html function [`dc3f7ed`](https://github.com/Cecilapp/Cecil/commit/dc3f7ed6e54ef3159c4106f777a20e19d4534faf)
- Add Copilot instructions file [`e433745`](https://github.com/Cecilapp/Cecil/commit/e43374570299398945fea43d2e77c2ef4f2e6010)
- fix: temporary downgrade league/uri [`2cbc4b0`](https://github.com/Cecilapp/Cecil/commit/2cbc4b05dd1a4ef6f8b3be0ea927c53024f45727)
- Update Parsedown packages and converter [`0cc467d`](https://github.com/Cecilapp/Cecil/commit/0cc467d81f50f0d9ec34b550853375aa1737c169)
- doc: minor changes [`1cc28f2`](https://github.com/Cecilapp/Cecil/commit/1cc28f20960c574b0f8b815572ea7174fc305a24)
- fix: do not stop render html() if SVG [`df0d17b`](https://github.com/Cecilapp/Cecil/commit/df0d17bdd3a1e3e42fc3fabbb7a65ff0a89ef984)
- chore: update deps [`c6b04bb`](https://github.com/Cecilapp/Cecil/commit/c6b04bb8c596e867d526c859dad8f446712685c3)
- Add PHP development skill guide [`e78ea37`](https://github.com/Cecilapp/Cecil/commit/e78ea37a0ce0e4bf6b098de911cfc0ea754262a2)
- chore: update deps [`eef8ca4`](https://github.com/Cecilapp/Cecil/commit/eef8ca443d5bc52796c1546637ac3cd7bcda2035)
- Update 3-Templates.md [`17cf279`](https://github.com/Cecilapp/Cecil/commit/17cf279afca4ebb0e113ad650d332653da4a22c7)
- refactor: normalize cache keys in templates [`a431b37`](https://github.com/Cecilapp/Cecil/commit/a431b37cf5049a52365cc5e75660ff55e01b83b0)
- refactor: centralize TMP_DIR in Builder [`b83f650`](https://github.com/Cecilapp/Cecil/commit/b83f65051e4bd6516c032fe39bdfb91a069226eb)
- chore: update deps [`6465fef`](https://github.com/Cecilapp/Cecil/commit/6465fef154a3760f827abf8a640cb1ff4501a215)
- chore: update deps [`c5d9f5e`](https://github.com/Cecilapp/Cecil/commit/c5d9f5ef9aa74813957014f15c69ce8a2a157581)
- Update 4-Configuration.md [`4adef6d`](https://github.com/Cecilapp/Cecil/commit/4adef6db9187442ea5a8b7a5ba2a565a67d46321)
- fix: better way to handle image formats [`c42ddc3`](https://github.com/Cecilapp/Cecil/commit/c42ddc35a6a68f659867a381bad496b5d2ce744b)
- docs: clarify showable pages [`d08f2d8`](https://github.com/Cecilapp/Cecil/commit/d08f2d8cd0f73591bb38be9e9315e1fb303e9667)
- Update 3-Templates.md [`30cadaf`](https://github.com/Cecilapp/Cecil/commit/30cadaf525b7749b7e8ac99f7ad17316a2b420e2)
- Update 1-Quick Start.md [`5b229d1`](https://github.com/Cecilapp/Cecil/commit/5b229d1500bd3795af857d3ccdfad52a1f144e89)
- Update 1-Quick Start.fr.md [`79c373b`](https://github.com/Cecilapp/Cecil/commit/79c373b4f146f2c5c8d57c933e56c35bdc300aaf)
- Update composer.lock [`32151e7`](https://github.com/Cecilapp/Cecil/commit/32151e778b5a780d8e597d167e1f47ae0f3dfb09)
- chore: update deps [`f502cee`](https://github.com/Cecilapp/Cecil/commit/f502cee0804138d08aad1ea398e9f0b2cce61b89)
- refactor: add site.build and switch cache keys [`669b5aa`](https://github.com/Cecilapp/Cecil/commit/669b5aace7aef450f5a9433ad2e5e5fe45cc3bdc)
- feat: add support of Dailymotion embed [`3fa5154`](https://github.com/Cecilapp/Cecil/commit/3fa5154d9cab4ea7401917355273925e1ff35b6a)
- docs: clarify filters and examples [`6cdfb3e`](https://github.com/Cecilapp/Cecil/commit/6cdfb3eff9421bc787e143ff2f7fbcb1b1147af8)
- refactor: rename image_from_url to image_from_website [`4861671`](https://github.com/Cecilapp/Cecil/commit/4861671fac4eed39f32091df012139e395e23a14)
- chore: update deps [`5a1a479`](https://github.com/Cecilapp/Cecil/commit/5a1a47961ccff9fcfcec5decf4fa6bc0e0b39687)
- chore: update deps [`a498527`](https://github.com/Cecilapp/Cecil/commit/a498527f68799c75997dbb4c6fcc90279e373985)
- refactor: simplify pagination logic [`e8591fb`](https://github.com/Cecilapp/Cecil/commit/e8591fba2d5aff100c59fde629a61ec6fe1b6486)
- feat: option to remove animation in image resize [`29b9f34`](https://github.com/Cecilapp/Cecil/commit/29b9f3498a16b677eb00f17cbfbf8a1e69b25e9b)
- refactor!: Remove leading_slash asset option [`aaa2e5f`](https://github.com/Cecilapp/Cecil/commit/aaa2e5fb8453d42c2d78ec0e77a8235283565237)
- docs: minor changes [`7530ab7`](https://github.com/Cecilapp/Cecil/commit/7530ab72ec4b30c5555de046cfa6853b8ae26982)
- chore: update deps [`8cbe646`](https://github.com/Cecilapp/Cecil/commit/8cbe646fdf807cb9f390bd83501e4e110e67a025)
- Refactor asset list management methods [`4d5770d`](https://github.com/Cecilapp/Cecil/commit/4d5770db00800cc1b60d2e2bde1255cfe83a5b63)
- doc: Update GitLab CI config [`f545156`](https://github.com/Cecilapp/Cecil/commit/f545156648e2f0035d366e985019e3c8fd12c363)
- Refactor and enhance asset preload handling [`b7eb05b`](https://github.com/Cecilapp/Cecil/commit/b7eb05bd1687d79eae9ae0fea2d6b68da28122c9)
- refactor: html functions [`ed35fca`](https://github.com/Cecilapp/Cecil/commit/ed35fca5fabd944c285dd0f47ba1b080c316fd18)
- doc: update image resize filter documentation [`8195447`](https://github.com/Cecilapp/Cecil/commit/8195447619c85ee3214f0c3a74d6c0ecae28b6b2)
- fix notifications icon [`e44bd19`](https://github.com/Cecilapp/Cecil/commit/e44bd19395e753c485a40be3a022616372ca87aa)
- refactor: image attribute handling in htmlImage [`e960d79`](https://github.com/Cecilapp/Cecil/commit/e960d79220fe803ba2d521e8feb06e182f203a71)
- chore: update deps [`fdb471c`](https://github.com/Cecilapp/Cecil/commit/fdb471c2722125c9dd88e8b9f08fee3c37cbb989)
- Improve editor handling, parsing, and output [`2c0df24`](https://github.com/Cecilapp/Cecil/commit/2c0df24b3e974675eaa88a898014776fbecb9278)
- Remove Symfony Insight [`adf8537`](https://github.com/Cecilapp/Cecil/commit/adf853748c00429796a25454b238dd2497e89e62)
- Handle domain-only paths; fetch HTML via Asset [`7d1bf5d`](https://github.com/Cecilapp/Cecil/commit/7d1bf5d8ef2cd1f765f6eca571ba89b10bada797)
- Persist assets to temp file in debug mode [`1089aa3`](https://github.com/Cecilapp/Cecil/commit/1089aa32d3615397314bcefd765c738014ed7151)
- docs: minor updates [`84d9ed5`](https://github.com/Cecilapp/Cecil/commit/84d9ed5da78d91aba97602ca0a5b8919ba18d074)
- feat: local server new support PDF files [`fb9f34a`](https://github.com/Cecilapp/Cecil/commit/fb9f34af290a5e4d7e50e0594feef4c306f6a48b)
- fix: background color of maskable function [`60346aa`](https://github.com/Cecilapp/Cecil/commit/60346aafa56d86f7f8ae088e4b31e6ce85c6cd44)
- docs: update ToC filter description [`6bb0164`](https://github.com/Cecilapp/Cecil/commit/6bb01641d4adf9e11553b8d9b121e298416305fd)
- chore: update deps [`c57e634`](https://github.com/Cecilapp/Cecil/commit/c57e634634c0a961f4779ac77ee0658e1a0d8ca5)
- refactor: better code [`902447b`](https://github.com/Cecilapp/Cecil/commit/902447bcd672304962bae28c54c062f14d874668)
- fix: build AVIF before WebP [`2fe60a9`](https://github.com/Cecilapp/Cecil/commit/2fe60a9bc34ef1d675881e842c9c6d128a5946d6)
- chore: update deps [`fc4dd80`](https://github.com/Cecilapp/Cecil/commit/fc4dd808d5384edb6329f654d2854631992239b8)
- Use GitHub noreply email and annotate commits [`c5eb389`](https://github.com/Cecilapp/Cecil/commit/c5eb389a28f7f644efa6def4b4e5f3882c6dd818)
- Add release instructions to README [`faeba8e`](https://github.com/Cecilapp/Cecil/commit/faeba8e16b0ae3783d1b431e28174d7657c3bd40)
- Add isMissing() helper to Asset [`5abb967`](https://github.com/Cecilapp/Cecil/commit/5abb967634bf78e4de9c603b47a21116a52306c2)
- chore: update deps [`6a3cdfc`](https://github.com/Cecilapp/Cecil/commit/6a3cdfc47da34661ed45ec4a0e39138f2c7cec48)
- chore: update deps [`a374c29`](https://github.com/Cecilapp/Cecil/commit/a374c29379c2a424a62409c09b307a62e5dda33c)
- Update composer.lock [`f672493`](https://github.com/Cecilapp/Cecil/commit/f672493c77c47c48903ba7a8ddb7076fd760b08e)
- Support alpha/beta tags and mark prereleases [`4f38b8a`](https://github.com/Cecilapp/Cecil/commit/4f38b8a992a5838eed1611e8313a590a1fb1971c)
- chore: update deps [`db74b6d`](https://github.com/Cecilapp/Cecil/commit/db74b6d6ecf6856407ddf41d5a4b225906ad04ee)
- fix: refine image resize logic in Asset class [`739cf18`](https://github.com/Cecilapp/Cecil/commit/739cf188148d38799e1341a1433423a258367526)
- chore: update deps [`0b11581`](https://github.com/Cecilapp/Cecil/commit/0b115818bf91b0dc44519ae403e23c3e00b5fb71)
- Update 4-Configuration.md [`dd0a319`](https://github.com/Cecilapp/Cecil/commit/dd0a3199f76fb6f176fd2ba99ee6b5376617caa9)
- test: update video asset URLs in test fixture [`a7bd1a9`](https://github.com/Cecilapp/Cecil/commit/a7bd1a94c6210101d44b3ddfef0d7e6a081e19f0)
- refactor: sort srcset images [`c8652ec`](https://github.com/Cecilapp/Cecil/commit/c8652ec36531dfa7598b96e713dd8ac6e2f9165f)
- chore: Skip git user config; append on-behalf note [`69a1773`](https://github.com/Cecilapp/Cecil/commit/69a17730c1ff628acda34fb85b14478d6d46ca9e)
- fix: template resolution order for section pages [`4b6869c`](https://github.com/Cecilapp/Cecil/commit/4b6869c012d36df1f27295fa15c4f413bc056ea1)
- Update 3-Templates.md [`a6a07f1`](https://github.com/Cecilapp/Cecil/commit/a6a07f1fd05263fb368d7c12094d0a65c1e7f996)
- chore: update translations [`95493c3`](https://github.com/Cecilapp/Cecil/commit/95493c30351882aadb20fb7783e6b884486843ea)
- doc: update deployment docs for PHP version [`896557e`](https://github.com/Cecilapp/Cecil/commit/896557e92e5ddf2d8bd3644f497058e5c6e0bab7)
- fix: add 'cover' Twig filter as alias for 'resize' [`04232a4`](https://github.com/Cecilapp/Cecil/commit/04232a4973b7acb8c5af8f882de03265e31ad2b5)
- refactor: Improve remote file existence check [`c9cae77`](https://github.com/Cecilapp/Cecil/commit/c9cae772469b8fc5241556f3270a55ff62ac497f)
- Replace md5 Twig filter with xxh128 hash [`a005333`](https://github.com/Cecilapp/Cecil/commit/a005333823744839603966b1337b5030165b7ee5)
- Add public() alias for showable() [`2f1cb4f`](https://github.com/Cecilapp/Cecil/commit/2f1cb4f63b37dd549e0e92f464cd39e4b67b4ea7)
- fix JSON-LD [`e9a8bca`](https://github.com/Cecilapp/Cecil/commit/e9a8bca5cc20df05a4a52d05cacf2247c4b72a2f)
- fix docs markdown [`e7fd6e1`](https://github.com/Cecilapp/Cecil/commit/e7fd6e13a95ad55f60fa2184ef1d7f8f46a41fe4)
- doc: minor fix [`2315d39`](https://github.com/Cecilapp/Cecil/commit/2315d397e24023a87b473a39da97b6452078c4ec)
- Ensure assets are saved before usage [`3d467e0`](https://github.com/Cecilapp/Cecil/commit/3d467e0e1414029d64d1cc87261f3e9d6e207465)
- Fix image resize logic for equal dimensions [`440f4c0`](https://github.com/Cecilapp/Cecil/commit/440f4c0d85bd40f4f976194d3d82606232acba1e)
- Set asset target directory and update remote asset path [`d898960`](https://github.com/Cecilapp/Cecil/commit/d89896083cd3c7e9f8d2a7f5fea9fee0d90fc9e7)
- feat: add URL option to desktop notifications [`2c01131`](https://github.com/Cecilapp/Cecil/commit/2c011316a921514bd528be625297cf31413c1236)
- Fix image height attribute handling in html() [`0ff0c0c`](https://github.com/Cecilapp/Cecil/commit/0ff0c0cec77dffd42d30e68066b169ac2362a376)
- ci: use mkdir -p for HOME dir in scripts [`70fd520`](https://github.com/Cecilapp/Cecil/commit/70fd5206eefa74cbbb61d51d888e6e9b9b7620cd)
- Use GitHub Actions actor for git config [`f5eca82`](https://github.com/Cecilapp/Cecil/commit/f5eca82b5c141f435bece8200400d55b16cbb80b)
- Require pages.parallel for pcntl-based conversion [`d32e30e`](https://github.com/Cecilapp/Cecil/commit/d32e30eebfda3facaad58698876912795cf207aa)
- chore: cleaning code [`9cfdf4a`](https://github.com/Cecilapp/Cecil/commit/9cfdf4a0d2b127737287c7deca09e0c151793648)
- Update continuous-integration.yml [`de3aa8e`](https://github.com/Cecilapp/Cecil/commit/de3aa8e8031775b3cf44dbe903d4985b0db84c03)
- Update continuous-integration.yml [`1044058`](https://github.com/Cecilapp/Cecil/commit/1044058647080bfda958b97e49e9e32d6364dd62)
- fix: html function [`cb61595`](https://github.com/Cecilapp/Cecil/commit/cb615950a98d851b90557bfcbc8de24b4567dc1f)
- Update .php-cs-fixer.php [`cc3fad1`](https://github.com/Cecilapp/Cecil/commit/cc3fad18a105fc6aaebbcf2acf7eefc49c7b0974)
- docs: Format robots.txt example in docs [`6d6244f`](https://github.com/Cecilapp/Cecil/commit/6d6244f1736a2c58c2cf8b75bf3889ec7ed7e354)
- chore: Tidy Twig templates: trim whitespace [`6b1c0b8`](https://github.com/Cecilapp/Cecil/commit/6b1c0b8c54811fe2f552c9382a021de96ad687db)
- Fix remote asset caching logic [`d70b685`](https://github.com/Cecilapp/Cecil/commit/d70b685526048f2c08ac1addaff7526911bfeb75)
- Modify cecil-build.sh for new hosting and caching [`54f6655`](https://github.com/Cecilapp/Cecil/commit/54f665530a6a33befb1cae71368c4f4d80c5135d)
- fix: add lazy loading to embedded iframes [`91d765a`](https://github.com/Cecilapp/Cecil/commit/91d765a813152af547e7ee0969d9773920b142e2)
- feat: Add label option to language switcher [`99be560`](https://github.com/Cecilapp/Cecil/commit/99be560a15f8b62d1e3eb74a61e58f9d9fa39c6b)
- Update deploy-documentation.sh [`f021d51`](https://github.com/Cecilapp/Cecil/commit/f021d51434425a85a21d401ad79954c43453840c)
- Use GitHub Actions env vars for git config [`83cbe57`](https://github.com/Cecilapp/Cecil/commit/83cbe57f28e28127f89160730500fa647898ee4d)
- fix: Handle root path parse_url results [`935fb9b`](https://github.com/Cecilapp/Cecil/commit/935fb9b0b65a04177d880bb0edf13c2fd3b4e1c6)
- Use xxh128 for asset hashing [`57f7e8f`](https://github.com/Cecilapp/Cecil/commit/57f7e8fcca3d0c9978f47461e283f73b8676181c)
- Change default hash algo to xxh128 [`d09987e`](https://github.com/Cecilapp/Cecil/commit/d09987e72833389527f98819a27b1dbf37882b35)
- refactor: use Adler-32 hash for build ID [`36b9b2d`](https://github.com/Cecilapp/Cecil/commit/36b9b2d2cca9b79a9dcfdbbfc8adce64e346103f)
- Update 1-Quick Start.fr.md [`859f048`](https://github.com/Cecilapp/Cecil/commit/859f048bf7a147889c223d5620a0b19f6c2e49ee)
- Update 1-Quick Start.md [`93b7af8`](https://github.com/Cecilapp/Cecil/commit/93b7af88094bdda6aad5d5d7dc9d232fdcd97e1f)
- chore: update deps [`a260d6a`](https://github.com/Cecilapp/Cecil/commit/a260d6a4912c7c00d8a700efda408134d7004c6a)
- refactor: better code [`16a8bc3`](https://github.com/Cecilapp/Cecil/commit/16a8bc31c68192883fba854c3de8d650015e0e42)
- chore: update deps [`1e2dfb3`](https://github.com/Cecilapp/Cecil/commit/1e2dfb330b737d7b126af063c4b191292c679093)
- refactor: cleaning code [`41c18e9`](https://github.com/Cecilapp/Cecil/commit/41c18e91e742158bb901e1c2c7daff274069faa4)
- Update deploy-documentation.sh [`ee58873`](https://github.com/Cecilapp/Cecil/commit/ee588736abda5642e92eb5a1f607ce2226788441)
- fix: favicon link tags for broader compatibility [`8b13d2f`](https://github.com/Cecilapp/Cecil/commit/8b13d2f2bf21716e25315f416bc7d9bb64a02ca2)
- Add condition for GitLab CI environment [`2d4ce94`](https://github.com/Cecilapp/Cecil/commit/2d4ce944f915763da4f2d177a375cbfc33708b15)
- Use cecil-preview for preview Formula [`7560b6e`](https://github.com/Cecilapp/Cecil/commit/7560b6e765e8ac408751628157d0865d82603b59)
- fix Cache getFile [`c0ff729`](https://github.com/Cecilapp/Cecil/commit/c0ff7291d896e8e4945822ba05133e21bc9150ed)
- Remove MD5 mention from Asset hash comment [`883785c`](https://github.com/Cecilapp/Cecil/commit/883785c412f488c9178bd4a3d00c40f9e7154969)
- Use xxh128 for ETag hashing [`2b38091`](https://github.com/Cecilapp/Cecil/commit/2b380919d41d24b9e0605fab8f19b277d02d21e7)
- Update 2-Content.md [`14f12bd`](https://github.com/Cecilapp/Cecil/commit/14f12bd9b3898f2f90c0ba93e822db05154e22c9)
- Update assets target directory to empty string [`c77fab2`](https://github.com/Cecilapp/Cecil/commit/c77fab2b52890b69b571fca56692061fbc2a8bd0)
- Update release workflow update instructions [`878eab6`](https://github.com/Cecilapp/Cecil/commit/878eab64033b19fa8533afbfc785ba2bd5484864)
- fix CI [`33dd992`](https://github.com/Cecilapp/Cecil/commit/33dd992cba9fa2db2b5f8614bcd954b30bcc1c01)
- chore: rollback "@"... [`a65903c`](https://github.com/Cecilapp/Cecil/commit/a65903cb656b7abae3ce776ec1fa807e6d76e3ac)
- Update 2-Content.md [`ed034b1`](https://github.com/Cecilapp/Cecil/commit/ed034b17e6ae115360767531ac25cd293155b60f)
- Update 3-Templates.md [`d122a4a`](https://github.com/Cecilapp/Cecil/commit/d122a4a44a7fb54fcda3019339751acd8804b915)
- chore: update composer lock [`d5727be`](https://github.com/Cecilapp/Cecil/commit/d5727becb0b5acf0d162d0ca47d0c188d0ac24c8)
- Add PHP 8.5 support in composer.json [`0bbdc6d`](https://github.com/Cecilapp/Cecil/commit/0bbdc6d10ce4edb2e2b806ae2243ab8f2c958a98)
- chore: update dev deps [`0a9706c`](https://github.com/Cecilapp/Cecil/commit/0a9706c312f655bac975310c4c554ccd36b0ea6f)
- fix: embed no cookies YouTube video [`9547461`](https://github.com/Cecilapp/Cecil/commit/9547461d25574d2964fc378d56268a27c2ac411a)
- fix: minor regression [`2a58b89`](https://github.com/Cecilapp/Cecil/commit/2a58b898abb79201a34d1481dd2530e23e9d0812)
- Update deploy-documentation.sh [`407750d`](https://github.com/Cecilapp/Cecil/commit/407750d4390d8418999f1856053d5b50e9365320)
- Update deploy-documentation.sh [`a08a204`](https://github.com/Cecilapp/Cecil/commit/a08a204da41204ff738727ad9a935c71f80bcd80)
- Update deploy-documentation.sh [`61408a9`](https://github.com/Cecilapp/Cecil/commit/61408a97142a8bdb1151d73501841d4be55ef98e)
- Update deploy-documentation.sh [`506435e`](https://github.com/Cecilapp/Cecil/commit/506435e0d844de813c3ddfaac42186ee58355684)
- Update deploy-documentation.sh [`e57ce26`](https://github.com/Cecilapp/Cecil/commit/e57ce260170c6b5092a70422928064fff3e2f18d)
- Remove debug log when adding assets [`be5969e`](https://github.com/Cecilapp/Cecil/commit/be5969e14ddd417b58259fd10d3336aa669292d8)
- Add Last-Modified header for served files [`8d9ba2c`](https://github.com/Cecilapp/Cecil/commit/8d9ba2c29d73d1f38b642e0b0d20faade4d6b35f)
- Remove PHIVE installation option from Quick Start [`58477cd`](https://github.com/Cecilapp/Cecil/commit/58477cdf5e0a079dd40170173cecb1ed86040f4a)

#### [8.69.4](https://github.com/Cecilapp/Cecil/compare/8.69.3...8.69.4)

> 24 October 2025

- refactor: better JSON feed template [`0fbd7b1`](https://github.com/Cecilapp/Cecil/commit/0fbd7b11651adde9fce1a32e23a07bb674a1a6cf)
- chore: update deps [`779544f`](https://github.com/Cecilapp/Cecil/commit/779544fb306322464ebbbbe3e861c1c8d88a2b81)
- fix: minor template fix [`db9e84f`](https://github.com/Cecilapp/Cecil/commit/db9e84f379835eab82c6efb6027aac34767ab0c8)
- Bump composer.lock [`5cf6a4f`](https://github.com/Cecilapp/Cecil/commit/5cf6a4f7e4d49bd6fee0a403d7ff740e7ff5cd54)

#### [8.69.3](https://github.com/Cecilapp/Cecil/compare/8.69.2...8.69.3)

> 21 October 2025

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.88.2 to 3.89.0 [`#2234`](https://github.com/Cecilapp/Cecil/pull/2234)
- fix: image_srcset function [`58bf42c`](https://github.com/Cecilapp/Cecil/commit/58bf42c6e5d9bc1122b47e91f8d0c975cac6a345)

#### [8.69.2](https://github.com/Cecilapp/Cecil/compare/8.69.1...8.69.2)

> 17 October 2025

- test: add PHPMD config file [`d32c140`](https://github.com/Cecilapp/Cecil/commit/d32c14075110558622bd78bee333ef01a6784f51)
- fix: XML templates [`e175571`](https://github.com/Cecilapp/Cecil/commit/e175571c3ceaeaebaafa7731e4e5bfe3da3759a8)
- refactor: add link to URL in sitemap style [`5d1c983`](https://github.com/Cecilapp/Cecil/commit/5d1c983361886e0f13555c4ff875ce2b8ddfa0a5)

#### [8.69.1](https://github.com/Cecilapp/Cecil/compare/8.69.0...8.69.1)

> 15 October 2025

- fix: sitemap style [`e1172a6`](https://github.com/Cecilapp/Cecil/commit/e1172a6fdf3d49bbdbd24fe9733a408c8043d6a1)
- chore: code cleaning [`a9f0bab`](https://github.com/Cecilapp/Cecil/commit/a9f0bab73a05e123706aa938e3d93fabb8effdfb)

#### [8.69.0](https://github.com/Cecilapp/Cecil/compare/8.68.0...8.69.0)

> 15 October 2025

- feat: add XSLT to XML sitemap [`#2232`](https://github.com/Cecilapp/Cecil/pull/2232)
- chore(deps): bump james-heinrich/getid3 from 1.9.23 to 1.9.24 [`#2230`](https://github.com/Cecilapp/Cecil/pull/2230)
- chore(deps): bump cecil/resource-watcher from 4.0.0 to 4.1.0 [`#2227`](https://github.com/Cecilapp/Cecil/pull/2227)
- refactor: better error/warning messages [`9e6b455`](https://github.com/Cecilapp/Cecil/commit/9e6b455d71c3525b7ccfe252e076bf704b7ee7e7)
- chore: update deps [`470baf6`](https://github.com/Cecilapp/Cecil/commit/470baf6d522d49e7a2a8988288bde9290c82c6b9)
- docs: update deploy page [`c204d88`](https://github.com/Cecilapp/Cecil/commit/c204d884f3609cc7eb8e21ff4cb6aeeb63da4f1f)
- Update 4-Configuration.md [`f843998`](https://github.com/Cecilapp/Cecil/commit/f843998800778272072d9391bd7a3425c82cd9a5)
- fix: SAPI warning message [`b270353`](https://github.com/Cecilapp/Cecil/commit/b27035366e560b3310b2fd8db140c7a35c213cf1)

#### [8.68.0](https://github.com/Cecilapp/Cecil/compare/8.67.0...8.68.0)

> 7 October 2025

- feat: add custom rules to robots.txt [`#2225`](https://github.com/Cecilapp/Cecil/pull/2225)

#### [8.67.0](https://github.com/Cecilapp/Cecil/compare/8.66.6...8.67.0)

> 7 October 2025

- feat: add support of video to static files load [`bd20b09`](https://github.com/Cecilapp/Cecil/commit/bd20b09a9b6abe31e513ea4b6d04fc2afedcceee)
- chore: update deps [`a8b7c9d`](https://github.com/Cecilapp/Cecil/commit/a8b7c9de2bbd404d7c47c4f0dd2b43ef74fb5b70)
- refactor: minor changes [`0d8ca4c`](https://github.com/Cecilapp/Cecil/commit/0d8ca4cb1ae9125651b30b68339856d2916e12a7)
- Update 3-Templates.md [`27fc9ec`](https://github.com/Cecilapp/Cecil/commit/27fc9ec3973927c14a5f2915bf37663de5be3a47)

#### [8.66.6](https://github.com/Cecilapp/Cecil/compare/8.66.5...8.66.6)

> 30 September 2025

- fix: create figure &gt; caption [`3e4edd2`](https://github.com/Cecilapp/Cecil/commit/3e4edd26b0d83a02e86204c0a1353c1d598eebe2)
- chore: update PHP CS fixer [`55b003b`](https://github.com/Cecilapp/Cecil/commit/55b003bed27c4ff094311a3be2ebe3493a498a8f)
- refactor: cleaning code [`12de701`](https://github.com/Cecilapp/Cecil/commit/12de70197f28ced67d9f8f296c29024658ba37dd)

#### [8.66.5](https://github.com/Cecilapp/Cecil/compare/8.66.4...8.66.5)

> 28 September 2025

- chore: update deps [`420850a`](https://github.com/Cecilapp/Cecil/commit/420850a4eeef93d240988c2a607b31dba1265f26)
- fix: remove link attributes in image [`e6d546a`](https://github.com/Cecilapp/Cecil/commit/e6d546a0350df299a8e33e363d0443c638baaff1)

#### [8.66.4](https://github.com/Cecilapp/Cecil/compare/8.66.3...8.66.4)

> 25 September 2025

- fix: version before build [`335178a`](https://github.com/Cecilapp/Cecil/commit/335178a98c9e11acc4a30ec9f36c8e234c582143)

#### [8.66.3](https://github.com/Cecilapp/Cecil/compare/8.66.2...8.66.3)

> 25 September 2025

- chore: update deps [`4ccc4ce`](https://github.com/Cecilapp/Cecil/commit/4ccc4ce999de71b45a0de5e5bfe581776e70322e)
- ci: quicker clone? [`3ea2464`](https://github.com/Cecilapp/Cecil/commit/3ea24640df2988f94b5d69cf62bdfab91a0c932a)
- ci: update release actions [`1f1b860`](https://github.com/Cecilapp/Cecil/commit/1f1b8601d84f58186e5ec4ef1734b03122aae681)
- Update deploy-release.sh [`79413b4`](https://github.com/Cecilapp/Cecil/commit/79413b49938770db1e6a4a01724b63ca5ee91259)

#### [8.66.2](https://github.com/Cecilapp/Cecil/compare/8.66.1...8.66.2)

> 24 September 2025

- ci: fix release workflow [`378403d`](https://github.com/Cecilapp/Cecil/commit/378403d181bee6d9c16b01fab7d0af2cbb9643aa)

#### [8.66.1](https://github.com/Cecilapp/Cecil/compare/8.66.0...8.66.1)

> 22 September 2025

- ci: move Scoop release [`87c7927`](https://github.com/Cecilapp/Cecil/commit/87c7927fd5a9b3eb7f033454ef85252ee7afaf3c)
- ci: refactor release workflow [`11b747a`](https://github.com/Cecilapp/Cecil/commit/11b747a5d609e75769b225d02fcdc2fafff592ee)
- ci: fix deploy script [`deb90dd`](https://github.com/Cecilapp/Cecil/commit/deb90ddeab78a8e33f7bbaf85c1d962ab378dc5b)
- ci: cleaning release workflow [`69cbdb8`](https://github.com/Cecilapp/Cecil/commit/69cbdb86fbff072d8dfb101b8c67d3080da65aa7)
- test: more fixtures [`4910484`](https://github.com/Cecilapp/Cecil/commit/4910484d8e58360c7920fae985688df19aa6b939)
- chore: update deps [`7011b99`](https://github.com/Cecilapp/Cecil/commit/7011b995ab30cc07e159df842b5cbc6d678ce703)
- refactor: better code [`56555a4`](https://github.com/Cecilapp/Cecil/commit/56555a4fd8967bb0a638b649a9ce897087c71836)
- doc: minor changes [`9d81c6e`](https://github.com/Cecilapp/Cecil/commit/9d81c6eca44beecc4971655f37500cbc5a61bdd2)
- ci: reset default var [`56ae526`](https://github.com/Cecilapp/Cecil/commit/56ae52669263b8379f5097f39b4103566a0da8a2)
- refactor: better code [`0ba0dc3`](https://github.com/Cecilapp/Cecil/commit/0ba0dc3a8269cab1fdd2e394fcfe26857840311d)
- ci: release workflow [`92ca024`](https://github.com/Cecilapp/Cecil/commit/92ca024fad149437814ae3966441d4963ef4ac93)
- ci: fix release [`0bbb593`](https://github.com/Cecilapp/Cecil/commit/0bbb5933f54c806739cc05ea2b719efc652cba39)
- fix Scoop workflow [`680d987`](https://github.com/Cecilapp/Cecil/commit/680d98733d26b0b2c3c8e5f1845a5095a0544b9b)
- ci: rollback [`0353f35`](https://github.com/Cecilapp/Cecil/commit/0353f358005e0001c609ef77d65131186721e09a)
- ci: test bis [`0d3ee8f`](https://github.com/Cecilapp/Cecil/commit/0d3ee8f3daa6001b9fffdcaea09e2228ab53c831)
- ci: GPG_SIGNATURE [`8815d1a`](https://github.com/Cecilapp/Cecil/commit/8815d1ab50851c621ca49ae7a0c74cfb49098763)
- Update release.yml [`b15bd0c`](https://github.com/Cecilapp/Cecil/commit/b15bd0cf934681a68c07e1a4fce1153d389207c9)

#### [8.66.0](https://github.com/Cecilapp/Cecil/compare/8.65.3...8.66.0)

> 18 September 2025

- doc: update API [`21ec53f`](https://github.com/Cecilapp/Cecil/commit/21ec53f4ef1d2d94cf9a4aed948cb2af7422ef7a)
- feat: add Twig string filters [`c6c94d7`](https://github.com/Cecilapp/Cecil/commit/c6c94d7ee9764478928f8444c27569863d4fd902)
- Delete .travis.yml.disabled [`5109290`](https://github.com/Cecilapp/Cecil/commit/510929095fd000329dea1d0232b41c8cdb2ac166)
- ci: remove Vercel libs [`a689391`](https://github.com/Cecilapp/Cecil/commit/a689391c063d62bdbbafaf0d865eac4592076909)
- Update cecil-build.sh [`48e1dbd`](https://github.com/Cecilapp/Cecil/commit/48e1dbd833d6da32ee5b747ed0ce13029cb2d116)
- Update cecil-build.sh [`699a039`](https://github.com/Cecilapp/Cecil/commit/699a039bbb66ba1f7a183fba7cc24dd05897facd)
- Delete .github/tap-release.yaml [`2df0c2f`](https://github.com/Cecilapp/Cecil/commit/2df0c2ff67bca31068aad37771b784e7011bd878)
- Update cecil-build.sh [`e4dc3b2`](https://github.com/Cecilapp/Cecil/commit/e4dc3b2298e1938d004620968093785c443314b8)
- doc: update deploy [`b47e0b8`](https://github.com/Cecilapp/Cecil/commit/b47e0b8af025615db622b9e3e49688d7e36f3a51)
- doc: minor fix [`2225f1f`](https://github.com/Cecilapp/Cecil/commit/2225f1fa409fc540b3e98de456758d341c334fd0)
- Update cecil-build.sh [`a446ab3`](https://github.com/Cecilapp/Cecil/commit/a446ab3d5fbfce0edca55ac534a280dd6236997d)
- Update cecil-build.sh [`a4f5ccd`](https://github.com/Cecilapp/Cecil/commit/a4f5ccd7db9db67e667fe8acb8eb36d28ff524eb)
- chore: rename script files [`92cb101`](https://github.com/Cecilapp/Cecil/commit/92cb101929900184f3773169ac5978ee6b32d5a3)
- Update cecil-build.sh [`b2118bd`](https://github.com/Cecilapp/Cecil/commit/b2118bd5eb53c7a21de9f971b85a4bd1ef9d3841)
- Update cecil-build.sh [`6ccd590`](https://github.com/Cecilapp/Cecil/commit/6ccd590901053529afbcd15544f124edb67acab4)
- Update cecil-build.sh [`a6a2d86`](https://github.com/Cecilapp/Cecil/commit/a6a2d860dc7290226d240d492f7cf5107cabb190)
- Update cecil-build.sh [`f0cd7b7`](https://github.com/Cecilapp/Cecil/commit/f0cd7b7b4f32b79e4f91118d7a04f902425312c9)

#### [8.65.3](https://github.com/Cecilapp/Cecil/compare/8.65.2...8.65.3)

> 16 September 2025

- ci: add prerelease deploy support [`70bac15`](https://github.com/Cecilapp/Cecil/commit/70bac1534cea4e8cdf99fc52923551325a73f805)
- refactor: better handle of image convertion [`6e0f4d2`](https://github.com/Cecilapp/Cecil/commit/6e0f4d23912dc0d1bc29cb4727563161eff98472)
- ci: update Bew formula bumper [`2a393be`](https://github.com/Cecilapp/Cecil/commit/2a393be3bb50306650b372cfdf460147cdba7507)
- fix CI [`9f9a24c`](https://github.com/Cecilapp/Cecil/commit/9f9a24ca0c1d379d395ee9e43aaccb61aa75fd2c)
- Update deploy-dist.sh [`5a96b9a`](https://github.com/Cecilapp/Cecil/commit/5a96b9a536b972549a46c5a1b43f61b9c2fdfe60)
- ci: add prerelease support [`3fce828`](https://github.com/Cecilapp/Cecil/commit/3fce828810a5358ca7d4b0196b37096c93f01007)
- chore: update dev deps [`3d70119`](https://github.com/Cecilapp/Cecil/commit/3d701197142cf5455a002b11d6dff829e107ad3a)
- chore: update deps [`e873bbc`](https://github.com/Cecilapp/Cecil/commit/e873bbc5e28629d07c01f3fbc9b4793835ba790b)
- Update release.yml [`fc0ab53`](https://github.com/Cecilapp/Cecil/commit/fc0ab53e19912ce5a4bf6a1efbd1efe6141cb1d3)
- ci: minor change about version [`da6f728`](https://github.com/Cecilapp/Cecil/commit/da6f728e62cd7c95633a3bc0c3863b34456e1d0f)
- fix CI [`08b59f6`](https://github.com/Cecilapp/Cecil/commit/08b59f6d54dc81aa6a84215ac841050baa34ff17)
- Update release.yml [`6d09b62`](https://github.com/Cecilapp/Cecil/commit/6d09b629ba239c407eeab2a9d9f3d1b1820a2e1f)
- Update changelog.yml [`a01fd39`](https://github.com/Cecilapp/Cecil/commit/a01fd39c7d210bec206b341dab6d03e123a5c294)
- Update deploy-dist.sh [`471edf2`](https://github.com/Cecilapp/Cecil/commit/471edf254ea1274abeaa4ea3e0c7f66c7b070c1d)
- Update deploy-dist.sh [`bb4aa1e`](https://github.com/Cecilapp/Cecil/commit/bb4aa1ebd6d572f136bf3703dd7c8fd016c77f4d)
- Update release.yml [`769ed11`](https://github.com/Cecilapp/Cecil/commit/769ed11e19dafeab2eec4e6b8e49c3a873f631e4)
- fix deploy site [`099402c`](https://github.com/Cecilapp/Cecil/commit/099402c447c7d4597193fe92bd502fe0417934fd)
- Update tag-to-release.yml [`f1ae9d4`](https://github.com/Cecilapp/Cecil/commit/f1ae9d406aeedcfd365ed16cd14c90d75b837a04)
- fix deploy Scoop file [`7130bba`](https://github.com/Cecilapp/Cecil/commit/7130bba0e0c959be450ee5e62044837a30f1286a)

#### [8.65.2](https://github.com/Cecilapp/Cecil/compare/8.65.1...8.65.2)

> 15 September 2025

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.87.1 to 3.87.2 [`#2221`](https://github.com/Cecilapp/Cecil/pull/2221)
- refactor: better and clean code [`f689ab3`](https://github.com/Cecilapp/Cecil/commit/f689ab38a7910750cb72b3a467d28aea9d51ca83)
- chore: update deps [`7e1d501`](https://github.com/Cecilapp/Cecil/commit/7e1d501cf1889afc68c26b8b27ddabdddcb29ced)
- chore: update deps [`791b9aa`](https://github.com/Cecilapp/Cecil/commit/791b9aa6b52c98a69b715fa581d659041956b31a)
- Update cecil-build.sh [`58b5669`](https://github.com/Cecilapp/Cecil/commit/58b566944f4b97aaf48c5e06ea4f12bd2f8e6542)

#### [8.65.1](https://github.com/Cecilapp/Cecil/compare/8.65.0...8.65.1)

> 8 September 2025

- chore: update deps [`c306463`](https://github.com/Cecilapp/Cecil/commit/c30646377e3ef797619a3103585bfcfc047b43c6)
- fix metatags square image max size [`59266b7`](https://github.com/Cecilapp/Cecil/commit/59266b7407474b4cd3956909fa654955ee808e42)

#### [8.65.0](https://github.com/Cecilapp/Cecil/compare/8.64.1...8.65.0)

> 8 September 2025

- chore(deps-dev): bump ergebnis/composer-normalize from 2.48.1 to 2.48.2 [`#2220`](https://github.com/Cecilapp/Cecil/pull/2220)
- chore(deps-dev): bump squizlabs/php_codesniffer from 3.13.2 to 3.13.4 [`#2219`](https://github.com/Cecilapp/Cecil/pull/2219)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.87.0 to 3.87.1 [`#2217`](https://github.com/Cecilapp/Cecil/pull/2217)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.86.0 to 3.87.0 [`#2216`](https://github.com/Cecilapp/Cecil/pull/2216)
- refactor: simplify page creation [`#2214`](https://github.com/Cecilapp/Cecil/pull/2214)
- chore(deps-dev): bump ergebnis/composer-normalize from 2.48.0 to 2.48.1 [`#2213`](https://github.com/Cecilapp/Cecil/pull/2213)
- feat: load data of themes [`16ed58a`](https://github.com/Cecilapp/Cecil/commit/16ed58adb975e2e2bae12de7da7020374b4c1f41)

#### [8.64.1](https://github.com/Cecilapp/Cecil/compare/8.64.0...8.64.1)

> 1 September 2025

- docs: update API [`86cc325`](https://github.com/Cecilapp/Cecil/commit/86cc3259072bf0c5f66e3899ffb4bb60c53856f5)
- fix: exclude external canonical URL from sitemap [`228e4e3`](https://github.com/Cecilapp/Cecil/commit/228e4e3416500cd55935e38963d245270944720b)
- refactor: add context to highlighter debug log [`5da42e5`](https://github.com/Cecilapp/Cecil/commit/5da42e525b38939231afd9dc0071618cd61a4cf4)

#### [8.64.0](https://github.com/Cecilapp/Cecil/compare/8.63.2...8.64.0)

> 1 September 2025

- refactor: Refactor asset and image classes, update namespaces [`#2207`](https://github.com/Cecilapp/Cecil/pull/2207)
- chore(deps): bump DavidAnson/markdownlint-cli2-action from 19 to 20 [`#2173`](https://github.com/Cecilapp/Cecil/pull/2173)
- chore(deps): bump actions/download-artifact from 4 to 5 [`#2206`](https://github.com/Cecilapp/Cecil/pull/2206)
- chore(deps): bump actions/attest-build-provenance from 2 to 3 [`#2212`](https://github.com/Cecilapp/Cecil/pull/2212)
- chore(deps): bump actions/checkout from 4 to 5 [`#2208`](https://github.com/Cecilapp/Cecil/pull/2208)
- Update .symfony.insight.yaml [`3717486`](https://github.com/Cecilapp/Cecil/commit/3717486e73cc84fec4336b10d796ddff868614b7)

#### [8.63.2](https://github.com/Cecilapp/Cecil/compare/8.63.1...8.63.2)

> 29 August 2025

- chore: update deps [`7919d5c`](https://github.com/Cecilapp/Cecil/commit/7919d5cba305adf3489af4344c9997127dbfc6c3)
- refactor: better code for embedded media [`d210a85`](https://github.com/Cecilapp/Cecil/commit/d210a8573729f9a374718b249c79eeebc5fa7fb1)

#### [8.63.1](https://github.com/Cecilapp/Cecil/compare/8.63.0...8.63.1)

> 29 August 2025

- refactor: better code [`a893617`](https://github.com/Cecilapp/Cecil/commit/a8936172e383bff0a40183874af2e92f58e21d6a)
- Update 2-Content.md [`0d7fba1`](https://github.com/Cecilapp/Cecil/commit/0d7fba1de64a77e43dd0e4d3daf16fceeac4afe9)

#### [8.63.0](https://github.com/Cecilapp/Cecil/compare/8.62.1...8.63.0)

> 29 August 2025

- feat: add Vimeo embed support to Parsedown [`5de407b`](https://github.com/Cecilapp/Cecil/commit/5de407bfcc4210e7d0437e1540ce76010d984c4e)

#### [8.62.1](https://github.com/Cecilapp/Cecil/compare/8.62.0...8.62.1)

> 27 August 2025

- refactor: minify inline CSS and JS in embed tpl [`2c25f83`](https://github.com/Cecilapp/Cecil/commit/2c25f83ede36a8876e5fc437bdc0aae83e639df6)
- fix: refine README to index renaming logic [`52d28af`](https://github.com/Cecilapp/Cecil/commit/52d28afee7d26c314a319f8aa8b94abc6b858cbc)
- Update CONTRIBUTING.md [`ee013c3`](https://github.com/Cecilapp/Cecil/commit/ee013c3ae29fd56566afe23428e8e017ed3f42a8)

#### [8.62.0](https://github.com/Cecilapp/Cecil/compare/8.61.5...8.62.0)

> 25 August 2025

- feat: better video asset management [`4d0cadf`](https://github.com/Cecilapp/Cecil/commit/4d0cadf0c8f7a36ed864d46a81508d8e3bc16409)
- feat: add video support to sitemap [`b9ddb6e`](https://github.com/Cecilapp/Cecil/commit/b9ddb6e40c2081fa4386c7a648b3fb6bf74a8822)

#### [8.61.5](https://github.com/Cecilapp/Cecil/compare/8.61.4...8.61.5)

> 24 August 2025

- refactor: cleaning metatags [`325903f`](https://github.com/Cecilapp/Cecil/commit/325903fd0735eb1f2034b5a33eae67d11d7011f1)

#### [8.61.4](https://github.com/Cecilapp/Cecil/compare/8.61.3...8.61.4)

> 22 August 2025

- fix: reintroduce jslon-ld publisher logo and url [`09be718`](https://github.com/Cecilapp/Cecil/commit/09be71813c2d218cf8ff63e0385d2aea57039ead)

#### [8.61.3](https://github.com/Cecilapp/Cecil/compare/8.61.2...8.61.3)

> 22 August 2025

- fix embed (again) [`9fea7fb`](https://github.com/Cecilapp/Cecil/commit/9fea7fbcf52887fa3c3f4c64c98631f93482e3b9)

#### [8.61.2](https://github.com/Cecilapp/Cecil/compare/8.61.1...8.61.2)

> 22 August 2025

- fix oembed template [`b273794`](https://github.com/Cecilapp/Cecil/commit/b273794f81e0ad36ac302905b142b8053c293e00)
- fix embed template [`ea432b3`](https://github.com/Cecilapp/Cecil/commit/ea432b34737f55894d38f79c227a5ccb8e82f831)

#### [8.61.1](https://github.com/Cecilapp/Cecil/compare/8.61.0...8.61.1)

> 21 August 2025

- refactor: simplify `embed` template [`0110c05`](https://github.com/Cecilapp/Cecil/commit/0110c053a3ecb8f4a71c352c6c91e8fab15a9f38)
- fix: remove "embed_url" from `oembed` template [`f663026`](https://github.com/Cecilapp/Cecil/commit/f663026fef100d6c85bc4bd32bb15ebb1b226fa0)

#### [8.61.0](https://github.com/Cecilapp/Cecil/compare/8.60.2...8.61.0)

> 21 August 2025

- refactor: Improve image handling in metatags [`8fafaa4`](https://github.com/Cecilapp/Cecil/commit/8fafaa494d5b21e1af70377f855b1b29434d5a56)
- chore: update deps [`1bc6204`](https://github.com/Cecilapp/Cecil/commit/1bc62046fb9eed2a83be2e31c50b982bc79a6a3f)

#### [8.60.2](https://github.com/Cecilapp/Cecil/compare/8.60.1...8.60.2)

> 21 August 2025

- fix and clean structured data template [`de0a3ff`](https://github.com/Cecilapp/Cecil/commit/de0a3ffc176655f8aa3ea0011debc7ee0ca253f4)

#### [8.60.1](https://github.com/Cecilapp/Cecil/compare/8.60.0...8.60.1)

> 20 August 2025

- chore(deps): bump symfony/polyfill-intl-icu from 1.32.0 to 1.33.0 [`#2211`](https://github.com/Cecilapp/Cecil/pull/2211)
- fix oembed template [`bbee82b`](https://github.com/Cecilapp/Cecil/commit/bbee82bea269e63b402b37dcd8cedf0848d50e3d)

#### [8.60.0](https://github.com/Cecilapp/Cecil/compare/8.59.0...8.60.0)

> 20 August 2025

- chore: cleaning fixtures [`5225291`](https://github.com/Cecilapp/Cecil/commit/52252917552da205080979185b6ba3508297d4d9)
- feat: add unique Twig filter and update keywords metatag [`9a9615e`](https://github.com/Cecilapp/Cecil/commit/9a9615e22841ac37c14e80f6ffd7a37d994d41f6)
- chore: cleaning code [`3e5678e`](https://github.com/Cecilapp/Cecil/commit/3e5678e4f78d35a0ae8b14f081a30539802043b0)

#### [8.59.0](https://github.com/Cecilapp/Cecil/compare/8.58.2...8.59.0)

> 20 August 2025

- refactor: trying to fix asset URL in Markdown [`f3ab05e`](https://github.com/Cecilapp/Cecil/commit/f3ab05ec8bf0cf6660dd0e06844aa25236ddf4b2)
- fix fixtures [`b29327b`](https://github.com/Cecilapp/Cecil/commit/b29327b389f46595fb9a325827f6ca1671348750)

#### [8.58.2](https://github.com/Cecilapp/Cecil/compare/8.58.1...8.58.2)

> 19 August 2025

- refactor: improve Twitter card meta tag logic [`a34ee7a`](https://github.com/Cecilapp/Cecil/commit/a34ee7a616f3ab18c56bc2aa384ad45217c65803)
- docs: add `highlight` filter to documentation [`1daf30a`](https://github.com/Cecilapp/Cecil/commit/1daf30a15b781e460fc69abc7d6ef2c8fb67f085)

#### [8.58.1](https://github.com/Cecilapp/Cecil/compare/8.58.0...8.58.1)

> 19 August 2025

- fix default page CSS [`7bdd88f`](https://github.com/Cecilapp/Cecil/commit/7bdd88f52f742826be6c9504a33f527a649449a3)

#### [8.58.0](https://github.com/Cecilapp/Cecil/compare/8.57.2...8.58.0)

> 19 August 2025

- feat: more granular metatags configuration [`4a58b03`](https://github.com/Cecilapp/Cecil/commit/4a58b03fdae5c5308b368e943fd6fdc5068a116b)
- chore: update deps [`0944eb7`](https://github.com/Cecilapp/Cecil/commit/0944eb78b326fd742b9af82270f11cb26840d41e)
- refactor: cleaning some code [`37afe4c`](https://github.com/Cecilapp/Cecil/commit/37afe4ca8051f512a288682f2a29799857a68f53)
- feat: new Twig filter `highlight` [`03fad7a`](https://github.com/Cecilapp/Cecil/commit/03fad7a4457b1039d25faca94e47b44fd01e5912)

#### [8.57.2](https://github.com/Cecilapp/Cecil/compare/8.57.1...8.57.2)

> 19 August 2025

- feat: add video autoplay to embed [`1756be2`](https://github.com/Cecilapp/Cecil/commit/1756be28a6e4719f9f2a505d391128a5825bcbe3)

#### [8.57.1](https://github.com/Cecilapp/Cecil/compare/8.57.0...8.57.1)

> 19 August 2025

- fix local config [`954ab3d`](https://github.com/Cecilapp/Cecil/commit/954ab3d58855c9ca84dee5acd37c890bba0fb029)
- fix: tear down server on build error [`54d2848`](https://github.com/Cecilapp/Cecil/commit/54d284831509999e1452388a6ab5ed27b63415db)

#### [8.57.0](https://github.com/Cecilapp/Cecil/compare/8.56.0...8.57.0)

> 19 August 2025

- refactor: rename "iframe" format to "embed" [`8254b9a`](https://github.com/Cecilapp/Cecil/commit/8254b9afcded0233fc0ea10dd99eb1d98bf4a382)
- feat: add 'photo' field in metatags image [`aa515a0`](https://github.com/Cecilapp/Cecil/commit/aa515a047bc0e6513a6f84d354dc907baf75cb29)
- fix test fixtures [`c2cff71`](https://github.com/Cecilapp/Cecil/commit/c2cff71743a22fafd79ab8ffcecd6fa3d9b9b4d9)

#### [8.56.0](https://github.com/Cecilapp/Cecil/compare/8.55.22...8.56.0)

> 19 August 2025

- feat: add audio support and improve oEmbed thumbnails [`44eeb0e`](https://github.com/Cecilapp/Cecil/commit/44eeb0e95a7ad9d00c5957f08fc37adaf101b78a)
- Fix Open Graph audio/image meta tag logic [`bce5915`](https://github.com/Cecilapp/Cecil/commit/bce591564d1352ce6d06778cc566efe23ef01ac7)

#### [8.55.22](https://github.com/Cecilapp/Cecil/compare/8.55.21...8.55.22)

> 18 August 2025

- refactor: add favicon to skeleton [`337a2fb`](https://github.com/Cecilapp/Cecil/commit/337a2fbfe6508a8325e055f1981756aadab57b87)

#### [8.55.21](https://github.com/Cecilapp/Cecil/compare/8.55.20...8.55.21)

> 18 August 2025

- fix: new site command [`3764080`](https://github.com/Cecilapp/Cecil/commit/3764080492caf290a4ba1930aa1793474f5e7770)

#### [8.55.20](https://github.com/Cecilapp/Cecil/compare/8.55.19...8.55.20)

> 18 August 2025

- refactor: update default image of skeleton [`e53872d`](https://github.com/Cecilapp/Cecil/commit/e53872da3479a7baf751a817d5bcb38442573d45)

#### [8.55.19](https://github.com/Cecilapp/Cecil/compare/8.55.18...8.55.19)

> 18 August 2025

- refactor: add Twig blocks for metatags and CSS [`39e1b26`](https://github.com/Cecilapp/Cecil/commit/39e1b2648bb6faabbe634384c617a0789a04f1c9)

#### [8.55.18](https://github.com/Cecilapp/Cecil/compare/8.55.17...8.55.18)

> 18 August 2025

- fix: regex pattern for page front matter parsing [`aae1e6a`](https://github.com/Cecilapp/Cecil/commit/aae1e6acec23e5ae1b3bee570fbf77c6e3a2e644)

#### [8.55.17](https://github.com/Cecilapp/Cecil/compare/8.55.16...8.55.17)

> 18 August 2025

- refactor: remove `author` from new:site [`46dd8e9`](https://github.com/Cecilapp/Cecil/commit/46dd8e92e3d77956853da02b1797c335ca41ddf1)

#### [8.55.16](https://github.com/Cecilapp/Cecil/compare/8.55.15...8.55.16)

> 18 August 2025

- refactor: conditional rendering for author meta [`9df28a5`](https://github.com/Cecilapp/Cecil/commit/9df28a54dcde3ae535102547a22cedd8a431c188)

#### [8.55.15](https://github.com/Cecilapp/Cecil/compare/8.55.14...8.55.15)

> 18 August 2025

- fix: getOutputPath instead of getDestinationDir [`a6c8956`](https://github.com/Cecilapp/Cecil/commit/a6c89566db2b27ab66925f89aa1223fcbd2a3332)

#### [8.55.14](https://github.com/Cecilapp/Cecil/compare/8.55.13...8.55.14)

> 17 August 2025

- refactor: Improve media display in iframe layout [`afaf7f5`](https://github.com/Cecilapp/Cecil/commit/afaf7f520f0dfd05f7b7543d64132c0819052ce4)

#### [8.55.13](https://github.com/Cecilapp/Cecil/compare/8.55.12...8.55.13)

> 17 August 2025

- fix metatags title for homepage [`0d271b8`](https://github.com/Cecilapp/Cecil/commit/0d271b8f45c6f2344203ca70864102e925be79af)
- Fix metatags template [`d727fd8`](https://github.com/Cecilapp/Cecil/commit/d727fd897bef2dbb03e3789f2f117ad1b4dffad0)

#### [8.55.12](https://github.com/Cecilapp/Cecil/compare/8.55.11...8.55.12)

> 16 August 2025

- Fix Open Graph image validation logic [`a9ea62f`](https://github.com/Cecilapp/Cecil/commit/a9ea62f5afecd208d9a978b593f14c385e7cb1b3)

#### [8.55.11](https://github.com/Cecilapp/Cecil/compare/8.55.10...8.55.11)

> 16 August 2025

- Fix author metatag rendering logic [`c572c88`](https://github.com/Cecilapp/Cecil/commit/c572c886ecb133f16b212dd30c9c813456db5233)

#### [8.55.10](https://github.com/Cecilapp/Cecil/compare/8.55.9...8.55.10)

> 16 August 2025

- Fix social meta tag fallbacks in metatags partial [`fd3d39b`](https://github.com/Cecilapp/Cecil/commit/fd3d39b9757b885d31f936b1cab6dcce593c5495)

#### [8.55.9](https://github.com/Cecilapp/Cecil/compare/8.55.8...8.55.9)

> 16 August 2025

- refactor: Open Graph meta tag rendering logic [`f2289c6`](https://github.com/Cecilapp/Cecil/commit/f2289c6df3fe0e4f9c920a4502bfd2d603031f2d)

#### [8.55.8](https://github.com/Cecilapp/Cecil/compare/8.55.7...8.55.8)

> 16 August 2025

- refactor: metatags audio and refactor logic [`650f30c`](https://github.com/Cecilapp/Cecil/commit/650f30c19ce1fd81560ae127dd39531bcb63eb7d)
- fix: add aspect-ratio to video in iframe layout [`9d55c12`](https://github.com/Cecilapp/Cecil/commit/9d55c12fd22eb62dff3d571abc214bd9fbe2666b)

#### [8.55.7](https://github.com/Cecilapp/Cecil/compare/8.55.6...8.55.7)

> 16 August 2025

- fix: thumbnail path deduplication regex [`0c50730`](https://github.com/Cecilapp/Cecil/commit/0c50730910e0c669ec8ae474ec3db10072e7d42f)

#### [8.55.6](https://github.com/Cecilapp/Cecil/compare/8.55.5...8.55.6)

> 15 August 2025

- refactor: improve OG and Twitter image handling [`b82d07b`](https://github.com/Cecilapp/Cecil/commit/b82d07b100edb78506417e2a40e85d23409cd44b)

#### [8.55.5](https://github.com/Cecilapp/Cecil/compare/8.55.4...8.55.5)

> 15 August 2025

- fix: add 'langref' variable to taxonomy pages [`3bb0aae`](https://github.com/Cecilapp/Cecil/commit/3bb0aaee1a5f130390b7760e88ccce45210eb438)

#### [8.55.4](https://github.com/Cecilapp/Cecil/compare/8.55.3...8.55.4)

> 15 August 2025

- refactor: add blocks to iframe template [`70919d4`](https://github.com/Cecilapp/Cecil/commit/70919d43de2f39fe10cbfdfd062d1018f5b50618)

#### [8.55.3](https://github.com/Cecilapp/Cecil/compare/8.55.2...8.55.3)

> 15 August 2025

- feat: better oembed [`526e03d`](https://github.com/Cecilapp/Cecil/commit/526e03d83721ef432b5e4668b9d4419542cdfeb0)
- doc: better `output` documentation [`162cfb6`](https://github.com/Cecilapp/Cecil/commit/162cfb6de8230a29718aec6a8b19ed75665cfab9)
- Update 3-Templates.md [`40bc3cd`](https://github.com/Cecilapp/Cecil/commit/40bc3cdaad8548a972d896f5728b8113d07a47eb)

#### [8.55.2](https://github.com/Cecilapp/Cecil/compare/8.55.1...8.55.2)

> 14 August 2025

- Apply fixes from StyleCI [`#2209`](https://github.com/Cecilapp/Cecil/pull/2209)
- fix: router response for video file (too big) [`21f9934`](https://github.com/Cecilapp/Cecil/commit/21f99343758692dd3969def2adbe31f98e9e254e)
- feat: add "twitter:player:stream" in metatags [`ec67056`](https://github.com/Cecilapp/Cecil/commit/ec67056876a9ba18fb96d28406584442543b125c)
- fix: remove preload video in metatags [`1a8ac18`](https://github.com/Cecilapp/Cecil/commit/1a8ac18df2a12ac04be890548515b4eaa4d2a1c2)
- fix: re-add "og:author" in metatags [`e2e06af`](https://github.com/Cecilapp/Cecil/commit/e2e06afb44348899c8960724a0505ac3093bf181)

#### [8.55.1](https://github.com/Cecilapp/Cecil/compare/8.55.0...8.55.1)

> 14 August 2025

- fix: exclude virtual pages from filtered results [`0dc0059`](https://github.com/Cecilapp/Cecil/commit/0dc00599abad2d4760a9e511146fb3e1337461c8)

#### [8.55.0](https://github.com/Cecilapp/Cecil/compare/8.54.2...8.55.0)

> 14 August 2025

- chore: update deps [`d90d00c`](https://github.com/Cecilapp/Cecil/commit/d90d00cd6a3707ebc8c0a405d2f880f311b011d8)
- feat: add vocabulary and term template fallbacks [`85d2f99`](https://github.com/Cecilapp/Cecil/commit/85d2f9996bcaa1010f4db83513980a864d801458)

#### [8.54.2](https://github.com/Cecilapp/Cecil/compare/8.54.1...8.54.2)

> 14 August 2025

- fix: Fix social meta tag variable structure [`096aa99`](https://github.com/Cecilapp/Cecil/commit/096aa99600c263b91f53bd5ef67c6c1ce15f1b85)

#### [8.54.1](https://github.com/Cecilapp/Cecil/compare/8.54.0...8.54.1)

> 14 August 2025

- chore: update deps [`5aab184`](https://github.com/Cecilapp/Cecil/commit/5aab184de87e6d3985fc5e97ab3cc5bff6e85dbe)
- fix: Trim leading @ from social meta tags [`c87747a`](https://github.com/Cecilapp/Cecil/commit/c87747a3f6439caec33db4827c9e41065b44842f)
- docs: update Configuration [`2a31592`](https://github.com/Cecilapp/Cecil/commit/2a31592b5b8c1cf3c209d0f4bd34bbe516da776e)

#### [8.54.0](https://github.com/Cecilapp/Cecil/compare/8.53.6...8.54.0)

> 14 August 2025

- refactor: simplify social meta tag configuration and docs [`9b1dfb8`](https://github.com/Cecilapp/Cecil/commit/9b1dfb8b59d445e904388a36bc0016f54a1520cb)
- refactor: use getRealPath for layouts internal path [`8d75b6b`](https://github.com/Cecilapp/Cecil/commit/8d75b6b94865c3e0054fd80b0f034bd6df235aba)

#### [8.53.6](https://github.com/Cecilapp/Cecil/compare/8.53.5...8.53.6)

> 13 August 2025

- chore: update deps [`58ac0ff`](https://github.com/Cecilapp/Cecil/commit/58ac0ffb3c4d5a1345f9cff8c2731537a8fec864)
- refactor: change preview directory [`73633b6`](https://github.com/Cecilapp/Cecil/commit/73633b6a20e75e941a55eebb1d4be2c945f3d067)

#### [8.53.5](https://github.com/Cecilapp/Cecil/compare/8.53.4...8.53.5)

> 6 August 2025

- refactor: minor code changes [`7822e3b`](https://github.com/Cecilapp/Cecil/commit/7822e3b5f3537466f5b2c8ffefdfb3e2599776d8)
- fix: detect cache problem and log warning [`051cfc2`](https://github.com/Cecilapp/Cecil/commit/051cfc225952c76fd61d1dfb5fa58838a1dce440)
- fix: empty url() must contains base [`f23f6dc`](https://github.com/Cecilapp/Cecil/commit/f23f6dc0af434f28eac99864e4262e29cb183e65)

#### [8.53.4](https://github.com/Cecilapp/Cecil/compare/8.53.3...8.53.4)

> 3 August 2025

- fix: asset minify tag [`994bcb4`](https://github.com/Cecilapp/Cecil/commit/994bcb43e0eeb70d2064e171dd1023371a1c0b1b)

#### [8.53.3](https://github.com/Cecilapp/Cecil/compare/8.53.2...8.53.3)

> 3 August 2025

- fix: json-ld image [`6cd1fb8`](https://github.com/Cecilapp/Cecil/commit/6cd1fb82d7643368ca3b9318c5f2183147b3b45f)

#### [8.53.2](https://github.com/Cecilapp/Cecil/compare/8.53.1...8.53.2)

> 3 August 2025

- chore: update deps [`bb8c19c`](https://github.com/Cecilapp/Cecil/commit/bb8c19ce67b2a5e57c840edcc4d176fbc32349c9)
- docs: add statichost to deploy page [`34003c7`](https://github.com/Cecilapp/Cecil/commit/34003c7887fe66dd72b5039cf9406f6813d95704)
- fix: metatags schema [`69f2f23`](https://github.com/Cecilapp/Cecil/commit/69f2f23a72671e0d850f467dc700f2a3cc90ce4a)
- feat: add WebPage to JSON-LD [`ed95679`](https://github.com/Cecilapp/Cecil/commit/ed95679baeb6bb432fe44dd4334bbfc8fdae9658)
- fix: json-ld article image [`ebbac20`](https://github.com/Cecilapp/Cecil/commit/ebbac20523fa70fbc561b67c93ab6e7edd9ea374)

#### [8.53.1](https://github.com/Cecilapp/Cecil/compare/8.53.0...8.53.1)

> 2 August 2025

- fix: Remove minify cache tag for non-CSS/JS assets [`ef37c39`](https://github.com/Cecilapp/Cecil/commit/ef37c3983a90a681b1fa38e78ab25a5827c95e18)

#### [8.53.0](https://github.com/Cecilapp/Cecil/compare/8.52.7...8.53.0)

> 1 August 2025

- refactor: serve command and router baseurl handling [`#2205`](https://github.com/Cecilapp/Cecil/pull/2205)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.84.0 to 3.85.1 [`#2204`](https://github.com/Cecilapp/Cecil/pull/2204)

#### [8.52.7](https://github.com/Cecilapp/Cecil/compare/8.52.6...8.52.7)

> 30 July 2025

- Fix base path handling in URL generation [`c8e137a`](https://github.com/Cecilapp/Cecil/commit/c8e137ad7dc8a4cc777025c95578ff5137ff51f1)

#### [8.52.6](https://github.com/Cecilapp/Cecil/compare/8.52.5...8.52.6)

> 29 July 2025

- fix: URL base slash [`5dc257c`](https://github.com/Cecilapp/Cecil/commit/5dc257ccc37d30145a9e157bb0a0709a24afe818)

#### [8.52.5](https://github.com/Cecilapp/Cecil/compare/8.52.4...8.52.5)

> 29 July 2025

- fix: Replace Util::joinPath with manual URL concatenation [`16de6af`](https://github.com/Cecilapp/Cecil/commit/16de6afa857beb860befe4a3852b99e43b5d1865)

#### [8.52.4](https://github.com/Cecilapp/Cecil/compare/8.52.3...8.52.4)

> 29 July 2025

- fix: Return root path if URL is empty in getUrl() [`656783c`](https://github.com/Cecilapp/Cecil/commit/656783c9cf7e393897c2acb344d5adda108944b1)

#### [8.52.3](https://github.com/Cecilapp/Cecil/compare/8.52.2...8.52.3)

> 29 July 2025

- fix: base url/path [`2740e61`](https://github.com/Cecilapp/Cecil/commit/2740e61008e9455cc6fcadfb46f267dd35954620)

#### [8.52.2](https://github.com/Cecilapp/Cecil/compare/8.52.1...8.52.2)

> 29 July 2025

- fix: base url [`716ff8e`](https://github.com/Cecilapp/Cecil/commit/716ff8e182e17acb8c0fcaea8e4a0edeaf6eacaa)

#### [8.52.1](https://github.com/Cecilapp/Cecil/compare/8.52.0...8.52.1)

> 28 July 2025

- fix: previous release [`42c16dd`](https://github.com/Cecilapp/Cecil/commit/42c16dd168d2e3e3651f77928d48eea6080462ce)

#### [8.52.0](https://github.com/Cecilapp/Cecil/compare/8.51.4...8.52.0)

> 28 July 2025

- refactor: clarify code [`84e806b`](https://github.com/Cecilapp/Cecil/commit/84e806bba4e7d639d4c25a408d6cf9123709b4f1)
- chore: update deps [`8622f83`](https://github.com/Cecilapp/Cecil/commit/8622f831d032ea6363113494899cef9a9b085f5a)
- feat: use base path if exists [`3647e7b`](https://github.com/Cecilapp/Cecil/commit/3647e7b5df03fe04b5b217963e184d451cc050cd)

#### [8.51.4](https://github.com/Cecilapp/Cecil/compare/8.51.3...8.51.4)

> 28 July 2025

- chore: update deps [`a69fb3e`](https://github.com/Cecilapp/Cecil/commit/a69fb3e090d727beeae3facac59b70ef74432aec)
- fix: empty keywords [`e09c6a3`](https://github.com/Cecilapp/Cecil/commit/e09c6a3ae2f9e38ef655cf003c16556fbb0f8808)

#### [8.51.3](https://github.com/Cecilapp/Cecil/compare/8.51.2...8.51.3)

> 22 July 2025

- refactor: better maskable filter [`da01135`](https://github.com/Cecilapp/Cecil/commit/da011356f9cabee87afe985ad78ab553952f04df)
- refactor: some code cleaning [`c721774`](https://github.com/Cecilapp/Cecil/commit/c7217742a9142f8e04ac8acaf7444b4d948f75ff)
- docs: fix typos [`5728c9b`](https://github.com/Cecilapp/Cecil/commit/5728c9bc097be06b42ec81f58680d014f7ac48b1)

#### [8.51.2](https://github.com/Cecilapp/Cecil/compare/8.51.1...8.51.2)

> 21 July 2025

- fix: maskable asset padding [`776edc3`](https://github.com/Cecilapp/Cecil/commit/776edc3c2aec30eb8f988832c0eadef826109209)

#### [8.51.1](https://github.com/Cecilapp/Cecil/compare/8.51.0...8.51.1)

> 21 July 2025

- Apply fixes from StyleCI [`#2203`](https://github.com/Cecilapp/Cecil/pull/2203)
- fix: maskable icons log [`fd59852`](https://github.com/Cecilapp/Cecil/commit/fd5985286bbe84a7fa81126d79bddcce5f833ade)

#### [8.51.0](https://github.com/Cecilapp/Cecil/compare/8.50.3...8.51.0)

> 21 July 2025

- feat: new asset maskable filter [`60eb2aa`](https://github.com/Cecilapp/Cecil/commit/60eb2aabd2f9800ef6729ff6acd080ca7469c4e0)

#### [8.50.3](https://github.com/Cecilapp/Cecil/compare/8.50.2...8.50.3)

> 21 July 2025

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.83.0 to 3.84.0 [`#2201`](https://github.com/Cecilapp/Cecil/pull/2201)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.82.2 to 3.83.0 [`#2200`](https://github.com/Cecilapp/Cecil/pull/2200)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.82.1 to 3.82.2 [`#2199`](https://github.com/Cecilapp/Cecil/pull/2199)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.80.0 to 3.82.1 [`#2198`](https://github.com/Cecilapp/Cecil/pull/2198)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.76.0 to 3.80.0 [`#2197`](https://github.com/Cecilapp/Cecil/pull/2197)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.75.0 to 3.76.0 [`#2196`](https://github.com/Cecilapp/Cecil/pull/2196)
- chore(deps): bump matthiasmullie/minify from 1.3.74 to 1.3.75 [`#2195`](https://github.com/Cecilapp/Cecil/pull/2195)
- chore(deps): bump wapmorgan/mp3info from 0.1.0 to 0.1.1 [`#2194`](https://github.com/Cecilapp/Cecil/pull/2194)
- chore(deps-dev): bump squizlabs/php_codesniffer from 3.13.1 to 3.13.2 [`#2193`](https://github.com/Cecilapp/Cecil/pull/2193)
- chore: cleaning phpdoc [`#2191`](https://github.com/Cecilapp/Cecil/pull/2191)
- doc: add API doc [`8d5f6d0`](https://github.com/Cecilapp/Cecil/commit/8d5f6d049bbdcc72cb95355e8550fc48f9cd1b8f)
- doc: update phpdoc [`9bbc6f2`](https://github.com/Cecilapp/Cecil/commit/9bbc6f20f3d31bc65f648cd5add82634f02a438d)
- doc: update api doc [`d0399fc`](https://github.com/Cecilapp/Cecil/commit/d0399fca0a973353f84e04015589a31d7375f591)
- doc: update API doc [`af7b7b7`](https://github.com/Cecilapp/Cecil/commit/af7b7b796efc75b4f3b5b41f6d81403ac04348c7)
- doc: better API doc [`3cc6251`](https://github.com/Cecilapp/Cecil/commit/3cc6251c67cfed6a4ab9eeed17a762f742a1736f)
- chore: update deps [`e7d468f`](https://github.com/Cecilapp/Cecil/commit/e7d468fbdc129663177576007c00f20d0f4ad61b)
- doc: better code comments / phpdoc [`d6fb906`](https://github.com/Cecilapp/Cecil/commit/d6fb906e9a12ff7a8772b216b6f63d2a8fe8d3de)
- refactor: better doc [`204991f`](https://github.com/Cecilapp/Cecil/commit/204991f5df77307d9b06e96f9e570d9923b2c38f)
- doc: better code comments / phpdoc [`29d7195`](https://github.com/Cecilapp/Cecil/commit/29d71955346fc8b60acc371f093e168af8ac03eb)
- Add phpdocumentor support [`ea59564`](https://github.com/Cecilapp/Cecil/commit/ea595643816e8fd8df410349d4b4b4fe077fdce4)
- doc: code comments [`48e20a9`](https://github.com/Cecilapp/Cecil/commit/48e20a9f8e1967573c5b9c43256b15c2b31d64f4)
- refactor: rename Config constansts [`a35442a`](https://github.com/Cecilapp/Cecil/commit/a35442a00af665bbef670e4e46f9ea091198e24e)
- ci: fix deploy docs script [`621085c`](https://github.com/Cecilapp/Cecil/commit/621085c829fb471c82866439926e24b7e7400e24)
- chore: move API doc to docs/api [`26283d5`](https://github.com/Cecilapp/Cecil/commit/26283d5d19ab89dc01da5a189e71c67d6861b69d)
- fix: asset resize cache tags [`c77e9d2`](https://github.com/Cecilapp/Cecil/commit/c77e9d2d6b5dca05056f70c6b9f8c23d9d1403af)
- doc: update library page [`5c3dc46`](https://github.com/Cecilapp/Cecil/commit/5c3dc4685204c9beeed2993a720d5c07716eada6)
- refactor: better code [`5d5ac8d`](https://github.com/Cecilapp/Cecil/commit/5d5ac8da31180ff789faf1802a2c25db3c8ad4cb)
- Create .codacy.yml [`22d29a6`](https://github.com/Cecilapp/Cecil/commit/22d29a6995bb392f79c0ba4533e9b1b77944310a)
- refactor: better code [`419a202`](https://github.com/Cecilapp/Cecil/commit/419a202bebf8c6e0ab068601c346500f5314355e)
- Update deploy-docs.sh [`9ac81e5`](https://github.com/Cecilapp/Cecil/commit/9ac81e5bd1a28a8fab271e8f35ebbc379d195e57)
- Update phpdoc.xml [`178283d`](https://github.com/Cecilapp/Cecil/commit/178283da120b6266bd2ecbb6b0ed3d1608043063)
- refactor: Build steps list as constant [`2e1e04b`](https://github.com/Cecilapp/Cecil/commit/2e1e04be2c10fb0306bd0b8bb23abdb4fb1133bc)
- Update deploy-docs.sh [`cce5727`](https://github.com/Cecilapp/Cecil/commit/cce572763699715089e9474fb3cc668accaa4f15)
- refactor: code quality [`44febc8`](https://github.com/Cecilapp/Cecil/commit/44febc8a92922f3759832b6a2035ea162e2cc3f0)
- fix: getBuilId -&gt; getBuildId [`7f1af23`](https://github.com/Cecilapp/Cecil/commit/7f1af237482140cd111a463d8ceb238f951e1447)
- Update README.md [`3d96257`](https://github.com/Cecilapp/Cecil/commit/3d96257456ac28bc681e67c5fa5946cd5a1aeecf)
- Update 8-Library.md [`bec7ddb`](https://github.com/Cecilapp/Cecil/commit/bec7ddb5ca6ad23be02a7c62388921ba01c7caf0)
- doc: update library [`77fce9c`](https://github.com/Cecilapp/Cecil/commit/77fce9cbc745bb3602ff116c42dd306639a6d179)
- Update cecil-build.sh [`6c65e7a`](https://github.com/Cecilapp/Cecil/commit/6c65e7aba5a2618d4115c35cc8a9b590e5681f9e)
- Update 8-Library.md [`f0c2e46`](https://github.com/Cecilapp/Cecil/commit/f0c2e46bf33e14996958f1e6fa44c29fd701fcd5)
- Update deploy-docs.sh [`89b6db6`](https://github.com/Cecilapp/Cecil/commit/89b6db67228935c4845a541f18574a15e72d01bd)
- Update documentation.yml [`ac0f12a`](https://github.com/Cecilapp/Cecil/commit/ac0f12ae446b705aebffb9100b2ea9e58cd048a9)
- Update documentation.yml [`bba13f1`](https://github.com/Cecilapp/Cecil/commit/bba13f1255302d42494b4408df66d89dedfc9b95)

#### [8.50.2](https://github.com/Cecilapp/Cecil/compare/8.50.1...8.50.2)

> 16 June 2025

- chore(deps-dev): bump squizlabs/php_codesniffer from 3.13.0 to 3.13.1 [`#2190`](https://github.com/Cecilapp/Cecil/pull/2190)
- fix: asset hash backward compatibility [`a6a0124`](https://github.com/Cecilapp/Cecil/commit/a6a0124cb5b51420f89170a0d5e65e5db729107d)

#### [8.50.1](https://github.com/Cecilapp/Cecil/compare/8.50.0...8.50.1)

> 12 June 2025

- fix: asset cache key with content hash [`#2189`](https://github.com/Cecilapp/Cecil/pull/2189)
- chore(deps): bump matthiasmullie/minify from 1.3.73 to 1.3.74 [`#2188`](https://github.com/Cecilapp/Cecil/pull/2188)
- Update README.md [`f680a00`](https://github.com/Cecilapp/Cecil/commit/f680a00293b47178ce42fa94a1464ecdaa528b38)
- refactor: better asset log messages [`dfd7ada`](https://github.com/Cecilapp/Cecil/commit/dfd7ada862a52777975e5b15738089b6adc57833)

#### [8.50.0](https://github.com/Cecilapp/Cecil/compare/8.49.0...8.50.0)

> 11 June 2025

- ci: CLI build test [`#2187`](https://github.com/Cecilapp/Cecil/pull/2187)
- feat: add article:* meta properties [`a9f9332`](https://github.com/Cecilapp/Cecil/commit/a9f9332ca2086ce7f7b317593fd3c3cc96ee2fd3)
- ci: disable optimizers for profiling [`33a03ce`](https://github.com/Cecilapp/Cecil/commit/33a03ceb5237c72c0075c27ed13dbd0202506b00)
- Revert "Update continuous-integration.yml" [`755e509`](https://github.com/Cecilapp/Cecil/commit/755e509316dcc468e8d6ba13497185588435a7bd)
- Update continuous-integration.yml [`564d7a1`](https://github.com/Cecilapp/Cecil/commit/564d7a16915614e99bec972a3807b1c050cb98f7)
- doc: update "updated" date [`323b5f8`](https://github.com/Cecilapp/Cecil/commit/323b5f8eee48356acffecce6d36a465fc037afcf)

#### [8.49.0](https://github.com/Cecilapp/Cecil/compare/8.48.0...8.49.0)

> 10 June 2025

- refactor: page variable "exclude" -&gt; "excluded" [`#2186`](https://github.com/Cecilapp/Cecil/pull/2186)
- feat: add deprecated message for OG image [`fe76a82`](https://github.com/Cecilapp/Cecil/commit/fe76a82b13c366377a45f3e7abc26d126fabe0ef)

#### [8.48.0](https://github.com/Cecilapp/Cecil/compare/8.47.10...8.48.0)

> 6 June 2025

- feat: option to disable server watcher [`#2185`](https://github.com/Cecilapp/Cecil/pull/2185)
- Delete .github/ISSUE_TEMPLATE/bug_report.md [`e741fe8`](https://github.com/Cecilapp/Cecil/commit/e741fe8e7cd11e986339eaf45f6e1ae5d653de58)
- Delete .github/ISSUE_TEMPLATE/feature_request.md [`da9bbf9`](https://github.com/Cecilapp/Cecil/commit/da9bbf967eb16350f9a2ea6175016edd4337514e)
- Update SECURITY.md [`384eb46`](https://github.com/Cecilapp/Cecil/commit/384eb462ddfa6b0f751fcb148356ceb1aed5ecd5)
- Update bug_report.yml [`394a10f`](https://github.com/Cecilapp/Cecil/commit/394a10fa29c06b68af320f000ac1bfcea2da0825)
- Update feature_request.yml [`bf9920e`](https://github.com/Cecilapp/Cecil/commit/bf9920edb20cd20524a0850b1fd117b0ee6e0dfd)
- Update bug_report.yml [`c22ae6c`](https://github.com/Cecilapp/Cecil/commit/c22ae6c5d8b936869d0938af2f897e48c6e52b08)
- Update feature_request.yml [`3d13ce2`](https://github.com/Cecilapp/Cecil/commit/3d13ce2bb9d511b78db8a08e37970889f311233d)
- Update bug_report.yml [`ffc0c35`](https://github.com/Cecilapp/Cecil/commit/ffc0c357bb855044d3b38756edd3bc2efd811c81)

#### [8.47.10](https://github.com/Cecilapp/Cecil/compare/8.47.9...8.47.10)

> 6 June 2025

- fix: server router [`#2184`](https://github.com/Cecilapp/Cecil/pull/2184)

#### [8.47.9](https://github.com/Cecilapp/Cecil/compare/8.47.8...8.47.9)

> 6 June 2025

- fix: deduplicateThumbPath for cover [`62b2f60`](https://github.com/Cecilapp/Cecil/commit/62b2f6032959a9c3ea87a7af8c7a7aac49469ea4)

#### [8.47.8](https://github.com/Cecilapp/Cecil/compare/8.47.7...8.47.8)

> 5 June 2025

- doc: add pages.subsets [`d953e51`](https://github.com/Cecilapp/Cecil/commit/d953e51b32c4ce1748093b1f5b94149a95b3c731)
- fix: resized asset path [`e187783`](https://github.com/Cecilapp/Cecil/commit/e1877839ae938b805642bd8871ea6b0d9eb1b625)
- doc: minor changes on commands [`329afff`](https://github.com/Cecilapp/Cecil/commit/329afffa6e49aed5aa2566a7523485e18fe7173e)

#### [8.47.7](https://github.com/Cecilapp/Cecil/compare/8.47.6...8.47.7)

> 5 June 2025

- doc: better commands description [`b307b49`](https://github.com/Cecilapp/Cecil/commit/b307b497985b71549945c80792010f3bc21553f7)

#### [8.47.6](https://github.com/Cecilapp/Cecil/compare/8.47.5...8.47.6)

> 5 June 2025

- refactor: debug less verbose about cache [`e556bd8`](https://github.com/Cecilapp/Cecil/commit/e556bd8583cfa49ea91fda58f1c85eb28f500bc4)

#### [8.47.5](https://github.com/Cecilapp/Cecil/compare/8.47.4...8.47.5)

> 5 June 2025

- refactor: better serve command [`3f38231`](https://github.com/Cecilapp/Cecil/commit/3f382314347b9b28ee20cde81a3a1c72911e3c31)

#### [8.47.4](https://github.com/Cecilapp/Cecil/compare/8.47.3...8.47.4)

> 5 June 2025

- fix: server timeout option [`9116f9e`](https://github.com/Cecilapp/Cecil/commit/9116f9e8708b443985bd074decbcfdce8c184409)

#### [8.47.3](https://github.com/Cecilapp/Cecil/compare/8.47.2...8.47.3)

> 5 June 2025

- fix: cover filter in case of an animated GIF [`10fa87f`](https://github.com/Cecilapp/Cecil/commit/10fa87fd3ae8de9f52a09beb2df60e433a5159e2)

#### [8.47.2](https://github.com/Cecilapp/Cecil/compare/8.47.1...8.47.2)

> 4 June 2025

- fix: cover filter with GIF image [`d819f8d`](https://github.com/Cecilapp/Cecil/commit/d819f8de2440f676e0c183333c84b237ca5e1b4d)

#### [8.47.1](https://github.com/Cecilapp/Cecil/compare/8.47.0...8.47.1)

> 4 June 2025

- refactor: commands options description [`#2181`](https://github.com/Cecilapp/Cecil/pull/2181)
- refactor: code quality [`c070659`](https://github.com/Cecilapp/Cecil/commit/c0706597921c2f68026d57b08ccc7e689076eaf0)
- refactor: code quality [`42d4a7a`](https://github.com/Cecilapp/Cecil/commit/42d4a7ab88254e35f280252c6dd51ccc605a02f9)
- chore: code cleaning [`2c96da8`](https://github.com/Cecilapp/Cecil/commit/2c96da8d45e5d5d5652cef13e005d41805f6b9da)
- chore: code cleaning [`7fc85b9`](https://github.com/Cecilapp/Cecil/commit/7fc85b9b3add27b3a708646eeb54a32702f27221)
- chore: add comment in code [`6a751ca`](https://github.com/Cecilapp/Cecil/commit/6a751ca6c06aa975d5902cae365a64469986fffe)

#### [8.47.0](https://github.com/Cecilapp/Cecil/compare/8.46.1...8.47.0)

> 4 June 2025

- feat: new option for build command to allow render a subset of pages [`#2172`](https://github.com/Cecilapp/Cecil/pull/2172)
- doc: minor changes [`33dbed8`](https://github.com/Cecilapp/Cecil/commit/33dbed85a11489c81fbed22d517d3d285cc8bf6a)

#### [8.46.1](https://github.com/Cecilapp/Cecil/compare/8.46.0...8.46.1)

> 4 June 2025

- refactor: better cache for images [`#2180`](https://github.com/Cecilapp/Cecil/pull/2180)

#### [8.46.0](https://github.com/Cecilapp/Cecil/compare/8.45.9...8.46.0)

> 3 June 2025

- feat: image cover (resize and crop) [`#2179`](https://github.com/Cecilapp/Cecil/pull/2179)

#### [8.45.9](https://github.com/Cecilapp/Cecil/compare/8.45.8...8.45.9)

> 3 June 2025

- refactor: fix thumb path [`#2178`](https://github.com/Cecilapp/Cecil/pull/2178)

#### [8.45.8](https://github.com/Cecilapp/Cecil/compare/8.45.7...8.45.8)

> 3 June 2025

- chore(deps): bump intervention/image from 3.11.2 to 3.11.3 [`#2177`](https://github.com/Cecilapp/Cecil/pull/2177)
- refactor: remove getStaticTargetPath [`efdff31`](https://github.com/Cecilapp/Cecil/commit/efdff310593233b0dc31b28e3c16bbb3a0c499ec)
- ci: fix scoop manifest [`6aa4bd4`](https://github.com/Cecilapp/Cecil/commit/6aa4bd4728047bd7e454eed58ca9ec7f8def0d32)

#### [8.45.7](https://github.com/Cecilapp/Cecil/compare/8.45.6...8.45.7)

> 22 May 2025

- fix: scoop file [`48da773`](https://github.com/Cecilapp/Cecil/commit/48da7730157ed380e3d1d20794b8d49fe68bd42a)
- Revert "ci: fix scoop file" [`3b3cd8b`](https://github.com/Cecilapp/Cecil/commit/3b3cd8be60d42c0c725cf7abbc56c981e7a6ac09)
- ci: fix scoop file [`dc38dd6`](https://github.com/Cecilapp/Cecil/commit/dc38dd619c1edc96714f953fa5f6ebead5b565d8)

#### [8.45.6](https://github.com/Cecilapp/Cecil/compare/8.45.5...8.45.6)

> 22 May 2025

- ci: move scoop JSON file to "scoop/" dir [`13fd957`](https://github.com/Cecilapp/Cecil/commit/13fd95722d866cd230262e545f5ab808791a12aa)
- chore: update dev deps [`c158dbc`](https://github.com/Cecilapp/Cecil/commit/c158dbc513b69f53d16ae1b98a451b7a63c9e023)
- fix: scoop file [`041dd43`](https://github.com/Cecilapp/Cecil/commit/041dd43cb59efe9543a6c0bfe42a40577c2818d7)

#### [8.45.5](https://github.com/Cecilapp/Cecil/compare/8.45.4...8.45.5)

> 22 May 2025

- refactor: `clear` command wording [`80b97fd`](https://github.com/Cecilapp/Cecil/commit/80b97fd2e5c35c301e6fd370a0db44d5e5635473)

#### [8.45.4](https://github.com/Cecilapp/Cecil/compare/8.45.3...8.45.4)

> 22 May 2025

- refactor: add command aliases [`ca6e023`](https://github.com/Cecilapp/Cecil/commit/ca6e023d431aaca75344401172125bb089678196)
- chore: update deps [`2df374b`](https://github.com/Cecilapp/Cecil/commit/2df374b3cef3dda75f87933350e7336094496067)

#### [8.45.3](https://github.com/Cecilapp/Cecil/compare/8.45.2...8.45.3)

> 21 May 2025

- fix: CLI optimize option [`fb8861a`](https://github.com/Cecilapp/Cecil/commit/fb8861a3847104b74c0da577794f74bee949e195)
- Revert "fix: trying to fix avif convert" [`c6d1205`](https://github.com/Cecilapp/Cecil/commit/c6d1205279e1f71fcff4d776928c54cd5c61e6c0)
- refactor: minor change on image convert [`5d79a83`](https://github.com/Cecilapp/Cecil/commit/5d79a835407709c401ba47648d1d0590ee9a4119)

#### [8.45.2](https://github.com/Cecilapp/Cecil/compare/8.45.1...8.45.2)

> 21 May 2025

- fix: trying to fix avif convert [`9000cdb`](https://github.com/Cecilapp/Cecil/commit/9000cdb8a6451b91ccd6172a562728410fda856b)
- fix: image formats in html function [`da69448`](https://github.com/Cecilapp/Cecil/commit/da694480454fe2b06812eaf6fac6607e03478ede)

#### [8.45.1](https://github.com/Cecilapp/Cecil/compare/8.45.0...8.45.1)

> 20 May 2025

- ci: Vercel: switching to dnf [`89d727d`](https://github.com/Cecilapp/Cecil/commit/89d727d5610630f8f35a4b9c4989250fc3a38427)
- fix: do not block image conversion in Markdown [`5131964`](https://github.com/Cecilapp/Cecil/commit/51319644288c020c4a1b38784ee073f23d8cd368)
- Update cecil-build.sh [`9d2a1cd`](https://github.com/Cecilapp/Cecil/commit/9d2a1cdc02e9e32a50c84bbebe6be43d2bd66985)
- Update cecil-build.sh [`f3ee68a`](https://github.com/Cecilapp/Cecil/commit/f3ee68aab999a809c0f5ab2db9302684f4225419)
- ci: minor fix [`525a044`](https://github.com/Cecilapp/Cecil/commit/525a044f6a85eedc1e3e86997a557913521a6acd)
- Update cecil-build.sh [`1ae0b9b`](https://github.com/Cecilapp/Cecil/commit/1ae0b9b564edf65f6d3ad71c17b1afcd8d7bc8a7)

#### [8.45.0](https://github.com/Cecilapp/Cecil/compare/8.44.1...8.45.0)

> 20 May 2025

- feat: custom useragent to download assets [`adf0d13`](https://github.com/Cecilapp/Cecil/commit/adf0d13155971a0d804a9311df04e8499cce1a0a)

#### [8.44.1](https://github.com/Cecilapp/Cecil/compare/8.44.0...8.44.1)

> 20 May 2025

- refactor: cleaning Asset code [`985564a`](https://github.com/Cecilapp/Cecil/commit/985564aecf31021a0da7916f37a8380c682490f0)
- doc: minor fix [`e00ccf0`](https://github.com/Cecilapp/Cecil/commit/e00ccf09c20820898f1b7ecf4990b5f53ad10da8)
- chore: add post install message to Scoop manifest [`849e4e6`](https://github.com/Cecilapp/Cecil/commit/849e4e663269820020beb627100b3e72560fcf89)

#### [8.44.0](https://github.com/Cecilapp/Cecil/compare/8.43.0...8.44.0)

> 20 May 2025

- feat: new:page --slugify [`#2175`](https://github.com/Cecilapp/Cecil/pull/2175)

#### [8.43.0](https://github.com/Cecilapp/Cecil/compare/8.42.4...8.43.0)

> 20 May 2025

- feat: disable optimize with "no-optimize" option [`#2174`](https://github.com/Cecilapp/Cecil/pull/2174)

#### [8.42.4](https://github.com/Cecilapp/Cecil/compare/8.42.3...8.42.4)

> 14 May 2025

- doc: add cache to GHA deploy [`3a1e80c`](https://github.com/Cecilapp/Cecil/commit/3a1e80cce88c475080ea30e676ce7e16120aed29)
- fix: silent error in case of empty config file [`47dafe3`](https://github.com/Cecilapp/Cecil/commit/47dafe3f1f1675189a6ab0159ef288d200f152c8)

#### [8.42.3](https://github.com/Cecilapp/Cecil/compare/8.42.2...8.42.3)

> 14 May 2025

- refactor: better assets cache management [`ab2ade8`](https://github.com/Cecilapp/Cecil/commit/ab2ade85991f9ce5b431d36e70c36a526aeca140)
- refactor: better code [`c3675b2`](https://github.com/Cecilapp/Cecil/commit/c3675b27af5000bd90cc22c355ea64057c7d78fd)

#### [8.42.2](https://github.com/Cecilapp/Cecil/compare/8.42.1...8.42.2)

> 13 May 2025

- fix: case disable not existent menu entry [`bee48fc`](https://github.com/Cecilapp/Cecil/commit/bee48fc1c4bfc32b5aa2597e1cac14a48a8ab118)
- fix: case disable not existent menu entry [`9e99e18`](https://github.com/Cecilapp/Cecil/commit/9e99e18f8d42f9f0921fa667cf958695c5597edb)

#### [8.42.1](https://github.com/Cecilapp/Cecil/compare/8.42.0...8.42.1)

> 12 May 2025

- chore(deps): bump dependabot/fetch-metadata from 2.3.0 to 2.4.0 [`#2171`](https://github.com/Cecilapp/Cecil/pull/2171)
- doc: add components options [`841d9e5`](https://github.com/Cecilapp/Cecil/commit/841d9e56698f2929cf3b7f6a7073e2a811bfb9f4)
- doc: minor change [`35d2ff2`](https://github.com/Cecilapp/Cecil/commit/35d2ff2ac5d26d3efdbef51229e3d5a078a0e7e2)
- doc: minor fixes [`d837a51`](https://github.com/Cecilapp/Cecil/commit/d837a519ac28bc5c16835f59738b5accc82dffb7)
- fix: menu url if remote [`289df56`](https://github.com/Cecilapp/Cecil/commit/289df5615e4789f42812e6ce0a97f39f49e08deb)

#### [8.42.0](https://github.com/Cecilapp/Cecil/compare/8.41.0...8.42.0)

> 12 May 2025

- feat: Twig html filter is now a function [`3948d06`](https://github.com/Cecilapp/Cecil/commit/3948d06a5443c950a6c3e9241638f387ea5def95)
- doc: change to `body.images.resize` explained [`feda5c3`](https://github.com/Cecilapp/Cecil/commit/feda5c351c92b16d208f84b9d828b9495ebb81ca)

#### [8.41.0](https://github.com/Cecilapp/Cecil/compare/8.40.0...8.41.0)

> 11 May 2025

- feat: change behavior of pages.body.images.resize [`d980aff`](https://github.com/Cecilapp/Cecil/commit/d980afffdd9a9ea676080a8eaf70c000f0dd01ab)
- doc: minor changes [`32da2ea`](https://github.com/Cecilapp/Cecil/commit/32da2ea1a58e08e87ebb23e186bf6d59f5372cf0)
- chore: update dev deps [`5156e8c`](https://github.com/Cecilapp/Cecil/commit/5156e8cdedf6098cc12549f1dc43e64e3560ed8f)
- chore: fix composer.lock [`caf1522`](https://github.com/Cecilapp/Cecil/commit/caf1522c8180120dd34ce2b8dce8e31cca9eef0b)

#### [8.40.0](https://github.com/Cecilapp/Cecil/compare/8.39.10...8.40.0)

> 6 May 2025

- Serve Command : Added metrics option [`#2164`](https://github.com/Cecilapp/Cecil/pull/2164)

#### [8.39.10](https://github.com/Cecilapp/Cecil/compare/8.39.9...8.39.10)

> 6 May 2025

- refactor: more verbose error message [`a61350b`](https://github.com/Cecilapp/Cecil/commit/a61350b535e3f9e06f6fbbcadfce0423eb1d580a)
- fix: page name in error message in case of virtual [`55e5349`](https://github.com/Cecilapp/Cecil/commit/55e53497571823aae7a3d4aa0d80ef002667e178)

#### [8.39.9](https://github.com/Cecilapp/Cecil/compare/8.39.8...8.39.9)

> 6 May 2025

- refactor: move Box as global dependency instead of local [`#2170`](https://github.com/Cecilapp/Cecil/pull/2170)
- chore(deps): bump twig/twig from 3.20.0 to 3.21.1 [`#2167`](https://github.com/Cecilapp/Cecil/pull/2167)
- chore(deps): bump twig/cache-extra from 3.20.0 to 3.21.0 [`#2166`](https://github.com/Cecilapp/Cecil/pull/2166)
- chore(deps): bump twig/intl-extra from 3.20.0 to 3.21.0 [`#2165`](https://github.com/Cecilapp/Cecil/pull/2165)
- chore: update deps [`cf0cd20`](https://github.com/Cecilapp/Cecil/commit/cf0cd20f58253e74d66af61c762ddc9a0fe6d343)
- chore: update deps [`9e3a78f`](https://github.com/Cecilapp/Cecil/commit/9e3a78f0d881d3b3eadbb2f2368dd9a944dbf977)
- fix: new site command default url [`7f6ac8c`](https://github.com/Cecilapp/Cecil/commit/7f6ac8c886112952b8d1f60ae57fc62c1052c00c)
- ci: COMPOSER_ROOT_VERSION [`5d1f547`](https://github.com/Cecilapp/Cecil/commit/5d1f547a91c56aafea68aa3bbfbcbbf067e34d72)
- ci: fix version? [`a2c1afb`](https://github.com/Cecilapp/Cecil/commit/a2c1afb9d4782d54ad3192a536725f694295c13b)

#### [8.39.8](https://github.com/Cecilapp/Cecil/compare/8.39.7...8.39.8)

> 4 May 2025

- fix: baseurl log should be an error message [`6e1933f`](https://github.com/Cecilapp/Cecil/commit/6e1933f82a018cfb0c0f4a543369e7b710016708)
- ci: update changelog generator [`93acbbd`](https://github.com/Cecilapp/Cecil/commit/93acbbdb259b3c1201b8920df2f9147264099f49)
- refactor: simplify cache file [`120e12f`](https://github.com/Cecilapp/Cecil/commit/120e12f8fbeba7a0e00bba082ebe8d1135018a34)

#### [8.39.7](https://github.com/Cecilapp/Cecil/compare/8.39.6...8.39.7)

> 3 May 2025

- fix: disable `nofollow` to external links [`1a1acc0`](https://github.com/Cecilapp/Cecil/commit/1a1acc0281024e2f6bc443a6517b2de8422f7959)

#### [8.39.6](https://github.com/Cecilapp/Cecil/compare/8.39.5...8.39.6)

> 2 May 2025

- fix: handle external inline links [`1c3f973`](https://github.com/Cecilapp/Cecil/commit/1c3f973a4b0d00fa7d7b9b62d632e10df417116d)
- chore: better code quality [`752f2d4`](https://github.com/Cecilapp/Cecil/commit/752f2d4fd087a2801cae02855219d92b73b2aeba)
- Update README.md [`cbd9447`](https://github.com/Cecilapp/Cecil/commit/cbd944786647899f0fea8b8e8a5615eeb61b23e0)
- Update README.md [`4409ada`](https://github.com/Cecilapp/Cecil/commit/4409adae585ec516442d2f927d33fa7cbf17e495)

#### [8.39.5](https://github.com/Cecilapp/Cecil/compare/8.39.4...8.39.5)

> 30 April 2025

- fix: inline video player options [`646c711`](https://github.com/Cecilapp/Cecil/commit/646c7118fc5700055737cfae7c491cc524943468)

#### [8.39.4](https://github.com/Cecilapp/Cecil/compare/8.39.3...8.39.4)

> 29 April 2025

- feature: assets cache TTL option [`707cdba`](https://github.com/Cecilapp/Cecil/commit/707cdbaa8b10bbb7ef3f650cbce8e93ff5259516)
- refactor: move `headers` config to `server.headers` [`2e4f4de`](https://github.com/Cecilapp/Cecil/commit/2e4f4de0ebc052daa6fd96963ef890d14a47303d)
- fix: pages.paths localization [`fbe27d2`](https://github.com/Cecilapp/Cecil/commit/fbe27d2394048fccce025fd55a5ac36b5f5c8499)
- doc: cache details [`09a2462`](https://github.com/Cecilapp/Cecil/commit/09a2462132a172a9c8f29a3eee6e9b812df81ec8)
- refactor: cache date [`7de8fcb`](https://github.com/Cecilapp/Cecil/commit/7de8fcb692702bc003e66fd1d1f99d7571b1be39)
- chore: update deps [`45b0e7a`](https://github.com/Cecilapp/Cecil/commit/45b0e7a00e0b1c5e3cabf95079073446503cc0bf)
- fix: remote cache TTL [`3115dd0`](https://github.com/Cecilapp/Cecil/commit/3115dd02fcad8504a4561b7b9fc4195a809d3ef6)
- fix: Page getFileName if file is null [`7020b28`](https://github.com/Cecilapp/Cecil/commit/7020b28840d89783aca27c1a0a28ddfa4bd20b24)
- Update README.md [`e753956`](https://github.com/Cecilapp/Cecil/commit/e753956b65360a9045d96b743786e28d099c81c1)
- fix: asset cache with empty path [`3b2ffc6`](https://github.com/Cecilapp/Cecil/commit/3b2ffc6da2751dd8f74a5b03ba3de690da0f24b3)

#### [8.39.3](https://github.com/Cecilapp/Cecil/compare/8.39.2...8.39.3)

> 29 April 2025

- refactor: better error management [`e559444`](https://github.com/Cecilapp/Cecil/commit/e5594449a007cfc12a6c459177fab3632918f206)

#### [8.39.2](https://github.com/Cecilapp/Cecil/compare/8.39.1...8.39.2)

> 29 April 2025

- fix: remote cache TTL [`3115dd0`](https://github.com/Cecilapp/Cecil/commit/3115dd02fcad8504a4561b7b9fc4195a809d3ef6)

#### [8.39.1](https://github.com/Cecilapp/Cecil/compare/8.39.0...8.39.1)

> 29 April 2025

- refactor: cache date [`7de8fcb`](https://github.com/Cecilapp/Cecil/commit/7de8fcb692702bc003e66fd1d1f99d7571b1be39)
- chore: update deps [`45b0e7a`](https://github.com/Cecilapp/Cecil/commit/45b0e7a00e0b1c5e3cabf95079073446503cc0bf)

#### [8.39.0](https://github.com/Cecilapp/Cecil/compare/8.38.0...8.39.0)

> 29 April 2025

- feature: assets cache TTL option [`707cdba`](https://github.com/Cecilapp/Cecil/commit/707cdbaa8b10bbb7ef3f650cbce8e93ff5259516)

#### [8.38.0](https://github.com/Cecilapp/Cecil/compare/8.37.3...8.38.0)

> 26 April 2025

- refactor: move `headers` config to `server.headers` [`2e4f4de`](https://github.com/Cecilapp/Cecil/commit/2e4f4de0ebc052daa6fd96963ef890d14a47303d)

#### [8.37.3](https://github.com/Cecilapp/Cecil/compare/8.37.2...8.37.3)

> 26 April 2025

- doc: cache details [`09a2462`](https://github.com/Cecilapp/Cecil/commit/09a2462132a172a9c8f29a3eee6e9b812df81ec8)
- fix: Page getFileName if file is null [`7020b28`](https://github.com/Cecilapp/Cecil/commit/7020b28840d89783aca27c1a0a28ddfa4bd20b24)

#### [8.37.2](https://github.com/Cecilapp/Cecil/compare/8.37.1...8.37.2)

> 26 April 2025

- fix: pages.paths localization [`fbe27d2`](https://github.com/Cecilapp/Cecil/commit/fbe27d2394048fccce025fd55a5ac36b5f5c8499)
- doc: minor fix [`4a8d435`](https://github.com/Cecilapp/Cecil/commit/4a8d435a15499c7f018f9d9d375b29cd0a3be26f)
- doc: minor fix [`dadcb45`](https://github.com/Cecilapp/Cecil/commit/dadcb45df9d03acd38bdc98f4e8b8e5bfa34790d)
- Update README.md [`e753956`](https://github.com/Cecilapp/Cecil/commit/e753956b65360a9045d96b743786e28d099c81c1)

#### [8.37.1](https://github.com/Cecilapp/Cecil/compare/8.37.0...8.37.1)

> 23 April 2025

- refactor: better error message [`2acdc54`](https://github.com/Cecilapp/Cecil/commit/2acdc54ca9656ad3f1653b0ce822f34e121fbf73)

#### [8.37.0](https://github.com/Cecilapp/Cecil/compare/8.36.0...8.37.0)

> 23 April 2025

- refactor: configuration and cache [`#2148`](https://github.com/Cecilapp/Cecil/pull/2148)
- doc: fix pages default configuration [`6d7ba8f`](https://github.com/Cecilapp/Cecil/commit/6d7ba8f0a0c6ebee06d20f32e53cd11e31dd3fc9)

#### [8.36.0](https://github.com/Cecilapp/Cecil/compare/8.35.1...8.36.0)

> 22 April 2025

- Serve Command : Define the timeout [`#2163`](https://github.com/Cecilapp/Cecil/pull/2163)
- chore(deps-dev): bump ergebnis/composer-normalize from 2.46.0 to 2.47.0 [`#2159`](https://github.com/Cecilapp/Cecil/pull/2159)
- chore(deps-dev): bump squizlabs/php_codesniffer from 3.12.1 to 3.12.2 [`#2158`](https://github.com/Cecilapp/Cecil/pull/2158)

#### [8.35.1](https://github.com/Cecilapp/Cecil/compare/8.35.0...8.35.1)

> 22 April 2025

- chore(deps-dev): bump ergebnis/composer-normalize from 2.45.0 to 2.46.0 [`#2157`](https://github.com/Cecilapp/Cecil/pull/2157)
- chore(deps-dev): bump squizlabs/php_codesniffer from 3.12.0 to 3.12.1 [`#2151`](https://github.com/Cecilapp/Cecil/pull/2151)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.74.0 to 3.75.0 [`#2150`](https://github.com/Cecilapp/Cecil/pull/2150)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.73.1 to 3.74.0 [`#2149`](https://github.com/Cecilapp/Cecil/pull/2149)
- fix: trying to fix fingerprint vs cache [`f598404`](https://github.com/Cecilapp/Cecil/commit/f59840436de408598278ab12cb92cdc34a0c6c1b)
- refactor: testing getRealPath [`eed5221`](https://github.com/Cecilapp/Cecil/commit/eed52217407e28055d9cb93ec91567c46c7116de)
- refactor: code enhancement [`b4ec068`](https://github.com/Cecilapp/Cecil/commit/b4ec068aa8c97e5beb845cf6fd0910546615be51)
- chore: update deps [`6b59435`](https://github.com/Cecilapp/Cecil/commit/6b59435449b8ed73dcf3e6a54394b4213ffa25a7)
- fix: parsedown external links [`fdfb786`](https://github.com/Cecilapp/Cecil/commit/fdfb786e22195b3942c510572825fdd4e80803d6)
- test: better fixtures [`0e4cf8d`](https://github.com/Cecilapp/Cecil/commit/0e4cf8d25a1b4564c25283fb74ef76ebf4d0b9f0)
- refactor: minor change on taxo [`8929308`](https://github.com/Cecilapp/Cecil/commit/892930802b3fc161c1eede8a98149d14994801ee)
- test: add data to EXIF fixture [`430ad1a`](https://github.com/Cecilapp/Cecil/commit/430ad1ad223e1c448885029c965341a59130b7d7)
- fix: regression introduce in previous commit [`a7f3b39`](https://github.com/Cecilapp/Cecil/commit/a7f3b39d477ebbd9cb6b6d1122ec8b84ee42cf99)

#### [8.35.0](https://github.com/Cecilapp/Cecil/compare/8.34.4...8.35.0)

> 22 April 2025

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.72.0 to 3.73.1 [`#2145`](https://github.com/Cecilapp/Cecil/pull/2145)
- feat: Twig filter to convert "a value" to iterable [`980c600`](https://github.com/Cecilapp/Cecil/commit/980c6005b42d174042337690d29bf061a9271717)
- doc: minor changes [`3da3d7e`](https://github.com/Cecilapp/Cecil/commit/3da3d7e706eaea189453301f19f3d7b208bf43f3)
- Update IntegrationTests.php [`3f3ad5e`](https://github.com/Cecilapp/Cecil/commit/3f3ad5ee4c88032f080896491c32f72e0d4ccc49)

#### [8.34.4](https://github.com/Cecilapp/Cecil/compare/8.34.3...8.34.4)

> 22 April 2025

- perf: remove metadata of processed images [`#2143`](https://github.com/Cecilapp/Cecil/pull/2143)
- chore(deps-dev): bump squizlabs/php_codesniffer from 3.11.3 to 3.12.0 [`#2137`](https://github.com/Cecilapp/Cecil/pull/2137)

#### [8.34.3](https://github.com/Cecilapp/Cecil/compare/8.34.2...8.34.3)

> 18 March 2025

- doc: update Image CDN [`743a528`](https://github.com/Cecilapp/Cecil/commit/743a5280a1b09d8d437c043d1de66d54ee22be36)
- doc: update Netlify CDN [`69f32c0`](https://github.com/Cecilapp/Cecil/commit/69f32c0e9acc0c7aef9acac8829ca05101e68e17)
- fix: do not optimize images if CDN [`0bb5267`](https://github.com/Cecilapp/Cecil/commit/0bb52672e8ce9eef5b41bdf474c65680dbd9d472)

#### [8.34.2](https://github.com/Cecilapp/Cecil/compare/8.34.1...8.34.2)

> 17 March 2025

- doc: add Netlify Image CDN [`a01356e`](https://github.com/Cecilapp/Cecil/commit/a01356e34000eb452881c88583cccba532f0534e)
- fix: calculated image height with CDN [`9ff4fa2`](https://github.com/Cecilapp/Cecil/commit/9ff4fa2604119ff969cf8965c14c59241f459247)

#### [8.34.1](https://github.com/Cecilapp/Cecil/compare/8.34.0...8.34.1)

> 17 March 2025

- refactor: better code :-) [`5e68ca0`](https://github.com/Cecilapp/Cecil/commit/5e68ca02ecc4a5499e9f346b0ad9924e77f06941)
- fix: image placeholder resize [`71e118a`](https://github.com/Cecilapp/Cecil/commit/71e118a2b43222d6fa611ef791f60c12ac3004e7)
- doc: minor change [`4a60f84`](https://github.com/Cecilapp/Cecil/commit/4a60f84465fa7447b6ff7ebfc852826a59c31caf)
- fix: ico can't be handled by CDN [`e198656`](https://github.com/Cecilapp/Cecil/commit/e198656c8fcad19ee988ae6fb08d6d2311463a16)
- refactor: better code [`2de46f0`](https://github.com/Cecilapp/Cecil/commit/2de46f03512cb3901983e079d3525fc95e5917f0)
- fix: mediatype of converted asset [`9c25776`](https://github.com/Cecilapp/Cecil/commit/9c25776a3c4c2394ae2c1b19ce72998c8493d640)
- refactor: code comment [`a55d917`](https://github.com/Cecilapp/Cecil/commit/a55d917535d0b5956f29d21704ac0925bfd643fc)
- refactor: better code [`e9db126`](https://github.com/Cecilapp/Cecil/commit/e9db12651a2f7e9e136c8f418f6784baa15c3086)

#### [8.34.0](https://github.com/Cecilapp/Cecil/compare/8.33.3...8.34.0)

> 17 March 2025

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.71.0 to 3.72.0 [`#2136`](https://github.com/Cecilapp/Cecil/pull/2136)
- refactor: move autoloader in a dedicated file [`cecf3c7`](https://github.com/Cecilapp/Cecil/commit/cecf3c7f5f740da25688b5419a87dc5b03c49f08)
- refactor: Url() [`e7c304e`](https://github.com/Cecilapp/Cecil/commit/e7c304e70bb64476aade5701eeb29268f404ae57)
- doc: update cache section [`9ee3675`](https://github.com/Cecilapp/Cecil/commit/9ee3675e1a7b581348f27d254732b4523625ed0a)
- doc: clarify components [`dbd83d6`](https://github.com/Cecilapp/Cecil/commit/dbd83d6adf86c73557377463ca6f0f044a165e1a)
- test: create a PHPCS dedicated config file [`11b03a1`](https://github.com/Cecilapp/Cecil/commit/11b03a17d66da4d4007e6bcd2350cc732c89a2bf)
- doc: minor fix [`a0c1ba6`](https://github.com/Cecilapp/Cecil/commit/a0c1ba64048049d61be01c8e0f72ba3304837ce2)
- doc: minor fix [`045baae`](https://github.com/Cecilapp/Cecil/commit/045baaeaa942e50bdcf7009b34a8e18bdd2b3aec)
- doc: minor fix [`fa061b2`](https://github.com/Cecilapp/Cecil/commit/fa061b24f808833e31e99a1a9cfe3a9e92396a1e)
- refactor: better code [`6e23f4f`](https://github.com/Cecilapp/Cecil/commit/6e23f4f43125521011dc37a3a84912e8cba6a6e6)

#### [8.33.3](https://github.com/Cecilapp/Cecil/compare/8.33.2...8.33.3)

> 11 March 2025

- feat: new hash function [`f6ce3ac`](https://github.com/Cecilapp/Cecil/commit/f6ce3ac7eb9608a4acd40e3bb415fa3734371ee4)
- refactor: better json-ld cache [`d54ff9f`](https://github.com/Cecilapp/Cecil/commit/d54ff9fbc4b711e7c378c6064cd8cc2916b1582b)

#### [8.33.2](https://github.com/Cecilapp/Cecil/compare/8.33.1...8.33.2)

> 11 March 2025

- doc: minor update [`133180d`](https://github.com/Cecilapp/Cecil/commit/133180da343ee905510e609b5d0c90b4025e028d)
- refactor: remove deprecated hash function [`da900a0`](https://github.com/Cecilapp/Cecil/commit/da900a0f8e1f9a9be5b94d587339bb2933b74a15)
- Update deploy-dist.sh [`541a208`](https://github.com/Cecilapp/Cecil/commit/541a2088e3750d2a88c130947a9d0efb0d586355)
- Update deploy-dist.sh [`65a909f`](https://github.com/Cecilapp/Cecil/commit/65a909f16b6af1ce093702877635194ef88c3134)

#### [8.33.1](https://github.com/Cecilapp/Cecil/compare/8.33.0...8.33.1)

> 11 March 2025

- doc: fix typo [`319372e`](https://github.com/Cecilapp/Cecil/commit/319372e864c3e187ff320eca555d8b900001a252)
- refactor: debug data moved in .cecil dir [`ec55022`](https://github.com/Cecilapp/Cecil/commit/ec550225198b0adf7aff469f34397fc45f76c526)
- doc: update about cache [`83eb9be`](https://github.com/Cecilapp/Cecil/commit/83eb9be61d3d9f3a752ba296e9349a0059df9357)
- Update deploy-dist.sh [`14197db`](https://github.com/Cecilapp/Cecil/commit/14197db9452512087f957a31b5098876cb9bc90c)
- Revert "Update deploy-dist.sh" [`dece2df`](https://github.com/Cecilapp/Cecil/commit/dece2dfee66796eb9a31d3f0ada8c31fa1b220f2)
- Update deploy-dist.sh [`2bd951e`](https://github.com/Cecilapp/Cecil/commit/2bd951eca3b8527a337f6da8a3b9c6a20388c311)

#### [8.33.0](https://github.com/Cecilapp/Cecil/compare/8.32.3...8.33.0)

> 11 March 2025

- feat: better cache and Twig cache fragments [`#2133`](https://github.com/Cecilapp/Cecil/pull/2133)
- Apply fixes from StyleCI [`#2135`](https://github.com/Cecilapp/Cecil/pull/2135)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.70.1 to 3.70.2 [`#2134`](https://github.com/Cecilapp/Cecil/pull/2134)
- Apply fixes from StyleCI [`#2132`](https://github.com/Cecilapp/Cecil/pull/2132)
- chore(deps): bump intervention/image from 3.11.1 to 3.11.2 [`#2131`](https://github.com/Cecilapp/Cecil/pull/2131)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.70.0 to 3.70.1 [`#2130`](https://github.com/Cecilapp/Cecil/pull/2130)
- feat: better cache [`5eba412`](https://github.com/Cecilapp/Cecil/commit/5eba412d80549c29d53431c084f62bccc1aff828)
- refactor: save assets in a dedicated step [`9a2fbae`](https://github.com/Cecilapp/Cecil/commit/9a2fbae5d40ff16bf1ff22e303f27029f021d8b8)
- doc: update commands page [`0a5909a`](https://github.com/Cecilapp/Cecil/commit/0a5909ad505b9dffb8556adf3103c0388bec7a17)
- chore: update deps [`e045c81`](https://github.com/Cecilapp/Cecil/commit/e045c817b634db41adfdbe04da3b6f5b81dbd252)
- chore: update deps [`a9fd56a`](https://github.com/Cecilapp/Cecil/commit/a9fd56ab785ae23b16a8dc88d67c3d69311a2865)
- refactor: prepareKey -&gt; sanitizeKey [`d6653d3`](https://github.com/Cecilapp/Cecil/commit/d6653d3b5da3b4c0aaa81e1c5606c67ea99b2e73)
- refactor: rebuild optimize asset [`dd49def`](https://github.com/Cecilapp/Cecil/commit/dd49defb4e6f87f395e87076b12427498a252f93)
- Update 3-Templates.md [`3352c56`](https://github.com/Cecilapp/Cecil/commit/3352c569442eac478903d66a056eb3099e4f8e25)
- doc: clarify menus management [`a1b13c8`](https://github.com/Cecilapp/Cecil/commit/a1b13c84a97e5c9a18ce5c4ed781ee3b83e23699)
- local cache instead of temp dir [`c1ece62`](https://github.com/Cecilapp/Cecil/commit/c1ece62ce9013079c715d07a136ff7e0b2e1727e)
- refactor: cleaning code [`dda6721`](https://github.com/Cecilapp/Cecil/commit/dda672128757f4a872f54e494f256b259caffd70)
- fix remote assets dir [`9d02463`](https://github.com/Cecilapp/Cecil/commit/9d0246386c3fd42e90bb09a7da62f691abd43d75)
- Update CacheClearTemplates.php [`644892e`](https://github.com/Cecilapp/Cecil/commit/644892eed1cfd1b2ddbbcd9d4d905da58b1a1e59)
- refactor: minor changes [`6bc5baf`](https://github.com/Cecilapp/Cecil/commit/6bc5baf850411adc76bb3ba30f807c359c4de3fb)
- refactor: remove asset "source" [`c9a97d8`](https://github.com/Cecilapp/Cecil/commit/c9a97d8dce03bc442cfff83d29ed2dffa82b6c16)
- refactor: better orphelan cache management [`7052a74`](https://github.com/Cecilapp/Cecil/commit/7052a743ff6728003d72c81c7b39d94b533e9416)
- chore: cleaning code and log [`83062de`](https://github.com/Cecilapp/Cecil/commit/83062de7e6f52f079dd65b0df75f8730a7642dc8)
- refactor: move remote assets in files dir [`022c8c9`](https://github.com/Cecilapp/Cecil/commit/022c8c900c802d04357019d395b384034f160216)
- doc: enhance Configuration [`c02d85e`](https://github.com/Cecilapp/Cecil/commit/c02d85e97d243f1d1c5335e64be57cc40ba45923)
- refactor: move cache content in a dedicated file [`9fab097`](https://github.com/Cecilapp/Cecil/commit/9fab0971f135d5a0d5a2cc1fb1fc920dce5bd854)
- Update 3-Templates.md [`8b3e319`](https://github.com/Cecilapp/Cecil/commit/8b3e3195f76395a16b2ffa284890f7cadbecc1b4)
- refactor: cache getContentFilePathname [`7097ac6`](https://github.com/Cecilapp/Cecil/commit/7097ac6dca76d1040c6e378d487f343e7af26071)
- Update TwigRuntimeLoader.php [`c9eef14`](https://github.com/Cecilapp/Cecil/commit/c9eef146c0e1ff5c6d7c9505974a5c5d95a15928)
- Update Cache.php [`17b157a`](https://github.com/Cecilapp/Cecil/commit/17b157a51ad92c4ecddd21aca4ba79bd1bda13d4)
- refactor: mime type -&gt; media type [`cc8ce5c`](https://github.com/Cecilapp/Cecil/commit/cc8ce5c8f5c7b9c337e1679a7d82037706ab9fa4)
- chore: cleaning code comments [`a2a0dae`](https://github.com/Cecilapp/Cecil/commit/a2a0dae6871d1cef525161ed98118b1d2c02f4d9)
- refactor: fingerprint before set cache [`e8e383b`](https://github.com/Cecilapp/Cecil/commit/e8e383bde7edf9d8884fb4549c22929b114948a6)
- Update Asset.php [`6794a59`](https://github.com/Cecilapp/Cecil/commit/6794a5984d69980ef90a7b32505f911ac77bb39b)
- refactor: findFile -&gt; locateFile [`b27941f`](https://github.com/Cecilapp/Cecil/commit/b27941f50d8bf816428e0bb2c3054a397578764e)
- Update metatags.html.twig [`a65c943`](https://github.com/Cecilapp/Cecil/commit/a65c943b3e2a2665f266b43e956fdf3a8c4c2c48)
- Update Asset.php [`080d4eb`](https://github.com/Cecilapp/Cecil/commit/080d4eba3df06ed6695a3566a828b316426b21dc)
- Revert "fix: pages convert step" [`19b7c7c`](https://github.com/Cecilapp/Cecil/commit/19b7c7c4bc9eb7e8816bec7d3691468c65c7570a)
- fix: pages convert step [`6d15201`](https://github.com/Cecilapp/Cecil/commit/6d15201136112f8fa6d1f7780a36d3718da3c642)
- ci: fix scoop.json [`8432f1c`](https://github.com/Cecilapp/Cecil/commit/8432f1c343088f62f59a1605ecdd3598158641d1)
- chore: cleaning code [`b3ff417`](https://github.com/Cecilapp/Cecil/commit/b3ff4179a1833f5f6496496b152d003a78b5e77d)
- Update Cache.php [`a1a36d0`](https://github.com/Cecilapp/Cecil/commit/a1a36d0782ca441f3040556a7cad8e3f21bab722)
- TwigRuntimeLoader -&gt; TwigCacheRuntimeLoader [`19442fa`](https://github.com/Cecilapp/Cecil/commit/19442fa4c2fdc1f3c938758383e0fc23eb0e1649)
- Update Cache.php [`a37f4f4`](https://github.com/Cecilapp/Cecil/commit/a37f4f42fe9f42226b137adf2f761a2f6c82e60e)
- Update Asset.php [`69d570c`](https://github.com/Cecilapp/Cecil/commit/69d570ca2bf144b0f09949b417354870d9cb6794)
- fix: file content cache [`bcd7122`](https://github.com/Cecilapp/Cecil/commit/bcd7122603194ec6142e8fe393b00d4d54be4532)
- Update Cache.php [`c787e17`](https://github.com/Cecilapp/Cecil/commit/c787e172aa832e8b1bb780c53b7a33092d017981)
- Update metatags.html.twig [`26665b4`](https://github.com/Cecilapp/Cecil/commit/26665b4b75b4b865fa6b51a0397b55a39b30f181)
- Update feeds-from-section.html.twig [`34902e2`](https://github.com/Cecilapp/Cecil/commit/34902e2bc619f5661de802f563e5bb02d6e496de)
- Update CacheClearTemplates.php [`90404ad`](https://github.com/Cecilapp/Cecil/commit/90404ad69e56bb84a2563e9d820cffc341864862)
- Update feeds-from-section.html.twig [`949e36b`](https://github.com/Cecilapp/Cecil/commit/949e36b33e0283ab25eff4770d715e4501c4ef4d)
- refactor: sort images resize process [`8676f02`](https://github.com/Cecilapp/Cecil/commit/8676f02535fb7345756b4c7f3440d792798dc2b5)
- Update .gitignore [`4988999`](https://github.com/Cecilapp/Cecil/commit/4988999f58df608b57461815d40b3979de04936e)

#### [8.32.3](https://github.com/Cecilapp/Cecil/compare/8.32.2...8.32.3)

> 26 February 2025

- ci: enhance Scoop manifest [`13e9678`](https://github.com/Cecilapp/Cecil/commit/13e9678cca0e9fd1b04c81add34a4fb59cc69d8b)

#### [8.32.2](https://github.com/Cecilapp/Cecil/compare/8.32.1...8.32.2)

> 26 February 2025

- refactor: better Twig profile [`#2126`](https://github.com/Cecilapp/Cecil/pull/2126)

#### [8.32.1](https://github.com/Cecilapp/Cecil/compare/8.32.0...8.32.1)

> 26 February 2025

- refactor: better debug logs [`6ccce87`](https://github.com/Cecilapp/Cecil/commit/6ccce874a4b1887b769d20f8b5394f904a6fbc83)

#### [8.32.0](https://github.com/Cecilapp/Cecil/compare/8.31.2...8.32.0)

> 26 February 2025

- feat: cmd options to display build steps metrics [`#2125`](https://github.com/Cecilapp/Cecil/pull/2125)

#### [8.31.2](https://github.com/Cecilapp/Cecil/compare/8.31.1...8.31.2)

> 26 February 2025

- perf: enhance assets processing [`#2124`](https://github.com/Cecilapp/Cecil/pull/2124)
- chore: update deps [`e931a54`](https://github.com/Cecilapp/Cecil/commit/e931a545bdfdcf2980b90f228ce71f4db3ebca6e)

#### [8.31.1](https://github.com/Cecilapp/Cecil/compare/8.31.0...8.31.1)

> 26 February 2025

- chore: cleaning code [`7a33d42`](https://github.com/Cecilapp/Cecil/commit/7a33d429dc3189ddd5c9f38f6a636ef37f51e000)
- doc: more details about assets [`18755fe`](https://github.com/Cecilapp/Cecil/commit/18755fecced46a9f80d9386fd9bd4256a1cd751a)
- Update release.yml [`946e4a7`](https://github.com/Cecilapp/Cecil/commit/946e4a7f35c01015aa5b5e23d903d6b71c4970b0)
- chore: cleaning code [`3a0c736`](https://github.com/Cecilapp/Cecil/commit/3a0c736bd2f98e27257f27d965aa758d6feec981)

#### [8.31.0](https://github.com/Cecilapp/Cecil/compare/8.30.2...8.31.0)

> 26 February 2025

- refactor: W3C markup validation (XHTML to HTML) [`#2123`](https://github.com/Cecilapp/Cecil/pull/2123)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.69.1 to 3.70.0 [`#2122`](https://github.com/Cecilapp/Cecil/pull/2122)

#### [8.30.2](https://github.com/Cecilapp/Cecil/compare/8.30.1...8.30.2)

> 26 February 2025

- ci: fix release [`8ebed1a`](https://github.com/Cecilapp/Cecil/commit/8ebed1a0b59bf516339329f7cdf4d35955a0b300)
- fix: minor fix [`a8705d3`](https://github.com/Cecilapp/Cecil/commit/a8705d3529971335685d63845a41096650221450)
- ci:  Verify the `cecil.phar` binary [`403ffaf`](https://github.com/Cecilapp/Cecil/commit/403ffaf9704b7354f85ee2a11ee12b18b46e475f)
- refactor: warning instead of error [`084c2d0`](https://github.com/Cecilapp/Cecil/commit/084c2d0b1496e41d0d9008b24329babfcd227152)

#### [8.30.1](https://github.com/Cecilapp/Cecil/compare/8.30.0...8.30.1)

> 26 February 2025

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.69.0 to 3.69.1 [`#2120`](https://github.com/Cecilapp/Cecil/pull/2120)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.68.5 to 3.69.0 [`#2118`](https://github.com/Cecilapp/Cecil/pull/2118)
- ci: Refactor CI config files [`46509b7`](https://github.com/Cecilapp/Cecil/commit/46509b7e45775574329e5d95dd24a561198720d5)
- ci: update release workflow [`661dade`](https://github.com/Cecilapp/Cecil/commit/661dade804c2f2ffb4f29b1467f5cdc6b266be04)
- chore: update deps [`2c20a6c`](https://github.com/Cecilapp/Cecil/commit/2c20a6c8a1c36d92b98b5ee293609440d5ae4c49)
- chore: update deps [`b09376b`](https://github.com/Cecilapp/Cecil/commit/b09376bf9304a2a620079299c59e8fcf8461c47b)
- ci: update workflow [`a8ea907`](https://github.com/Cecilapp/Cecil/commit/a8ea9078f665405b48c8ba178154d5d28e0c63e3)
- Update release.yml [`bea52af`](https://github.com/Cecilapp/Cecil/commit/bea52af8821458b20a70b5306d4591ea31cb0154)
- Update continuous-integration.yml [`0054b9b`](https://github.com/Cecilapp/Cecil/commit/0054b9ba5bcf05882e4b757177f93ac0bf8ce9d1)
- Update dependabot-auto-merge.yml [`a512e5e`](https://github.com/Cecilapp/Cecil/commit/a512e5ed0fd2cf9c847c749d94008d932e1cbfb1)

#### [8.30.0](https://github.com/Cecilapp/Cecil/compare/8.29.3...8.30.0)

> 17 February 2025

- feat: override sections layout [`259ef11`](https://github.com/Cecilapp/Cecil/commit/259ef110316f4b0b1e11d35ea7d4986936977242)

#### [8.29.3](https://github.com/Cecilapp/Cecil/compare/8.29.2...8.29.3)

> 17 February 2025

- fix: case of data is empty (null) [`0ae7a0a`](https://github.com/Cecilapp/Cecil/commit/0ae7a0af98fea1149e93926bbb3bc12edd88116d)

#### [8.29.2](https://github.com/Cecilapp/Cecil/compare/8.29.1...8.29.2)

> 13 February 2025

- refactor: better log/console messages [`#2117`](https://github.com/Cecilapp/Cecil/pull/2117)
- chore(deps): bump twig/intl-extra from 3.19.0 to 3.20.0 [`#2115`](https://github.com/Cecilapp/Cecil/pull/2115)
- chore(deps): bump twig/twig from 3.19.0 to 3.20.0 [`#2114`](https://github.com/Cecilapp/Cecil/pull/2114)
- chore: update deps [`355231f`](https://github.com/Cecilapp/Cecil/commit/355231fa6d3bb364fa11a8915f7c842202464859)

#### [8.29.1](https://github.com/Cecilapp/Cecil/compare/8.29.0...8.29.1)

> 11 February 2025

- fix: about command version [`184e881`](https://github.com/Cecilapp/Cecil/commit/184e881479f1cf9e82e37282b2078d62ced47e06)

#### [8.29.0](https://github.com/Cecilapp/Cecil/compare/8.28.0...8.29.0)

> 11 February 2025

- refactor: better commands help [`#2113`](https://github.com/Cecilapp/Cecil/pull/2113)
- docs: add fmatsos as a contributor for code [`#2109`](https://github.com/Cecilapp/Cecil/pull/2109)
- docs: add Progi1984 as a contributor for code, and ideas [`#2108`](https://github.com/Cecilapp/Cecil/pull/2108)
- doc: minor fix [`b72485d`](https://github.com/Cecilapp/Cecil/commit/b72485dfe1857acf4ed8e0cc4a9af735de3eec98)
- doc: add translations new command [`b070d01`](https://github.com/Cecilapp/Cecil/commit/b070d01a43a7abbd70373f08a66b5217a16dd1fa)
- doc: fix translation [`afc6b7a`](https://github.com/Cecilapp/Cecil/commit/afc6b7a60376cd502dff6a4ac54f79d1aab68c1f)
- Update README.md [`3dd9da4`](https://github.com/Cecilapp/Cecil/commit/3dd9da473f06be583b8b85c36533ead8778f3183)
- Update README.md [`79bb342`](https://github.com/Cecilapp/Cecil/commit/79bb342df2ea8863d48208929b1d93acf7ff5573)

#### [8.28.0](https://github.com/Cecilapp/Cecil/compare/8.27.0...8.28.0)

> 6 February 2025

- feat: translations extraction command [`#2045`](https://github.com/Cecilapp/Cecil/pull/2045)
- refactor: static files copy [`e65f7af`](https://github.com/Cecilapp/Cecil/commit/e65f7af2e2648db0c47b07f06a2fe41ec432ab47)
- doc: simplification about mounts [`ea5be8e`](https://github.com/Cecilapp/Cecil/commit/ea5be8e64ec30eee76976687010a7fb772dbadd6)
- Update test.yml [`ca994c2`](https://github.com/Cecilapp/Cecil/commit/ca994c26c4e035fadaa8cb46e155a3b7784e93ab)
- ci: test Composer previous version [`3c8b090`](https://github.com/Cecilapp/Cecil/commit/3c8b090ee0561b30500775df4cee0375db4ce91b)
- composer: update deps [`39257c3`](https://github.com/Cecilapp/Cecil/commit/39257c3d9e16e320ce64c1649c30aeed8379d769)
- Update test.yml [`6672c8e`](https://github.com/Cecilapp/Cecil/commit/6672c8ebcd0966b5ba13a159d91cbc429cf6dfa3)
- ci: phpstan ignore env [`de2a5da`](https://github.com/Cecilapp/Cecil/commit/de2a5da2c526f37e007b8c9a6c8deda76792eebc)
- Update test.yml [`1a3d963`](https://github.com/Cecilapp/Cecil/commit/1a3d963c52c31e8ad1ff821fa84526cee03091c6)
- Update test.yml [`7aa48df`](https://github.com/Cecilapp/Cecil/commit/7aa48dfa0adc679aff21859a20b0bc4a58c7742f)
- Update test.yml [`c139773`](https://github.com/Cecilapp/Cecil/commit/c13977399cd67cc16072c0caedac66af98ff0c0d)
- Update test.yml [`7aa05d1`](https://github.com/Cecilapp/Cecil/commit/7aa05d11e00066ab1a614cf836d289aff847224c)

#### [8.27.0](https://github.com/Cecilapp/Cecil/compare/8.26.1...8.27.0)

> 3 February 2025

- Support for mounts points in static configuration [`#2103`](https://github.com/Cecilapp/Cecil/pull/2103)

#### [8.26.1](https://github.com/Cecilapp/Cecil/compare/8.26.0...8.26.1)

> 3 February 2025

- chore(deps): bump intervention/image from 3.11.0 to 3.11.1 [`#2107`](https://github.com/Cecilapp/Cecil/pull/2107)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.68.4 to 3.68.5 [`#2106`](https://github.com/Cecilapp/Cecil/pull/2106)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.68.3 to 3.68.4 [`#2104`](https://github.com/Cecilapp/Cecil/pull/2104)
- chore(deps): bump twig/twig from 3.18.0 to 3.19.0 [`#2102`](https://github.com/Cecilapp/Cecil/pull/2102)
- chore(deps): bump twig/intl-extra from 3.18.0 to 3.19.0 [`#2101`](https://github.com/Cecilapp/Cecil/pull/2101)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.68.2 to 3.68.3 [`#2100`](https://github.com/Cecilapp/Cecil/pull/2100)
- chore(deps): bump dependabot/fetch-metadata from 2.2.0 to 2.3.0 [`#2099`](https://github.com/Cecilapp/Cecil/pull/2099)
- chore: update deps [`3988298`](https://github.com/Cecilapp/Cecil/commit/3988298f56a782097f16ddb72174e54e4ce1526b)
- ci: disable cecil.phar signing temporary [`517ba00`](https://github.com/Cecilapp/Cecil/commit/517ba00a394f35b97d3f7d233cbc7e2463204111)
- fix: do not exclude static copy if debug [`3bca62a`](https://github.com/Cecilapp/Cecil/commit/3bca62aadc59ea9b114ece2269f7019eb2028445)
- chore: update deps [`d57ed21`](https://github.com/Cecilapp/Cecil/commit/d57ed21eb8b0b9aab20b84998fa3826446945ca6)
- doc: tips about static files copy with regexp [`fa9dbe1`](https://github.com/Cecilapp/Cecil/commit/fa9dbe1b9cb94e47716b3fb09f0fcc0a596855f7)
- Update 6-Deploy.md [`b19f8fc`](https://github.com/Cecilapp/Cecil/commit/b19f8fca21a5edb2e99a181d97829d7d7c7d9f95)
- chore: release action comments [`11c66d0`](https://github.com/Cecilapp/Cecil/commit/11c66d0aee44f359ac0d8d9b35243a364598cb81)
- doc: minor fox [`492df3e`](https://github.com/Cecilapp/Cecil/commit/492df3eb6946fb9b75108796a95c8bf5e2ccbd23)
- refactor: minor changes [`f01f8f0`](https://github.com/Cecilapp/Cecil/commit/f01f8f0802a605acace45de74fc570be6dee5b98)
- doc: minor fix [`789b298`](https://github.com/Cecilapp/Cecil/commit/789b2983f2b70317c77f5b8091f35c800ff06906)
- doc: minor fix [`817c444`](https://github.com/Cecilapp/Cecil/commit/817c4446c8a3244a5a8b06bef39420a45ea1cc81)
- doc: minor fix [`1577132`](https://github.com/Cecilapp/Cecil/commit/15771322765eb1cd314d8644cf7eb88cb2b616b0)

#### [8.26.0](https://github.com/Cecilapp/Cecil/compare/8.25.2...8.26.0)

> 27 January 2025

- refactor: upgrade to scssphp v2 [`#2098`](https://github.com/Cecilapp/Cecil/pull/2098)

#### [8.25.2](https://github.com/Cecilapp/Cecil/compare/8.25.1...8.25.2)

> 27 January 2025

- chore(deps-dev): bump squizlabs/php_codesniffer from 3.11.2 to 3.11.3 [`#2097`](https://github.com/Cecilapp/Cecil/pull/2097)
- chore: update deps [`3f0b134`](https://github.com/Cecilapp/Cecil/commit/3f0b134e0b290eb0b1ded7b1b8806c6aee6ca2be)
- refactor: code quality [`89aa267`](https://github.com/Cecilapp/Cecil/commit/89aa26799c5476a03993d05a6388decd0c7b54cf)

#### [8.25.1](https://github.com/Cecilapp/Cecil/compare/8.25.0...8.25.1)

> 27 January 2025

- chore: cleaning code [`5692bc6`](https://github.com/Cecilapp/Cecil/commit/5692bc619f7f61e6144af611e648c176e0fd9fe4)
- Update 3-Templates.md [`630cc5d`](https://github.com/Cecilapp/Cecil/commit/630cc5de4db26b69b6b1d1088f8144cc8d5c623a)
- Update 3-Templates.md [`ca23f69`](https://github.com/Cecilapp/Cecil/commit/ca23f694afd4adaa4a83ad88cd8ad4951c56c132)

#### [8.25.0](https://github.com/Cecilapp/Cecil/compare/8.24.0...8.25.0)

> 22 January 2025

- chore(deps): bump intervention/image from 3.10.2 to 3.11.0 [`#2096`](https://github.com/Cecilapp/Cecil/pull/2096)
- feat: components custom extension [`c58fd00`](https://github.com/Cecilapp/Cecil/commit/c58fd0030e7d7765927cb879e4251c5a90e81d4e)

#### [8.24.0](https://github.com/Cecilapp/Cecil/compare/8.23.1...8.24.0)

> 17 January 2025

- feat: Add support of Twig components extension [`#2094`](https://github.com/Cecilapp/Cecil/pull/2094)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.68.0 to 3.68.1 [`#2095`](https://github.com/Cecilapp/Cecil/pull/2095)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.67.1 to 3.68.0 [`#2093`](https://github.com/Cecilapp/Cecil/pull/2093)

#### [8.23.1](https://github.com/Cecilapp/Cecil/compare/8.23.0...8.23.1)

> 15 January 2025

- refactor: move cache duration set [`1439236`](https://github.com/Cecilapp/Cecil/commit/1439236c37b9347c039157a8243d9c1b69f0dd0e)

#### [8.23.0](https://github.com/Cecilapp/Cecil/compare/8.22.2...8.23.0)

> 15 January 2025

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.66.2 to 3.67.0 [`#2092`](https://github.com/Cecilapp/Cecil/pull/2092)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.66.1 to 3.66.2 [`#2091`](https://github.com/Cecilapp/Cecil/pull/2091)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.66.0 to 3.66.1 [`#2090`](https://github.com/Cecilapp/Cecil/pull/2090)
- refactor: implement cache duration [`3806bbd`](https://github.com/Cecilapp/Cecil/commit/3806bbd4d176e5ad77191eb9d00ba92828bfd308)
- chore: update deps [`3ab10e5`](https://github.com/Cecilapp/Cecil/commit/3ab10e5de1ce228b96ff21b418b002e70e684ad2)
- chore: update deps [`300f874`](https://github.com/Cecilapp/Cecil/commit/300f8749afa41d8695ceb1df3b15fba48827f51a)

#### [8.22.2](https://github.com/Cecilapp/Cecil/compare/8.22.1...8.22.2)

> 5 January 2025

- fix: image placeholder color [`ee5a907`](https://github.com/Cecilapp/Cecil/commit/ee5a90785d3ae05dbfddc67d71e5897745c8589e)

#### [8.22.1](https://github.com/Cecilapp/Cecil/compare/8.22.0...8.22.1)

> 4 January 2025

- chore: update deps [`aa91b8d`](https://github.com/Cecilapp/Cecil/commit/aa91b8d3acf357c4cf47549c402b493079eae443)
- chore: cleaning fixtures [`aa03f39`](https://github.com/Cecilapp/Cecil/commit/aa03f3983b88048bc3aaf072a8747f8684337185)
- chore: update deps [`1be8735`](https://github.com/Cecilapp/Cecil/commit/1be87351ea5b130508159d97166aa5b27eb6c3f9)
- refactor: livereload script [`28215c5`](https://github.com/Cecilapp/Cecil/commit/28215c50d05d9168d9639874580d424b448eb9d8)

#### [8.22.0](https://github.com/Cecilapp/Cecil/compare/8.21.1...8.22.0)

> 31 December 2024

- chore(deps): bump DavidAnson/markdownlint-cli2-action from 18 to 19 [`#2089`](https://github.com/Cecilapp/Cecil/pull/2089)
- chore(deps): bump twig/twig from 3.17.1 to 3.18.0 [`#2088`](https://github.com/Cecilapp/Cecil/pull/2088)
- chore(deps): bump twig/intl-extra from 3.17.0 to 3.18.0 [`#2087`](https://github.com/Cecilapp/Cecil/pull/2087)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.65.0 to 3.66.0 [`#2085`](https://github.com/Cecilapp/Cecil/pull/2085)
- chore: update deps [`832ccf4`](https://github.com/Cecilapp/Cecil/commit/832ccf408c9a852174156b1b72eaeb7ff30b5953)
- chore: update deps [`30e38df`](https://github.com/Cecilapp/Cecil/commit/30e38df6682603abbeef84613126d71cd1146f18)
- doc: update extend [`3057cb7`](https://github.com/Cecilapp/Cecil/commit/3057cb77d78bb3c4157097ee805513a2c297d8bd)
- feat: support SVG favicon [`150d8a0`](https://github.com/Cecilapp/Cecil/commit/150d8a06baa4c3d41162a3f78e7834ca7a9dab64)
- doc: minor change [`e933ab6`](https://github.com/Cecilapp/Cecil/commit/e933ab69e803e9d550c05cacda1d8c301f90c85c)
- Update README.md [`5aeed3d`](https://github.com/Cecilapp/Cecil/commit/5aeed3dacfcd87a271cac7008398285b74405904)

#### [8.21.1](https://github.com/Cecilapp/Cecil/compare/8.21.0...8.21.1)

> 20 December 2024

- fix: background color to video (if offline) [`1120b10`](https://github.com/Cecilapp/Cecil/commit/1120b10409e72823c90491b4c4bb068f8c2d1402)

#### [8.21.0](https://github.com/Cecilapp/Cecil/compare/8.20.5...8.21.0)

> 17 December 2024

- feat: add link rel for favicon.ico [`ec10b6c`](https://github.com/Cecilapp/Cecil/commit/ec10b6c3c393d2030e25a9c9e000aac53c50a637)

#### [8.20.5](https://github.com/Cecilapp/Cecil/compare/8.20.4...8.20.5)

> 17 December 2024

- chore: update deps [`82f72ad`](https://github.com/Cecilapp/Cecil/commit/82f72ad19679d45d78373628f7eeb6a3a1d7fa4b)

#### [8.20.4](https://github.com/Cecilapp/Cecil/compare/8.20.3...8.20.4)

> 15 December 2024

- refactor: set config from env. variable [`#2084`](https://github.com/Cecilapp/Cecil/pull/2084)
- chore(deps): bump twig/twig from 3.17.0 to 3.17.1 [`#2083`](https://github.com/Cecilapp/Cecil/pull/2083)
- chore(deps-dev): bump squizlabs/php_codesniffer from 3.11.1 to 3.11.2 [`#2082`](https://github.com/Cecilapp/Cecil/pull/2082)
- chore(deps): bump twig/twig from 3.16.0 to 3.17.0 [`#2080`](https://github.com/Cecilapp/Cecil/pull/2080)
- chore(deps): bump twig/intl-extra from 3.16.0 to 3.17.0 [`#2079`](https://github.com/Cecilapp/Cecil/pull/2079)
- chore(deps-dev): bump ergebnis/composer-normalize from 2.44.0 to 2.45.0 [`#2078`](https://github.com/Cecilapp/Cecil/pull/2078)

#### [8.20.3](https://github.com/Cecilapp/Cecil/compare/8.20.2...8.20.3)

> 4 December 2024

- refactor: better video support [`#2077`](https://github.com/Cecilapp/Cecil/pull/2077)

#### [8.20.2](https://github.com/Cecilapp/Cecil/compare/8.20.1...8.20.2)

> 3 December 2024

- chore: update deps [`465ad2b`](https://github.com/Cecilapp/Cecil/commit/465ad2b52abca12018e0bcb5cbd4ab44a1749f15)
- refactor: use include function instead of tag [`9079d6c`](https://github.com/Cecilapp/Cecil/commit/9079d6c64b68a9eef284cc18b3229371746a828c)
- refactor: enhances Image class methods [`e78162b`](https://github.com/Cecilapp/Cecil/commit/e78162bcbc94f7733e30384cc54300866451b9f3)
- refactor: fix deprecated Twig code [`7b4ce7f`](https://github.com/Cecilapp/Cecil/commit/7b4ce7f921deb7aef5f4c4753a2c71658293708b)
- refactor: update Twig deprecated messages [`4a91d05`](https://github.com/Cecilapp/Cecil/commit/4a91d058b3d38a0d325f24bf78b28212f26d0500)
- fix: router headers [`870d7b5`](https://github.com/Cecilapp/Cecil/commit/870d7b5a07efc3ac9da1c192f508812f029b284e)

#### [8.20.1](https://github.com/Cecilapp/Cecil/compare/8.20.0...8.20.1)

> 2 December 2024

- doc: update metatags section [`9425bd8`](https://github.com/Cecilapp/Cecil/commit/9425bd8cb860a322a49626330402970f644c8d4d)
- Update 4-Configuration.md [`bb9bd94`](https://github.com/Cecilapp/Cecil/commit/bb9bd943891384b54a18e215a5c71a604af1d512)
- refactor: minor fix [`291ef20`](https://github.com/Cecilapp/Cecil/commit/291ef20b034001ca1c31b85c62925547b5f54245)

#### [8.20.0](https://github.com/Cecilapp/Cecil/compare/8.19.4...8.20.0)

> 2 December 2024

- feat: add `fediverse:creator` meta support [`#2075`](https://github.com/Cecilapp/Cecil/pull/2075)

#### [8.19.4](https://github.com/Cecilapp/Cecil/compare/8.19.3...8.19.4)

> 2 December 2024

- fix: 404 template HP link [`eecb97f`](https://github.com/Cecilapp/Cecil/commit/eecb97f05f69d515895661d50b2f25080a90a386)

#### [8.19.3](https://github.com/Cecilapp/Cecil/compare/8.19.2...8.19.3)

> 1 December 2024

- docs: add maxalmonte14 as a contributor for doc [`#2073`](https://github.com/Cecilapp/Cecil/pull/2073)
- doc: update references to now missing command util:extract [`#2072`](https://github.com/Cecilapp/Cecil/pull/2072)
- chore(deps): bump twig/twig from 3.15.0 to 3.16.0 [`#2071`](https://github.com/Cecilapp/Cecil/pull/2071)
- chore(deps): bump twig/intl-extra from 3.15.0 to 3.16.0 [`#2070`](https://github.com/Cecilapp/Cecil/pull/2070)
- fix: import themes config [`#2069`](https://github.com/Cecilapp/Cecil/pull/2069)
- refactor: enhances 404 [`298b276`](https://github.com/Cecilapp/Cecil/commit/298b2763f6fb20baa7e73410cc22486d9147dda8)
- refactor: cleaning code [`3557d5f`](https://github.com/Cecilapp/Cecil/commit/3557d5ff712a1712dccee5889e065e4053762db7)
- doc: fix commands page [`25c547e`](https://github.com/Cecilapp/Cecil/commit/25c547e6f34868b1695863089f283107ce14637c)

#### [8.19.2](https://github.com/Cecilapp/Cecil/compare/8.19.1...8.19.2)

> 30 November 2024

- refactor: minor change [`ff00d79`](https://github.com/Cecilapp/Cecil/commit/ff00d7998a0d54454cd11f476e092a2c22fd323f)
- fix: show-pages build option [`3469297`](https://github.com/Cecilapp/Cecil/commit/3469297de6fc95fea49b5d35458fbc42adec0974)

#### [8.19.1](https://github.com/Cecilapp/Cecil/compare/8.19.0...8.19.1)

> 27 November 2024

- fix: import themes config [`#2069`](https://github.com/Cecilapp/Cecil/pull/2069)
- refactor: "Plateform" to "Platform" [`33ff991`](https://github.com/Cecilapp/Cecil/commit/33ff9916833997f89900708f9f5c1d2fa40f1495)
- refactor: cleaning code [`3557d5f`](https://github.com/Cecilapp/Cecil/commit/3557d5ff712a1712dccee5889e065e4053762db7)

#### [8.19.0](https://github.com/Cecilapp/Cecil/compare/8.18.2...8.19.0)

> 26 November 2024

- refactor: rebuild configuration [`#2068`](https://github.com/Cecilapp/Cecil/pull/2068)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.64.0 to 3.65.0 [`#2066`](https://github.com/Cecilapp/Cecil/pull/2066)
- chore: update deps [`90e0a08`](https://github.com/Cecilapp/Cecil/commit/90e0a0806e5c80117e964a76ab7f31b57f7b7826)

#### [8.18.2](https://github.com/Cecilapp/Cecil/compare/8.18.1...8.18.2)

> 20 November 2024

- doc: update custom headers [`7adf841`](https://github.com/Cecilapp/Cecil/commit/7adf84107de813ef06ab5c6157537b2f053ce182)
- chore: update deps [`41b47b1`](https://github.com/Cecilapp/Cecil/commit/41b47b1919698a7a0dfa071ca7d0eb9ae5eca0f1)
- refactor: minor change [`205d72e`](https://github.com/Cecilapp/Cecil/commit/205d72e57f96cd2a6def73f60f6027d11e5df56c)

#### [8.18.1](https://github.com/Cecilapp/Cecil/compare/8.18.0...8.18.1)

> 20 November 2024

- fix: custom headers handling by local server [`d492822`](https://github.com/Cecilapp/Cecil/commit/d4928224625cf0c0d73041c9f97e973abf12bee3)

#### [8.18.0](https://github.com/Cecilapp/Cecil/compare/8.17.5...8.18.0)

> 19 November 2024

- feat: custom headers [`#2062`](https://github.com/Cecilapp/Cecil/pull/2062)
- chore(deps): bump twig/intl-extra from 3.13.0 to 3.15.0 [`#2065`](https://github.com/Cecilapp/Cecil/pull/2065)
- chore(deps): bump twig/twig from 3.14.2 to 3.15.0 [`#2064`](https://github.com/Cecilapp/Cecil/pull/2064)
- chore(deps-dev): bump squizlabs/php_codesniffer from 3.11.0 to 3.11.1 [`#2063`](https://github.com/Cecilapp/Cecil/pull/2063)
- chore(deps): bump DavidAnson/markdownlint-cli2-action from 17 to 18 [`#2061`](https://github.com/Cecilapp/Cecil/pull/2061)
- chore(deps-dev): bump squizlabs/php_codesniffer from 3.10.3 to 3.11.0 [`#2060`](https://github.com/Cecilapp/Cecil/pull/2060)
- chore(deps): bump twig/twig from 3.14.1 to 3.14.2 [`#2059`](https://github.com/Cecilapp/Cecil/pull/2059)
- chore(deps-dev): bump phpstan/phpstan from 1.12.7 to 1.12.8 [`#2058`](https://github.com/Cecilapp/Cecil/pull/2058)
- chore(deps): bump twig/twig from 3.14.0 to 3.14.1 [`#2057`](https://github.com/Cecilapp/Cecil/pull/2057)
- chore(deps): bump spatie/image-optimizer from 1.7.5 to 1.8.0 [`#2056`](https://github.com/Cecilapp/Cecil/pull/2056)
- chore: update deps [`ac65976`](https://github.com/Cecilapp/Cecil/commit/ac65976ed2cb718122043c0b4ef659c432de0de7)
- chore: update deps [`18c6a9a`](https://github.com/Cecilapp/Cecil/commit/18c6a9a7170fa6f4219a372eb654fef3483f1aa8)
- docs: fix Deploy titles [`173b4a3`](https://github.com/Cecilapp/Cecil/commit/173b4a3d2ee8d6e787180f83010a757f62e45346)
- docs: minor updates [`5f0c833`](https://github.com/Cecilapp/Cecil/commit/5f0c833cf97af12c488f86245032800ceeec8ed7)
- docs: update Quick Start [`7ea1174`](https://github.com/Cecilapp/Cecil/commit/7ea11741b38ea2ad1833e1ff9dd801bba54414dd)
- docs: better description of files organization [`3ccd10f`](https://github.com/Cecilapp/Cecil/commit/3ccd10fc42a45a06563862a136b433c391ff3619)
- docs: update Quick Start [`ade7bc8`](https://github.com/Cecilapp/Cecil/commit/ade7bc82c934882232b07e559a1321052508e3f3)
- fix: build script for Vercel [`d68093b`](https://github.com/Cecilapp/Cecil/commit/d68093bd705eccf952bb30456c644b7202739d5c)
- chore: update supported versions [`341d0f2`](https://github.com/Cecilapp/Cecil/commit/341d0f2145d6b95d27351000d8fcffd806ef743c)
- docs: clarify main menu creation [`17cc555`](https://github.com/Cecilapp/Cecil/commit/17cc55578d61893c21768eaf825385d1b0944d60)
- docs: update Quick Start [`128f5bf`](https://github.com/Cecilapp/Cecil/commit/128f5bf148f6a04081e18de49c158eb9036ee440)
- docs: update Quick Start [`42cdbad`](https://github.com/Cecilapp/Cecil/commit/42cdbadb27b6922d0d7f04d34d1ef3756ec3ed21)
- Update cecil.yml [`88a6f05`](https://github.com/Cecilapp/Cecil/commit/88a6f059fe6cd0bb60bdb7934079e7a685af1391)
- docs: minor fix [`ad80d5d`](https://github.com/Cecilapp/Cecil/commit/ad80d5da092937125e2e579e292bd048fe436ec8)
- docs: update Quick Start [`bf23d20`](https://github.com/Cecilapp/Cecil/commit/bf23d203eec2f44168053d3a3ace37a939aa66dc)
- docs: fix Quick Start new:page example [`2dccc82`](https://github.com/Cecilapp/Cecil/commit/2dccc82be85c91750f3e1c62aa606f0a44d56113)
- chore: Update Formulae flow [`935704c`](https://github.com/Cecilapp/Cecil/commit/935704c703cd158da4f860ac95ed66506d0a21e5)
- docs: minor fix [`93a82fa`](https://github.com/Cecilapp/Cecil/commit/93a82fa19534df12d41d73eaa2748e2b617a3e8f)
- chore: fix composer description [`32cf842`](https://github.com/Cecilapp/Cecil/commit/32cf8426a467c92ab172fcd344020b6f72f85d14)
- Update cecil-build.sh [`b0aff9d`](https://github.com/Cecilapp/Cecil/commit/b0aff9de5b6e508ca8f3d11f39d0b0f7c60eaf2b)
- Update cecil-build.sh [`5308818`](https://github.com/Cecilapp/Cecil/commit/5308818c27cbbc775a2fe994e37d1154790bb4d6)

#### [8.17.5](https://github.com/Cecilapp/Cecil/compare/8.17.4...8.17.5)

> 31 October 2024

- docs: Update Quick Start [`509825c`](https://github.com/Cecilapp/Cecil/commit/509825c118baae3780695c3f9fe036f7c1e1de7a)
- docs: enhances Quick Start [`a7f057a`](https://github.com/Cecilapp/Cecil/commit/a7f057a65e5199abc001e9187eeac4b5c36330e6)
- fix: new:site command minor fix [`c9df497`](https://github.com/Cecilapp/Cecil/commit/c9df497abf834d84e6242f8688620066f7ecc142)
- Update 1-Quick Start.md [`b728e9b`](https://github.com/Cecilapp/Cecil/commit/b728e9b70f19a64ea6dba5348fd0a6caa6575e61)
- Update 1-Quick Start.md [`f10346c`](https://github.com/Cecilapp/Cecil/commit/f10346ca563b63a872140114815bff9f938f377a)
- chore: cleaning code [`e5bd04e`](https://github.com/Cecilapp/Cecil/commit/e5bd04e5649d9de3b2599c1cb6d4db67e9e137bb)
- docs: update screenshots [`bede6bb`](https://github.com/Cecilapp/Cecil/commit/bede6bb207ea47e882c982244062730117ff60e0)

#### [8.17.4](https://github.com/Cecilapp/Cecil/compare/8.17.3...8.17.4)

> 31 October 2024

- chore(deps): bump intervention/image from 3.9.0 to 3.9.1 [`#2055`](https://github.com/Cecilapp/Cecil/pull/2055)
- chore(deps): bump intervention/image from 3.8.0 to 3.9.0 [`#2054`](https://github.com/Cecilapp/Cecil/pull/2054)
- chore(deps-dev): bump phpstan/phpstan from 1.12.6 to 1.12.7 [`#2053`](https://github.com/Cecilapp/Cecil/pull/2053)
- chore(deps-dev): bump phpstan/phpstan from 1.12.5 to 1.12.6 [`#2051`](https://github.com/Cecilapp/Cecil/pull/2051)
- chore(deps-dev): bump ergebnis/composer-normalize from 2.43.0 to 2.44.0 [`#2050`](https://github.com/Cecilapp/Cecil/pull/2050)
- chore(deps): bump jaywcjlove/changelog-generator from 2.2.1 to 2.2.2 [`#2049`](https://github.com/Cecilapp/Cecil/pull/2049)
- chore(deps-dev): bump phpstan/phpstan from 1.12.4 to 1.12.5 [`#2048`](https://github.com/Cecilapp/Cecil/pull/2048)
- chore(deps-dev): bump phpstan/phpstan from 1.12.3 to 1.12.4 [`#2047`](https://github.com/Cecilapp/Cecil/pull/2047)
- chore(deps-dev): bump squizlabs/php_codesniffer from 3.10.2 to 3.10.3 [`#2046`](https://github.com/Cecilapp/Cecil/pull/2046)
- chore: update deps [`0ef4909`](https://github.com/Cecilapp/Cecil/commit/0ef4909bd5ecc0f733dae968a587c4e652633f8d)
- chore: update deps [`b7be542`](https://github.com/Cecilapp/Cecil/commit/b7be54257fb5446fe12a13170eefcc86a0900fbb)
- fix new site command [`ba2e297`](https://github.com/Cecilapp/Cecil/commit/ba2e2971b2e836587e1b9f3486c993a454777b0b)

#### [8.17.3](https://github.com/Cecilapp/Cecil/compare/8.17.2...8.17.3)

> 17 September 2024

- Update Application.php [`d66f176`](https://github.com/Cecilapp/Cecil/commit/d66f1767f6ecdb45778a0c2920de5f0cfd8aab5f)
- Update deploy-dist.sh [`ab6b10c`](https://github.com/Cecilapp/Cecil/commit/ab6b10cf0c3c92a377d54971c49197bc2c33e279)

#### [8.17.2](https://github.com/Cecilapp/Cecil/compare/8.17.1...8.17.2)

> 14 September 2024

- chore(deps): bump DavidAnson/markdownlint-cli2-action from 16 to 17 [`#2043`](https://github.com/Cecilapp/Cecil/pull/2043)
- chore(deps): bump cocur/slugify from 4.5.1 to 4.6.0 [`#2044`](https://github.com/Cecilapp/Cecil/pull/2044)
- chore(deps): bump symfony/polyfill-intl-icu from 1.30.0 to 1.31.0 [`#2042`](https://github.com/Cecilapp/Cecil/pull/2042)
- chore(deps): bump twig/twig from 3.13.0 to 3.14.0 [`#2041`](https://github.com/Cecilapp/Cecil/pull/2041)
- chore(deps): bump twig/twig from 3.12.0 to 3.13.0 [`#2040`](https://github.com/Cecilapp/Cecil/pull/2040)
- chore(deps): bump twig/intl-extra from 3.12.0 to 3.13.0 [`#2039`](https://github.com/Cecilapp/Cecil/pull/2039)
- chore(deps-dev): bump phpstan/phpstan from 1.12.2 to 1.12.3 [`#2038`](https://github.com/Cecilapp/Cecil/pull/2038)
- chore(deps-dev): bump phpstan/phpstan from 1.12.1 to 1.12.2 [`#2037`](https://github.com/Cecilapp/Cecil/pull/2037)
- chore(deps-dev): bump phpstan/phpstan from 1.12.0 to 1.12.1 [`#2036`](https://github.com/Cecilapp/Cecil/pull/2036)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.63.2 to 3.64.0 [`#2035`](https://github.com/Cecilapp/Cecil/pull/2035)
- chore(deps): bump twig/intl-extra from 3.11.0 to 3.12.0 [`#2033`](https://github.com/Cecilapp/Cecil/pull/2033)
- chore(deps): bump twig/twig from 3.11.0 to 3.12.0 [`#2032`](https://github.com/Cecilapp/Cecil/pull/2032)
- chore: update deps [`f1ffa3d`](https://github.com/Cecilapp/Cecil/commit/f1ffa3d5ce470ce416c4aa5011fc3b37ee9e5b4d)
- docs: update config &gt; optimize [`11aec68`](https://github.com/Cecilapp/Cecil/commit/11aec68a3ac19b29698beb2cdfd3f2747826f9ea)
- docs: adds explanation about optimize [`4c8fa8e`](https://github.com/Cecilapp/Cecil/commit/4c8fa8ec29daf05c88381e89fa151ac0a129faa0)
- Update deploy-dist.sh [`ca155ff`](https://github.com/Cecilapp/Cecil/commit/ca155ff0aebbcb5078f30e723892e6fe48a6e5b6)

#### [8.17.1](https://github.com/Cecilapp/Cecil/compare/8.17.0...8.17.1)

> 28 August 2024

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.63.1 to 3.63.2 [`#2031`](https://github.com/Cecilapp/Cecil/pull/2031)
- tests: dedicated config file for PHP CS Fixer [`66dd0ec`](https://github.com/Cecilapp/Cecil/commit/66dd0ecae3a37e2a6765fd0f5b16e7cd4263744d)
- refactor: enhances code [`622b92f`](https://github.com/Cecilapp/Cecil/commit/622b92f4b322a518d0190afca59466c4915cd4d1)
- chore: update deps [`82e045b`](https://github.com/Cecilapp/Cecil/commit/82e045b4741db122dc05dd68db5498ffc7e64774)
- fix: HtmlMin works again with PHP 8.3+ [`22cd649`](https://github.com/Cecilapp/Cecil/commit/22cd649c959677284beb4925fdb76573cb2a11e4)
- ci: fix PHP MD script [`53fb719`](https://github.com/Cecilapp/Cecil/commit/53fb719ca937758bda97a348ab8873ae52e58c9b)

#### [8.17.0](https://github.com/Cecilapp/Cecil/compare/8.16.0...8.17.0)

> 27 August 2024

- refactor: better PHP 8.4 compatibility [`#2030`](https://github.com/Cecilapp/Cecil/pull/2030)
- chore(deps): bump psr/log from 3.0.0 to 3.0.1 [`#2029`](https://github.com/Cecilapp/Cecil/pull/2029)
- chore(deps-dev): bump phpstan/phpstan from 1.11.10 to 1.11.11 [`#2028`](https://github.com/Cecilapp/Cecil/pull/2028)
- chore: update deps [`c2fc037`](https://github.com/Cecilapp/Cecil/commit/c2fc03791ed7ab4781f23a2e67dd2ecb5cf5c8c4)
- chore: update deps [`7efd7e8`](https://github.com/Cecilapp/Cecil/commit/7efd7e854c6435003ae6955513b22e1f796b4e19)
- chore: update deps [`7a298f8`](https://github.com/Cecilapp/Cecil/commit/7a298f8f9b9be4c7e8bf171a3929b0c4b6847a5d)
- refactor: add comments in default config file [`a0a3d90`](https://github.com/Cecilapp/Cecil/commit/a0a3d907723eba79751b068a23906c6a091025c3)
- refactor: add robots default config [`aacafa7`](https://github.com/Cecilapp/Cecil/commit/aacafa744860329c517ad10343c6e3ce57d525ff)
- ci: minor changes [`bf78865`](https://github.com/Cecilapp/Cecil/commit/bf78865f9650058bdbdfc05e94766c299d3a0aed)

#### [8.16.0](https://github.com/Cecilapp/Cecil/compare/8.15.1...8.16.0)

> 19 August 2024

- perf: compiler optim with sprintf + PHP 8.4 [`a9936f9`](https://github.com/Cecilapp/Cecil/commit/a9936f95358fa89e5a246c923bf1d4ffe160ef3d)
- ci: tests workflow enhancement [`bc3a48f`](https://github.com/Cecilapp/Cecil/commit/bc3a48fb03ace96e38f4d7e9bc92a83330b52451)
- refactor: better errors handler [`605144a`](https://github.com/Cecilapp/Cecil/commit/605144a6210c06565f63aa297d7053d0886408e6)
- ci: Install optimizers [`138d462`](https://github.com/Cecilapp/Cecil/commit/138d462bdf991079b5dbe3376b97583783060b2b)
- ci: better CI jobs name [`9fce488`](https://github.com/Cecilapp/Cecil/commit/9fce488e436599c370186b97b7d955afeda9de70)
- ci: fix CI config [`1e3cec3`](https://github.com/Cecilapp/Cecil/commit/1e3cec38ee5a114251aa9c21cd550e91b8c853cf)
- feat: add support of PHP 8.4 [`4505875`](https://github.com/Cecilapp/Cecil/commit/450587543612161308cba6530cdddc312c28511c)
- Update test.yml [`290aab1`](https://github.com/Cecilapp/Cecil/commit/290aab1ab0fa472b612653abf215c767bc655d4d)
- test: include PHP 8.4 as experimental [`83c40da`](https://github.com/Cecilapp/Cecil/commit/83c40da7dfca0726efe7247b6bb37b8654062354)
- Revert "feat: add support of PHP 8.4" [`9f76b23`](https://github.com/Cecilapp/Cecil/commit/9f76b2311f92e005c13eb6a2fc6feb34912c5c7d)
- feat: add support of PHP 8.4 [`3026214`](https://github.com/Cecilapp/Cecil/commit/30262145710890aca862cb2580a2e00ee58d9bfa)
- Update test.yml [`a3cdb2e`](https://github.com/Cecilapp/Cecil/commit/a3cdb2eb693269fd927c2d938e4aea9d8500b54a)
- Update test.yml [`87fc662`](https://github.com/Cecilapp/Cecil/commit/87fc6623fdf59a11c741728b3a9263ff232d1927)
- ci: fix GH config file [`7c18783`](https://github.com/Cecilapp/Cecil/commit/7c18783dabcc539140fa50749ff38edb8b6bee02)
- Update test.yml [`16b0469`](https://github.com/Cecilapp/Cecil/commit/16b0469d8d3263104843f93747a918b45f978eb7)

#### [8.15.1](https://github.com/Cecilapp/Cecil/compare/8.15.0...8.15.1)

> 19 August 2024

- chore(deps): bump twig/intl-extra from 3.10.0 to 3.11.0 [`#2027`](https://github.com/Cecilapp/Cecil/pull/2027)
- chore(deps): bump twig/twig from 3.10.3 to 3.11.0 [`#2026`](https://github.com/Cecilapp/Cecil/pull/2026)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.61.1 to 3.62.0 [`#2025`](https://github.com/Cecilapp/Cecil/pull/2025)
- chore(deps-dev): bump phpstan/phpstan from 1.11.9 to 1.11.10 [`#2024`](https://github.com/Cecilapp/Cecil/pull/2024)
- chore(deps): bump jaywcjlove/changelog-generator from 2.1.0 to 2.2.1 [`#2023`](https://github.com/Cecilapp/Cecil/pull/2023)
- chore(deps-dev): bump phpstan/phpstan from 1.11.8 to 1.11.9 [`#2022`](https://github.com/Cecilapp/Cecil/pull/2022)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.61.0 to 3.61.1 [`#2021`](https://github.com/Cecilapp/Cecil/pull/2021)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.60.0 to 3.61.0 [`#2019`](https://github.com/Cecilapp/Cecil/pull/2019)
- Update 4-Configuration.md [`1bb1dd2`](https://github.com/Cecilapp/Cecil/commit/1bb1dd2d02b42712c99ea91aa73dea825efccd5e)
- chore: update deps [`39086d6`](https://github.com/Cecilapp/Cecil/commit/39086d6d6321217af9b96d3c8d052afc0cb037cb)
- Update 2-Content.md [`e35a01a`](https://github.com/Cecilapp/Cecil/commit/e35a01a92788c0f73d040745e8617090342e040b)

#### [8.15.0](https://github.com/Cecilapp/Cecil/compare/8.14.0...8.15.0)

> 25 July 2024

- feat: multiple image formats support (webp, avif) [`#2017`](https://github.com/Cecilapp/Cecil/pull/2017)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.59.3 to 3.60.0 [`#2018`](https://github.com/Cecilapp/Cecil/pull/2018)
- chore(deps-dev): bump phpstan/phpstan from 1.11.7 to 1.11.8 [`#2016`](https://github.com/Cecilapp/Cecil/pull/2016)
- chore(deps-dev): bump squizlabs/php_codesniffer from 3.10.1 to 3.10.2 [`#2015`](https://github.com/Cecilapp/Cecil/pull/2015)
- perf: add AVIF optimizer [`#2014`](https://github.com/Cecilapp/Cecil/pull/2014)

#### [8.14.0](https://github.com/Cecilapp/Cecil/compare/8.13.2...8.14.0)

> 19 July 2024

- refactor: migration to Intervention/Image v3 [`#2013`](https://github.com/Cecilapp/Cecil/pull/2013)
- Update README.md [`d168a74`](https://github.com/Cecilapp/Cecil/commit/d168a7498ee8349c50393ddeb67dc643644a57b9)
- ci: update CI deps [`1946200`](https://github.com/Cecilapp/Cecil/commit/1946200fff1b418ec35d9b8fc78405b0b5c108e6)
- Update README.md [`2cac334`](https://github.com/Cecilapp/Cecil/commit/2cac334d4a4c97bae34487df242f71bd8ab36b00)

#### [8.13.2](https://github.com/Cecilapp/Cecil/compare/8.13.1...8.13.2)

> 16 July 2024

- ci: fix release workflow [`bad3c55`](https://github.com/Cecilapp/Cecil/commit/bad3c55b05e1299d84b0f83b2bebc6ea2aa20f1c)

#### [8.13.1](https://github.com/Cecilapp/Cecil/compare/8.13.0...8.13.1)

> 15 July 2024

- chore(deps): bump dflydev/dot-access-data from 3.0.2 to 3.0.3 [`#2012`](https://github.com/Cecilapp/Cecil/pull/2012)
- chore(deps-dev): bump phpstan/phpstan from 1.11.6 to 1.11.7 [`#2011`](https://github.com/Cecilapp/Cecil/pull/2011)
- chore: update deps [`8b0d64c`](https://github.com/Cecilapp/Cecil/commit/8b0d64cd0d020599076e02f5de3ca0485c29d1f2)
- chore: update deps [`91f3509`](https://github.com/Cecilapp/Cecil/commit/91f35092588a1615dd093724819b87030e53f028)

#### [8.13.0](https://github.com/Cecilapp/Cecil/compare/8.12.9...8.13.0)

> 3 July 2024

- refactor: asset image functions [`#2001`](https://github.com/Cecilapp/Cecil/pull/2001)

#### [8.12.9](https://github.com/Cecilapp/Cecil/compare/8.12.8...8.12.9)

> 3 July 2024

- fix: parsedown toc [`#2009`](https://github.com/Cecilapp/Cecil/pull/2009)
- chore(deps-dev): bump phpstan/phpstan from 1.11.5 to 1.11.6 [`#2008`](https://github.com/Cecilapp/Cecil/pull/2008)
- chore(deps): bump symfony/validator from 6.4.8 to 6.4.9 [`#2007`](https://github.com/Cecilapp/Cecil/pull/2007)
- chore(deps): bump symfony/serializer from 6.4.8 to 6.4.9 [`#2006`](https://github.com/Cecilapp/Cecil/pull/2006)
- chore(deps): bump symfony/console from 6.4.8 to 6.4.9 [`#2005`](https://github.com/Cecilapp/Cecil/pull/2005)
- chore(deps): bump symfony/var-dumper from 6.4.8 to 6.4.9 [`#2003`](https://github.com/Cecilapp/Cecil/pull/2003)
- chore(deps): bump benjaminhoegh/parsedown-toc from 1.4.3 to 1.5.3 [`#2002`](https://github.com/Cecilapp/Cecil/pull/2002)
- chore: update deps [`2aef209`](https://github.com/Cecilapp/Cecil/commit/2aef2094d811ec1949dc7fd5e79a26b270252d87)
- chore: update Parsedown ToC to 1.5 [`e71a022`](https://github.com/Cecilapp/Cecil/commit/e71a022ae04b96a081560e722f21e3075eb367d5)

#### [8.12.8](https://github.com/Cecilapp/Cecil/compare/8.12.7...8.12.8)

> 25 June 2024

- chore(deps): bump benjaminhoegh/parsedown-toc from 1.4.3 to 1.5.3 [`#1999`](https://github.com/Cecilapp/Cecil/pull/1999)
- chore(deps): bump benjaminhoegh/parsedown-toc from 1.4.3 to 1.5.3 [`#1997`](https://github.com/Cecilapp/Cecil/pull/1997)
- chore(deps): bump benjaminhoegh/parsedown-toc from 1.4.3 to 1.5.3 [`#1996`](https://github.com/Cecilapp/Cecil/pull/1996)
- chore(deps-dev): bump phpstan/phpstan from 1.11.4 to 1.11.5 [`#1995`](https://github.com/Cecilapp/Cecil/pull/1995)
- chore(deps-dev): bump ergebnis/composer-normalize from 2.42.0 to 2.43.0 [`#1993`](https://github.com/Cecilapp/Cecil/pull/1993)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.58.1 to 3.59.3 [`#1992`](https://github.com/Cecilapp/Cecil/pull/1992)
- chore(deps-dev): bump phpstan/phpstan from 1.11.3 to 1.11.4 [`#1991`](https://github.com/Cecilapp/Cecil/pull/1991)
- chore(deps): bump symfony/yaml from 6.4.7 to 6.4.8 [`#1989`](https://github.com/Cecilapp/Cecil/pull/1989)
- chore(deps): bump symfony/serializer from 6.4.7 to 6.4.8 [`#1988`](https://github.com/Cecilapp/Cecil/pull/1988)
- chore(deps): bump symfony/property-access from 6.4.7 to 6.4.8 [`#1987`](https://github.com/Cecilapp/Cecil/pull/1987)
- chore(deps): bump symfony/translation from 6.4.7 to 6.4.8 [`#1986`](https://github.com/Cecilapp/Cecil/pull/1986)
- chore(deps): bump symfony/finder from 6.4.7 to 6.4.8 [`#1985`](https://github.com/Cecilapp/Cecil/pull/1985)
- chore(deps): bump symfony/var-dumper from 6.4.7 to 6.4.8 [`#1984`](https://github.com/Cecilapp/Cecil/pull/1984)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.58.0 to 3.58.1 [`#1983`](https://github.com/Cecilapp/Cecil/pull/1983)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.57.2 to 3.58.0 [`#1982`](https://github.com/Cecilapp/Cecil/pull/1982)
- chore(deps): bump voku/html-min from 4.5.0 to 4.5.1 [`#1981`](https://github.com/Cecilapp/Cecil/pull/1981)
- chore(deps-dev): bump phpstan/phpstan from 1.11.1 to 1.11.2 [`#1980`](https://github.com/Cecilapp/Cecil/pull/1980)
- chore(deps-dev): bump squizlabs/php_codesniffer from 3.10.0 to 3.10.1 [`#1979`](https://github.com/Cecilapp/Cecil/pull/1979)
- chore: update deps [`bfab927`](https://github.com/Cecilapp/Cecil/commit/bfab9271e81ee68dd0f4e92e3a7d3e3d38ce6259)
- ci: fix parsedown toc dep [`c34ddf7`](https://github.com/Cecilapp/Cecil/commit/c34ddf7a2ac9c0688907d734101cccdbbeb68b3b)
- chore: update deps [`3c1072f`](https://github.com/Cecilapp/Cecil/commit/3c1072feb6a7f4a337c3d8ffeadf03dc9226c279)
- ci: update release workflow [`f1ff3f3`](https://github.com/Cecilapp/Cecil/commit/f1ff3f33000435a897727df4a53298ec45817fab)
- chore: fix deps [`89c4966`](https://github.com/Cecilapp/Cecil/commit/89c49663253f0622ede9fd23eba96b0a4a5949ae)
- Create tag.yml [`cf17a3c`](https://github.com/Cecilapp/Cecil/commit/cf17a3c49c5fe143d1743fd6ce1f1abeb70b2a8a)
- chore: update deps [`9f7ee14`](https://github.com/Cecilapp/Cecil/commit/9f7ee141e3f777dfd09bfa6c49e14b11cc015cd0)
- ci: fix tag release [`6348fdc`](https://github.com/Cecilapp/Cecil/commit/6348fdcc675cd327225e617dc72d778bf6c2501a)
- fix: checks if exif extension is not available [`3edbbc5`](https://github.com/Cecilapp/Cecil/commit/3edbbc5624bf0d35d73ae3a39ab27d42e2b8f572)

#### [8.12.7](https://github.com/Cecilapp/Cecil/compare/8.12.6...8.12.7)

> 23 May 2024

- fix: checks if exist is not available [`8987596`](https://github.com/Cecilapp/Cecil/commit/89875967ffb632f48998be5914fa59dc04e80dd8)

#### [8.12.6](https://github.com/Cecilapp/Cecil/compare/8.12.5...8.12.6)

> 21 May 2024

- chore(deps-dev): bump squizlabs/php_codesniffer from 3.9.2 to 3.10.0 [`#1978`](https://github.com/Cecilapp/Cecil/pull/1978)
- chore(deps): bump twig/twig from 3.10.2 to 3.10.3 [`#1977`](https://github.com/Cecilapp/Cecil/pull/1977)
- chore(deps): bump spatie/image-optimizer from 1.7.4 to 1.7.5 [`#1975`](https://github.com/Cecilapp/Cecil/pull/1975)
- chore: update deps [`326aa2f`](https://github.com/Cecilapp/Cecil/commit/326aa2f7bb0362da26feb8f774f98b1379f98fb4)
- fix: custom 404 error page with multiple languages [`7eb0547`](https://github.com/Cecilapp/Cecil/commit/7eb0547f6eae5633e4335b6cb55768ac5840d3f9)
- refactor: update comments in router.php [`dc8eeae`](https://github.com/Cecilapp/Cecil/commit/dc8eeaec4646af4f361e6fa543518d4ffae9d522)

#### [8.12.5](https://github.com/Cecilapp/Cecil/compare/8.12.4...8.12.5)

> 15 May 2024

- ci: fix deploy script [`eef807b`](https://github.com/Cecilapp/Cecil/commit/eef807b82ec1a8451edb540b354f518e573bc6c0)

#### [8.12.4](https://github.com/Cecilapp/Cecil/compare/8.12.3...8.12.4)

> 15 May 2024

- ci: fix variables [`2845541`](https://github.com/Cecilapp/Cecil/commit/284554121a945a5b8e66595743c675309a6f568c)

#### [8.12.3](https://github.com/Cecilapp/Cecil/compare/8.12.2...8.12.3)

> 15 May 2024

- ci: create Scoop manifest file [`3233db2`](https://github.com/Cecilapp/Cecil/commit/3233db20f1670a37b870af8591d6a7f8762fd4a0)
- chore: cleaning deploy script [`e3e7662`](https://github.com/Cecilapp/Cecil/commit/e3e7662fcac22a5f43149b1bf41aa8709fee85f9)

#### [8.12.2](https://github.com/Cecilapp/Cecil/compare/8.12.1...8.12.2)

> 15 May 2024

- chore: update deps [`6caa97e`](https://github.com/Cecilapp/Cecil/commit/6caa97eb0fc1f54bed2aefee03a7c25f1cc4cc0d)
- refactor: add image width to webp asset cache key [`e0dd13c`](https://github.com/Cecilapp/Cecil/commit/e0dd13ccc5b2f5bef888567b9fd6cc0720ee760d)

#### [8.12.1](https://github.com/Cecilapp/Cecil/compare/8.12.0...8.12.1)

> 14 May 2024

- fix: static files exif read [`62d0f17`](https://github.com/Cecilapp/Cecil/commit/62d0f178aa1cef917eaa640db3f9bba2a9f4c374)

#### [8.12.0](https://github.com/Cecilapp/Cecil/compare/8.11.0...8.12.0)

> 13 May 2024

- chore(deps): bump twig/twig from 3.9.3 to 3.10.1 [`#1973`](https://github.com/Cecilapp/Cecil/pull/1973)
- chore(deps-dev): bump phpstan/phpstan from 1.10.67 to 1.11.0 [`#1972`](https://github.com/Cecilapp/Cecil/pull/1972)
- chore(deps): bump twig/intl-extra from 3.9.2 to 3.10.0 [`#1971`](https://github.com/Cecilapp/Cecil/pull/1971)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.56.0 to 3.56.1 [`#1970`](https://github.com/Cecilapp/Cecil/pull/1970)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.55.0 to 3.56.0 [`#1968`](https://github.com/Cecilapp/Cecil/pull/1968)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.54.0 to 3.55.0 [`#1967`](https://github.com/Cecilapp/Cecil/pull/1967)
- chore(deps): bump spatie/image-optimizer from 1.7.2 to 1.7.4 [`#1966`](https://github.com/Cecilapp/Cecil/pull/1966)
- chore: update default FR translation [`35e641c`](https://github.com/Cecilapp/Cecil/commit/35e641c730bead7655770cf2c54f32cb5b29b866)
- chore: update deps [`864d0ea`](https://github.com/Cecilapp/Cecil/commit/864d0ea5d60697f5a19b81db435334d5a6959ee4)
- refactor: enhance default 404 template [`f5fd320`](https://github.com/Cecilapp/Cecil/commit/f5fd320136570f79c9495b789ef73849c925cfd7)

#### [8.11.0](https://github.com/Cecilapp/Cecil/compare/8.10.0...8.11.0)

> 2 May 2024

- chore(deps): bump symfony/config from 6.4.6 to 6.4.7 [`#1965`](https://github.com/Cecilapp/Cecil/pull/1965)
- chore(deps): bump symfony/translation from 6.4.4 to 6.4.7 [`#1964`](https://github.com/Cecilapp/Cecil/pull/1964)
- chore(deps): bump symfony/twig-bridge from 6.4.6 to 6.4.7 [`#1962`](https://github.com/Cecilapp/Cecil/pull/1962)
- chore(deps): bump symfony/serializer from 6.4.6 to 6.4.7 [`#1961`](https://github.com/Cecilapp/Cecil/pull/1961)
- chore(deps): bump symfony/validator from 6.4.6 to 6.4.7 [`#1960`](https://github.com/Cecilapp/Cecil/pull/1960)
- chore(deps): bump symfony/finder from 6.4.0 to 6.4.7 [`#1959`](https://github.com/Cecilapp/Cecil/pull/1959)
- chore(deps): bump symfony/yaml from 6.4.3 to 6.4.7 [`#1957`](https://github.com/Cecilapp/Cecil/pull/1957)
- chore: update deps [`7433a6e`](https://github.com/Cecilapp/Cecil/commit/7433a6e152e7894d8ebd7ba3e340738fdc351ce9)
- feat: better JSON LD schema [`9d69e14`](https://github.com/Cecilapp/Cecil/commit/9d69e148a99d74cb90d4315bbaa50ed4916e0e62)
- Update composer.lock [`ffb5324`](https://github.com/Cecilapp/Cecil/commit/ffb53240079754cd24c2cbb1526a1fe661e3996a)
- chore: cleaning code [`1e337f5`](https://github.com/Cecilapp/Cecil/commit/1e337f5531bbe55d6bb414e45b74246a71d186c8)

#### [8.10.0](https://github.com/Cecilapp/Cecil/compare/8.9.4...8.10.0)

> 26 April 2024

- feat: data file localization [`#1955`](https://github.com/Cecilapp/Cecil/pull/1955)
- chore(deps): bump twig/twig from 3.9.2 to 3.9.3 [`#1952`](https://github.com/Cecilapp/Cecil/pull/1952)
- chore(deps): bump twig/twig from 3.9.1 to 3.9.2 [`#1951`](https://github.com/Cecilapp/Cecil/pull/1951)
- chore(deps): bump twig/intl-extra from 3.9.0 to 3.9.2 [`#1950`](https://github.com/Cecilapp/Cecil/pull/1950)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.53.0 to 3.54.0 [`#1949`](https://github.com/Cecilapp/Cecil/pull/1949)
- chore(deps): bump twig/twig from 3.8.0 to 3.9.1 [`#1948`](https://github.com/Cecilapp/Cecil/pull/1948)
- chore(deps): bump twig/intl-extra from 3.8.0 to 3.9.0 [`#1947`](https://github.com/Cecilapp/Cecil/pull/1947)
- chore(deps-dev): bump phpstan/phpstan from 1.10.66 to 1.10.67 [`#1946`](https://github.com/Cecilapp/Cecil/pull/1946)

#### [8.9.4](https://github.com/Cecilapp/Cecil/compare/8.9.3...8.9.4)

> 10 April 2024

- fix: Twig html() function [`ed763b9`](https://github.com/Cecilapp/Cecil/commit/ed763b952cbecb65cdc39b4b4396d4da1a76c7b6)

#### [8.9.3](https://github.com/Cecilapp/Cecil/compare/8.9.2...8.9.3)

> 10 April 2024

- fix: html image responsive resize [`7011553`](https://github.com/Cecilapp/Cecil/commit/7011553773f6d72f48f8e3a3697bcc8236214b04)

#### [8.9.2](https://github.com/Cecilapp/Cecil/compare/8.9.1...8.9.2)

> 10 April 2024

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.52.1 to 3.53.0 [`#1945`](https://github.com/Cecilapp/Cecil/pull/1945)
- chore(deps-dev): bump phpunit/phpunit from 9.6.18 to 9.6.19 [`#1943`](https://github.com/Cecilapp/Cecil/pull/1943)
- chore(deps): bump symfony/validator from 6.4.4 to 6.4.6 [`#1942`](https://github.com/Cecilapp/Cecil/pull/1942)
- chore(deps): bump symfony/property-access from 6.4.4 to 6.4.6 [`#1941`](https://github.com/Cecilapp/Cecil/pull/1941)
- chore(deps): bump symfony/twig-bridge from 6.4.4 to 6.4.6 [`#1940`](https://github.com/Cecilapp/Cecil/pull/1940)
- chore(deps): bump symfony/serializer from 6.4.4 to 6.4.6 [`#1939`](https://github.com/Cecilapp/Cecil/pull/1939)
- chore(deps): bump symfony/config from 6.4.4 to 6.4.6 [`#1937`](https://github.com/Cecilapp/Cecil/pull/1937)
- chore(deps): bump symfony/console from 6.4.4 to 6.4.6 [`#1936`](https://github.com/Cecilapp/Cecil/pull/1936)
- chore(deps-dev): bump squizlabs/php_codesniffer from 3.9.0 to 3.9.1 [`#1935`](https://github.com/Cecilapp/Cecil/pull/1935)
- chore(deps-dev): bump phpstan/phpstan from 1.10.65 to 1.10.66 [`#1934`](https://github.com/Cecilapp/Cecil/pull/1934)
- chore(deps-dev): bump phpstan/phpstan from 1.10.64 to 1.10.65 [`#1933`](https://github.com/Cecilapp/Cecil/pull/1933)
- chore(deps-dev): bump phpunit/phpunit from 9.6.17 to 9.6.18 [`#1932`](https://github.com/Cecilapp/Cecil/pull/1932)
- chore(deps-dev): bump phpstan/phpstan from 1.10.63 to 1.10.64 [`#1930`](https://github.com/Cecilapp/Cecil/pull/1930)
- chore: update deps [`7eb037e`](https://github.com/Cecilapp/Cecil/commit/7eb037e3363c40ef4fc4f70a1cc626c1f71d6ecf)
- fix: responsive image widths [`6afa068`](https://github.com/Cecilapp/Cecil/commit/6afa0685900b99b4e7a626be6ee98eff5c7bb10f)
- refactor: more code comments [`9101c03`](https://github.com/Cecilapp/Cecil/commit/9101c03b1b368b0284b4c2b81195c2bf3ec500fe)
- Update cecil-build.sh [`1f794cb`](https://github.com/Cecilapp/Cecil/commit/1f794cb646f3bcfd2589601b7d2e4f2c605d5091)

#### [8.9.1](https://github.com/Cecilapp/Cecil/compare/8.9.0...8.9.1)

> 21 March 2024

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.52.0 to 3.52.1 [`#1929`](https://github.com/Cecilapp/Cecil/pull/1929)
- refactor: template url function [`12ab491`](https://github.com/Cecilapp/Cecil/commit/12ab49171f20cb5011c96c896fa197239c679138)
- fix: alternate x-default language [`71b80d0`](https://github.com/Cecilapp/Cecil/commit/71b80d0a0cacb1e61508208cf444c4d932cef354)

#### [8.9.0](https://github.com/Cecilapp/Cecil/compare/8.8.2...8.9.0)

> 19 March 2024

- feat: add attributes to external links [`#1928`](https://github.com/Cecilapp/Cecil/pull/1928)
- chore(deps-dev): bump phpstan/phpstan from 1.10.62 to 1.10.63 [`#1927`](https://github.com/Cecilapp/Cecil/pull/1927)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.51.0 to 3.52.0 [`#1926`](https://github.com/Cecilapp/Cecil/pull/1926)
- chore: update deps [`6d169a5`](https://github.com/Cecilapp/Cecil/commit/6d169a5bdd4b24123e4d6ff14a0f815d60d75bae)
- ci: memory limit [`ffcdd9f`](https://github.com/Cecilapp/Cecil/commit/ffcdd9f29be9c2cbd8158024a8b3fce5ecddc9cc)

#### [8.8.2](https://github.com/Cecilapp/Cecil/compare/8.8.1...8.8.2)

> 14 March 2024

- perf: cache WebP conversion [`#1925`](https://github.com/Cecilapp/Cecil/pull/1925)

#### [8.8.1](https://github.com/Cecilapp/Cecil/compare/8.8.0...8.8.1)

> 13 March 2024

- fix: image placeholder [`d6b03ea`](https://github.com/Cecilapp/Cecil/commit/d6b03eac19ce0d72e7521fcebf248f35abaf9acb)

#### [8.8.0](https://github.com/Cecilapp/Cecil/compare/8.7.11...8.8.0)

> 13 March 2024

- feat: image placeholder in page body [`a950fdc`](https://github.com/Cecilapp/Cecil/commit/a950fdc495f16d33363cae2fc3ab60aad17e27a3)

#### [8.7.11](https://github.com/Cecilapp/Cecil/compare/8.7.10...8.7.11)

> 13 March 2024

- chore(deps-dev): bump phpstan/phpstan from 1.10.60 to 1.10.61 [`#1924`](https://github.com/Cecilapp/Cecil/pull/1924)
- chore: update deps [`e857f9e`](https://github.com/Cecilapp/Cecil/commit/e857f9ee17dea5a07a5ad301b4cc97783baa48ec)
- docs: update Image CDN configuration details [`86d0689`](https://github.com/Cecilapp/Cecil/commit/86d06890bca75e60fcd3f6bd2afc9b4b5feca6bc)
- fix: image resize in page body [`6d0ba08`](https://github.com/Cecilapp/Cecil/commit/6d0ba08f2c6789d533989838ad187b70a2049da6)

#### [8.7.10](https://github.com/Cecilapp/Cecil/compare/8.7.9...8.7.10)

> 9 March 2024

- chore: update deps [`a8aac5f`](https://github.com/Cecilapp/Cecil/commit/a8aac5f070e4af5e516a58d8075bd77c5b922f4f)
- fix: bundle CSS without extension [`2af5184`](https://github.com/Cecilapp/Cecil/commit/2af51845ecc59b88bd97386aa8bbd760cb61f117)

#### [8.7.9](https://github.com/Cecilapp/Cecil/compare/8.7.8...8.7.9)

> 9 March 2024

- chore(deps-dev): bump phpstan/phpstan from 1.10.59 to 1.10.60 [`#1923`](https://github.com/Cecilapp/Cecil/pull/1923)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.50.0 to 3.51.0 [`#1921`](https://github.com/Cecilapp/Cecil/pull/1921)
- chore(deps): bump symfony/translation from 6.4.3 to 6.4.4 [`#1920`](https://github.com/Cecilapp/Cecil/pull/1920)
- chore(deps): bump symfony/validator from 6.4.3 to 6.4.4 [`#1919`](https://github.com/Cecilapp/Cecil/pull/1919)
- chore(deps): bump symfony/serializer from 6.4.3 to 6.4.4 [`#1918`](https://github.com/Cecilapp/Cecil/pull/1918)
- chore(deps): bump symfony/console from 6.4.3 to 6.4.4 [`#1915`](https://github.com/Cecilapp/Cecil/pull/1915)
- chore(deps): bump symfony/process from 6.4.3 to 6.4.4 [`#1916`](https://github.com/Cecilapp/Cecil/pull/1916)
- chore(deps-dev): bump phpunit/phpunit from 9.6.16 to 9.6.17 [`#1914`](https://github.com/Cecilapp/Cecil/pull/1914)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.49.0 to 3.50.0 [`#1913`](https://github.com/Cecilapp/Cecil/pull/1913)
- chore(deps-dev): bump phpstan/phpstan from 1.10.58 to 1.10.59 [`#1910`](https://github.com/Cecilapp/Cecil/pull/1910)
- chore(deps-dev): bump squizlabs/php_codesniffer from 3.8.1 to 3.9.0 [`#1909`](https://github.com/Cecilapp/Cecil/pull/1909)
- chore(deps-dev): bump phpstan/phpstan from 1.10.57 to 1.10.58 [`#1908`](https://github.com/Cecilapp/Cecil/pull/1908)
- doc: update diagrams [`821004f`](https://github.com/Cecilapp/Cecil/commit/821004fa9277483557ed042497de5f0885a7e3f4)
- chore: update deps [`3ea9dc6`](https://github.com/Cecilapp/Cecil/commit/3ea9dc64c92648853b7a6d20e4aa038eed679e0e)
- feat: option to show built pages [`b284c55`](https://github.com/Cecilapp/Cecil/commit/b284c55857dc3a416e6c70c01b8e6e9d069e4c80)
- Update cecil-build.sh [`a1bac51`](https://github.com/Cecilapp/Cecil/commit/a1bac51955bc02d7a3df932fe610f4e5a5b39559)
- Update cecil-build.sh [`49f76e1`](https://github.com/Cecilapp/Cecil/commit/49f76e1911c41d516de5b96aeac7d3dd5fda4d7b)
- fix: dumper max depth [`4ab41d4`](https://github.com/Cecilapp/Cecil/commit/4ab41d48ea33f017f35a4dbc366808aeae99bece)
- fix: endline of default templates [`07bda70`](https://github.com/Cecilapp/Cecil/commit/07bda7052b7ef33a353e85da20141c7b4b98388a)
- test: fixtures updates [`584bdf4`](https://github.com/Cecilapp/Cecil/commit/584bdf4b4f0a8451906ff43178ed4ce39c901153)
- ci: continue if error during profiling [`9c62e28`](https://github.com/Cecilapp/Cecil/commit/9c62e28b4f66173c783e7192aa01ea65d92d3380)

#### [8.7.8](https://github.com/Cecilapp/Cecil/compare/8.7.7...8.7.8)

> 12 February 2024

- refactor: better YAML date parsing [`52ce5a7`](https://github.com/Cecilapp/Cecil/commit/52ce5a7fddec59f70b5f7f81c1a73a1fad57dab2)
- fix: \DateTimeImmutable -&gt; \DateTime [`7fa9d35`](https://github.com/Cecilapp/Cecil/commit/7fa9d356efea796a4328cf3df499ec716d4377eb)
- Update .gitignore [`40eea50`](https://github.com/Cecilapp/Cecil/commit/40eea50d8bc62863d3a721da25808e519d2b8033)
- fix: resource template [`1be9c65`](https://github.com/Cecilapp/Cecil/commit/1be9c650f878503ad2660e674c637c45b619562e)

#### [8.7.7](https://github.com/Cecilapp/Cecil/compare/8.7.6...8.7.7)

> 11 February 2024

- chore(deps): bump symfony/polyfill-intl-icu from 1.28.0 to 1.29.0 [`#1907`](https://github.com/Cecilapp/Cecil/pull/1907)
- chore: update deps [`f5fe199`](https://github.com/Cecilapp/Cecil/commit/f5fe1998b5a91e09a22020c01fcbde051998bcaa)
- refactor: minor changes [`65fe4c3`](https://github.com/Cecilapp/Cecil/commit/65fe4c3e9a0daa50e6fdfca9ddb0a1eff0c59a41)
- refactor: better sort of loaded pages [`c1d2d29`](https://github.com/Cecilapp/Cecil/commit/c1d2d29ba5ab69c677915fb51b543189bf9f18e6)
- ci: cleaning workflow file [`6d78682`](https://github.com/Cecilapp/Cecil/commit/6d786829feda0217679ce7a9b2855b94b4ce9e91)
- fix: pagination of pages only [`fa6f38f`](https://github.com/Cecilapp/Cecil/commit/fa6f38fd8347b9c9898a47418897521457790fce)
- ci: update deps [`d1c6a88`](https://github.com/Cecilapp/Cecil/commit/d1c6a881fe52c5ad44e317f508a5f4a2a301c036)
- fix: minor fix in metatags template [`a7b8bad`](https://github.com/Cecilapp/Cecil/commit/a7b8bad56f05a4359e58eeb6b24778eddff067b4)
- fix: use SplFileInfo of Finder [`c93284e`](https://github.com/Cecilapp/Cecil/commit/c93284e5f2fe30c0fe3d191ad2f16bba88bbccf5)

#### [8.7.6](https://github.com/Cecilapp/Cecil/compare/8.7.5...8.7.6)

> 3 February 2024

- ci: new way to handle Homebrew Formula update [`158d2d3`](https://github.com/Cecilapp/Cecil/commit/158d2d3cad6067c2ec932d3c1536b192eed24c4a)

#### [8.7.5](https://github.com/Cecilapp/Cecil/compare/8.7.4...8.7.5)

> 3 February 2024

- ci: last tentative... [`f598597`](https://github.com/Cecilapp/Cecil/commit/f598597dcb14d257b4986a3c91051c6d83bfe792)

#### [8.7.4](https://github.com/Cecilapp/Cecil/compare/8.7.3...8.7.4)

> 3 February 2024

- ci: trying to debug Brew Formula PR... [`8a8f582`](https://github.com/Cecilapp/Cecil/commit/8a8f5821470b8c564c463fbd4351a0f423791c99)

#### [8.7.3](https://github.com/Cecilapp/Cecil/compare/8.7.2...8.7.3)

> 3 February 2024

- Update release.yml [`1c8ffbb`](https://github.com/Cecilapp/Cecil/commit/1c8ffbb049883d662d512b422b32c0ebc889734f)

#### [8.7.2](https://github.com/Cecilapp/Cecil/compare/8.7.1...8.7.2)

> 2 February 2024

- Revert "ci: fix Homebrew PR?" [`d52e043`](https://github.com/Cecilapp/Cecil/commit/d52e0431b875991327b43eb40b57249ea8647302)

#### [8.7.1](https://github.com/Cecilapp/Cecil/compare/8.7.0...8.7.1)

> 2 February 2024

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.48.0 to 3.49.0 [`#1906`](https://github.com/Cecilapp/Cecil/pull/1906)
- ci: disable composer validate temporary [`7d76fd2`](https://github.com/Cecilapp/Cecil/commit/7d76fd2a5358ad1fc504c93d550d33b4c6150a73)
- ci: fix Homebrew PR? [`76b7102`](https://github.com/Cecilapp/Cecil/commit/76b7102875e2df2d7233b2ddc42d4d960729aaba)
- fix: minor fix [`4e01fe5`](https://github.com/Cecilapp/Cecil/commit/4e01fe5a3d68cde0097bf18613c168a4f57bcb68)
- doc: minor fix [`7407123`](https://github.com/Cecilapp/Cecil/commit/7407123b883327ddd076df044c215426672af23d)
- fix: server command [`fd6ad4d`](https://github.com/Cecilapp/Cecil/commit/fd6ad4d0bb84b8b64d44ede5f23e660a98f7c90e)

#### [8.7.0](https://github.com/Cecilapp/Cecil/compare/8.6.5...8.7.0)

> 1 February 2024

- refactor: better code [`76b9780`](https://github.com/Cecilapp/Cecil/commit/76b9780a55e3b98ec109d0dde33bd50fe9c80728)
- feat: serve option to "no ignore VCS" [`67fb9bd`](https://github.com/Cecilapp/Cecil/commit/67fb9bd107c4931eb03c28eb651d7b9e91355501)

#### [8.6.5](https://github.com/Cecilapp/Cecil/compare/8.6.4...8.6.5)

> 31 January 2024

- chore(deps): bump symfony/filesystem from 6.4.0 to 6.4.3 [`#1900`](https://github.com/Cecilapp/Cecil/pull/1900)
- chore(deps): bump symfony/config from 6.4.0 to 6.4.3 [`#1899`](https://github.com/Cecilapp/Cecil/pull/1899)
- chore(deps): bump symfony/process from 6.4.2 to 6.4.3 [`#1898`](https://github.com/Cecilapp/Cecil/pull/1898)
- chore(deps): bump symfony/twig-bridge from 6.4.2 to 6.4.3 [`#1897`](https://github.com/Cecilapp/Cecil/pull/1897)
- chore: cleaning composer file [`259ba58`](https://github.com/Cecilapp/Cecil/commit/259ba584a26210c70a58d12175e0ae72afa9e89a)
- fix: create new:site path dir after questions [`34a0d2e`](https://github.com/Cecilapp/Cecil/commit/34a0d2e00f44161749c84b137691acf3ffbd1ad6)
- ci: disable composer validate temporary [`eec3a91`](https://github.com/Cecilapp/Cecil/commit/eec3a9145e4a7da94281759c2e9886b6db78925f)
- refactor: confirmation before extract templates [`8f0dceb`](https://github.com/Cecilapp/Cecil/commit/8f0dceb040d4381c0521eee9bbc10972026ba6bd)
- Update release.yml [`5239556`](https://github.com/Cecilapp/Cecil/commit/5239556f84172fab8c8efd850a409713219ed459)

#### [8.6.4](https://github.com/Cecilapp/Cecil/compare/8.6.3...8.6.4)

> 30 January 2024

- ci: fix deploy to website [`3e4c6cd`](https://github.com/Cecilapp/Cecil/commit/3e4c6cd10f4da75b586ab9c4fb64f6b490e4d810)

#### [8.6.3](https://github.com/Cecilapp/Cecil/compare/8.6.2...8.6.3)

> 30 January 2024

- ci: prepare release for Phive [`281f1ed`](https://github.com/Cecilapp/Cecil/commit/281f1edcac8c0d199edd309ae4172955ffc0f6f4)
- doc: update new:page command doc [`9eb6d7e`](https://github.com/Cecilapp/Cecil/commit/9eb6d7e58c464c129de8ec66ddfbf66cfdf6f322)
- ci: minor release tests changes [`98c466a`](https://github.com/Cecilapp/Cecil/commit/98c466a5559d220e2c30d22568893f726cb11212)

#### [8.6.2](https://github.com/Cecilapp/Cecil/compare/8.6.1...8.6.2)

> 30 January 2024

- chore: update deps [`4023812`](https://github.com/Cecilapp/Cecil/commit/4023812b4e3a944d2192e39a44ade767b0a1d1b8)
- refactor: add URL to commands links [`1bef0d4`](https://github.com/Cecilapp/Cecil/commit/1bef0d4c99fb98ce2867068cd5dd00fd62665cf7)

#### [8.6.1](https://github.com/Cecilapp/Cecil/compare/8.6.0...8.6.1)

> 29 January 2024

- fix: new commands with options [`212f930`](https://github.com/Cecilapp/Cecil/commit/212f93063b48e139b8f10dc157b170d4eeff637b)
- fix: minor commands fix [`0ab8ba9`](https://github.com/Cecilapp/Cecil/commit/0ab8ba991c8fcf9be8452ba27cc0823335c722d5)
- ci: change name of the Homebrew tap repo [`55496bc`](https://github.com/Cecilapp/Cecil/commit/55496bc0ec440769c22305acfe98b84de44b8cef)

#### [8.6.0](https://github.com/Cecilapp/Cecil/compare/8.5.2...8.6.0)

> 29 January 2024

- refactor: `new` commands [`#1895`](https://github.com/Cecilapp/Cecil/pull/1895)
- chore(deps-dev): bump phpstan/phpstan from 1.10.56 to 1.10.57 [`#1894`](https://github.com/Cecilapp/Cecil/pull/1894)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.47.1 to 3.48.0 [`#1891`](https://github.com/Cecilapp/Cecil/pull/1891)
- chore(deps-dev): bump phpunit/phpunit from 9.6.15 to 9.6.16 [`#1890`](https://github.com/Cecilapp/Cecil/pull/1890)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.47.0 to 3.47.1 [`#1886`](https://github.com/Cecilapp/Cecil/pull/1886)
- doc: minor updates [`b793d31`](https://github.com/Cecilapp/Cecil/commit/b793d318599694ad49592e048c507e0e55a9923c)
- chore: update dev deps [`b24539a`](https://github.com/Cecilapp/Cecil/commit/b24539a7bcd9b73043cf8938e580b51c811dde31)
- doc: minor changes [`c00380d`](https://github.com/Cecilapp/Cecil/commit/c00380d8ff9d5abe6056344ffd03af8e4e025c0a)
- chore: minor changes in default config [`e26ddf8`](https://github.com/Cecilapp/Cecil/commit/e26ddf8d1dd8ec525990e12bd93ae6d89158f370)
- refactor: enhances Scss compile error message [`3e5ac63`](https://github.com/Cecilapp/Cecil/commit/3e5ac632948cc9c69faababdc9bd7f01427b5223)
- doc: minor fix [`42fe8ed`](https://github.com/Cecilapp/Cecil/commit/42fe8edb03ecb338ca4d515996f3c884bcdfac80)
- chore: fix PHP CS fixer command [`8e2d0fa`](https://github.com/Cecilapp/Cecil/commit/8e2d0fa9c82f66b9ea166f7ebeca4aa7f57739f3)

#### [8.5.2](https://github.com/Cecilapp/Cecil/compare/8.5.1...8.5.2)

> 15 January 2024

- doc: update deploy page [`4dd3996`](https://github.com/Cecilapp/Cecil/commit/4dd39968b1ddd9fd028d395178ebf11abd168bed)
- fix: config when serve... [`e0a78ca`](https://github.com/Cecilapp/Cecil/commit/e0a78cada8c59e0cffb3ee8ab7fdb4179f23a4d4)

#### [8.5.1](https://github.com/Cecilapp/Cecil/compare/8.5.0...8.5.1)

> 15 January 2024

- chore(deps): bump scssphp/scssphp from 1.12.0 to 1.12.1 [`#1884`](https://github.com/Cecilapp/Cecil/pull/1884)
- chore(deps-dev): bump phpstan/phpstan from 1.10.55 to 1.10.56 [`#1883`](https://github.com/Cecilapp/Cecil/pull/1883)
- fix: pages sort and pagination [`aa75e7c`](https://github.com/Cecilapp/Cecil/commit/aa75e7c05647480f7d43022f3a184cd32004c483)
- chore: update deps [`897cee4`](https://github.com/Cecilapp/Cecil/commit/897cee45017e8768e5ddab935d63706d406ae0bc)
- website: Cecil publish Cecil ? ^^ [`15091a8`](https://github.com/Cecilapp/Cecil/commit/15091a8c4e2815e439be07f2abd952e422c76ee6)
- chore: update deps [`9975c4a`](https://github.com/Cecilapp/Cecil/commit/9975c4a85f41cd4568b691d4012e87cb580e6bf1)
- fix: default homepage layout [`a354f80`](https://github.com/Cecilapp/Cecil/commit/a354f8049ee4e9dfb50f1e7537728a0433c78046)
- fix: handle case of config file exists but empty [`2295f90`](https://github.com/Cecilapp/Cecil/commit/2295f904bed365ded592b15e928b9256684793bb)
- Update README.md [`2a203c7`](https://github.com/Cecilapp/Cecil/commit/2a203c74184d9b396d7b33370eec7eedf73d3a73)
- fix: default layout homepage [`999d7aa`](https://github.com/Cecilapp/Cecil/commit/999d7aa61fdf4b56861d027ce5cad5ca11586510)

#### [8.5.0](https://github.com/Cecilapp/Cecil/compare/8.4.0...8.5.0)

> 15 January 2024

- refactor: new site command [`b1e00f2`](https://github.com/Cecilapp/Cecil/commit/b1e00f228e54d4b0c7e899808cee4491b088872d)

#### [8.4.0](https://github.com/Cecilapp/Cecil/compare/8.3.1...8.4.0)

> 15 January 2024

- feat: use `cecil.yml` as configuration file name [`#1881`](https://github.com/Cecilapp/Cecil/pull/1881)

#### [8.3.1](https://github.com/Cecilapp/Cecil/compare/8.3.0...8.3.1)

> 14 January 2024

- fix: serve command with PHP bin path with space(s) [`#1882`](https://github.com/Cecilapp/Cecil/pull/1882)
- chore: update contributors [`f84f549`](https://github.com/Cecilapp/Cecil/commit/f84f549ae401d7d4e9a4d4b00e39c579fecb54f2)
- chore: update contributors [`20ffcf5`](https://github.com/Cecilapp/Cecil/commit/20ffcf52012968adfe76a2a71990fac580dcc159)
- Update .all-contributorsrc [`9d78980`](https://github.com/Cecilapp/Cecil/commit/9d789803220bc1de84071ff85d1e49d2b932bb0d)
- Update README.md [`f423c3f`](https://github.com/Cecilapp/Cecil/commit/f423c3fe3f0dd760df20046856ba208e6ef0deff)
- chore: update release.yml [`70a8c4c`](https://github.com/Cecilapp/Cecil/commit/70a8c4cd78f24b0e9f4aa7e416de5ad8f184cb3a)

#### [8.3.0](https://github.com/Cecilapp/Cecil/compare/8.2.0...8.3.0)

> 12 January 2024

- feat: better `serve` command feedback [`#1879`](https://github.com/Cecilapp/Cecil/pull/1879)
- chore(deps-dev): bump squizlabs/php_codesniffer from 3.8.0 to 3.8.1 [`#1878`](https://github.com/Cecilapp/Cecil/pull/1878)
- doc: Update Extend page [`bbec310`](https://github.com/Cecilapp/Cecil/commit/bbec31041350add7387b8c530013a50479f53ee1)
- chore: update deps [`f6031b0`](https://github.com/Cecilapp/Cecil/commit/f6031b0be406c67079673e302944d554c26cb0f1)

#### [8.2.0](https://github.com/Cecilapp/Cecil/compare/8.1.7...8.2.0)

> 11 January 2024

- refactor: autoload extensions [`#1877`](https://github.com/Cecilapp/Cecil/pull/1877)
- chore(deps-dev): bump phpstan/phpstan from 1.10.54 to 1.10.55 [`#1876`](https://github.com/Cecilapp/Cecil/pull/1876)
- chore: update deps [`e406135`](https://github.com/Cecilapp/Cecil/commit/e406135b5c2e6bd4d6ca12e43825baf8f4ff5fef)
- refactor: better handling of empty asset [`b33fac4`](https://github.com/Cecilapp/Cecil/commit/b33fac4e88675ecb2dc33ba417122f64a17afa54)
- refactor: better default language check [`66ee808`](https://github.com/Cecilapp/Cecil/commit/66ee8089125e8968a9dd11bcc9fdcf7b452fcadd)
- doc: minor changes [`d43c78e`](https://github.com/Cecilapp/Cecil/commit/d43c78e549acbcce6995b8a89463b4ceb3def8cc)
- fix: trim correctly image srcset [`2fceaa1`](https://github.com/Cecilapp/Cecil/commit/2fceaa1b26cee2a94fa648d34f0f0020977d6ab6)

#### [8.1.7](https://github.com/Cecilapp/Cecil/compare/8.1.6...8.1.7)

> 4 January 2024

- chore: dedicated package for resource watcher [`e80f861`](https://github.com/Cecilapp/Cecil/commit/e80f86137a50ea1a737b4c0f64f48532f7477747)

#### [8.1.6](https://github.com/Cecilapp/Cecil/compare/8.1.5...8.1.6)

> 2 January 2024

- Trying to fix resource-watcher fork dependency [`755ce57`](https://github.com/Cecilapp/Cecil/commit/755ce57d5e7da847f44c34d35659508f77660516)

#### [8.1.5](https://github.com/Cecilapp/Cecil/compare/8.1.4...8.1.5)

> 2 January 2024

- fix: resource-watcher fork stable version [`a3d1e60`](https://github.com/Cecilapp/Cecil/commit/a3d1e609dbd0a0590dc94e2a30dabebfa03ec93c)
- chore: bump deps [`d7ab445`](https://github.com/Cecilapp/Cecil/commit/d7ab445d870938926c28e425844526dd74163465)

#### [8.1.4](https://github.com/Cecilapp/Cecil/compare/8.1.3...8.1.4)

> 2 January 2024

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.43.1 to 3.45.0 [`#1875`](https://github.com/Cecilapp/Cecil/pull/1875)
- chore(deps): bump symfony/process from 6.4.0 to 6.4.2 [`#1871`](https://github.com/Cecilapp/Cecil/pull/1871)
- chore(deps): bump symfony/translation from 6.4.0 to 6.4.2 [`#1870`](https://github.com/Cecilapp/Cecil/pull/1870)
- chore(deps): bump symfony/twig-bridge from 6.4.0 to 6.4.2 [`#1869`](https://github.com/Cecilapp/Cecil/pull/1869)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.42.0 to 3.43.1 [`#1867`](https://github.com/Cecilapp/Cecil/pull/1867)
- chore: update deps [`0d157da`](https://github.com/Cecilapp/Cecil/commit/0d157da73266ceb19048ddf4803bc74f00a4584c)
- doc: minor update of commands page [`c0daf78`](https://github.com/Cecilapp/Cecil/commit/c0daf7881f5a4a468660214450158cbf80bdaea4)
- chore: bump Composer platform-overrides [`d43a616`](https://github.com/Cecilapp/Cecil/commit/d43a616e8badf390ed006a29f17f8c9b9d0d1295)
- fix: "!" is not necessary :-) [`ef50040`](https://github.com/Cecilapp/Cecil/commit/ef50040c516feee91b7292d364de4b2b522706fb)

#### [8.1.3](https://github.com/Cecilapp/Cecil/compare/8.1.2...8.1.3)

> 27 December 2023

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.41.1 to 3.42.0 [`#1866`](https://github.com/Cecilapp/Cecil/pull/1866)
- feat: enhances Skeleton and default CSS [`97b33c5`](https://github.com/Cecilapp/Cecil/commit/97b33c5fc4aa44d264312aeeaf9c908d4921c9b3)
- refactor: enhances Skeleton [`a79174d`](https://github.com/Cecilapp/Cecil/commit/a79174d3ef57b0c7e9874299791044d8bc236ac7)
- docs: add note examples [`967e936`](https://github.com/Cecilapp/Cecil/commit/967e93632732049ada16165841c6fada665cb608)
- refactor: code quality [`b8a87ae`](https://github.com/Cecilapp/Cecil/commit/b8a87ae29b8484fe5efcf123d2605d2a303d0eff)
- docs: minor updates [`7ecb3fd`](https://github.com/Cecilapp/Cecil/commit/7ecb3fdb67d8b8ae337a05c795e61da2ba9f1254)
- fix: serve cmd path argument [`35a9af1`](https://github.com/Cecilapp/Cecil/commit/35a9af1d67f1510f51d4e5dbd31c87eb10926404)

#### [8.1.2](https://github.com/Cecilapp/Cecil/compare/8.1.1...8.1.2)

> 22 December 2023

- chore: update deps [`4cb6d4a`](https://github.com/Cecilapp/Cecil/commit/4cb6d4ae45f3015a0a7196cbf0812e9288e0372c)
- fix: disable pagination on json output if excluded [`e5da52a`](https://github.com/Cecilapp/Cecil/commit/e5da52a0805d9cdf5cac9211a63940e11e3e2dc2)
- refactor: PHP 8 compatibility [`116b283`](https://github.com/Cecilapp/Cecil/commit/116b2831d9114de8c608ad71b7812571dc4abfd2)

#### [8.1.1](https://github.com/Cecilapp/Cecil/compare/8.1.0...8.1.1)

> 21 December 2023

- chore(deps): bump actions/upload-artifact from 3 to 4 [`#1865`](https://github.com/Cecilapp/Cecil/pull/1865)
- refactor: disable RSS XSL by default [`8ff8412`](https://github.com/Cecilapp/Cecil/commit/8ff84120fc6108f4cf76ff56bcfbec3f11f9aaf4)
- ci: update release workflow [`3431f68`](https://github.com/Cecilapp/Cecil/commit/3431f68a21c55aa234790bc2bfd01fb21b4f4fbb)
- fix: layout lookup for type page [`7f60aa3`](https://github.com/Cecilapp/Cecil/commit/7f60aa3f8c6525dda12dac259e54f31351cca12b)
- refactor: minor change on Redirect generator [`e39d8ba`](https://github.com/Cecilapp/Cecil/commit/e39d8ba7c441bdf5cc1476f9ddf147f0d2f02c63)

#### [8.1.0](https://github.com/Cecilapp/Cecil/compare/8.0.1...8.1.0)

> 20 December 2023

- feat: config to define a default sort method [`#1864`](https://github.com/Cecilapp/Cecil/pull/1864)
- chore(deps): bump actions/upload-artifact from 3 to 4 [`#1862`](https://github.com/Cecilapp/Cecil/pull/1862)
- chore: update deps [`633e3ac`](https://github.com/Cecilapp/Cecil/commit/633e3ac37511f5e787e22cecf4ea2191abe29f8b)
- ci: rollback to upload-artifact v3 [`6a1f09a`](https://github.com/Cecilapp/Cecil/commit/6a1f09a831a48d052140eea5c998c812180cdd6e)

#### [8.0.1](https://github.com/Cecilapp/Cecil/compare/8.0.0...8.0.1)

> 15 December 2023

- chore(deps-dev): bump ergebnis/composer-normalize from 2.41.0 to 2.41.1 [`#1861`](https://github.com/Cecilapp/Cecil/pull/1861)
- chore(deps-dev): bump phpstan/phpstan from 1.10.49 to 1.10.50 [`#1860`](https://github.com/Cecilapp/Cecil/pull/1860)
- chore(deps-dev): bump ergebnis/composer-normalize from 2.40.0 to 2.41.0 [`#1859`](https://github.com/Cecilapp/Cecil/pull/1859)
- chore(deps-dev): bump phpstan/phpstan from 1.10.48 to 1.10.49 [`#1858`](https://github.com/Cecilapp/Cecil/pull/1858)
- chore(deps-dev): bump phpmd/phpmd from 2.14.1 to 2.15.0 [`#1857`](https://github.com/Cecilapp/Cecil/pull/1857)
- test: remove useless unit tests [`6e57a6d`](https://github.com/Cecilapp/Cecil/commit/6e57a6d3a483f3c7a5e0b2b36eb9d6186fa072a3)
- fix: CLI path argument [`f7067e6`](https://github.com/Cecilapp/Cecil/commit/f7067e69ca7b76abc3893a9f13cbff6d6ed38d48)
- chore: update deps [`caa3849`](https://github.com/Cecilapp/Cecil/commit/caa384900df3bb2b36e28784ebb1c141c30a97f5)
- refactor: better Exception messages [`fbf425e`](https://github.com/Cecilapp/Cecil/commit/fbf425e8b411fdb71770381710d2fe1dce86deef)
- doc: update library page [`dc25319`](https://github.com/Cecilapp/Cecil/commit/dc253194de2374d1065f87153239b69429e36d21)
- refactor: PHP 8 Exception [`5841cef`](https://github.com/Cecilapp/Cecil/commit/5841cef1623f698ea6931b0e05ca50eca122371f)
- Update cecil-build.sh [`e749873`](https://github.com/Cecilapp/Cecil/commit/e7498734351b55c8923d214290b6401a624c89e8)
- doc: cleaning docs [`9a21bcb`](https://github.com/Cecilapp/Cecil/commit/9a21bcb9a64fa8100b55c31e391af7a50d0f662c)
- test: cleaning code [`8253884`](https://github.com/Cecilapp/Cecil/commit/82538840641614bee3ff69a3e0cd623dc98172ef)
- refactor: remove "asset bundle" useless code [`ae495ef`](https://github.com/Cecilapp/Cecil/commit/ae495efb5906a27f52c669b6a9643e9225f20bfb)
- perf: postprocessors loading [`b6e38ee`](https://github.com/Cecilapp/Cecil/commit/b6e38ee53beb6906db490b30928577d7e2fc2d5d)
- doc: more details about themes [`706af6c`](https://github.com/Cecilapp/Cecil/commit/706af6ca4f3cf7986ca713f42c0b499bd1396121)
- refactor: default config [`1de1389`](https://github.com/Cecilapp/Cecil/commit/1de1389e4a4225b04ecd9a7a162fa8217d868474)
- chore: update deps [`90d3822`](https://github.com/Cecilapp/Cecil/commit/90d382289fc4dbb500471f7b589a99ec2379f7d1)
- Update 5-Commands.md [`e01eb42`](https://github.com/Cecilapp/Cecil/commit/e01eb42fdb5d28464e84bef374368ada0c2cec4d)
- chore: update deps [`5878fad`](https://github.com/Cecilapp/Cecil/commit/5878fadca9647c03b13aa6d47f90d15dc86003fa)
- refactor: better debug message [`49fc819`](https://github.com/Cecilapp/Cecil/commit/49fc819ffd13146a55874bf727fe42d7defcc66d)
- test: update deps [`60a1768`](https://github.com/Cecilapp/Cecil/commit/60a1768ab6f88fdeffbbddbe240b382f4dff6a93)
- Update cecil-build.sh [`1bc1a82`](https://github.com/Cecilapp/Cecil/commit/1bc1a82b0f0c79380877fbb2ab40124d238b009c)
- Update composer.json [`3184b2a`](https://github.com/Cecilapp/Cecil/commit/3184b2a41f3bb2dc0412f4f2a454383d00daa87f)
- chore: update composer [`38bf07e`](https://github.com/Cecilapp/Cecil/commit/38bf07ec3e4da7f51a67b2f6cd5a5a5266fe4a65)
- Update cecil-build.sh [`0a93806`](https://github.com/Cecilapp/Cecil/commit/0a93806c380d83ec97d72c80ab1dc111c14dd4f7)
- Update cecil-build.sh [`8e9bf08`](https://github.com/Cecilapp/Cecil/commit/8e9bf083410e56b360c5a12b1011e2de9d5a876a)
- Update cecil-build.sh [`65329c2`](https://github.com/Cecilapp/Cecil/commit/65329c2b5bef02a22230563e6b64ccbe4810f43a)
- Update cecil-build.sh [`de46eab`](https://github.com/Cecilapp/Cecil/commit/de46eabd8952ac5cb2af044226677b7638b986ee)
- Update cecil-build.sh [`2c840b4`](https://github.com/Cecilapp/Cecil/commit/2c840b479233d1aa4cc423d36480f6611768a080)

### [8.0.0](https://github.com/Cecilapp/Cecil/compare/8.0.0-beta.7...8.0.0)

> 8 December 2023

- 8.x [`#1676`](https://github.com/Cecilapp/Cecil/pull/1676)

#### [8.0.0-beta.7](https://github.com/Cecilapp/Cecil/compare/8.0.0-beta.6...8.0.0-beta.7)

> 7 December 2023

- fix: page types [`00308bb`](https://github.com/Cecilapp/Cecil/commit/00308bbab21e7b30f1d12830fed74317ef1e5f3d)

#### [8.0.0-beta.6](https://github.com/Cecilapp/Cecil/compare/8.0.0-beta.5...8.0.0-beta.6)

> 7 December 2023

- refactor: menus creation enhanced [`#1855`](https://github.com/Cecilapp/Cecil/pull/1855)
- chore(deps-dev): bump phpunit/phpunit from 9.6.13 to 9.6.14 [`#1854`](https://github.com/Cecilapp/Cecil/pull/1854)
- chore(deps): bump DavidAnson/markdownlint-cli2-action from 13 to 14 [`#1848`](https://github.com/Cecilapp/Cecil/pull/1848)
- chore(deps): bump symfony/console from 5.4.31 to 5.4.32 [`#1853`](https://github.com/Cecilapp/Cecil/pull/1853)
- chore(deps-dev): bump phpstan/phpstan from 1.10.45 to 1.10.46 [`#1852`](https://github.com/Cecilapp/Cecil/pull/1852)
- chore(deps): bump symfony/serializer from 5.4.31 to 5.4.32 [`#1851`](https://github.com/Cecilapp/Cecil/pull/1851)
- chore(deps-dev): bump phpstan/phpstan from 1.10.44 to 1.10.45 [`#1850`](https://github.com/Cecilapp/Cecil/pull/1850)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.39.0 to 3.40.0 [`#1849`](https://github.com/Cecilapp/Cecil/pull/1849)
- chore(deps): bump jaywcjlove/changelog-generator from 1.9.5 to 1.9.6 [`#1847`](https://github.com/Cecilapp/Cecil/pull/1847)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.38.2 to 3.39.0 [`#1846`](https://github.com/Cecilapp/Cecil/pull/1846)
- chore(deps): bump twig/intl-extra from 3.7.1 to 3.8.0 [`#1845`](https://github.com/Cecilapp/Cecil/pull/1845)
- chore(deps): bump twig/twig from 3.7.1 to 3.8.0 [`#1844`](https://github.com/Cecilapp/Cecil/pull/1844)
- chore(deps-dev): bump phpstan/phpstan from 1.10.41 to 1.10.43 [`#1843`](https://github.com/Cecilapp/Cecil/pull/1843)
- chore(deps): bump scssphp/scssphp from 1.11.1 to 1.12.0 [`#1842`](https://github.com/Cecilapp/Cecil/pull/1842)
- feat: better templates handling [`#1835`](https://github.com/Cecilapp/Cecil/pull/1835)
- chore(deps): bump symfony/config from 5.4.26 to 5.4.31 [`#1841`](https://github.com/Cecilapp/Cecil/pull/1841)
- chore(deps): bump symfony/console from 5.4.28 to 5.4.31 [`#1840`](https://github.com/Cecilapp/Cecil/pull/1840)
- chore(deps): bump symfony/yaml from 5.4.30 to 5.4.31 [`#1839`](https://github.com/Cecilapp/Cecil/pull/1839)
- chore(deps): bump symfony/translation from 5.4.30 to 5.4.31 [`#1838`](https://github.com/Cecilapp/Cecil/pull/1838)
- chore(deps): bump symfony/serializer from 5.4.30 to 5.4.31 [`#1837`](https://github.com/Cecilapp/Cecil/pull/1837)
- chore(deps): bump symfony/twig-bridge from 5.4.29 to 5.4.31 [`#1836`](https://github.com/Cecilapp/Cecil/pull/1836)
- feat: customize the title of a taxonomy terms list page [`#1831`](https://github.com/Cecilapp/Cecil/pull/1831)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.37.1 to 3.38.0 [`#1834`](https://github.com/Cecilapp/Cecil/pull/1834)
- feat: new `site.debug` variable [`#1833`](https://github.com/Cecilapp/Cecil/pull/1833)
- chore(deps): bump spatie/image-optimizer from 1.7.1 to 1.7.2 [`#1832`](https://github.com/Cecilapp/Cecil/pull/1832)
- chore(deps-dev): bump phpstan/phpstan from 1.10.39 to 1.10.40 [`#1830`](https://github.com/Cecilapp/Cecil/pull/1830)
- chore(deps): bump symfony/yaml from 5.4.23 to 5.4.30 [`#1829`](https://github.com/Cecilapp/Cecil/pull/1829)
- chore(deps): bump symfony/serializer from 5.4.29 to 5.4.30 [`#1828`](https://github.com/Cecilapp/Cecil/pull/1828)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.36.0 to 3.37.1 [`#1827`](https://github.com/Cecilapp/Cecil/pull/1827)
- chore(deps): bump symfony/translation from 5.4.24 to 5.4.30 [`#1826`](https://github.com/Cecilapp/Cecil/pull/1826)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.35.1 to 3.36.0 [`#1825`](https://github.com/Cecilapp/Cecil/pull/1825)
- fix: Core::imageSizes method [`#1816`](https://github.com/Cecilapp/Cecil/pull/1816)
- fix: empty attribute in html filter [`#1824`](https://github.com/Cecilapp/Cecil/pull/1824)
- chore(deps): bump actions/setup-node from 3 to 4 [`#1823`](https://github.com/Cecilapp/Cecil/pull/1823)
- feat: enable pages path prefix for the main language [`#1822`](https://github.com/Cecilapp/Cecil/pull/1822)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.34.1 to 3.35.1 [`#1821`](https://github.com/Cecilapp/Cecil/pull/1821)
- refactor: better debug output for server watcher [`#1820`](https://github.com/Cecilapp/Cecil/pull/1820)
- docs: add welcoMattic as a contributor for doc, and bug [`#1819`](https://github.com/Cecilapp/Cecil/pull/1819)
- doc: add a `d()` Twig function call example [`#1818`](https://github.com/Cecilapp/Cecil/pull/1818)
- chore(deps-dev): bump phpstan/phpstan from 1.10.37 to 1.10.38 [`#1817`](https://github.com/Cecilapp/Cecil/pull/1817)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.34.0 to 3.34.1 [`#1815`](https://github.com/Cecilapp/Cecil/pull/1815)
- chore(deps): bump symfony/serializer from 5.4.28 to 5.4.29 [`#1814`](https://github.com/Cecilapp/Cecil/pull/1814)
- chore(deps-dev): bump phpstan/phpstan from 1.10.35 to 1.10.36 [`#1813`](https://github.com/Cecilapp/Cecil/pull/1813)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.30.0 to 3.34.0 [`#1812`](https://github.com/Cecilapp/Cecil/pull/1812)
- chore(deps): bump symfony/twig-bridge from 5.4.26 to 5.4.29 [`#1811`](https://github.com/Cecilapp/Cecil/pull/1811)
- chore(deps): bump symfony/var-dumper from 5.4.28 to 5.4.29 [`#1810`](https://github.com/Cecilapp/Cecil/pull/1810)
- chore(deps-dev): bump phpmd/phpmd from 2.14.0 to 2.14.1 [`#1809`](https://github.com/Cecilapp/Cecil/pull/1809)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.28.0 to 3.30.0 [`#1808`](https://github.com/Cecilapp/Cecil/pull/1808)
- chore(deps-dev): bump phpmd/phpmd from 2.13.0 to 2.14.0 [`#1807`](https://github.com/Cecilapp/Cecil/pull/1807)
- chore(deps): bump scssphp/scssphp from 1.11.0 to 1.11.1 [`#1806`](https://github.com/Cecilapp/Cecil/pull/1806)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.27.0 to 3.28.0 [`#1805`](https://github.com/Cecilapp/Cecil/pull/1805)
- feat: better responsive image handling [`#1804`](https://github.com/Cecilapp/Cecil/pull/1804)
- chore(deps-dev): bump phpunit/phpunit from 9.6.12 to 9.6.13 [`#1803`](https://github.com/Cecilapp/Cecil/pull/1803)
- docs: add ArnaudLigny as a contributor for projectManagement [`#1801`](https://github.com/Cecilapp/Cecil/pull/1801)
- docs: add ArnaudLigny as a contributor for bug, content, and 11 more [`#1800`](https://github.com/Cecilapp/Cecil/pull/1800)
- Apply fixes from StyleCI [`#1799`](https://github.com/Cecilapp/Cecil/pull/1799)
- Apply fixes from StyleCI [`#1798`](https://github.com/Cecilapp/Cecil/pull/1798)
- docs: add joevallender as a contributor for bug [`#1792`](https://github.com/Cecilapp/Cecil/pull/1792)
- docs: add FunkyM as a contributor for bug, code, and ideas [`#1793`](https://github.com/Cecilapp/Cecil/pull/1793)
- docs: add DirtyF as a contributor for doc, ideas, and 3 more [`#1794`](https://github.com/Cecilapp/Cecil/pull/1794)
- docs: add BackEndTea as a contributor for bug, and infra [`#1795`](https://github.com/Cecilapp/Cecil/pull/1795)
- docs: add ouuan as a contributor for security [`#1796`](https://github.com/Cecilapp/Cecil/pull/1796)
- docs: add jawira as a contributor for bug [`#1790`](https://github.com/Cecilapp/Cecil/pull/1790)
- docs: add magentix as a contributor for bug, and code [`#1789`](https://github.com/Cecilapp/Cecil/pull/1789)
- docs: add peter279k as a contributor for security, and code [`#1791`](https://github.com/Cecilapp/Cecil/pull/1791)
- docs: add benjaminhirsch as a contributor for bug, and code [`#1788`](https://github.com/Cecilapp/Cecil/pull/1788)
- docs: add ahnlak as a contributor for bug, code, and ideas [`#1787`](https://github.com/Cecilapp/Cecil/pull/1787)
- chore(deps): bump cocur/slugify from 4.4.0 to 4.5.0 [`#1785`](https://github.com/Cecilapp/Cecil/pull/1785)
- chore(deps-dev): bump phpunit/phpunit from 9.6.11 to 9.6.12 [`#1784`](https://github.com/Cecilapp/Cecil/pull/1784)
- chore(deps-dev): bump phpstan/phpstan from 1.10.33 to 1.10.34 [`#1783`](https://github.com/Cecilapp/Cecil/pull/1783)
- Fix security issues [`#1782`](https://github.com/Cecilapp/Cecil/pull/1782)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.26.0 to 3.26.1 [`#1781`](https://github.com/Cecilapp/Cecil/pull/1781)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.25.1 to 3.26.0 [`#1779`](https://github.com/Cecilapp/Cecil/pull/1779)
- chore(deps): bump actions/checkout from 3 to 4 [`#1778`](https://github.com/Cecilapp/Cecil/pull/1778)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.25.0 to 3.25.1 [`#1777`](https://github.com/Cecilapp/Cecil/pull/1777)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.24.0 to 3.25.0 [`#1776`](https://github.com/Cecilapp/Cecil/pull/1776)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.23.0 to 3.24.0 [`#1774`](https://github.com/Cecilapp/Cecil/pull/1774)
- chore(deps): bump symfony/process from 5.4.26 to 5.4.28 [`#1769`](https://github.com/Cecilapp/Cecil/pull/1769)
- chore(deps): bump symfony/serializer from 5.4.26 to 5.4.28 [`#1773`](https://github.com/Cecilapp/Cecil/pull/1773)
- chore(deps): bump symfony/var-dumper from 5.4.26 to 5.4.28 [`#1772`](https://github.com/Cecilapp/Cecil/pull/1772)
- chore(deps): bump symfony/console from 5.4.26 to 5.4.28 [`#1771`](https://github.com/Cecilapp/Cecil/pull/1771)
- chore(deps): bump twig/intl-extra from 3.7.0 to 3.7.1 [`#1770`](https://github.com/Cecilapp/Cecil/pull/1770)
- chore(deps): bump symfony/polyfill-intl-icu from 1.27.0 to 1.28.0 [`#1768`](https://github.com/Cecilapp/Cecil/pull/1768)
- chore(deps): bump twig/twig from 3.7.0 to 3.7.1 [`#1767`](https://github.com/Cecilapp/Cecil/pull/1767)
- chore(deps-dev): bump phpstan/phpstan from 1.10.30 to 1.10.32 [`#1766`](https://github.com/Cecilapp/Cecil/pull/1766)
- chore(deps-dev): bump phpstan/phpstan from 1.10.29 to 1.10.30 [`#1765`](https://github.com/Cecilapp/Cecil/pull/1765)
- fix: metatags and oembed [`#1764`](https://github.com/Cecilapp/Cecil/pull/1764)
- fix: metatags and embed templates [`#1763`](https://github.com/Cecilapp/Cecil/pull/1763)
- feat: video formats and embed layouts [`#1762`](https://github.com/Cecilapp/Cecil/pull/1762)
- feat: Get MP4 properties with `asset.video` [`#1761`](https://github.com/Cecilapp/Cecil/pull/1761)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.22.0 to 3.23.0 [`#1760`](https://github.com/Cecilapp/Cecil/pull/1760)
- chore(deps-dev): bump phpstan/phpstan from 1.10.28 to 1.10.29 [`#1759`](https://github.com/Cecilapp/Cecil/pull/1759)
- chore(deps): bump benjaminhoegh/parsedown-toc from 1.4.3 to 1.5 [`#1758`](https://github.com/Cecilapp/Cecil/pull/1758)
- chore(deps-dev): bump phpstan/phpstan from 1.10.27 to 1.10.28 [`#1757`](https://github.com/Cecilapp/Cecil/pull/1757)
- chore(deps): bump cocur/slugify from 4.3.0 to 4.4.0 [`#1756`](https://github.com/Cecilapp/Cecil/pull/1756)
- chore(deps-dev): bump phpstan/phpstan from 1.10.26 to 1.10.27 [`#1755`](https://github.com/Cecilapp/Cecil/pull/1755)
- chore(deps): bump jaywcjlove/changelog-generator from 1.9.4 to 1.9.5 [`#1754`](https://github.com/Cecilapp/Cecil/pull/1754)
- chore(deps): bump jaywcjlove/changelog-generator from 1.9.3 to 1.9.4 [`#1753`](https://github.com/Cecilapp/Cecil/pull/1753)
- chore(deps): bump symfony/process from 5.4.24 to 5.4.26 [`#1747`](https://github.com/Cecilapp/Cecil/pull/1747)
- chore(deps): bump symfony/var-dumper from 5.4.25 to 5.4.26 [`#1752`](https://github.com/Cecilapp/Cecil/pull/1752)
- chore(deps): bump symfony/finder from 5.4.21 to 5.4.27 [`#1751`](https://github.com/Cecilapp/Cecil/pull/1751)
- chore(deps): bump symfony/serializer from 5.4.25 to 5.4.26 [`#1750`](https://github.com/Cecilapp/Cecil/pull/1750)
- chore(deps): bump symfony/config from 5.4.21 to 5.4.26 [`#1749`](https://github.com/Cecilapp/Cecil/pull/1749)
- chore(deps): bump symfony/console from 5.4.24 to 5.4.26 [`#1748`](https://github.com/Cecilapp/Cecil/pull/1748)
- chore(deps): bump symfony/property-access from 5.4.22 to 5.4.26 [`#1746`](https://github.com/Cecilapp/Cecil/pull/1746)
- chore(deps): bump symfony/twig-bridge from 5.4.22 to 5.4.26 [`#1745`](https://github.com/Cecilapp/Cecil/pull/1745)
- chore(deps): bump spatie/image-optimizer from 1.7.0 to 1.7.1 [`#1744`](https://github.com/Cecilapp/Cecil/pull/1744)
- chore(deps): bump twig/twig from 3.6.1 to 3.7.0 [`#1743`](https://github.com/Cecilapp/Cecil/pull/1743)
- chore(deps): bump spatie/image-optimizer from 1.6.4 to 1.7.0 [`#1741`](https://github.com/Cecilapp/Cecil/pull/1741)
- chore(deps-dev): bump phpstan/phpstan from 1.10.25 to 1.10.26 [`#1740`](https://github.com/Cecilapp/Cecil/pull/1740)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.21.0 to 3.22.0 [`#1739`](https://github.com/Cecilapp/Cecil/pull/1739)
- chore(deps): bump jaywcjlove/changelog-generator from 1.9.2 to 1.9.3 [`#1738`](https://github.com/Cecilapp/Cecil/pull/1738)
- chore(deps-dev): bump phpunit/phpunit from 9.6.9 to 9.6.10 [`#1737`](https://github.com/Cecilapp/Cecil/pull/1737)
- chore(deps-dev): bump phpstan/phpstan from 1.10.24 to 1.10.25 [`#1736`](https://github.com/Cecilapp/Cecil/pull/1736)
- chore(deps-dev): bump phpstan/phpstan from 1.10.23 to 1.10.24 [`#1735`](https://github.com/Cecilapp/Cecil/pull/1735)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.20.0 to 3.21.0 [`#1734`](https://github.com/Cecilapp/Cecil/pull/1734)
- chore(deps): bump dependabot/fetch-metadata from 1.5.1 to 1.6.0 [`#1731`](https://github.com/Cecilapp/Cecil/pull/1731)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.19.2 to 3.20.0 [`#1730`](https://github.com/Cecilapp/Cecil/pull/1730)
- chore(deps): bump symfony/filesystem from 5.4.23 to 5.4.25 [`#1728`](https://github.com/Cecilapp/Cecil/pull/1728)
- chore(deps): bump symfony/serializer from 5.4.24 to 5.4.25 [`#1727`](https://github.com/Cecilapp/Cecil/pull/1727)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.18.0 to 3.19.2 [`#1726`](https://github.com/Cecilapp/Cecil/pull/1726)
- chore(deps): bump jaywcjlove/changelog-generator from 1.9.1 to 1.9.2 [`#1724`](https://github.com/Cecilapp/Cecil/pull/1724)
- chore(deps-dev): bump phpstan/phpstan from 1.10.19 to 1.10.20 [`#1723`](https://github.com/Cecilapp/Cecil/pull/1723)
- feat: better default templates [`#1722`](https://github.com/Cecilapp/Cecil/pull/1722)
- chore(deps): bump jaywcjlove/changelog-generator from 1.7.0 to 1.9.1 [`#1721`](https://github.com/Cecilapp/Cecil/pull/1721)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.17.0 to 3.18.0 [`#1720`](https://github.com/Cecilapp/Cecil/pull/1720)
- chore(deps-dev): bump phpstan/phpstan from 1.10.18 to 1.10.19 [`#1719`](https://github.com/Cecilapp/Cecil/pull/1719)
- chore(deps): bump jaywcjlove/changelog-generator from 1.6.4 to 1.7.0 [`#1718`](https://github.com/Cecilapp/Cecil/pull/1718)
- chore(deps-dev): bump phpunit/phpunit from 9.6.8 to 9.6.9 [`#1716`](https://github.com/Cecilapp/Cecil/pull/1716)
- chore(deps): bump twig/twig from 3.6.0 to 3.6.1 [`#1715`](https://github.com/Cecilapp/Cecil/pull/1715)
- chore(deps): bump matthiasmullie/minify from 1.3.70 to 1.3.71 [`#1714`](https://github.com/Cecilapp/Cecil/pull/1714)
- chore(deps-dev): bump phpstan/phpstan from 1.10.16 to 1.10.18 [`#1713`](https://github.com/Cecilapp/Cecil/pull/1713)
- chore(deps-dev): bump phpstan/phpstan from 1.10.15 to 1.10.16 [`#1712`](https://github.com/Cecilapp/Cecil/pull/1712)
- feat: add i18n support to taxonomy [`#1711`](https://github.com/Cecilapp/Cecil/pull/1711)
- chore(deps): bump symfony/translation from 5.4.22 to 5.4.24 [`#1710`](https://github.com/Cecilapp/Cecil/pull/1710)
- chore(deps): bump symfony/console from 5.4.23 to 5.4.24 [`#1709`](https://github.com/Cecilapp/Cecil/pull/1709)
- chore(deps-dev): bump symfony/var-dumper from 5.4.23 to 5.4.24 [`#1707`](https://github.com/Cecilapp/Cecil/pull/1707)
- chore(deps): bump wapmorgan/mp3info from 0.0.8 to 0.0.10 [`#1706`](https://github.com/Cecilapp/Cecil/pull/1706)
- chore(deps): bump symfony/process from 5.4.23 to 5.4.24 [`#1705`](https://github.com/Cecilapp/Cecil/pull/1705)
- chore(deps): bump dependabot/fetch-metadata from 1.5.0 to 1.5.1 [`#1702`](https://github.com/Cecilapp/Cecil/pull/1702)
- feat: enhances timing info [`#1701`](https://github.com/Cecilapp/Cecil/pull/1701)
- chore(deps): bump dependabot/fetch-metadata from 1.4.0 to 1.5.0 [`#1700`](https://github.com/Cecilapp/Cecil/pull/1700)
- refactor: ID of localized pages [`#1698`](https://github.com/Cecilapp/Cecil/pull/1698)
- perf: native_function_invocation [`#1697`](https://github.com/Cecilapp/Cecil/pull/1697)
- feat: enhances pagination [`#1696`](https://github.com/Cecilapp/Cecil/pull/1696)
- chore(deps-dev): bump phpunit/phpunit from 9.6.7 to 9.6.8 [`#1693`](https://github.com/Cecilapp/Cecil/pull/1693)
- chore(deps-dev): bump phpstan/phpstan from 1.10.14 to 1.10.15 [`#1692`](https://github.com/Cecilapp/Cecil/pull/1692)
- refactor: drop support of PHP 7.x [`607d9d6`](https://github.com/Cecilapp/Cecil/commit/607d9d62433f6bb4dd264f16fe376b4acc003492)
- chore: update deps [`9c702ee`](https://github.com/Cecilapp/Cecil/commit/9c702ee1794c1a32095e08f5b350dbdf5254d9e1)
- fix: dependencies [`874bd8a`](https://github.com/Cecilapp/Cecil/commit/874bd8a353677f0ee89bee2593943d738bcfad40)
- doc: update configuration [`e97cb5c`](https://github.com/Cecilapp/Cecil/commit/e97cb5ce7a3230f6fb3da51b1434ee671367e36e)
- Update .all-contributorsrc [`13726fa`](https://github.com/Cecilapp/Cecil/commit/13726fa41621d155a65ab4a8b751ed3c01208cf1)
- Create authoring-content.md [`d110863`](https://github.com/Cecilapp/Cecil/commit/d110863e910c0d92c7e964191c81b8b31e01c530)
- WIP [`0e2dc22`](https://github.com/Cecilapp/Cecil/commit/0e2dc2228a177ffb1470eab650e869dacd59749d)
- refactor: move "paths" config to "pages:paths" [`5464852`](https://github.com/Cecilapp/Cecil/commit/54648527d6aa1d2c9ee235df4fe51d52c1654ed1)
- Delete markdown.md [`9377e9b`](https://github.com/Cecilapp/Cecil/commit/9377e9bac07bfe8a1763ab217f24db8135736fb6)
- chore: update deps [`9cb480c`](https://github.com/Cecilapp/Cecil/commit/9cb480c0e6d1890ef94469b42f43344a35d13206)
- refactor: enhances code [`2dc7638`](https://github.com/Cecilapp/Cecil/commit/2dc7638c245319be8998646d5820ffc51b026dfc)
- chore: update deps [`1676d5c`](https://github.com/Cecilapp/Cecil/commit/1676d5cfad3db8db8984588185e9a0f7c29df835)
- refactor: skeleton templates [`c25b446`](https://github.com/Cecilapp/Cecil/commit/c25b446dd9595803fc3b62ad9983e8a84c196a92)
- chore: update deps [`be9e679`](https://github.com/Cecilapp/Cecil/commit/be9e679689f97130c0971bf5ba7c407c8bf96d99)
- refactor: switch to PHP Enum [`a614957`](https://github.com/Cecilapp/Cecil/commit/a6149571c89b4d2e0292c5992d53a0f0fe1c295c)
- chore: update deps [`98172c0`](https://github.com/Cecilapp/Cecil/commit/98172c003b0554d9fe31aae0a3fd12e2fc557ca9)
- chore: update deps [`e142e89`](https://github.com/Cecilapp/Cecil/commit/e142e89ec3c3716598982b1a1f961f1e642086f5)
- chore: update deps [`b44f88f`](https://github.com/Cecilapp/Cecil/commit/b44f88f401a04db0d78bd24d4c31f9691334f15e)
- refactor: show content command [`7e2a365`](https://github.com/Cecilapp/Cecil/commit/7e2a36526eba9b7f37e330da91ee0bb962d63a06)
- doc: update language configuration [`1fb30c7`](https://github.com/Cecilapp/Cecil/commit/1fb30c791be0c52a6c56d766a40f9aba25c1d329)
- doc: enhances debug mode and template functions [`3e97851`](https://github.com/Cecilapp/Cecil/commit/3e97851f6a599fa536c1e52916ec0943e36e4058)
- fix: oembed template [`827aa7b`](https://github.com/Cecilapp/Cecil/commit/827aa7b1e89f6ef33ff8371f78fd760bc547c7f4)
- Update contributors template.md [`1022a61`](https://github.com/Cecilapp/Cecil/commit/1022a61ca3e391acb76d56bd1bf1c69e06c4e487)
- test: update fixtures [`fa12a43`](https://github.com/Cecilapp/Cecil/commit/fa12a432b2a5b7f34e1e67a7951182f12e2d28b2)
- fix: pagination sorting [`0934f5c`](https://github.com/Cecilapp/Cecil/commit/0934f5c8604a6d4e4e755b4cd58f2a3169be8fbc)
- test: fixtures translation [`496bcea`](https://github.com/Cecilapp/Cecil/commit/496bceabcc495c7d0b5f5c0145c5afd950ccd634)
- chore: update (and fix) dependencies [`76ae68f`](https://github.com/Cecilapp/Cecil/commit/76ae68f1de01ed3ca2fabd1473f2920d85a9f2ee)
- chore: update deps [`33af415`](https://github.com/Cecilapp/Cecil/commit/33af415859bf7fa56e0352a57379f76e81551ea1)
- feat: new dump function [`24f848a`](https://github.com/Cecilapp/Cecil/commit/24f848a8ffc2546ac61d0d9e5391c092859e792a)
- dump [`7cdb95c`](https://github.com/Cecilapp/Cecil/commit/7cdb95c78c5b5039d1daf117121fb17a85b200e8)
- chore: update deps [`8edcdf6`](https://github.com/Cecilapp/Cecil/commit/8edcdf6d11456063db953ca58b75b8710c227e17)
- refactor: update Box config [`f5ea596`](https://github.com/Cecilapp/Cecil/commit/f5ea596d91ce0a3a192e01412972e63c94812230)
- refactor: enhances show:config command [`46ba40e`](https://github.com/Cecilapp/Cecil/commit/46ba40efd4f4a8c1239c74a170f83e6bd12e0b46)
- doc: minor update about paginator [`25e6ded`](https://github.com/Cecilapp/Cecil/commit/25e6ded512f6ca1df3342efeac8e3febfd95eaa8)
- WIP [`acd9673`](https://github.com/Cecilapp/Cecil/commit/acd96733ec12bbe0ce8e5c92895e6b44a82fe75b)
- refactor: update CI config about PHP 8.1 [`0600dc2`](https://github.com/Cecilapp/Cecil/commit/0600dc2e8bd40e76e258c7dbce4b85444a2b1db0)
- chore: update deps [`6356dc3`](https://github.com/Cecilapp/Cecil/commit/6356dc34190877dbbbd27de63e54680c8574b6f6)
- chore: update deps [`90a02ee`](https://github.com/Cecilapp/Cecil/commit/90a02eebec9b169765b45c61aa8eda11bb1f09cf)
- chore: update deps [`8b2ca3b`](https://github.com/Cecilapp/Cecil/commit/8b2ca3b9cc3100ed612d73e909a263c437d67561)
- fix: url() function language [`4cf5460`](https://github.com/Cecilapp/Cecil/commit/4cf5460304df8fc57671d2b1c4c9d850603d5ec0)
- chore: update deps [`fe390db`](https://github.com/Cecilapp/Cecil/commit/fe390dbceac458dcd80e7f7476117f38980b2d66)
- chore: update deps [`1374e27`](https://github.com/Cecilapp/Cecil/commit/1374e27a6301e0254691205df40c5f61505188fd)
- doc: minor updates [`c4e588d`](https://github.com/Cecilapp/Cecil/commit/c4e588db5d503f50eed64a325d8d1697273aa6e3)
- refactor: cleaning code [`d79787f`](https://github.com/Cecilapp/Cecil/commit/d79787f184be4da5db07b3a8710e48d430d1abcf)
- chore: update deps [`f527d34`](https://github.com/Cecilapp/Cecil/commit/f527d3401660d69e0228f65f5fd43ac540013d07)
- doc: cleaning templates [`b301edd`](https://github.com/Cecilapp/Cecil/commit/b301edd663ef5658868ba30cf3086a3c0e085c86)
- chore: update deps [`6016045`](https://github.com/Cecilapp/Cecil/commit/6016045265ffee177a29ef1d2c5a252c5ac6a3d0)
- Update .styleci.yml [`4999e63`](https://github.com/Cecilapp/Cecil/commit/4999e636696d9ebaab72492891197a31d94a694e)
- fix: show:content command [`9bd526c`](https://github.com/Cecilapp/Cecil/commit/9bd526cd606a79d6badada2c31a3005e5790754b)
- Update test.yml [`0a7d5a6`](https://github.com/Cecilapp/Cecil/commit/0a7d5a66bbd93ec5f72f56977ce3cb2217ba0ac3)
- feat: custom template for homepage [`814daa5`](https://github.com/Cecilapp/Cecil/commit/814daa587969b2594a01fc83113343c339886d9a)
- chore: update deps [`487484e`](https://github.com/Cecilapp/Cecil/commit/487484ef214c9bfbecf1321e3b056796fcc436db)
- chore: fix deps [`1adb67b`](https://github.com/Cecilapp/Cecil/commit/1adb67b20cc6ebed30ca9c75dcf824893755aaed)
- fix: JSON-LD template [`136117f`](https://github.com/Cecilapp/Cecil/commit/136117f5f97d97096b3c7dab186508120ac50579)
- Update assets.html.twig [`f9dca35`](https://github.com/Cecilapp/Cecil/commit/f9dca356d69e3f6010760b67f49a9bdcfc37da5e)
- Update test.yml [`27736d3`](https://github.com/Cecilapp/Cecil/commit/27736d3408c6c09e08b6427bde7fe9168df312ac)
- chore: update deps [`8abb495`](https://github.com/Cecilapp/Cecil/commit/8abb495a5c5a5e957a32402f9e9fa740d60156fe)
- chore: update deps [`1a4084f`](https://github.com/Cecilapp/Cecil/commit/1a4084f67d5af6c2830b61067f1269753e2e0694)
- docs: details about file prefix [`63abce8`](https://github.com/Cecilapp/Cecil/commit/63abce8016e8c944486bdd295b90d49fcc288f45)
- chore: cleaning code [`da2e8eb`](https://github.com/Cecilapp/Cecil/commit/da2e8eb998a61832c96c7f08564d05542a9cd820)
- chore: update Markdown files [`e145738`](https://github.com/Cecilapp/Cecil/commit/e145738a721e789eb93862bb1cdb1560b3c3c130)
- fix: default layouts [`089f862`](https://github.com/Cecilapp/Cecil/commit/089f86204333396994a4d2ae5d033f81705cf29b)
- feat: create beta brew tap [`7de1aa9`](https://github.com/Cecilapp/Cecil/commit/7de1aa9ff5afbe345520c47fe0ea9b66ab23a9c2)
- fix: languages filter and check [`37a2fde`](https://github.com/Cecilapp/Cecil/commit/37a2fde2ef4de4879876b0b9b924273e5499afb9)
- docs: minor update of File Prefix [`16c2793`](https://github.com/Cecilapp/Cecil/commit/16c279393e5140e4955f170ceaf1d7b1e82ad242)
- Create SECURITY.md [`f2c394c`](https://github.com/Cecilapp/Cecil/commit/f2c394caaed9a9f269d54fc91b88738c6a016ca3)
- fix: live reload script injection [`2952dca`](https://github.com/Cecilapp/Cecil/commit/2952dcaf7bbf5a96ad6a0d3396adf19debf22fee)
- chore: update deps [`6c187df`](https://github.com/Cecilapp/Cecil/commit/6c187dfbc343f81c34a40beab0e7c61fab20cd4c)
- chore: update deps [`b31a152`](https://github.com/Cecilapp/Cecil/commit/b31a1526a05effb908f02d16a108230986d09152)
- Update README.md [`da81f01`](https://github.com/Cecilapp/Cecil/commit/da81f011546028b46004f27d9fd8571f986d7299)
- chore: update deps [`c575808`](https://github.com/Cecilapp/Cecil/commit/c57580871bd53406b20c9c2b50bc4f95b28c757c)
- docs: update asset options [`d60cbad`](https://github.com/Cecilapp/Cecil/commit/d60cbad9ea1336ae81561416fbde552c11bc7111)
- fix: metatags and embeded data [`0efae89`](https://github.com/Cecilapp/Cecil/commit/0efae89026110dbfc85021da416ce6bf4c4ac478)
- refactor: better code comments [`47e97b6`](https://github.com/Cecilapp/Cecil/commit/47e97b6cf9607c1b37b36f1f68408f6393198c1c)
- chore: update deps [`a7c09c2`](https://github.com/Cecilapp/Cecil/commit/a7c09c295a064bd41b88abd155c9c8c3ba243196)
- Update config.yml [`16bb68c`](https://github.com/Cecilapp/Cecil/commit/16bb68cfc142750e1feeb4a3818d3ee26e5b151b)
- chore: update deps [`4bcd73d`](https://github.com/Cecilapp/Cecil/commit/4bcd73d20e32523cce3e3bf19ed174e1385976ab)
- fix: `site.page` variable if multilingual is false [`9c61ed3`](https://github.com/Cecilapp/Cecil/commit/9c61ed335b6a8612ca889dcebc686fdc36b60188)
- chore: update deps [`59ab175`](https://github.com/Cecilapp/Cecil/commit/59ab17501a3896eb75e3451d958966a6be355097)
- Create .styleci.yml [`35ab637`](https://github.com/Cecilapp/Cecil/commit/35ab6375ba32216b1ba0c84f6355d189f798dd92)
- fix: JSON-LD title and image [`21f650f`](https://github.com/Cecilapp/Cecil/commit/21f650f1649b0ab23c07f0e3a663d3c585d400db)
- refactor: default templates [`be7f21e`](https://github.com/Cecilapp/Cecil/commit/be7f21eb7513d3e5f98c295d8c122b4d0f1c0be8)
- chore: update deps [`673848e`](https://github.com/Cecilapp/Cecil/commit/673848e48432558b3763899c578f1e8e79ee1017)
- chore: update deps [`f2fc114`](https://github.com/Cecilapp/Cecil/commit/f2fc114311d67078efa5b62b52d8a681561de4fe)
- chore: update deps [`a3855a8`](https://github.com/Cecilapp/Cecil/commit/a3855a89fe2ec80cf5805f82cae2d7e10a4af919)
- refactor: better code [`c0ce4b7`](https://github.com/Cecilapp/Cecil/commit/c0ce4b704e5270312ab91adc2f07c942659bb7cf)
- fix: a taxonomy page should not be a section [`639a308`](https://github.com/Cecilapp/Cecil/commit/639a3087e883cf82a51bec180d0e346b5dff7351)
- refactor: "fallback" Layout method become "lookup" [`43c80dd`](https://github.com/Cecilapp/Cecil/commit/43c80dd073bce896abef790d8301c06122075828)
- fix: error when trying to print Page in template [`ee97492`](https://github.com/Cecilapp/Cecil/commit/ee97492aad71d376bdaeb05659053e52af6e271c)
- chore: update deps [`0c256a2`](https://github.com/Cecilapp/Cecil/commit/0c256a227a1c0741ee786bdacf86d4483460c5ed)
- chore: update deps [`767180f`](https://github.com/Cecilapp/Cecil/commit/767180fc13a7d83380cc3abff7f5b923f35b2720)
- fix: default layout CSS [`a5a2156`](https://github.com/Cecilapp/Cecil/commit/a5a21564033a900654b4b9994fedb1a99659c96e)
- chore: update deps [`f91c28d`](https://github.com/Cecilapp/Cecil/commit/f91c28dcc81031024fba4ec264ba4a27d8795dd0)
- chore: update deps [`f963d1a`](https://github.com/Cecilapp/Cecil/commit/f963d1a53d1672712b2e121ce161bb9514ee31b8)
- chore: update deps [`2f90105`](https://github.com/Cecilapp/Cecil/commit/2f90105d065e5c24f945886496e9f9f0c0dbf034)
- fix: date format for localizeddate [`fa52e59`](https://github.com/Cecilapp/Cecil/commit/fa52e59b9c5c38e228ef81fa61e3cfe3c257983f)
- chore: update deps [`2956f3d`](https://github.com/Cecilapp/Cecil/commit/2956f3da3bd399fba9a7efc86bd1ef5bc9587da7)
- feat: add SVG format support CDN Image [`1a3e5db`](https://github.com/Cecilapp/Cecil/commit/1a3e5db2cdbea0e158f8aa0d30e86b3380ec99df)
- fix: console debug mode [`bba6992`](https://github.com/Cecilapp/Cecil/commit/bba699238635194d8d10d0b353510955bc3886a2)
- fix: GitHub CI config [`68f891c`](https://github.com/Cecilapp/Cecil/commit/68f891c0520f3f3bd7abefd1572b0d340bfa55d4)
- fix: config paths [`9220e04`](https://github.com/Cecilapp/Cecil/commit/9220e04d4303b77c268f50eca434f7fef5bbf2a9)
- doc: update configuration [`64b9a45`](https://github.com/Cecilapp/Cecil/commit/64b9a45860be86c28de7e14afa81d85e934a5631)
- doc: fix `site.page` [`35e27a5`](https://github.com/Cecilapp/Cecil/commit/35e27a5d50d1910d230303c10ab42bc8b080c659)
- chore: update deps [`9150907`](https://github.com/Cecilapp/Cecil/commit/9150907e7f5a94c657342cdffec01ce96bbcf74b)
- refactor: better cache clear logs [`1d68769`](https://github.com/Cecilapp/Cecil/commit/1d687699278370615b58400e8f6f3c34ee0610ec)
- chore: update translation file [`c3946e4`](https://github.com/Cecilapp/Cecil/commit/c3946e48c25b94cb71c52031772a5001dc605b8e)
- Update phpunit.xml.dist [`b2259b8`](https://github.com/Cecilapp/Cecil/commit/b2259b8cb8687afc42205df00ec4847ea4e3043a)
- fix: should not preload OG image [`5e42bdd`](https://github.com/Cecilapp/Cecil/commit/5e42bdd54f112248f19f5e6e6060b74bfc7de939)
- fix: alternates feed link [`cf257a6`](https://github.com/Cecilapp/Cecil/commit/cf257a62b742fc2a0b4003da061d24fc296297bc)
- fix: do not converts SVG to WebP [`cf1047b`](https://github.com/Cecilapp/Cecil/commit/cf1047bc5c5058c18497afee0a0806b0020d0b53)
- fix: getIdWithoutLang() [`34ad8f4`](https://github.com/Cecilapp/Cecil/commit/34ad8f45a5200df06d783669bf3d98431408aca5)
- fix: Asset find file [`db214c7`](https://github.com/Cecilapp/Cecil/commit/db214c75c645d44012866d17842231aa6d3811ed)
- Update composer.json [`45a898d`](https://github.com/Cecilapp/Cecil/commit/45a898de58eca2960deee8229b9aacefe564e9e4)
- test: enhance fixtures [`ddc0f84`](https://github.com/Cecilapp/Cecil/commit/ddc0f84b2b2779a6bc52f2d13794bc148a271c7f)
- fix: prevent Box double requirement check [`e02f135`](https://github.com/Cecilapp/Cecil/commit/e02f13595d43eba1842f4a713640b85d2669dc3d)
- doc: add links to configuration page [`ad90fa9`](https://github.com/Cecilapp/Cecil/commit/ad90fa920831a6e9bc187146bdd54bcc97df8987)
- chore: try to support PHP 8.2 [`1c265af`](https://github.com/Cecilapp/Cecil/commit/1c265af14a6bd63077d8dcea3a5189ca457781f3)
- docs: fix CONTRIBUTING.md [`34fa42f`](https://github.com/Cecilapp/Cecil/commit/34fa42f0c933e99b432d86dd12ad33bd2617269d)
- feat: block to extend feeds [`4b0bd9d`](https://github.com/Cecilapp/Cecil/commit/4b0bd9dc3b1af72b8e8f827106e95711747e75b4)
- fix: JSON-LD template [`e811846`](https://github.com/Cecilapp/Cecil/commit/e8118463f7d2b50a986e0eb628679415ca868f88)
- feat: option to disable default metatag image [`47c729d`](https://github.com/Cecilapp/Cecil/commit/47c729d2f47610a0c5a72e80928afd6df03fd55f)
- Update composer.lock [`6605f11`](https://github.com/Cecilapp/Cecil/commit/6605f11aceea5643ace8b03d115d110a8fc24f47)
- Update composer.lock [`3da4f20`](https://github.com/Cecilapp/Cecil/commit/3da4f208cdd0064fa839fcce78f2ab76f11381d8)
- fix: try to fix deps conflict with PsrExt [`e282d44`](https://github.com/Cecilapp/Cecil/commit/e282d443df47620e6335a2a42caafa0c2117c1e1)
- fix: d() function without arg [`e1404db`](https://github.com/Cecilapp/Cecil/commit/e1404dbdb392c82c805530fe30c34d22ae875aa4)
- feat: support menu entry in `url()` [`c5e2692`](https://github.com/Cecilapp/Cecil/commit/c5e269272d4f873e7c162a3f0813f77bfcb63386)
- chore: update markdownlint action [`3f6036a`](https://github.com/Cecilapp/Cecil/commit/3f6036a11dcefcc7fd78520383e1a43780a0e6f7)
- Update README.md [`165df8f`](https://github.com/Cecilapp/Cecil/commit/165df8f3022c2d41fea36c9297d99939ac54dec9)
- fix: iframe video poster [`ce6865b`](https://github.com/Cecilapp/Cecil/commit/ce6865b881fa3216c0fd9e76fe0bf1df12f85f47)
- docs: add asset.video [`d78f9f3`](https://github.com/Cecilapp/Cecil/commit/d78f9f31dbb3c8114caceaffdbb81285f61c94d0)
- Update README.md [`55fb3ec`](https://github.com/Cecilapp/Cecil/commit/55fb3ec75b239e07388874df7b2a59af2dc721ca)
- refactor: cleaning code [`7de0064`](https://github.com/Cecilapp/Cecil/commit/7de00642d36d1d63a2545677a643927ac29feada)
- refactor: canonicalize joinPath [`6f762d8`](https://github.com/Cecilapp/Cecil/commit/6f762d83cfdad712025b4c530e5ea2996c7b8acc)
- fix: remove URL double language prefix [`ff85873`](https://github.com/Cecilapp/Cecil/commit/ff85873fb0987c68f6d14f8d7a523dd2433eadab)
- chore: update release changelog [`da797a5`](https://github.com/Cecilapp/Cecil/commit/da797a56fb8c6d62503a56752a15b68459367f18)
- fix: responsive image handling [`41cffa7`](https://github.com/Cecilapp/Cecil/commit/41cffa720558d97b1495058a33493c5650c69c57)
- chore: update deps [`7bbfb03`](https://github.com/Cecilapp/Cecil/commit/7bbfb039d31aee48d58d380ae827f0469d5c21ff)
- docs: update SECURITY.md [`02c9953`](https://github.com/Cecilapp/Cecil/commit/02c995342d4f352eae5b778c6d048c310c317073)
- feat: add rel="me" links in metatags template [`bdd8fd4`](https://github.com/Cecilapp/Cecil/commit/bdd8fd4460d45b0ee649a6e96beda3778574a009)
- fix: page.filepath if virtual page [`d3e2790`](https://github.com/Cecilapp/Cecil/commit/d3e27901db1c0bcc3ef6a114da93206cbe22b0d6)
- chore: update skeleton about page [`2c8862f`](https://github.com/Cecilapp/Cecil/commit/2c8862f27ef1eeb4f3a5b54b445c45efc6b57a53)
- fix: site.page [`f2b2914`](https://github.com/Cecilapp/Cecil/commit/f2b2914b0a0a65b5a86fff7d0d22b124d0b05511)
- Update assets.html.twig [`827b400`](https://github.com/Cecilapp/Cecil/commit/827b400d01f72ee6be00dec66225eac5cd6545d2)
- fix: metatags favicon asset [`abead7c`](https://github.com/Cecilapp/Cecil/commit/abead7c8fe297095e3f44d3b6b57da69d493c3c0)
- Update AbstractCommand.php [`73b7696`](https://github.com/Cecilapp/Cecil/commit/73b76968a30b701dcf571968d24ff565b9632ad2)
- Revert "Update composer.json" [`1a11ed1`](https://github.com/Cecilapp/Cecil/commit/1a11ed17d0c3a3a230f753f7273bfb03a1aec8d0)
- Update composer.json [`38390a4`](https://github.com/Cecilapp/Cecil/commit/38390a4ded4cb2f632c9cc209f0e6e0f6db67564)
- Update test.yml [`08827a9`](https://github.com/Cecilapp/Cecil/commit/08827a9ce83bdfd311dd5914b4f5419a5de86279)
- Update composer.json [`7605020`](https://github.com/Cecilapp/Cecil/commit/7605020fa724a5bbe51c7d7c096bda64ca88a124)
- feat: add "lastmod" variable (=updated) [`cbd6d60`](https://github.com/Cecilapp/Cecil/commit/cbd6d60f38b728cdca6441b4ca2fcdb137c45251)
- Update Page 1.md [`94490d4`](https://github.com/Cecilapp/Cecil/commit/94490d4b0712199f89d859128776edde363f9bc1)
- fix: do not remove section of excluded pages [`5fa069a`](https://github.com/Cecilapp/Cecil/commit/5fa069ace326e6be9d1aac7119caf5b0115d6431)
- refactor: clean code [`218aa40`](https://github.com/Cecilapp/Cecil/commit/218aa401b26c86b8f3740945088142f1ea7a04f3)
- Update release.yml [`addecfc`](https://github.com/Cecilapp/Cecil/commit/addecfc9db5a05ded8ea05ac9768f170163326c3)
- Update test.yml [`5bad243`](https://github.com/Cecilapp/Cecil/commit/5bad243dcb01fcb5b6c279e6756125650f69ccde)
- Update test.yml [`262fdd9`](https://github.com/Cecilapp/Cecil/commit/262fdd9e8d7b86abf451bf86650bfa311b0900df)
- Update test.yml [`9b567fd`](https://github.com/Cecilapp/Cecil/commit/9b567fd58d8caad7b4e639e287c35d0056f8ca4b)
- Update test.yml [`3e01186`](https://github.com/Cecilapp/Cecil/commit/3e0118626900322a721e0c7f68e0b5c33bba9f0a)
- Update composer.lock [`8d5dfc7`](https://github.com/Cecilapp/Cecil/commit/8d5dfc71c6dda28a0b2c8a3a9fd91625b7ff406e)
- Update Util.php [`5846199`](https://github.com/Cecilapp/Cecil/commit/5846199546d77c7c334c9715488625d630b93bfd)
- fix: section pages navigation [`e356512`](https://github.com/Cecilapp/Cecil/commit/e356512b6c47937d96bbca3fbdd92fba043def76)
- fix: server watcher [`393af9e`](https://github.com/Cecilapp/Cecil/commit/393af9edbe4ed3ea0a00a8a9abc6da9182afe78c)
- chore: update all-contributors config [`ffa912f`](https://github.com/Cecilapp/Cecil/commit/ffa912f6ef4bd8e3faba005e9bcf214131daf1dd)
- fix: responsive image handling [`646167a`](https://github.com/Cecilapp/Cecil/commit/646167a2666d29288160c8c3c0fc8a0762931b77)
- fix: Codacy badge [`c86ec8f`](https://github.com/Cecilapp/Cecil/commit/c86ec8ffce4ac065e4fc7e15284dbc05b8c82cd6)
- fix: coveralls download link [`b5916eb`](https://github.com/Cecilapp/Cecil/commit/b5916eba60664c8e456f81533e6c96ac21daf4ba)
- Update SECURITY.md [`d7d2b6e`](https://github.com/Cecilapp/Cecil/commit/d7d2b6ed296e7cf6ecddb561d2d4cf21114ec8b3)
- feat: option to override author in metatags [`ec4a2b0`](https://github.com/Cecilapp/Cecil/commit/ec4a2b06200dd038fd32a4d765a66b2c126072e0)
- fix: metatags OG video type [`803fff6`](https://github.com/Cecilapp/Cecil/commit/803fff61e97b4e76cbdfb7f4da566cbdef4d86be)
- refactor: clean code [`3bc85fd`](https://github.com/Cecilapp/Cecil/commit/3bc85fd2c225724a3b4d81fabc0fed0d3954f5ec)
- fix: alternate feed link title [`449d06c`](https://github.com/Cecilapp/Cecil/commit/449d06c5750fb48de6b15dfa2b6274750e0e9d53)
- chore: fix code comment [`3db37e4`](https://github.com/Cecilapp/Cecil/commit/3db37e4360d1cd83f28371aa26453491ba081c1d)
- Update markdown.md [`1edbdb2`](https://github.com/Cecilapp/Cecil/commit/1edbdb2ff6ce79f63c1e8479ea374fc8dd5e98ee)
- fix: command `pages` argument parsing [`1b4e9d9`](https://github.com/Cecilapp/Cecil/commit/1b4e9d9870b92ea00cd7460a605f0f63df3cf2a4)
- fix: Google Fonts hack extension [`4578df4`](https://github.com/Cecilapp/Cecil/commit/4578df4eac4b1454524fc79e2231751dd9b0c308)
- chore: add "code" script [`3120c05`](https://github.com/Cecilapp/Cecil/commit/3120c0506029335fc648d82cdcebd8acfeaf79a5)
- Update phpunit.xml.dist [`a9e9336`](https://github.com/Cecilapp/Cecil/commit/a9e9336618f467a969b8d0dee2bc24ee262ac24c)
- refactor: enhances code [`cfa8566`](https://github.com/Cecilapp/Cecil/commit/cfa85663646df501cda53fb4a08545b1cd0ba2de)
- chore: update markdownlint-cli [`ad05eec`](https://github.com/Cecilapp/Cecil/commit/ad05eecf756708c276aba01868a5b8d44721c85e)
- fix: clear-cache cmd option [`b92ace4`](https://github.com/Cecilapp/Cecil/commit/b92ace465b3d8989ad7ea42e1592a7208c767c4f)
- fix: temporary disable Box dump-autoload [`e05bca4`](https://github.com/Cecilapp/Cecil/commit/e05bca4dbe685fb0bcc38d0f7adaa2f835b1df94)
- Update release.yml [`07f6277`](https://github.com/Cecilapp/Cecil/commit/07f6277d19a164d0ec917d7694954f422fd6316c)
- refactor: enhance code quality [`af3027d`](https://github.com/Cecilapp/Cecil/commit/af3027d90a00affb9685ad10728b8c3741c564b6)
- fix: default meta title [`e09c2ca`](https://github.com/Cecilapp/Cecil/commit/e09c2caaba2ebb95b8fc31d7e15d0d01f8614a1a)
- refactor: clean code [`b758c54`](https://github.com/Cecilapp/Cecil/commit/b758c548fac08c5c402032cda6f914fd85d22836)

#### [8.0.0-beta.5](https://github.com/Cecilapp/Cecil/compare/8.0.0-beta.4...8.0.0-beta.5)

> 9 May 2023

- chore(deps): bump twig/intl-extra from 3.5.1 to 3.6.0 [`#1690`](https://github.com/Cecilapp/Cecil/pull/1690)
- chore(deps): bump symfony/console from 5.4.22 to 5.4.23 [`#1689`](https://github.com/Cecilapp/Cecil/pull/1689)
- chore(deps): bump symfony/filesystem from 5.4.21 to 5.4.23 [`#1688`](https://github.com/Cecilapp/Cecil/pull/1688)
- chore(deps): bump symfony/yaml from 5.4.21 to 5.4.23 [`#1687`](https://github.com/Cecilapp/Cecil/pull/1687)
- chore(deps): bump symfony/serializer from 5.4.22 to 5.4.23 [`#1686`](https://github.com/Cecilapp/Cecil/pull/1686)
- chore(deps-dev): bump symfony/var-dumper from 5.4.22 to 5.4.23 [`#1685`](https://github.com/Cecilapp/Cecil/pull/1685)
- chore(deps): bump symfony/process from 5.4.22 to 5.4.23 [`#1684`](https://github.com/Cecilapp/Cecil/pull/1684)
- chore: update deps [`060d208`](https://github.com/Cecilapp/Cecil/commit/060d20833b0007dfa968060f35042e7d4ae048e3)
- Update test.yml [`129ac02`](https://github.com/Cecilapp/Cecil/commit/129ac0272afbcce07fffe3c07e626578cbed1ac6)
- Update test.yml [`002298c`](https://github.com/Cecilapp/Cecil/commit/002298cc05e06ca4c09f87592b4f457ef54c2211)
- docs: update metatags [`3fd032b`](https://github.com/Cecilapp/Cecil/commit/3fd032b27bd458b36267282d452228116ec72b35)
- perf: collection item access [`4063d39`](https://github.com/Cecilapp/Cecil/commit/4063d390eb9d9ced965ee3e9022066621440ab91)
- Update test.yml [`caee754`](https://github.com/Cecilapp/Cecil/commit/caee7547a9a041019d07214a98556c5fb217e0e8)
- fix: json-ld template [`5ef15e7`](https://github.com/Cecilapp/Cecil/commit/5ef15e7279664ee5fb98125fb3188dab5e47287d)
- Update test.yml [`394861c`](https://github.com/Cecilapp/Cecil/commit/394861ce74c71732069d9cc3f62ce7637ea2669f)
- Update test.yml [`722460d`](https://github.com/Cecilapp/Cecil/commit/722460db329b9130041fd15ec7320d39177ab5a8)
- Update test.yml [`2c040a3`](https://github.com/Cecilapp/Cecil/commit/2c040a3e08c80dd43ccd4fa353a54d631fd9efb9)
- fix: logo in JSON-LD [`6cfed7a`](https://github.com/Cecilapp/Cecil/commit/6cfed7aa51e3514d556c10567d66f0cb3d786615)
- Update test.yml [`b581608`](https://github.com/Cecilapp/Cecil/commit/b5816083a7341f6dd088235b60c1c1af1e4aa10f)
- Update test.yml [`99ac32e`](https://github.com/Cecilapp/Cecil/commit/99ac32e4b932b27b1f9e4c0903177f16a43edf24)
- Update test.yml [`777eeeb`](https://github.com/Cecilapp/Cecil/commit/777eeebfa64a3784a77d5ac35d1acfcd6d179b8e)
- perf: composer dump-autoloader for release [`1fbda78`](https://github.com/Cecilapp/Cecil/commit/1fbda78648a2a833f148356c0d8a97c0ac877b38)
- Update test.yml [`74032a3`](https://github.com/Cecilapp/Cecil/commit/74032a3e77f8b41691c35267ce8836c46d400ef0)
- Update test.yml [`b02d69b`](https://github.com/Cecilapp/Cecil/commit/b02d69bf94fa043227878cc49654a4e6c06cbe75)
- Update test.yml [`1a27106`](https://github.com/Cecilapp/Cecil/commit/1a271065729d53104d4962854c1250857bce59ca)
- perf: move postprocessors autoloader [`a4d8912`](https://github.com/Cecilapp/Cecil/commit/a4d89127c03c36cbd214730bdc61448a326748f1)
- Update test.yml [`d7d001a`](https://github.com/Cecilapp/Cecil/commit/d7d001a2dec936dd251ff5b45d89f90cc08d06a3)
- Create googleanalytics.js.twig [`9fd27bc`](https://github.com/Cecilapp/Cecil/commit/9fd27bc94759c7e436530df50c22784ea23edbe9)

#### [8.0.0-beta.4](https://github.com/Cecilapp/Cecil/compare/8.0.0-beta.3...8.0.0-beta.4)

> 6 May 2023

- tests: enhance fixtures [`d8f2720`](https://github.com/Cecilapp/Cecil/commit/d8f2720c3fb7fe9b79a3887b82fd7c34bf531fc3)
- Update assets.html.twig [`48579b7`](https://github.com/Cecilapp/Cecil/commit/48579b75e6590895f261dac4f346cb0b9b8d01de)
- Update composer.lock [`380e7fb`](https://github.com/Cecilapp/Cecil/commit/380e7fb222674a7dbf37227edea43b35732d4be5)
- refactor: Remove deprecated [`20d3661`](https://github.com/Cecilapp/Cecil/commit/20d36616af6282a7fd5f42f39fb186b988615748)
- Update assets.html.twig [`6e38426`](https://github.com/Cecilapp/Cecil/commit/6e38426345507af5259193db65e018ac2087f5fb)
- tests: enhance fixtures [`90bd624`](https://github.com/Cecilapp/Cecil/commit/90bd624fc5c40ec09e48d6e1eb0a9af0d5a021fb)
- Update assets.html.twig [`19bbf1c`](https://github.com/Cecilapp/Cecil/commit/19bbf1c4caf363b8c5b6f1882da07dcf627992ca)
- refactor: remove Google Analytics [`1ad6011`](https://github.com/Cecilapp/Cecil/commit/1ad60118fc1939f94d0f187b4f92aa911de8c17c)
- chore: update deps [`7a238dd`](https://github.com/Cecilapp/Cecil/commit/7a238ddece153d3546cc3c434917cc0595706f74)
- fix: Assets bundle [`dca5491`](https://github.com/Cecilapp/Cecil/commit/dca5491da43d2c201b9970f4c7438e47044d8932)
- Update assets.html.twig [`2329ba2`](https://github.com/Cecilapp/Cecil/commit/2329ba289c519cf4b143a5d2a1ad5de40db9febb)
- refactor: enhances asset find file [`84f1f64`](https://github.com/Cecilapp/Cecil/commit/84f1f649ab9c5820801e63a8105e0e629bf25699)
- refactor: enhance Asset find file [`b9292f9`](https://github.com/Cecilapp/Cecil/commit/b9292f9d0a63a6228e752cc3e8e914d14dfaf202)
- chore: update deps [`81b3a9a`](https://github.com/Cecilapp/Cecil/commit/81b3a9a1faafaa29ac82698520dff7d540c9e12e)
- Update assets.html.twig [`ef2645e`](https://github.com/Cecilapp/Cecil/commit/ef2645e556749a66a74ce196fbb28d96a06c049f)
- fix: remote asset fallback [`ecb4d30`](https://github.com/Cecilapp/Cecil/commit/ecb4d305cb3b546394dfb166710fcbc7f67e3669)
- fix: html asset filter for WebP [`3a9868c`](https://github.com/Cecilapp/Cecil/commit/3a9868c599fbcd764bfc69e3e090314cd06809fc)
- Update Build.php [`03e3ef1`](https://github.com/Cecilapp/Cecil/commit/03e3ef109c80cdb90150e08ffbc80bb0b8999802)
- Update redirect-with-title.md [`4271e7d`](https://github.com/Cecilapp/Cecil/commit/4271e7d30b80743d815becd12c245a3e0c2846b3)
- Update functions_and_filters.html.twig [`5b64724`](https://github.com/Cecilapp/Cecil/commit/5b647249ce920b1adcbf6a1aba45d58d2e19b28e)
- Update config.php [`e87e944`](https://github.com/Cecilapp/Cecil/commit/e87e9442f26f2fa948d369029236fa3e9e5b8976)
- Update Asset.php [`67b209a`](https://github.com/Cecilapp/Cecil/commit/67b209ab3230bf77a9fc71e2a1daab4ef9eec260)
- Update Asset.php [`191781b`](https://github.com/Cecilapp/Cecil/commit/191781b8ae90d45ee796ff931acc28251401bb4e)
- tests: add PHP MD [`a96957c`](https://github.com/Cecilapp/Cecil/commit/a96957c8ad1dc888bc8e5137042d4dabeab83f50)
- Update .scrutinizer.yml [`cad069b`](https://github.com/Cecilapp/Cecil/commit/cad069b644ed52efaf4ae987282c112a465b4827)
- Update Build.php [`cd3d941`](https://github.com/Cecilapp/Cecil/commit/cd3d941ce040e6a40150dbb8856cd888cf5b67f2)
- Update Config.php [`b5fee26`](https://github.com/Cecilapp/Cecil/commit/b5fee26cc15ee0f89e7c930bab5a3a20cadce655)
- Update Serve.php [`7905f6b`](https://github.com/Cecilapp/Cecil/commit/7905f6b0d15c3210784955b4c9bc3b6e5f9f5b34)
- Create cecil-logo.png [`fa72cc1`](https://github.com/Cecilapp/Cecil/commit/fa72cc1bf93979b55e7974ee0197d64bd5bc6317)

#### [8.0.0-beta.3](https://github.com/Cecilapp/Cecil/compare/8.0.0-beta.2...8.0.0-beta.3)

> 27 April 2023

- refactor: enhances step logged messages [`#1682`](https://github.com/Cecilapp/Cecil/pull/1682)
- fix: JSON templates [`#1681`](https://github.com/Cecilapp/Cecil/pull/1681)
- fix: handle remote asset with query string [`#1680`](https://github.com/Cecilapp/Cecil/pull/1680)
- chore(deps-dev): bump phpstan/phpstan from 1.10.13 to 1.10.14 [`#1679`](https://github.com/Cecilapp/Cecil/pull/1679)
- refactor: assets post process -&gt; optimize [`9650988`](https://github.com/Cecilapp/Cecil/commit/96509886fb65d8361879bdc8b5128b5b7177e067)
- Update Asset.php [`c7899d3`](https://github.com/Cecilapp/Cecil/commit/c7899d3b768656b9ef147f435cb29d9d8efbc654)
- chore: update deps [`2ef612d`](https://github.com/Cecilapp/Cecil/commit/2ef612dd1f37a5c48fe68572cc4f8f5418af6938)
- chore: update deps [`3ac5f66`](https://github.com/Cecilapp/Cecil/commit/3ac5f6678c7dec414f0290f1e2928b2cdeb59cad)
- Update Asset.php [`0f16caa`](https://github.com/Cecilapp/Cecil/commit/0f16caa419338508265264972ea5798a7810e950)
- Update Images.php [`cc9f628`](https://github.com/Cecilapp/Cecil/commit/cc9f62869f404731390a7d0b88a86d6394e6c1c5)
- Add support of PHP 8.2 [`0566b06`](https://github.com/Cecilapp/Cecil/commit/0566b066be34e6806a844886abb0c6c111c4c9c3)
- chore: deploy docs on PR [`d44afa8`](https://github.com/Cecilapp/Cecil/commit/d44afa81811f0ddcb29675cd84e4fd1292fbabe9)
- Update Asset.php [`a8926f6`](https://github.com/Cecilapp/Cecil/commit/a8926f6aaf12b5cdf9993a85a8fb613e0855baf9)
- Update composer.json [`5771b50`](https://github.com/Cecilapp/Cecil/commit/5771b508be7fd89294a8eb1f1883e98aac0e82a2)
- Update Asset.php [`9d80dbe`](https://github.com/Cecilapp/Cecil/commit/9d80dbe97852eed914550e0720c42ec705f80deb)
- Update Config.php [`41dbfc9`](https://github.com/Cecilapp/Cecil/commit/41dbfc942742ad54ff9a0013b37e797a64065203)

#### [8.0.0-beta.2](https://github.com/Cecilapp/Cecil/compare/8.0.0-beta.1...8.0.0-beta.2)

> 23 April 2023

- Delete 8-Extend.md [`6b3c7b8`](https://github.com/Cecilapp/Cecil/commit/6b3c7b863827c49a9d3ff867a5641eee866df547)
- Create 7-Extend.md [`93caaa6`](https://github.com/Cecilapp/Cecil/commit/93caaa6381fa05bdea8b1f19bc4e323147f9e876)
- Update Config.php [`7884bb2`](https://github.com/Cecilapp/Cecil/commit/7884bb2fe994b94a53aae62f91199c5760529cdc)
- Create 8-Library.md [`c26a88b`](https://github.com/Cecilapp/Cecil/commit/c26a88bf4e17c64f4a2307684abf849e56ef61a8)
- Delete 7-Library.md [`80fb5bb`](https://github.com/Cecilapp/Cecil/commit/80fb5bb137441d4da5f247e97e18bcdb0cdf01e9)
- Update Config.php [`94f8676`](https://github.com/Cecilapp/Cecil/commit/94f8676be55caf8a6493a702ac9c88b9536c920a)
- Update Config.php [`c2bd16a`](https://github.com/Cecilapp/Cecil/commit/c2bd16a86c6e9f30162c64f69eb9ddd377cb1521)
- Update Builder.php [`869f662`](https://github.com/Cecilapp/Cecil/commit/869f662bfb156b6e6de8885d8ac1628a4c61178c)
- Update default.php [`b79a9d0`](https://github.com/Cecilapp/Cecil/commit/b79a9d084ea8e8d07da6b382b8b7d4331bddaeb6)
- Create ConfigException.php [`ac8d818`](https://github.com/Cecilapp/Cecil/commit/ac8d818473fa887b0e2eb93b85ab87b1f6eec161)
- Update Config.php [`85d4d4b`](https://github.com/Cecilapp/Cecil/commit/85d4d4bdcb2a2202e7cbade595f3c93bbf520977)
- Update Config.php [`d5dc004`](https://github.com/Cecilapp/Cecil/commit/d5dc00475b264c1524452f35396776798152f0bf)
- Update composer.lock [`9c2844e`](https://github.com/Cecilapp/Cecil/commit/9c2844e275d91b73fb9cf6b6edf7378838e7d22f)
- Update cdn-providers.md [`8d92f15`](https://github.com/Cecilapp/Cecil/commit/8d92f15aabebe2781a11a2abf4638c766972b1a8)
- Update docs.yml [`6f92b2c`](https://github.com/Cecilapp/Cecil/commit/6f92b2cb1a143c7c2ec47a455f1bf754a012878a)
- Update cdn-providers.md [`df93de4`](https://github.com/Cecilapp/Cecil/commit/df93de45e52712634cd399e2ccaaa261e5f85c5c)
- Update locale-codes.md [`3cbc4d1`](https://github.com/Cecilapp/Cecil/commit/3cbc4d12dd0b9ff45f0137fba014176bdb9fa376)
- Update 4-Configuration.md [`a432b1d`](https://github.com/Cecilapp/Cecil/commit/a432b1d76532eee9f45227bdb0f9b4671a51df2d)
- Update Config.php [`de659ca`](https://github.com/Cecilapp/Cecil/commit/de659ca436f43be9b2a05d745bfb32cc1381b1ec)
- Update Config.php [`8296cf5`](https://github.com/Cecilapp/Cecil/commit/8296cf5387e63e7bee9fb1b5744f4fa83dae7da0)
- Update ConfigException.php [`f52a908`](https://github.com/Cecilapp/Cecil/commit/f52a908237db6a69d802c4d8f4f714e26ab327b4)
- Update cdn-providers.md [`cfce2cd`](https://github.com/Cecilapp/Cecil/commit/cfce2cda34c40837fcea1b277930ac4c5b953238)
- Update 3-Templates.md [`efdff7f`](https://github.com/Cecilapp/Cecil/commit/efdff7fb4bca5d03ae46453c0764ee95f6e0acbd)
- Update 4-Configuration.md [`3d64d3c`](https://github.com/Cecilapp/Cecil/commit/3d64d3ccbc305328c621c6d1c0ec3cf16a90eaeb)
- Update 2-Content.md [`c27f31b`](https://github.com/Cecilapp/Cecil/commit/c27f31b6a53dc08b78470f674462a42baabb5204)

#### [8.0.0-beta.1](https://github.com/Cecilapp/Cecil/compare/7.55.0...8.0.0-beta.1)

> 19 April 2023

- Update 4-Configuration.md [`f23b55d`](https://github.com/Cecilapp/Cecil/commit/f23b55d84c11f500315362c3594922210e7a1e83)
- cleaning default config [`dd3a65a`](https://github.com/Cecilapp/Cecil/commit/dd3a65a0853b2d7e17e7b78fbab047426f4e1399)
- Update config.php [`c0fab91`](https://github.com/Cecilapp/Cecil/commit/c0fab914749c972361ee86c9f081eed65e5c1ad7)
- Create Post Process class [`e11b516`](https://github.com/Cecilapp/Cecil/commit/e11b5163c5cffe04e7f4c52c9bbd61fd8c8677e8)
- Update default.php [`681c483`](https://github.com/Cecilapp/Cecil/commit/681c4834f2aed03e4beb22505f84f801e80bec58)
- feat: better extensibility [`35bdb2d`](https://github.com/Cecilapp/Cecil/commit/35bdb2d86bfd0611a3ff9c98aaf962a8abab4108)
- Update 4-Configuration.md [`9cdd3ea`](https://github.com/Cecilapp/Cecil/commit/9cdd3eaa4f670e16a68816640ebbaf7415b889a7)
- Update default.php [`101221b`](https://github.com/Cecilapp/Cecil/commit/101221bb9d5cb5b915d74754b64762c6dd4a61ac)
- Update 4-Configuration.md [`f3005cc`](https://github.com/Cecilapp/Cecil/commit/f3005cc41e4f456a4c94a62260dd43df711abec0)
- Update Config.php [`f1dd2da`](https://github.com/Cecilapp/Cecil/commit/f1dd2dafedd1cca7636584bab59ad93db46649a0)
- Create 8-Extend.md [`6505f13`](https://github.com/Cecilapp/Cecil/commit/6505f13c01eb52fb3ce6e1192ee19d18687bac0f)
- Create Config.php [`44da29c`](https://github.com/Cecilapp/Cecil/commit/44da29c458c61dec219ccab39df8e4b2f7aacad4)
- Update 8-Extend.md [`e1b3e06`](https://github.com/Cecilapp/Cecil/commit/e1b3e060199d70b719cb3a2c814b1193bce4deae)
- Create cdn-providers.md [`59e7060`](https://github.com/Cecilapp/Cecil/commit/59e70604a7b1ed026041c20bd98dc695e9fd1f2b)
- Update Render.php [`23a7696`](https://github.com/Cecilapp/Cecil/commit/23a7696dd88f559bb637cb5161a0f78699529513)
- Update composer.lock [`ade6d6c`](https://github.com/Cecilapp/Cecil/commit/ade6d6ce3b847f24f4c4843329bb29e80b01abf7)
- Update Parsedown.php [`1316def`](https://github.com/Cecilapp/Cecil/commit/1316def5ceeaeeb6459fe8d5f1723cdfe5332ed7)
- Update 2-Content.md [`7f82450`](https://github.com/Cecilapp/Cecil/commit/7f8245050c9d03cd3c0a469fe57f73e707779b3a)
- Create Test.php [`c4b8a6e`](https://github.com/Cecilapp/Cecil/commit/c4b8a6e907c333a5a2157c075dea28490b68b929)
- Update 3-Templates.md [`558359a`](https://github.com/Cecilapp/Cecil/commit/558359af1ca07879e676487e62a5a85d30a8f8ab)
- Update config.php [`cd8b075`](https://github.com/Cecilapp/Cecil/commit/cd8b0755b0a113723e2a1b62f2f94ae89360e3fe)
- Update 2-Content.md [`e1bda58`](https://github.com/Cecilapp/Cecil/commit/e1bda58e5edf65ab47015b512a5e5efddc2bca25)
- Update 4-Configuration.md [`8a8e756`](https://github.com/Cecilapp/Cecil/commit/8a8e7567af87418cde273c0c7119b0faab88fc8c)
- Update Site.php [`aa76675`](https://github.com/Cecilapp/Cecil/commit/aa76675598ee5b44f7d091a70fd44a9b2e8d1f4f)
- Update Config.php [`06d46c9`](https://github.com/Cecilapp/Cecil/commit/06d46c9a624843855b29d8cd5ec895698948c950)
- Update 8-Extend.md [`a5433af`](https://github.com/Cecilapp/Cecil/commit/a5433afa3fcca80ea9bbf03784093ab9d2971446)
- Update 7-Library.md [`8240a1f`](https://github.com/Cecilapp/Cecil/commit/8240a1f89f95a9bf2dd2dd86066bf51a57da1d38)
- Update 3-Templates.md [`3660102`](https://github.com/Cecilapp/Cecil/commit/36601026af31f1432d355b777c95700841e0c071)
- Update 3-Templates.md [`ff0d2f1`](https://github.com/Cecilapp/Cecil/commit/ff0d2f16afb02c728762c7abb54d31c72f8f66f8)
- Update composer.lock [`a9defa2`](https://github.com/Cecilapp/Cecil/commit/a9defa2b63d04862c14d7b4e851b360efc728ee7)
- Update default.php [`8ea48fd`](https://github.com/Cecilapp/Cecil/commit/8ea48fdb63ea9ec06a00ca4c2c79645cca0b7a90)
- Update composer.json [`31dfe6d`](https://github.com/Cecilapp/Cecil/commit/31dfe6dd8655e4bbdaa382e3cebec96df235519d)
- Update filters.html.twig [`cf2a41c`](https://github.com/Cecilapp/Cecil/commit/cf2a41c877bb16c6a10c9b8e23668908255fc244)
- Update default.php [`b937cac`](https://github.com/Cecilapp/Cecil/commit/b937cac47ccf20ead02c3312ab28f9062a4c5600)
- Update intl.html.twig [`861584f`](https://github.com/Cecilapp/Cecil/commit/861584f8498098e1d74b79a03826595b5248a439)
- Update default.php [`2523e4e`](https://github.com/Cecilapp/Cecil/commit/2523e4e131afbb20d9b3aa635abbc52fb26c87cc)
- Update default.php [`04127d8`](https://github.com/Cecilapp/Cecil/commit/04127d8ff61c5c75636b8f4fb300be7cd0ad5bdb)
- Update Page.php [`0c06c6a`](https://github.com/Cecilapp/Cecil/commit/0c06c6a297eba89865b066482adc698541eabe80)
- Update Language.php [`15a265b`](https://github.com/Cecilapp/Cecil/commit/15a265b944733570b4cfee0c8660f3df1257831b)
- Update Render.php [`aea61a2`](https://github.com/Cecilapp/Cecil/commit/aea61a25611c99a9a64b39856fffc3e5ef6c80d7)
- Update 3-Templates.md [`abcc8c5`](https://github.com/Cecilapp/Cecil/commit/abcc8c564b7d95ed4da4e78ec4da64ab27e33cac)
- Update 6-Deploy.md [`9a8b18f`](https://github.com/Cecilapp/Cecil/commit/9a8b18f23cdba407f6da45c00d8f4e6111877c9f)
- Update Generate.php [`4149201`](https://github.com/Cecilapp/Cecil/commit/414920180e2949a756e08be5e9a6d00fee2a4d9f)
- Update Render.php [`6ceec03`](https://github.com/Cecilapp/Cecil/commit/6ceec03d3c23d94a54be21fcbcd138a2aef837a4)
- Update UtilExtractTemplates.php [`c08bc70`](https://github.com/Cecilapp/Cecil/commit/c08bc70371023dc517c346205c81b76bc1da23d9)
- Update Render.php [`3ad2034`](https://github.com/Cecilapp/Cecil/commit/3ad20341abec45aa862fc02a81a6e84cf51f13d8)
- Update url.html.twig [`a056e6c`](https://github.com/Cecilapp/Cecil/commit/a056e6cbeb460bbe919661877fc7bcc3c47f096c)
- Update sitemap.xml.twig [`ae0408f`](https://github.com/Cecilapp/Cecil/commit/ae0408f65ea89d6971e31387df4101741827989c)
- Update Create.php [`07f2535`](https://github.com/Cecilapp/Cecil/commit/07f25351599999f1792c45f5e8c26a02ecdb01bd)
- Update Core.php [`d5055d8`](https://github.com/Cecilapp/Cecil/commit/d5055d88d117574c5f0d9a91a8c3493032a4f2c9)
- Update Layout.php [`c8d018e`](https://github.com/Cecilapp/Cecil/commit/c8d018ec1114643f9c9932b8351907dd10e7495f)
- Update config.php [`2a972b5`](https://github.com/Cecilapp/Cecil/commit/2a972b598c3fe1eb1ddb9528758e46c907a8bc0f)
- Update fm-variables.md [`952d833`](https://github.com/Cecilapp/Cecil/commit/952d83326cbca35a3f07146bb8cbd5fc30970ed2)
- Update intl.md [`f1ceb91`](https://github.com/Cecilapp/Cecil/commit/f1ceb91178b2d685016a95eb90f859ac892826c5)
- Update intl.fr.md [`bcd1bd9`](https://github.com/Cecilapp/Cecil/commit/bcd1bd9ef23b327fffc5169c2bd9ed10c5306627)
- Update fmvariables.html.twig [`f2fefe0`](https://github.com/Cecilapp/Cecil/commit/f2fefe0cd88b22f478e1cc4675240ea4361b3cd1)
- Update Twig.php [`f138169`](https://github.com/Cecilapp/Cecil/commit/f138169ddae50bec0f902f1470448e11536c7dbf)
- Update Twig.php [`7bb73d0`](https://github.com/Cecilapp/Cecil/commit/7bb73d0e5268ea39aff856bf7c29ccb61c6527e6)
- Update Twig.php [`e774e2c`](https://github.com/Cecilapp/Cecil/commit/e774e2c89bf69aabf5050a988fd1078cd330e903)
- Update Asset.php [`2312140`](https://github.com/Cecilapp/Cecil/commit/23121406e7ef5630d5c438623cfec5f3b9ce652c)
- Update Builder.php [`20e1377`](https://github.com/Cecilapp/Cecil/commit/20e1377e8fc94f9252c627ea40b77b82f262410f)
- Update composer.lock [`f413bec`](https://github.com/Cecilapp/Cecil/commit/f413beca3f7760d6ffca319ed1c9093b8f8c56bd)
- Update Twig.php [`faa5fa5`](https://github.com/Cecilapp/Cecil/commit/faa5fa5fd71f5688969d2dc2741a2d10af240e78)
- Update Layout.php [`0c6f73a`](https://github.com/Cecilapp/Cecil/commit/0c6f73a76c1d02df61b25606a4f7a0373a927c95)
- Update twig-extensions.html.twig [`18ae692`](https://github.com/Cecilapp/Cecil/commit/18ae692501a0fe708fbb78f8f4bf6bb27ed668b3)
- Update Test.php [`92252a7`](https://github.com/Cecilapp/Cecil/commit/92252a7abacc933421b2d1f6843d6b28cd743f12)
- Update VirtualPages.php [`35df5c2`](https://github.com/Cecilapp/Cecil/commit/35df5c274c55ef8911f0eb278a152b1496a42431)
- Update DefaultPages.php [`2242510`](https://github.com/Cecilapp/Cecil/commit/2242510c4bea5e44634691a7b7ff26c458d5a65e)
- Update Generate.php [`b4df308`](https://github.com/Cecilapp/Cecil/commit/b4df308875556ff866556a62c7c19c75a28313bd)
- Update Util.php [`bbb0d6e`](https://github.com/Cecilapp/Cecil/commit/bbb0d6e9f30988ce8ed219a4ee8a7b1bdb1021bf)
- Update Convert.php [`0c00ecd`](https://github.com/Cecilapp/Cecil/commit/0c00ecdcd71d9aaeddd3358c34231e5f38e17df1)
- Update Test.php [`8abbe0f`](https://github.com/Cecilapp/Cecil/commit/8abbe0f8c67c61c8e5dd4e8613dc1aa294088866)

#### [7.55.0](https://github.com/Cecilapp/Cecil/compare/7.54.3...7.55.0)

> 5 December 2023

- refactor: menus creation enhanced [`#1855`](https://github.com/Cecilapp/Cecil/pull/1855)
- chore(deps-dev): bump phpunit/phpunit from 9.6.13 to 9.6.14 [`#1854`](https://github.com/Cecilapp/Cecil/pull/1854)
- chore(deps): bump DavidAnson/markdownlint-cli2-action from 13 to 14 [`#1848`](https://github.com/Cecilapp/Cecil/pull/1848)
- chore(deps): bump symfony/console from 5.4.31 to 5.4.32 [`#1853`](https://github.com/Cecilapp/Cecil/pull/1853)
- chore(deps-dev): bump phpstan/phpstan from 1.10.45 to 1.10.46 [`#1852`](https://github.com/Cecilapp/Cecil/pull/1852)
- chore(deps): bump symfony/serializer from 5.4.31 to 5.4.32 [`#1851`](https://github.com/Cecilapp/Cecil/pull/1851)
- chore(deps-dev): bump phpstan/phpstan from 1.10.44 to 1.10.45 [`#1850`](https://github.com/Cecilapp/Cecil/pull/1850)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.39.0 to 3.40.0 [`#1849`](https://github.com/Cecilapp/Cecil/pull/1849)
- chore(deps): bump jaywcjlove/changelog-generator from 1.9.5 to 1.9.6 [`#1847`](https://github.com/Cecilapp/Cecil/pull/1847)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.38.2 to 3.39.0 [`#1846`](https://github.com/Cecilapp/Cecil/pull/1846)
- chore(deps): bump twig/intl-extra from 3.7.1 to 3.8.0 [`#1845`](https://github.com/Cecilapp/Cecil/pull/1845)
- chore(deps): bump twig/twig from 3.7.1 to 3.8.0 [`#1844`](https://github.com/Cecilapp/Cecil/pull/1844)
- chore: update deps [`1676d5c`](https://github.com/Cecilapp/Cecil/commit/1676d5cfad3db8db8984588185e9a0f7c29df835)
- test: update fixtures [`fa12a43`](https://github.com/Cecilapp/Cecil/commit/fa12a432b2a5b7f34e1e67a7951182f12e2d28b2)
- chore: update deps [`33af415`](https://github.com/Cecilapp/Cecil/commit/33af415859bf7fa56e0352a57379f76e81551ea1)
- feat: custom template for homepage [`814daa5`](https://github.com/Cecilapp/Cecil/commit/814daa587969b2594a01fc83113343c339886d9a)
- chore: update deps [`487484e`](https://github.com/Cecilapp/Cecil/commit/487484ef214c9bfbecf1321e3b056796fcc436db)
- test: enhance fixtures [`ddc0f84`](https://github.com/Cecilapp/Cecil/commit/ddc0f84b2b2779a6bc52f2d13794bc148a271c7f)

#### [7.54.3](https://github.com/Cecilapp/Cecil/compare/7.54.2...7.54.3)

> 21 November 2023

- chore(deps-dev): bump phpstan/phpstan from 1.10.41 to 1.10.43 [`#1843`](https://github.com/Cecilapp/Cecil/pull/1843)
- chore(deps): bump scssphp/scssphp from 1.11.1 to 1.12.0 [`#1842`](https://github.com/Cecilapp/Cecil/pull/1842)
- chore: update deps [`90a02ee`](https://github.com/Cecilapp/Cecil/commit/90a02eebec9b169765b45c61aa8eda11bb1f09cf)
- doc: minor updates [`c4e588d`](https://github.com/Cecilapp/Cecil/commit/c4e588db5d503f50eed64a325d8d1697273aa6e3)
- chore: update deps [`f527d34`](https://github.com/Cecilapp/Cecil/commit/f527d3401660d69e0228f65f5fd43ac540013d07)
- doc: cleaning templates [`b301edd`](https://github.com/Cecilapp/Cecil/commit/b301edd663ef5658868ba30cf3086a3c0e085c86)
- chore: update deps [`8abb495`](https://github.com/Cecilapp/Cecil/commit/8abb495a5c5a5e957a32402f9e9fa740d60156fe)
- fix: error when trying to print Page in template [`ee97492`](https://github.com/Cecilapp/Cecil/commit/ee97492aad71d376bdaeb05659053e52af6e271c)
- fix: section pages navigation [`e356512`](https://github.com/Cecilapp/Cecil/commit/e356512b6c47937d96bbca3fbdd92fba043def76)

#### [7.54.2](https://github.com/Cecilapp/Cecil/compare/7.54.1...7.54.2)

> 18 November 2023

- fix: a taxonomy page should not be a section [`639a308`](https://github.com/Cecilapp/Cecil/commit/639a3087e883cf82a51bec180d0e346b5dff7351)

#### [7.54.1](https://github.com/Cecilapp/Cecil/compare/7.54.0...7.54.1)

> 14 November 2023

- fix: prevent Box double requirement check [`e02f135`](https://github.com/Cecilapp/Cecil/commit/e02f13595d43eba1842f4a713640b85d2669dc3d)

#### [7.54.0](https://github.com/Cecilapp/Cecil/compare/7.53.1...7.54.0)

> 14 November 2023

- feat: better templates handling [`#1835`](https://github.com/Cecilapp/Cecil/pull/1835)

#### [7.53.1](https://github.com/Cecilapp/Cecil/compare/7.53.0...7.53.1)

> 14 November 2023

- chore(deps): bump symfony/config from 5.4.26 to 5.4.31 [`#1841`](https://github.com/Cecilapp/Cecil/pull/1841)
- chore(deps): bump symfony/console from 5.4.28 to 5.4.31 [`#1840`](https://github.com/Cecilapp/Cecil/pull/1840)
- chore(deps): bump symfony/yaml from 5.4.30 to 5.4.31 [`#1839`](https://github.com/Cecilapp/Cecil/pull/1839)
- chore(deps): bump symfony/translation from 5.4.30 to 5.4.31 [`#1838`](https://github.com/Cecilapp/Cecil/pull/1838)
- chore(deps): bump symfony/serializer from 5.4.30 to 5.4.31 [`#1837`](https://github.com/Cecilapp/Cecil/pull/1837)
- chore(deps): bump symfony/twig-bridge from 5.4.29 to 5.4.31 [`#1836`](https://github.com/Cecilapp/Cecil/pull/1836)
- chore: update deps [`8b2ca3b`](https://github.com/Cecilapp/Cecil/commit/8b2ca3b9cc3100ed612d73e909a263c437d67561)
- refactor: canonicalize joinPath [`6f762d8`](https://github.com/Cecilapp/Cecil/commit/6f762d83cfdad712025b4c530e5ea2996c7b8acc)

#### [7.53.0](https://github.com/Cecilapp/Cecil/compare/7.52.1...7.53.0)

> 8 November 2023

- feat: customize the title of a taxonomy terms list page [`#1831`](https://github.com/Cecilapp/Cecil/pull/1831)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.37.1 to 3.38.0 [`#1834`](https://github.com/Cecilapp/Cecil/pull/1834)
- chore: update deps [`4bcd73d`](https://github.com/Cecilapp/Cecil/commit/4bcd73d20e32523cce3e3bf19ed174e1385976ab)

#### [7.52.1](https://github.com/Cecilapp/Cecil/compare/7.52.0...7.52.1)

> 6 November 2023

- fix: `site.page` variable if multilingual is false [`9c61ed3`](https://github.com/Cecilapp/Cecil/commit/9c61ed335b6a8612ca889dcebc686fdc36b60188)
- Update release.yml [`07f6277`](https://github.com/Cecilapp/Cecil/commit/07f6277d19a164d0ec917d7694954f422fd6316c)

#### [7.52.0](https://github.com/Cecilapp/Cecil/compare/7.51.2...7.52.0)

> 6 November 2023

- feat: new `site.debug` variable [`#1833`](https://github.com/Cecilapp/Cecil/pull/1833)
- chore(deps): bump spatie/image-optimizer from 1.7.1 to 1.7.2 [`#1832`](https://github.com/Cecilapp/Cecil/pull/1832)
- chore(deps-dev): bump phpstan/phpstan from 1.10.39 to 1.10.40 [`#1830`](https://github.com/Cecilapp/Cecil/pull/1830)
- chore(deps): bump symfony/yaml from 5.4.23 to 5.4.30 [`#1829`](https://github.com/Cecilapp/Cecil/pull/1829)
- chore(deps): bump symfony/serializer from 5.4.29 to 5.4.30 [`#1828`](https://github.com/Cecilapp/Cecil/pull/1828)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.36.0 to 3.37.1 [`#1827`](https://github.com/Cecilapp/Cecil/pull/1827)
- chore(deps): bump symfony/translation from 5.4.24 to 5.4.30 [`#1826`](https://github.com/Cecilapp/Cecil/pull/1826)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.35.1 to 3.36.0 [`#1825`](https://github.com/Cecilapp/Cecil/pull/1825)
- doc: minor update about paginator [`25e6ded`](https://github.com/Cecilapp/Cecil/commit/25e6ded512f6ca1df3342efeac8e3febfd95eaa8)
- chore: update deps [`6016045`](https://github.com/Cecilapp/Cecil/commit/6016045265ffee177a29ef1d2c5a252c5ac6a3d0)

#### [7.51.2](https://github.com/Cecilapp/Cecil/compare/7.51.1...7.51.2)

> 26 October 2023

- fix: Core::imageSizes method [`#1816`](https://github.com/Cecilapp/Cecil/pull/1816)
- fix: empty attribute in html filter [`#1824`](https://github.com/Cecilapp/Cecil/pull/1824)
- chore(deps): bump actions/setup-node from 3 to 4 [`#1823`](https://github.com/Cecilapp/Cecil/pull/1823)
- doc: update configuration [`e97cb5c`](https://github.com/Cecilapp/Cecil/commit/e97cb5ce7a3230f6fb3da51b1434ee671367e36e)
- doc: update language configuration [`1fb30c7`](https://github.com/Cecilapp/Cecil/commit/1fb30c791be0c52a6c56d766a40f9aba25c1d329)
- chore: update deps [`0c256a2`](https://github.com/Cecilapp/Cecil/commit/0c256a227a1c0741ee786bdacf86d4483460c5ed)
- doc: update configuration [`64b9a45`](https://github.com/Cecilapp/Cecil/commit/64b9a45860be86c28de7e14afa81d85e934a5631)
- doc: add links to configuration page [`ad90fa9`](https://github.com/Cecilapp/Cecil/commit/ad90fa920831a6e9bc187146bdd54bcc97df8987)

#### [7.51.1](https://github.com/Cecilapp/Cecil/compare/7.51.0...7.51.1)

> 22 October 2023

- fix: remove URL double language prefix [`ff85873`](https://github.com/Cecilapp/Cecil/commit/ff85873fb0987c68f6d14f8d7a523dd2433eadab)

#### [7.51.0](https://github.com/Cecilapp/Cecil/compare/7.50.2...7.51.0)

> 22 October 2023

- feat: enable pages path prefix for the main language [`#1822`](https://github.com/Cecilapp/Cecil/pull/1822)
- refactor: enhance code quality [`af3027d`](https://github.com/Cecilapp/Cecil/commit/af3027d90a00affb9685ad10728b8c3741c564b6)

#### [7.50.2](https://github.com/Cecilapp/Cecil/compare/7.50.1...7.50.2)

> 22 October 2023

- fix: url() function language [`4cf5460`](https://github.com/Cecilapp/Cecil/commit/4cf5460304df8fc57671d2b1c4c9d850603d5ec0)

#### [7.50.1](https://github.com/Cecilapp/Cecil/compare/7.50.0...7.50.1)

> 22 October 2023

- fix: d() function without arg [`e1404db`](https://github.com/Cecilapp/Cecil/commit/e1404dbdb392c82c805530fe30c34d22ae875aa4)

#### [7.50.0](https://github.com/Cecilapp/Cecil/compare/7.50.0-beta.2...7.50.0)

> 21 October 2023

- doc: fix `site.page` [`35e27a5`](https://github.com/Cecilapp/Cecil/commit/35e27a5d50d1910d230303c10ab42bc8b080c659)
- feat: support menu entry in `url()` [`c5e2692`](https://github.com/Cecilapp/Cecil/commit/c5e269272d4f873e7c162a3f0813f77bfcb63386)
- chore: update release changelog [`da797a5`](https://github.com/Cecilapp/Cecil/commit/da797a56fb8c6d62503a56752a15b68459367f18)

#### [7.50.0-beta.2](https://github.com/Cecilapp/Cecil/compare/7.50.0-beta.1...7.50.0-beta.2)

> 20 October 2023

- Update Page.php [`c048224`](https://github.com/Cecilapp/Cecil/commit/c0482243a03c5c23331821e2a5dadd43a966617f)
- Update Homepage.php [`15340ce`](https://github.com/Cecilapp/Cecil/commit/15340ce0eda60988c1259f087cbccdb406febb1f)

#### [7.50.0-beta.1](https://github.com/Cecilapp/Cecil/compare/7.49.1...7.50.0-beta.1)

> 20 October 2023

- feat: path prefix for default language [`87e460a`](https://github.com/Cecilapp/Cecil/commit/87e460a18c778395d1ba5655d3e094e6e641df05)
- Update Page.php [`1fb85b4`](https://github.com/Cecilapp/Cecil/commit/1fb85b4a3d76fd754679a1f7dd7b0f6cf1ae9db2)

#### [7.49.1](https://github.com/Cecilapp/Cecil/compare/7.49.0...7.49.1)

> 17 October 2023

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.34.1 to 3.35.1 [`#1821`](https://github.com/Cecilapp/Cecil/pull/1821)
- fix: languages filter and check [`37a2fde`](https://github.com/Cecilapp/Cecil/commit/37a2fde2ef4de4879876b0b9b924273e5499afb9)
- chore: update deps [`767180f`](https://github.com/Cecilapp/Cecil/commit/767180fc13a7d83380cc3abff7f5b923f35b2720)
- chore: update deps [`9150907`](https://github.com/Cecilapp/Cecil/commit/9150907e7f5a94c657342cdffec01ce96bbcf74b)
- refactor: better cache clear logs [`1d68769`](https://github.com/Cecilapp/Cecil/commit/1d687699278370615b58400e8f6f3c34ee0610ec)
- fix: server watcher [`393af9e`](https://github.com/Cecilapp/Cecil/commit/393af9edbe4ed3ea0a00a8a9abc6da9182afe78c)

#### [7.49.0](https://github.com/Cecilapp/Cecil/compare/7.48.3...7.49.0)

> 12 October 2023

- refactor: better debug output for server watcher [`#1820`](https://github.com/Cecilapp/Cecil/pull/1820)

#### [7.48.3](https://github.com/Cecilapp/Cecil/compare/7.48.2...7.48.3)

> 11 October 2023

- docs: add welcoMattic as a contributor for doc, and bug [`#1819`](https://github.com/Cecilapp/Cecil/pull/1819)
- doc: add a `d()` Twig function call example [`#1818`](https://github.com/Cecilapp/Cecil/pull/1818)
- chore(deps-dev): bump phpstan/phpstan from 1.10.37 to 1.10.38 [`#1817`](https://github.com/Cecilapp/Cecil/pull/1817)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.34.0 to 3.34.1 [`#1815`](https://github.com/Cecilapp/Cecil/pull/1815)
- chore(deps): bump symfony/serializer from 5.4.28 to 5.4.29 [`#1814`](https://github.com/Cecilapp/Cecil/pull/1814)
- chore(deps-dev): bump phpstan/phpstan from 1.10.35 to 1.10.36 [`#1813`](https://github.com/Cecilapp/Cecil/pull/1813)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.30.0 to 3.34.0 [`#1812`](https://github.com/Cecilapp/Cecil/pull/1812)
- chore(deps): bump symfony/twig-bridge from 5.4.26 to 5.4.29 [`#1811`](https://github.com/Cecilapp/Cecil/pull/1811)
- chore(deps): bump symfony/var-dumper from 5.4.28 to 5.4.29 [`#1810`](https://github.com/Cecilapp/Cecil/pull/1810)
- chore(deps-dev): bump phpmd/phpmd from 2.14.0 to 2.14.1 [`#1809`](https://github.com/Cecilapp/Cecil/pull/1809)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.28.0 to 3.30.0 [`#1808`](https://github.com/Cecilapp/Cecil/pull/1808)
- chore(deps-dev): bump phpmd/phpmd from 2.13.0 to 2.14.0 [`#1807`](https://github.com/Cecilapp/Cecil/pull/1807)
- chore(deps): bump scssphp/scssphp from 1.11.0 to 1.11.1 [`#1806`](https://github.com/Cecilapp/Cecil/pull/1806)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.27.0 to 3.28.0 [`#1805`](https://github.com/Cecilapp/Cecil/pull/1805)
- chore: update deps [`be9e679`](https://github.com/Cecilapp/Cecil/commit/be9e679689f97130c0971bf5ba7c407c8bf96d99)
- refactor: show content command [`7e2a365`](https://github.com/Cecilapp/Cecil/commit/7e2a36526eba9b7f37e330da91ee0bb962d63a06)
- doc: enhances debug mode and template functions [`3e97851`](https://github.com/Cecilapp/Cecil/commit/3e97851f6a599fa536c1e52916ec0943e36e4058)
- chore: update deps [`6c187df`](https://github.com/Cecilapp/Cecil/commit/6c187dfbc343f81c34a40beab0e7c61fab20cd4c)
- chore: update deps [`b31a152`](https://github.com/Cecilapp/Cecil/commit/b31a1526a05effb908f02d16a108230986d09152)
- chore: update all-contributors config [`ffa912f`](https://github.com/Cecilapp/Cecil/commit/ffa912f6ef4bd8e3faba005e9bcf214131daf1dd)

#### [7.48.2](https://github.com/Cecilapp/Cecil/compare/7.48.1...7.48.2)

> 21 September 2023

- fix: responsive image handling [`646167a`](https://github.com/Cecilapp/Cecil/commit/646167a2666d29288160c8c3c0fc8a0762931b77)

#### [7.48.1](https://github.com/Cecilapp/Cecil/compare/7.48.0...7.48.1)

> 21 September 2023

- chore: update deps [`8edcdf6`](https://github.com/Cecilapp/Cecil/commit/8edcdf6d11456063db953ca58b75b8710c227e17)
- chore: update deps [`1a4084f`](https://github.com/Cecilapp/Cecil/commit/1a4084f67d5af6c2830b61067f1269753e2e0694)
- docs: details about file prefix [`63abce8`](https://github.com/Cecilapp/Cecil/commit/63abce8016e8c944486bdd295b90d49fcc288f45)
- chore: try to support PHP 8.2 [`1c265af`](https://github.com/Cecilapp/Cecil/commit/1c265af14a6bd63077d8dcea3a5189ca457781f3)
- chore: update markdownlint action [`3f6036a`](https://github.com/Cecilapp/Cecil/commit/3f6036a11dcefcc7fd78520383e1a43780a0e6f7)
- fix: responsive image handling [`41cffa7`](https://github.com/Cecilapp/Cecil/commit/41cffa720558d97b1495058a33493c5650c69c57)
- fix: Codacy badge [`c86ec8f`](https://github.com/Cecilapp/Cecil/commit/c86ec8ffce4ac065e4fc7e15284dbc05b8c82cd6)
- fix: coveralls download link [`b5916eb`](https://github.com/Cecilapp/Cecil/commit/b5916eba60664c8e456f81533e6c96ac21daf4ba)

#### [7.48.0](https://github.com/Cecilapp/Cecil/compare/7.47.1...7.48.0)

> 20 September 2023

- feat: better responsive image handling [`#1804`](https://github.com/Cecilapp/Cecil/pull/1804)
- chore(deps-dev): bump phpunit/phpunit from 9.6.12 to 9.6.13 [`#1803`](https://github.com/Cecilapp/Cecil/pull/1803)
- docs: add ArnaudLigny as a contributor for projectManagement [`#1801`](https://github.com/Cecilapp/Cecil/pull/1801)
- docs: add ArnaudLigny as a contributor for bug, content, and 11 more [`#1800`](https://github.com/Cecilapp/Cecil/pull/1800)
- Apply fixes from StyleCI [`#1799`](https://github.com/Cecilapp/Cecil/pull/1799)
- Apply fixes from StyleCI [`#1798`](https://github.com/Cecilapp/Cecil/pull/1798)
- docs: add joevallender as a contributor for bug [`#1792`](https://github.com/Cecilapp/Cecil/pull/1792)
- docs: add FunkyM as a contributor for bug, code, and ideas [`#1793`](https://github.com/Cecilapp/Cecil/pull/1793)
- docs: add DirtyF as a contributor for doc, ideas, and 3 more [`#1794`](https://github.com/Cecilapp/Cecil/pull/1794)
- docs: add BackEndTea as a contributor for bug, and infra [`#1795`](https://github.com/Cecilapp/Cecil/pull/1795)
- docs: add ouuan as a contributor for security [`#1796`](https://github.com/Cecilapp/Cecil/pull/1796)
- docs: add jawira as a contributor for bug [`#1790`](https://github.com/Cecilapp/Cecil/pull/1790)
- docs: add magentix as a contributor for bug, and code [`#1789`](https://github.com/Cecilapp/Cecil/pull/1789)
- docs: add peter279k as a contributor for security, and code [`#1791`](https://github.com/Cecilapp/Cecil/pull/1791)
- docs: add benjaminhirsch as a contributor for bug, and code [`#1788`](https://github.com/Cecilapp/Cecil/pull/1788)
- docs: add ahnlak as a contributor for bug, code, and ideas [`#1787`](https://github.com/Cecilapp/Cecil/pull/1787)
- chore(deps): bump cocur/slugify from 4.4.0 to 4.5.0 [`#1785`](https://github.com/Cecilapp/Cecil/pull/1785)
- chore(deps-dev): bump phpunit/phpunit from 9.6.11 to 9.6.12 [`#1784`](https://github.com/Cecilapp/Cecil/pull/1784)
- chore(deps-dev): bump phpstan/phpstan from 1.10.33 to 1.10.34 [`#1783`](https://github.com/Cecilapp/Cecil/pull/1783)
- Update .all-contributorsrc [`13726fa`](https://github.com/Cecilapp/Cecil/commit/13726fa41621d155a65ab4a8b751ed3c01208cf1)
- Update contributors template.md [`1022a61`](https://github.com/Cecilapp/Cecil/commit/1022a61ca3e391acb76d56bd1bf1c69e06c4e487)
- chore: update (and fix) dependencies [`76ae68f`](https://github.com/Cecilapp/Cecil/commit/76ae68f1de01ed3ca2fabd1473f2920d85a9f2ee)
- chore: update deps [`fe390db`](https://github.com/Cecilapp/Cecil/commit/fe390dbceac458dcd80e7f7476117f38980b2d66)
- Update .styleci.yml [`4999e63`](https://github.com/Cecilapp/Cecil/commit/4999e636696d9ebaab72492891197a31d94a694e)
- chore: fix deps [`1adb67b`](https://github.com/Cecilapp/Cecil/commit/1adb67b20cc6ebed30ca9c75dcf824893755aaed)
- chore: cleaning code [`da2e8eb`](https://github.com/Cecilapp/Cecil/commit/da2e8eb998a61832c96c7f08564d05542a9cd820)
- docs: minor update of File Prefix [`16c2793`](https://github.com/Cecilapp/Cecil/commit/16c279393e5140e4955f170ceaf1d7b1e82ad242)
- Update README.md [`da81f01`](https://github.com/Cecilapp/Cecil/commit/da81f011546028b46004f27d9fd8571f986d7299)
- docs: update asset options [`d60cbad`](https://github.com/Cecilapp/Cecil/commit/d60cbad9ea1336ae81561416fbde552c11bc7111)
- chore: update deps [`59ab175`](https://github.com/Cecilapp/Cecil/commit/59ab17501a3896eb75e3451d958966a6be355097)
- Create .styleci.yml [`35ab637`](https://github.com/Cecilapp/Cecil/commit/35ab6375ba32216b1ba0c84f6355d189f798dd92)
- Update README.md [`165df8f`](https://github.com/Cecilapp/Cecil/commit/165df8f3022c2d41fea36c9297d99939ac54dec9)
- chore: update deps [`7bbfb03`](https://github.com/Cecilapp/Cecil/commit/7bbfb039d31aee48d58d380ae827f0469d5c21ff)

#### [7.47.1](https://github.com/Cecilapp/Cecil/compare/7.47.0...7.47.1)

> 12 September 2023

- Fix security issues [`#1782`](https://github.com/Cecilapp/Cecil/pull/1782)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.26.0 to 3.26.1 [`#1781`](https://github.com/Cecilapp/Cecil/pull/1781)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.25.1 to 3.26.0 [`#1779`](https://github.com/Cecilapp/Cecil/pull/1779)
- chore: update deps [`6356dc3`](https://github.com/Cecilapp/Cecil/commit/6356dc34190877dbbbd27de63e54680c8574b6f6)
- chore: update Markdown files [`e145738`](https://github.com/Cecilapp/Cecil/commit/e145738a721e789eb93862bb1cdb1560b3c3c130)
- Create SECURITY.md [`f2c394c`](https://github.com/Cecilapp/Cecil/commit/f2c394caaed9a9f269d54fc91b88738c6a016ca3)
- docs: fix CONTRIBUTING.md [`34fa42f`](https://github.com/Cecilapp/Cecil/commit/34fa42f0c933e99b432d86dd12ad33bd2617269d)
- docs: update SECURITY.md [`02c9953`](https://github.com/Cecilapp/Cecil/commit/02c995342d4f352eae5b778c6d048c310c317073)
- Update SECURITY.md [`d7d2b6e`](https://github.com/Cecilapp/Cecil/commit/d7d2b6ed296e7cf6ecddb561d2d4cf21114ec8b3)

#### [7.47.0](https://github.com/Cecilapp/Cecil/compare/7.46.10...7.47.0)

> 5 September 2023

- feat: add rel="me" links in metatags template [`bdd8fd4`](https://github.com/Cecilapp/Cecil/commit/bdd8fd4460d45b0ee649a6e96beda3778574a009)
- feat: option to override author in metatags [`ec4a2b0`](https://github.com/Cecilapp/Cecil/commit/ec4a2b06200dd038fd32a4d765a66b2c126072e0)

#### [7.46.10](https://github.com/Cecilapp/Cecil/compare/7.46.9...7.46.10)

> 5 September 2023

- chore(deps): bump actions/checkout from 3 to 4 [`#1778`](https://github.com/Cecilapp/Cecil/pull/1778)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.25.0 to 3.25.1 [`#1777`](https://github.com/Cecilapp/Cecil/pull/1777)
- chore: update deps [`c575808`](https://github.com/Cecilapp/Cecil/commit/c57580871bd53406b20c9c2b50bc4f95b28c757c)
- fix: JSON-LD title and image [`21f650f`](https://github.com/Cecilapp/Cecil/commit/21f650f1649b0ab23c07f0e3a663d3c585d400db)

#### [7.46.9](https://github.com/Cecilapp/Cecil/compare/7.46.8...7.46.9)

> 1 September 2023

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.24.0 to 3.25.0 [`#1776`](https://github.com/Cecilapp/Cecil/pull/1776)
- chore: update deps [`e142e89`](https://github.com/Cecilapp/Cecil/commit/e142e89ec3c3716598982b1a1f961f1e642086f5)
- feat: add "lastmod" variable (=updated) [`cbd6d60`](https://github.com/Cecilapp/Cecil/commit/cbd6d60f38b728cdca6441b4ca2fcdb137c45251)

#### [7.46.8](https://github.com/Cecilapp/Cecil/compare/7.46.7...7.46.8)

> 31 August 2023

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.23.0 to 3.24.0 [`#1774`](https://github.com/Cecilapp/Cecil/pull/1774)
- chore(deps): bump symfony/process from 5.4.26 to 5.4.28 [`#1769`](https://github.com/Cecilapp/Cecil/pull/1769)
- chore(deps): bump symfony/serializer from 5.4.26 to 5.4.28 [`#1773`](https://github.com/Cecilapp/Cecil/pull/1773)
- chore(deps): bump symfony/var-dumper from 5.4.26 to 5.4.28 [`#1772`](https://github.com/Cecilapp/Cecil/pull/1772)
- chore(deps): bump symfony/console from 5.4.26 to 5.4.28 [`#1771`](https://github.com/Cecilapp/Cecil/pull/1771)
- chore(deps): bump twig/intl-extra from 3.7.0 to 3.7.1 [`#1770`](https://github.com/Cecilapp/Cecil/pull/1770)
- chore(deps): bump symfony/polyfill-intl-icu from 1.27.0 to 1.28.0 [`#1768`](https://github.com/Cecilapp/Cecil/pull/1768)
- chore(deps): bump twig/twig from 3.7.0 to 3.7.1 [`#1767`](https://github.com/Cecilapp/Cecil/pull/1767)
- chore(deps-dev): bump phpstan/phpstan from 1.10.30 to 1.10.32 [`#1766`](https://github.com/Cecilapp/Cecil/pull/1766)
- chore(deps-dev): bump phpstan/phpstan from 1.10.29 to 1.10.30 [`#1765`](https://github.com/Cecilapp/Cecil/pull/1765)
- chore: update deps [`1374e27`](https://github.com/Cecilapp/Cecil/commit/1374e27a6301e0254691205df40c5f61505188fd)
- fix: JSON-LD template [`136117f`](https://github.com/Cecilapp/Cecil/commit/136117f5f97d97096b3c7dab186508120ac50579)

#### [7.46.7](https://github.com/Cecilapp/Cecil/compare/7.46.6...7.46.7)

> 21 August 2023

- feat: block to extend feeds [`4b0bd9d`](https://github.com/Cecilapp/Cecil/commit/4b0bd9dc3b1af72b8e8f827106e95711747e75b4)

#### [7.46.6](https://github.com/Cecilapp/Cecil/compare/7.46.5...7.46.6)

> 21 August 2023

- fix: default meta title [`e09c2ca`](https://github.com/Cecilapp/Cecil/commit/e09c2caaba2ebb95b8fc31d7e15d0d01f8614a1a)

#### [7.46.5](https://github.com/Cecilapp/Cecil/compare/7.46.4...7.46.5)

> 21 August 2023

- fix: metatags and oembed [`#1764`](https://github.com/Cecilapp/Cecil/pull/1764)

#### [7.46.4](https://github.com/Cecilapp/Cecil/compare/7.46.3...7.46.4)

> 18 August 2023

- fix: oembed template [`827aa7b`](https://github.com/Cecilapp/Cecil/commit/827aa7b1e89f6ef33ff8371f78fd760bc547c7f4)
- fix: JSON-LD template [`e811846`](https://github.com/Cecilapp/Cecil/commit/e8118463f7d2b50a986e0eb628679415ca868f88)
- fix: iframe video poster [`ce6865b`](https://github.com/Cecilapp/Cecil/commit/ce6865b881fa3216c0fd9e76fe0bf1df12f85f47)

#### [7.46.3](https://github.com/Cecilapp/Cecil/compare/7.46.2...7.46.3)

> 17 August 2023

- fix: metatags OG video type [`803fff6`](https://github.com/Cecilapp/Cecil/commit/803fff61e97b4e76cbdfb7f4da566cbdef4d86be)

#### [7.46.2](https://github.com/Cecilapp/Cecil/compare/7.46.1...7.46.2)

> 17 August 2023

- fix: should not preload OG image [`5e42bdd`](https://github.com/Cecilapp/Cecil/commit/5e42bdd54f112248f19f5e6e6060b74bfc7de939)

#### [7.46.1](https://github.com/Cecilapp/Cecil/compare/7.46.0...7.46.1)

> 17 August 2023

- fix: metatags and embed templates [`#1763`](https://github.com/Cecilapp/Cecil/pull/1763)
- fix: metatags and embeded data [`0efae89`](https://github.com/Cecilapp/Cecil/commit/0efae89026110dbfc85021da416ce6bf4c4ac478)
- docs: add asset.video [`d78f9f3`](https://github.com/Cecilapp/Cecil/commit/d78f9f31dbb3c8114caceaffdbb81285f61c94d0)
- refactor: clean code [`3bc85fd`](https://github.com/Cecilapp/Cecil/commit/3bc85fd2c225724a3b4d81fabc0fed0d3954f5ec)

#### [7.46.0](https://github.com/Cecilapp/Cecil/compare/7.45.0...7.46.0)

> 16 August 2023

- feat: video formats and embed layouts [`#1762`](https://github.com/Cecilapp/Cecil/pull/1762)

#### [7.45.0](https://github.com/Cecilapp/Cecil/compare/7.44.2...7.45.0)

> 16 August 2023

- feat: Get MP4 properties with `asset.video` [`#1761`](https://github.com/Cecilapp/Cecil/pull/1761)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.22.0 to 3.23.0 [`#1760`](https://github.com/Cecilapp/Cecil/pull/1760)
- chore(deps-dev): bump phpstan/phpstan from 1.10.28 to 1.10.29 [`#1759`](https://github.com/Cecilapp/Cecil/pull/1759)
- chore(deps): bump benjaminhoegh/parsedown-toc from 1.4.3 to 1.5 [`#1758`](https://github.com/Cecilapp/Cecil/pull/1758)
- chore: update deps [`9c702ee`](https://github.com/Cecilapp/Cecil/commit/9c702ee1794c1a32095e08f5b350dbdf5254d9e1)

#### [7.44.2](https://github.com/Cecilapp/Cecil/compare/7.44.1...7.44.2)

> 11 August 2023

- fix: alternate feed link title [`449d06c`](https://github.com/Cecilapp/Cecil/commit/449d06c5750fb48de6b15dfa2b6274750e0e9d53)

#### [7.44.1](https://github.com/Cecilapp/Cecil/compare/7.44.0...7.44.1)

> 10 August 2023

- chore(deps-dev): bump phpstan/phpstan from 1.10.27 to 1.10.28 [`#1757`](https://github.com/Cecilapp/Cecil/pull/1757)
- chore(deps): bump cocur/slugify from 4.3.0 to 4.4.0 [`#1756`](https://github.com/Cecilapp/Cecil/pull/1756)
- chore(deps-dev): bump phpstan/phpstan from 1.10.26 to 1.10.27 [`#1755`](https://github.com/Cecilapp/Cecil/pull/1755)
- chore(deps): bump jaywcjlove/changelog-generator from 1.9.4 to 1.9.5 [`#1754`](https://github.com/Cecilapp/Cecil/pull/1754)
- chore(deps): bump jaywcjlove/changelog-generator from 1.9.3 to 1.9.4 [`#1753`](https://github.com/Cecilapp/Cecil/pull/1753)
- fix: alternates feed link [`cf257a6`](https://github.com/Cecilapp/Cecil/commit/cf257a62b742fc2a0b4003da061d24fc296297bc)

#### [7.44.0](https://github.com/Cecilapp/Cecil/compare/7.43.2...7.44.0)

> 2 August 2023

- chore(deps): bump symfony/process from 5.4.24 to 5.4.26 [`#1747`](https://github.com/Cecilapp/Cecil/pull/1747)
- chore(deps): bump symfony/var-dumper from 5.4.25 to 5.4.26 [`#1752`](https://github.com/Cecilapp/Cecil/pull/1752)
- chore(deps): bump symfony/finder from 5.4.21 to 5.4.27 [`#1751`](https://github.com/Cecilapp/Cecil/pull/1751)
- chore(deps): bump symfony/serializer from 5.4.25 to 5.4.26 [`#1750`](https://github.com/Cecilapp/Cecil/pull/1750)
- chore(deps): bump symfony/config from 5.4.21 to 5.4.26 [`#1749`](https://github.com/Cecilapp/Cecil/pull/1749)
- chore(deps): bump symfony/console from 5.4.24 to 5.4.26 [`#1748`](https://github.com/Cecilapp/Cecil/pull/1748)
- chore(deps): bump symfony/property-access from 5.4.22 to 5.4.26 [`#1746`](https://github.com/Cecilapp/Cecil/pull/1746)
- chore(deps): bump symfony/twig-bridge from 5.4.22 to 5.4.26 [`#1745`](https://github.com/Cecilapp/Cecil/pull/1745)
- chore(deps): bump spatie/image-optimizer from 1.7.0 to 1.7.1 [`#1744`](https://github.com/Cecilapp/Cecil/pull/1744)
- chore(deps): bump twig/twig from 3.6.1 to 3.7.0 [`#1743`](https://github.com/Cecilapp/Cecil/pull/1743)
- chore(deps): bump spatie/image-optimizer from 1.6.4 to 1.7.0 [`#1741`](https://github.com/Cecilapp/Cecil/pull/1741)
- chore(deps-dev): bump phpstan/phpstan from 1.10.25 to 1.10.26 [`#1740`](https://github.com/Cecilapp/Cecil/pull/1740)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.21.0 to 3.22.0 [`#1739`](https://github.com/Cecilapp/Cecil/pull/1739)
- chore(deps): bump jaywcjlove/changelog-generator from 1.9.2 to 1.9.3 [`#1738`](https://github.com/Cecilapp/Cecil/pull/1738)
- chore(deps-dev): bump phpunit/phpunit from 9.6.9 to 9.6.10 [`#1737`](https://github.com/Cecilapp/Cecil/pull/1737)
- chore(deps-dev): bump phpstan/phpstan from 1.10.24 to 1.10.25 [`#1736`](https://github.com/Cecilapp/Cecil/pull/1736)
- chore(deps-dev): bump phpstan/phpstan from 1.10.23 to 1.10.24 [`#1735`](https://github.com/Cecilapp/Cecil/pull/1735)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.20.0 to 3.21.0 [`#1734`](https://github.com/Cecilapp/Cecil/pull/1734)
- feat: option to disable default metatag image [`47c729d`](https://github.com/Cecilapp/Cecil/commit/47c729d2f47610a0c5a72e80928afd6df03fd55f)

#### [7.43.2](https://github.com/Cecilapp/Cecil/compare/7.43.1...7.43.2)

> 5 July 2023

- fix: default layout CSS [`a5a2156`](https://github.com/Cecilapp/Cecil/commit/a5a21564033a900654b4b9994fedb1a99659c96e)
- chore: update deps [`f91c28d`](https://github.com/Cecilapp/Cecil/commit/f91c28dcc81031024fba4ec264ba4a27d8795dd0)
- chore: fix code comment [`3db37e4`](https://github.com/Cecilapp/Cecil/commit/3db37e4360d1cd83f28371aa26453491ba081c1d)

#### [7.43.1](https://github.com/Cecilapp/Cecil/compare/7.43.0...7.43.1)

> 3 July 2023

- chore(deps): bump dependabot/fetch-metadata from 1.5.1 to 1.6.0 [`#1731`](https://github.com/Cecilapp/Cecil/pull/1731)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.19.2 to 3.20.0 [`#1730`](https://github.com/Cecilapp/Cecil/pull/1730)
- chore(deps): bump symfony/filesystem from 5.4.23 to 5.4.25 [`#1728`](https://github.com/Cecilapp/Cecil/pull/1728)
- chore(deps): bump symfony/serializer from 5.4.24 to 5.4.25 [`#1727`](https://github.com/Cecilapp/Cecil/pull/1727)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.18.0 to 3.19.2 [`#1726`](https://github.com/Cecilapp/Cecil/pull/1726)
- Create authoring-content.md [`d110863`](https://github.com/Cecilapp/Cecil/commit/d110863e910c0d92c7e964191c81b8b31e01c530)
- Delete markdown.md [`9377e9b`](https://github.com/Cecilapp/Cecil/commit/9377e9bac07bfe8a1763ab217f24db8135736fb6)
- chore: update deps [`98172c0`](https://github.com/Cecilapp/Cecil/commit/98172c003b0554d9fe31aae0a3fd12e2fc557ca9)
- fix: default layouts [`089f862`](https://github.com/Cecilapp/Cecil/commit/089f86204333396994a4d2ae5d033f81705cf29b)
- chore: update deps [`f963d1a`](https://github.com/Cecilapp/Cecil/commit/f963d1a53d1672712b2e121ce161bb9514ee31b8)
- fix: page.filepath if virtual page [`d3e2790`](https://github.com/Cecilapp/Cecil/commit/d3e27901db1c0bcc3ef6a114da93206cbe22b0d6)
- chore: update skeleton about page [`2c8862f`](https://github.com/Cecilapp/Cecil/commit/2c8862f27ef1eeb4f3a5b54b445c45efc6b57a53)
- Update Page 1.md [`94490d4`](https://github.com/Cecilapp/Cecil/commit/94490d4b0712199f89d859128776edde363f9bc1)

#### [7.43.0](https://github.com/Cecilapp/Cecil/compare/7.42.0...7.43.0)

> 22 June 2023

- chore(deps): bump jaywcjlove/changelog-generator from 1.9.1 to 1.9.2 [`#1724`](https://github.com/Cecilapp/Cecil/pull/1724)
- chore(deps-dev): bump phpstan/phpstan from 1.10.19 to 1.10.20 [`#1723`](https://github.com/Cecilapp/Cecil/pull/1723)
- fix: dependencies [`874bd8a`](https://github.com/Cecilapp/Cecil/commit/874bd8a353677f0ee89bee2593943d738bcfad40)
- refactor: skeleton templates [`c25b446`](https://github.com/Cecilapp/Cecil/commit/c25b446dd9595803fc3b62ad9983e8a84c196a92)
- feat: new dump function [`24f848a`](https://github.com/Cecilapp/Cecil/commit/24f848a8ffc2546ac61d0d9e5391c092859e792a)
- refactor: default templates [`be7f21e`](https://github.com/Cecilapp/Cecil/commit/be7f21eb7513d3e5f98c295d8c122b4d0f1c0be8)
- chore: update deps [`2f90105`](https://github.com/Cecilapp/Cecil/commit/2f90105d065e5c24f945886496e9f9f0c0dbf034)
- chore: update translation file [`c3946e4`](https://github.com/Cecilapp/Cecil/commit/c3946e48c25b94cb71c52031772a5001dc605b8e)
- Update markdown.md [`1edbdb2`](https://github.com/Cecilapp/Cecil/commit/1edbdb2ff6ce79f63c1e8479ea374fc8dd5e98ee)

#### [7.42.0](https://github.com/Cecilapp/Cecil/compare/7.41.1...7.42.0)

> 21 June 2023

- feat: better default templates [`#1722`](https://github.com/Cecilapp/Cecil/pull/1722)
- chore(deps): bump jaywcjlove/changelog-generator from 1.7.0 to 1.9.1 [`#1721`](https://github.com/Cecilapp/Cecil/pull/1721)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.17.0 to 3.18.0 [`#1720`](https://github.com/Cecilapp/Cecil/pull/1720)
- chore(deps-dev): bump phpstan/phpstan from 1.10.18 to 1.10.19 [`#1719`](https://github.com/Cecilapp/Cecil/pull/1719)
- chore(deps): bump jaywcjlove/changelog-generator from 1.6.4 to 1.7.0 [`#1718`](https://github.com/Cecilapp/Cecil/pull/1718)

#### [7.41.1](https://github.com/Cecilapp/Cecil/compare/7.41.0...7.41.1)

> 13 June 2023

- fix: do not converts SVG to WebP [`cf1047b`](https://github.com/Cecilapp/Cecil/commit/cf1047bc5c5058c18497afee0a0806b0020d0b53)

#### [7.41.0](https://github.com/Cecilapp/Cecil/compare/7.40.3...7.41.0)

> 13 June 2023

- chore(deps-dev): bump phpunit/phpunit from 9.6.8 to 9.6.9 [`#1716`](https://github.com/Cecilapp/Cecil/pull/1716)
- chore: update deps [`b44f88f`](https://github.com/Cecilapp/Cecil/commit/b44f88f401a04db0d78bd24d4c31f9691334f15e)
- feat: add SVG format support CDN Image [`1a3e5db`](https://github.com/Cecilapp/Cecil/commit/1a3e5db2cdbea0e158f8aa0d30e86b3380ec99df)

#### [7.40.3](https://github.com/Cecilapp/Cecil/compare/7.40.2...7.40.3)

> 11 June 2023

- fix: command `pages` argument parsing [`1b4e9d9`](https://github.com/Cecilapp/Cecil/commit/1b4e9d9870b92ea00cd7460a605f0f63df3cf2a4)

#### [7.40.2](https://github.com/Cecilapp/Cecil/compare/7.40.1...7.40.2)

> 10 June 2023

- chore(deps): bump twig/twig from 3.6.0 to 3.6.1 [`#1715`](https://github.com/Cecilapp/Cecil/pull/1715)
- chore(deps): bump matthiasmullie/minify from 1.3.70 to 1.3.71 [`#1714`](https://github.com/Cecilapp/Cecil/pull/1714)
- chore(deps-dev): bump phpstan/phpstan from 1.10.16 to 1.10.18 [`#1713`](https://github.com/Cecilapp/Cecil/pull/1713)
- Update README.md [`55fb3ec`](https://github.com/Cecilapp/Cecil/commit/55fb3ec75b239e07388874df7b2a59af2dc721ca)
- fix: Google Fonts hack extension [`4578df4`](https://github.com/Cecilapp/Cecil/commit/4578df4eac4b1454524fc79e2231751dd9b0c308)
- chore: add "code" script [`3120c05`](https://github.com/Cecilapp/Cecil/commit/3120c0506029335fc648d82cdcebd8acfeaf79a5)

#### [7.40.1](https://github.com/Cecilapp/Cecil/compare/7.40.0...7.40.1)

> 6 June 2023

- chore(deps-dev): bump phpstan/phpstan from 1.10.15 to 1.10.16 [`#1712`](https://github.com/Cecilapp/Cecil/pull/1712)
- fix: site.page [`f2b2914`](https://github.com/Cecilapp/Cecil/commit/f2b2914b0a0a65b5a86fff7d0d22b124d0b05511)

#### [7.40.0](https://github.com/Cecilapp/Cecil/compare/7.39.4...7.40.0)

> 4 June 2023

- feat: add i18n support to taxonomy [`#1711`](https://github.com/Cecilapp/Cecil/pull/1711)
- chore: update deps [`9cb480c`](https://github.com/Cecilapp/Cecil/commit/9cb480c0e6d1890ef94469b42f43344a35d13206)
- fix: date format for localizeddate [`fa52e59`](https://github.com/Cecilapp/Cecil/commit/fa52e59b9c5c38e228ef81fa61e3cfe3c257983f)

#### [7.39.4](https://github.com/Cecilapp/Cecil/compare/7.39.3...7.39.4)

> 29 May 2023

- chore(deps): bump symfony/translation from 5.4.22 to 5.4.24 [`#1710`](https://github.com/Cecilapp/Cecil/pull/1710)
- chore(deps): bump symfony/console from 5.4.23 to 5.4.24 [`#1709`](https://github.com/Cecilapp/Cecil/pull/1709)
- chore(deps-dev): bump symfony/var-dumper from 5.4.23 to 5.4.24 [`#1707`](https://github.com/Cecilapp/Cecil/pull/1707)
- chore(deps): bump wapmorgan/mp3info from 0.0.8 to 0.0.10 [`#1706`](https://github.com/Cecilapp/Cecil/pull/1706)
- chore(deps): bump symfony/process from 5.4.23 to 5.4.24 [`#1705`](https://github.com/Cecilapp/Cecil/pull/1705)
- refactor: better code comments [`47e97b6`](https://github.com/Cecilapp/Cecil/commit/47e97b6cf9607c1b37b36f1f68408f6393198c1c)
- fix: do not remove section of excluded pages [`5fa069a`](https://github.com/Cecilapp/Cecil/commit/5fa069ace326e6be9d1aac7119caf5b0115d6431)

#### [7.39.3](https://github.com/Cecilapp/Cecil/compare/7.39.2...7.39.3)

> 25 May 2023

- fix: live reload script injection [`2952dca`](https://github.com/Cecilapp/Cecil/commit/2952dcaf7bbf5a96ad6a0d3396adf19debf22fee)

#### [7.39.2](https://github.com/Cecilapp/Cecil/compare/7.39.1...7.39.2)

> 24 May 2023

- refactor: enhances show:config command [`46ba40e`](https://github.com/Cecilapp/Cecil/commit/46ba40efd4f4a8c1239c74a170f83e6bd12e0b46)

#### [7.39.1](https://github.com/Cecilapp/Cecil/compare/7.39.0...7.39.1)

> 24 May 2023

- chore(deps): bump dependabot/fetch-metadata from 1.5.0 to 1.5.1 [`#1702`](https://github.com/Cecilapp/Cecil/pull/1702)
- fix: show:content command [`9bd526c`](https://github.com/Cecilapp/Cecil/commit/9bd526cd606a79d6badada2c31a3005e5790754b)
- Update assets.html.twig [`f9dca35`](https://github.com/Cecilapp/Cecil/commit/f9dca356d69e3f6010760b67f49a9bdcfc37da5e)
- Update phpunit.xml.dist [`b2259b8`](https://github.com/Cecilapp/Cecil/commit/b2259b8cb8687afc42205df00ec4847ea4e3043a)
- Update assets.html.twig [`827b400`](https://github.com/Cecilapp/Cecil/commit/827b400d01f72ee6be00dec66225eac5cd6545d2)
- Update phpunit.xml.dist [`a9e9336`](https://github.com/Cecilapp/Cecil/commit/a9e9336618f467a969b8d0dee2bc24ee262ac24c)
- refactor: enhances code [`cfa8566`](https://github.com/Cecilapp/Cecil/commit/cfa85663646df501cda53fb4a08545b1cd0ba2de)

#### [7.39.0](https://github.com/Cecilapp/Cecil/compare/7.38.0...7.39.0)

> 24 May 2023

- feat: enhances timing info [`#1701`](https://github.com/Cecilapp/Cecil/pull/1701)
- chore(deps): bump dependabot/fetch-metadata from 1.4.0 to 1.5.0 [`#1700`](https://github.com/Cecilapp/Cecil/pull/1700)
- refactor: enhances code [`2dc7638`](https://github.com/Cecilapp/Cecil/commit/2dc7638c245319be8998646d5820ffc51b026dfc)
- chore: update markdownlint-cli [`ad05eec`](https://github.com/Cecilapp/Cecil/commit/ad05eecf756708c276aba01868a5b8d44721c85e)

#### [7.38.0](https://github.com/Cecilapp/Cecil/compare/7.37.1...7.38.0)

> 23 May 2023

- refactor: ID of localized pages [`#1698`](https://github.com/Cecilapp/Cecil/pull/1698)
- refactor: clean code [`b758c54`](https://github.com/Cecilapp/Cecil/commit/b758c548fac08c5c402032cda6f914fd85d22836)

#### [7.37.1](https://github.com/Cecilapp/Cecil/compare/7.37.0...7.37.1)

> 23 May 2023

- perf: native_function_invocation [`#1697`](https://github.com/Cecilapp/Cecil/pull/1697)
- fix: pagination sorting [`0934f5c`](https://github.com/Cecilapp/Cecil/commit/0934f5c8604a6d4e4e755b4cd58f2a3169be8fbc)
- chore: update deps [`673848e`](https://github.com/Cecilapp/Cecil/commit/673848e48432558b3763899c578f1e8e79ee1017)
- chore: update deps [`f2fc114`](https://github.com/Cecilapp/Cecil/commit/f2fc114311d67078efa5b62b52d8a681561de4fe)
- fix: getIdWithoutLang() [`34ad8f4`](https://github.com/Cecilapp/Cecil/commit/34ad8f45a5200df06d783669bf3d98431408aca5)
- refactor: clean code [`218aa40`](https://github.com/Cecilapp/Cecil/commit/218aa401b26c86b8f3740945088142f1ea7a04f3)

#### [7.37.0](https://github.com/Cecilapp/Cecil/compare/7.36.8...7.37.0)

> 22 May 2023

- feat: enhances pagination [`#1696`](https://github.com/Cecilapp/Cecil/pull/1696)

#### [7.36.8](https://github.com/Cecilapp/Cecil/compare/7.36.7...7.36.8)

> 19 May 2023

- chore: update deps [`a7c09c2`](https://github.com/Cecilapp/Cecil/commit/a7c09c295a064bd41b88abd155c9c8c3ba243196)
- fix: metatags favicon asset [`abead7c`](https://github.com/Cecilapp/Cecil/commit/abead7c8fe297095e3f44d3b6b57da69d493c3c0)

#### [7.36.7](https://github.com/Cecilapp/Cecil/compare/7.36.6...7.36.7)

> 11 May 2023

- chore(deps-dev): bump phpunit/phpunit from 9.6.7 to 9.6.8 [`#1693`](https://github.com/Cecilapp/Cecil/pull/1693)
- chore(deps-dev): bump phpstan/phpstan from 1.10.14 to 1.10.15 [`#1692`](https://github.com/Cecilapp/Cecil/pull/1692)
- Update test.yml [`0a7d5a6`](https://github.com/Cecilapp/Cecil/commit/0a7d5a66bbd93ec5f72f56977ce3cb2217ba0ac3)
- chore: update deps [`a3855a8`](https://github.com/Cecilapp/Cecil/commit/a3855a89fe2ec80cf5805f82cae2d7e10a4af919)
- fix: console debug mode [`bba6992`](https://github.com/Cecilapp/Cecil/commit/bba699238635194d8d10d0b353510955bc3886a2)
- Update AbstractCommand.php [`73b7696`](https://github.com/Cecilapp/Cecil/commit/73b76968a30b701dcf571968d24ff565b9632ad2)
- Revert "Update composer.json" [`1a11ed1`](https://github.com/Cecilapp/Cecil/commit/1a11ed17d0c3a3a230f753f7273bfb03a1aec8d0)
- Update composer.json [`38390a4`](https://github.com/Cecilapp/Cecil/commit/38390a4ded4cb2f632c9cc209f0e6e0f6db67564)
- fix: clear-cache cmd option [`b92ace4`](https://github.com/Cecilapp/Cecil/commit/b92ace465b3d8989ad7ea42e1592a7208c767c4f)

#### [7.36.6](https://github.com/Cecilapp/Cecil/compare/7.36.5...7.36.6)

> 9 May 2023

- docs: update metatags [`3fd032b`](https://github.com/Cecilapp/Cecil/commit/3fd032b27bd458b36267282d452228116ec72b35)
- fix: logo in JSON-LD [`6cfed7a`](https://github.com/Cecilapp/Cecil/commit/6cfed7aa51e3514d556c10567d66f0cb3d786615)

#### [7.36.5](https://github.com/Cecilapp/Cecil/compare/7.36.4...7.36.5)

> 7 May 2023

- chore(deps): bump twig/intl-extra from 3.5.1 to 3.6.0 [`#1690`](https://github.com/Cecilapp/Cecil/pull/1690)
- chore(deps): bump symfony/console from 5.4.22 to 5.4.23 [`#1689`](https://github.com/Cecilapp/Cecil/pull/1689)
- chore(deps): bump symfony/filesystem from 5.4.21 to 5.4.23 [`#1688`](https://github.com/Cecilapp/Cecil/pull/1688)
- chore(deps): bump symfony/yaml from 5.4.21 to 5.4.23 [`#1687`](https://github.com/Cecilapp/Cecil/pull/1687)
- chore(deps): bump symfony/serializer from 5.4.22 to 5.4.23 [`#1686`](https://github.com/Cecilapp/Cecil/pull/1686)
- chore(deps-dev): bump symfony/var-dumper from 5.4.22 to 5.4.23 [`#1685`](https://github.com/Cecilapp/Cecil/pull/1685)
- chore(deps): bump symfony/process from 5.4.22 to 5.4.23 [`#1684`](https://github.com/Cecilapp/Cecil/pull/1684)
- chore: update deps [`060d208`](https://github.com/Cecilapp/Cecil/commit/060d20833b0007dfa968060f35042e7d4ae048e3)
- Update test.yml [`129ac02`](https://github.com/Cecilapp/Cecil/commit/129ac0272afbcce07fffe3c07e626578cbed1ac6)
- Update test.yml [`002298c`](https://github.com/Cecilapp/Cecil/commit/002298cc05e06ca4c09f87592b4f457ef54c2211)
- Update test.yml [`caee754`](https://github.com/Cecilapp/Cecil/commit/caee7547a9a041019d07214a98556c5fb217e0e8)
- Update test.yml [`2c040a3`](https://github.com/Cecilapp/Cecil/commit/2c040a3e08c80dd43ccd4fa353a54d631fd9efb9)
- Update test.yml [`b581608`](https://github.com/Cecilapp/Cecil/commit/b5816083a7341f6dd088235b60c1c1af1e4aa10f)
- perf: composer dump-autoloader for release [`1fbda78`](https://github.com/Cecilapp/Cecil/commit/1fbda78648a2a833f148356c0d8a97c0ac877b38)
- Update test.yml [`74032a3`](https://github.com/Cecilapp/Cecil/commit/74032a3e77f8b41691c35267ce8836c46d400ef0)
- Update test.yml [`b02d69b`](https://github.com/Cecilapp/Cecil/commit/b02d69bf94fa043227878cc49654a4e6c06cbe75)
- Update test.yml [`1a27106`](https://github.com/Cecilapp/Cecil/commit/1a271065729d53104d4962854c1250857bce59ca)
- Update test.yml [`d7d001a`](https://github.com/Cecilapp/Cecil/commit/d7d001a2dec936dd251ff5b45d89f90cc08d06a3)

#### [7.36.4](https://github.com/Cecilapp/Cecil/compare/7.36.3...7.36.4)

> 26 April 2023

- refactor: enhances step logged messages [`#1682`](https://github.com/Cecilapp/Cecil/pull/1682)

#### [7.36.3](https://github.com/Cecilapp/Cecil/compare/7.36.2...7.36.3)

> 25 April 2023

- fix: JSON templates [`#1681`](https://github.com/Cecilapp/Cecil/pull/1681)
- chore: update deps [`3ac5f66`](https://github.com/Cecilapp/Cecil/commit/3ac5f6678c7dec414f0290f1e2928b2cdeb59cad)

#### [7.36.2](https://github.com/Cecilapp/Cecil/compare/7.36.1...7.36.2)

> 24 April 2023

- fix: handle remote asset with query string [`#1680`](https://github.com/Cecilapp/Cecil/pull/1680)
- chore(deps-dev): bump phpstan/phpstan from 1.10.13 to 1.10.14 [`#1679`](https://github.com/Cecilapp/Cecil/pull/1679)
- chore(deps): bump guzzlehttp/psr7 from 2.4.4 to 2.5.0 [`#1677`](https://github.com/Cecilapp/Cecil/pull/1677)
- chore(deps): bump dependabot/fetch-metadata from 1.3.5 to 1.4.0 [`#1675`](https://github.com/Cecilapp/Cecil/pull/1675)
- chore: deploy docs on PR [`d44afa8`](https://github.com/Cecilapp/Cecil/commit/d44afa81811f0ddcb29675cd84e4fd1292fbabe9)

#### [7.36.1](https://github.com/Cecilapp/Cecil/compare/7.36.0...7.36.1)

> 17 April 2023

- fix: Added script tags to live reload script [`#1674`](https://github.com/Cecilapp/Cecil/pull/1674)
- refactor: cleaning code [`c4c4036`](https://github.com/Cecilapp/Cecil/commit/c4c4036f84d4a14b43033c146019fc4e77a50233)

#### [7.36.0](https://github.com/Cecilapp/Cecil/compare/7.35.2...7.36.0)

> 15 April 2023

- feat: new taxonomy template lookup rule [`#1671`](https://github.com/Cecilapp/Cecil/pull/1671)
- chore(deps-dev): bump phpunit/phpunit from 9.6.6 to 9.6.7 [`#1668`](https://github.com/Cecilapp/Cecil/pull/1668)
- chore(deps-dev): bump phpstan/phpstan from 1.10.12 to 1.10.13 [`#1667`](https://github.com/Cecilapp/Cecil/pull/1667)
- chore(deps-dev): bump phpstan/phpstan from 1.10.11 to 1.10.12 [`#1666`](https://github.com/Cecilapp/Cecil/pull/1666)
- refactor: enhances code [`80f8d2f`](https://github.com/Cecilapp/Cecil/commit/80f8d2f5f932f2ae16543d072e125993dbaf4dbe)
- docs: minor fix [`e432434`](https://github.com/Cecilapp/Cecil/commit/e43243484e8fe9cd1e8aba4076a1a3a677712132)

#### [7.35.2](https://github.com/Cecilapp/Cecil/compare/7.35.1...7.35.2)

> 12 April 2023

- docs: enhances documentation [`64f8afa`](https://github.com/Cecilapp/Cecil/commit/64f8afa01f0ade6a90c8009d66faa88c34ca1367)
- tests: add tests for image asset handling [`fd6095b`](https://github.com/Cecilapp/Cecil/commit/fd6095b89f19cc7171a2593ed71914d9fb5ba2f8)
- chore: update deps [`e55762a`](https://github.com/Cecilapp/Cecil/commit/e55762abf724a095c19656b6a739ded290a71932)
- refactor: enhances code [`ad62dbf`](https://github.com/Cecilapp/Cecil/commit/ad62dbf1851d5f60ae3af3c5a561f50156c6091e)
- fix: favicons generation [`50ebb21`](https://github.com/Cecilapp/Cecil/commit/50ebb21ee0407c2b720ac0627e541fcf3bb540bf)
- docs: enhances documentation [`0019a38`](https://github.com/Cecilapp/Cecil/commit/0019a38d4c476c74cbb4e37e6df9cb2c9e6aa489)
- docs: minor enhancements [`7a64285`](https://github.com/Cecilapp/Cecil/commit/7a642854b00c96a414dc8865c995a8736e012e12)
- docs: minor fix [`151b660`](https://github.com/Cecilapp/Cecil/commit/151b660f0c569b0f5f04ca3fbf6b985c6a7dd99b)

#### [7.35.1](https://github.com/Cecilapp/Cecil/compare/7.35.0...7.35.1)

> 11 April 2023

- fix: html filter [`6496151`](https://github.com/Cecilapp/Cecil/commit/6496151028c2b0a67ac401670e8b8b224e4d07a4)

#### [7.35.0](https://github.com/Cecilapp/Cecil/compare/7.34.1...7.35.0)

> 11 April 2023

- feat: images functions and filters [`#1665`](https://github.com/Cecilapp/Cecil/pull/1665)
- refactor: better images handling [`0471add`](https://github.com/Cecilapp/Cecil/commit/0471addd525b0afbec9b288fea1aec398593ade0)
- docs: update templates [`0ed1582`](https://github.com/Cecilapp/Cecil/commit/0ed15825dc6bc5ebf8daaf2a71775e21fb3083fe)

#### [7.34.1](https://github.com/Cecilapp/Cecil/compare/7.34.0...7.34.1)

> 7 April 2023

- Update alternates-languages.html.twig [`9f8cf92`](https://github.com/Cecilapp/Cecil/commit/9f8cf92a16f0ec19000184d4f24bea5c6df3fad5)
- fix: dataurl filter with SVG [`0a6ade7`](https://github.com/Cecilapp/Cecil/commit/0a6ade7b34d28cdcda32298b1d8bc10726107717)

#### [7.34.0](https://github.com/Cecilapp/Cecil/compare/7.33.5...7.34.0)

> 6 April 2023

- feat: image LQIP filter [`#1664`](https://github.com/Cecilapp/Cecil/pull/1664)
- chore(deps-dev): bump phpstan/phpstan from 1.10.10 to 1.10.11 [`#1663`](https://github.com/Cecilapp/Cecil/pull/1663)
- chore(deps-dev): bump phpstan/phpstan from 1.10.9 to 1.10.10 [`#1662`](https://github.com/Cecilapp/Cecil/pull/1662)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.15.1 to 3.16.0 [`#1661`](https://github.com/Cecilapp/Cecil/pull/1661)
- chore(deps): bump symfony/property-access from 5.4.21 to 5.4.22 [`#1660`](https://github.com/Cecilapp/Cecil/pull/1660)
- chore(deps): bump symfony/serializer from 5.4.15 to 5.4.22 [`#1659`](https://github.com/Cecilapp/Cecil/pull/1659)
- chore(deps): bump symfony/console from 5.4.21 to 5.4.22 [`#1658`](https://github.com/Cecilapp/Cecil/pull/1658)
- chore(deps-dev): bump symfony/var-dumper from 5.4.21 to 5.4.22 [`#1657`](https://github.com/Cecilapp/Cecil/pull/1657)
- chore(deps): bump symfony/process from 5.4.21 to 5.4.22 [`#1656`](https://github.com/Cecilapp/Cecil/pull/1656)
- chore(deps): bump symfony/translation from 5.4.21 to 5.4.22 [`#1655`](https://github.com/Cecilapp/Cecil/pull/1655)
- chore(deps): bump symfony/twig-bridge from 5.4.21 to 5.4.22 [`#1654`](https://github.com/Cecilapp/Cecil/pull/1654)
- chore(deps-dev): bump phpstan/phpstan from 1.10.8 to 1.10.9 [`#1653`](https://github.com/Cecilapp/Cecil/pull/1653)
- chore(deps-dev): bump phpunit/phpunit from 9.6.5 to 9.6.6 [`#1652`](https://github.com/Cecilapp/Cecil/pull/1652)
- chore(deps-dev): bump phpstan/phpstan from 1.10.7 to 1.10.8 [`#1651`](https://github.com/Cecilapp/Cecil/pull/1651)
- chore: update deps [`0c461ca`](https://github.com/Cecilapp/Cecil/commit/0c461ca8bf50519ce7239b3baec8ba7ce5d48db7)
- feat: enhances Asset data IRL [`5fd438a`](https://github.com/Cecilapp/Cecil/commit/5fd438a98dd7fc7412dc1e8fbf76f4d6b72c8353)
- docs: imgix CDN example [`f33dabb`](https://github.com/Cecilapp/Cecil/commit/f33dabb8e065c45393fc43753b3510c7db3e9d6a)
- chore: update deps [`5faf212`](https://github.com/Cecilapp/Cecil/commit/5faf2121cfac351ad2a6c5fa94c0ceff48cdb299)
- refactor: better image handling [`6c35831`](https://github.com/Cecilapp/Cecil/commit/6c3583161a8ee21d877d555fce88a38f616b8e68)
- Update 4-Configuration.md [`d8b5703`](https://github.com/Cecilapp/Cecil/commit/d8b5703b0867ddda0be9c7b03d28c7434d423ff3)

#### [7.33.5](https://github.com/Cecilapp/Cecil/compare/7.33.4...7.33.5)

> 24 March 2023

- chore: update deps [`2f986a2`](https://github.com/Cecilapp/Cecil/commit/2f986a25c0d24fd54b83119486a218c80c20366e)
- docs: clean CDN configuration [`b466bcf`](https://github.com/Cecilapp/Cecil/commit/b466bcf4f2f0e6d2cf00327de85b7427d7aa152a)
- fix: default CDN options [`ee6afd8`](https://github.com/Cecilapp/Cecil/commit/ee6afd8836ea31d0ca588beb0d9e48013a56ffa6)
- Update 4-Configuration.md [`f1f4d4d`](https://github.com/Cecilapp/Cecil/commit/f1f4d4d249df4dcba005e311f8546e47d299b506)

#### [7.33.4](https://github.com/Cecilapp/Cecil/compare/7.33.3...7.33.4)

> 23 March 2023

- fix: enhances CDN [`#1650`](https://github.com/Cecilapp/Cecil/pull/1650)
- docs: minor fix [`33f4d5b`](https://github.com/Cecilapp/Cecil/commit/33f4d5b910eac8cd28b0dfbdbb339b5cc31913c2)

#### [7.33.3](https://github.com/Cecilapp/Cecil/compare/7.33.2...7.33.3)

> 22 March 2023

- fix: enhance CDN [`#1649`](https://github.com/Cecilapp/Cecil/pull/1649)
- docs: update CDN [`592a710`](https://github.com/Cecilapp/Cecil/commit/592a710e5d5712d2e69a3128b08efaf190af79b6)
- docs: update CDN configuration [`ff85700`](https://github.com/Cecilapp/Cecil/commit/ff85700912ef645070c2116d410cff1c3d813214)
- Update 4-Configuration.md [`74bdf66`](https://github.com/Cecilapp/Cecil/commit/74bdf66c86088adf9245c9f5c84a28c16ed535f9)
- Update 4-Configuration.md [`76f3496`](https://github.com/Cecilapp/Cecil/commit/76f3496a8964203d27e4a7ea24c4179031d78c6d)

#### [7.33.2](https://github.com/Cecilapp/Cecil/compare/7.33.1...7.33.2)

> 21 March 2023

- refactor: get CDN context for image assets [`a6a0b06`](https://github.com/Cecilapp/Cecil/commit/a6a0b06f38326fe8e35eb24359f22055e6cbe64b)
- chore: better comments [`218fe5f`](https://github.com/Cecilapp/Cecil/commit/218fe5f8b84e2dbe000ba43ba554ec6955bda8b9)

#### [7.33.1](https://github.com/Cecilapp/Cecil/compare/7.33.0...7.33.1)

> 21 March 2023

- fix: cdn asset url [`80a0ecd`](https://github.com/Cecilapp/Cecil/commit/80a0ecd2b89198d5a3c421babbed2c947de7a934)
- refactor: minor [`aff34c2`](https://github.com/Cecilapp/Cecil/commit/aff34c2e558332424fcb812953f06895a98f4c6e)

#### [7.33.0](https://github.com/Cecilapp/Cecil/compare/7.32.5...7.33.0)

> 20 March 2023

- feat: add images CDN support [`#1648`](https://github.com/Cecilapp/Cecil/pull/1648)
- chore(deps-dev): bump phpstan/phpstan from 1.10.6 to 1.10.7 [`#1647`](https://github.com/Cecilapp/Cecil/pull/1647)
- refactor: assets [`509d60b`](https://github.com/Cecilapp/Cecil/commit/509d60b4c6a144a1473789281232e07dea45530d)
- refactor: Asset WebP [`df4a530`](https://github.com/Cecilapp/Cecil/commit/df4a5306b5df3e9782060654fa833ca49cc73aa9)
- docs: update commands list [`0d160aa`](https://github.com/Cecilapp/Cecil/commit/0d160aaa12406e08b748a85eeb5adf8253ce95db)
- docs: minor fix [`b37b359`](https://github.com/Cecilapp/Cecil/commit/b37b3598c551f86604bf0bf9280009583adb5e08)
- docs: minor fix [`d94b82b`](https://github.com/Cecilapp/Cecil/commit/d94b82b8474d9631008e78d765b47ce6d666e140)
- refactor: minor fix [`6743f23`](https://github.com/Cecilapp/Cecil/commit/6743f2340271004b38e133ca506b055a2e54fa70)
- Update 2-Content.md [`8640f3b`](https://github.com/Cecilapp/Cecil/commit/8640f3bd06700b52592f1bd19571252e7a7a12c6)
- refactor: minor fix [`5eff125`](https://github.com/Cecilapp/Cecil/commit/5eff125ee3e7d49eb97a39d91c7fa41ed26d1e64)

#### [7.32.5](https://github.com/Cecilapp/Cecil/compare/7.32.4...7.32.5)

> 15 March 2023

- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.15.0 to 3.15.1 [`#1646`](https://github.com/Cecilapp/Cecil/pull/1646)
- chore(deps-dev): bump friendsofphp/php-cs-fixer from 3.14.5 to 3.15.0 [`#1645`](https://github.com/Cecilapp/Cecil/pull/1645)
- refactor: cleaning default config [`e25484e`](https://github.com/Cecilapp/Cecil/commit/e25484ed1cb816cf98f8eff31c130920cc041908)
- docs: minor fix [`969deed`](https://github.com/Cecilapp/Cecil/commit/969deed6ee1557a1803291bf07932e77142589a9)
- chore: lint Markdown docs? [`61c9465`](https://github.com/Cecilapp/Cecil/commit/61c946567f0584ff273fa2ee621b23500835d4b5)
- docs: enhancements [`2d9c14a`](https://github.com/Cecilapp/Cecil/commit/2d9c14a860ebc3fe0747638926f4b5379b347643)
- chore: markdown lint config [`44f52f2`](https://github.com/Cecilapp/Cecil/commit/44f52f23140c218f12d5adc5c9d1cf325cba56ea)
- fix: link to Markdown file with anchor [`930863c`](https://github.com/Cecilapp/Cecil/commit/930863c7022ba42e587fa72cbc49f11eb3865439)
- Update 3-Templates.md [`b3726cd`](https://github.com/Cecilapp/Cecil/commit/b3726cd6446cf0639ee12a0185a1f6623c978737)
- Update docs.yml [`3d8ed34`](https://github.com/Cecilapp/Cecil/commit/3d8ed34720dd572e0e2a8293ac1f3a6f760f6fd4)
- fix: markdownlint config [`b09519f`](https://github.com/Cecilapp/Cecil/commit/b09519fb49f2b39e677bc36632d70916f1273eb6)
- Update 4-Configuration.md [`0b73bbc`](https://github.com/Cecilapp/Cecil/commit/0b73bbcdb215e031792ab7536a0d8bc72c096ed7)
- Update 2-Content.md [`34b547d`](https://github.com/Cecilapp/Cecil/commit/34b547dec4aea7b318cc6dc442ff2bf2f7c257ab)
- Update cecil-build.sh [`ddf9123`](https://github.com/Cecilapp/Cecil/commit/ddf912398c148efa439db7efa42de4e44cbcff10)
- chore: cleaning code [`3aec30c`](https://github.com/Cecilapp/Cecil/commit/3aec30c1fa9a40118c2c56e353d512eda351ff49)

#### [7.32.4](https://github.com/Cecilapp/Cecil/compare/7.32.3...7.32.4)

> 12 March 2023

- chore: update deps [`0b1bef4`](https://github.com/Cecilapp/Cecil/commit/0b1bef404ef98c9f93bf5a624140826884d13d1d)
- chore: update workflows deps [`d3b2b77`](https://github.com/Cecilapp/Cecil/commit/d3b2b777894e257d74d289b432e6f57e0b6b723e)
- fix: duplicated responsive image [`e13cae8`](https://github.com/Cecilapp/Cecil/commit/e13cae879ed3f7bb6832f04eea69db87b8044da6)
- chore: clean test commands [`ce00a29`](https://github.com/Cecilapp/Cecil/commit/ce00a296c6695378911e39dc4c825f5dfe4a49b4)

#### [7.32.3](https://github.com/Cecilapp/Cecil/compare/7.32.2...7.32.3)

> 12 March 2023

- fix: normalize the image decoding option [`dbd2a44`](https://github.com/Cecilapp/Cecil/commit/dbd2a444511b6488d0c2dc361530825cbc079841)
- chore: update deps [`f20d96d`](https://github.com/Cecilapp/Cecil/commit/f20d96de86d2b236372cce1fa47c5ac0f13e1d35)
- docs: minor fix [`a05fc19`](https://github.com/Cecilapp/Cecil/commit/a05fc19666fd0d56e00d709de7618a5d1301e60e)

#### [7.32.2](https://github.com/Cecilapp/Cecil/compare/7.32.1...7.32.2)

> 12 March 2023

- chore(deps): bump spatie/image-optimizer from 1.6.3 to 1.6.4 [`#1644`](https://github.com/Cecilapp/Cecil/pull/1644)
- chore(deps-dev): bump phpstan/phpstan from 1.10.5 to 1.10.6 [`#1643`](https://github.com/Cecilapp/Cecil/pull/1643)
- docs: enhances docs about images [`a0d0e52`](https://github.com/Cecilapp/Cecil/commit/a0d0e520e61d9fd58aba30395fdecd9b4debc97b)
- refactor: better responsive widths [`6c8a69b`](https://github.com/Cecilapp/Cecil/commit/6c8a69b13831695afb04a4540d20f0db8eb72db2)
- chore: code cleaning [`8b5b285`](https://github.com/Cecilapp/Cecil/commit/8b5b2850404b0e0ee32c057e0a2e173f09f0ea34)
- fix: do not duplicate responsive image [`87c007e`](https://github.com/Cecilapp/Cecil/commit/87c007e4d9a88c6891c5f0143c390f6075a84a02)
- chore: code cleaning [`b34dd82`](https://github.com/Cecilapp/Cecil/commit/b34dd82e0ac2c3ccc367411f7a4fac26ee7aa96c)
- refactor(server): auto refresh 404 [`2d5e8cc`](https://github.com/Cecilapp/Cecil/commit/2d5e8cca0defc036f6040815336900172c911514)
- docs: minor fix [`be4620c`](https://github.com/Cecilapp/Cecil/commit/be4620c1f031ab8f50a28bf5984ac61a59529a03)

#### [7.32.1](https://github.com/Cecilapp/Cecil/compare/7.32.0...7.32.1)

> 9 March 2023

- chore: update deps [`c71a55a`](https://github.com/Cecilapp/Cecil/commit/c71a55a42c1a4c7538682c56408a5b0ad3ffbb04)
- fix: new:site command texts [`b6f11c4`](https://github.com/Cecilapp/Cecil/commit/b6f11c4d867b8aca13175394906c68433ec315d4)

#### [7.32.0](https://github.com/Cecilapp/Cecil/compare/7.31.1...7.32.0)

> 8 March 2023

- feat: Markdown image decoding async by default [`#1642`](https://github.com/Cecilapp/Cecil/pull/1642)
- test: code coverage [`7ad46ff`](https://github.com/Cecilapp/Cecil/commit/7ad46ff0add2424a1525fde2c67098159ad02023)
- docs: update metatags configuration [`9125d2b`](https://github.com/Cecilapp/Cecil/commit/9125d2b0878687cc13283ec2ca775a682776f54a)
- chore: update deps [`5c71449`](https://github.com/Cecilapp/Cecil/commit/5c71449550be360ef54fabcdc0861ebb10f558e8)
- chore: update deps [`ccfe702`](https://github.com/Cecilapp/Cecil/commit/ccfe702d92360d289207aab9e84fc4bdd3da7702)
- fix: config error messages [`ca14c1a`](https://github.com/Cecilapp/Cecil/commit/ca14c1af9e1948a0707c03332f66a3d57e0bc83f)
- fix: log if EXIF extension is loaded [`ab3ac22`](https://github.com/Cecilapp/Cecil/commit/ab3ac22efeda13775662cc44f38eff4db9e49d67)
- fix: default class to Markdown image [`0422d50`](https://github.com/Cecilapp/Cecil/commit/0422d507b543cb9acfb7c6f3569b0104409f0ff6)
- docs: minor fix [`fb6af31`](https://github.com/Cecilapp/Cecil/commit/fb6af3170cb07d22eebe169e2cc3790c404462c7)

#### [7.31.1](https://github.com/Cecilapp/Cecil/compare/7.31.0...7.31.1)

> 7 March 2023

- refactor: exif_read_data error handler [`d91d639`](https://github.com/Cecilapp/Cecil/commit/d91d63924e61e917f6f0ba56e3ebb0f1069d62fd)

#### [7.31.0](https://github.com/Cecilapp/Cecil/compare/7.30.5...7.31.0)

> 7 March 2023

- feat: EXIF data for static load and asset [`51a7530`](https://github.com/Cecilapp/Cecil/commit/51a75300034964e61795eb2094d60da7bf064085)
- docs: update templates about EXIF data [`bb32caa`](https://github.com/Cecilapp/Cecil/commit/bb32caa3048284d306b7350559b0631418d7db0c)
- feat: audio data for static load [`9bf67b2`](https://github.com/Cecilapp/Cecil/commit/9bf67b28279c75bff724bd3b15033543d2a1f01e)
- docs: update templates about audio data [`d5b4b43`](https://github.com/Cecilapp/Cecil/commit/d5b4b43539d1bea0c2d036234f42f634d383cee8)

#### [7.30.5](https://github.com/Cecilapp/Cecil/compare/7.30.4...7.30.5)

> 7 March 2023

- fix: cache tag for image quality [`#1640`](https://github.com/Cecilapp/Cecil/pull/1640)
- chore: update deps [`78d0155`](https://github.com/Cecilapp/Cecil/commit/78d01551092b78b3f2f9c0a654912a8e68fc29ab)
- feat: split line template filter [`ad5c6a4`](https://github.com/Cecilapp/Cecil/commit/ad5c6a48dc66d546b5637a0f42507a76488aeff2)
- fix: default layout page CSS [`a289f82`](https://github.com/Cecilapp/Cecil/commit/a289f82c7573d8922eb8f10d25528f2968786778)
- chore: clean code [`ab8cf48`](https://github.com/Cecilapp/Cecil/commit/ab8cf4890f41e64523c2c62c9a98fbe0eec5fecb)
- refactor: better renderer [`f17a962`](https://github.com/Cecilapp/Cecil/commit/f17a962f6ded0859a7cdbe7701c7aabcac03b3d3)
- fix: url(page) default format [`470b9fc`](https://github.com/Cecilapp/Cecil/commit/470b9fcc1cb870f89879dac01d99b0efa1451e65)

#### [7.30.4](https://github.com/Cecilapp/Cecil/compare/7.30.3...7.30.4)

> 4 March 2023

- fix: case of an asset path is not a string [`#1639`](https://github.com/Cecilapp/Cecil/pull/1639)
- chore: code cleaning [`1f609aa`](https://github.com/Cecilapp/Cecil/commit/1f609aaefa527f6dcee4058d08d8f148a3837e84)
- fix: JSON-LD if not site image [`f594ebc`](https://github.com/Cecilapp/Cecil/commit/f594ebc1bbdb720d908721e493229f1fb577053a)

#### [7.30.3](https://github.com/Cecilapp/Cecil/compare/7.30.2...7.30.3)

> 2 March 2023

- fix: regressions from a previous release [`#1638`](https://github.com/Cecilapp/Cecil/pull/1638)

#### [7.30.2](https://github.com/Cecilapp/Cecil/compare/7.30.1...7.30.2)

> 2 March 2023

- fix: canonical URL [`#1637`](https://github.com/Cecilapp/Cecil/pull/1637)

#### [7.30.1](https://github.com/Cecilapp/Cecil/compare/7.30.0...7.30.1)

> 1 March 2023

- fix: support custom canonical URL with url() [`#1636`](https://github.com/Cecilapp/Cecil/pull/1636)
- refactor: code analyse [`#1621`](https://github.com/Cecilapp/Cecil/pull/1621)
- chore: update deps [`60c6e9e`](https://github.com/Cecilapp/Cecil/commit/60c6e9ecafe603571371a3b73d14d7252055e27b)
- refactor: CS PSR12 [`764fcbc`](https://github.com/Cecilapp/Cecil/commit/764fcbc116d15e920975f22811638dcbab53414c)
- refactor: clean code [`38996ea`](https://github.com/Cecilapp/Cecil/commit/38996eacd3391d03a66007b9200b28b883927574)
- Update .scrutinizer.yml [`7182e06`](https://github.com/Cecilapp/Cecil/commit/7182e06523d137f7a216361b4f87c6a8ae8c80df)
- Create dependabot-auto-merge.yml [`a86778c`](https://github.com/Cecilapp/Cecil/commit/a86778c536e1a3a1a7dfa512eb68e95b0c8ab96d)
- Update dependabot.yml [`fc96878`](https://github.com/Cecilapp/Cecil/commit/fc968786fd16546b62daaf985ee02145077af9ff)
- chore: update deps [`b36a500`](https://github.com/Cecilapp/Cecil/commit/b36a500a75fe75cdad253a930a487aadab6859e0)
- Update dependabot-auto-merge.yml [`5dcb0de`](https://github.com/Cecilapp/Cecil/commit/5dcb0de222014b66a0c71cb4b2a3a3c52024adfb)
- Update dependabot.yml [`8587342`](https://github.com/Cecilapp/Cecil/commit/85873424064220da0c6b1cfaf294c1766be677a8)
- Update .scrutinizer.yml [`c1874d1`](https://github.com/Cecilapp/Cecil/commit/c1874d17c9ec3f7443afb368093af646a9cd35ba)
- Update dependabot-auto-merge.yml [`60d6cbf`](https://github.com/Cecilapp/Cecil/commit/60d6cbfff68f422473963c5febf087b7dbdeb31d)
- Update .scrutinizer.yml [`ea8cb8d`](https://github.com/Cecilapp/Cecil/commit/ea8cb8d713cdc88e46473ab58258a34969166fd4)
- Update .scrutinizer.yml [`a30b851`](https://github.com/Cecilapp/Cecil/commit/a30b85107cf1107bf9b3370a595aa1f903e2cd2c)
- Update dependabot.yml [`ffed79a`](https://github.com/Cecilapp/Cecil/commit/ffed79a62d9588aba4e66ad5c0238580bd880015)
- Update dependabot-auto-merge.yml [`f7e06f5`](https://github.com/Cecilapp/Cecil/commit/f7e06f5d995bc8f125b873f44e97dfa08c086ab0)
- Update dependabot.yml [`7248363`](https://github.com/Cecilapp/Cecil/commit/72483637feea5991996ddcc6f31040f843f8092c)
- Update dependabot-auto-merge.yml [`2d636c0`](https://github.com/Cecilapp/Cecil/commit/2d636c02f8b055a9b12471bae9354c874d1de2d7)
- Update dependabot.yml [`11a4e82`](https://github.com/Cecilapp/Cecil/commit/11a4e82e8ede16c37bb335d0ae93b238c5398779)
- docs: update 'toc' filter example [`e6eaaef`](https://github.com/Cecilapp/Cecil/commit/e6eaaef888cac866934ff0ce9bc9974f16125eaa)
- Update dependabot-auto-merge.yml [`9e3fe1f`](https://github.com/Cecilapp/Cecil/commit/9e3fe1f4ecc3dc407b90f4251cfaaf7635b8222c)
- Rename .github/workflows/workflows/dependabot-auto-merge.yml to .github/workflows/dependabot-auto-merge.yml [`205ad83`](https://github.com/Cecilapp/Cecil/commit/205ad83caca3554215776a821708c85a81c52fa0)

#### [7.30.0](https://github.com/Cecilapp/Cecil/compare/7.29.4...7.30.0)

> 23 February 2023

- feat: add base page URL to TOC anchor [`#1619`](https://github.com/Cecilapp/Cecil/pull/1619)
- chore: update deps [`9c9d511`](https://github.com/Cecilapp/Cecil/commit/9c9d511209212cf8b4c647efdf3cd7a31236d52e)

#### [7.29.4](https://github.com/Cecilapp/Cecil/compare/7.29.3...7.29.4)

> 20 February 2023

- fix: sort by date [`#1615`](https://github.com/Cecilapp/Cecil/pull/1615)
- refactor: code fix [`#1614`](https://github.com/Cecilapp/Cecil/pull/1614)
- docs: update deploy [`b8131c2`](https://github.com/Cecilapp/Cecil/commit/b8131c26d9f80897c50c8a10acbbbc769cd75298)
- chore: update deps [`d270814`](https://github.com/Cecilapp/Cecil/commit/d2708142015603e6eeb7aabc587f121847cdeccc)
- docs: remove Forestry references [`8baaede`](https://github.com/Cecilapp/Cecil/commit/8baaedebca84aec70bd86a96175bea6526dac02a)
- docs: update deploy [`53d7a16`](https://github.com/Cecilapp/Cecil/commit/53d7a1676b88c174e8098d3ffdc25b99b15006fa)

#### [7.29.3](https://github.com/Cecilapp/Cecil/compare/7.29.2...7.29.3)

> 9 February 2023

- chore: update deps [`6eb4e57`](https://github.com/Cecilapp/Cecil/commit/6eb4e576046e77b796c8b813486db082dd57845e)
- fix: default page layout [`8b74811`](https://github.com/Cecilapp/Cecil/commit/8b7481117c1d8bb7b39ee17998aa4ac1e09a65d8)

#### [7.29.2](https://github.com/Cecilapp/Cecil/compare/7.29.1...7.29.2)

> 6 February 2023

- fix: Markdown image title [`#1609`](https://github.com/Cecilapp/Cecil/pull/1609)
- chore: update deps [`e33783a`](https://github.com/Cecilapp/Cecil/commit/e33783a95dc85bc98eb6f31ada62e4578e77d735)
- chore: update deps [`23de8d9`](https://github.com/Cecilapp/Cecil/commit/23de8d961d77621e61899c12cc1558dee644900c)

#### [7.29.1](https://github.com/Cecilapp/Cecil/compare/7.29.0...7.29.1)

> 2 February 2023

- fix: path of only one page load [`#1606`](https://github.com/Cecilapp/Cecil/pull/1606)
- chore: update deps [`01bb490`](https://github.com/Cecilapp/Cecil/commit/01bb490ce3455a7e44d952cb052802e0efc64b52)
- docs: update templates docs [`70c9b7d`](https://github.com/Cecilapp/Cecil/commit/70c9b7d1b5824f915b6a075522c2b82d287f28e7)
- docs: enhance templates docs [`75ab333`](https://github.com/Cecilapp/Cecil/commit/75ab333cefb0f7e48606881641137f6e5bce9adc)
- docs: update templates docs [`0c175c8`](https://github.com/Cecilapp/Cecil/commit/0c175c81f7718a29acc702551f676768a89d2f78)
- chore: update deps [`76a6501`](https://github.com/Cecilapp/Cecil/commit/76a65015815651da88bbb6b2cefc34d4440627b0)
- docs: update templates docs [`317fa40`](https://github.com/Cecilapp/Cecil/commit/317fa40b6c139a4565a0a1585194231d44807761)
- docs: update templates docs [`f1c7dff`](https://github.com/Cecilapp/Cecil/commit/f1c7dff279cfa9ac1da58150527bc6d33ad114c6)
- docs: update templates docs [`eb1acf1`](https://github.com/Cecilapp/Cecil/commit/eb1acf14a7f56a46f114d6c87fa5c95787315246)
- chore: update deps [`a959292`](https://github.com/Cecilapp/Cecil/commit/a95929243c00171066d2da188c015e4c88096650)
- chore: update deps [`7f91f8f`](https://github.com/Cecilapp/Cecil/commit/7f91f8f945dcfb0320b6a4e54fe8c5fe8bfa90fd)
- feat(server): YAML file support [`3e12d31`](https://github.com/Cecilapp/Cecil/commit/3e12d317f23806152ab62af5d741baa8245afe7d)
- docs: update templates docs [`33da832`](https://github.com/Cecilapp/Cecil/commit/33da8327aa71d714f567381cfbbd59c4bd71d9de)
- docs: update templates docs [`fb57d14`](https://github.com/Cecilapp/Cecil/commit/fb57d14b820fc047ab93858da905a8c5d6b185f1)
- docs: update templates docs [`a492420`](https://github.com/Cecilapp/Cecil/commit/a492420b456dc7581f6f92eb2caf8d5e252dc1d6)

#### [7.29.0](https://github.com/Cecilapp/Cecil/compare/7.28.4...7.29.0)

> 4 January 2023

- feat: JSON Feed output format support [`#1595`](https://github.com/Cecilapp/Cecil/pull/1595)

#### [7.28.4](https://github.com/Cecilapp/Cecil/compare/7.28.3...7.28.4)

> 4 January 2023

- chore: update deps [`27eb2cb`](https://github.com/Cecilapp/Cecil/commit/27eb2cb128c583be31f2ac77ac53dc4d04ba7fed)
- chore: update deps [`8730d97`](https://github.com/Cecilapp/Cecil/commit/8730d978caae9c95acbe48c5c94daa930e8b4f32)
- fix(server): path with dot but without extension [`6c644a3`](https://github.com/Cecilapp/Cecil/commit/6c644a3dbe211139c8402e2711246444e3d2b05e)

#### [7.28.3](https://github.com/Cecilapp/Cecil/compare/7.28.2...7.28.3)

> 19 December 2022

- fix(server): tear down method must be public [`#1588`](https://github.com/Cecilapp/Cecil/pull/1588)
- chore: update deps [`6abfeb7`](https://github.com/Cecilapp/Cecil/commit/6abfeb7a99e73896b1c2fcce17ae01e2c192022f)
- chore: update deps [`43760de`](https://github.com/Cecilapp/Cecil/commit/43760de3029c2f3c6977a69aad51a5136148a33b)
- refactor: minor changes [`b57a9dc`](https://github.com/Cecilapp/Cecil/commit/b57a9dc765254f7015debfac8c887859bb158ef2)

#### [7.28.2](https://github.com/Cecilapp/Cecil/compare/7.28.1...7.28.2)

> 13 December 2022

- Fixes #1583 - Enforcing runtime checks for required php extensions [`#1585`](https://github.com/Cecilapp/Cecil/pull/1585)
- refactor: enhances code [`#1577`](https://github.com/Cecilapp/Cecil/pull/1577)
- fix: pages filter and map in render step [`#1576`](https://github.com/Cecilapp/Cecil/pull/1576)
- Fixes #1583 - Enforcing runtime checks for required php extensions (#1585) [`#1583`](https://github.com/Cecilapp/Cecil/issues/1583)
- refactor: add symfony/polyfill-intl-icu [`dcb38d2`](https://github.com/Cecilapp/Cecil/commit/dcb38d23f88b706544dd9a3353d4fc0924323164)
- chore: update deps [`20ecec3`](https://github.com/Cecilapp/Cecil/commit/20ecec35e1291df242bd3b5c39b49ee0e782c635)

#### [7.28.1](https://github.com/Cecilapp/Cecil/compare/7.28.0...7.28.1)

> 25 November 2022

- fix: VERSION [`a54b28a`](https://github.com/Cecilapp/Cecil/commit/a54b28a359de1f43cbd49581733ea68fa9a4e22c)

#### [7.28.0](https://github.com/Cecilapp/Cecil/compare/7.27.7...7.28.0)

> 25 November 2022

- feat: add feeds to pages in a section [`#1575`](https://github.com/Cecilapp/Cecil/pull/1575)
- refactor: feeds XSL [`0f36fbf`](https://github.com/Cecilapp/Cecil/commit/0f36fbfc72b0673b046cb6f5231beebb81b1ff94)
- fix: FR translation [`7dbfbdc`](https://github.com/Cecilapp/Cecil/commit/7dbfbdc7eb8d1e0a8421d33e41c4c3e9a7a7a07f)
- docs: minor updates [`d0171e4`](https://github.com/Cecilapp/Cecil/commit/d0171e418506e51bb2901c9911743d4c0bef95ac)

#### [7.27.7](https://github.com/Cecilapp/Cecil/compare/7.27.6...7.27.7)

> 23 November 2022

- chore(deploy): homebrew tap [`d806ec0`](https://github.com/Cecilapp/Cecil/commit/d806ec0009251d012293f8b59529420e313452a3)
- Create tap-release.yaml [`56f1fe4`](https://github.com/Cecilapp/Cecil/commit/56f1fe40bd8f473312e50619f2f6b3203ab131d3)
- Update release.yml [`f3c9960`](https://github.com/Cecilapp/Cecil/commit/f3c9960632411298694546ea46198e55ce2aca9a)
- chore: rename workflows [`4a1843d`](https://github.com/Cecilapp/Cecil/commit/4a1843d11b09c4c8df077fbf5188a0e1988903b8)
- Update release.yml [`cd1f56f`](https://github.com/Cecilapp/Cecil/commit/cd1f56f28c55096a22d2fbeb018ab533d9e80137)
- Update release.yml [`6ca954c`](https://github.com/Cecilapp/Cecil/commit/6ca954cdb20a0ae684ddd97a83fffc247d54ad94)

#### [7.27.6](https://github.com/Cecilapp/Cecil/compare/7.27.5...7.27.6)

> 15 November 2022

- fix: remote files handling [`#1572`](https://github.com/Cecilapp/Cecil/pull/1572)

#### [7.27.5](https://github.com/Cecilapp/Cecil/compare/7.27.4...7.27.5)

> 13 November 2022

- refactor(server): enhances router code [`8aea505`](https://github.com/Cecilapp/Cecil/commit/8aea5058fb0276b68e32f94eba194b0cb53f1a7c)
- refactor(server): better default 404 page [`efc5190`](https://github.com/Cecilapp/Cecil/commit/efc5190d7f8c3d02ddd548091d5dfb8aa43fec7c)
- docs: update details about dynamic content [`378c398`](https://github.com/Cecilapp/Cecil/commit/378c398f56c4d666cadd2e172d3aa942903f7c4e)
- fix: extends macros for shortcodes [`db9f6fb`](https://github.com/Cecilapp/Cecil/commit/db9f6fb37b7a6fdb3f6c96a49ca39c4f06530016)
- docs: fix shortcode example [`045b8d3`](https://github.com/Cecilapp/Cecil/commit/045b8d3826afdb01b6a0754cb560130a80a137db)
- fix(server): apply content handling to video files [`3c6adf4`](https://github.com/Cecilapp/Cecil/commit/3c6adf40799b8a26698cc283d920466232af7d8a)

#### [7.27.4](https://github.com/Cecilapp/Cecil/compare/7.27.3...7.27.4)

> 12 November 2022

- fix: server baseurl replacement [`099c9b6`](https://github.com/Cecilapp/Cecil/commit/099c9b66eb460bec76df8147be4140b78be7188f)

#### [7.27.3](https://github.com/Cecilapp/Cecil/compare/7.27.2...7.27.3)

> 12 November 2022

- refactor: enhance server router [`#1570`](https://github.com/Cecilapp/Cecil/pull/1570)
- chore: update deps [`924613d`](https://github.com/Cecilapp/Cecil/commit/924613d9ce2de4f015b869ed41774adbc6df41ee)

#### [7.27.2](https://github.com/Cecilapp/Cecil/compare/7.27.1...7.27.2)

> 6 November 2022

- fix: homepage generator if no other pages [`#1564`](https://github.com/Cecilapp/Cecil/pull/1564)

#### [7.27.1](https://github.com/Cecilapp/Cecil/compare/7.27.0...7.27.1)

> 6 November 2022

- fix: clear-cache command [`#1563`](https://github.com/Cecilapp/Cecil/pull/1563)
- chore: update deps [`253ed6a`](https://github.com/Cecilapp/Cecil/commit/253ed6a4220ab627506c10ebe8b5df6007a7ec93)
- refactor: clean code [`5789caa`](https://github.com/Cecilapp/Cecil/commit/5789caa2ce327791264020e9bdcd7725be0946f2)
- refactor: clean code [`09a9028`](https://github.com/Cecilapp/Cecil/commit/09a9028109d1660b7553c2e58963b1547a5390e6)

#### [7.27.0](https://github.com/Cecilapp/Cecil/compare/7.26.3...7.27.0)

> 5 November 2022

- feat: remove cache files by regular expression [`#1562`](https://github.com/Cecilapp/Cecil/pull/1562)
- fix: pattern used in cache prune method [`#1561`](https://github.com/Cecilapp/Cecil/pull/1561)

#### [7.26.3](https://github.com/Cecilapp/Cecil/compare/7.26.2...7.26.3)

> 1 November 2022

- fix: should not convert a line link in block [`#1558`](https://github.com/Cecilapp/Cecil/pull/1558)

#### [7.26.2](https://github.com/Cecilapp/Cecil/compare/7.26.1...7.26.2)

> 1 November 2022

- fix: favicon sizes attribute [`1e78e80`](https://github.com/Cecilapp/Cecil/commit/1e78e80ab0cfa97feeb8cc579ab5c9ebb03f3e5d)

#### [7.26.1](https://github.com/Cecilapp/Cecil/compare/7.26.0...7.26.1)

> 1 November 2022

- fix: minor fix on convertor [`2300468`](https://github.com/Cecilapp/Cecil/commit/230046862cd61bae15f5f2e95970f5cc85ce7b08)
- docs: update content [`85db9c5`](https://github.com/Cecilapp/Cecil/commit/85db9c5de798bc147ee4a326570d4a8d1f9218f3)
- refactor: code comments [`ea95927`](https://github.com/Cecilapp/Cecil/commit/ea95927e555767dc1afdbea13718af9e6eecd98a)

#### [7.26.0](https://github.com/Cecilapp/Cecil/compare/7.25.0...7.26.0)

> 31 October 2022

- feat: figure/caption to image and link with title [`#1556`](https://github.com/Cecilapp/Cecil/pull/1556)
- fix: support webm video format [`e0e0762`](https://github.com/Cecilapp/Cecil/commit/e0e0762258041e7721f5f2a0e87cadc6bdf68076)
- fix: minor fix [`77b7cb7`](https://github.com/Cecilapp/Cecil/commit/77b7cb79a60a8678e6334100e125bcec9af7bf38)

#### [7.25.0](https://github.com/Cecilapp/Cecil/compare/7.24.1...7.25.0)

> 31 October 2022

- feat: custom responsive `sizes` [`#1555`](https://github.com/Cecilapp/Cecil/pull/1555)

#### [7.24.1](https://github.com/Cecilapp/Cecil/compare/7.24.0...7.24.1)

> 30 October 2022

- fix: normalize page path to build [`#1554`](https://github.com/Cecilapp/Cecil/pull/1554)

#### [7.24.0](https://github.com/Cecilapp/Cecil/compare/7.23.2...7.24.0)

> 30 October 2022

- feat: turn a link into a video or audio element [`#1553`](https://github.com/Cecilapp/Cecil/pull/1553)
- chore: update deps [`ab08723`](https://github.com/Cecilapp/Cecil/commit/ab08723ac8411da9153e4b51fa82ac9a50f3c040)

#### [7.23.2](https://github.com/Cecilapp/Cecil/compare/7.23.1...7.23.2)

> 29 October 2022

- fix: bug introduce in the previous version [`#1551`](https://github.com/Cecilapp/Cecil/pull/1551)

#### [7.23.1](https://github.com/Cecilapp/Cecil/compare/7.23.0...7.23.1)

> 29 October 2022

- fix: convert page even a language code is wrong [`#1549`](https://github.com/Cecilapp/Cecil/pull/1549)

#### [7.23.0](https://github.com/Cecilapp/Cecil/compare/7.22.4...7.23.0)

> 29 October 2022

- feat: option to add default class to body images [`#1548`](https://github.com/Cecilapp/Cecil/pull/1548)

#### [7.22.4](https://github.com/Cecilapp/Cecil/compare/7.22.3...7.22.4)

> 27 October 2022

- fix: Twitter account [`#1545`](https://github.com/Cecilapp/Cecil/pull/1545)

#### [7.22.3](https://github.com/Cecilapp/Cecil/compare/7.22.2...7.22.3)

> 27 October 2022

- fix: embedded links disable option [`#1544`](https://github.com/Cecilapp/Cecil/pull/1544)
- docs: update content [`79314a0`](https://github.com/Cecilapp/Cecil/commit/79314a07f93c47a5c0bd5f4dd556fc018c5846c1)

#### [7.22.2](https://github.com/Cecilapp/Cecil/compare/7.22.1...7.22.2)

> 26 October 2022

- fix: disable embed link on demand [`#1543`](https://github.com/Cecilapp/Cecil/pull/1543)

#### [7.22.1](https://github.com/Cecilapp/Cecil/compare/7.22.0...7.22.1)

> 25 October 2022

- fix: apply custom path before the convert step [`#1542`](https://github.com/Cecilapp/Cecil/pull/1542)

#### [7.22.0](https://github.com/Cecilapp/Cecil/compare/7.21.0...7.22.0)

> 25 October 2022

- feat: embed GitHub Gist link [`#1540`](https://github.com/Cecilapp/Cecil/pull/1540)
- Apply fixes from StyleCI [`#1538`](https://github.com/Cecilapp/Cecil/pull/1538)
- refactor: clean code [`f1c4951`](https://github.com/Cecilapp/Cecil/commit/f1c4951469c5993cee4935d701bbbb0b8fc41890)

#### [7.21.0](https://github.com/Cecilapp/Cecil/compare/7.20.0...7.21.0)

> 25 October 2022

- feat: local fallback for remote images [`#1537`](https://github.com/Cecilapp/Cecil/pull/1537)

#### [7.20.0](https://github.com/Cecilapp/Cecil/compare/7.19.1...7.20.0)

> 25 October 2022

- feat: variable to override generated canonical URL [`#1535`](https://github.com/Cecilapp/Cecil/pull/1535)
- chore: clean default layouts [`b94e27b`](https://github.com/Cecilapp/Cecil/commit/b94e27b2e92d507f9667e7e77f3f5ae323cee803)

#### [7.19.1](https://github.com/Cecilapp/Cecil/compare/7.19.0...7.19.1)

> 24 October 2022

- fix: cache key max length for NTFS [`f8131a5`](https://github.com/Cecilapp/Cecil/commit/f8131a5c88f6db661e3f90573b700373ca50e24d)

#### [7.19.0](https://github.com/Cecilapp/Cecil/compare/7.18.0...7.19.0)

> 24 October 2022

- feat: link to a page in a markdown link [`#1532`](https://github.com/Cecilapp/Cecil/pull/1532)

#### [7.18.0](https://github.com/Cecilapp/Cecil/compare/7.17.3...7.18.0)

> 23 October 2022

- feat: embed a YouTube video from a Markdown link [`#1529`](https://github.com/Cecilapp/Cecil/pull/1529)

#### [7.17.3](https://github.com/Cecilapp/Cecil/compare/7.17.2...7.17.3)

> 23 October 2022

- fix: image figure caption [`f664e4a`](https://github.com/Cecilapp/Cecil/commit/f664e4a660b45a36754450b53fe1e22db4f610f1)

#### [7.17.2](https://github.com/Cecilapp/Cecil/compare/7.17.1...7.17.2)

> 22 October 2022

- fix: do not double sub slug prefix [`5c9f514`](https://github.com/Cecilapp/Cecil/commit/5c9f514c1fe1c5eb1dc88cb9680540e935cfe91b)

#### [7.17.1](https://github.com/Cecilapp/Cecil/compare/7.17.0...7.17.1)

> 19 October 2022

- fix: generator meta if no spaces before &lt;/head&gt; [`53c6a96`](https://github.com/Cecilapp/Cecil/commit/53c6a96b2b6cc931f27664ee303dc1e40984a282)
- Update release.yml [`336e63e`](https://github.com/Cecilapp/Cecil/commit/336e63e312810497d41c7653c608572d5eb1839a)

#### [7.17.0](https://github.com/Cecilapp/Cecil/compare/7.16.1...7.17.0)

> 19 October 2022

- feat: normalize asset path in Markdown [`#1528`](https://github.com/Cecilapp/Cecil/pull/1528)

#### [7.16.1](https://github.com/Cecilapp/Cecil/compare/7.16.0...7.16.1)

> 17 October 2022

- fix: error if wrong relative to parent asset path [`#1525`](https://github.com/Cecilapp/Cecil/pull/1525)
- fix: path to assets cache directory [`#1524`](https://github.com/Cecilapp/Cecil/pull/1524)
- Update 2-Content.md [`6237b8e`](https://github.com/Cecilapp/Cecil/commit/6237b8e3bc7ff63bd00afe6ceef29b228a295394)

#### [7.16.0](https://github.com/Cecilapp/Cecil/compare/7.15.5...7.16.0)

> 16 October 2022

- feat: support of Markdown in `figcaption` (title) of an image [`#1522`](https://github.com/Cecilapp/Cecil/pull/1522)
- Apply fixes from StyleCI [`#1520`](https://github.com/Cecilapp/Cecil/pull/1520)
- refactor: clean code [`f208cff`](https://github.com/Cecilapp/Cecil/commit/f208cff7e5f8ef725bd735ac0cc999baf8dbfd9c)
- fix: do not override image `loading` attribute [`cb74c2f`](https://github.com/Cecilapp/Cecil/commit/cb74c2ffa947c34274f627de9afc455b51d36b67)

#### [7.15.5](https://github.com/Cecilapp/Cecil/compare/7.15.4...7.15.5)

> 16 October 2022

- fix: add version to asset cache key [`f9228e0`](https://github.com/Cecilapp/Cecil/commit/f9228e01b5b723f1967b039256d097d10190a1da)
- docs: add notice about cache [`e97764c`](https://github.com/Cecilapp/Cecil/commit/e97764c51dc8c988930c0c5a4899d75b56660f8c)
- refactor: clean code [`67920e7`](https://github.com/Cecilapp/Cecil/commit/67920e7ab26be262fb222a986b24cacd640e7877)
- docs: minor fix [`ea1a124`](https://github.com/Cecilapp/Cecil/commit/ea1a124123003d41fa09e284d0996c56a9e09e90)

#### [7.15.4](https://github.com/Cecilapp/Cecil/compare/7.15.3...7.15.4)

> 16 October 2022

- Apply fixes from StyleCI [`#1519`](https://github.com/Cecilapp/Cecil/pull/1519)
- fix: bundle files path [`4991d73`](https://github.com/Cecilapp/Cecil/commit/4991d7337d6505ebd85ee0f4683c26c81735db82)
- refactor: clean code [`0ecaf8b`](https://github.com/Cecilapp/Cecil/commit/0ecaf8b0a86dca66b304a966b999416d94d42f32)
- fix: add Cecil version to asset cache key [`207428c`](https://github.com/Cecilapp/Cecil/commit/207428c7dab8f13507f4fc54f0e6c16e033b7776)

#### [7.15.3](https://github.com/Cecilapp/Cecil/compare/7.15.2...7.15.3)

> 15 October 2022

- fix: `excerpt_html` filter options handling [`#1518`](https://github.com/Cecilapp/Cecil/pull/1518)
- Update release.yml [`33d5167`](https://github.com/Cecilapp/Cecil/commit/33d51678f77e827744ba61769f76098f87bd7e51)

#### [7.15.2](https://github.com/Cecilapp/Cecil/compare/7.15.1...7.15.2)

> 13 October 2022

- fix: regression introduce in previous release [`fb5cb6c`](https://github.com/Cecilapp/Cecil/commit/fb5cb6c44eb76f617a5eede9ae6909c2f5a0dcbd)

#### [7.15.1](https://github.com/Cecilapp/Cecil/compare/7.15.0...7.15.1)

> 13 October 2022

- chore: update deps [`1f34148`](https://github.com/Cecilapp/Cecil/commit/1f34148cd6d46c25bfcf431895ccb1499d73866a)
- docs: update content [`cbec697`](https://github.com/Cecilapp/Cecil/commit/cbec697fcf4f83254248814faac7d4855e46a529)
- chore: update actions [`f5b671d`](https://github.com/Cecilapp/Cecil/commit/f5b671d589606230327b5b830a4d71de203d9e0f)
- docs: minor fix [`574adcb`](https://github.com/Cecilapp/Cecil/commit/574adcb63827f5b381b85ae68028cda9aa9e747a)
- docs: update templates [`91392c9`](https://github.com/Cecilapp/Cecil/commit/91392c9179fb1f857f3889b70769e3fbe7e3970e)
- refactor: exception message if theme not installed [`a058961`](https://github.com/Cecilapp/Cecil/commit/a058961f967977e4a1c3933ce041dbd2e5000112)
- docs: fix templates [`b0e9e97`](https://github.com/Cecilapp/Cecil/commit/b0e9e97043e56845f9a2b9bddecbe1d32eae2c5c)

#### [7.15.0](https://github.com/Cecilapp/Cecil/compare/7.14.0...7.15.0)

> 12 October 2022

- feat: add local Twig extensions [`#1507`](https://github.com/Cecilapp/Cecil/pull/1507)

#### [7.14.0](https://github.com/Cecilapp/Cecil/compare/7.13.2...7.14.0)

> 11 October 2022

- feat: options for `sortby` front matter variable [`#1509`](https://github.com/Cecilapp/Cecil/pull/1509)
- docs: update sorts filter [`4cf903f`](https://github.com/Cecilapp/Cecil/commit/4cf903f4566fb723adfefdd79f1a01d52152babf)

#### [7.13.2](https://github.com/Cecilapp/Cecil/compare/7.13.1...7.13.2)

> 11 October 2022

- fix: reverse sort by date if the same date [`65eaee7`](https://github.com/Cecilapp/Cecil/commit/65eaee7938eaf618839712fe909468fbb8eb6de3)

#### [7.13.1](https://github.com/Cecilapp/Cecil/compare/7.13.0...7.13.1)

> 11 October 2022

- refactor: enhance images handling [`#1504`](https://github.com/Cecilapp/Cecil/pull/1504)
- docs: update templates [`36935a0`](https://github.com/Cecilapp/Cecil/commit/36935a05d23975403df270afb7ef51620b16a086)
- refactor: clean code [`1b3b719`](https://github.com/Cecilapp/Cecil/commit/1b3b7198b99c36d1dd0717b40ce3328b93f9943e)
- Update 3-Templates.md [`36d3305`](https://github.com/Cecilapp/Cecil/commit/36d33056fe268e581665ca685de70850252d696a)
- refactor: clean code [`87d2aa6`](https://github.com/Cecilapp/Cecil/commit/87d2aa6ff8d34990ec1d4bac9085fb3629455fe0)
- chore: update deps [`4463800`](https://github.com/Cecilapp/Cecil/commit/446380035c24314b5b77682087f826ed59cfc3fb)
- Update composer.lock [`0127dd8`](https://github.com/Cecilapp/Cecil/commit/0127dd8ca5082a1400fe3fa6c56e305da6862507)
- fix: sort by date with the same date [`9338d35`](https://github.com/Cecilapp/Cecil/commit/9338d35fa2d59a56149ca543c7f79187f734383c)
- docs: minor fix [`816c2be`](https://github.com/Cecilapp/Cecil/commit/816c2beb00314025533034e95302e796d782f6b4)

#### [7.13.0](https://github.com/Cecilapp/Cecil/compare/7.12.1...7.13.0)

> 5 October 2022

- feat: fetch the dominant color of an image [`#1502`](https://github.com/Cecilapp/Cecil/pull/1502)
- refactor: enhance code [`ffd6554`](https://github.com/Cecilapp/Cecil/commit/ffd6554e96f5d5065b2ed0b16a2c9c29a7fd8892)
- refactor: enhance code [`1fb10fd`](https://github.com/Cecilapp/Cecil/commit/1fb10fd966e4f9d064607020d20c9f7efe1bd5ac)
- docs: minor update of Configuration [`fece84b`](https://github.com/Cecilapp/Cecil/commit/fece84bf1290838206ef5703d9e857903d16c56e)
- fix: try to apply responsive on image asset only [`3f274f0`](https://github.com/Cecilapp/Cecil/commit/3f274f0ff851e1384ce348c3b166ccdec661f67e)

#### [7.12.1](https://github.com/Cecilapp/Cecil/compare/7.12.0...7.12.1)

> 3 October 2022

- fix: JSON templates [`#1500`](https://github.com/Cecilapp/Cecil/pull/1500)

#### [7.12.0](https://github.com/Cecilapp/Cecil/compare/7.11.1...7.12.0)

> 3 October 2022

- feat: new "toc" filter [`#1499`](https://github.com/Cecilapp/Cecil/pull/1499)
- feat: add formats supported by front matter: (JSON and TOML) [`#1498`](https://github.com/Cecilapp/Cecil/pull/1498)
- docs: update documentation about l10n [`b2bdb8e`](https://github.com/Cecilapp/Cecil/commit/b2bdb8e4c7189f765e5a5d9da98997a29a4b3e7b)
- docs: minor changes [`c2c62f0`](https://github.com/Cecilapp/Cecil/commit/c2c62f093465e185a7886fbb788805cec1613f31)
- Update docs.yml [`28974c6`](https://github.com/Cecilapp/Cecil/commit/28974c669519fa337d61cad42adf75005fba2146)
- docs: minor explanation [`e7c61f4`](https://github.com/Cecilapp/Cecil/commit/e7c61f48deaf1b357ea6b8e779c20803bf6ad2ef)

#### [7.11.1](https://github.com/Cecilapp/Cecil/compare/7.11.0...7.11.1)

> 2 October 2022

- fix: fix feeds layout and XSL template [`98966fc`](https://github.com/Cecilapp/Cecil/commit/98966fca1dda4ccf6b6091933297cdcc8c4a06b2)

#### [7.11.0](https://github.com/Cecilapp/Cecil/compare/7.10.3...7.11.0)

> 2 October 2022

- feat: add 'language' option to Twig url() [`#1497`](https://github.com/Cecilapp/Cecil/pull/1497)

#### [7.10.3](https://github.com/Cecilapp/Cecil/compare/7.10.2...7.10.3)

> 1 October 2022

- fix: detection of internal translation file [`9f063eb`](https://github.com/Cecilapp/Cecil/commit/9f063ebfa56e084d41c3c121f3d8f13ce2d8bc1d)

#### [7.10.2](https://github.com/Cecilapp/Cecil/compare/7.10.1...7.10.2)

> 30 September 2022

- docs: minor update of templates documentation [`0790028`](https://github.com/Cecilapp/Cecil/commit/0790028d78d2bbe4393276fc48b9ee8cfe5517b3)
- fix: phar must include mo files [`d27515d`](https://github.com/Cecilapp/Cecil/commit/d27515d26ffda4ab1f16de4972fdd4f31ebaa510)
- Update test.yml [`e869125`](https://github.com/Cecilapp/Cecil/commit/e86912516365f2dd92ee381a6be1e43388b210de)
- Update cecil-build.sh [`9265de7`](https://github.com/Cecilapp/Cecil/commit/9265de73fc290e042567146ab0e6f219032e0e1e)

#### [7.10.1](https://github.com/Cecilapp/Cecil/compare/7.10.0...7.10.1)

> 30 September 2022

- chore: update deps [`4798fc3`](https://github.com/Cecilapp/Cecil/commit/4798fc3a8fe67dcf179015e58427fd15efee52f4)
- fix: load root locale version of a trans if exists [`afba2d3`](https://github.com/Cecilapp/Cecil/commit/afba2d39bf55589aab700528a240baf9af4e08c1)
- docs: update templates documentation [`6d8d58d`](https://github.com/Cecilapp/Cecil/commit/6d8d58d713bde8c719c80bde281566548ebc8ec3)

#### [7.10.0](https://github.com/Cecilapp/Cecil/compare/7.9.1...7.10.0)

> 30 September 2022

- feat: internal translations [`#1496`](https://github.com/Cecilapp/Cecil/pull/1496)
- refactor: cleaning internal templates [`0648ccf`](https://github.com/Cecilapp/Cecil/commit/0648ccf3d45322c4035b3c0348aafddb7c9cfbe3)
- test: fix templates [`4ac3ed1`](https://github.com/Cecilapp/Cecil/commit/4ac3ed12a9268afcf041ee625f144de781831bb6)
- fix: translation in feed template [`9fd1e84`](https://github.com/Cecilapp/Cecil/commit/9fd1e84392dd8e3fd77d2857a93c5b7370f77124)

#### [7.9.1](https://github.com/Cecilapp/Cecil/compare/7.9.0...7.9.1)

> 30 September 2022

- fix: do not try to resize missing favicon [`#1490`](https://github.com/Cecilapp/Cecil/pull/1490)
- docs: minor update [`6f4a5af`](https://github.com/Cecilapp/Cecil/commit/6f4a5af6a39d292a07e6ae3fae84cfc435120018)

#### [7.9.0](https://github.com/Cecilapp/Cecil/compare/7.8.1...7.9.0)

> 30 September 2022

- feat: new command to extract templates [`#1489`](https://github.com/Cecilapp/Cecil/pull/1489)
- refactor: enhance skeleton [`69f3ab8`](https://github.com/Cecilapp/Cecil/commit/69f3ab8d93d45ace9223430c0ae36808eb9bb440)
- refactor: update built-in templates [`91cb21b`](https://github.com/Cecilapp/Cecil/commit/91cb21b1c1cfc29ab3c109ca0399313d8a7b2869)
- docs: update paginator details [`b8f2f6a`](https://github.com/Cecilapp/Cecil/commit/b8f2f6a13b90bd04e3f978d188c84b2479a207eb)
- fix: asset as string must return a valid URL [`c8bb0e9`](https://github.com/Cecilapp/Cecil/commit/c8bb0e9d0d9871761e3ebecf75f63780df68dbd4)

#### [7.8.1](https://github.com/Cecilapp/Cecil/compare/7.8.0...7.8.1)

> 29 September 2022

- fix: paginator backward compatibility [`#1488`](https://github.com/Cecilapp/Cecil/pull/1488)
- docs: minor update [`f77e7d4`](https://github.com/Cecilapp/Cecil/commit/f77e7d434e2a871e8c78ec60b5cbd9dc3925e15b)
- test: update config [`58a7007`](https://github.com/Cecilapp/Cecil/commit/58a70078312b8e6f0b8ed2fd300366e314bab5f1)

#### [7.8.0](https://github.com/Cecilapp/Cecil/compare/7.7.1...7.8.0)

> 28 September 2022

- feat: new paginator [`#1485`](https://github.com/Cecilapp/Cecil/pull/1485)
- Apply fixes from StyleCI [`#1483`](https://github.com/Cecilapp/Cecil/pull/1483)
- test: update and clean fixtures [`bccfc10`](https://github.com/Cecilapp/Cecil/commit/bccfc104ae0c21056f367c68489d54da2257f0c0)
- chore: update deps [`afc2e99`](https://github.com/Cecilapp/Cecil/commit/afc2e9947f7ccf88c9bbaaf6a7cf5479c6f2861d)
- chore: code comments [`a85bc54`](https://github.com/Cecilapp/Cecil/commit/a85bc54c8c284bf7bc7937ff2fd174df0f05c35d)
- refactor: Asset/URL [`483a05e`](https://github.com/Cecilapp/Cecil/commit/483a05ee2ddb52a0e0a3c30f6b698d2c7294e694)
- refactor: Config class [`4bccea4`](https://github.com/Cecilapp/Cecil/commit/4bccea4c132f9ed359349297ce56f1702eb8a8c8)
- chore: update deps [`4ffeda1`](https://github.com/Cecilapp/Cecil/commit/4ffeda17a006b2543b3541b5f5c85df7f3b25055)
- refactor: Page output/URL [`8b21267`](https://github.com/Cecilapp/Cecil/commit/8b212670299b070dd6c526735e7edc330f33ff4b)
- refactor: html filter enhanced [`141a645`](https://github.com/Cecilapp/Cecil/commit/141a645d09b7e8e67062157b89bc2444665191c6)
- test: update fixtures [`dbf7e09`](https://github.com/Cecilapp/Cecil/commit/dbf7e09ffc459a617cf2d7712fb01f47e515c9cb)
- refactor: Asset/URL better detection [`dcc2e0c`](https://github.com/Cecilapp/Cecil/commit/dcc2e0c841f65023cf954017e50cd01d9fb7d100)
- refactor: remove useless comments [`0042005`](https://github.com/Cecilapp/Cecil/commit/00420055554fc2aed36c053a88970d3c1666497e)
- fix: localize aliases generated pages [`59c75b7`](https://github.com/Cecilapp/Cecil/commit/59c75b7ec31eefbfe4ce9692e316c5dd9fee2968)
- fix: section title must be the folder's name [`6ab5020`](https://github.com/Cecilapp/Cecil/commit/6ab5020fad2fd6c410471f80fdcb71bf1ffa727d)
- fix: front matter detection pattern [`b195e2a`](https://github.com/Cecilapp/Cecil/commit/b195e2a56b66950f523ad7258375a6097f125a57)
- fix: throw exception if YAML front matter is empty [`0a4163d`](https://github.com/Cecilapp/Cecil/commit/0a4163d8a596326b4b694455de43dbd950b28cfb)
- refactor: remove useless comments [`fc1537b`](https://github.com/Cecilapp/Cecil/commit/fc1537b545a1b7c43ec2dbef22a42c0120ab4df5)

#### [7.7.1](https://github.com/Cecilapp/Cecil/compare/7.7.0...7.7.1)

> 26 September 2022

- fix: remove duplicated vocabulary terms [`#1482`](https://github.com/Cecilapp/Cecil/pull/1482)

#### [7.7.0](https://github.com/Cecilapp/Cecil/compare/7.6.0...7.7.0)

> 24 September 2022

- feat: support multiple formats translation [`#1480`](https://github.com/Cecilapp/Cecil/pull/1480)

#### [7.6.0](https://github.com/Cecilapp/Cecil/compare/7.5.2...7.6.0)

> 23 September 2022

- feat: print memory usage in verbose mode [`#1478`](https://github.com/Cecilapp/Cecil/pull/1478)
- docs: minor fix [`7b631c4`](https://github.com/Cecilapp/Cecil/commit/7b631c43554ed88abcdd62dd092c8de0484ff969)
- chore: update deps [`3bac64d`](https://github.com/Cecilapp/Cecil/commit/3bac64d9e957f15d4301b261e2d782f22148a991)
- docs: minor fix [`fce7804`](https://github.com/Cecilapp/Cecil/commit/fce7804b74ad2f3bbc91d522d6391afb93520f03)

#### [7.5.2](https://github.com/Cecilapp/Cecil/compare/7.5.1...7.5.2)

> 20 September 2022

- fix(intl): set locale only if Intl ext is loaded [`#1476`](https://github.com/Cecilapp/Cecil/pull/1476)
- docs: important message about Intl [`e521c3c`](https://github.com/Cecilapp/Cecil/commit/e521c3cda0185880d9ecb55bbbdc3d6b4ceb12ba)

#### [7.5.1](https://github.com/Cecilapp/Cecil/compare/7.5.0...7.5.1)

> 20 September 2022

- fix(filters): turns null value in empty value [`#1475`](https://github.com/Cecilapp/Cecil/pull/1475)
- chore: clean code [`654f83c`](https://github.com/Cecilapp/Cecil/commit/654f83cdcb18224bfbbb1f06d439631aa6b92ded)

#### [7.5.0](https://github.com/Cecilapp/Cecil/compare/7.4.1...7.5.0)

> 19 September 2022

- feat: check of language and locale configuration [`#1472`](https://github.com/Cecilapp/Cecil/pull/1472)

#### [7.4.1](https://github.com/Cecilapp/Cecil/compare/7.4.0...7.4.1)

> 19 September 2022

- fix: URL must return a string [`5380750`](https://github.com/Cecilapp/Cecil/commit/53807506b02a1fd7c6873ca30d3cb6200a0a3a79)

#### [7.4.0](https://github.com/Cecilapp/Cecil/compare/7.3.1...7.4.0)

> 19 September 2022

- feat: enhance prev/next navigation in section [`#1471`](https://github.com/Cecilapp/Cecil/pull/1471)
- docs: configuration minor updates [`d5e7864`](https://github.com/Cecilapp/Cecil/commit/d5e7864c55aa54eefca2f1b3ba2fcec43cb69c17)

#### [7.3.1](https://github.com/Cecilapp/Cecil/compare/7.3.0...7.3.1)

> 18 September 2022

- fix: `filter_by` must return type::page only [`8746c72`](https://github.com/Cecilapp/Cecil/commit/8746c7220571a36546c7e755dae26cb0106dea2f)

#### [7.3.0](https://github.com/Cecilapp/Cecil/compare/7.2.2...7.3.0)

> 18 September 2022

- feat: support of custom (localized) `path` for section [`#1470`](https://github.com/Cecilapp/Cecil/pull/1470)

#### [7.2.2](https://github.com/Cecilapp/Cecil/compare/7.2.1...7.2.2)

> 18 September 2022

- chore: enhance code [`#1468`](https://github.com/Cecilapp/Cecil/pull/1468)
- docs: update life cycle chart [`e129639`](https://github.com/Cecilapp/Cecil/commit/e129639c986ff2982d4154bbe23bae4ad34aa9c1)
- chore: update deps [`fec7924`](https://github.com/Cecilapp/Cecil/commit/fec792414bb37c751a1bbdf6765242f2a587100d)
- chore: remove useless code [`ff3d1b6`](https://github.com/Cecilapp/Cecil/commit/ff3d1b65e7db5a22499ca579c1d00ed8fc59a7aa)
- chore: update deps [`bed5319`](https://github.com/Cecilapp/Cecil/commit/bed5319faa4129f76d5a327df67244694cf2fe95)
- fix: catch error if date or updated is null [`444f038`](https://github.com/Cecilapp/Cecil/commit/444f0381eea51399a08b3fb691c81faaf78b2622)
- chore: update .symfony.insight.yaml [`044220b`](https://github.com/Cecilapp/Cecil/commit/044220ba92b35646586ee443d44af95cc1216a42)
- Update .symfony.insight.yaml [`5a3fb89`](https://github.com/Cecilapp/Cecil/commit/5a3fb896c573a89d2ac6e45261221f78f12930f7)
- test: add Symfony Insight config file [`cf542da`](https://github.com/Cecilapp/Cecil/commit/cf542daad4d98e29d12a6764b9167a8a27a60b35)
- fix: better detection of asset, based on extension [`5fa7ec0`](https://github.com/Cecilapp/Cecil/commit/5fa7ec056ebec0d53d169efdf711c882a8adfe8f)
- chore: version is 7.x [`f320f17`](https://github.com/Cecilapp/Cecil/commit/f320f1742fec9cbfac04e2598415e73eec1cc7b7)
- chore: clean error message [`826d1be`](https://github.com/Cecilapp/Cecil/commit/826d1beaff92afdc9a84c0cf446ac6f7d02ed8d2)
- chore: update composer.lock [`2de0828`](https://github.com/Cecilapp/Cecil/commit/2de0828537c983d6618bc1b6f191fa494e7f9e6e)

#### [7.2.1](https://github.com/Cecilapp/Cecil/compare/7.2.0...7.2.1)

> 12 September 2022

- fix: regression... [`f71210a`](https://github.com/Cecilapp/Cecil/commit/f71210a0aba255f11ef41b97c1c44dae5f4d8cc4)

#### [7.2.0](https://github.com/Cecilapp/Cecil/compare/7.1.2...7.2.0)

> 11 September 2022

- Apply fixes from StyleCI [`#1466`](https://github.com/Cecilapp/Cecil/pull/1466)
- feat: debug output of translation files added [`1561761`](https://github.com/Cecilapp/Cecil/commit/15617613b0c8d8c83a31ca7228f52a376a16e9ee)
- chore: update deps [`cfc761c`](https://github.com/Cecilapp/Cecil/commit/cfc761c15ddb1095b27d8a519f1f212fe320e7d1)
- chore: better code [`43e9b53`](https://github.com/Cecilapp/Cecil/commit/43e9b5391915c5ecea787e7434e7e188adeee6a0)
- chore: update fixtures deps [`547bcbe`](https://github.com/Cecilapp/Cecil/commit/547bcbeae3b8f3a363a4457f4dfb90880a84e870)
- fix: regression from previous commits [`cc3ae75`](https://github.com/Cecilapp/Cecil/commit/cc3ae75a52351c51413e19d37fd259204418fbec)
- fix: regression from previous commits [`c44ec7a`](https://github.com/Cecilapp/Cecil/commit/c44ec7a1ba088c949109704b467d728f2827c455)
- chore: clean code [`cef6f18`](https://github.com/Cecilapp/Cecil/commit/cef6f180e6f212cfd98dbe43a5a588bc758808cf)
- chore: default config minor update [`4b4fdf8`](https://github.com/Cecilapp/Cecil/commit/4b4fdf8ccd845d45dce2f0dc83fc2e43e81c1ceb)

#### [7.1.2](https://github.com/Cecilapp/Cecil/compare/7.1.1...7.1.2)

> 9 September 2022

- fix: load translations file for 1 language too [`518dc68`](https://github.com/Cecilapp/Cecil/commit/518dc68e9c91db3f0b459cfe11ca4f743f272db7)

#### [7.1.1](https://github.com/Cecilapp/Cecil/compare/7.1.0...7.1.1)

> 9 September 2022

- chore: update build script [`e1594ae`](https://github.com/Cecilapp/Cecil/commit/e1594ae36110e27dfec2b3a436780875ee61692a)
- fix: pagination template [`220f86b`](https://github.com/Cecilapp/Cecil/commit/220f86ba39023f56626c655e2eafa7de35e9279f)
- chore: update build script [`356c5c2`](https://github.com/Cecilapp/Cecil/commit/356c5c2ed5deea2694e968be2979d21f6c2833d4)
- chore: (script) add CF Pages URL for preview [`409ff5b`](https://github.com/Cecilapp/Cecil/commit/409ff5b91353359a7d3278a962f61f79dfa7c829)

#### [7.1.0](https://github.com/Cecilapp/Cecil/compare/7.0.1...7.1.0)

> 8 September 2022

- feat: translations config + clear cache cmd [`#1465`](https://github.com/Cecilapp/Cecil/pull/1465)

#### [7.0.1](https://github.com/Cecilapp/Cecil/compare/7.0.0...7.0.1)

> 8 September 2022

- fix: add symfony/config [`a2ac8bd`](https://github.com/Cecilapp/Cecil/commit/a2ac8bde44d759d06cdf3c83a4ef3259648b1088)

### [7.0.0](https://github.com/Cecilapp/Cecil/compare/6.5.1...7.0.0)

> 8 September 2022

- feat: recode i18n support with Sf Translation + Twig Intl [`#1463`](https://github.com/Cecilapp/Cecil/pull/1463)
- fix: display pagination template if not empty [`f38cbc3`](https://github.com/Cecilapp/Cecil/commit/f38cbc33bcdeaa79d66dd3f0310c085e8c889836)

#### [6.5.1](https://github.com/Cecilapp/Cecil/compare/6.5.0...6.5.1)

> 6 September 2022

- fix: atom entry date [`3a77cf2`](https://github.com/Cecilapp/Cecil/commit/3a77cf2ec941bc3bf779e795867b67007f0a116e)

#### [6.5.0](https://github.com/Cecilapp/Cecil/compare/6.4.1...6.5.0)

> 6 September 2022

- feat: sort by updated date [`#1461`](https://github.com/Cecilapp/Cecil/pull/1461)

#### [6.4.1](https://github.com/Cecilapp/Cecil/compare/6.4.0...6.4.1)

> 6 September 2022

- fix: default date of a page based on file [`d061618`](https://github.com/Cecilapp/Cecil/commit/d061618a8f973009cfe42d0b99a7c2ca85068475)

#### [6.4.0](https://github.com/Cecilapp/Cecil/compare/6.3.0...6.4.0)

> 6 September 2022

- feat: support of i18n for homepage [`#1460`](https://github.com/Cecilapp/Cecil/pull/1460)
- chore: clean code [`062cd1b`](https://github.com/Cecilapp/Cecil/commit/062cd1b259aa461984015322e9f1cb2c14138b4d)
- fix: convert "updated" variable to a Datetime [`1443850`](https://github.com/Cecilapp/Cecil/commit/1443850289c2570112274ea8d5888b854b2ac335)

#### [6.3.0](https://github.com/Cecilapp/Cecil/compare/6.2.6...6.3.0)

> 6 September 2022

- Recode page variables handling [`#1457`](https://github.com/Cecilapp/Cecil/pull/1457)
- fix: end tag for main element [`#1455`](https://github.com/Cecilapp/Cecil/pull/1455)

#### [6.2.6](https://github.com/Cecilapp/Cecil/compare/6.2.5...6.2.6)

> 5 September 2022

- fix: can't create a new page [`#1459`](https://github.com/Cecilapp/Cecil/pull/1459)

#### [6.2.5](https://github.com/Cecilapp/Cecil/compare/6.2.4...6.2.5)

> 4 September 2022

- Apply fixes from StyleCI [`#1452`](https://github.com/Cecilapp/Cecil/pull/1452)
- chore: update deps [`1a4663e`](https://github.com/Cecilapp/Cecil/commit/1a4663e2c6c7cdbe48332080849fb0661ef1ec2e)
- chore: clean code [`4808b7f`](https://github.com/Cecilapp/Cecil/commit/4808b7f36f8d626208c7577ed5754137566a8c6b)
- chore: update deps [`cfad680`](https://github.com/Cecilapp/Cecil/commit/cfad680fda8d0e422323f500f4b597ec11e3bfcc)
- chore: update deps [`0dffa91`](https://github.com/Cecilapp/Cecil/commit/0dffa91a31a2f4380a0e46de3850d1817e500f91)
- fix: bugs introduce in the previous commit [`02b1277`](https://github.com/Cecilapp/Cecil/commit/02b12772bd5aa3d341b81a07a7ccdb7ceff2bc49)
- fix: menu entry weight must be an integer [`c17267f`](https://github.com/Cecilapp/Cecil/commit/c17267f3ecfb2bf066534dea89f968902f5e023a)
- chore: better code [`e13538d`](https://github.com/Cecilapp/Cecil/commit/e13538d46b9533840c3d3ae0862e07a1ac4f0a25)

#### [6.2.4](https://github.com/Cecilapp/Cecil/compare/6.2.3...6.2.4)

> 2 September 2022

- fix: new:page filename and title [`#1450`](https://github.com/Cecilapp/Cecil/pull/1450)

#### [6.2.3](https://github.com/Cecilapp/Cecil/compare/6.2.2...6.2.3)

> 2 September 2022

- fix: alias URL in case of localized page [`#1449`](https://github.com/Cecilapp/Cecil/pull/1449)
- docs: update content [`44be9c5`](https://github.com/Cecilapp/Cecil/commit/44be9c5af8db8b7112eb81d66f7c8a6b7ca44440)
- docs: minor fix [`4597ea5`](https://github.com/Cecilapp/Cecil/commit/4597ea5fff8dfe013829bf0a64751135cc6a761c)

#### [6.2.2](https://github.com/Cecilapp/Cecil/compare/6.2.1...6.2.2)

> 31 August 2022

- fix: cmd show:content [`#1448`](https://github.com/Cecilapp/Cecil/pull/1448)

#### [6.2.1](https://github.com/Cecilapp/Cecil/compare/6.2.0...6.2.1)

> 31 August 2022

- fix: phar-updater to laravel-zero/phar-updater [`#1447`](https://github.com/Cecilapp/Cecil/pull/1447)
- docs: update templates [`531ec2c`](https://github.com/Cecilapp/Cecil/commit/531ec2c246ba93bdec5ecfc711be4ff85a07bcb2)
- docs: minor fix [`aff9858`](https://github.com/Cecilapp/Cecil/commit/aff985802a616d69f4388e076ee700ebed837ae4)
- chore: update deps [`6af7a62`](https://github.com/Cecilapp/Cecil/commit/6af7a627f18d94e0a613d762ae666dc912c7401f)
- Update deploy-docs.sh [`b0eb36a`](https://github.com/Cecilapp/Cecil/commit/b0eb36aa64f3bd0601c6431cde92dd4fe92f90a5)
- Update deploy-docs.sh [`9c6ac85`](https://github.com/Cecilapp/Cecil/commit/9c6ac85a14ede132ad1304659c87524872b6b40c)
- Update 2-Content.md [`646a8ab`](https://github.com/Cecilapp/Cecil/commit/646a8abd93b6019e82846d4739bf34c29d55a3ab)
- Update deploy-docs.sh [`124567f`](https://github.com/Cecilapp/Cecil/commit/124567f0e2ba4aab92e8f4f1b2f283b9bbecaa51)
- Update deploy-docs.sh [`81bd1aa`](https://github.com/Cecilapp/Cecil/commit/81bd1aa6b13c8a36f8ddefd38d273b67e62d8722)
- Update deploy-docs.sh [`9c35776`](https://github.com/Cecilapp/Cecil/commit/9c35776ab2136ff6fd17aa5da841bc31e220e800)
- Update cecil-build.sh [`d54f3e2`](https://github.com/Cecilapp/Cecil/commit/d54f3e2349c48e6c3ce1dbb170c4bf006746838e)

#### [6.2.0](https://github.com/Cecilapp/Cecil/compare/6.1.6...6.2.0)

> 30 August 2022

- feature: `localizeddate` fallback [`#1258`](https://github.com/Cecilapp/Cecil/pull/1258)

#### [6.1.6](https://github.com/Cecilapp/Cecil/compare/6.1.5...6.1.6)

> 29 August 2022

- fix: XSL file is not XSLT [`#1444`](https://github.com/Cecilapp/Cecil/pull/1444)
- chore: update deps [`0812875`](https://github.com/Cecilapp/Cecil/commit/0812875b7b1579ba1b5bceaf00a9a2085b6b36c6)
- chore: update deps [`f856e4f`](https://github.com/Cecilapp/Cecil/commit/f856e4f4b4484840b590297e7140ca5f49881dba)
- docs: update `deploy` [`6b10141`](https://github.com/Cecilapp/Cecil/commit/6b101415aa9a220248ce8fe1ba01a714cba47bb0)
- chore: update deps [`ed60de5`](https://github.com/Cecilapp/Cecil/commit/ed60de50160b940b0b793c9913c3e66a1fffaae6)
- docs: update `content` [`e49dd6c`](https://github.com/Cecilapp/Cecil/commit/e49dd6c60ba2f1b128690ba8b750095568919534)
- docs: update `configuration` [`dde993b`](https://github.com/Cecilapp/Cecil/commit/dde993b7cef7587a056c23f97d0aefb4b63ee8a4)
- docs: update language section [`094dc52`](https://github.com/Cecilapp/Cecil/commit/094dc523b5c66b073655ae33e0e48f5bc5d4eb0d)
- chore: update deps [`bd7695f`](https://github.com/Cecilapp/Cecil/commit/bd7695fd08175866457c3e7e7746b17e160060f6)
- docs: minor fix [`fb6ec85`](https://github.com/Cecilapp/Cecil/commit/fb6ec8542d355481f10f5ec58d4794b8e300491c)
- docs: update Quick Start [`5cf7eef`](https://github.com/Cecilapp/Cecil/commit/5cf7eef9ea5df679279f4c27b29bf34a8728bb6c)
- docs: minor fix [`598aa67`](https://github.com/Cecilapp/Cecil/commit/598aa6739289582b05a4095aab648ee7957cc590)
- fix: deploy script [`435d2ef`](https://github.com/Cecilapp/Cecil/commit/435d2efb52b708076b44d089a24232245764c570)
- docs: minor fix [`a1df5bf`](https://github.com/Cecilapp/Cecil/commit/a1df5bf66b1ce85d600fc6687d9542ec50eacc49)
- docs: update `commands` [`3c1567c`](https://github.com/Cecilapp/Cecil/commit/3c1567cdb5bdac81af5212b39f139a7de7d89049)
- docs: update Quick Start [`42d85f6`](https://github.com/Cecilapp/Cecil/commit/42d85f6427f2448e62d3c4711bf2157c89c32e71)

#### [6.1.5](https://github.com/Cecilapp/Cecil/compare/6.1.4...6.1.5)

> 16 August 2022

- chore: enhance code [`#1440`](https://github.com/Cecilapp/Cecil/pull/1440)
- docs: update content and config [`274020d`](https://github.com/Cecilapp/Cecil/commit/274020d003337bd7e593b2b1b49c5689e6071245)
- docs: update Quick Start [`982cd20`](https://github.com/Cecilapp/Cecil/commit/982cd201004ed78d143223727f15bdfea58f839b)
- docs: minor fix [`f507f39`](https://github.com/Cecilapp/Cecil/commit/f507f39874d35eee492ba28d18b763e7a36451bf)
- docs: update Quick Start (again ^^) [`d1823a2`](https://github.com/Cecilapp/Cecil/commit/d1823a27f6a415a17542b426a66b32c3f68932da)
- docs: minor fix [`4436127`](https://github.com/Cecilapp/Cecil/commit/4436127ab3e6c791da35615cc235d6907856acd4)
- fix: remove "alt" attribute from audio and video [`8cedb37`](https://github.com/Cecilapp/Cecil/commit/8cedb370694fdbdaa7a49e16fe5c27a79fd8dc67)

#### [6.1.4](https://github.com/Cecilapp/Cecil/compare/6.1.3...6.1.4)

> 14 August 2022

- fix: 404 URL menu localisation [`#1438`](https://github.com/Cecilapp/Cecil/pull/1438)
- docs: update Quick Start [`e9f2bd7`](https://github.com/Cecilapp/Cecil/commit/e9f2bd77b6109aa4b3f8980fda87338e3ae6f2e7)
- chore: update deps [`e9ad80f`](https://github.com/Cecilapp/Cecil/commit/e9ad80f05a3cbc59f3e406fbcf2d082f94b09f9e)
- docs: update Quick Start [`b0c21bb`](https://github.com/Cecilapp/Cecil/commit/b0c21bb0a0f3a28db76b19181f311ecfa4ac1984)
- docs: update Quick Start [`d3cbbc5`](https://github.com/Cecilapp/Cecil/commit/d3cbbc55bb74caffdaa7691b5c3286cfa8c0a170)
- chore: update Quick Start [`cf4890f`](https://github.com/Cecilapp/Cecil/commit/cf4890fdbfe7b295d44a2b13da0badf6bb3e1702)
- docs: fix dates [`0e33175`](https://github.com/Cecilapp/Cecil/commit/0e3317510383d10fcfb2b6ad6d5498f32e51db49)
- docs: fix fr [`02ca207`](https://github.com/Cecilapp/Cecil/commit/02ca2078d37f642ee237967e1e2c2aac2150ddce)
- docs: Update Quick Start [`05d97cb`](https://github.com/Cecilapp/Cecil/commit/05d97cb3d66a71be0c314f72b13fbe4c0c88c432)
- docs: fix Quick Start [`a8f1d01`](https://github.com/Cecilapp/Cecil/commit/a8f1d013c26edaff419917da6a5d5e4ccadb4ec8)
- fix: deploy script [`6a06ebb`](https://github.com/Cecilapp/Cecil/commit/6a06ebb59fa5cc1b88fb98346d4960150f58d257)

#### [6.1.3](https://github.com/Cecilapp/Cecil/compare/6.1.2...6.1.3)

> 11 August 2022

- fix: skeleton image example URL [`1733a9a`](https://github.com/Cecilapp/Cecil/commit/1733a9a2a589fe3111ff8aab27ae87f4007ecc8c)

#### [6.1.2](https://github.com/Cecilapp/Cecil/compare/6.1.1...6.1.2)

> 11 August 2022

- fix: skeleton content -&gt; pages [`#1435`](https://github.com/Cecilapp/Cecil/pull/1435)

#### [6.1.1](https://github.com/Cecilapp/Cecil/compare/6.1.0...6.1.1)

> 11 August 2022

- fix: fetch pages in language context [`#1434`](https://github.com/Cecilapp/Cecil/pull/1434)
- fix: deploy script [`031444e`](https://github.com/Cecilapp/Cecil/commit/031444e48a659fb0d1ed15027c00112d65ac2e2a)

#### [6.1.0](https://github.com/Cecilapp/Cecil/compare/6.0.0...6.1.0)

> 11 August 2022

- feat: move Markdown files from content/ to pages/ [`#1432`](https://github.com/Cecilapp/Cecil/pull/1432)
- docs: more details about generators [`b69befb`](https://github.com/Cecilapp/Cecil/commit/b69befb6134c2a9078208998d661cda4f28e6505)
- docs: update custom generator example [`4e6bea1`](https://github.com/Cecilapp/Cecil/commit/4e6bea1b5f3e078c6b5615e72b76c7c7527e4afa)
- chore: update deps [`b4d5dde`](https://github.com/Cecilapp/Cecil/commit/b4d5ddef2097ed663fb94d767e6bcca3ef942403)
- Update cecil-build.sh [`3ba4c80`](https://github.com/Cecilapp/Cecil/commit/3ba4c806666450fc6c94313c63b597c45bf3a05c)
- chore: clean fixtures [`4bd6acd`](https://github.com/Cecilapp/Cecil/commit/4bd6acd12218ca8be6ae894f9eaeba4129a3ed6d)

### [6.0.0](https://github.com/Cecilapp/Cecil/compare/6.0.0-beta.7...6.0.0)

> 4 August 2022

- PHP 8 compatibility [`#1428`](https://github.com/Cecilapp/Cecil/pull/1428)

#### [6.0.0-beta.7](https://github.com/Cecilapp/Cecil/compare/6.0.0-beta.6...6.0.0-beta.7)

> 4 August 2022

- fix: default media attributes [`#1429`](https://github.com/Cecilapp/Cecil/pull/1429)
- chore: update test workflow [`b8c9204`](https://github.com/Cecilapp/Cecil/commit/b8c92046e3cb7bce8c2a15ec8787f8063d6b42a1)
- chore: enhances tests [`22b15a6`](https://github.com/Cecilapp/Cecil/commit/22b15a6f11e3ee87e7a4e0c5b93cb50dd426d0e9)
- chore: update PHP supported versions [`8ca511d`](https://github.com/Cecilapp/Cecil/commit/8ca511d30e83a5c3cea7266ac3510cbf81c0df61)
- fix: explicit PHP supported versions [`9dce81f`](https://github.com/Cecilapp/Cecil/commit/9dce81f20b2159b2cf3a2a5f2cf4cc02612b4245)
- fix set PHP min version of the build script [`1549fe7`](https://github.com/Cecilapp/Cecil/commit/1549fe7bf8d220ffc8107f9166a3c1f2fd520b35)
- chore: set explicit PHP supported versions [`1c25d96`](https://github.com/Cecilapp/Cecil/commit/1c25d96fc8c9cfffd17fe03a003da47ad071d58d)

#### [6.0.0-beta.6](https://github.com/Cecilapp/Cecil/compare/6.0.0-beta.5...6.0.0-beta.6)

> 2 August 2022

- fix: do not ignore dot files [`#1420`](https://github.com/Cecilapp/Cecil/pull/1420)
- fix: config check [`#1418`](https://github.com/Cecilapp/Cecil/pull/1418)
- feat: XSLT template for RSS feed [`#1417`](https://github.com/Cecilapp/Cecil/pull/1417)
- fix: Markdown Note block CSS class [`#1416`](https://github.com/Cecilapp/Cecil/pull/1416)
- feat: add Atom feed XSLT stylesheet [`#1412`](https://github.com/Cecilapp/Cecil/pull/1412)
- fix: markdown link [`#1411`](https://github.com/Cecilapp/Cecil/pull/1411)
- fix: checks if `baseurl` configuration is empty [`#1410`](https://github.com/Cecilapp/Cecil/pull/1410)
- Apply fixes from StyleCI [`#1409`](https://github.com/Cecilapp/Cecil/pull/1409)
- feat: Audio and video media support in Markdown [`#1403`](https://github.com/Cecilapp/Cecil/pull/1403)
- chore: clean Markdown parser code [`#1402`](https://github.com/Cecilapp/Cecil/pull/1402)
- fix: catch exception if WebP is not installed [`#1400`](https://github.com/Cecilapp/Cecil/pull/1400)
- fix: create empty pages collection [`#1398`](https://github.com/Cecilapp/Cecil/pull/1398)
- feat: code highlight in Markdown [`#1330`](https://github.com/Cecilapp/Cecil/pull/1330)
- fix: serve timeout to 2x60s [`#1315`](https://github.com/Cecilapp/Cecil/pull/1315)
- feat: template filter `yaml_parse` [`#1397`](https://github.com/Cecilapp/Cecil/pull/1397)
- feat: Get a page in template with `site.page('id')` [`#1396`](https://github.com/Cecilapp/Cecil/pull/1396)
- Apply fixes from StyleCI [`#1395`](https://github.com/Cecilapp/Cecil/pull/1395)
- chore: code enhancement [`#1394`](https://github.com/Cecilapp/Cecil/pull/1394)
- fix: Asset image correct width [`#1393`](https://github.com/Cecilapp/Cecil/pull/1393)
- chore: code quality [`#1388`](https://github.com/Cecilapp/Cecil/pull/1388)
- chore: fix WebP configuration of Scrutinizer config [`#1387`](https://github.com/Cecilapp/Cecil/pull/1387)
- Apply fixes from StyleCI [`#1386`](https://github.com/Cecilapp/Cecil/pull/1386)
- feat: exclude dir/path/files in content [`#1385`](https://github.com/Cecilapp/Cecil/pull/1385)
- feat: inline "insert" markdown [`#1384`](https://github.com/Cecilapp/Cecil/pull/1384)
- fix: remove footnotes in excerpt [`#1382`](https://github.com/Cecilapp/Cecil/pull/1382)
- Apply fixes from StyleCI [`#1377`](https://github.com/Cecilapp/Cecil/pull/1377)
- Apply fixes from StyleCI [`#1376`](https://github.com/Cecilapp/Cecil/pull/1376)
- fix: asset images optimization [`#1375`](https://github.com/Cecilapp/Cecil/pull/1375)
- fix: Assets resize [`#1374`](https://github.com/Cecilapp/Cecil/pull/1374)
- fix: Optimize assets on save() [`#1372`](https://github.com/Cecilapp/Cecil/pull/1372)
- feat: Define responsive images widths [`#1371`](https://github.com/Cecilapp/Cecil/pull/1371)
- feat: Converts variables to boolean [`#1367`](https://github.com/Cecilapp/Cecil/pull/1367)
- feat: schedule pages publication [`#1369`](https://github.com/Cecilapp/Cecil/pull/1369)
- fix: do not set a default baseline [`#1359`](https://github.com/Cecilapp/Cecil/pull/1359)
- fix: set timezone only if exists in config [`#1358`](https://github.com/Cecilapp/Cecil/pull/1358)
- feat: new `hex_to_rgb` filter [`#1357`](https://github.com/Cecilapp/Cecil/pull/1357)
- fix: Structured data navigation item description [`#1354`](https://github.com/Cecilapp/Cecil/pull/1354)
- fix: asset path should not be empty [`#1353`](https://github.com/Cecilapp/Cecil/pull/1353)
- fix: WebP optimization quality [`#1352`](https://github.com/Cecilapp/Cecil/pull/1352)
- feat: editor option for `new:page` cmd [`#1351`](https://github.com/Cecilapp/Cecil/pull/1351)
- feat: asking the user for site config [`#1350`](https://github.com/Cecilapp/Cecil/pull/1350)
- feat: option to choose the editor with `open` command [`#1347`](https://github.com/Cecilapp/Cecil/pull/1347)
- feat: Option to disable fetching of remote images [`#1342`](https://github.com/Cecilapp/Cecil/pull/1342)
- fix: disable options in metatags template [`#1341`](https://github.com/Cecilapp/Cecil/pull/1341)
- feat: optimize WebP images [`#1336`](https://github.com/Cecilapp/Cecil/pull/1336)
- fix: div note should be an aside [`#1332`](https://github.com/Cecilapp/Cecil/pull/1332)
- feat: get SVG width and height [`#1331`](https://github.com/Cecilapp/Cecil/pull/1331)
- feat: Markdown Note block-level element [`#1328`](https://github.com/Cecilapp/Cecil/pull/1328)
- fix: page cmd option must support sub dir [`#1325`](https://github.com/Cecilapp/Cecil/pull/1325)
- perf(server): better changes watcher process [`#1324`](https://github.com/Cecilapp/Cecil/pull/1324)
- feat: build a specific page [`#1323`](https://github.com/Cecilapp/Cecil/pull/1323)
- fix: clear cache before build (during init phase) [`#1322`](https://github.com/Cecilapp/Cecil/pull/1322)
- fix: config loading check [`#1321`](https://github.com/Cecilapp/Cecil/pull/1321)
- fix: open command [`#1319`](https://github.com/Cecilapp/Cecil/pull/1319)
- feat: Open content with the configured editor [`#1318`](https://github.com/Cecilapp/Cecil/pull/1318)
- fix: html filter with asset image [`#1313`](https://github.com/Cecilapp/Cecil/pull/1313)
- fix: `new:page` command [`#1312`](https://github.com/Cecilapp/Cecil/pull/1312)
- Update deps [`#1309`](https://github.com/Cecilapp/Cecil/pull/1309)
- chore: update deps [`#1307`](https://github.com/Cecilapp/Cecil/pull/1307)
- fix: message in case of Markdown error [`#1301`](https://github.com/Cecilapp/Cecil/pull/1301)
- fix: converting step if drafts are included [`#1300`](https://github.com/Cecilapp/Cecil/pull/1300)
- fix: do not convert animated gif to webp [`#1299`](https://github.com/Cecilapp/Cecil/pull/1299)
- fix: tests if asset is an asset :-P [`#1298`](https://github.com/Cecilapp/Cecil/pull/1298)
- fix: file_get_contents must have a path [`#1296`](https://github.com/Cecilapp/Cecil/pull/1296)
- fix: asset path sanitize [`#1294`](https://github.com/Cecilapp/Cecil/pull/1294)
- Apply fixes from StyleCI [`#1293`](https://github.com/Cecilapp/Cecil/pull/1293)
- Apply fixes from StyleCI [`#1285`](https://github.com/Cecilapp/Cecil/pull/1285)
- fix: print logger formatter should support mixed [`#1284`](https://github.com/Cecilapp/Cecil/pull/1284)
- fix: resize favicons [`#1281`](https://github.com/Cecilapp/Cecil/pull/1281)
- feature: add options to excerpt filter [`#1280`](https://github.com/Cecilapp/Cecil/pull/1280)
- chore: enhances Exceptions [`#1276`](https://github.com/Cecilapp/Cecil/pull/1276)
- fix: log error message [`#1274`](https://github.com/Cecilapp/Cecil/pull/1274)
- fix: log messages [`#1273`](https://github.com/Cecilapp/Cecil/pull/1273)
- Update composer.lock [`a46bdb3`](https://github.com/Cecilapp/Cecil/commit/a46bdb327b2723f2ff27a77fe7c26a432d280f3c)
- chore: update comments [`f5395c4`](https://github.com/Cecilapp/Cecil/commit/f5395c4a3f17c19f8a65ee940756fefec452ea64)
- chore: composer normalize [`47a03c2`](https://github.com/Cecilapp/Cecil/commit/47a03c2e8b5ce6846463adabbb07a9d63c2b5044)
- docs: enhancements [`dfec0d2`](https://github.com/Cecilapp/Cecil/commit/dfec0d2b75842d4282fc686d22dedf144e4ef398)
- chore: code strict_types [`2af3b9e`](https://github.com/Cecilapp/Cecil/commit/2af3b9e05e5dd70e19271f14916191cb9d43bfb9)
- docs: minor updates [`fdbfe96`](https://github.com/Cecilapp/Cecil/commit/fdbfe96ca43790ce3b80a17a657bd928245a30b7)
- chore: cleaning tests fixtures [`fff33d5`](https://github.com/Cecilapp/Cecil/commit/fff33d5d4560dc1a867b2a7739271358b61ca2dd)
- docs: update configuration doc [`293ca21`](https://github.com/Cecilapp/Cecil/commit/293ca213c486ced8cbbd15038583b4a51785ed3f)
- feature: pagesfrom in home page [`1e7144d`](https://github.com/Cecilapp/Cecil/commit/1e7144d2d50b28574f8fc6b4f6be53b3048d455b)
- PHP 8 compatibility [`84b68bf`](https://github.com/Cecilapp/Cecil/commit/84b68bfd702f5f4b1a8aee544265415e76df9cac)
- docs: update charts [`817e2ed`](https://github.com/Cecilapp/Cecil/commit/817e2ed7a55e3d9c0244a8bb70968e196e3f9df8)
- chore: sprintf() -&gt; \sprintf() [`1db773b`](https://github.com/Cecilapp/Cecil/commit/1db773bd23e9f2e2f1e9ebfd91aca89810afd69e)
- chore: update Atom XSLT CSS [`3c4268e`](https://github.com/Cecilapp/Cecil/commit/3c4268e8cdb943ef4481423e926c067093a2879b)
- docs: minor updates [`9b0ee09`](https://github.com/Cecilapp/Cecil/commit/9b0ee094549ca544be3cdf23ff8cb40e3d71072e)
- docs: update of configuration [`ed22610`](https://github.com/Cecilapp/Cecil/commit/ed226105721ececac9492590424142a593b82b31)
- chore: clean code [`d18aa7f`](https://github.com/Cecilapp/Cecil/commit/d18aa7f2fa422ea26900e0297a98d1833a3131ac)
- chore: update language [`739ec02`](https://github.com/Cecilapp/Cecil/commit/739ec02f9e54a3437b6e1689d1adffc63a2d466b)
- fix: remote asset handling [`56cdf1c`](https://github.com/Cecilapp/Cecil/commit/56cdf1c377b78deb993de5bc847fbc614cdef194)
- docs: fix "ie" -&gt; "e.g." [`54fa0f2`](https://github.com/Cecilapp/Cecil/commit/54fa0f20d007cdf6bc043f238324f9a1f77b57e1)
- fix: sanitize remote asset path [`e403b37`](https://github.com/Cecilapp/Cecil/commit/e403b37579ab31848b6355503502b95fd3e75ad0)
- fix: dependencies [`ef6bfa7`](https://github.com/Cecilapp/Cecil/commit/ef6bfa7647a8a85b7c858eee56621d99c3663acf)
- docs: minor fix [`f51e783`](https://github.com/Cecilapp/Cecil/commit/f51e7835ca507b31f112246f9e4306ccd69e8fa2)
- docs: minor update [`4855173`](https://github.com/Cecilapp/Cecil/commit/485517368155e68717a7ee35cb8d7953a550370a)
- chore: clean exception messages [`ac9db94`](https://github.com/Cecilapp/Cecil/commit/ac9db945d246c5b91b61155f9f7b642a38c7b85f)
- docs: more details about output formats [`991306a`](https://github.com/Cecilapp/Cecil/commit/991306abc8980399cce6858705ba2464412dcf58)
- doc: minor fixes [`48e9f1f`](https://github.com/Cecilapp/Cecil/commit/48e9f1f03868b4cbb8e8c730a3ebe247560987ac)
- chore: update fixtures [`fc377d4`](https://github.com/Cecilapp/Cecil/commit/fc377d446e1d838c703a889d1590ce3fe69e077c)
- tests: add images fixtures and cases [`2c9fef6`](https://github.com/Cecilapp/Cecil/commit/2c9fef6b45f781ffd5a58c95b7a96c0701dd97ba)
- docs: update images manipulations documentation [`dc37b46`](https://github.com/Cecilapp/Cecil/commit/dc37b464e63ccb34be21bb834552161eaef58785)
- docs: update template localization [`269562d`](https://github.com/Cecilapp/Cecil/commit/269562d5cc7081c00c9f8716d154226b6d205bca)
- fix: metatags template [`6845455`](https://github.com/Cecilapp/Cecil/commit/684545556a3cfa0a535d47b41cd70ab561593113)
- chore: clean code [`3fff2a9`](https://github.com/Cecilapp/Cecil/commit/3fff2a9194c66ba45b07b90e6335f6f631cc21aa)
- fix: feed XSLT DOM structure [`08c9526`](https://github.com/Cecilapp/Cecil/commit/08c95266811b6f85857b183b9444da23fc246ee9)
- docs: minor fix [`f29a923`](https://github.com/Cecilapp/Cecil/commit/f29a923706e3f3da2732cfbfc9cccba4bd01817c)
- fix: format/suffix -&gt; format/filename [`d3c76b1`](https://github.com/Cecilapp/Cecil/commit/d3c76b1b8b334ea105523e95fa977563c27465b5)
- chore: clean code [`5b9a9a2`](https://github.com/Cecilapp/Cecil/commit/5b9a9a29aa8adc7f10083dd2f2a43b26ff5af8c8)
- fix: remove spaces before title in metatags template [`f24446d`](https://github.com/Cecilapp/Cecil/commit/f24446d5d88f406a25a2e088e98a92be0199eef7)
- feat: support of SiteNavigationElement (JSON-LD) [`d8b5202`](https://github.com/Cecilapp/Cecil/commit/d8b5202eb5e0505d6a8cc8dc87d1234da266577a)
- docs: update audio and video section [`9ebd27e`](https://github.com/Cecilapp/Cecil/commit/9ebd27e1c80fa7d578f78c657c1789db78d9d8ae)
- chore: code comments [`5de2d85`](https://github.com/Cecilapp/Cecil/commit/5de2d854742f4a48016afb31669452f374d38eaa)
- docs: update `html` filter [`2c77839`](https://github.com/Cecilapp/Cecil/commit/2c778399213a1d6a0f9578f9569d7cd24ea455c0)
- fix: run taxonomies step only if necessary [`41bd97e`](https://github.com/Cecilapp/Cecil/commit/41bd97ef2bb3ab62b4ed1f720e8797f077c39263)
- fix: load SVG asset returns false if error [`1a38420`](https://github.com/Cecilapp/Cecil/commit/1a3842004049d2b81954aeb8b42f31f7ad471dbb)
- fix: test if author exists in jsonld template [`179853d`](https://github.com/Cecilapp/Cecil/commit/179853d07839a60dcbd647dfbf4a82b1511f5694)
- chore: add json_decode filter fixture and test [`eb1e8b4`](https://github.com/Cecilapp/Cecil/commit/eb1e8b4bc56018a70112f56166fd84a4b7492d26)
- fix: better commands description/help [`f31a3e6`](https://github.com/Cecilapp/Cecil/commit/f31a3e66d7a9d8721932f94025a032c3f28f76f7)
- chore: clean code [`cc346b1`](https://github.com/Cecilapp/Cecil/commit/cc346b1cc2410b840597b6f5d1f73daf6cd357c8)
- tests: add Markdown fixtures [`0af1d41`](https://github.com/Cecilapp/Cecil/commit/0af1d41177ca9532de90fee6fa6e3b621a89bdee)
- chore: clean code [`a2af5a2`](https://github.com/Cecilapp/Cecil/commit/a2af5a22f9dfa3561989e51d4e0869a83a133d02)
- docs: minor update [`f253b8b`](https://github.com/Cecilapp/Cecil/commit/f253b8b5b605743e1d0fe45fa3d3f34549bc1bc2)
- Update Collection.php [`d5b5ad1`](https://github.com/Cecilapp/Cecil/commit/d5b5ad14bbb83bc32f09c9a7342d66f25bde7925)
- Update docs [`e11ad87`](https://github.com/Cecilapp/Cecil/commit/e11ad87d48b0219f7535300bd61d1d65c9a80170)
- fix: Language switcher template spaces [`e2bd2d9`](https://github.com/Cecilapp/Cecil/commit/e2bd2d9361f314a888359dd6c090551d0e99a6c5)
- docs: minor updates [`ed4ceb8`](https://github.com/Cecilapp/Cecil/commit/ed4ceb8650fba1aa3d6486afda8ab15843bfd5b7)
- doc: add `excerpt_html` options description [`5ae919c`](https://github.com/Cecilapp/Cecil/commit/5ae919c10bc3f678f0f32f28c11cb1eb696b4fb0)
- Squashed commit of the following: [`5ec9880`](https://github.com/Cecilapp/Cecil/commit/5ec9880b34ba893eeeffddf5905bb5f337f5cfe1)
- Update 3-Templates.md [`20b9756`](https://github.com/Cecilapp/Cecil/commit/20b9756da6a3400e3601d8b7a1dc0e65b221cebe)
- fix: Intl and i18n extensions [`ee10a8c`](https://github.com/Cecilapp/Cecil/commit/ee10a8cce89fe84e79792abab5863e649a1830e6)
- chore: clean code [`a1f8dbd`](https://github.com/Cecilapp/Cecil/commit/a1f8dbd4c368ae3b57f00539ef5b7b6462cb5440)
- fix: create favicon sizes if png exists [`9ba1e2a`](https://github.com/Cecilapp/Cecil/commit/9ba1e2a0328507105d112c62a79a98a23aa795e3)
- chore: clean code [`9f686a9`](https://github.com/Cecilapp/Cecil/commit/9f686a92da9a6053738114e926f6fb1200d1aa5d)
- Update composer.lock [`782c3d6`](https://github.com/Cecilapp/Cecil/commit/782c3d65d77db24559fa80088b8d0604fb4d13a2)
- Revert "Update CHANGELOG" [`8210f56`](https://github.com/Cecilapp/Cecil/commit/8210f56cca825cb66d6a2c787a8c10d0e09689fc)
- Update Site.php [`e5e92ba`](https://github.com/Cecilapp/Cecil/commit/e5e92ba435f5e0549fdba260cf1c413c79be7834)
- chore: clean code [`afc93a9`](https://github.com/Cecilapp/Cecil/commit/afc93a95025acf5448e7f7cfada65fc096e6c141)
- fix: cache files extension (.ser) [`c7d5d08`](https://github.com/Cecilapp/Cecil/commit/c7d5d083f0062c97a0369e27704f77accdb302a8)
- chore: clean code [`1cadfdb`](https://github.com/Cecilapp/Cecil/commit/1cadfdb61731fd1a2b3511860f3738f5cc5f0882)
- docs: minor fix [`ec063aa`](https://github.com/Cecilapp/Cecil/commit/ec063aa478d30cd7cc5dfd856b56b4b02151140f)
- Update 1-Quick Start.md [`61a57ab`](https://github.com/Cecilapp/Cecil/commit/61a57ab78e33dfc2fde0007ff716337b51c40817)
- chore: add required extensions to Composer file [`71b0577`](https://github.com/Cecilapp/Cecil/commit/71b0577890ff3b25a7c7815e34faadb1985be59a)
- docs: minor fix [`2bef34e`](https://github.com/Cecilapp/Cecil/commit/2bef34e955f1c7eafa4f658429d1292a8f926e8f)
- fix: minor code fix [`f76ada2`](https://github.com/Cecilapp/Cecil/commit/f76ada216d3837f4524fe078397221bdbb212711)
- Test PHP 8.1 [`4ec5870`](https://github.com/Cecilapp/Cecil/commit/4ec5870b26c95f41cc68fb662255c8137a1c65ac)
- docs: minor update [`8580ccf`](https://github.com/Cecilapp/Cecil/commit/8580ccf051f6a6acda1c63fbcbcf895745452e33)
- fix: server router content types [`5cdf692`](https://github.com/Cecilapp/Cecil/commit/5cdf69258f2425a85e46e572dc8a1b0747bd72a6)
- docs: minor update [`36fc733`](https://github.com/Cecilapp/Cecil/commit/36fc7332fe01e3bd4af6b8f19faa1cad4a9cddf4)
- docs: minor fix [`64351b5`](https://github.com/Cecilapp/Cecil/commit/64351b501f379ade17114e4a1cdb310f8617287f)
- Update 2-Content.md [`6a33165`](https://github.com/Cecilapp/Cecil/commit/6a33165c4225f9208c5bd910ce6e1065df480dce)
- chore: Better Asset handling error message [`e17f47c`](https://github.com/Cecilapp/Cecil/commit/e17f47c3e3c58268bd27caad0434b1940c332692)
- fix: new:site command questions [`1384a6c`](https://github.com/Cecilapp/Cecil/commit/1384a6cfb592651e554ebf8fa13117fb4c06cde4)
- docs: should not use "component" term [`7161b53`](https://github.com/Cecilapp/Cecil/commit/7161b538a6e01c7967d662e7e44ffff7a84fc998)
- chore: clean code [`42d2ac1`](https://github.com/Cecilapp/Cecil/commit/42d2ac175cfcb7eca0c82eb0eeede7a2a3c59b18)
- fix: minor update on default template [`bbfbff8`](https://github.com/Cecilapp/Cecil/commit/bbfbff86574eadef7691d217cc4fbd9d09b8e7f8)
- Update 1-Quick Start.fr.md [`bc8e618`](https://github.com/Cecilapp/Cecil/commit/bc8e618047172d667376fda071de2ec0aaed5f99)
- Update 3-Templates.md [`9b474b7`](https://github.com/Cecilapp/Cecil/commit/9b474b7d5979fc83ac2f79c9f22a15513deae61e)
- Update changelog.yml [`f8a11e7`](https://github.com/Cecilapp/Cecil/commit/f8a11e7de4888444c70117d46efd4756ab7dc5ab)
- chore: enables notes by default [`fe68a0d`](https://github.com/Cecilapp/Cecil/commit/fe68a0d3c4a83ac69fd6d422a50777b7cdffc41e)
- fix: do not convert a WebP to WebP [`d293559`](https://github.com/Cecilapp/Cecil/commit/d293559b8b548cc57a2f96a25b6a7200826fc43b)
- Update Item.php [`60bbd73`](https://github.com/Cecilapp/Cecil/commit/60bbd734352800d5dee767f713d09d6c68ac463c)
- Update Asset.php [`883a72c`](https://github.com/Cecilapp/Cecil/commit/883a72c21a5df77e45cc0fb8aaad49f9296c1455)
- docs: minor update of templates [`66c6df7`](https://github.com/Cecilapp/Cecil/commit/66c6df7324b60911bf04b634ede97288f0d1c875)
- docs: minor update [`011d089`](https://github.com/Cecilapp/Cecil/commit/011d089ecb09186bca6307b28e661169158ccbc3)
- docs: minor fix [`3bf87f9`](https://github.com/Cecilapp/Cecil/commit/3bf87f9953a91772b4a3940c78fd7c24897e0f11)
- chore: code style [`d5eac07`](https://github.com/Cecilapp/Cecil/commit/d5eac07e9f2be52e0f69b3eb3c042cc9787eb26d)
- chore: add webp to circleci installation [`18fcec3`](https://github.com/Cecilapp/Cecil/commit/18fcec357db1fadd3abd825b5f2f748e90b5bda6)
- docs: update html filter [`322fea3`](https://github.com/Cecilapp/Cecil/commit/322fea3d5b149d9d217517390b6e81c35150974f)
- Update README.md [`bb417b2`](https://github.com/Cecilapp/Cecil/commit/bb417b2a96725751d7979324016135d37725959d)
- chore: clean code [`ce9d221`](https://github.com/Cecilapp/Cecil/commit/ce9d221e3d54079ff66ab1010c2ff9b02afde5ff)
- docs: minor updates [`19ad91c`](https://github.com/Cecilapp/Cecil/commit/19ad91c8b14aed1de578f6b20190ee31bd7d9d3b)
- fix: locale path binding [`ae0e748`](https://github.com/Cecilapp/Cecil/commit/ae0e7487dbcf4b2d186736fd0d4a0b64607a8dcf)
- docs: minor fix [`ea17e91`](https://github.com/Cecilapp/Cecil/commit/ea17e91a31710e2e46d46564c3d87cbdc8727c74)
- Update Asset.php [`81ab0fb`](https://github.com/Cecilapp/Cecil/commit/81ab0fbfcb421519884270d1533fefd0b7f5d880)
- Update UnitTests.php [`34c319b`](https://github.com/Cecilapp/Cecil/commit/34c319b52644acbdbdce44354cab9a58cd8347fd)
- Update IntegrationTests.php [`e91ebef`](https://github.com/Cecilapp/Cecil/commit/e91ebef17dc06d504933a976c347bec992c37a63)
- Update page.netlify_redirects.twig [`19cfedc`](https://github.com/Cecilapp/Cecil/commit/19cfedc00be0067075bd820ad706029e37def5e1)
- fix: config file wrong path [`ac82247`](https://github.com/Cecilapp/Cecil/commit/ac82247aae9a193c3431f4efc9bc98a0ee1accc9)
- docs: minor update [`c1a75f0`](https://github.com/Cecilapp/Cecil/commit/c1a75f04523459dcfa6e7b8790840bac623986e0)
- fix: Variable $layout might not be defined [`17027f2`](https://github.com/Cecilapp/Cecil/commit/17027f2fbfd3b175678690fc0f6a321b1a188da0)
- fix: Layout str_replace() on PHP 8 [`2895f3e`](https://github.com/Cecilapp/Cecil/commit/2895f3e172a551e74aab8a85ed8ac6ad2b6e3017)
- chore: clean code [`63ecba7`](https://github.com/Cecilapp/Cecil/commit/63ecba7996adc5b81727edea7b777aa10e844557)
- fix: throw exception if cant get asset with/height [`ea0a398`](https://github.com/Cecilapp/Cecil/commit/ea0a3989a11643140b8ed8ba85a6f30f00d3066d)
- fix: check if asset is of type audio [`f311ab8`](https://github.com/Cecilapp/Cecil/commit/f311ab85fd93f47d1722e26c68381c20b842a0e7)
- chore: clean code [`40213aa`](https://github.com/Cecilapp/Cecil/commit/40213aa85c5a0ba8a071afb89b3853d012cdfc6d)
- docs: minor fix [`a73d575`](https://github.com/Cecilapp/Cecil/commit/a73d5752774c5ba3c6440cc15141a880bb1f802e)
- docs: fix tip note [`258f25d`](https://github.com/Cecilapp/Cecil/commit/258f25da3d0ac4a2782f3fddfc61868f0d822706)
- docs: testing tips block [`08cbaea`](https://github.com/Cecilapp/Cecil/commit/08cbaea2ba943fb0877ecf638163997f5bbc6b5a)
- Update README.md [`32430a1`](https://github.com/Cecilapp/Cecil/commit/32430a13a2cc8ac458bfd1da152d01e7073e4a28)
- Update 2-Content.md [`c5cefe5`](https://github.com/Cecilapp/Cecil/commit/c5cefe54c690024d7e01a47bd92f9b4252f38ec5)
- fix: fix deploy scripts [`0024b77`](https://github.com/Cecilapp/Cecil/commit/0024b77297d80482163fc95963b2581e29b07dbd)
- fix: files EOL [`b75816c`](https://github.com/Cecilapp/Cecil/commit/b75816c32166632ec5811e2f17b4e28b49405e13)
- Update GitHub workflows [`88f4c71`](https://github.com/Cecilapp/Cecil/commit/88f4c7191852102197bec213c4471f8f83aa4c71)
- Update .scrutinizer.yml [`56c3f7a`](https://github.com/Cecilapp/Cecil/commit/56c3f7a2089c0a3580221fa978fd22f957931365)
- Update .gitattributes [`9435637`](https://github.com/Cecilapp/Cecil/commit/9435637ea41ea0b57de3f972d4fbf64165e730cb)
- Update .gitattributes [`d9f2a12`](https://github.com/Cecilapp/Cecil/commit/d9f2a129f9e2758fe25672967ae0ded41eddf8d3)
- Update .gitattributes [`bbae626`](https://github.com/Cecilapp/Cecil/commit/bbae6261ce673775801a863f2e532b1cedb79c65)
- fix: must save asset in `html` filter [`25ea190`](https://github.com/Cecilapp/Cecil/commit/25ea1900d679ecac16d8d275e1963b2c339a340a)
- chore: clean code [`c0dc53a`](https://github.com/Cecilapp/Cecil/commit/c0dc53a1293c5ed7c3deb8637c65bafba5c128da)
- fix: minor fix of the live reload script [`ebf8a37`](https://github.com/Cecilapp/Cecil/commit/ebf8a377e6af2a8554853679baea11931d6dfb49)
- Update README.md [`1123ade`](https://github.com/Cecilapp/Cecil/commit/1123adec9bc26c540c3ef642a1ffa4fa029dd194)
- fix(server): reload browser on first build [`0fa54c4`](https://github.com/Cecilapp/Cecil/commit/0fa54c456e9dea1b5efd1c48f9f343c030899f68)
- fix: minor fix in docs [`d8ae6f0`](https://github.com/Cecilapp/Cecil/commit/d8ae6f0e5e77f081f19e7781237ebcdf6f23ddc5)
- fix: fixture CSS [`0e06641`](https://github.com/Cecilapp/Cecil/commit/0e066418c01e1c0cc02e1d866ab4aabe4c5372b2)
- docs: update deploy doc [`f9adfea`](https://github.com/Cecilapp/Cecil/commit/f9adfea68c3c0ac9fbc72a67efd3d2ac4a967615)
- Update .scrutinizer.yml [`782820e`](https://github.com/Cecilapp/Cecil/commit/782820e1114c7c812137f35ecd4d3f7ff971818c)
- Update GeneratorManager.php [`928da96`](https://github.com/Cecilapp/Cecil/commit/928da96fb46148ba2a83a8e18b9a2ebb957bacbf)
- Update Builder.php [`42edb83`](https://github.com/Cecilapp/Cecil/commit/42edb83981637d445b2b66b6c0e0df6535be9170)
- docs: minor update [`82ec6c3`](https://github.com/Cecilapp/Cecil/commit/82ec6c340b4672fe2f3770d76df2d1d64fc13e2f)
- docs: fix themes link [`afd1295`](https://github.com/Cecilapp/Cecil/commit/afd1295982443096288e137d616948ce1464bb63)
- chore: clean code [`935e4ce`](https://github.com/Cecilapp/Cecil/commit/935e4ce57fe703ff823d1f0765e7ba8cd140eb5e)
- fix: Atom XSL path [`2c72227`](https://github.com/Cecilapp/Cecil/commit/2c722276dbb0bca9d1f6459bfecff28322df004e)
- docs: minor fix [`2afb3f9`](https://github.com/Cecilapp/Cecil/commit/2afb3f92873b2e6642029760fd4f66aaecbabb4c)
- Update README.md [`f07b49a`](https://github.com/Cecilapp/Cecil/commit/f07b49a4d185848ff2d2f8d855883738d2307db1)
- Update README.md [`9095abc`](https://github.com/Cecilapp/Cecil/commit/9095abcc70c3b73d0317b3cf1a1b6f4ae5df3763)
- test: fix external body [`88cb755`](https://github.com/Cecilapp/Cecil/commit/88cb7551cfacb46b23169d97c0dd8cfd4da54e0b)
- chore: fix circleci config [`f1321cc`](https://github.com/Cecilapp/Cecil/commit/f1321cca7b3da34dae23176f7f6acf4ac85988b7)
- chore: update exception message [`8b8bea1`](https://github.com/Cecilapp/Cecil/commit/8b8bea1dde1511c7e50e034f10f709fc8cd96aa5)
- fix: image height when resize [`280f682`](https://github.com/Cecilapp/Cecil/commit/280f68290cae603862f12e13bc917d80ef415416)
- chore: clean code [`13dbff7`](https://github.com/Cecilapp/Cecil/commit/13dbff7dce82b48a901df59c85938715476aaa3c)
- docs: minor fix [`beb32c0`](https://github.com/Cecilapp/Cecil/commit/beb32c044ba4b5a0cfcc28f601d244a62b50cbae)
- Revert "chore: update circleci config" [`0a83ec4`](https://github.com/Cecilapp/Cecil/commit/0a83ec4b5c8eb7d51b3a004895526b4e19a118a5)
- chore: update circleci config [`46cc448`](https://github.com/Cecilapp/Cecil/commit/46cc4489f65a2df25ff45e6ad1d82604aa28ab8a)
- fix: checks config file(s) [`d3f2d3a`](https://github.com/Cecilapp/Cecil/commit/d3f2d3a56b1793ec64a4c0234ba3836d3a661024)
- fix: SVG detection [`258ecc6`](https://github.com/Cecilapp/Cecil/commit/258ecc6203021ccf9c706e3bbb4177ab06474b80)
- chore: clean code [`a0afe1f`](https://github.com/Cecilapp/Cecil/commit/a0afe1f1cc8a52170fd4a9cdd97d16de58b07e0f)
- chore: clean code [`8fbbd78`](https://github.com/Cecilapp/Cecil/commit/8fbbd780b4a7b3f1c334cfe034a415c6cd721bfe)
- docs: minor fix [`597408a`](https://github.com/Cecilapp/Cecil/commit/597408a768be0d7e4bb00029d11002625a2919b2)
- docs: fix default image quality (75) [`a096b58`](https://github.com/Cecilapp/Cecil/commit/a096b5846631d050971a24d43ae04a43249046f9)
- chore: clean code [`851057a`](https://github.com/Cecilapp/Cecil/commit/851057ac3b0558d52974365958d56bc84c333c7f)
- chore: clean code [`5970a06`](https://github.com/Cecilapp/Cecil/commit/5970a062e2f4eb5f92b4393b1ca585d1875fa83b)
- chore: clean code [`8b12b4f`](https://github.com/Cecilapp/Cecil/commit/8b12b4fd8ed84e3b48dd96eeea259624f5ad19a4)
- Update .auto-changelog [`ce395e6`](https://github.com/Cecilapp/Cecil/commit/ce395e6923499650d028793d54187843a2ab0127)
- Update .auto-changelog [`be58859`](https://github.com/Cecilapp/Cecil/commit/be5885957ce7b1ab65c7bf0d81b610c12d37833d)
- docs: fix body configuration [`bbb7843`](https://github.com/Cecilapp/Cecil/commit/bbb7843ef435b040d5ce4e150ef406e1f3b64461)
- Update page.html.twig [`ecc2109`](https://github.com/Cecilapp/Cecil/commit/ecc21092f600ea90d6d9e50c45e2822553a5d4ca)
- fix: remove remote image from example content [`80a0cf9`](https://github.com/Cecilapp/Cecil/commit/80a0cf9a9b81dc5648731d56a07fad1583693689)
- feat: add theme-color to default template [`6c32122`](https://github.com/Cecilapp/Cecil/commit/6c32122becccf3a34143b1d7ded344bd8af999d0)
- Update README.md [`fc9d21e`](https://github.com/Cecilapp/Cecil/commit/fc9d21ed4a08f508e449e99f271b27270c2cfb04)
- Update README.md [`682d066`](https://github.com/Cecilapp/Cecil/commit/682d066fe58687454f1dc74d589a628b37b23e95)
- Update README.md [`078910c`](https://github.com/Cecilapp/Cecil/commit/078910c53cff3fa4d7d40e3c94948405a6db10a3)
- docs: temp fix HTML minify [`5d6a48a`](https://github.com/Cecilapp/Cecil/commit/5d6a48a22546f63ebbc8e039b201bffb6eaa555b)
- Update 3-Templates.md [`66b9f08`](https://github.com/Cecilapp/Cecil/commit/66b9f085b21c460972435da2acc34cea85f1283c)
- docs: minor changes [`172eed8`](https://github.com/Cecilapp/Cecil/commit/172eed8abe7a4a7d0b86dcbc4e66048a30a5a2d4)
- Update README.md [`82f5ab6`](https://github.com/Cecilapp/Cecil/commit/82f5ab66a3c4c60373d43959cb03485db121268d)
- Update README.md [`80749c8`](https://github.com/Cecilapp/Cecil/commit/80749c809e3a3a4a0e546425d496e0ed12244d1d)
- fix: config log [`95fb2c8`](https://github.com/Cecilapp/Cecil/commit/95fb2c8ecd9ce6bc4a307a863aa5041c3e16f92f)
- Update 4-Configuration.md [`9d4f6dc`](https://github.com/Cecilapp/Cecil/commit/9d4f6dc6a8bd4635ffed16a0bd1b4fe177f53fb0)
- Update changelog-generator (1.5) [`4ad4274`](https://github.com/Cecilapp/Cecil/commit/4ad42740193f4402d6646fc8154d9c160d7e9dd4)
- Update 1-Quick Start.md [`e70e645`](https://github.com/Cecilapp/Cecil/commit/e70e645905cb8aa92e1e6cee9f83d21ffe0a0c2d)
- Update metatags.html.twig [`b98142b`](https://github.com/Cecilapp/Cecil/commit/b98142bf1db6052aec9829074f374a04a1c995be)
- feature: support custom image in metatags partial template [`e241d8c`](https://github.com/Cecilapp/Cecil/commit/e241d8cd3df43ce5cd63d8af34895be46f427a7f)
- Update .gitattributes [`eb58b1d`](https://github.com/Cecilapp/Cecil/commit/eb58b1dd8fbe8f23ac69edf1eb65c47e38964839)
- chore: update error message [`149009d`](https://github.com/Cecilapp/Cecil/commit/149009d867ef0dccb4f12516d1bb77524f8aa667)
- Update .auto-changelog [`b0c4262`](https://github.com/Cecilapp/Cecil/commit/b0c4262d252b214ddf3f16da7ef68fd34a6f5be0)
- chore: clean Exception message [`b206cf9`](https://github.com/Cecilapp/Cecil/commit/b206cf9d1f5d41e1a455f9ce6c4f94f12b400e12)
- Update changelog.yml [`346034e`](https://github.com/Cecilapp/Cecil/commit/346034eee7b90b33f7fadcaa19cb0eec3ade1e23)
- Update test.yml [`a02abde`](https://github.com/Cecilapp/Cecil/commit/a02abde9c6507ce2055f37d9af3f9c2acf282b6e)
- Update test.yml [`f13c3f2`](https://github.com/Cecilapp/Cecil/commit/f13c3f240837039b3b114dd418a3850af293011b)
- Update cecil-build.sh [`b86fdb1`](https://github.com/Cecilapp/Cecil/commit/b86fdb15d97b84e63fcd16a4cf28cc3272c9a2d3)
- chore: force EOL LF [`d1f3eaa`](https://github.com/Cecilapp/Cecil/commit/d1f3eaa488af92105a3c952b99fbd0374e00ef76)
- chore: try to add WebP to Scrutinizer config [`3b2fc08`](https://github.com/Cecilapp/Cecil/commit/3b2fc08b96120c7229cf8babea62fb041d65a1db)
- chore: remove `clean` alias [`2a0a09f`](https://github.com/Cecilapp/Cecil/commit/2a0a09f21c3363132032660a03bd0119afa5fc22)
- doc: minor fix [`ef82823`](https://github.com/Cecilapp/Cecil/commit/ef828237717b7d81f333a52edab42ff91d6cd326)
- fix: force slash in case of remote assets [`2518677`](https://github.com/Cecilapp/Cecil/commit/251867761b920049d6b3ff9568844fcd2c22c986)
- Create cecil-cli-demo.gif [`7c9b734`](https://github.com/Cecilapp/Cecil/commit/7c9b734d949b79b6b381e448b4c1229e430fdd1f)
- Update cecil-demo.mp4 [`6ed8fb9`](https://github.com/Cecilapp/Cecil/commit/6ed8fb94a8bd438a53e3a7f40c091e993d794677)
- Update cecil-demo.gif [`5122207`](https://github.com/Cecilapp/Cecil/commit/512220767bcd6b1d34c7bfd78fe1385428157d7f)
- Delete cecil-demo.png [`ab73b37`](https://github.com/Cecilapp/Cecil/commit/ab73b37ff6502267f3da95f791d7c2008cd993ac)
- chore: compress GIF demo [`85bedf4`](https://github.com/Cecilapp/Cecil/commit/85bedf42f2b3420d6009251e040df551ff9285bd)

#### [6.0.0-beta.5](https://github.com/Cecilapp/Cecil/compare/6.0.0-beta.4...6.0.0-beta.5)

> 31 January 2022

- Update branch 6 from master [`#1291`](https://github.com/Cecilapp/Cecil/pull/1291)

#### [6.0.0-beta.4](https://github.com/Cecilapp/Cecil/compare/6.0.0-beta.3...6.0.0-beta.4)

> 1 January 2022

- fix: self-update strategy [`#1272`](https://github.com/Cecilapp/Cecil/pull/1272)
- fix: checks if Twig menu is defined [`#1265`](https://github.com/Cecilapp/Cecil/pull/1265)
- fix: YAML converter error handling [`#1264`](https://github.com/Cecilapp/Cecil/pull/1264)
- docs: update deploy recipes [`b6bd0be`](https://github.com/Cecilapp/Cecil/commit/b6bd0bea6172417cc266067eb5d265b86dfec7fb)
- Create cecil-build.sh [`4e58773`](https://github.com/Cecilapp/Cecil/commit/4e58773cf325fc9fa01eff40abcd8be95ab34b90)
- Update deps [`9ea8ada`](https://github.com/Cecilapp/Cecil/commit/9ea8ada25a61c228209b691a85116e0d10e877dd)
- Update 2-Content.md [`e1755e0`](https://github.com/Cecilapp/Cecil/commit/e1755e0193a8bb11435e57e6f7a5dc8b34e648f9)
- Update cecil-build.sh [`7629836`](https://github.com/Cecilapp/Cecil/commit/7629836fe3fb14eed9d4d6c3ae6a615222ac8441)
- doc: add Surge to deploy recipes [`41df0e7`](https://github.com/Cecilapp/Cecil/commit/41df0e709763108df974b1f49b2310b5492f21bf)
- docs: fix deploy Netlify recipe [`bada0f5`](https://github.com/Cecilapp/Cecil/commit/bada0f511eae3b209bf754f84ac7e2a451ce2f02)
- Update cecil-build.sh [`c268131`](https://github.com/Cecilapp/Cecil/commit/c2681313c8b233026544e145667fcc82db6eb84d)
- Update .auto-changelog [`7e4048b`](https://github.com/Cecilapp/Cecil/commit/7e4048bc45eb8869ed45b5eea7500a5ae276ea4c)
- Update changelog.yml [`8a77acf`](https://github.com/Cecilapp/Cecil/commit/8a77acfda77bc0bf9eadd6a68db323e1e6d6df59)
- Update cecil-build.sh [`3e3f26b`](https://github.com/Cecilapp/Cecil/commit/3e3f26b7f96d69f6bbb96c290be32324bf0148b7)
- Update cecil-build.sh [`d4a02d6`](https://github.com/Cecilapp/Cecil/commit/d4a02d66036ebc139e26f5161d0896a9930aa8ae)
- Update cecil-build.sh [`9df2e90`](https://github.com/Cecilapp/Cecil/commit/9df2e90868e007dd889c45576f7dd75feda99fef)
- Update README.md [`ca893e7`](https://github.com/Cecilapp/Cecil/commit/ca893e78862528eda9b241b9ffcff215df2d900f)
- Update docs.yml [`1f36d8a`](https://github.com/Cecilapp/Cecil/commit/1f36d8a8ee226e4347f5eca8f3a9f4dd2f6c84c2)
- Update changelog.yml [`22bc065`](https://github.com/Cecilapp/Cecil/commit/22bc065f14d28902bab5371fd3045591a8104e53)
- Update cecil-build.sh [`4baa0ee`](https://github.com/Cecilapp/Cecil/commit/4baa0ee2158cbb2520b67ad18922688a7b6230a1)
- Update cecil-build.sh [`2363d61`](https://github.com/Cecilapp/Cecil/commit/2363d613dd7f342909db77461ca33154ba8352cd)
- fix: remove addcslashes [`48a3969`](https://github.com/Cecilapp/Cecil/commit/48a39698d1bc7d6004d576c9f75c471a58b715a4)

#### [6.0.0-beta.3](https://github.com/Cecilapp/Cecil/compare/6.0.0-beta.2...6.0.0-beta.3)

> 1 January 2022

- PHP 8.1 compatibility [`#1271`](https://github.com/Cecilapp/Cecil/pull/1271)
- Update deps [`d7c64dc`](https://github.com/Cecilapp/Cecil/commit/d7c64dc6b49d9b531488e64d0ed72a54206272d4)

#### [6.0.0-beta.2](https://github.com/Cecilapp/Cecil/compare/6.0.0-beta.1...6.0.0-beta.2)

> 24 December 2021

- Drop support for PHP 7.1, 7.2, 7.3 and add support for PHP 8.1 [`#1262`](https://github.com/Cecilapp/Cecil/pull/1262)
- fix: set `textdomain` (l10n) [`#1261`](https://github.com/Cecilapp/Cecil/pull/1261)
- chore: update deps [`5be08b0`](https://github.com/Cecilapp/Cecil/commit/5be08b0102f411e4ebd695c7cb9f058196c8b2b0)
- chore: add debug messages [`f64918d`](https://github.com/Cecilapp/Cecil/commit/f64918d78cd08fbc636762b29c4e6816f4a8fc0f)
- Update release.yml [`5d69c27`](https://github.com/Cecilapp/Cecil/commit/5d69c27b5a145ae157abb8380c44a823272b5267)

#### [6.0.0-beta.1](https://github.com/Cecilapp/Cecil/compare/5.104.3...6.0.0-beta.1)

> 21 December 2021

- Drop support for PHP 7.1 and 7.2 + add support for PHP 8.1 [`9dd4f71`](https://github.com/Cecilapp/Cecil/commit/9dd4f718813b298ad4fa07252bb0ad52c03b2888)
- PHP 7.4 compatibility [`e961caf`](https://github.com/Cecilapp/Cecil/commit/e961caf75429a261f38b0f3198a3dc89f665cef6)
- test: update PHPUnit config file [`cbeeeb3`](https://github.com/Cecilapp/Cecil/commit/cbeeeb316663a315675ee7bbf5409fa4320b8951)
- Update config.yml [`bf4c8ad`](https://github.com/Cecilapp/Cecil/commit/bf4c8ad3cbb7bd06eeba41d1a5dda7d26ebb0a94)
- test: PHP 8.1 [`70c2075`](https://github.com/Cecilapp/Cecil/commit/70c207557619f0cfdbf28bce8c0a4187a647489a)
- 6.x-dev [`7dcd548`](https://github.com/Cecilapp/Cecil/commit/7dcd5487464a0d7ea0d1947f78dc2c4527247f07)
- Composer require PHP 7.4+ [`7fe4ce6`](https://github.com/Cecilapp/Cecil/commit/7fe4ce6dc6bef570060f89e2a00312fbdd032ccf)
- Update config.yml [`2d8452d`](https://github.com/Cecilapp/Cecil/commit/2d8452dccdd181449a8d78726369a681f49de8dd)
- Update config.yml [`5e9e474`](https://github.com/Cecilapp/Cecil/commit/5e9e474d9203fe0cf51877dc7cedc79eb59e0c6a)
- Update config.yml [`8275f6c`](https://github.com/Cecilapp/Cecil/commit/8275f6ceca24acd36abe95ecc5544d316de12394)
- Update Site.php [`0e8fdb8`](https://github.com/Cecilapp/Cecil/commit/0e8fdb8be8bb032f014bd57e699ea900d832635c)
- Update config.yml [`c962ff3`](https://github.com/Cecilapp/Cecil/commit/c962ff3e29f75b3daecea5b1c7891a70a78759f2)
- test: ignore empty extracted variables [`ce929a4`](https://github.com/Cecilapp/Cecil/commit/ce929a4dd3b255abac132b95f2159af38fa21b62)
- Update Collection.php [`3be3030`](https://github.com/Cecilapp/Cecil/commit/3be3030306d0e2024249e6603562fc9eeff2057d)
- Update cecil [`0c54349`](https://github.com/Cecilapp/Cecil/commit/0c54349a6dbab28d898f79fd34bcde8a007d7a2f)
- Update .scrutinizer.yml [`f48f264`](https://github.com/Cecilapp/Cecil/commit/f48f264550af3fb140ecdc4de08553195d1087ee)
- Update config.yml [`fae68b4`](https://github.com/Cecilapp/Cecil/commit/fae68b40f1c3c1cecad130a25e2762a4f72193fe)
- test: drop PHP 7.1, 7.2 and 7.3 [`94064ed`](https://github.com/Cecilapp/Cecil/commit/94064eda4dd19d16e875c205aee3b22de7b1ae27)
- Update release.yml [`6d08a18`](https://github.com/Cecilapp/Cecil/commit/6d08a1885e76e7e71f9dfd2b0ded74a9f55a7f1e)

#### [5.104.3](https://github.com/Cecilapp/Cecil/compare/5.104.2...5.104.3)

> 4 August 2022

- fix: default media attributes [`#1429`](https://github.com/Cecilapp/Cecil/pull/1429)
- chore: update deps [`5160ad9`](https://github.com/Cecilapp/Cecil/commit/5160ad9fb507fde33f71ea927fe2c16fd1dba9fc)
- chore: update deps [`bd27966`](https://github.com/Cecilapp/Cecil/commit/bd2796673040ae7bbb83ccbc0e0f109e2082b5ba)
- Test PHP 8.1 [`4ec5870`](https://github.com/Cecilapp/Cecil/commit/4ec5870b26c95f41cc68fb662255c8137a1c65ac)
- fix: explicit PHP supported versions [`9dce81f`](https://github.com/Cecilapp/Cecil/commit/9dce81f20b2159b2cf3a2a5f2cf4cc02612b4245)
- Update cecil-build.sh [`b86fdb1`](https://github.com/Cecilapp/Cecil/commit/b86fdb15d97b84e63fcd16a4cf28cc3272c9a2d3)

#### [5.104.2](https://github.com/Cecilapp/Cecil/compare/5.104.1...5.104.2)

> 23 July 2022

- fix: do not ignore dot files [`#1420`](https://github.com/Cecilapp/Cecil/pull/1420)
- fix: feed XSLT DOM structure [`08c9526`](https://github.com/Cecilapp/Cecil/commit/08c95266811b6f85857b183b9444da23fc246ee9)

#### [5.104.1](https://github.com/Cecilapp/Cecil/compare/5.104.0...5.104.1)

> 4 July 2022

- fix: config check [`#1418`](https://github.com/Cecilapp/Cecil/pull/1418)

#### [5.104.0](https://github.com/Cecilapp/Cecil/compare/5.103.3...5.104.0)

> 4 July 2022

- feat: XSLT template for RSS feed [`#1417`](https://github.com/Cecilapp/Cecil/pull/1417)
- docs: minor fix [`f51e783`](https://github.com/Cecilapp/Cecil/commit/f51e7835ca507b31f112246f9e4306ccd69e8fa2)

#### [5.103.3](https://github.com/Cecilapp/Cecil/compare/5.103.2...5.103.3)

> 1 July 2022

- fix: Markdown Note block CSS class [`#1416`](https://github.com/Cecilapp/Cecil/pull/1416)
- docs: update of configuration [`ed22610`](https://github.com/Cecilapp/Cecil/commit/ed226105721ececac9492590424142a593b82b31)
- docs: minor updates [`ed4ceb8`](https://github.com/Cecilapp/Cecil/commit/ed4ceb8650fba1aa3d6486afda8ab15843bfd5b7)
- docs: minor update [`8580ccf`](https://github.com/Cecilapp/Cecil/commit/8580ccf051f6a6acda1c63fbcbcf895745452e33)
- docs: minor update of templates [`66c6df7`](https://github.com/Cecilapp/Cecil/commit/66c6df7324b60911bf04b634ede97288f0d1c875)
- docs: minor updates [`19ad91c`](https://github.com/Cecilapp/Cecil/commit/19ad91c8b14aed1de578f6b20190ee31bd7d9d3b)
- docs: minor update [`82ec6c3`](https://github.com/Cecilapp/Cecil/commit/82ec6c340b4672fe2f3770d76df2d1d64fc13e2f)
- docs: fix themes link [`afd1295`](https://github.com/Cecilapp/Cecil/commit/afd1295982443096288e137d616948ce1464bb63)

#### [5.103.2](https://github.com/Cecilapp/Cecil/compare/5.103.1...5.103.2)

> 29 June 2022

- chore: update deps [`35ef7c7`](https://github.com/Cecilapp/Cecil/commit/35ef7c7cb03539c907cba34b39e6a83d92548276)
- docs: more details about output formats [`991306a`](https://github.com/Cecilapp/Cecil/commit/991306abc8980399cce6858705ba2464412dcf58)
- fix: format/suffix -&gt; format/filename [`d3c76b1`](https://github.com/Cecilapp/Cecil/commit/d3c76b1b8b334ea105523e95fa977563c27465b5)
- chore: clean code [`935e4ce`](https://github.com/Cecilapp/Cecil/commit/935e4ce57fe703ff823d1f0765e7ba8cd140eb5e)

#### [5.103.1](https://github.com/Cecilapp/Cecil/compare/5.103.0...5.103.1)

> 29 June 2022

- chore: update Atom XSLT CSS [`3c4268e`](https://github.com/Cecilapp/Cecil/commit/3c4268e8cdb943ef4481423e926c067093a2879b)
- fix: server router content types [`5cdf692`](https://github.com/Cecilapp/Cecil/commit/5cdf69258f2425a85e46e572dc8a1b0747bd72a6)
- fix: config file wrong path [`ac82247`](https://github.com/Cecilapp/Cecil/commit/ac82247aae9a193c3431f4efc9bc98a0ee1accc9)
- fix: Atom XSL path [`2c72227`](https://github.com/Cecilapp/Cecil/commit/2c722276dbb0bca9d1f6459bfecff28322df004e)

#### [5.103.0](https://github.com/Cecilapp/Cecil/compare/5.102.2...5.103.0)

> 27 June 2022

- feat: add Atom feed XSLT stylesheet [`#1412`](https://github.com/Cecilapp/Cecil/pull/1412)

#### [5.102.2](https://github.com/Cecilapp/Cecil/compare/5.102.1...5.102.2)

> 25 June 2022

- fix: markdown link [`#1411`](https://github.com/Cecilapp/Cecil/pull/1411)

#### [5.102.1](https://github.com/Cecilapp/Cecil/compare/5.102.0...5.102.1)

> 22 June 2022

- fix: checks if `baseurl` configuration is empty [`#1410`](https://github.com/Cecilapp/Cecil/pull/1410)
- Apply fixes from StyleCI [`#1409`](https://github.com/Cecilapp/Cecil/pull/1409)
- docs: enhancements [`dfec0d2`](https://github.com/Cecilapp/Cecil/commit/dfec0d2b75842d4282fc686d22dedf144e4ef398)
- docs: minor update [`4855173`](https://github.com/Cecilapp/Cecil/commit/485517368155e68717a7ee35cb8d7953a550370a)
- chore: update deps [`dce57d2`](https://github.com/Cecilapp/Cecil/commit/dce57d21e6e9ca5976b45d990e15ae102e96e4b2)
- docs: update audio and video section [`9ebd27e`](https://github.com/Cecilapp/Cecil/commit/9ebd27e1c80fa7d578f78c657c1789db78d9d8ae)
- docs: minor update [`f253b8b`](https://github.com/Cecilapp/Cecil/commit/f253b8b5b605743e1d0fe45fa3d3f34549bc1bc2)
- docs: minor update [`36fc733`](https://github.com/Cecilapp/Cecil/commit/36fc7332fe01e3bd4af6b8f19faa1cad4a9cddf4)
- docs: minor fix [`64351b5`](https://github.com/Cecilapp/Cecil/commit/64351b501f379ade17114e4a1cdb310f8617287f)
- chore: enables notes by default [`fe68a0d`](https://github.com/Cecilapp/Cecil/commit/fe68a0d3c4a83ac69fd6d422a50777b7cdffc41e)
- docs: minor update [`011d089`](https://github.com/Cecilapp/Cecil/commit/011d089ecb09186bca6307b28e661169158ccbc3)
- docs: minor fix [`3bf87f9`](https://github.com/Cecilapp/Cecil/commit/3bf87f9953a91772b4a3940c78fd7c24897e0f11)
- docs: minor update [`c1a75f0`](https://github.com/Cecilapp/Cecil/commit/c1a75f04523459dcfa6e7b8790840bac623986e0)
- docs: minor fix [`2afb3f9`](https://github.com/Cecilapp/Cecil/commit/2afb3f92873b2e6642029760fd4f66aaecbabb4c)

#### [5.102.0](https://github.com/Cecilapp/Cecil/compare/5.101.2...5.102.0)

> 18 June 2022

- feat: Audio and video media support in Markdown [`#1403`](https://github.com/Cecilapp/Cecil/pull/1403)
- chore: clean Markdown parser code [`#1402`](https://github.com/Cecilapp/Cecil/pull/1402)
- chore: update deps [`342fbfc`](https://github.com/Cecilapp/Cecil/commit/342fbfcd4e96c1b58b3723967abd796129d8f727)
- chore: update deps [`d6df405`](https://github.com/Cecilapp/Cecil/commit/d6df405ff593268b3a5c25ebf8dc3e5dacaac53b)
- fix: do not convert a WebP to WebP [`d293559`](https://github.com/Cecilapp/Cecil/commit/d293559b8b548cc57a2f96a25b6a7200826fc43b)

#### [5.101.2](https://github.com/Cecilapp/Cecil/compare/5.101.1...5.101.2)

> 10 June 2022

- fix: catch exception if WebP is not installed [`#1400`](https://github.com/Cecilapp/Cecil/pull/1400)
- docs: minor fix [`f29a923`](https://github.com/Cecilapp/Cecil/commit/f29a923706e3f3da2732cfbfc9cccba4bd01817c)

#### [5.101.1](https://github.com/Cecilapp/Cecil/compare/5.101.0...5.101.1)

> 7 June 2022

- fix: create empty pages collection [`#1398`](https://github.com/Cecilapp/Cecil/pull/1398)
- Update 2-Content.md [`6a33165`](https://github.com/Cecilapp/Cecil/commit/6a33165c4225f9208c5bd910ce6e1065df480dce)

#### [5.101.0](https://github.com/Cecilapp/Cecil/compare/5.100.0...5.101.0)

> 6 June 2022

- feat: code highlight in Markdown [`#1330`](https://github.com/Cecilapp/Cecil/pull/1330)
- fix: serve timeout to 2x60s [`#1315`](https://github.com/Cecilapp/Cecil/pull/1315)

#### [5.100.0](https://github.com/Cecilapp/Cecil/compare/5.99.0...5.100.0)

> 5 June 2022

- feat: template filter `yaml_parse` [`#1397`](https://github.com/Cecilapp/Cecil/pull/1397)
- chore: add json_decode filter fixture and test [`eb1e8b4`](https://github.com/Cecilapp/Cecil/commit/eb1e8b4bc56018a70112f56166fd84a4b7492d26)

#### [5.99.0](https://github.com/Cecilapp/Cecil/compare/5.98.3...5.99.0)

> 3 June 2022

- feat: Get a page in template with `site.page('id')` [`#1396`](https://github.com/Cecilapp/Cecil/pull/1396)
- Apply fixes from StyleCI [`#1395`](https://github.com/Cecilapp/Cecil/pull/1395)
- chore: code enhancement [`#1394`](https://github.com/Cecilapp/Cecil/pull/1394)
- chore: update language [`739ec02`](https://github.com/Cecilapp/Cecil/commit/739ec02f9e54a3437b6e1689d1adffc63a2d466b)
- chore: update deps [`3996a4b`](https://github.com/Cecilapp/Cecil/commit/3996a4bded990182ef47425550622496f270ba3e)
- chore: code style [`d5eac07`](https://github.com/Cecilapp/Cecil/commit/d5eac07e9f2be52e0f69b3eb3c042cc9787eb26d)

#### [5.98.3](https://github.com/Cecilapp/Cecil/compare/5.98.2...5.98.3)

> 28 May 2022

- chore: composer normalize [`47a03c2`](https://github.com/Cecilapp/Cecil/commit/47a03c2e8b5ce6846463adabbb07a9d63c2b5044)
- Revert "Update CHANGELOG" [`8210f56`](https://github.com/Cecilapp/Cecil/commit/8210f56cca825cb66d6a2c787a8c10d0e09689fc)
- chore: Better Asset handling error message [`e17f47c`](https://github.com/Cecilapp/Cecil/commit/e17f47c3e3c58268bd27caad0434b1940c332692)
- Update .gitattributes [`9435637`](https://github.com/Cecilapp/Cecil/commit/9435637ea41ea0b57de3f972d4fbf64165e730cb)
- Update .gitattributes [`d9f2a12`](https://github.com/Cecilapp/Cecil/commit/d9f2a129f9e2758fe25672967ae0ded41eddf8d3)
- Update .gitattributes [`bbae626`](https://github.com/Cecilapp/Cecil/commit/bbae6261ce673775801a863f2e532b1cedb79c65)
- chore: force EOL LF [`d1f3eaa`](https://github.com/Cecilapp/Cecil/commit/d1f3eaa488af92105a3c952b99fbd0374e00ef76)

#### [5.98.2](https://github.com/Cecilapp/Cecil/compare/5.98.1...5.98.2)

> 28 May 2022

- fix: Asset image correct width [`#1393`](https://github.com/Cecilapp/Cecil/pull/1393)
- chore: code quality [`#1388`](https://github.com/Cecilapp/Cecil/pull/1388)
- chore: update deps [`ef462b3`](https://github.com/Cecilapp/Cecil/commit/ef462b3ad3aecb7c9f93c1154fca80e62e7780ae)
- Update README.md [`f07b49a`](https://github.com/Cecilapp/Cecil/commit/f07b49a4d185848ff2d2f8d855883738d2307db1)
- Update README.md [`9095abc`](https://github.com/Cecilapp/Cecil/commit/9095abcc70c3b73d0317b3cf1a1b6f4ae5df3763)
- Create cecil-cli-demo.gif [`7c9b734`](https://github.com/Cecilapp/Cecil/commit/7c9b734d949b79b6b381e448b4c1229e430fdd1f)

#### [5.98.1](https://github.com/Cecilapp/Cecil/compare/5.98.0...5.98.1)

> 24 May 2022

- chore: fix WebP configuration of Scrutinizer config [`#1387`](https://github.com/Cecilapp/Cecil/pull/1387)
- Apply fixes from StyleCI [`#1386`](https://github.com/Cecilapp/Cecil/pull/1386)
- chore: cleaning tests fixtures [`fff33d5`](https://github.com/Cecilapp/Cecil/commit/fff33d5d4560dc1a867b2a7739271358b61ca2dd)
- fix: remote asset handling [`56cdf1c`](https://github.com/Cecilapp/Cecil/commit/56cdf1c377b78deb993de5bc847fbc614cdef194)
- chore: update fixtures [`fc377d4`](https://github.com/Cecilapp/Cecil/commit/fc377d446e1d838c703a889d1590ce3fe69e077c)
- tests: add images fixtures and cases [`2c9fef6`](https://github.com/Cecilapp/Cecil/commit/2c9fef6b45f781ffd5a58c95b7a96c0701dd97ba)
- chore: clean code [`cc346b1`](https://github.com/Cecilapp/Cecil/commit/cc346b1cc2410b840597b6f5d1f73daf6cd357c8)
- tests: add Markdown fixtures [`0af1d41`](https://github.com/Cecilapp/Cecil/commit/0af1d41177ca9532de90fee6fa6e3b621a89bdee)
- chore: update deps [`812d72b`](https://github.com/Cecilapp/Cecil/commit/812d72bc90a3861c2f0f9c448c2d9e42c11bc513)
- chore: add webp to circleci installation [`18fcec3`](https://github.com/Cecilapp/Cecil/commit/18fcec357db1fadd3abd825b5f2f748e90b5bda6)
- test: fix external body [`88cb755`](https://github.com/Cecilapp/Cecil/commit/88cb7551cfacb46b23169d97c0dd8cfd4da54e0b)
- chore: fix circleci config [`f1321cc`](https://github.com/Cecilapp/Cecil/commit/f1321cca7b3da34dae23176f7f6acf4ac85988b7)
- chore: update exception message [`8b8bea1`](https://github.com/Cecilapp/Cecil/commit/8b8bea1dde1511c7e50e034f10f709fc8cd96aa5)
- fix: image height when resize [`280f682`](https://github.com/Cecilapp/Cecil/commit/280f68290cae603862f12e13bc917d80ef415416)
- chore: try to add WebP to Scrutinizer config [`3b2fc08`](https://github.com/Cecilapp/Cecil/commit/3b2fc08b96120c7229cf8babea62fb041d65a1db)

#### [5.98.0](https://github.com/Cecilapp/Cecil/compare/5.97.0...5.98.0)

> 24 May 2022

- feat: exclude dir/path/files in content [`#1385`](https://github.com/Cecilapp/Cecil/pull/1385)
- chore: clean code [`13dbff7`](https://github.com/Cecilapp/Cecil/commit/13dbff7dce82b48a901df59c85938715476aaa3c)
- docs: minor fix [`beb32c0`](https://github.com/Cecilapp/Cecil/commit/beb32c044ba4b5a0cfcc28f601d244a62b50cbae)

#### [5.97.0](https://github.com/Cecilapp/Cecil/compare/5.96.6...5.97.0)

> 23 May 2022

- feat: inline "insert" markdown [`#1384`](https://github.com/Cecilapp/Cecil/pull/1384)

#### [5.96.6](https://github.com/Cecilapp/Cecil/compare/5.96.5...5.96.6)

> 23 May 2022

- fix: remove footnotes in excerpt [`#1382`](https://github.com/Cecilapp/Cecil/pull/1382)
- chore: update deps [`699ffa1`](https://github.com/Cecilapp/Cecil/commit/699ffa1287620e900dc66022efc33819261b2390)
- Revert "chore: update circleci config" [`0a83ec4`](https://github.com/Cecilapp/Cecil/commit/0a83ec4b5c8eb7d51b3a004895526b4e19a118a5)
- chore: update circleci config [`46cc448`](https://github.com/Cecilapp/Cecil/commit/46cc4489f65a2df25ff45e6ad1d82604aa28ab8a)

#### [5.96.5](https://github.com/Cecilapp/Cecil/compare/5.96.4...5.96.5)

> 21 May 2022

- docs: update charts [`817e2ed`](https://github.com/Cecilapp/Cecil/commit/817e2ed7a55e3d9c0244a8bb70968e196e3f9df8)
- fix: checks config file(s) [`d3f2d3a`](https://github.com/Cecilapp/Cecil/commit/d3f2d3a56b1793ec64a4c0234ba3836d3a661024)

#### [5.96.4](https://github.com/Cecilapp/Cecil/compare/5.96.3...5.96.4)

> 16 May 2022

- Apply fixes from StyleCI [`#1377`](https://github.com/Cecilapp/Cecil/pull/1377)
- Apply fixes from StyleCI [`#1376`](https://github.com/Cecilapp/Cecil/pull/1376)
- chore: update comments [`f5395c4`](https://github.com/Cecilapp/Cecil/commit/f5395c4a3f17c19f8a65ee940756fefec452ea64)
- chore: code strict_types [`2af3b9e`](https://github.com/Cecilapp/Cecil/commit/2af3b9e05e5dd70e19271f14916191cb9d43bfb9)
- chore: update deps [`d6c3093`](https://github.com/Cecilapp/Cecil/commit/d6c309338d27b9bdd0e3e55d6e6c8b3451c9cef3)
- fix: locale path binding [`ae0e748`](https://github.com/Cecilapp/Cecil/commit/ae0e7487dbcf4b2d186736fd0d4a0b64607a8dcf)
- fix: Variable $layout might not be defined [`17027f2`](https://github.com/Cecilapp/Cecil/commit/17027f2fbfd3b175678690fc0f6a321b1a188da0)
- fix: Layout str_replace() on PHP 8 [`2895f3e`](https://github.com/Cecilapp/Cecil/commit/2895f3e172a551e74aab8a85ed8ac6ad2b6e3017)
- fix: SVG detection [`258ecc6`](https://github.com/Cecilapp/Cecil/commit/258ecc6203021ccf9c706e3bbb4177ab06474b80)
- chore: clean code [`a0afe1f`](https://github.com/Cecilapp/Cecil/commit/a0afe1f1cc8a52170fd4a9cdd97d16de58b07e0f)

#### [5.96.3](https://github.com/Cecilapp/Cecil/compare/5.96.2...5.96.3)

> 13 May 2022

- fix: asset images optimization [`#1375`](https://github.com/Cecilapp/Cecil/pull/1375)
- chore: sprintf() -&gt; \sprintf() [`1db773b`](https://github.com/Cecilapp/Cecil/commit/1db773bd23e9f2e2f1e9ebfd91aca89810afd69e)
- chore: code comments [`5de2d85`](https://github.com/Cecilapp/Cecil/commit/5de2d854742f4a48016afb31669452f374d38eaa)
- chore: clean code [`afc93a9`](https://github.com/Cecilapp/Cecil/commit/afc93a95025acf5448e7f7cfada65fc096e6c141)
- fix: cache files extension (.ser) [`c7d5d08`](https://github.com/Cecilapp/Cecil/commit/c7d5d083f0062c97a0369e27704f77accdb302a8)
- chore: clean code [`8fbbd78`](https://github.com/Cecilapp/Cecil/commit/8fbbd780b4a7b3f1c334cfe034a415c6cd721bfe)

#### [5.96.2](https://github.com/Cecilapp/Cecil/compare/5.96.1...5.96.2)

> 12 May 2022

- fix: Assets resize [`#1374`](https://github.com/Cecilapp/Cecil/pull/1374)

#### [5.96.1](https://github.com/Cecilapp/Cecil/compare/5.96.0...5.96.1)

> 11 May 2022

- fix: Optimize assets on save() [`#1372`](https://github.com/Cecilapp/Cecil/pull/1372)

#### [5.96.0](https://github.com/Cecilapp/Cecil/compare/5.95.0...5.96.0)

> 8 May 2022

- feat: Define responsive images widths [`#1371`](https://github.com/Cecilapp/Cecil/pull/1371)

#### [5.95.0](https://github.com/Cecilapp/Cecil/compare/5.94.0...5.95.0)

> 29 April 2022

- feat: Converts variables to boolean [`#1367`](https://github.com/Cecilapp/Cecil/pull/1367)

#### [5.94.0](https://github.com/Cecilapp/Cecil/compare/5.93.3...5.94.0)

> 29 April 2022

- feat: schedule pages publication [`#1369`](https://github.com/Cecilapp/Cecil/pull/1369)
- chore: update deps [`0bbb905`](https://github.com/Cecilapp/Cecil/commit/0bbb90509fa34552ce047c3f4bbb2bdf87dd984d)

#### [5.93.3](https://github.com/Cecilapp/Cecil/compare/5.93.2...5.93.3)

> 26 April 2022

- chore: clean code [`d18aa7f`](https://github.com/Cecilapp/Cecil/commit/d18aa7f2fa422ea26900e0297a98d1833a3131ac)
- chore: update deps [`2311d94`](https://github.com/Cecilapp/Cecil/commit/2311d9483f1e8aa5ab35b0da55b4608eef6060b8)
- fix: run taxonomies step only if necessary [`41bd97e`](https://github.com/Cecilapp/Cecil/commit/41bd97ef2bb3ab62b4ed1f720e8797f077c39263)
- chore: clean code [`63ecba7`](https://github.com/Cecilapp/Cecil/commit/63ecba7996adc5b81727edea7b777aa10e844557)

#### [5.93.2](https://github.com/Cecilapp/Cecil/compare/5.93.1...5.93.2)

> 24 April 2022

- fix: do not set a default baseline [`#1359`](https://github.com/Cecilapp/Cecil/pull/1359)
- fix: set timezone only if exists in config [`#1358`](https://github.com/Cecilapp/Cecil/pull/1358)

#### [5.93.1](https://github.com/Cecilapp/Cecil/compare/5.93.0...5.93.1)

> 22 April 2022

- fix: must save asset in `html` filter [`25ea190`](https://github.com/Cecilapp/Cecil/commit/25ea1900d679ecac16d8d275e1963b2c339a340a)
- chore: clean code [`c0dc53a`](https://github.com/Cecilapp/Cecil/commit/c0dc53a1293c5ed7c3deb8637c65bafba5c128da)

#### [5.93.0](https://github.com/Cecilapp/Cecil/compare/5.92.2...5.93.0)

> 22 April 2022

- feat: new `hex_to_rgb` filter [`#1357`](https://github.com/Cecilapp/Cecil/pull/1357)
- docs: update `html` filter [`2c77839`](https://github.com/Cecilapp/Cecil/commit/2c778399213a1d6a0f9578f9569d7cd24ea455c0)
- docs: minor fix [`597408a`](https://github.com/Cecilapp/Cecil/commit/597408a768be0d7e4bb00029d11002625a2919b2)

#### [5.92.2](https://github.com/Cecilapp/Cecil/compare/5.92.1...5.92.2)

> 14 April 2022

- fix: new:site command questions [`1384a6c`](https://github.com/Cecilapp/Cecil/commit/1384a6cfb592651e554ebf8fa13117fb4c06cde4)

#### [5.92.1](https://github.com/Cecilapp/Cecil/compare/5.92.0...5.92.1)

> 13 April 2022

- fix: Structured data navigation item description [`#1354`](https://github.com/Cecilapp/Cecil/pull/1354)
- fix: asset path should not be empty [`#1353`](https://github.com/Cecilapp/Cecil/pull/1353)
- fix: WebP optimization quality [`#1352`](https://github.com/Cecilapp/Cecil/pull/1352)
- fix: load SVG asset returns false if error [`1a38420`](https://github.com/Cecilapp/Cecil/commit/1a3842004049d2b81954aeb8b42f31f7ad471dbb)
- chore: clean code [`a2af5a2`](https://github.com/Cecilapp/Cecil/commit/a2af5a22f9dfa3561989e51d4e0869a83a133d02)
- chore: update deps [`24b3482`](https://github.com/Cecilapp/Cecil/commit/24b348282c0662b0ce142a55f6e2d866f1b5e063)
- chore: clean code [`1cadfdb`](https://github.com/Cecilapp/Cecil/commit/1cadfdb61731fd1a2b3511860f3738f5cc5f0882)
- docs: should not use "component" term [`7161b53`](https://github.com/Cecilapp/Cecil/commit/7161b538a6e01c7967d662e7e44ffff7a84fc998)
- chore: clean code [`42d2ac1`](https://github.com/Cecilapp/Cecil/commit/42d2ac175cfcb7eca0c82eb0eeede7a2a3c59b18)
- fix: throw exception if cant get asset with/height [`ea0a398`](https://github.com/Cecilapp/Cecil/commit/ea0a3989a11643140b8ed8ba85a6f30f00d3066d)
- fix: check if asset is of type audio [`f311ab8`](https://github.com/Cecilapp/Cecil/commit/f311ab85fd93f47d1722e26c68381c20b842a0e7)
- docs: fix default image quality (75) [`a096b58`](https://github.com/Cecilapp/Cecil/commit/a096b5846631d050971a24d43ae04a43249046f9)
- chore: clean code [`851057a`](https://github.com/Cecilapp/Cecil/commit/851057ac3b0558d52974365958d56bc84c333c7f)
- chore: clean code [`5970a06`](https://github.com/Cecilapp/Cecil/commit/5970a062e2f4eb5f92b4393b1ca585d1875fa83b)
- chore: clean code [`8b12b4f`](https://github.com/Cecilapp/Cecil/commit/8b12b4fd8ed84e3b48dd96eeea259624f5ad19a4)

#### [5.92.0](https://github.com/Cecilapp/Cecil/compare/5.91.0...5.92.0)

> 6 April 2022

- feat: editor option for `new:page` cmd [`#1351`](https://github.com/Cecilapp/Cecil/pull/1351)
- feat: asking the user for site config [`#1350`](https://github.com/Cecilapp/Cecil/pull/1350)
- feat: option to choose the editor with `open` command [`#1347`](https://github.com/Cecilapp/Cecil/pull/1347)
- chore: update deps [`c58c79a`](https://github.com/Cecilapp/Cecil/commit/c58c79a81d16f7cc47f34b4835b1b41f5bbc2ab3)
- chore: clean code [`3fff2a9`](https://github.com/Cecilapp/Cecil/commit/3fff2a9194c66ba45b07b90e6335f6f631cc21aa)
- chore: update deps [`4f99a5d`](https://github.com/Cecilapp/Cecil/commit/4f99a5d30e7e36e669849ad2f56bd0078537c472)
- chore: clean code [`40213aa`](https://github.com/Cecilapp/Cecil/commit/40213aa85c5a0ba8a071afb89b3853d012cdfc6d)
- chore: update deps [`722a15e`](https://github.com/Cecilapp/Cecil/commit/722a15e5e9f8b511d60c4693a1b67b86c24a6546)
- Update .auto-changelog [`ce395e6`](https://github.com/Cecilapp/Cecil/commit/ce395e6923499650d028793d54187843a2ab0127)
- Update .auto-changelog [`be58859`](https://github.com/Cecilapp/Cecil/commit/be5885957ce7b1ab65c7bf0d81b610c12d37833d)
- chore: remove `clean` alias [`2a0a09f`](https://github.com/Cecilapp/Cecil/commit/2a0a09f21c3363132032660a03bd0119afa5fc22)

#### [5.91.0](https://github.com/Cecilapp/Cecil/compare/5.90.0...5.91.0)

> 3 April 2022

- docs: minor updates [`fdbfe96`](https://github.com/Cecilapp/Cecil/commit/fdbfe96ca43790ce3b80a17a657bd928245a30b7)
- docs: update configuration doc [`293ca21`](https://github.com/Cecilapp/Cecil/commit/293ca213c486ced8cbbd15038583b4a51785ed3f)
- feat: support of SiteNavigationElement (JSON-LD) [`d8b5202`](https://github.com/Cecilapp/Cecil/commit/d8b5202eb5e0505d6a8cc8dc87d1234da266577a)
- docs: fix body configuration [`bbb7843`](https://github.com/Cecilapp/Cecil/commit/bbb7843ef435b040d5ce4e150ef406e1f3b64461)

#### [5.90.0](https://github.com/Cecilapp/Cecil/compare/5.89.1...5.90.0)

> 2 April 2022

- feat: Option to disable fetching of remote images [`#1342`](https://github.com/Cecilapp/Cecil/pull/1342)
- fix: disable options in metatags template [`#1341`](https://github.com/Cecilapp/Cecil/pull/1341)
- fix: better commands description/help [`f31a3e6`](https://github.com/Cecilapp/Cecil/commit/f31a3e66d7a9d8721932f94025a032c3f28f76f7)

#### [5.89.1](https://github.com/Cecilapp/Cecil/compare/5.89.0...5.89.1)

> 1 April 2022

- fix: minor update on default template [`bbfbff8`](https://github.com/Cecilapp/Cecil/commit/bbfbff86574eadef7691d217cc4fbd9d09b8e7f8)
- fix: minor fix of the live reload script [`ebf8a37`](https://github.com/Cecilapp/Cecil/commit/ebf8a377e6af2a8554853679baea11931d6dfb49)
- Update README.md [`1123ade`](https://github.com/Cecilapp/Cecil/commit/1123adec9bc26c540c3ef642a1ffa4fa029dd194)
- Update page.html.twig [`ecc2109`](https://github.com/Cecilapp/Cecil/commit/ecc21092f600ea90d6d9e50c45e2822553a5d4ca)
- fix: remove remote image from example content [`80a0cf9`](https://github.com/Cecilapp/Cecil/commit/80a0cf9a9b81dc5648731d56a07fad1583693689)
- feat: add theme-color to default template [`6c32122`](https://github.com/Cecilapp/Cecil/commit/6c32122becccf3a34143b1d7ded344bd8af999d0)
- Update README.md [`fc9d21e`](https://github.com/Cecilapp/Cecil/commit/fc9d21ed4a08f508e449e99f271b27270c2cfb04)

#### [5.89.0](https://github.com/Cecilapp/Cecil/compare/5.88.1...5.89.0)

> 27 March 2022

- feat: optimize WebP images [`#1336`](https://github.com/Cecilapp/Cecil/pull/1336)
- Squashed commit of the following: [`5ec9880`](https://github.com/Cecilapp/Cecil/commit/5ec9880b34ba893eeeffddf5905bb5f337f5cfe1)
- docs: minor fix [`2bef34e`](https://github.com/Cecilapp/Cecil/commit/2bef34e955f1c7eafa4f658429d1292a8f926e8f)
- docs: minor fix [`ea17e91`](https://github.com/Cecilapp/Cecil/commit/ea17e91a31710e2e46d46564c3d87cbdc8727c74)
- Update README.md [`682d066`](https://github.com/Cecilapp/Cecil/commit/682d066fe58687454f1dc74d589a628b37b23e95)
- Update README.md [`078910c`](https://github.com/Cecilapp/Cecil/commit/078910c53cff3fa4d7d40e3c94948405a6db10a3)

#### [5.88.1](https://github.com/Cecilapp/Cecil/compare/5.88.0...5.88.1)

> 25 March 2022

- fix: div note should be an aside [`#1332`](https://github.com/Cecilapp/Cecil/pull/1332)

#### [5.88.0](https://github.com/Cecilapp/Cecil/compare/5.87.0...5.88.0)

> 25 March 2022

- feat: get SVG width and height [`#1331`](https://github.com/Cecilapp/Cecil/pull/1331)
- chore: update deps [`177eed5`](https://github.com/Cecilapp/Cecil/commit/177eed5d89fb635a16d165f2a55190cae6090e5a)
- docs: update html filter [`322fea3`](https://github.com/Cecilapp/Cecil/commit/322fea3d5b149d9d217517390b6e81c35150974f)
- docs: minor fix [`a73d575`](https://github.com/Cecilapp/Cecil/commit/a73d5752774c5ba3c6440cc15141a880bb1f802e)
- docs: temp fix HTML minify [`5d6a48a`](https://github.com/Cecilapp/Cecil/commit/5d6a48a22546f63ebbc8e039b201bffb6eaa555b)

#### [5.87.0](https://github.com/Cecilapp/Cecil/compare/5.86.2...5.87.0)

> 23 March 2022

- feat: Markdown Note block-level element [`#1328`](https://github.com/Cecilapp/Cecil/pull/1328)
- docs: minor updates [`9b0ee09`](https://github.com/Cecilapp/Cecil/commit/9b0ee094549ca544be3cdf23ff8cb40e3d71072e)
- docs: fix "ie" -&gt; "e.g." [`54fa0f2`](https://github.com/Cecilapp/Cecil/commit/54fa0f20d007cdf6bc043f238324f9a1f77b57e1)
- chore: update deps [`7b53a31`](https://github.com/Cecilapp/Cecil/commit/7b53a31071baafa04bb49a083b82a11b35af89d5)
- docs: minor fix [`ec063aa`](https://github.com/Cecilapp/Cecil/commit/ec063aa478d30cd7cc5dfd856b56b4b02151140f)
- docs: fix tip note [`258f25d`](https://github.com/Cecilapp/Cecil/commit/258f25da3d0ac4a2782f3fddfc61868f0d822706)
- docs: testing tips block [`08cbaea`](https://github.com/Cecilapp/Cecil/commit/08cbaea2ba943fb0877ecf638163997f5bbc6b5a)
- Update 3-Templates.md [`66b9f08`](https://github.com/Cecilapp/Cecil/commit/66b9f085b21c460972435da2acc34cea85f1283c)
- docs: minor changes [`172eed8`](https://github.com/Cecilapp/Cecil/commit/172eed8abe7a4a7d0b86dcbc4e66048a30a5a2d4)
- Update README.md [`82f5ab6`](https://github.com/Cecilapp/Cecil/commit/82f5ab66a3c4c60373d43959cb03485db121268d)
- Update README.md [`80749c8`](https://github.com/Cecilapp/Cecil/commit/80749c809e3a3a4a0e546425d496e0ed12244d1d)

#### [5.86.2](https://github.com/Cecilapp/Cecil/compare/5.86.1...5.86.2)

> 20 March 2022

- fix: page cmd option must support sub dir [`#1325`](https://github.com/Cecilapp/Cecil/pull/1325)

#### [5.86.1](https://github.com/Cecilapp/Cecil/compare/5.86.0...5.86.1)

> 18 March 2022

- fix(server): reload browser on first build [`0fa54c4`](https://github.com/Cecilapp/Cecil/commit/0fa54c456e9dea1b5efd1c48f9f343c030899f68)

#### [5.86.0](https://github.com/Cecilapp/Cecil/compare/5.85.0...5.86.0)

> 18 March 2022

- perf(server): better changes watcher process [`#1324`](https://github.com/Cecilapp/Cecil/pull/1324)

#### [5.85.0](https://github.com/Cecilapp/Cecil/compare/5.84.3...5.85.0)

> 18 March 2022

- feat: build a specific page [`#1323`](https://github.com/Cecilapp/Cecil/pull/1323)
- chore: clean code [`5b9a9a2`](https://github.com/Cecilapp/Cecil/commit/5b9a9a29aa8adc7f10083dd2f2a43b26ff5af8c8)

#### [5.84.3](https://github.com/Cecilapp/Cecil/compare/5.84.2...5.84.3)

> 18 March 2022

- fix: clear cache before build (during init phase) [`#1322`](https://github.com/Cecilapp/Cecil/pull/1322)

#### [5.84.2](https://github.com/Cecilapp/Cecil/compare/5.84.1...5.84.2)

> 16 March 2022

- fix: config loading check [`#1321`](https://github.com/Cecilapp/Cecil/pull/1321)
- Update README.md [`32430a1`](https://github.com/Cecilapp/Cecil/commit/32430a13a2cc8ac458bfd1da152d01e7073e4a28)
- fix: minor fix in docs [`d8ae6f0`](https://github.com/Cecilapp/Cecil/commit/d8ae6f0e5e77f081f19e7781237ebcdf6f23ddc5)
- fix: config log [`95fb2c8`](https://github.com/Cecilapp/Cecil/commit/95fb2c8ecd9ce6bc4a307a863aa5041c3e16f92f)

#### [5.84.1](https://github.com/Cecilapp/Cecil/compare/5.84.0...5.84.1)

> 10 March 2022

- fix: open command [`#1319`](https://github.com/Cecilapp/Cecil/pull/1319)

#### [5.84.0](https://github.com/Cecilapp/Cecil/compare/5.83.12...5.84.0)

> 10 March 2022

- feat: Open content with the configured editor [`#1318`](https://github.com/Cecilapp/Cecil/pull/1318)
- chore: update deps [`bea9b02`](https://github.com/Cecilapp/Cecil/commit/bea9b027612cf52ee1757f262928fac0b715367f)
- Update 2-Content.md [`c5cefe5`](https://github.com/Cecilapp/Cecil/commit/c5cefe54c690024d7e01a47bd92f9b4252f38ec5)

#### [5.83.12](https://github.com/Cecilapp/Cecil/compare/5.83.11...5.83.12)

> 6 March 2022

- fix: html filter with asset image [`#1313`](https://github.com/Cecilapp/Cecil/pull/1313)
- doc: minor fixes [`48e9f1f`](https://github.com/Cecilapp/Cecil/commit/48e9f1f03868b4cbb8e8c730a3ebe247560987ac)
- docs: update images manipulations documentation [`dc37b46`](https://github.com/Cecilapp/Cecil/commit/dc37b464e63ccb34be21bb834552161eaef58785)
- doc: add `excerpt_html` options description [`5ae919c`](https://github.com/Cecilapp/Cecil/commit/5ae919c10bc3f678f0f32f28c11cb1eb696b4fb0)
- doc: minor fix [`ef82823`](https://github.com/Cecilapp/Cecil/commit/ef828237717b7d81f333a52edab42ff91d6cd326)

#### [5.83.11](https://github.com/Cecilapp/Cecil/compare/5.83.10...5.83.11)

> 4 March 2022

- fix: `new:page` command [`#1312`](https://github.com/Cecilapp/Cecil/pull/1312)
- Update deps [`#1309`](https://github.com/Cecilapp/Cecil/pull/1309)
- chore: update deps [`#1307`](https://github.com/Cecilapp/Cecil/pull/1307)
- Update docs [`e11ad87`](https://github.com/Cecilapp/Cecil/commit/e11ad87d48b0219f7535300bd61d1d65c9a80170)
- Update 1-Quick Start.md [`61a57ab`](https://github.com/Cecilapp/Cecil/commit/61a57ab78e33dfc2fde0007ff716337b51c40817)
- Update 1-Quick Start.fr.md [`bc8e618`](https://github.com/Cecilapp/Cecil/commit/bc8e618047172d667376fda071de2ec0aaed5f99)
- Update README.md [`bb417b2`](https://github.com/Cecilapp/Cecil/commit/bb417b2a96725751d7979324016135d37725959d)
- Update 4-Configuration.md [`9d4f6dc`](https://github.com/Cecilapp/Cecil/commit/9d4f6dc6a8bd4635ffed16a0bd1b4fe177f53fb0)
- Update changelog-generator (1.5) [`4ad4274`](https://github.com/Cecilapp/Cecil/commit/4ad42740193f4402d6646fc8154d9c160d7e9dd4)
- Update 1-Quick Start.md [`e70e645`](https://github.com/Cecilapp/Cecil/commit/e70e645905cb8aa92e1e6cee9f83d21ffe0a0c2d)
- Update cecil-demo.mp4 [`6ed8fb9`](https://github.com/Cecilapp/Cecil/commit/6ed8fb94a8bd438a53e3a7f40c091e993d794677)
- Update cecil-demo.gif [`5122207`](https://github.com/Cecilapp/Cecil/commit/512220767bcd6b1d34c7bfd78fe1385428157d7f)
- Delete cecil-demo.png [`ab73b37`](https://github.com/Cecilapp/Cecil/commit/ab73b37ff6502267f3da95f791d7c2008cd993ac)

#### [5.83.10](https://github.com/Cecilapp/Cecil/compare/5.83.9...5.83.10)

> 22 February 2022

- fix: message in case of Markdown error [`#1301`](https://github.com/Cecilapp/Cecil/pull/1301)

#### [5.83.9](https://github.com/Cecilapp/Cecil/compare/5.83.8...5.83.9)

> 21 February 2022

- fix: converting step if drafts are included [`#1300`](https://github.com/Cecilapp/Cecil/pull/1300)

#### [5.83.8](https://github.com/Cecilapp/Cecil/compare/5.83.7...5.83.8)

> 13 February 2022

- fix: do not convert animated gif to webp [`#1299`](https://github.com/Cecilapp/Cecil/pull/1299)

#### [5.83.7](https://github.com/Cecilapp/Cecil/compare/5.83.6...5.83.7)

> 13 February 2022

- fix: remove spaces before title in metatags template [`f24446d`](https://github.com/Cecilapp/Cecil/commit/f24446d5d88f406a25a2e088e98a92be0199eef7)
- fix: test if author exists in jsonld template [`179853d`](https://github.com/Cecilapp/Cecil/commit/179853d07839a60dcbd647dfbf4a82b1511f5694)
- Update metatags.html.twig [`b98142b`](https://github.com/Cecilapp/Cecil/commit/b98142bf1db6052aec9829074f374a04a1c995be)

#### [5.83.6](https://github.com/Cecilapp/Cecil/compare/5.83.5...5.83.6)

> 10 February 2022

- fix: tests if asset is an asset :-P [`#1298`](https://github.com/Cecilapp/Cecil/pull/1298)
- chore: update deps [`ee22ce5`](https://github.com/Cecilapp/Cecil/commit/ee22ce5f3da01437b94771410ea39ff883349ed2)
- fix: fixture CSS [`0e06641`](https://github.com/Cecilapp/Cecil/commit/0e066418c01e1c0cc02e1d866ab4aabe4c5372b2)

#### [5.83.5](https://github.com/Cecilapp/Cecil/compare/5.83.4...5.83.5)

> 7 February 2022

- fix: file_get_contents must have a path [`#1296`](https://github.com/Cecilapp/Cecil/pull/1296)

#### [5.83.4](https://github.com/Cecilapp/Cecil/compare/5.83.3...5.83.4)

> 6 February 2022

- fix: asset path sanitize [`#1294`](https://github.com/Cecilapp/Cecil/pull/1294)
- Apply fixes from StyleCI [`#1293`](https://github.com/Cecilapp/Cecil/pull/1293)

#### [5.83.3](https://github.com/Cecilapp/Cecil/compare/5.83.2...5.83.3)

> 6 February 2022

- fix: Language switcher template spaces [`e2bd2d9`](https://github.com/Cecilapp/Cecil/commit/e2bd2d9361f314a888359dd6c090551d0e99a6c5)

#### [5.83.2](https://github.com/Cecilapp/Cecil/compare/5.83.1...5.83.2)

> 1 February 2022

- fix: sanitize remote asset path [`e403b37`](https://github.com/Cecilapp/Cecil/commit/e403b37579ab31848b6355503502b95fd3e75ad0)

#### [5.83.1](https://github.com/Cecilapp/Cecil/compare/5.83.0...5.83.1)

> 1 February 2022

- chore: update deps [`bcaa5d5`](https://github.com/Cecilapp/Cecil/commit/bcaa5d58ac85771a568ab39c6de40fd7e647ae7d)
- fix: dependencies [`ef6bfa7`](https://github.com/Cecilapp/Cecil/commit/ef6bfa7647a8a85b7c858eee56621d99c3663acf)
- docs: update template localization [`269562d`](https://github.com/Cecilapp/Cecil/commit/269562d5cc7081c00c9f8716d154226b6d205bca)
- chore: update deps [`d154842`](https://github.com/Cecilapp/Cecil/commit/d154842e98adcecaf2f1d3c8124ae509b993046b)
- Update 3-Templates.md [`20b9756`](https://github.com/Cecilapp/Cecil/commit/20b9756da6a3400e3601d8b7a1dc0e65b221cebe)
- fix: Intl and i18n extensions [`ee10a8c`](https://github.com/Cecilapp/Cecil/commit/ee10a8cce89fe84e79792abab5863e649a1830e6)
- Update 3-Templates.md [`9b474b7`](https://github.com/Cecilapp/Cecil/commit/9b474b7d5979fc83ac2f79c9f22a15513deae61e)
- fix: force slash in case of remote assets [`2518677`](https://github.com/Cecilapp/Cecil/commit/251867761b920049d6b3ff9568844fcd2c22c986)

#### [5.83.0](https://github.com/Cecilapp/Cecil/compare/5.82.0...5.83.0)

> 22 January 2022

- Apply fixes from StyleCI [`#1285`](https://github.com/Cecilapp/Cecil/pull/1285)
- chore: update deps [`d7bc48f`](https://github.com/Cecilapp/Cecil/commit/d7bc48f6b51613d27427713c0c2e24db3011dd53)
- chore: update deps [`946cf4b`](https://github.com/Cecilapp/Cecil/commit/946cf4bd60adb3ca5dfc53027d75431c31c8fb5a)
- chore: clean code [`a1f8dbd`](https://github.com/Cecilapp/Cecil/commit/a1f8dbd4c368ae3b57f00539ef5b7b6462cb5440)
- feature: support custom image in metatags partial template [`e241d8c`](https://github.com/Cecilapp/Cecil/commit/e241d8cd3df43ce5cd63d8af34895be46f427a7f)

#### [5.82.0](https://github.com/Cecilapp/Cecil/compare/5.81.4...5.82.0)

> 13 January 2022

- feature: pagesfrom in home page [`1e7144d`](https://github.com/Cecilapp/Cecil/commit/1e7144d2d50b28574f8fc6b4f6be53b3048d455b)

#### [5.81.4](https://github.com/Cecilapp/Cecil/compare/5.81.3...5.81.4)

> 13 January 2022

- fix: print logger formatter should support mixed [`#1284`](https://github.com/Cecilapp/Cecil/pull/1284)

#### [5.81.3](https://github.com/Cecilapp/Cecil/compare/5.81.2...5.81.3)

> 11 January 2022

- fix: metatags template [`6845455`](https://github.com/Cecilapp/Cecil/commit/684545556a3cfa0a535d47b41cd70ab561593113)

#### [5.81.2](https://github.com/Cecilapp/Cecil/compare/5.81.1...5.81.2)

> 10 January 2022

- fix: create favicon sizes if png exists [`9ba1e2a`](https://github.com/Cecilapp/Cecil/commit/9ba1e2a0328507105d112c62a79a98a23aa795e3)

#### [5.81.1](https://github.com/Cecilapp/Cecil/compare/5.81.0...5.81.1)

> 10 January 2022

- fix: resize favicons [`#1281`](https://github.com/Cecilapp/Cecil/pull/1281)

#### [5.81.0](https://github.com/Cecilapp/Cecil/compare/5.80.1...5.81.0)

> 8 January 2022

- feature: add options to excerpt filter [`#1280`](https://github.com/Cecilapp/Cecil/pull/1280)
- chore: update deps [`7e856fd`](https://github.com/Cecilapp/Cecil/commit/7e856fd39e123c19da4e4a8d1ca8c4e6f93a15a1)
- Update changelog.yml [`f8a11e7`](https://github.com/Cecilapp/Cecil/commit/f8a11e7de4888444c70117d46efd4756ab7dc5ab)
- fix: fix deploy scripts [`0024b77`](https://github.com/Cecilapp/Cecil/commit/0024b77297d80482163fc95963b2581e29b07dbd)
- docs: update deploy doc [`f9adfea`](https://github.com/Cecilapp/Cecil/commit/f9adfea68c3c0ac9fbc72a67efd3d2ac4a967615)
- Update .gitattributes [`eb58b1d`](https://github.com/Cecilapp/Cecil/commit/eb58b1dd8fbe8f23ac69edf1eb65c47e38964839)
- chore: update error message [`149009d`](https://github.com/Cecilapp/Cecil/commit/149009d867ef0dccb4f12516d1bb77524f8aa667)
- Update .auto-changelog [`b0c4262`](https://github.com/Cecilapp/Cecil/commit/b0c4262d252b214ddf3f16da7ef68fd34a6f5be0)
- chore: compress GIF demo [`85bedf4`](https://github.com/Cecilapp/Cecil/commit/85bedf42f2b3420d6009251e040df551ff9285bd)

#### [5.80.1](https://github.com/Cecilapp/Cecil/compare/5.80.0...5.80.1)

> 4 January 2022

- Update deps [`28baab5`](https://github.com/Cecilapp/Cecil/commit/28baab509549448bb41441f3bf0a1f0049b834ce)
- chore: clean exception messages [`ac9db94`](https://github.com/Cecilapp/Cecil/commit/ac9db945d246c5b91b61155f9f7b642a38c7b85f)
- fix: minor code fix [`f76ada2`](https://github.com/Cecilapp/Cecil/commit/f76ada216d3837f4524fe078397221bdbb212711)
- chore: clean code [`ce9d221`](https://github.com/Cecilapp/Cecil/commit/ce9d221e3d54079ff66ab1010c2ff9b02afde5ff)
- chore: clean Exception message [`b206cf9`](https://github.com/Cecilapp/Cecil/commit/b206cf9d1f5d41e1a455f9ce6c4f94f12b400e12)
- Update changelog.yml [`346034e`](https://github.com/Cecilapp/Cecil/commit/346034eee7b90b33f7fadcaa19cb0eec3ade1e23)

#### [5.80.0](https://github.com/Cecilapp/Cecil/compare/5.79.14...5.80.0)

> 3 January 2022

- chore: add required extensions to Composer file [`71b0577`](https://github.com/Cecilapp/Cecil/commit/71b0577890ff3b25a7c7815e34faadb1985be59a)
- fix: files EOL [`b75816c`](https://github.com/Cecilapp/Cecil/commit/b75816c32166632ec5811e2f17b4e28b49405e13)
- Update GitHub workflows [`88f4c71`](https://github.com/Cecilapp/Cecil/commit/88f4c7191852102197bec213c4471f8f83aa4c71)

#### [5.79.14](https://github.com/Cecilapp/Cecil/compare/5.79.13...5.79.14)

> 3 January 2022

- chore: enhances Exceptions [`#1276`](https://github.com/Cecilapp/Cecil/pull/1276)
- fix: log error message [`#1274`](https://github.com/Cecilapp/Cecil/pull/1274)
- fix: log messages [`#1273`](https://github.com/Cecilapp/Cecil/pull/1273)
- chore: clean code [`9f686a9`](https://github.com/Cecilapp/Cecil/commit/9f686a92da9a6053738114e926f6fb1200d1aa5d)

#### [5.79.13](https://github.com/Cecilapp/Cecil/compare/5.79.12...5.79.13)

> 1 January 2022

- fix: self-update strategy [`#1272`](https://github.com/Cecilapp/Cecil/pull/1272)
- docs: update deploy recipes [`b6bd0be`](https://github.com/Cecilapp/Cecil/commit/b6bd0bea6172417cc266067eb5d265b86dfec7fb)
- Create cecil-build.sh [`4e58773`](https://github.com/Cecilapp/Cecil/commit/4e58773cf325fc9fa01eff40abcd8be95ab34b90)
- Update deps [`9ea8ada`](https://github.com/Cecilapp/Cecil/commit/9ea8ada25a61c228209b691a85116e0d10e877dd)
- Update 2-Content.md [`e1755e0`](https://github.com/Cecilapp/Cecil/commit/e1755e0193a8bb11435e57e6f7a5dc8b34e648f9)
- Update cecil-build.sh [`7629836`](https://github.com/Cecilapp/Cecil/commit/7629836fe3fb14eed9d4d6c3ae6a615222ac8441)
- doc: add Surge to deploy recipes [`41df0e7`](https://github.com/Cecilapp/Cecil/commit/41df0e709763108df974b1f49b2310b5492f21bf)
- docs: fix deploy Netlify recipe [`bada0f5`](https://github.com/Cecilapp/Cecil/commit/bada0f511eae3b209bf754f84ac7e2a451ce2f02)
- Update cecil-build.sh [`c268131`](https://github.com/Cecilapp/Cecil/commit/c2681313c8b233026544e145667fcc82db6eb84d)
- Update .auto-changelog [`7e4048b`](https://github.com/Cecilapp/Cecil/commit/7e4048bc45eb8869ed45b5eea7500a5ae276ea4c)
- Update changelog.yml [`8a77acf`](https://github.com/Cecilapp/Cecil/commit/8a77acfda77bc0bf9eadd6a68db323e1e6d6df59)
- Update cecil-build.sh [`3e3f26b`](https://github.com/Cecilapp/Cecil/commit/3e3f26b7f96d69f6bbb96c290be32324bf0148b7)
- Update cecil-build.sh [`d4a02d6`](https://github.com/Cecilapp/Cecil/commit/d4a02d66036ebc139e26f5161d0896a9930aa8ae)
- Update cecil-build.sh [`9df2e90`](https://github.com/Cecilapp/Cecil/commit/9df2e90868e007dd889c45576f7dd75feda99fef)
- Update README.md [`ca893e7`](https://github.com/Cecilapp/Cecil/commit/ca893e78862528eda9b241b9ffcff215df2d900f)
- Update docs.yml [`1f36d8a`](https://github.com/Cecilapp/Cecil/commit/1f36d8a8ee226e4347f5eca8f3a9f4dd2f6c84c2)
- Update changelog.yml [`22bc065`](https://github.com/Cecilapp/Cecil/commit/22bc065f14d28902bab5371fd3045591a8104e53)
- Update cecil-build.sh [`4baa0ee`](https://github.com/Cecilapp/Cecil/commit/4baa0ee2158cbb2520b67ad18922688a7b6230a1)
- Update cecil-build.sh [`2363d61`](https://github.com/Cecilapp/Cecil/commit/2363d613dd7f342909db77461ca33154ba8352cd)

#### [5.79.12](https://github.com/Cecilapp/Cecil/compare/5.79.11...5.79.12)

> 29 December 2021

- fix: checks if Twig menu is defined [`#1265`](https://github.com/Cecilapp/Cecil/pull/1265)

#### [5.79.11](https://github.com/Cecilapp/Cecil/compare/5.79.10...5.79.11)

> 27 December 2021

- fix: remove addcslashes [`48a3969`](https://github.com/Cecilapp/Cecil/commit/48a39698d1bc7d6004d576c9f75c471a58b715a4)

#### [5.79.10](https://github.com/Cecilapp/Cecil/compare/5.79.9...5.79.10)

> 27 December 2021

- fix: YAML converter error handling [`#1264`](https://github.com/Cecilapp/Cecil/pull/1264)

#### [5.79.9](https://github.com/Cecilapp/Cecil/compare/5.79.8...5.79.9)

> 24 December 2021

- fix: set `textdomain` (l10n) [`#1261`](https://github.com/Cecilapp/Cecil/pull/1261)
- chore: add debug messages [`f64918d`](https://github.com/Cecilapp/Cecil/commit/f64918d78cd08fbc636762b29c4e6816f4a8fc0f)

#### [5.79.8](https://github.com/Cecilapp/Cecil/compare/5.79.7...5.79.8)

> 22 December 2021

- Update 6-Deploy.md [`5a14601`](https://github.com/Cecilapp/Cecil/commit/5a146015c20172cf07acec2786345c27c1569402)
- chore: update deps [`5be08b0`](https://github.com/Cecilapp/Cecil/commit/5be08b0102f411e4ebd695c7cb9f058196c8b2b0)
- Update 6-Deploy.md [`ffce105`](https://github.com/Cecilapp/Cecil/commit/ffce10552d8c27af1db456576e80aebd04340645)
- Update release.yml [`5d69c27`](https://github.com/Cecilapp/Cecil/commit/5d69c27b5a145ae157abb8380c44a823272b5267)

#### [5.79.7](https://github.com/Cecilapp/Cecil/compare/5.79.6...5.79.7)

> 16 December 2021

- fix: default page credits [`f10a9eb`](https://github.com/Cecilapp/Cecil/commit/f10a9eb9d61bbddc99ef07618c70202e84f8d475)
- chore: minors changes on skeleton [`4ca8b1d`](https://github.com/Cecilapp/Cecil/commit/4ca8b1d2e766153f74956a868a235683e694906d)
- doc: add navigation partial template [`f7bd719`](https://github.com/Cecilapp/Cecil/commit/f7bd71994f2856a3742fb5aee80cccee4ead97ab)

#### [5.79.6](https://github.com/Cecilapp/Cecil/compare/5.79.5...5.79.6)

> 15 December 2021

- fix: missed menu in navigation [`#1254`](https://github.com/Cecilapp/Cecil/pull/1254)

#### [5.79.5](https://github.com/Cecilapp/Cecil/compare/5.79.4...5.79.5)

> 15 December 2021

- fix: checks if menu exists [`#1251`](https://github.com/Cecilapp/Cecil/pull/1251)

#### [5.79.4](https://github.com/Cecilapp/Cecil/compare/5.79.3...5.79.4)

> 14 December 2021

- chore: update default config [`eb63223`](https://github.com/Cecilapp/Cecil/commit/eb632230ab2d2273a0fc6e34980b51ba48ae9c23)
- fix: publish new page by default [`2e4db7f`](https://github.com/Cecilapp/Cecil/commit/2e4db7f87089d485b83ae3acb099bf07e9b9f486)

#### [5.79.3](https://github.com/Cecilapp/Cecil/compare/5.79.2...5.79.3)

> 14 December 2021

- Apply fixes from StyleCI [`#1250`](https://github.com/Cecilapp/Cecil/pull/1250)
- chore: update deps [`beca9f1`](https://github.com/Cecilapp/Cecil/commit/beca9f121af0290a5c373e75c6e4fb1b034f978e)
- fix: CSS image height in default templates [`a8320a8`](https://github.com/Cecilapp/Cecil/commit/a8320a81dd444d2710fc07f536343ec9d13af78a)
- chore: add GD extension to tests install [`1d47998`](https://github.com/Cecilapp/Cecil/commit/1d479980ce987a3ed3bbe6add894dd8b46f4f329)

#### [5.79.2](https://github.com/Cecilapp/Cecil/compare/5.79.1...5.79.2)

> 14 December 2021

- fix: dot not force first slash for assets in user content [`bfaa623`](https://github.com/Cecilapp/Cecil/commit/bfaa623bd03bdba4f6203f4cb27ac9efbc641b17)

#### [5.79.1](https://github.com/Cecilapp/Cecil/compare/5.79.0...5.79.1)

> 14 December 2021

- fix: simplified skeleton new:site [`fa2efc7`](https://github.com/Cecilapp/Cecil/commit/fa2efc74143b9f7e1c4f7ea937b3ad23a0ba8378)

#### [5.79.0](https://github.com/Cecilapp/Cecil/compare/5.78.2...5.79.0)

> 14 December 2021

- feature: add default navigation partial + update default templates [`7f77704`](https://github.com/Cecilapp/Cecil/commit/7f77704a84e54e61481e4f8ad82f6af78befbc0b)

#### [5.78.2](https://github.com/Cecilapp/Cecil/compare/5.78.1...5.78.2)

> 14 December 2021

- chore: clean default templates [`a416d76`](https://github.com/Cecilapp/Cecil/commit/a416d76d4bb227cc539c60042c89e7cf0370a65b)
- fix: find assets for static with target [`7d2caee`](https://github.com/Cecilapp/Cecil/commit/7d2caeed0704eedf7047fe219f98748c43840258)

#### [5.78.1](https://github.com/Cecilapp/Cecil/compare/5.78.0...5.78.1)

> 9 December 2021

- fix: self-update preview option [`3c68c99`](https://github.com/Cecilapp/Cecil/commit/3c68c995f3b70c7b27bfb5587b0ee1d3cc781f2f)

#### [5.78.0](https://github.com/Cecilapp/Cecil/compare/5.77.0...5.78.0)

> 9 December 2021

- feature: add self-update rollback option [`#1248`](https://github.com/Cecilapp/Cecil/pull/1248)
- chore: update deps [`8116615`](https://github.com/Cecilapp/Cecil/commit/81166158968eb56a35c8a0e86a8f913ab2553ecc)
- Update 5-Commands.md [`6f853c1`](https://github.com/Cecilapp/Cecil/commit/6f853c1eb4e47982bccc9cfb46b1b471ccf0e657)
- chore: update tests composer [`5bede3e`](https://github.com/Cecilapp/Cecil/commit/5bede3e359d369ae80a1873755bfdaf11324e30f)

#### [5.77.0](https://github.com/Cecilapp/Cecil/compare/5.76.2...5.77.0)

> 6 December 2021

- feature: multiple configuration files [`#1246`](https://github.com/Cecilapp/Cecil/pull/1246)

#### [5.76.2](https://github.com/Cecilapp/Cecil/compare/5.76.1...5.76.2)

> 6 December 2021

- fix: do not force cache clear after `serve` command [`#1245`](https://github.com/Cecilapp/Cecil/pull/1245)

#### [5.76.1](https://github.com/Cecilapp/Cecil/compare/5.76.0...5.76.1)

> 2 December 2021

- fix: do not convert body of drafts [`#1242`](https://github.com/Cecilapp/Cecil/pull/1242)

#### [5.76.0](https://github.com/Cecilapp/Cecil/compare/5.75.0...5.76.0)

> 2 December 2021

- fix: disable source map by default [`#1243`](https://github.com/Cecilapp/Cecil/pull/1243)
- feature: dedicated directory for assets [`#1241`](https://github.com/Cecilapp/Cecil/pull/1241)
- chore: enhances code [`#1240`](https://github.com/Cecilapp/Cecil/pull/1240)
- Update 4-Configuration.md [`a7e8f8a`](https://github.com/Cecilapp/Cecil/commit/a7e8f8a8637e95426c6c322b0f5e278d5f3e12b4)
- fix: getOutputFormatProperty [`c9ce89c`](https://github.com/Cecilapp/Cecil/commit/c9ce89cf8c50c784e93637b83509e56ae54765fb)

#### [5.75.0](https://github.com/Cecilapp/Cecil/compare/5.74.1...5.75.0)

> 1 December 2021

- feature: WebP support for `html` filter [`#1239`](https://github.com/Cecilapp/Cecil/pull/1239)

#### [5.74.1](https://github.com/Cecilapp/Cecil/compare/5.74.0...5.74.1)

> 30 November 2021

- fix: picture `&lt;source&gt;` must be in 1rst position (before `&lt;img&gt;`) [`#1238`](https://github.com/Cecilapp/Cecil/pull/1238)

#### [5.74.0](https://github.com/Cecilapp/Cecil/compare/5.73.1...5.74.0)

> 30 November 2021

- feature: creates a WebP version of images [`#1237`](https://github.com/Cecilapp/Cecil/pull/1237)

#### [5.73.1](https://github.com/Cecilapp/Cecil/compare/5.73.0...5.73.1)

> 29 November 2021

- Update 3-Templates.md [`0a3f060`](https://github.com/Cecilapp/Cecil/commit/0a3f060930cb594ec519f6be7c859ee44b35d1de)
- Update 4-Configuration.md [`fef6bd0`](https://github.com/Cecilapp/Cecil/commit/fef6bd0cd965daee0f6c1f491d8e35668ea85cb7)
- fix: async GA script [`fffdc07`](https://github.com/Cecilapp/Cecil/commit/fffdc070d4ad01b01c2a310b53b23c98d7c7252e)
- Update 4-Configuration.md [`82a2dac`](https://github.com/Cecilapp/Cecil/commit/82a2daca74dc67f3774d8bb7e094cdbc877f9253)

#### [5.73.0](https://github.com/Cecilapp/Cecil/compare/5.72.0...5.73.0)

> 29 November 2021

- feature: responsives images in templates with `html` filter [`#1234`](https://github.com/Cecilapp/Cecil/pull/1234)
- chore: enhances code [`#1232`](https://github.com/Cecilapp/Cecil/pull/1232)
- Update 4-Configuration.md [`af2081e`](https://github.com/Cecilapp/Cecil/commit/af2081e38c1db1adfb62ede27ceb5c562c7f0f85)
- Update 4-Configuration.md [`796a988`](https://github.com/Cecilapp/Cecil/commit/796a988b1be74469f9f39c18b4a5252dc034ff75)
- Update 2-Content.md [`9e2e6a7`](https://github.com/Cecilapp/Cecil/commit/9e2e6a7f68009b372ba4f7e89006c912d1da8e40)
- Update 4-Configuration.md [`d744131`](https://github.com/Cecilapp/Cecil/commit/d744131ca75824ba1373b4c3984249a0bb6cdd92)
- Update 4-Configuration.md [`09e2097`](https://github.com/Cecilapp/Cecil/commit/09e209751a677be700c416e937f5a49aaecdc28c)
- Update README.md [`a60849f`](https://github.com/Cecilapp/Cecil/commit/a60849fb116bb7d30bacc875ddc206a19de80f69)
- Update changelog.yml [`65b4119`](https://github.com/Cecilapp/Cecil/commit/65b4119c037eaf7e3bd615394ebcaa418910a2ba)
- Update 4-Configuration.md [`260a96b`](https://github.com/Cecilapp/Cecil/commit/260a96bfe922c693f3b5fadb7fac9af53720eacb)
- Update 4-Configuration.md [`1ce4b98`](https://github.com/Cecilapp/Cecil/commit/1ce4b98d17b6de522fbf86747f09ff8091d2ffb2)

#### [5.72.0](https://github.com/Cecilapp/Cecil/compare/5.71.3...5.72.0)

> 28 November 2021

- feature: images with title become figures with caption [`#1230`](https://github.com/Cecilapp/Cecil/pull/1230)

#### [5.71.3](https://github.com/Cecilapp/Cecil/compare/5.71.2...5.71.3)

> 28 November 2021

- fix: set height to body images [`#1228`](https://github.com/Cecilapp/Cecil/pull/1228)

#### [5.71.2](https://github.com/Cecilapp/Cecil/compare/5.71.1...5.71.2)

> 27 November 2021

- fix: option to disable languages [`0ea5015`](https://github.com/Cecilapp/Cecil/commit/0ea501578356d1cb83d6119fe66dc63ec9ce176e)

#### [5.71.1](https://github.com/Cecilapp/Cecil/compare/5.71.0...5.71.1)

> 27 November 2021

- fix: exclude redirects from robots.txt [`501b1b0`](https://github.com/Cecilapp/Cecil/commit/501b1b0df453b3d8943090890039c13eae7fb115)

#### [5.71.0](https://github.com/Cecilapp/Cecil/compare/5.70.0...5.71.0)

> 27 November 2021

- feature: option to disable languages [`#1227`](https://github.com/Cecilapp/Cecil/pull/1227)
- doc: rewriting of the documentation [`d30fdcf`](https://github.com/Cecilapp/Cecil/commit/d30fdcfb01aa15bd4b96ac0b0c78824b76c453c5)
- doc: update Configuration documentation [`0c2ad5c`](https://github.com/Cecilapp/Cecil/commit/0c2ad5c5270f5ea9c266b5276925eba7f7b99722)

#### [5.70.0](https://github.com/Cecilapp/Cecil/compare/5.69.5...5.70.0)

> 26 November 2021

- feature: optimize image asset automatically [`#1224`](https://github.com/Cecilapp/Cecil/pull/1224)
- Update changelog.yml [`fae6018`](https://github.com/Cecilapp/Cecil/commit/fae60184a05f4719b2dea510b0428d0c4fef6e56)
- Update changelog.yml [`b743587`](https://github.com/Cecilapp/Cecil/commit/b743587a26070e14cb89c5fc8d2d363583a38a07)

#### [5.69.5](https://github.com/Cecilapp/Cecil/compare/5.69.4...5.69.5)

> 25 November 2021

- fix: cache key of an asset [`#1223`](https://github.com/Cecilapp/Cecil/pull/1223)
- Update deps [`c0eb1e7`](https://github.com/Cecilapp/Cecil/commit/c0eb1e746faea51e0ef252083cb73ce361247bae)
- Update changelog.yml [`e10a03f`](https://github.com/Cecilapp/Cecil/commit/e10a03fcdc328576fdef69d36c33de7aa599f93d)

#### [5.69.4](https://github.com/Cecilapp/Cecil/compare/5.69.3...5.69.4)

> 25 November 2021

- fix: redirect for section and do not disallow it from robots.txt [`#1222`](https://github.com/Cecilapp/Cecil/pull/1222)
- Update changelog.yml [`d7f90ad`](https://github.com/Cecilapp/Cecil/commit/d7f90ada9bdefd947842375335f6271402711c0c)

#### [5.69.3](https://github.com/Cecilapp/Cecil/compare/5.69.2...5.69.3)

> 23 November 2021

- fix: custom title in metatatgs template [`#1219`](https://github.com/Cecilapp/Cecil/pull/1219)
- chore: enhances code of new page command [`#1218`](https://github.com/Cecilapp/Cecil/pull/1218)
- Generated changelog [`e85694b`](https://github.com/Cecilapp/Cecil/commit/e85694bbbc8c2655bcdf4c6bc22fa94949070953)
- Generated changelog [`9148dd6`](https://github.com/Cecilapp/Cecil/commit/9148dd6817ead2a79219eace983252ceb41293a7)
- Create changelog.yml [`3ac43ff`](https://github.com/Cecilapp/Cecil/commit/3ac43ff4d900a0c5d4a0d9610589a9c5445f7980)
- Update changelog.yml [`cb98aba`](https://github.com/Cecilapp/Cecil/commit/cb98aba1ba80472030e52ea90a10d4bc8f3ec75f)
- Update changelog.yml [`7f99ef2`](https://github.com/Cecilapp/Cecil/commit/7f99ef2c6eb42081bb51a64506da7872d8fb1675)
- fix: index.md of skeleton [`47f34a0`](https://github.com/Cecilapp/Cecil/commit/47f34a0665e29d05ee072e2ce7ac07d6c34c294d)
- Update test.yml [`e686359`](https://github.com/Cecilapp/Cecil/commit/e686359809b842289f1e4ca54e2d8a8621c7e776)
- Update changelog.yml [`ecc71c3`](https://github.com/Cecilapp/Cecil/commit/ecc71c3b8cc60d6000bc1e11371513ba976f811c)
- Update changelog.yml [`ca039cd`](https://github.com/Cecilapp/Cecil/commit/ca039cdc9a01bfb2055f1144b69c19c55458a785)

#### [5.69.2](https://github.com/Cecilapp/Cecil/compare/5.69.1...5.69.2)

> 22 November 2021

- fix: post process [`#1217`](https://github.com/Cecilapp/Cecil/pull/1217)

#### [5.69.1](https://github.com/Cecilapp/Cecil/compare/5.69.0...5.69.1)

> 22 November 2021

- fix: asset path of resized image [`#1216`](https://github.com/Cecilapp/Cecil/pull/1216)
- Update deps [`#1215`](https://github.com/Cecilapp/Cecil/pull/1215)
- Update 4-Configuration.md [`1f858a7`](https://github.com/Cecilapp/Cecil/commit/1f858a750c47773f76496cde91192bf4877e3eb3)

#### [5.69.0](https://github.com/Cecilapp/Cecil/compare/5.68.3...5.69.0)

> 22 November 2021

- feature: add favicon with multiple sizes [`#1214`](https://github.com/Cecilapp/Cecil/pull/1214)

#### [5.68.3](https://github.com/Cecilapp/Cecil/compare/5.68.2...5.68.3)

> 21 November 2021

- fix: open graph image [`#1213`](https://github.com/Cecilapp/Cecil/pull/1213)
- chore: enhance code [`#1212`](https://github.com/Cecilapp/Cecil/pull/1212)
- chore: clean code [`8013426`](https://github.com/Cecilapp/Cecil/commit/8013426a063ef4b779c456392149242f4be84c5e)
- fix: parameter hint [`8f7935f`](https://github.com/Cecilapp/Cecil/commit/8f7935f4236158d72c338b71e2b788b8e6c1f68d)
- Update README.md [`15668c6`](https://github.com/Cecilapp/Cecil/commit/15668c6f4aeb6b9102f14110395105d8fbdeaaea)

#### [5.68.2](https://github.com/Cecilapp/Cecil/compare/5.68.1...5.68.2)

> 21 November 2021

- fix: handles case of l10n pages if their language is disabled [`#1210`](https://github.com/Cecilapp/Cecil/pull/1210)
- doc: fix documentation [`54a4462`](https://github.com/Cecilapp/Cecil/commit/54a44623c912938802c4aab519251e33c8b5fd41)
- doc: update body's converter options [`728fee6`](https://github.com/Cecilapp/Cecil/commit/728fee65177afc14f6ee0e25e8fa644a82640494)
- doc: fix some links [`ad7539d`](https://github.com/Cecilapp/Cecil/commit/ad7539de128f4b1261769bf57824440c0b877351)
- doc: update content documentation [`d44a69b`](https://github.com/Cecilapp/Cecil/commit/d44a69b7cf2acd99318d40c47950d43c8569d0b7)
- doc: add TOC [`726923c`](https://github.com/Cecilapp/Cecil/commit/726923c18340a1512b132467a7782b4add34327b)
- doc: fix link [`9fe4ef1`](https://github.com/Cecilapp/Cecil/commit/9fe4ef1a20319e40cd5dd68d986a00f8f70f5717)
- doc: update Configuration documentation [`87f1297`](https://github.com/Cecilapp/Cecil/commit/87f1297ba75e6ff69f8cce395dba984c4a310a17)
- doc: update content documentation [`cf541a2`](https://github.com/Cecilapp/Cecil/commit/cf541a29345e5c71b860ca0aacfdadb012f2b94e)

#### [5.68.1](https://github.com/Cecilapp/Cecil/compare/5.68.0...5.68.1)

> 19 November 2021

- fix: scope of default values [`#1209`](https://github.com/Cecilapp/Cecil/pull/1209)

#### [5.68.0](https://github.com/Cecilapp/Cecil/compare/5.67.2...5.68.0)

> 19 November 2021

- feature: auto-resize and auto-responsive images in Markdown [`#1206`](https://github.com/Cecilapp/Cecil/pull/1206)

#### [5.67.2](https://github.com/Cecilapp/Cecil/compare/5.67.1...5.67.2)

> 17 November 2021

- fix: post process [`#1204`](https://github.com/Cecilapp/Cecil/pull/1204)

#### [5.67.1](https://github.com/Cecilapp/Cecil/compare/5.67.0...5.67.1)

> 17 November 2021

- fix: exclude taxonomies from navigation links [`#1203`](https://github.com/Cecilapp/Cecil/pull/1203)
- chore: clean code [`#1202`](https://github.com/Cecilapp/Cecil/pull/1202)
- chore: clean fixtures [`d8e48e1`](https://github.com/Cecilapp/Cecil/commit/d8e48e1ac9e2749c1c60503d6eaee7cae7e71904)

#### [5.67.0](https://github.com/Cecilapp/Cecil/compare/5.66.3...5.67.0)

> 16 November 2021

- feature: use Asset to do image resize + auto-responsive [`#1200`](https://github.com/Cecilapp/Cecil/pull/1200)
- doc: fix links [`941f70c`](https://github.com/Cecilapp/Cecil/commit/941f70c6e91a792225f637a832117c8e3c5ad71d)

#### [5.66.3](https://github.com/Cecilapp/Cecil/compare/5.66.2...5.66.3)

> 15 November 2021

- fix: set default language to virtual pages [`#1198`](https://github.com/Cecilapp/Cecil/pull/1198)
- chore: update deps [`2e55a09`](https://github.com/Cecilapp/Cecil/commit/2e55a0920e424493298a2598d702498f11c54b1d)

#### [5.66.2](https://github.com/Cecilapp/Cecil/compare/5.66.1...5.66.2)

> 15 November 2021

- fix: do not use dot as prefix separator [`#1197`](https://github.com/Cecilapp/Cecil/pull/1197)
- chore: better code comments [`3fcebe3`](https://github.com/Cecilapp/Cecil/commit/3fcebe36b8c53b2e64c24e05114fb97c7d7af20d)

#### [5.66.1](https://github.com/Cecilapp/Cecil/compare/5.66.0...5.66.1)

> 15 November 2021

- fix: localized section's index [`#1196`](https://github.com/Cecilapp/Cecil/pull/1196)
- chore: clean code comments and EOL character [`#1193`](https://github.com/Cecilapp/Cecil/pull/1193)

#### [5.66.0](https://github.com/Cecilapp/Cecil/compare/5.65.1...5.66.0)

> 14 November 2021

- feature: enhances access to all pages [`#1194`](https://github.com/Cecilapp/Cecil/pull/1194)

#### [5.65.1](https://github.com/Cecilapp/Cecil/compare/5.65.0...5.65.1)

> 14 November 2021

- doc: virtual pages configuration [`c2fe24a`](https://github.com/Cecilapp/Cecil/commit/c2fe24ab9737c9ba015fff5904669484cd4bb0c5)
- fix: disallow redirects in robots.txt [`2f95a90`](https://github.com/Cecilapp/Cecil/commit/2f95a903214ca8396b870a8160af9b2b7c672ec0)
- chore: clean code [`11a3db4`](https://github.com/Cecilapp/Cecil/commit/11a3db4bd41cd66a712c3b106469a675277d1222)
- fix: exclude redirects from Sitemap [`d305b76`](https://github.com/Cecilapp/Cecil/commit/d305b76f4e17dc99d28bee4b4a2fd01a915193a3)
- fix: documentation for website [`040d16e`](https://github.com/Cecilapp/Cecil/commit/040d16eb5f75adb52e62efdf599fe0e751c8a491)

#### [5.65.0](https://github.com/Cecilapp/Cecil/compare/5.64.0...5.65.0)

> 13 November 2021

- feature: localizes virtual and default pages [`#1191`](https://github.com/Cecilapp/Cecil/pull/1191)

#### [5.64.0](https://github.com/Cecilapp/Cecil/compare/5.63.1...5.64.0)

> 13 November 2021

- feature: add `hreflang` to HTTP tags and Sitemap [`#1189`](https://github.com/Cecilapp/Cecil/pull/1189)
- chore: clean code [`6ace26b`](https://github.com/Cecilapp/Cecil/commit/6ace26bcba1cb46ecc0d5eacae48c94f5af94e44)
- chore: clean code [`27aab92`](https://github.com/Cecilapp/Cecil/commit/27aab926380d431dc5a3fec37b6e8f7026059fdb)

#### [5.63.1](https://github.com/Cecilapp/Cecil/compare/5.63.0...5.63.1)

> 12 November 2021

- fix: language switcher [`#1188`](https://github.com/Cecilapp/Cecil/pull/1188)

#### [5.63.0](https://github.com/Cecilapp/Cecil/compare/5.62.2...5.63.0)

> 12 November 2021

- Add `translations` variable to pages + enhances `site.language` + fix [`#1187`](https://github.com/Cecilapp/Cecil/pull/1187)

#### [5.62.2](https://github.com/Cecilapp/Cecil/compare/5.62.1...5.62.2)

> 12 November 2021

- fix: menus creation [`#1186`](https://github.com/Cecilapp/Cecil/pull/1186)
- doc: update documentation about localization [`7137fe2`](https://github.com/Cecilapp/Cecil/commit/7137fe2418b72d4e433630b791074213d7c8a459)
- doc: update localization docs [`8505469`](https://github.com/Cecilapp/Cecil/commit/850546905dfc228bf3240729659b05e4a2a5db84)
- Create 1.Quick Start.fr.md [`ec5f623`](https://github.com/Cecilapp/Cecil/commit/ec5f623a3f03021aeff828d8b2c8f469a9ded6bc)
- Update 4.Configuration.md [`d66b053`](https://github.com/Cecilapp/Cecil/commit/d66b05307c9d2eef515a3a2c963d6b43cbe4e974)
- Update 2.Content.md [`9b64674`](https://github.com/Cecilapp/Cecil/commit/9b64674e1cbaa8369d2a0780bd54b1ba03c2a530)
- Update 1.Quick Start.md [`e13e887`](https://github.com/Cecilapp/Cecil/commit/e13e887a5e48a1e767bc5eb84eb3500273b49ca2)

#### [5.62.1](https://github.com/Cecilapp/Cecil/compare/5.62.0...5.62.1)

> 9 November 2021

- fix: a lot of bugs related to i18n [`#1184`](https://github.com/Cecilapp/Cecil/pull/1184)

#### [5.62.0](https://github.com/Cecilapp/Cecil/compare/5.61.0...5.62.0)

> 6 November 2021

- feature: localizes Menus, Sections and url() [`#1180`](https://github.com/Cecilapp/Cecil/pull/1180)

#### [5.61.0](https://github.com/Cecilapp/Cecil/compare/5.60.4...5.61.0)

> 5 November 2021

- feature: filter `site.pages` collection by language [`#1179`](https://github.com/Cecilapp/Cecil/pull/1179)
- Update deps [`#1173`](https://github.com/Cecilapp/Cecil/pull/1173)
- fix: meta tags doc and social entries [`#1167`](https://github.com/Cecilapp/Cecil/pull/1167)
- Update 4.Configuration.md [`b67e4bc`](https://github.com/Cecilapp/Cecil/commit/b67e4bcafd8ea428dd47b0749353652ac5d56c50)

#### [5.60.4](https://github.com/Cecilapp/Cecil/compare/5.60.3...5.60.4)

> 20 October 2021

- chore: disable minify in debug mode [`#1166`](https://github.com/Cecilapp/Cecil/pull/1166)
- Update 4.Configuration.md [`6eeca0b`](https://github.com/Cecilapp/Cecil/commit/6eeca0b209b9ef6fb6943909056cd0369fc3ee0c)
- Update 4.Configuration.md [`de2595e`](https://github.com/Cecilapp/Cecil/commit/de2595ecf7c76732c86c1413d638afaa28690af2)
- Update 4.Configuration.md [`06c8058`](https://github.com/Cecilapp/Cecil/commit/06c805873d2c2359f62c85d45355a455780c9d3c)
- Update 4.Configuration.md [`e06e2ba`](https://github.com/Cecilapp/Cecil/commit/e06e2ba0d949c78d4926e320a2dc2f5cfd90e322)

#### [5.60.3](https://github.com/Cecilapp/Cecil/compare/5.60.2...5.60.3)

> 17 October 2021

- fix: JSON-LD BreadcrumbList on page only [`c675d6d`](https://github.com/Cecilapp/Cecil/commit/c675d6d57991b50de9ed16a11754f4f314158640)
- chore: minify Google Analytics script [`52e22ec`](https://github.com/Cecilapp/Cecil/commit/52e22ec11b641e50817b8024842a1ecd54c625e3)

#### [5.60.2](https://github.com/Cecilapp/Cecil/compare/5.60.1...5.60.2)

> 17 October 2021

- fix: JSON-LD template [`44ba44c`](https://github.com/Cecilapp/Cecil/commit/44ba44cd51491a1f3fe2441f6588bf5a4b9dd2e6)

#### [5.60.1](https://github.com/Cecilapp/Cecil/compare/5.60.0...5.60.1)

> 17 October 2021

- fix: minify JSON-LD template [`898b5ab`](https://github.com/Cecilapp/Cecil/commit/898b5ab39f78344cd5a2cf4d2cf0abc7777e5471)

#### [5.60.0](https://github.com/Cecilapp/Cecil/compare/5.59.3...5.60.0)

> 17 October 2021

- feature: enhance meta tags [`#1164`](https://github.com/Cecilapp/Cecil/pull/1164)

#### [5.59.3](https://github.com/Cecilapp/Cecil/compare/5.59.2...5.59.3)

> 14 October 2021

- fix: json-ld config [`#1162`](https://github.com/Cecilapp/Cecil/pull/1162)
- chore: update deps [`#1161`](https://github.com/Cecilapp/Cecil/pull/1161)
- chore: update meta tags documentation [`84b92f9`](https://github.com/Cecilapp/Cecil/commit/84b92f99fb38e3f884be1a13492a7d60c0719d8c)

#### [5.59.2](https://github.com/Cecilapp/Cecil/compare/5.59.1...5.59.2)

> 14 October 2021

- fix: json-ld [`e5e8e28`](https://github.com/Cecilapp/Cecil/commit/e5e8e28b70bf09ed83b6649b2fd4dff8eca8d3fd)

#### [5.59.1](https://github.com/Cecilapp/Cecil/compare/5.59.0...5.59.1)

> 14 October 2021

- fix: minify structured data [`87950e0`](https://github.com/Cecilapp/Cecil/commit/87950e0a8f3e6cae1d0570600f1c73bc50c7ca14)

#### [5.59.0](https://github.com/Cecilapp/Cecil/compare/5.58.3...5.59.0)

> 14 October 2021

- feature: add structured data to meta tags [`#1160`](https://github.com/Cecilapp/Cecil/pull/1160)
- Update deps [`#1157`](https://github.com/Cecilapp/Cecil/pull/1157)
- Apply fixes from StyleCI [`#1151`](https://github.com/Cecilapp/Cecil/pull/1151)
- chore: update deps [`256531f`](https://github.com/Cecilapp/Cecil/commit/256531f189b9ad0810be26bb79c64a3f2298aee8)
- Update README.md [`d050ef5`](https://github.com/Cecilapp/Cecil/commit/d050ef5eb42aa1c2fccf39f9368346b2f373b3b0)
- Update .editorconfig [`65926fa`](https://github.com/Cecilapp/Cecil/commit/65926fab235b86cd7a4ce5ff42096c8520d69e27)
- fix: favicon URL should be canonical [`4ae60b6`](https://github.com/Cecilapp/Cecil/commit/4ae60b6b4f7b9a7a1074604675bd902e0a30a22c)
- chore: update tests workflow [`01eb661`](https://github.com/Cecilapp/Cecil/commit/01eb66160ee41689887294dd0438e93bf30e81a5)
- Update test.yml [`78109e8`](https://github.com/Cecilapp/Cecil/commit/78109e8f9ae8a9b0b7c123c9ec5a17668ba33c9e)
- Update README.md [`a40116d`](https://github.com/Cecilapp/Cecil/commit/a40116db8cb292a2bc5423d7e352045c91c11f23)

#### [5.58.3](https://github.com/Cecilapp/Cecil/compare/5.58.2...5.58.3)

> 5 August 2021

- fix: Twitter Card image alt [`#1143`](https://github.com/Cecilapp/Cecil/pull/1143)

#### [5.58.2](https://github.com/Cecilapp/Cecil/compare/5.58.1...5.58.2)

> 3 August 2021

- fix: metatags title pagination [`#1142`](https://github.com/Cecilapp/Cecil/pull/1142)
- doc: update metatags configuration [`2098230`](https://github.com/Cecilapp/Cecil/commit/20982306a694e7849abe7cf0aea4a573b08fa39e)
- doc: fix metatags configuration [`b15a191`](https://github.com/Cecilapp/Cecil/commit/b15a191f4be1665f0d8a223d40e7808f0f379b64)
- Update release.yml [`f49436f`](https://github.com/Cecilapp/Cecil/commit/f49436f3a7091584274d704c054cf3e11878d8a3)
- doc: fix metatags configuration [`7daba4c`](https://github.com/Cecilapp/Cecil/commit/7daba4ce159700cdaf630b3d8d2ad2774f9f1b00)
- Update CONTRIBUTING.md [`8f5b5dc`](https://github.com/Cecilapp/Cecil/commit/8f5b5dc1762f6334c04a33c12a0dac92ecbc702a)

#### [5.58.1](https://github.com/Cecilapp/Cecil/compare/5.58.0...5.58.1)

> 1 August 2021

- chore: write version file during release workflow [`#1141`](https://github.com/Cecilapp/Cecil/pull/1141)
- Update release.yml [`cb946e8`](https://github.com/Cecilapp/Cecil/commit/cb946e8da341ed5a5af0fc85fcf99685010de225)
- Update release.yml [`6d8c599`](https://github.com/Cecilapp/Cecil/commit/6d8c599e270597b4a92474bbce586b86d3eae7ac)
- Update release.yml [`ba9c3a8`](https://github.com/Cecilapp/Cecil/commit/ba9c3a82748a0e243341831974ef9b0effeb6bc4)
- Update release.yml [`e032978`](https://github.com/Cecilapp/Cecil/commit/e032978ef05b3b1663897959f28053f890f90ad4)
- Update release.yml [`37410b2`](https://github.com/Cecilapp/Cecil/commit/37410b2435688fff373617ce74aade1e411ae99e)
- Update release.yml [`e3e3fdc`](https://github.com/Cecilapp/Cecil/commit/e3e3fdcb35ee03341303b6f1d9788927efa43c21)

#### [5.58.0](https://github.com/Cecilapp/Cecil/compare/5.57.0...5.58.0)

> 31 July 2021

- feat: add `preg_match_all` filter [`#1138`](https://github.com/Cecilapp/Cecil/pull/1138)
- chore: update deps [`23846f0`](https://github.com/Cecilapp/Cecil/commit/23846f0f330d47138fbb4d56f2bb66b836699207)
- Update 4.Configuration.md [`c82f78f`](https://github.com/Cecilapp/Cecil/commit/c82f78ffe0cca4ab2ce88527057c2d2fcf46c3e8)
- Update 2.Content.md [`00836a6`](https://github.com/Cecilapp/Cecil/commit/00836a608ee9339a7d0f3032e711fa1f5f0520e1)

#### [5.57.0](https://github.com/Cecilapp/Cecil/compare/5.56.6...5.57.0)

> 31 July 2021

- feat: metatags options [`#1140`](https://github.com/Cecilapp/Cecil/pull/1140)
- chore: update deps [`0c3952f`](https://github.com/Cecilapp/Cecil/commit/0c3952fbddd443384cb5d80876fb422240a572f1)

#### [5.56.6](https://github.com/Cecilapp/Cecil/compare/5.56.5...5.56.6)

> 26 July 2021

- fix: commands description and help message [`#1129`](https://github.com/Cecilapp/Cecil/pull/1129)
- Update release.yml [`bf7681f`](https://github.com/Cecilapp/Cecil/commit/bf7681fc2496228c3d9966eb2558ea501a4cf732)
- Update release.yml [`2573f96`](https://github.com/Cecilapp/Cecil/commit/2573f966b3603f0d2b37d715f55a68d70c7cb903)
- Update release.yml [`f54d7a8`](https://github.com/Cecilapp/Cecil/commit/f54d7a8c5254fbc907f39d7e3183ba5dffc7dde1)
- Update release.yml [`b6c1f46`](https://github.com/Cecilapp/Cecil/commit/b6c1f463578dccd7a40736580ffbbb01c62b048a)
- Update release.yml [`e18fc47`](https://github.com/Cecilapp/Cecil/commit/e18fc479d1100da0e9bdc61d2d1e6bfb9c50d947)

#### [5.56.5](https://github.com/Cecilapp/Cecil/compare/5.56.4...5.56.5)

> 25 July 2021

- chore: update skeleton website [`#1128`](https://github.com/Cecilapp/Cecil/pull/1128)
- Update deps [`c78b4f0`](https://github.com/Cecilapp/Cecil/commit/c78b4f093570cc2fe0bbf60c31c68dc9f09820e4)
- Add changelog in release body [`ec5639c`](https://github.com/Cecilapp/Cecil/commit/ec5639c24d9f509c9ad2663d297e184eae863298)

#### [5.56.4](https://github.com/Cecilapp/Cecil/compare/5.56.3...5.56.4)

> 19 July 2021

- Fix feeds [`#1124`](https://github.com/Cecilapp/Cecil/pull/1124)
- Update deps [`569776f`](https://github.com/Cecilapp/Cecil/commit/569776f068e5bff7512373ecc87a8dd23540493e)

#### [5.56.3](https://github.com/Cecilapp/Cecil/compare/5.56.2...5.56.3)

> 19 July 2021

- Fix pagination alias [`#1119`](https://github.com/Cecilapp/Cecil/pull/1119)

#### [5.56.2](https://github.com/Cecilapp/Cecil/compare/5.56.1...5.56.2)

> 19 July 2021

- Fix published pages in collections [`#1122`](https://github.com/Cecilapp/Cecil/pull/1122)
- Update deps [`7498757`](https://github.com/Cecilapp/Cecil/commit/74987573c925e550ea34659ebc2104f86163fc13)
- Update deps [`0040ee2`](https://github.com/Cecilapp/Cecil/commit/0040ee2006af38fce88c73b4cbdce79131eeb4d1)
- Update 2.Content.md [`ab73596`](https://github.com/Cecilapp/Cecil/commit/ab73596691bd5277259a788f9ea2cdee2da6b4f4)
- Update 4.Configuration.md [`96430ce`](https://github.com/Cecilapp/Cecil/commit/96430ceddc51add858b1a3b94ce1e22c9974dd35)
- Update 4.Configuration.md [`d5cfa75`](https://github.com/Cecilapp/Cecil/commit/d5cfa75db9a228b48e65c9cbd8ba386f8144d1e6)

#### [5.56.1](https://github.com/Cecilapp/Cecil/compare/5.56.0...5.56.1)

> 4 July 2021

- Fix: should not delete unpublished pages [`#1112`](https://github.com/Cecilapp/Cecil/pull/1112)
- Update docs [`be22d77`](https://github.com/Cecilapp/Cecil/commit/be22d77505c23ca173cce47a60a6fbb6a1641d95)
- Clean docs [`56afb5c`](https://github.com/Cecilapp/Cecil/commit/56afb5c22a9f2f9b4b566e629510d3b091eaeb35)
- Update 4.Configuration.md [`ff23dc8`](https://github.com/Cecilapp/Cecil/commit/ff23dc8c0ff8b5a9f4d539dff5f8056997b20127)
- Update 7.Library.md [`51e81b5`](https://github.com/Cecilapp/Cecil/commit/51e81b5f51582518e174089ca1271d485c0b4611)
- Update 3.Templates.md [`3851a69`](https://github.com/Cecilapp/Cecil/commit/3851a696675c4e5d53421afb89df5a650d8ba2e3)
- Update 5.Commands.md [`10e61a4`](https://github.com/Cecilapp/Cecil/commit/10e61a44a43bce55d5cad6c88548b68d031f8b0f)
- Update 4.Configuration.md [`6d5acd4`](https://github.com/Cecilapp/Cecil/commit/6d5acd4adcdcefb0c4b3fcabd1fc59bc65ade061)
- Update 4.Configuration.md [`24eeba6`](https://github.com/Cecilapp/Cecil/commit/24eeba605ec7b63419503ddc0627de9b3f21eb4b)

#### [5.56.0](https://github.com/Cecilapp/Cecil/compare/5.55.1...5.56.0)

> 30 June 2021

- Feature: `preg_split` filter [`#1109`](https://github.com/Cecilapp/Cecil/pull/1109)

#### [5.55.1](https://github.com/Cecilapp/Cecil/compare/5.55.0...5.55.1)

> 30 June 2021

- Fix taxonomies front matter [`#1107`](https://github.com/Cecilapp/Cecil/pull/1107)
- Fix tests suite [`#1101`](https://github.com/Cecilapp/Cecil/pull/1101)
- Update deps [`793e10e`](https://github.com/Cecilapp/Cecil/commit/793e10eab74bd6ea6b0ba0602043eabcbf0d9caf)
- Create bug_report.yml [`87de2ac`](https://github.com/Cecilapp/Cecil/commit/87de2ac5a7ba169a4c1347853c6fef8100cf8a5e)
- Create feature_request.yml [`e41e549`](https://github.com/Cecilapp/Cecil/commit/e41e549f56b4baec5e0bdaaf46d71e25c70ecbdd)
- Update bug_report.yml [`4d2e3d0`](https://github.com/Cecilapp/Cecil/commit/4d2e3d080bf02d2e742b0f30e52ff59a4dd07776)
- Update bug_report.yml [`9517b21`](https://github.com/Cecilapp/Cecil/commit/9517b21b34e0cd6edcd8430474dbb37166530723)
- Update bug_report.yml [`a492ccd`](https://github.com/Cecilapp/Cecil/commit/a492ccdaba640bfc875a4ad042fa4b668d0886ed)
- Update feature_request.md [`048a8da`](https://github.com/Cecilapp/Cecil/commit/048a8daaa66abbaaeafdec72bde3c6ec8b662b9d)
- Update and rename bug_report._md to bug_report.md [`7033fc2`](https://github.com/Cecilapp/Cecil/commit/7033fc2828ffa7d61d889413202bb1c0523def2a)
- Update bug_report.yml [`16a8b25`](https://github.com/Cecilapp/Cecil/commit/16a8b25eb4657657def38b16783ada97dfdb8f9d)
- Update bug_report.yml [`a65b457`](https://github.com/Cecilapp/Cecil/commit/a65b457e45b11d1e3683fb0532d7d17cae80da77)
- Update feature_request.yml [`56f1cb2`](https://github.com/Cecilapp/Cecil/commit/56f1cb2690d2fe11a90b4ac284b3139e771c03da)
- Update bug_report.yml [`3d0224f`](https://github.com/Cecilapp/Cecil/commit/3d0224f5ac79c60f1b65631fc6ca4e0ece34bcd3)
- Update config.yml [`1e27f49`](https://github.com/Cecilapp/Cecil/commit/1e27f491d0b30d0c1c4f15f600b720b4f02e2f7b)
- Update bug_report.md [`9a62891`](https://github.com/Cecilapp/Cecil/commit/9a62891c0dcc532e58526f68d8e5369a82131aa5)
- Update feature_request.md [`a8b9c6d`](https://github.com/Cecilapp/Cecil/commit/a8b9c6d285bec601648881546c57032abe7a43ac)
- Update feature_request.yml [`330bb9d`](https://github.com/Cecilapp/Cecil/commit/330bb9d30315444d1c21bf297c929fcc55501e90)
- Update bug_report.yml [`b0ca067`](https://github.com/Cecilapp/Cecil/commit/b0ca0670e164e1bb999ce281dc744e6f6bb123af)
- Update feature_request.yml [`21590e0`](https://github.com/Cecilapp/Cecil/commit/21590e012e9948b12b815d592deadea144732479)
- Update feature_request.yml [`108b43d`](https://github.com/Cecilapp/Cecil/commit/108b43d046186695baa816d83ee7628ed27945e0)
- Rename bug_report.md to bug_report._md [`c7570e4`](https://github.com/Cecilapp/Cecil/commit/c7570e487f1aaa6c68f049338c0df5db846854be)

#### [5.55.0](https://github.com/Cecilapp/Cecil/compare/5.54.0...5.55.0)

> 26 June 2021

- Feature: ToC in Markdown [`#1100`](https://github.com/Cecilapp/Cecil/pull/1100)
- Update deps [`fe88129`](https://github.com/Cecilapp/Cecil/commit/fe881291293f1a2ec2e9bee23a8f80f01f797140)

#### [5.54.0](https://github.com/Cecilapp/Cecil/compare/5.53.1...5.54.0)

> 22 June 2021

- Add templates fallback for homepage [`#1097`](https://github.com/Cecilapp/Cecil/pull/1097)

#### [5.53.1](https://github.com/Cecilapp/Cecil/compare/5.53.0...5.53.1)

> 21 June 2021

- Fix skeleton [`#1096`](https://github.com/Cecilapp/Cecil/pull/1096)

#### [5.53.0](https://github.com/Cecilapp/Cecil/compare/5.52.2...5.53.0)

> 20 June 2021

- Enhances layout fallback [`#1095`](https://github.com/Cecilapp/Cecil/pull/1095)

#### [5.52.2](https://github.com/Cecilapp/Cecil/compare/5.52.1...5.52.2)

> 17 June 2021

- `index` is home page [`#1093`](https://github.com/Cecilapp/Cecil/pull/1093)
- Update 2.Content.md [`0aaf160`](https://github.com/Cecilapp/Cecil/commit/0aaf160d9531bccbdcb59523adc86bc303e22cee)
- Update 3.Templates.md [`5d271fb`](https://github.com/Cecilapp/Cecil/commit/5d271fb88207beaddeefab6d2278d49a10fb616d)

#### [5.52.1](https://github.com/Cecilapp/Cecil/compare/5.52.0...5.52.1)

> 17 June 2021

- Fix exclude feature [`#1092`](https://github.com/Cecilapp/Cecil/pull/1092)
- Clean code [`2c906c8`](https://github.com/Cecilapp/Cecil/commit/2c906c800c78476b8f3a367f79d4738ba85a552d)
- Update deps [`02eb894`](https://github.com/Cecilapp/Cecil/commit/02eb894b4316736d71d2feafe17a641d2cee6a2d)
- Update 4.Configuration.md [`cdf3858`](https://github.com/Cecilapp/Cecil/commit/cdf38583f4b780400d84f5afcfbd79ca308bd94b)

#### [5.52.0](https://github.com/Cecilapp/Cecil/compare/5.51.0...5.52.0)

> 15 June 2021

- Better remote assets handling [`#1090`](https://github.com/Cecilapp/Cecil/pull/1090)

#### [5.51.0](https://github.com/Cecilapp/Cecil/compare/5.50.3...5.51.0)

> 15 June 2021

- Add Sass source map support [`#1086`](https://github.com/Cecilapp/Cecil/pull/1086)

#### [5.50.3](https://github.com/Cecilapp/Cecil/compare/5.50.2...5.50.3)

> 14 June 2021

- Fix Open Graph alt image [`#1085`](https://github.com/Cecilapp/Cecil/pull/1085)
- Update deps [`806f7f1`](https://github.com/Cecilapp/Cecil/commit/806f7f17ffe5ff5aaccd315153a053acb82778f5)
- Clean code [`19b8c88`](https://github.com/Cecilapp/Cecil/commit/19b8c887ee3eef78926389bb2efb8bf9c60c8917)

#### [5.50.2](https://github.com/Cecilapp/Cecil/compare/5.50.1...5.50.2)

> 10 June 2021

- Fix debug mode [`#1084`](https://github.com/Cecilapp/Cecil/pull/1084)

#### [5.50.1](https://github.com/Cecilapp/Cecil/compare/5.50.0...5.50.1)

> 10 June 2021

- Fix skeleton layout [`48c41ee`](https://github.com/Cecilapp/Cecil/commit/48c41ee9969f8d3f5b76e8e6ff03099acc67997d)

#### [5.50.0](https://github.com/Cecilapp/Cecil/compare/5.49.5...5.50.0)

> 10 June 2021

- Feature: clear cache commands [`#1081`](https://github.com/Cecilapp/Cecil/pull/1081)

#### [5.49.5](https://github.com/Cecilapp/Cecil/compare/5.49.4...5.49.5)

> 6 June 2021

- Fix serve command double run [`#1079`](https://github.com/Cecilapp/Cecil/pull/1079)

#### [5.49.4](https://github.com/Cecilapp/Cecil/compare/5.49.3...5.49.4)

> 6 June 2021

- Fix SCSSPHP deprecations [`#1076`](https://github.com/Cecilapp/Cecil/pull/1076)

#### [5.49.3](https://github.com/Cecilapp/Cecil/compare/5.49.2...5.49.3)

> 6 June 2021

- Fix: do not save asset if file already exists [`#1075`](https://github.com/Cecilapp/Cecil/pull/1075)
- Update deps and changelog [`ae7146d`](https://github.com/Cecilapp/Cecil/commit/ae7146d4cc6521358bca983f334b331b7d24b8bc)

#### [5.49.2](https://github.com/Cecilapp/Cecil/compare/5.49.1...5.49.2)

> 5 June 2021

- Fix default list of excluded static files [`#1074`](https://github.com/Cecilapp/Cecil/pull/1074)

#### [5.49.1](https://github.com/Cecilapp/Cecil/compare/5.49.0...5.49.1)

> 4 June 2021

- Fix cache [`#1071`](https://github.com/Cecilapp/Cecil/pull/1071)

#### [5.49.0](https://github.com/Cecilapp/Cecil/compare/5.48.1...5.49.0)

> 1 June 2021

- Asset cache optimization [`#1070`](https://github.com/Cecilapp/Cecil/pull/1070)

#### [5.48.1](https://github.com/Cecilapp/Cecil/compare/5.48.0...5.48.1)

> 27 May 2021

- Fix asset bundle path [`#1068`](https://github.com/Cecilapp/Cecil/pull/1068)
- Update 3.Templates.md [`61d9ca4`](https://github.com/Cecilapp/Cecil/commit/61d9ca4a5f1d9e4ecee1d54b931ba556c29af06b)
- Update Extension.php [`6683622`](https://github.com/Cecilapp/Cecil/commit/6683622601fbcc1f9350d9c429835ecc5241da73)
- Reorder assets default configuration [`5f6788e`](https://github.com/Cecilapp/Cecil/commit/5f6788e0a1ad4ba058b5ec1dc23f7d01d7d21604)
- Update config.php [`6e971d7`](https://github.com/Cecilapp/Cecil/commit/6e971d7edfb5e42665b8d6373659b261519531fc)

#### [5.48.0](https://github.com/Cecilapp/Cecil/compare/5.47.0...5.48.0)

> 23 May 2021

- Add fingerprint filter [`#1067`](https://github.com/Cecilapp/Cecil/pull/1067)

#### [5.47.0](https://github.com/Cecilapp/Cecil/compare/5.46.2...5.47.0)

> 23 May 2021

- Save asset without `url` filter [`#1066`](https://github.com/Cecilapp/Cecil/pull/1066)

#### [5.46.2](https://github.com/Cecilapp/Cecil/compare/5.46.1...5.46.2)

> 23 May 2021

- Fix html filter options [`#1065`](https://github.com/Cecilapp/Cecil/pull/1065)
- Update .scrutinizer.yml [`03a5dc1`](https://github.com/Cecilapp/Cecil/commit/03a5dc1f9476da9fcf1fec234e6278a94d30f7f7)

#### [5.46.1](https://github.com/Cecilapp/Cecil/compare/5.46.0...5.46.1)

> 20 May 2021

- Fix Asset save in case of ignored [`#1063`](https://github.com/Cecilapp/Cecil/pull/1063)
- Update deps [`#1057`](https://github.com/Cecilapp/Cecil/pull/1057)
- Update 3.Templates.md [`fa24db2`](https://github.com/Cecilapp/Cecil/commit/fa24db272ba2ba3d12262318c532beb288e505b2)
- Update 3.Templates.md [`7d84d1d`](https://github.com/Cecilapp/Cecil/commit/7d84d1df81e3a5798a359b594b0e93071da69c5c)

#### [5.46.0](https://github.com/Cecilapp/Cecil/compare/5.45.6...5.46.0)

> 17 May 2021

- Add CSS preload option to html filter [`#1056`](https://github.com/Cecilapp/Cecil/pull/1056)

#### [5.45.6](https://github.com/Cecilapp/Cecil/compare/5.45.5...5.45.6)

> 16 May 2021

- Enhance template error message [`#1053`](https://github.com/Cecilapp/Cecil/pull/1053)
- Update Util class [`#1050`](https://github.com/Cecilapp/Cecil/pull/1050)
- Update deps [`34279d1`](https://github.com/Cecilapp/Cecil/commit/34279d12dd9f236530c9515c95b369269f95c5fb)

#### [5.45.5](https://github.com/Cecilapp/Cecil/compare/5.45.4...5.45.5)

> 13 May 2021

- Fix empty remote asset [`#1045`](https://github.com/Cecilapp/Cecil/pull/1045)

#### [5.45.4](https://github.com/Cecilapp/Cecil/compare/5.45.3...5.45.4)

> 13 May 2021

- Fix remote asset [`#1044`](https://github.com/Cecilapp/Cecil/pull/1044)

#### [5.45.3](https://github.com/Cecilapp/Cecil/compare/5.45.2...5.45.3)

> 12 May 2021

- Fix file_get_contents [`#1042`](https://github.com/Cecilapp/Cecil/pull/1042)

#### [5.45.2](https://github.com/Cecilapp/Cecil/compare/5.45.1...5.45.2)

> 12 May 2021

- Can change asset filename for single file too [`#1041`](https://github.com/Cecilapp/Cecil/pull/1041)
- Update README.md [`cd68b89`](https://github.com/Cecilapp/Cecil/commit/cd68b8904b287b2bf11494e6cb7a81eaeb426c32)
- Update 3.Templates.md [`763b21f`](https://github.com/Cecilapp/Cecil/commit/763b21fff668f5b4a0e5420f2a93f89f705e79aa)
- Update dev deps [`9ffcb86`](https://github.com/Cecilapp/Cecil/commit/9ffcb86f79d3a374ec78fb42c9fa9bcb59d593cb)
- Add sponsors [`aeeac0b`](https://github.com/Cecilapp/Cecil/commit/aeeac0b07a28493e2e1d326fedb5e5cf541ca611)
- Update README.md [`87bf365`](https://github.com/Cecilapp/Cecil/commit/87bf365ee39a5bdf867bde695f32c9b9dd18dbbb)
- Add contributing link [`4e624d6`](https://github.com/Cecilapp/Cecil/commit/4e624d6a8056cd368071c852bd3274b12545411f)
- Fix sponsors logo [`6ddbbf1`](https://github.com/Cecilapp/Cecil/commit/6ddbbf1caa045c2c151c42979cb358f710486aa8)

#### [5.45.1](https://github.com/Cecilapp/Cecil/compare/5.45.0...5.45.1)

> 8 May 2021

- Fix remote asset handling [`#1039`](https://github.com/Cecilapp/Cecil/pull/1039)
- Update assets.html.twig [`1270f48`](https://github.com/Cecilapp/Cecil/commit/1270f48a9bfee6321e92b5a68b72c02246f82526)
- Update docs [`e740afb`](https://github.com/Cecilapp/Cecil/commit/e740afb9bf27361227513e578e5d31fe4079ccd7)
- Fix Asset function documentation [`deec052`](https://github.com/Cecilapp/Cecil/commit/deec0522e8984e27f5bae10df683b73e2dc627a2)
- Update deps [`ece77ef`](https://github.com/Cecilapp/Cecil/commit/ece77efbed0247c98e59932161a345491959bac4)
- Clean comments [`211b3ed`](https://github.com/Cecilapp/Cecil/commit/211b3ed7a3bc23ec46f6125b90e145b570110bcb)
- Update assets.html.twig [`e812f26`](https://github.com/Cecilapp/Cecil/commit/e812f263b7f877d95d1e2004a1441c5ae0315ef8)
- Update 3.Templates.md [`7e60a0a`](https://github.com/Cecilapp/Cecil/commit/7e60a0a1ce650fc967d1c204f68b0e9572a6010c)
- Update 3.Templates.md [`07dbf26`](https://github.com/Cecilapp/Cecil/commit/07dbf2638dff1b58b6a6d90f54257f58c5ce30bc)
- Update 3.Templates.md [`444c0d1`](https://github.com/Cecilapp/Cecil/commit/444c0d1db0a93953edcc4d000d3f8607e759003a)
- Update 4.Configuration.md [`c114d58`](https://github.com/Cecilapp/Cecil/commit/c114d587bbed0d2188a87632bb6993a7536edc8b)
- Update 4.Configuration.md [`cb9c328`](https://github.com/Cecilapp/Cecil/commit/cb9c328e904fe9849c72e8041f3155ea4e3bac94)
- Update 3.Templates.md [`debde48`](https://github.com/Cecilapp/Cecil/commit/debde484faf1fdd643c51535dcbde619b3a482be)

#### [5.45.0](https://github.com/Cecilapp/Cecil/compare/5.44.0...5.45.0)

> 6 May 2021

- Handles and cache remote assets [`#1038`](https://github.com/Cecilapp/Cecil/pull/1038)
- Update deps [`a096295`](https://github.com/Cecilapp/Cecil/commit/a096295e7116f91ecf1847cf39998b2eb05ba27f)
- Update docs [`e35781a`](https://github.com/Cecilapp/Cecil/commit/e35781a1fe67437902aa277319581e9cb80247c8)
- Update 3.Templates.md [`9f053ec`](https://github.com/Cecilapp/Cecil/commit/9f053ecf55ae4e77174753a6c36eff7e3b4fe0ed)
- Update 4.Configuration.md [`a95c411`](https://github.com/Cecilapp/Cecil/commit/a95c411e94425077d01c77632806c0dea0f373ba)

#### [5.44.0](https://github.com/Cecilapp/Cecil/compare/5.43.0...5.44.0)

> 3 May 2021

- Section circular navigation [`#1030`](https://github.com/Cecilapp/Cecil/pull/1030)
- Update docs [`c700b7a`](https://github.com/Cecilapp/Cecil/commit/c700b7a163a6d273be9d87ebdeaf5834d1f93268)
- Update docs [`dcf6217`](https://github.com/Cecilapp/Cecil/commit/dcf6217cffcfd3c1ab6e10f39c8b99838f681525)
- Update 2.Content.md [`e0960d5`](https://github.com/Cecilapp/Cecil/commit/e0960d59146196cd077510b6ceaa68f5c402f9bf)
- Update 2.Content.md [`669e272`](https://github.com/Cecilapp/Cecil/commit/669e2728458fb3c92e136bc66757756ccddab205)

#### [5.43.0](https://github.com/Cecilapp/Cecil/compare/5.42.15...5.43.0)

> 2 May 2021

- Cascading front matter [`#1028`](https://github.com/Cecilapp/Cecil/pull/1028)
- Fix "Undefined index: Content-Type" [`#1025`](https://github.com/Cecilapp/Cecil/pull/1025)
- Update dev deps [`37b6ae6`](https://github.com/Cecilapp/Cecil/commit/37b6ae6989ff2523a8016082821069276c7f123e)

#### [5.42.15](https://github.com/Cecilapp/Cecil/compare/5.42.14...5.42.15)

> 26 April 2021

- Fix #1019 [`#1019`](https://github.com/Cecilapp/Cecil/issues/1019)
- Add auto-changelog [`5f57c3a`](https://github.com/Cecilapp/Cecil/commit/5f57c3a62b00b3cea7102004ba7044f5501d0752)
- Update deps [`53dfa60`](https://github.com/Cecilapp/Cecil/commit/53dfa6039cc198ec3598be1dad8879cc56cf27fc)
- Update deps [`a5bc073`](https://github.com/Cecilapp/Cecil/commit/a5bc0735470eac6205eb94573865f23ddc43706f)
- Update deps [`22e78a9`](https://github.com/Cecilapp/Cecil/commit/22e78a9659d2af54cea2c64ea73281e784483a46)
- Update deps [`21587c7`](https://github.com/Cecilapp/Cecil/commit/21587c768f135b624e66d4be8483bdc40c42bbcc)
- Update deps [`c8fc2a2`](https://github.com/Cecilapp/Cecil/commit/c8fc2a27ab4680c1c3960e1aead879422cd5c7b9)
- Create CONTRIBUTING.md [`6522415`](https://github.com/Cecilapp/Cecil/commit/6522415628a09e54251dc3d5edcdc18d97024cdf)
- Create index.fr.md [`c49f1f8`](https://github.com/Cecilapp/Cecil/commit/c49f1f832b2be91b537a8b8e3ca0d1254eea7e1d)
- Update VERSION [`aef4bde`](https://github.com/Cecilapp/Cecil/commit/aef4bde951dcb9a03336f64dac74c30b12ddcca4)
- Update composer.json [`79a3e4a`](https://github.com/Cecilapp/Cecil/commit/79a3e4a9c5d425591d55777902dc69db19eada19)
- Update index.md [`60e579a`](https://github.com/Cecilapp/Cecil/commit/60e579a2a47da605acea99f758ac6007f9acdb76)
- Update README.md [`81a7eb1`](https://github.com/Cecilapp/Cecil/commit/81a7eb13826dbfdb09cd5f0112c0a9ca99be142e)
- Update README.md [`eb9ba36`](https://github.com/Cecilapp/Cecil/commit/eb9ba361b08fa976228b2570a6f80c9fb052023f)

#### [5.42.14](https://github.com/Cecilapp/Cecil/compare/5.42.13...5.42.14)

> 31 March 2021

- Fix metatags [`#1020`](https://github.com/Cecilapp/Cecil/pull/1020)
- Update deps [`6b455d3`](https://github.com/Cecilapp/Cecil/commit/6b455d3b0fc7e1b6d56f6264edfb2e689adf3e2b)
- Update deps [`5a27885`](https://github.com/Cecilapp/Cecil/commit/5a27885ad386e0beff972878a8246b2f89facdc5)
- Update bug_report.md [`4e76318`](https://github.com/Cecilapp/Cecil/commit/4e763184bf0d547075787d43d3b354a457d9bae8)
- Update feature_request.md [`fa6c32b`](https://github.com/Cecilapp/Cecil/commit/fa6c32b269dcf607a415439bc6a2eb8a99bb8ff5)
- Disable PHP 8.1 tests (temporary) [`23edbc4`](https://github.com/Cecilapp/Cecil/commit/23edbc4e25ed822303d670da98f655255a137237)
- Update pull_request_template.md [`75fbbb7`](https://github.com/Cecilapp/Cecil/commit/75fbbb7bdbbcdd5b14c6c811dd7962717b0f8b3c)
- Update bug_report.md [`2c05fc7`](https://github.com/Cecilapp/Cecil/commit/2c05fc79013e242b10b97fa38206de33fb20dfbe)
- Update pull_request_template.md [`6669459`](https://github.com/Cecilapp/Cecil/commit/6669459e55ab340c327cbc021ab190c7cde70693)

#### [5.42.13](https://github.com/Cecilapp/Cecil/compare/5.42.12...5.42.13)

> 27 March 2021

- Fix file permissions for LICENSE and README.md [`#1013`](https://github.com/Cecilapp/Cecil/pull/1013)
- Update composer.lock [`78d0fe5`](https://github.com/Cecilapp/Cecil/commit/78d0fe5153969ee90af04c758e01e02962d0a930)
- Update deps [`2bd635e`](https://github.com/Cecilapp/Cecil/commit/2bd635e2df6a90ca6f3b7d1d49f1b32506f4ebf0)
- Update VERSION [`287eaac`](https://github.com/Cecilapp/Cecil/commit/287eaac335064989fc675327d8b036548f0a2cbf)

#### [5.42.12](https://github.com/Cecilapp/Cecil/compare/5.42.11...5.42.12)

> 3 March 2021

- Fix single quote causing error [`#1004`](https://github.com/Cecilapp/Cecil/pull/1004)
- deps dev(deps-dev): bump phpstan/phpstan from 0.12.67 to 0.12.68 [`#986`](https://github.com/Cecilapp/Cecil/pull/986)
- Update deps [`51ad56b`](https://github.com/Cecilapp/Cecil/commit/51ad56b5233b352f70b44a7d084d709789e269ab)
- Update deps [`ef89e6d`](https://github.com/Cecilapp/Cecil/commit/ef89e6d0c497dc6594c05556d8090fa21b16c9e8)
- Update Utils [`9fa8830`](https://github.com/Cecilapp/Cecil/commit/9fa8830de61ecad4fe574d9e49155939c754714d)
- Update deps [`10fb08a`](https://github.com/Cecilapp/Cecil/commit/10fb08a01a066299d577cf943a1e4f5d4cfe43a1)
- Update deps and bump version [`b2bac9a`](https://github.com/Cecilapp/Cecil/commit/b2bac9a10c3b922b97676ff9913c3f1618b2c3af)
- Update deps [`3ddf905`](https://github.com/Cecilapp/Cecil/commit/3ddf905d0920eefeecb33c1067464a6ff4e1e4cf)
- Update deps [`fcd3811`](https://github.com/Cecilapp/Cecil/commit/fcd3811b84369736e6f2f038a27b9eb516aa14b5)
- Update Util.php [`bf86737`](https://github.com/Cecilapp/Cecil/commit/bf86737e51678089ae25fdfa01ffb26e4063797d)

#### [5.42.11](https://github.com/Cecilapp/Cecil/compare/5.42.10...5.42.11)

> 20 January 2021

- Fix feeds [`#987`](https://github.com/Cecilapp/Cecil/pull/987)
- deps dev(deps-dev): bump phpstan/phpstan from 0.12.66 to 0.12.67 [`#985`](https://github.com/Cecilapp/Cecil/pull/985)
- Update deps [`9fcd286`](https://github.com/Cecilapp/Cecil/commit/9fcd286d895ad7bac7a55d49e67a2c39e8968d39)
- Clean Composer scripts [`48e315f`](https://github.com/Cecilapp/Cecil/commit/48e315f8e45342d460e3247b6dc33ae312b002ed)
- Update deps [`a36d90a`](https://github.com/Cecilapp/Cecil/commit/a36d90acb9aaa7280940110109168921cd52eeb3)
- Create dependabot.yml [`73261cb`](https://github.com/Cecilapp/Cecil/commit/73261cb2a91c083c1c19df5519cfa3679a4d2327)
- Fix default page model [`b96ce7f`](https://github.com/Cecilapp/Cecil/commit/b96ce7f8b28f63f9aef20909714f71d3c8b4fe63)
- Update 3.Templates.md [`e14251a`](https://github.com/Cecilapp/Cecil/commit/e14251ad522d866d899950ae748403d4cfc9d617)
- Update .scrutinizer.yml [`730cfc1`](https://github.com/Cecilapp/Cecil/commit/730cfc1a79d18f28ca02973ad8c2772e40bcfb27)

#### [5.42.10](https://github.com/Cecilapp/Cecil/compare/5.42.9...5.42.10)

> 5 January 2021

- Fix path exclusion in static files copy step [`#981`](https://github.com/Cecilapp/Cecil/pull/981)

#### [5.42.9](https://github.com/Cecilapp/Cecil/compare/5.42.8...5.42.9)

> 4 January 2021

- Fix static copy target [`#980`](https://github.com/Cecilapp/Cecil/pull/980)

#### [5.42.8](https://github.com/Cecilapp/Cecil/compare/5.42.7...5.42.8)

> 4 January 2021

- Update dot-access-data version [`#979`](https://github.com/Cecilapp/Cecil/pull/979)
- Update composer.lock [`5ad5dcf`](https://github.com/Cecilapp/Cecil/commit/5ad5dcf0d311a14023cd3c9027b69f09a13f6429)
- Update SCSS PHP [`51faf60`](https://github.com/Cecilapp/Cecil/commit/51faf601df8c6ecfcf960df16f174b7470b831e0)

#### [5.42.7](https://github.com/Cecilapp/Cecil/compare/5.42.6...5.42.7)

> 29 December 2020

- Fix minify PHP 8 compatibility [`#977`](https://github.com/Cecilapp/Cecil/pull/977)
- Bump matthiasmullie/minify from 1.3.64 to 1.3.65 [`ea5f102`](https://github.com/Cecilapp/Cecil/commit/ea5f1028d15f03ab851d3b81d9c4f55bace2e241)
- Update test.yml [`49fef50`](https://github.com/Cecilapp/Cecil/commit/49fef50ef4709e653a8c79782a16c397cc62f454)
- Update test.yml [`8115cb3`](https://github.com/Cecilapp/Cecil/commit/8115cb373add8015a0d8147e128e33dbe222f068)
- Merge pull request #975 from Cecilapp/dependabot/composer/matthiasmullie/minify-1.3.65 [`634062b`](https://github.com/Cecilapp/Cecil/commit/634062bd194a0768af94b7775741b02aa0070fb7)

#### [5.42.6](https://github.com/Cecilapp/Cecil/compare/5.42.5...5.42.6)

> 25 December 2020

- Fix minify [`#974`](https://github.com/Cecilapp/Cecil/pull/974)

#### [5.42.5](https://github.com/Cecilapp/Cecil/compare/5.42.4...5.42.5)

> 22 December 2020

- Fix Asset log [`#973`](https://github.com/Cecilapp/Cecil/pull/973)
- Add static code analysis [`#971`](https://github.com/Cecilapp/Cecil/pull/971)
- Update 3.Templates.md [`e1e0d35`](https://github.com/Cecilapp/Cecil/commit/e1e0d35210123f52203e1f19b8d0410ab979c2b9)
- Update 4.Configuration.md [`00b5d44`](https://github.com/Cecilapp/Cecil/commit/00b5d448974de6804c77d6061fa54af6c1cc429e)
- Update 3.Templates.md [`3af87ef`](https://github.com/Cecilapp/Cecil/commit/3af87ef86fc0f072692a488738cfc806138c2a97)
- Update 2.Content.md [`c87d641`](https://github.com/Cecilapp/Cecil/commit/c87d64100c5aa803fba77f2e8aedde8f710e3dc4)

#### [5.42.4](https://github.com/Cecilapp/Cecil/compare/5.42.3...5.42.4)

> 19 December 2020

- Rollback previous fix... [`#961`](https://github.com/Cecilapp/Cecil/pull/961)
- Fix date of docs files. [`24edbf5`](https://github.com/Cecilapp/Cecil/commit/24edbf5b3c815a5f07d2f0664fdffbcf4909cfbd)
- Update docs.yml [`071fea9`](https://github.com/Cecilapp/Cecil/commit/071fea94483b84c09c63f20e118e2084a50e89ac)
- Update 2.Content.md [`051e11c`](https://github.com/Cecilapp/Cecil/commit/051e11c7b1ce16e41d721d67edd29b316551fb44)

#### [5.42.3](https://github.com/Cecilapp/Cecil/compare/5.42.2...5.42.3)

> 19 December 2020

- Fix Page date (CTime) [`#960`](https://github.com/Cecilapp/Cecil/pull/960)

#### [5.42.2](https://github.com/Cecilapp/Cecil/compare/5.42.1...5.42.2)

> 15 December 2020

- Fix `data.json.twig` [`#959`](https://github.com/Cecilapp/Cecil/pull/959)

#### [5.42.1](https://github.com/Cecilapp/Cecil/compare/5.42.0...5.42.1)

> 15 December 2020

- Fix page.json.twig pagination links [`#958`](https://github.com/Cecilapp/Cecil/pull/958)

#### [5.42.0](https://github.com/Cecilapp/Cecil/compare/5.41.1...5.42.0)

> 15 December 2020

- Get front matter variables [`#957`](https://github.com/Cecilapp/Cecil/pull/957)

#### [5.41.1](https://github.com/Cecilapp/Cecil/compare/5.41.0...5.41.1)

> 15 December 2020

- Fix path to local generators [`#955`](https://github.com/Cecilapp/Cecil/pull/955)
- Clean code [`#954`](https://github.com/Cecilapp/Cecil/pull/954)
- Enhances test workflow [`8669225`](https://github.com/Cecilapp/Cecil/commit/8669225de06c43f7052515dd3878114943eeab99)
- Update .scrutinizer.yml [`b9d8967`](https://github.com/Cecilapp/Cecil/commit/b9d89676ea64592b605aefee5978471dfafe9ab9)
- Cache PHP extensions [`13afa65`](https://github.com/Cecilapp/Cecil/commit/13afa65c65ee005e33bf6ac0acfe71f7342d44b3)
- Delete .codeclimate.yml [`75dd62e`](https://github.com/Cecilapp/Cecil/commit/75dd62eb59b497a18001bae7066c172f3d603af4)
- Update README.md [`62c0af0`](https://github.com/Cecilapp/Cecil/commit/62c0af05d36decd1966a1d583747190c4dc65250)
- Fix workflows [`9bc1ffe`](https://github.com/Cecilapp/Cecil/commit/9bc1ffeb7231ccc698d892fd5f0fd5f05b146418)
- Update .scrutinizer.yml [`943cf1d`](https://github.com/Cecilapp/Cecil/commit/943cf1dd2159cf9b59b91c794461c42afc12dd0b)
- Update test.yml [`6660f76`](https://github.com/Cecilapp/Cecil/commit/6660f761297498bbf55f26591cd71b350e854248)
- Update .scrutinizer.yml [`085f24b`](https://github.com/Cecilapp/Cecil/commit/085f24b797abb7148592c3c177ab5f7b03cc029d)
- Scrutinizer coverage? [`f66011a`](https://github.com/Cecilapp/Cecil/commit/f66011a0aafd0f3967b21919725a1b671c52c8a0)
- Update README.md [`6a0b831`](https://github.com/Cecilapp/Cecil/commit/6a0b831cee6ee99ab2ff70bdeb212abb5dead958)
- Update test.yml [`60be16b`](https://github.com/Cecilapp/Cecil/commit/60be16b34de0239355a84e6fb2970b21a822cb46)
- Update test.yml [`e89f093`](https://github.com/Cecilapp/Cecil/commit/e89f093bc4fa3b66b5556adaacbc300c95331986)
- Update test.yml [`a33c297`](https://github.com/Cecilapp/Cecil/commit/a33c29734d8d88035d3d9e2faab106852a2e7145)
- Update README.md [`42c6bf7`](https://github.com/Cecilapp/Cecil/commit/42c6bf7ebc30996f16f97abee1ab669f84cf7246)
- Update 7.Library.md [`e5fbfc3`](https://github.com/Cecilapp/Cecil/commit/e5fbfc3a923e07c8c9fa9e54e40013a521f70593)
- Update .scrutinizer.yml [`a454c23`](https://github.com/Cecilapp/Cecil/commit/a454c23c05b7ed3e0c8490e5aec4162325289543)
- Update .scrutinizer.yml [`aa561d2`](https://github.com/Cecilapp/Cecil/commit/aa561d2862eb2aff993e6f82e311f9253cb1e5d2)
- Update test.yml [`f4ccbd0`](https://github.com/Cecilapp/Cecil/commit/f4ccbd05a938d162982f281509c35e561f9e5952)
- Update test.yml [`be92671`](https://github.com/Cecilapp/Cecil/commit/be9267115c3ccefeb3e0801d479a922cff79d030)
- Update test.yml [`5218e65`](https://github.com/Cecilapp/Cecil/commit/5218e6599b4f173737eaf0bad9aa0fc2701f004f)
- Update test.yml [`7c34a25`](https://github.com/Cecilapp/Cecil/commit/7c34a250d849b9570ba2fdd79194861128eb5769)
- Update test.yml [`59c33b2`](https://github.com/Cecilapp/Cecil/commit/59c33b2e7b5910491e9f52250024e3fd856f1560)
- Update test.yml [`12d06e0`](https://github.com/Cecilapp/Cecil/commit/12d06e0e891eb91b47cbd36ce34dc71511ffbdd6)
- Update test.yml [`53461a6`](https://github.com/Cecilapp/Cecil/commit/53461a6a2c314ae9ed6ff7b10e6d1b29dbbebcdb)
- Update test.yml [`bec0a88`](https://github.com/Cecilapp/Cecil/commit/bec0a88656e4dd985e5727a66826a8de2d7f92ad)
- Update test.yml [`d9cf9be`](https://github.com/Cecilapp/Cecil/commit/d9cf9be0b6c5120b95f299c6148a3efac26ce48f)
- Update config.yml [`684d770`](https://github.com/Cecilapp/Cecil/commit/684d770725b8d1e3ffa7a1bd53bbac8c67529997)
- Update config.yml [`f02dceb`](https://github.com/Cecilapp/Cecil/commit/f02dcebfb1dd52a3b50d4e82f36159504fca6fd4)
- Update .scrutinizer.yml [`27ba9a0`](https://github.com/Cecilapp/Cecil/commit/27ba9a0f763bcb51132118a6998c8579641b1750)
- Update .scrutinizer.yml [`d375488`](https://github.com/Cecilapp/Cecil/commit/d375488d99f3e7cbfe33ae542f10008698983fb6)
- Update test.yml [`d4a9393`](https://github.com/Cecilapp/Cecil/commit/d4a9393793a1d7070d29a541e3a00b85d57e5379)
- Update .gitattributes [`3a54b27`](https://github.com/Cecilapp/Cecil/commit/3a54b27bcfd8c11aa445b51b0fdd3ddb74eff242)
- Delete codecov.yml [`88b94ce`](https://github.com/Cecilapp/Cecil/commit/88b94ce7028705405f3439fb2c11a2618f9a6b50)
- Rename .travis.yml to .travis.yml.disabled [`05ec2f0`](https://github.com/Cecilapp/Cecil/commit/05ec2f0497315364fe2cbd23cbf1fcbe00a397d7)

#### [5.41.0](https://github.com/Cecilapp/Cecil/compare/5.40.0...5.41.0)

> 11 December 2020

- New filter: `json_decode` [`#950`](https://github.com/Cecilapp/Cecil/pull/950)
- Move CI pipeline to GitHub Actions [`#952`](https://github.com/Cecilapp/Cecil/pull/952)
- Update deps [`b759054`](https://github.com/Cecilapp/Cecil/commit/b759054aa0931a72c89d1823fd265dde4671a625)
- Update workflow [`a1379e1`](https://github.com/Cecilapp/Cecil/commit/a1379e187ee6169cf7f0fabe10e19e04d06833e1)
- Update deploy-dist.sh [`05ac6dd`](https://github.com/Cecilapp/Cecil/commit/05ac6dd1fc529def31dad05961ba1ad9b89a179d)
- Update 3.Templates.md [`7f29ea3`](https://github.com/Cecilapp/Cecil/commit/7f29ea35e56cbe734a68e4320d0bd0e686e2f0d9)
- Update deploy-docs.sh [`aa1238c`](https://github.com/Cecilapp/Cecil/commit/aa1238cd2d850c60336edb333c99976a382cacc2)
- Update release.yml [`434bb4d`](https://github.com/Cecilapp/Cecil/commit/434bb4d57a12395f4fe59b1647053acaef59ccd3)
- Update workflows [`86a8f15`](https://github.com/Cecilapp/Cecil/commit/86a8f1568d4c9639fc2b35a9a1650e713ef80f06)
- Delete test.md [`7cfe471`](https://github.com/Cecilapp/Cecil/commit/7cfe4710d646b72e8882e9d9ad799037e86f711b)
- Update release.yml [`b0b0211`](https://github.com/Cecilapp/Cecil/commit/b0b0211ddcb61840e841084f773701bfe7e85b3b)
- Update 2.Content.md [`8c246d3`](https://github.com/Cecilapp/Cecil/commit/8c246d38f62447ded4e76e215cd34b99d78729c3)
- Rename workflow [`b4288b6`](https://github.com/Cecilapp/Cecil/commit/b4288b6f1c8934c148f1fc5d45303694070371c4)
- Update deploy workflow [`baed548`](https://github.com/Cecilapp/Cecil/commit/baed5485a4782edfaecbbb5493167f7e4166a526)
- Update deploy-docs.sh [`823c7b7`](https://github.com/Cecilapp/Cecil/commit/823c7b70fceb1e65f2a55b18f54523bc05d6406d)
- Update deploy-docs.sh [`30f96d5`](https://github.com/Cecilapp/Cecil/commit/30f96d5bf655dc6a25211833e6b47652b1460c25)
- Update deploy-dist.sh [`772e901`](https://github.com/Cecilapp/Cecil/commit/772e901f44e9c0fc15a0a3422bc68c3527d041c7)
- Update docs.yml [`ea862cf`](https://github.com/Cecilapp/Cecil/commit/ea862cf45d5acc8f0355af409db26e5e180623ed)
- Update deploy-docs.sh [`91e90e8`](https://github.com/Cecilapp/Cecil/commit/91e90e896e383d4837c23b971d1bbdf86db642b1)
- Update 1.Quick Start.md [`7b1be65`](https://github.com/Cecilapp/Cecil/commit/7b1be658d1c5743d69d16174b9e4e4ebb8d7a51e)
- Update docs.yml [`ec5c01c`](https://github.com/Cecilapp/Cecil/commit/ec5c01c1135c094509d81de7e5d8485245468492)
- Update deploy.yml [`540371d`](https://github.com/Cecilapp/Cecil/commit/540371dc296a2810223522c6c1d169c901dc3ca1)
- Update 1.Quick Start.md [`e3e7446`](https://github.com/Cecilapp/Cecil/commit/e3e7446dc5145432bd02491da686e91cbecca654)
- Update docs.yml [`d2c0ca4`](https://github.com/Cecilapp/Cecil/commit/d2c0ca4aeaf6a80580427091d3c3b30be7dc397b)
- Update test.yml [`fc89eb3`](https://github.com/Cecilapp/Cecil/commit/fc89eb3ab8e95b746c9208f2f78b478ead56add7)
- Update 1.Quick Start.md [`42e2d65`](https://github.com/Cecilapp/Cecil/commit/42e2d65c5fb49c2cbb992062ad3758157ec272b2)
- Update release.yml [`45b7587`](https://github.com/Cecilapp/Cecil/commit/45b758768bd6bdd36c69b9b87f30b669000f22f1)
- Update test.md [`11417ec`](https://github.com/Cecilapp/Cecil/commit/11417ec5fc6bc7d3cdccae76ce3741fdedb85775)
- Update test.md [`be9b3c5`](https://github.com/Cecilapp/Cecil/commit/be9b3c5372705ab38a3a1e3960e1b2adb290d604)
- Update test.md [`ef90e28`](https://github.com/Cecilapp/Cecil/commit/ef90e284265619ca4734f9dc9ab4187a60ad1afb)
- Update test.md [`69f8d96`](https://github.com/Cecilapp/Cecil/commit/69f8d96bfc62998e8c0b96fc7fdba5d1a2d52fab)
- Update deploy-docs.sh [`0707c9a`](https://github.com/Cecilapp/Cecil/commit/0707c9a2086e854fb5767d37c095af75f90ad25d)
- Update test.md [`88a9a7f`](https://github.com/Cecilapp/Cecil/commit/88a9a7f84537c2cfadfdfdfe9b0b12b4f68abaa2)
- Update test.md [`1fa1928`](https://github.com/Cecilapp/Cecil/commit/1fa1928d9fa01ae291c092c5705d65a359844712)
- Create test.md [`edda091`](https://github.com/Cecilapp/Cecil/commit/edda09174ca829bd7ba72e56181b18244d352622)

#### [5.40.0](https://github.com/Cecilapp/Cecil/compare/5.39.2...5.40.0)

> 29 November 2020

- Introduce Shortcodes [`#941`](https://github.com/Cecilapp/Cecil/pull/941)

#### [5.39.2](https://github.com/Cecilapp/Cecil/compare/5.39.1...5.39.2)

> 29 November 2020

- Enhance Asset with `ignore_missing` directive [`#940`](https://github.com/Cecilapp/Cecil/pull/940)

#### [5.39.1](https://github.com/Cecilapp/Cecil/compare/5.39.0...5.39.1)

> 29 November 2020

- Enhance Twig cache code and documentation [`#939`](https://github.com/Cecilapp/Cecil/pull/939)

#### [5.39.0](https://github.com/Cecilapp/Cecil/compare/5.38.0...5.39.0)

> 28 November 2020

- Add favicon support to the metatags partial [`#937`](https://github.com/Cecilapp/Cecil/pull/937)

#### [5.38.0](https://github.com/Cecilapp/Cecil/compare/5.37.3...5.38.0)

> 26 November 2020

- Trying to optimize Twig rendering time [`#935`](https://github.com/Cecilapp/Cecil/pull/935)
- Delete the Progress Bar code [`#934`](https://github.com/Cecilapp/Cecil/pull/934)
- Apply fixes from StyleCI [`#932`](https://github.com/Cecilapp/Cecil/pull/932)
- Update 1.Quick Start.md [`f2a9a48`](https://github.com/Cecilapp/Cecil/commit/f2a9a483458a88c74943eae14acb4b41385982bd)
- PHP 8? [`ddb4b2f`](https://github.com/Cecilapp/Cecil/commit/ddb4b2fc6ebf5841d6cc56de5f0e946faf28bae6)
- Update 1.Quick Start.md [`cb93774`](https://github.com/Cecilapp/Cecil/commit/cb937744b5ad4e2b60847c02f1811414beb47b6d)

#### [5.37.3](https://github.com/Cecilapp/Cecil/compare/5.37.2...5.37.3)

> 18 November 2020

- Apply fixes from StyleCI [`#931`](https://github.com/Cecilapp/Cecil/pull/931)
- Apply fixes from StyleCI [`#930`](https://github.com/Cecilapp/Cecil/pull/930)
- Apply fixes from StyleCI [`#929`](https://github.com/Cecilapp/Cecil/pull/929)
- Clean code [`3a3321d`](https://github.com/Cecilapp/Cecil/commit/3a3321d41f9e78020c73d8d63daf170570da389b)
- Fix create menu [`f58960c`](https://github.com/Cecilapp/Cecil/commit/f58960c8333818b2c683a9f0fd3cfd09d5bbf20c)

#### [5.37.2](https://github.com/Cecilapp/Cecil/compare/5.37.1...5.37.2)

> 18 November 2020

- Fix serve command arguments [`3ec4bf0`](https://github.com/Cecilapp/Cecil/commit/3ec4bf04db4f2116c6719aebb257fb68f53407e9)

#### [5.37.1](https://github.com/Cecilapp/Cecil/compare/5.37.0...5.37.1)

> 17 November 2020

- Disable broken Progress Bar [`5cd9fa4`](https://github.com/Cecilapp/Cecil/commit/5cd9fa49eefa5e7f965081601681f3f9a991fc12)

#### [5.37.0](https://github.com/Cecilapp/Cecil/compare/5.36.0...5.37.0)

> 17 November 2020

- Fix "serve" command not applying template changes [`#879`](https://github.com/Cecilapp/Cecil/pull/879)
- Revamp build life cycle schema [`11e931f`](https://github.com/Cecilapp/Cecil/commit/11e931fcc178cef09147d44c3be024f168d25709)
- Update 3.Templates.md [`5b2bc57`](https://github.com/Cecilapp/Cecil/commit/5b2bc57833c23c70ec0c270f183e233f261f182f)
- Update 3.Templates.md [`a789970`](https://github.com/Cecilapp/Cecil/commit/a7899707e64bbdc3c00722eb04e8a834844d9f5c)
- Bump version after the PR #879 merge [`9d483f0`](https://github.com/Cecilapp/Cecil/commit/9d483f0bd0e169b0eb385ec709a85556359c9093)
- Update README.md [`cfe0904`](https://github.com/Cecilapp/Cecil/commit/cfe09048f78d86cc7e053a45bf142e1b58db351d)

#### [5.36.0](https://github.com/Cecilapp/Cecil/compare/5.35.0...5.36.0)

> 15 November 2020

- Cleaning and optimizing default templates [`426ae59`](https://github.com/Cecilapp/Cecil/commit/426ae595681cbde615e7e9c4eaff6bba513d9a7b)
- Update deps [`d15b841`](https://github.com/Cecilapp/Cecil/commit/d15b84108016f651ef3a707a83a075f2eb0a25cc)
- Update VERSION [`92afec9`](https://github.com/Cecilapp/Cecil/commit/92afec9259aebf3ccd3c110090cf3f3ec218b9fc)

#### [5.35.0](https://github.com/Cecilapp/Cecil/compare/5.34.4...5.35.0)

> 14 November 2020

- Disable RSS by default [`#928`](https://github.com/Cecilapp/Cecil/pull/928)
- Enhance use cases tests coverage [`#927`](https://github.com/Cecilapp/Cecil/pull/927)
- Apply fixes from StyleCI [`#926`](https://github.com/Cecilapp/Cecil/pull/926)
- Update to Composer 2 [`#924`](https://github.com/Cecilapp/Cecil/pull/924)
- Fix code for scssphp 1.4 [`875cca8`](https://github.com/Cecilapp/Cecil/commit/875cca8c66e2838704e6c9acc1de8a6499e3af8e)
- Update scssphp [`f1a7063`](https://github.com/Cecilapp/Cecil/commit/f1a70633fcfb7c741d8d2f7415122d0962bdfac1)
- Code clean [`fecb0d7`](https://github.com/Cecilapp/Cecil/commit/fecb0d763fefbf4f3bf4d04ab08b73b054868188)
- Clean code [`4192460`](https://github.com/Cecilapp/Cecil/commit/41924606df0e0a6cfe8ed0a769518e7a89a0eccd)
- Update Asset.php [`915c982`](https://github.com/Cecilapp/Cecil/commit/915c98224bb9eadd41a8ccbf6d097fabc65f6ea9)
- Fix "avoid excessively long variable" [`eba0cc2`](https://github.com/Cecilapp/Cecil/commit/eba0cc2648578ba3699d6a6f6073f0ff1dab8220)
- Update Image.php [`19f41e6`](https://github.com/Cecilapp/Cecil/commit/19f41e6aabbde6d804cecb5e3e4e9d85021c102e)
- Update Asset.php [`0a22f65`](https://github.com/Cecilapp/Cecil/commit/0a22f65a818dc716fa3a9857098ff615c9ee6881)
- Fix list.json template [`eb4e993`](https://github.com/Cecilapp/Cecil/commit/eb4e993b6ad43312d322694b2e6ce3baa7d99488)

#### [5.34.4](https://github.com/Cecilapp/Cecil/compare/5.34.3...5.34.4)

> 2 November 2020

- Fix metatags template [`#923`](https://github.com/Cecilapp/Cecil/pull/923)
- Update composer.lock [`4235522`](https://github.com/Cecilapp/Cecil/commit/4235522cdb1acfaa4c7a495b28d4df0ec4cbec39)

#### [5.34.3](https://github.com/Cecilapp/Cecil/compare/5.34.2...5.34.3)

> 2 November 2020

- Clean generator tag injection and default templates [`#922`](https://github.com/Cecilapp/Cecil/pull/922)
- Update metatags.html.twig [`6ea20b7`](https://github.com/Cecilapp/Cecil/commit/6ea20b74202bc4b8ebe535ee2ceea6118a6763cf)

#### [5.34.2](https://github.com/Cecilapp/Cecil/compare/5.34.1...5.34.2)

> 30 October 2020

- Fix meta generator [`#920`](https://github.com/Cecilapp/Cecil/pull/920)

#### [5.34.1](https://github.com/Cecilapp/Cecil/compare/5.34.0...5.34.1)

> 29 October 2020

- Fix Open Graph image [`#919`](https://github.com/Cecilapp/Cecil/pull/919)
- Update deps [`#918`](https://github.com/Cecilapp/Cecil/pull/918)
- Fix #908 [`#908`](https://github.com/Cecilapp/Cecil/issues/908)
- Update 1.Quick Start.md [`0aaabfd`](https://github.com/Cecilapp/Cecil/commit/0aaabfd01a36d57f9edf2c4b1bf8ac260278568e)
- Update README.md [`b95c168`](https://github.com/Cecilapp/Cecil/commit/b95c168827e217278eccbcff5cbeb56da8d4c757)
- Update 4.Configuration.md [`bd7b3d9`](https://github.com/Cecilapp/Cecil/commit/bd7b3d9ef9b29b756cea7b52b6235e15807c4cba)
- Update 1.Quick Start.md [`ccdb11a`](https://github.com/Cecilapp/Cecil/commit/ccdb11a9dae65cf249196e5aba87c8f07a040fb9)
- Update README.md [`294b02a`](https://github.com/Cecilapp/Cecil/commit/294b02ab7cf378914d2283d24687b03496df399f)

#### [5.34.0](https://github.com/Cecilapp/Cecil/compare/5.33.5...5.34.0)

> 25 October 2020

- Display the absolute template path in rendering error message [`#907`](https://github.com/Cecilapp/Cecil/pull/907)
- Update composer.lock [`8eda6bc`](https://github.com/Cecilapp/Cecil/commit/8eda6bce97f9155be142b5eac127b272eefac1f5)
- Update composer.lock [`c594099`](https://github.com/Cecilapp/Cecil/commit/c59409973d3408ba7dad0505203b70232ebc0089)
- Fix metatags template [`7a2f4ab`](https://github.com/Cecilapp/Cecil/commit/7a2f4ab9e8b6ace32218d082b2b9ad3f47d142d6)

#### [5.33.5](https://github.com/Cecilapp/Cecil/compare/5.33.4...5.33.5)

> 25 October 2020

- Fix returned status code in case of general error [`#906`](https://github.com/Cecilapp/Cecil/pull/906)

#### [5.33.4](https://github.com/Cecilapp/Cecil/compare/5.33.3...5.33.4)

> 24 October 2020

- Fix metatags template [`#905`](https://github.com/Cecilapp/Cecil/pull/905)

#### [5.33.3](https://github.com/Cecilapp/Cecil/compare/5.33.2...5.33.3)

> 24 October 2020

- Fix default metatags template [`#904`](https://github.com/Cecilapp/Cecil/pull/904)

#### [5.33.2](https://github.com/Cecilapp/Cecil/compare/5.33.1...5.33.2)

> 20 October 2020

- Minor fix [`#903`](https://github.com/Cecilapp/Cecil/pull/903)

#### [5.33.1](https://github.com/Cecilapp/Cecil/compare/5.33.0...5.33.1)

> 15 October 2020

- Fix `sort_by_weight` template filter [`#902`](https://github.com/Cecilapp/Cecil/pull/902)
- Update deps [`#901`](https://github.com/Cecilapp/Cecil/pull/901)
- Update deps [`#892`](https://github.com/Cecilapp/Cecil/pull/892)
- Update 2.Content.md [`96787aa`](https://github.com/Cecilapp/Cecil/commit/96787aa841fe63529b16938d0c8ef1a754831360)

#### [5.33.0](https://github.com/Cecilapp/Cecil/compare/5.32.1...5.33.0)

> 20 September 2020

- Add "markdown_to_html" Twig filter [`#880`](https://github.com/Cecilapp/Cecil/pull/880)

#### [5.32.1](https://github.com/Cecilapp/Cecil/compare/5.32.0...5.32.1)

> 8 September 2020

- Fix virtual pages display on homepage [`#877`](https://github.com/Cecilapp/Cecil/pull/877)
- Update deps [`#875`](https://github.com/Cecilapp/Cecil/pull/875)
- Update deps [`#864`](https://github.com/Cecilapp/Cecil/pull/864)
- Update deps [`#853`](https://github.com/Cecilapp/Cecil/pull/853)
- Update composer.lock [`dccee75`](https://github.com/Cecilapp/Cecil/commit/dccee759b6b7daf347f15341d5ce05abfe7f7cb8)
- Cleaning docs [`ce2f21b`](https://github.com/Cecilapp/Cecil/commit/ce2f21b00c03c6b8eff88fa844fd5050712e5ef7)

#### [5.32.0](https://github.com/Cecilapp/Cecil/compare/5.31.4...5.32.0)

> 23 June 2020

- Media supports [`#840`](https://github.com/Cecilapp/Cecil/pull/840)

#### [5.31.4](https://github.com/Cecilapp/Cecil/compare/5.31.3...5.31.4)

> 21 June 2020

- Fix default list template and update deps [`#837`](https://github.com/Cecilapp/Cecil/pull/837)

#### [5.31.3](https://github.com/Cecilapp/Cecil/compare/5.31.2...5.31.3)

> 17 June 2020

- Fix navigation sort [`#835`](https://github.com/Cecilapp/Cecil/pull/835)

#### [5.31.2](https://github.com/Cecilapp/Cecil/compare/5.31.1...5.31.2)

> 12 June 2020

- Fix server [`#824`](https://github.com/Cecilapp/Cecil/pull/824)

#### [5.31.1](https://github.com/Cecilapp/Cecil/compare/5.31.0...5.31.1)

> 12 June 2020

- Fix local server headers [`#823`](https://github.com/Cecilapp/Cecil/pull/823)

#### [5.31.0](https://github.com/Cecilapp/Cecil/compare/5.30.4...5.31.0)

> 11 June 2020

- Podcast example [`#822`](https://github.com/Cecilapp/Cecil/pull/822)
- Update deps [`7798807`](https://github.com/Cecilapp/Cecil/commit/7798807fe4fadb7a758641234c83b416b097d7a0)
- Clean code [`6346961`](https://github.com/Cecilapp/Cecil/commit/63469618db9e0b35a2b56ea15aee8534fdd86f9e)
- Update GeneratorManager.php [`7032977`](https://github.com/Cecilapp/Cecil/commit/7032977f74fa626cd148431a1a232960617acde0)

#### [5.30.4](https://github.com/Cecilapp/Cecil/compare/5.30.3...5.30.4)

> 8 June 2020

- Code refactoring [`#820`](https://github.com/Cecilapp/Cecil/pull/820)

#### [5.30.3](https://github.com/Cecilapp/Cecil/compare/5.30.2...5.30.3)

> 6 June 2020

- Fix feed template [`#818`](https://github.com/Cecilapp/Cecil/pull/818)

#### [5.30.2](https://github.com/Cecilapp/Cecil/compare/5.30.1...5.30.2)

> 6 June 2020

- Fix images Markdown parsing [`#804`](https://github.com/Cecilapp/Cecil/pull/804)

#### [5.30.1](https://github.com/Cecilapp/Cecil/compare/5.30.0...5.30.1)

> 5 June 2020

- Update deps [`e2100ab`](https://github.com/Cecilapp/Cecil/commit/e2100ab829dc82b854b288a3f298e0118351af52)
- res -&gt; resources [`69d03da`](https://github.com/Cecilapp/Cecil/commit/69d03da77e35821a6ab88ed26ad2f18aa81a71dd)
- Fix server 404 [`3281cb0`](https://github.com/Cecilapp/Cecil/commit/3281cb0d389e3f4f0529515b51af3806d2308c93)
- Fix + bump version [`d81d321`](https://github.com/Cecilapp/Cecil/commit/d81d3218e71094b8f9d22f8de69098137b596cb4)
- Update box.json [`19de13e`](https://github.com/Cecilapp/Cecil/commit/19de13ea0986810bed34ca6c711a28ec8bf16292)

#### [5.30.0](https://github.com/Cecilapp/Cecil/compare/5.29.2...5.30.0)

> 3 June 2020

- Feature: customize pages' path from config [`#815`](https://github.com/Cecilapp/Cecil/pull/815)
- Update config.yml [`21c6eef`](https://github.com/Cecilapp/Cecil/commit/21c6eef1a7c21231ac227cbe2584c050478e48a5)
- Update config.yml [`1ada9da`](https://github.com/Cecilapp/Cecil/commit/1ada9dadc3cc419fdbef3d4fb3410c331a4dd213)
- Update config.yml [`d2817a4`](https://github.com/Cecilapp/Cecil/commit/d2817a4ddec99a6d4edc165efcafccde715751b1)
- Update config.yml [`6ea3aca`](https://github.com/Cecilapp/Cecil/commit/6ea3aca989fde0bb9fcd287cc0e160f7a5da8db8)
- Update config.yml [`b5a55f0`](https://github.com/Cecilapp/Cecil/commit/b5a55f0454c7b374a50d571bd4d0316a7bf4cad3)
- Update config.yml [`ca47b56`](https://github.com/Cecilapp/Cecil/commit/ca47b56d4f3e498d002fe6b1e6112116f941a323)

#### [5.29.2](https://github.com/Cecilapp/Cecil/compare/5.29.1...5.29.2)

> 26 May 2020

- Fix default templates [`#803`](https://github.com/Cecilapp/Cecil/pull/803)

#### [5.29.1](https://github.com/Cecilapp/Cecil/compare/5.29.0...5.29.1)

> 25 May 2020

- Fix show:* commands [`#802`](https://github.com/Cecilapp/Cecil/pull/802)

#### [5.29.0](https://github.com/Cecilapp/Cecil/compare/5.28.1...5.29.0)

> 24 May 2020

- Feature: custom config file [`#801`](https://github.com/Cecilapp/Cecil/pull/801)

#### [5.28.1](https://github.com/Cecilapp/Cecil/compare/5.28.0...5.28.1)

> 19 May 2020

- Fix assets [`#799`](https://github.com/Cecilapp/Cecil/pull/799)

#### [5.28.0](https://github.com/Cecilapp/Cecil/compare/5.27.6...5.28.0)

> 19 May 2020

- Feature: bundle assets [`#798`](https://github.com/Cecilapp/Cecil/pull/798)

#### [5.27.6](https://github.com/Cecilapp/Cecil/compare/5.27.5...5.27.6)

> 19 May 2020

- Fix resource watcher [`#796`](https://github.com/Cecilapp/Cecil/pull/796)

#### [5.27.5](https://github.com/Cecilapp/Cecil/compare/5.27.4...5.27.5)

> 19 May 2020

- Fix asset 2x minify [`#795`](https://github.com/Cecilapp/Cecil/pull/795)

#### [5.27.4](https://github.com/Cecilapp/Cecil/compare/5.27.3...5.27.4)

> 19 May 2020

- Fixing Sass configuration [`#794`](https://github.com/Cecilapp/Cecil/pull/794)
- Update deploy-dist.sh [`bf11758`](https://github.com/Cecilapp/Cecil/commit/bf117584147bed0767e3d746d129858be6b68302)
- Update deploy-dist.sh [`b58217f`](https://github.com/Cecilapp/Cecil/commit/b58217fe9bac5b0dce47d7dfd7a26621ad25a12f)
- Update 3.Templates.md [`96b1bcf`](https://github.com/Cecilapp/Cecil/commit/96b1bcff1441054f674476b816ca72ca50e177ac)

#### [5.27.3](https://github.com/Cecilapp/Cecil/compare/5.27.2...5.27.3)

> 18 May 2020

- Fixing documentation and some namings [`#793`](https://github.com/Cecilapp/Cecil/pull/793)
- Update composer.lock [`d522bd1`](https://github.com/Cecilapp/Cecil/commit/d522bd1d107db18d19ac58e6ec5ca3f15ffc87e9)

#### [5.27.2](https://github.com/Cecilapp/Cecil/compare/5.27.1...5.27.2)

> 14 May 2020

- Should works with PHP 7.4 [`#792`](https://github.com/Cecilapp/Cecil/pull/792)
- Update .travis.yml [`21ce636`](https://github.com/Cecilapp/Cecil/commit/21ce6365e2925b48f109e3d8f634ed6511ba8984)
- Update .travis.yml [`9b92559`](https://github.com/Cecilapp/Cecil/commit/9b92559bde0d147747c0b8511a0fc7cdabf44350)

#### [5.27.1](https://github.com/Cecilapp/Cecil/compare/5.27.0...5.27.1)

> 14 May 2020

- Fixing post-process cache [`#791`](https://github.com/Cecilapp/Cecil/pull/791)
- Update fixtures [`2226c45`](https://github.com/Cecilapp/Cecil/commit/2226c4599d2d74e1261b6d53187448ead3f6471b)

#### [5.27.0](https://github.com/Cecilapp/Cecil/compare/5.26.1...5.27.0)

> 13 May 2020

- Changes Twig filters and functions [`#786`](https://github.com/Cecilapp/Cecil/pull/786)
- Updates docs [`9661135`](https://github.com/Cecilapp/Cecil/commit/966113533bc442123447419b73ac2b19c74fa5a1)
- Update 3.Templates.md [`3640a6b`](https://github.com/Cecilapp/Cecil/commit/3640a6bd8d40726703ada3672f01f465498f0cce)

#### [5.26.1](https://github.com/Cecilapp/Cecil/compare/5.26.0...5.26.1)

> 11 May 2020

- No persistent cache with `cecil serve` [`#784`](https://github.com/Cecilapp/Cecil/pull/784)

#### [5.26.0](https://github.com/Cecilapp/Cecil/compare/5.25.1...5.26.0)

> 11 May 2020

- Enhances Twig's extensions [`#775`](https://github.com/Cecilapp/Cecil/pull/775)
- Fix deploy [`#774`](https://github.com/Cecilapp/Cecil/pull/774)
- Revert "Fix deploy (#774)" [`16ee2b7`](https://github.com/Cecilapp/Cecil/commit/16ee2b7785c7cf652cc811ecf3746c2a2cbeb9ea)
- Update deploy-dist.sh [`dbdcd61`](https://github.com/Cecilapp/Cecil/commit/dbdcd61a878957fe505c14674a7ddcffda4b77ca)

#### [5.25.1](https://github.com/Cecilapp/Cecil/compare/5.25.0...5.25.1)

> 5 May 2020

- Fix [`#773`](https://github.com/Cecilapp/Cecil/pull/773)

#### [5.25.0](https://github.com/Cecilapp/Cecil/compare/5.24.2...5.25.0)

> 5 May 2020

- Rebuilding assets & cache [`#769`](https://github.com/Cecilapp/Cecil/pull/769)

#### [5.24.2](https://github.com/Cecilapp/Cecil/compare/5.24.1...5.24.2)

> 2 May 2020

- Should build without config file or layouts [`#767`](https://github.com/Cecilapp/Cecil/pull/767)

#### [5.24.1](https://github.com/Cecilapp/Cecil/compare/5.24.0...5.24.1)

> 1 May 2020

- Fix cache key [`#768`](https://github.com/Cecilapp/Cecil/pull/768)
- Fix default templates [`d04fb20`](https://github.com/Cecilapp/Cecil/commit/d04fb200b68e3fddb00307d034bfb2860bcc303d)

#### [5.24.0](https://github.com/Cecilapp/Cecil/compare/5.23.5...5.24.0)

> 1 May 2020

- SimpleCache (PSR-16) implementation [`#763`](https://github.com/Cecilapp/Cecil/pull/763)

#### [5.23.5](https://github.com/Cecilapp/Cecil/compare/5.23.4...5.23.5)

> 28 April 2020

- Enhances console output [`#762`](https://github.com/Cecilapp/Cecil/pull/762)

#### [5.23.4](https://github.com/Cecilapp/Cecil/compare/5.23.3...5.23.4)

> 28 April 2020

- Enhances console output [`#760`](https://github.com/Cecilapp/Cecil/pull/760)
- Update Util.php [`349ab83`](https://github.com/Cecilapp/Cecil/commit/349ab837ee8b81c7ab9c37b96f8e1e4e06c831bf)

#### [5.23.3](https://github.com/Cecilapp/Cecil/compare/5.23.2...5.23.3)

> 26 April 2020

- Some fixes [`#759`](https://github.com/Cecilapp/Cecil/pull/759)
- Clean code [`#758`](https://github.com/Cecilapp/Cecil/pull/758)

#### [5.23.2](https://github.com/Cecilapp/Cecil/compare/5.23.1...5.23.2)

> 24 April 2020

- Console messages: minor fixes [`#757`](https://github.com/Cecilapp/Cecil/pull/757)

#### [5.23.1](https://github.com/Cecilapp/Cecil/compare/5.23.0...5.23.1)

> 24 April 2020

- Fix console progress bar [`#756`](https://github.com/Cecilapp/Cecil/pull/756)

#### [5.23.0](https://github.com/Cecilapp/Cecil/compare/5.22.1...5.23.0)

> 24 April 2020

- Switching log messages to psr/log [`#751`](https://github.com/Cecilapp/Cecil/pull/751)

#### [5.22.1](https://github.com/Cecilapp/Cecil/compare/5.22.0...5.22.1)

> 21 April 2020

- Fix console error messages display [`#750`](https://github.com/Cecilapp/Cecil/pull/750)
- Update Command.php [`5468f8c`](https://github.com/Cecilapp/Cecil/commit/5468f8cd652463b62abdcc0b4bb1ec1734cc00d6)

#### [5.22.0](https://github.com/Cecilapp/Cecil/compare/5.21.2...5.22.0)

> 21 April 2020

- Some code enhancements [`#749`](https://github.com/Cecilapp/Cecil/pull/749)

#### [5.21.2](https://github.com/Cecilapp/Cecil/compare/5.21.1...5.21.2)

> 20 April 2020

- Fix console error handler [`#745`](https://github.com/Cecilapp/Cecil/pull/745)

#### [5.21.1](https://github.com/Cecilapp/Cecil/compare/5.21.0...5.21.1)

> 20 April 2020

- Enhances errors display [`#743`](https://github.com/Cecilapp/Cecil/pull/743)

#### [5.21.0](https://github.com/Cecilapp/Cecil/compare/5.20.3...5.21.0)

> 20 April 2020

- Better console output/messages [`#736`](https://github.com/Cecilapp/Cecil/pull/736)
- Update composer config [`#735`](https://github.com/Cecilapp/Cecil/pull/735)

#### [5.20.3](https://github.com/Cecilapp/Cecil/compare/5.20.2...5.20.3)

> 18 April 2020

- Clean error message [`#734`](https://github.com/Cecilapp/Cecil/pull/734)

#### [5.20.2](https://github.com/Cecilapp/Cecil/compare/5.20.1...5.20.2)

> 17 April 2020

- Fix CLI error message (again) [`#733`](https://github.com/Cecilapp/Cecil/pull/733)

#### [5.20.1](https://github.com/Cecilapp/Cecil/compare/5.20.0...5.20.1)

> 17 April 2020

- Fix CLI error message [`#732`](https://github.com/Cecilapp/Cecil/pull/732)

#### [5.20.0](https://github.com/Cecilapp/Cecil/compare/5.19.13...5.20.0)

> 17 April 2020

- Cleaner CLI error message. [`#730`](https://github.com/Cecilapp/Cecil/pull/730)

#### [5.19.13](https://github.com/Cecilapp/Cecil/compare/5.19.12...5.19.13)

> 16 April 2020

- Fix cache configuration [`#729`](https://github.com/Cecilapp/Cecil/pull/729)
- Update 3.Templates.md [`fd8e068`](https://github.com/Cecilapp/Cecil/commit/fd8e0689b90654b08ee445b81f7b0e6bde721b5b)

#### [5.19.12](https://github.com/Cecilapp/Cecil/compare/5.19.11...5.19.12)

> 16 April 2020

- Fix postprocess log display [`#728`](https://github.com/Cecilapp/Cecil/pull/728)

#### [5.19.11](https://github.com/Cecilapp/Cecil/compare/5.19.10...5.19.11)

> 15 April 2020

- Fix feed [`#727`](https://github.com/Cecilapp/Cecil/pull/727)

#### [5.19.10](https://github.com/Cecilapp/Cecil/compare/5.19.9...5.19.10)

> 11 April 2020

- Fix postprocess cache [`#721`](https://github.com/Cecilapp/Cecil/pull/721)
- Update Travis config [`#720`](https://github.com/Cecilapp/Cecil/pull/720)

#### [5.19.9](https://github.com/Cecilapp/Cecil/compare/5.19.8...5.19.9)

> 8 April 2020

- Enhances Config [`#715`](https://github.com/Cecilapp/Cecil/pull/715)

#### [5.19.8](https://github.com/Cecilapp/Cecil/compare/5.19.7...5.19.8)

> 8 April 2020

- Enhances Assets/Image [`#714`](https://github.com/Cecilapp/Cecil/pull/714)
- Updates deps [`4b591ac`](https://github.com/Cecilapp/Cecil/commit/4b591ac75dfdf7e29330dc8f1010246787d77041)

#### [5.19.7](https://github.com/Cecilapp/Cecil/compare/5.19.6...5.19.7)

> 6 April 2020

- Enhances Twig extensions [`#711`](https://github.com/Cecilapp/Cecil/pull/711)

#### [5.19.6](https://github.com/Cecilapp/Cecil/compare/5.19.5...5.19.6)

> 4 April 2020

- Update deps + clean code [`#709`](https://github.com/Cecilapp/Cecil/pull/709)
- Cleaning code and comments [`#701`](https://github.com/Cecilapp/Cecil/pull/701)
- Update deps [`f03f96c`](https://github.com/Cecilapp/Cecil/commit/f03f96c04da3b318e4c4ee81e6c6bf7b99ab7e77)

#### [5.19.5](https://github.com/Cecilapp/Cecil/compare/5.19.4...5.19.5)

> 1 April 2020

- Enhances Post-process and Cache [`#699`](https://github.com/Cecilapp/Cecil/pull/699)

#### [5.19.4](https://github.com/Cecilapp/Cecil/compare/5.19.3...5.19.4)

> 1 April 2020

- Fix cache absolute path [`#697`](https://github.com/Cecilapp/Cecil/pull/697)

#### [5.19.3](https://github.com/Cecilapp/Cecil/compare/5.19.2...5.19.3)

> 1 April 2020

- Fix cache logic! [`#696`](https://github.com/Cecilapp/Cecil/pull/696)

#### [5.19.2](https://github.com/Cecilapp/Cecil/compare/5.19.1...5.19.2)

> 1 April 2020

- Fix post-process (temporary) [`#694`](https://github.com/Cecilapp/Cecil/pull/694)

#### [5.19.1](https://github.com/Cecilapp/Cecil/compare/5.19.0...5.19.1)

> 31 March 2020

- Fix post-processors [`#692`](https://github.com/Cecilapp/Cecil/pull/692)

#### [5.19.0](https://github.com/Cecilapp/Cecil/compare/5.18.1...5.19.0)

> 31 March 2020

- Rebuild optimizers [`#672`](https://github.com/Cecilapp/Cecil/pull/672)
- Update deps [`7c9208d`](https://github.com/Cecilapp/Cecil/commit/7c9208d44e087e12b70057666c349e098044872b)
- Update 1.Quick Start.md [`85a3b0c`](https://github.com/Cecilapp/Cecil/commit/85a3b0c92712e2eeb4d069a773cc81ba44a37790)
- Update 1.Quick Start.md [`4abfa61`](https://github.com/Cecilapp/Cecil/commit/4abfa61cd538217b806fb9c26a5ec62048b19613)

#### [5.18.1](https://github.com/Cecilapp/Cecil/compare/5.18.0...5.18.1)

> 28 March 2020

- Fix default index generator [`#682`](https://github.com/Cecilapp/Cecil/pull/682)

#### [5.18.0](https://github.com/Cecilapp/Cecil/compare/5.17.17...5.18.0)

> 28 March 2020

- Homepage is now a default page [`#681`](https://github.com/Cecilapp/Cecil/pull/681)
- Create DynamicComparisons.php [`3325cd9`](https://github.com/Cecilapp/Cecil/commit/3325cd9324d7e7648a3b7f30930a289e6c1766a4)
- Update 3.Templates.md [`0708c71`](https://github.com/Cecilapp/Cecil/commit/0708c7164f6bb61ff470c4c2c8006b5777b5a446)
- Update Extension.php [`913f239`](https://github.com/Cecilapp/Cecil/commit/913f23944d87895b03473ce35e7a2a57d103e172)
- Update default.php [`98661b1`](https://github.com/Cecilapp/Cecil/commit/98661b1e353214fe4dc11f9a98e200f09c416203)
- Update Extension.php [`9bcc0a2`](https://github.com/Cecilapp/Cecil/commit/9bcc0a2abbace41a61d31d7ea56aaf2bd1085aa4)
- Update default.php [`4efa349`](https://github.com/Cecilapp/Cecil/commit/4efa349c136e673d14bb3491d7336025cd12c894)

#### [5.17.17](https://github.com/Cecilapp/Cecil/compare/5.17.16...5.17.17)

> 27 March 2020

- Fix Twig `filter` on Pages collections [`#680`](https://github.com/Cecilapp/Cecil/pull/680)

#### [5.17.16](https://github.com/Cecilapp/Cecil/compare/5.17.15...5.17.16)

> 27 March 2020

- Fix generators [`#678`](https://github.com/Cecilapp/Cecil/pull/678)

#### [5.17.15](https://github.com/Cecilapp/Cecil/compare/5.17.14...5.17.15)

> 27 March 2020

- Fix/rendering log [`#675`](https://github.com/Cecilapp/Cecil/pull/675)
- Enhances code [`d77d143`](https://github.com/Cecilapp/Cecil/commit/d77d14385a6de90e906bb2e2c1ca386ad359da3d)
- Update PagesRender.php [`d791fe0`](https://github.com/Cecilapp/Cecil/commit/d791fe05ef92847400d2b6a25366f02499c82eb2)
- Update Build.php [`c5e9c9c`](https://github.com/Cecilapp/Cecil/commit/c5e9c9cef493bcc572680e684408106ad9b46c2d)

#### [5.17.14](https://github.com/Cecilapp/Cecil/compare/5.17.13...5.17.14)

> 27 March 2020

- Fix `url()` [`#674`](https://github.com/Cecilapp/Cecil/pull/674)

#### [5.17.13](https://github.com/Cecilapp/Cecil/compare/5.17.12...5.17.13)

> 27 March 2020

- `content` directory should not be required [`#673`](https://github.com/Cecilapp/Cecil/pull/673)
- Update PagesRender.php [`35872ad`](https://github.com/Cecilapp/Cecil/commit/35872ad8cd78a1971a8ef9d5cae9f2a3d9acbbaa)

#### [5.17.12](https://github.com/Cecilapp/Cecil/compare/5.17.11...5.17.12)

> 25 March 2020

- Fix `pagetypeformats` [`#671`](https://github.com/Cecilapp/Cecil/pull/671)

#### [5.17.11](https://github.com/Cecilapp/Cecil/compare/5.17.10...5.17.11)

> 25 March 2020

- Fix `new:page` command [`#670`](https://github.com/Cecilapp/Cecil/pull/670)

#### [5.17.10](https://github.com/Cecilapp/Cecil/compare/5.17.9...5.17.10)

> 25 March 2020

- Fix `new:site` command [`#669`](https://github.com/Cecilapp/Cecil/pull/669)

#### [5.17.9](https://github.com/Cecilapp/Cecil/compare/5.17.8...5.17.9)

> 24 March 2020

- Fix `new:site` command [`#668`](https://github.com/Cecilapp/Cecil/pull/668)
- Revert "Update composer.json" [`6cd2987`](https://github.com/Cecilapp/Cecil/commit/6cd2987c77ae67b26755926496063e82de100779)
- Update composer.json [`1418c08`](https://github.com/Cecilapp/Cecil/commit/1418c082835fd65ec6567264163e1466fa9a32c1)

#### [5.17.8](https://github.com/Cecilapp/Cecil/compare/5.17.7...5.17.8)

> 24 March 2020

- Fix `show:content` command [`#667`](https://github.com/Cecilapp/Cecil/pull/667)

#### [5.17.7](https://github.com/Cecilapp/Cecil/compare/5.17.6...5.17.7)

> 24 March 2020

- Fix Page::createId [`#666`](https://github.com/Cecilapp/Cecil/pull/666)

#### [5.17.6](https://github.com/Cecilapp/Cecil/compare/5.17.5...5.17.6)

> 24 March 2020

- Fix path [`#665`](https://github.com/Cecilapp/Cecil/pull/665)

#### [5.17.5](https://github.com/Cecilapp/Cecil/compare/5.17.4...5.17.5)

> 24 March 2020

- Fix memory limit [`#663`](https://github.com/Cecilapp/Cecil/pull/663)
- Update composer.lock [`30464f7`](https://github.com/Cecilapp/Cecil/commit/30464f7ed6cf78e85eef414b3864fb5fbe0fbb03)

#### [5.17.4](https://github.com/Cecilapp/Cecil/compare/5.17.3...5.17.4)

> 24 March 2020

- Fix Markdown links [`#662`](https://github.com/Cecilapp/Cecil/pull/662)

#### [5.17.3](https://github.com/Cecilapp/Cecil/compare/5.17.2...5.17.3)

> 24 March 2020

- Enhance code [`#659`](https://github.com/Cecilapp/Cecil/pull/659)
- Update voku/html-min [`bdae6de`](https://github.com/Cecilapp/Cecil/commit/bdae6def629a038699cc331a94b7babbe9656a8e)

#### [5.17.2](https://github.com/Cecilapp/Cecil/compare/5.17.1...5.17.2)

> 23 March 2020

- Fix index custom template [`#656`](https://github.com/Cecilapp/Cecil/pull/656)

#### [5.17.1](https://github.com/Cecilapp/Cecil/compare/5.17.0...5.17.1)

> 22 March 2020

- Fix images process [`#654`](https://github.com/Cecilapp/Cecil/pull/654)
- Update 3.Templates.md [`97247aa`](https://github.com/Cecilapp/Cecil/commit/97247aa57eb84550868f672ee3f778bc9f4039f9)
- Clean code [`d7fb761`](https://github.com/Cecilapp/Cecil/commit/d7fb761fdedafbd42e41ca277c442c91de451bdc)
- Update 4.Configuration.md [`f75f61c`](https://github.com/Cecilapp/Cecil/commit/f75f61cf974ee045b97ad4e318f71e9a54e5bda0)
- Update 2.Content.md [`3c617a2`](https://github.com/Cecilapp/Cecil/commit/3c617a2a01f8c54b96bfb80e812f78153fa828c6)
- Update 4.Configuration.md [`3676346`](https://github.com/Cecilapp/Cecil/commit/36763464890b6cb06dc37545ba3263475615d71b)
- Update 4.Configuration.md [`573722b`](https://github.com/Cecilapp/Cecil/commit/573722be6fc6106e41799a2ad36fd057d2b3f67b)
- Update TitleReplace.php [`ae7693d`](https://github.com/Cecilapp/Cecil/commit/ae7693d4d5685638134abc3a7e226da3eda54016)

#### [5.17.0](https://github.com/Cecilapp/Cecil/compare/5.16.0...5.17.0)

> 21 March 2020

- Ability to load local generators [`#653`](https://github.com/Cecilapp/Cecil/pull/653)
- Apply fixes from StyleCI [`#652`](https://github.com/Cecilapp/Cecil/pull/652)
- Apply fixes from StyleCI [`#651`](https://github.com/Cecilapp/Cecil/pull/651)
- Apply fixes from StyleCI [`#650`](https://github.com/Cecilapp/Cecil/pull/650)
- Clean code [`a72cbd9`](https://github.com/Cecilapp/Cecil/commit/a72cbd9f273c7fa0e4592eaab64a64b01559e344)
- Update Builder.php [`e93d3a0`](https://github.com/Cecilapp/Cecil/commit/e93d3a0cc915830edc83e8333d53d2350d978548)
- Clean code [`06e59ed`](https://github.com/Cecilapp/Cecil/commit/06e59ed1dc66f1a739e30185e0875479e4be3292)
- Update default.php [`d57fbfe`](https://github.com/Cecilapp/Cecil/commit/d57fbfec1e093f51ffa4e2056a11c2a1d9646b6b)
- Update 4.Configuration.md [`b53ff5b`](https://github.com/Cecilapp/Cecil/commit/b53ff5b872227b939d05d1bcba19efaa224f0d4e)
- Update composer.lock [`91dd791`](https://github.com/Cecilapp/Cecil/commit/91dd791a12fcb1140cededfe794b4cd4fce922ac)
- Update Site.php [`f34fab8`](https://github.com/Cecilapp/Cecil/commit/f34fab84722d163bfe67863b6733d365314c4890)
- Update 4.Configuration.md [`bb34f12`](https://github.com/Cecilapp/Cecil/commit/bb34f124b0c824422a2008dbe850c4d6649b6494)
- Update Builder.php [`cb0423a`](https://github.com/Cecilapp/Cecil/commit/cb0423ad30dc72cc8244228d5bd9dd21ded0e925)
- Update Build.php [`691a561`](https://github.com/Cecilapp/Cecil/commit/691a5613440974af474fd905c0a8495378c07251)

#### [5.16.0](https://github.com/Cecilapp/Cecil/compare/5.15.2...5.16.0)

> 20 March 2020

- Add Static files loader [`#649`](https://github.com/Cecilapp/Cecil/pull/649)
- Clean code [`a6b40a7`](https://github.com/Cecilapp/Cecil/commit/a6b40a738f4e3352a11a3601e56ccf5a76143262)

#### [5.15.2](https://github.com/Cecilapp/Cecil/compare/5.15.1...5.15.2)

> 18 March 2020

- Fix Assets/Image [`#648`](https://github.com/Cecilapp/Cecil/pull/648)
- Update 2.Content.md [`fb0b306`](https://github.com/Cecilapp/Cecil/commit/fb0b306eaf84ec4b00a9dbaa6490e3e7b06fecc1)

#### [5.15.1](https://github.com/Cecilapp/Cecil/compare/5.15.0...5.15.1)

> 17 March 2020

- Fix Markdown links with anchor [`#647`](https://github.com/Cecilapp/Cecil/pull/647)
- Fix docs [`3224b49`](https://github.com/Cecilapp/Cecil/commit/3224b491e737c3196d5d0cfb41aaa68408f2ff44)
- Update 4.Configuration.md [`7c22cbf`](https://github.com/Cecilapp/Cecil/commit/7c22cbf37cb7ac128d8a5e8fe8b2b4e0b64e25e1)
- Update locale-codes.md [`5028681`](https://github.com/Cecilapp/Cecil/commit/502868146c7467f006a5f8f6650674f1504735ac)

#### [5.15.0](https://github.com/Cecilapp/Cecil/compare/5.14.9...5.15.0)

> 17 March 2020

- Exclude page from section [`#646`](https://github.com/Cecilapp/Cecil/pull/646)

#### [5.14.9](https://github.com/Cecilapp/Cecil/compare/5.14.8...5.14.9)

> 17 March 2020

- Fix collection sort [`#644`](https://github.com/Cecilapp/Cecil/pull/644)

#### [5.14.8](https://github.com/Cecilapp/Cecil/compare/5.14.7...5.14.8)

> 17 March 2020

- Fix JSON list default sort [`#643`](https://github.com/Cecilapp/Cecil/pull/643)

#### [5.14.7](https://github.com/Cecilapp/Cecil/compare/5.14.6...5.14.7)

> 16 March 2020

- Enhances post process rendering code [`#641`](https://github.com/Cecilapp/Cecil/pull/641)
- Test CLI [`#639`](https://github.com/Cecilapp/Cecil/pull/639)
- Update deps [`10db0b7`](https://github.com/Cecilapp/Cecil/commit/10db0b7c724cbf9efd2f3153e3b65d25acaecd47)

#### [5.14.6](https://github.com/Cecilapp/Cecil/compare/5.14.5...5.14.6)

> 14 March 2020

- Fix skeleton [`#638`](https://github.com/Cecilapp/Cecil/pull/638)

#### [5.14.5](https://github.com/Cecilapp/Cecil/compare/5.14.4...5.14.5)

> 13 March 2020

- Fix skeleton SCSS import [`#637`](https://github.com/Cecilapp/Cecil/pull/637)
- Apply fixes from StyleCI [`#635`](https://github.com/Cecilapp/Cecil/pull/635)
- Chart export [`3392c81`](https://github.com/Cecilapp/Cecil/commit/3392c812faaf5696d65bef855ef2414c4993e30a)
- Update issue templates [`3c552d9`](https://github.com/Cecilapp/Cecil/commit/3c552d937fc8c832a0a426708ec096b92b6972bd)
- Delete bug_report.md [`7b2b296`](https://github.com/Cecilapp/Cecil/commit/7b2b2961c4e6e68a1911235a8bbd2bc88c1dfb1f)
- Delete config.yml [`1f39fb1`](https://github.com/Cecilapp/Cecil/commit/1f39fb1703966296753ecfa6452e6a4f09f1fe54)
- Delete feature_request.md [`6da493c`](https://github.com/Cecilapp/Cecil/commit/6da493cfea2f7da405355902b06f57f7bfab4724)
- Update bug_report.md [`90680a0`](https://github.com/Cecilapp/Cecil/commit/90680a0d6e24005f000e30e2bd055c688c4788f1)
- Create pull_request_template.md [`579a7d4`](https://github.com/Cecilapp/Cecil/commit/579a7d4e8b71640964d637cd82bacf5ae7f60df9)
- Delete pull_request_template.md [`96159b9`](https://github.com/Cecilapp/Cecil/commit/96159b957795b2ae41baf65403c20a162f66d82e)
- Update pull_request_template.md [`de27a18`](https://github.com/Cecilapp/Cecil/commit/de27a18ce2d0fc483fd789c8b34d207ba227fdee)
- Create config.yml [`00557da`](https://github.com/Cecilapp/Cecil/commit/00557da1ae6f47c60a7a7d3c7a86ab062aa5b75f)
- Delete config.yml [`0ae2ec1`](https://github.com/Cecilapp/Cecil/commit/0ae2ec18c7ca36fcead4a950d081385242231ffb)
- Create config.yml [`27b47c0`](https://github.com/Cecilapp/Cecil/commit/27b47c02f58bfbda1ea3312803491ee559570d78)
- Update pull_request_template.md [`9eeff07`](https://github.com/Cecilapp/Cecil/commit/9eeff07ffa48a00f83cc27315b34369f1dd07b1b)
- Update config.yml [`f8b2919`](https://github.com/Cecilapp/Cecil/commit/f8b29191da919b696c6658033771c0f196236b61)
- Update StyleCI badge [`5549a17`](https://github.com/Cecilapp/Cecil/commit/5549a1785c2b6fa152640befe4e198f79ea873f7)
- Delete .gitignore [`6fa3ff1`](https://github.com/Cecilapp/Cecil/commit/6fa3ff123d8beaa9ee75d978cedb3e33f785600d)
- Create CHANGELOG.md [`6b431f4`](https://github.com/Cecilapp/Cecil/commit/6b431f49e7ead8b19eb193314f055acf1248f26d)
- Create pull_request_template.md [`0bf91d1`](https://github.com/Cecilapp/Cecil/commit/0bf91d1ecd98c9e85ce6b034d892043b08294690)
- Rename docs/ISSUE_TEMPLATE/feature_request.md to .github/ISSUE_TEMPLATE/feature_request.md [`3823345`](https://github.com/Cecilapp/Cecil/commit/38233453b5878ba9679b316781a50e4ee3cbd234)
- Rename docs/ISSUE_TEMPLATE/bug_report.md to .github/ISSUE_TEMPLATE/bug_report.md [`3f51733`](https://github.com/Cecilapp/Cecil/commit/3f517331f7660e7f721d36ab9f43019009f91ba5)
- Rename docs/ISSUE_TEMPLATE/config.yml to .github/ISSUE_TEMPLATE/config.yml [`4dc2b32`](https://github.com/Cecilapp/Cecil/commit/4dc2b32dff94cb4f2541eaae905039c70cc5f23f)
- Rename docs/pull_request_template.md to .github/pull_request_template.md [`b389eae`](https://github.com/Cecilapp/Cecil/commit/b389eae32fc9c63ed887b174055618a72b0c0516)
- Rename .github/ISSUE_TEMPLATE/feature_request.md to docs/ISSUE_TEMPLATE/feature_request.md [`9a75cca`](https://github.com/Cecilapp/Cecil/commit/9a75cca67ceb6127d3acb6183bc790d4b9a2b0ff)
- Rename .github/docs/bug_report.md to docs/ISSUE_TEMPLATE/bug_report.md [`14a6fb8`](https://github.com/Cecilapp/Cecil/commit/14a6fb8b5617ad525175349ca9925770c0308a16)
- Rename .github/ISSUE_TEMPLATE/bug_report.md to .github/docs/bug_report.md [`19c04f8`](https://github.com/Cecilapp/Cecil/commit/19c04f8acccd2ace092479c375c134ff252fa597)
- Rename docs/wip/flow-chart.graphml to docs/charts/build-life-cycle.graphml [`4662e72`](https://github.com/Cecilapp/Cecil/commit/4662e72a161bb04ba4408a4021bde0136e2ecb49)

#### [5.14.4](https://github.com/Cecilapp/Cecil/compare/5.14.3...5.14.4)

> 5 March 2020

- Fix output index path [`#633`](https://github.com/Cecilapp/Cecil/pull/633)

#### [5.14.3](https://github.com/Cecilapp/Cecil/compare/5.14.2...5.14.3)

> 4 March 2020

- Fix dry-run option [`#632`](https://github.com/Cecilapp/Cecil/pull/632)

#### [5.14.2](https://github.com/Cecilapp/Cecil/compare/5.14.1...5.14.2)

> 4 March 2020

- Fix steps message [`#630`](https://github.com/Cecilapp/Cecil/pull/630)

#### [5.14.1](https://github.com/Cecilapp/Cecil/compare/5.14.0...5.14.1)

> 3 March 2020

- Images lazy loading [`#628`](https://github.com/Cecilapp/Cecil/pull/628)

#### [5.14.0](https://github.com/Cecilapp/Cecil/compare/5.13.5...5.14.0)

> 3 March 2020

- Feature responsive images [`#627`](https://github.com/Cecilapp/Cecil/pull/627)
- Update README.md [`84bc3ce`](https://github.com/Cecilapp/Cecil/commit/84bc3ce3326981585819918420ee54e2e613f66a)

#### [5.13.5](https://github.com/Cecilapp/Cecil/compare/5.13.4...5.13.5)

> 2 March 2020

- Fix links to Markdown files [`#624`](https://github.com/Cecilapp/Cecil/pull/624)
- Update deploy-dist.sh [`64b4ef3`](https://github.com/Cecilapp/Cecil/commit/64b4ef32ac7c9458226711bcfcefa77f7467cad9)

#### [5.13.4](https://github.com/Cecilapp/Cecil/compare/5.13.3...5.13.4)

> 2 March 2020

- Update Travis config [`#623`](https://github.com/Cecilapp/Cecil/pull/623)
- Maintenance [`296bcad`](https://github.com/Cecilapp/Cecil/commit/296bcad3596219bb90693304b08195fddad9dccd)
- Maintenance [`4866bc9`](https://github.com/Cecilapp/Cecil/commit/4866bc9ae90b8ef574a1eaf572d3a6083e01cd30)

#### [5.13.3](https://github.com/Cecilapp/Cecil/compare/5.13.2...5.13.3)

> 2 March 2020

- Clean code [`#622`](https://github.com/Cecilapp/Cecil/pull/622)

#### [5.13.2](https://github.com/Cecilapp/Cecil/compare/5.13.1...5.13.2)

> 2 March 2020

- Fix Assets/Image [`#621`](https://github.com/Cecilapp/Cecil/pull/621)
- Update deps [`e5177f4`](https://github.com/Cecilapp/Cecil/commit/e5177f4640dde59b2bcda7d6204e159106ed425a)

#### [5.13.1](https://github.com/Cecilapp/Cecil/compare/5.13.0...5.13.1)

> 1 March 2020

- Fix cache copy [`#611`](https://github.com/Cecilapp/Cecil/pull/611)

#### [5.13.0](https://github.com/Cecilapp/Cecil/compare/5.12.1...5.13.0)

> 28 February 2020

- Assets/Image [`#597`](https://github.com/Cecilapp/Cecil/pull/597)
- Code Style [`#608`](https://github.com/Cecilapp/Cecil/pull/608)
- Update readme [`a988c82`](https://github.com/Cecilapp/Cecil/commit/a988c82ffb70fbfd763e35f8d7bacd58758e9959)
- Update 7.Library.md [`8df1760`](https://github.com/Cecilapp/Cecil/commit/8df1760c056cd44b4b0357d84d9ca7e846329481)
- Update README.md [`31720ac`](https://github.com/Cecilapp/Cecil/commit/31720ac13a61f8e9ec324fdc94ef83c57dd825a0)
- Update README.md [`efd46b7`](https://github.com/Cecilapp/Cecil/commit/efd46b73de82846b7cedaed0935a9fc4b0fff365)
- Update 2.Content.md [`03b6497`](https://github.com/Cecilapp/Cecil/commit/03b64970c402e7a6ae432daa34bff9955c79be3e)
- Update cecil-demo.gif [`2d50e70`](https://github.com/Cecilapp/Cecil/commit/2d50e70a87101485b47e56304a60b660f140358f)

#### [5.12.1](https://github.com/Cecilapp/Cecil/compare/5.12.0...5.12.1)

> 26 February 2020

- 🚧 Fix menus [`#604`](https://github.com/Cecilapp/Cecil/pull/604)
- Code Style (bis) [`#600`](https://github.com/Cecilapp/Cecil/pull/600)
- Code Style [`#599`](https://github.com/Cecilapp/Cecil/pull/599)
- Update .scrutinizer.yml [`#596`](https://github.com/Cecilapp/Cecil/pull/596)
- Add Util::isExternalUrl [`#595`](https://github.com/Cecilapp/Cecil/pull/595)
- Cleaning utils [`#594`](https://github.com/Cecilapp/Cecil/pull/594)
- Update deps [`f53db28`](https://github.com/Cecilapp/Cecil/commit/f53db288ba69565b2568b507847d5828eb410687)
- Update 2.Content.md [`7434650`](https://github.com/Cecilapp/Cecil/commit/7434650e56456d319760f39be4ab52b6bd59ffdd)
- Update 3.Templates.md [`43f9be5`](https://github.com/Cecilapp/Cecil/commit/43f9be551d16fa38f0fac083c158ffa8c8403bb6)
- Update 4.Configuration.md [`54bbf21`](https://github.com/Cecilapp/Cecil/commit/54bbf21a80d43c6bee0732da1eabd472e4f60172)
- Update 3.Templates.md [`86c9f1b`](https://github.com/Cecilapp/Cecil/commit/86c9f1be0db60e450cc49561f7c8b638230ae559)
- Update 3.Templates.md [`f9c9fc5`](https://github.com/Cecilapp/Cecil/commit/f9c9fc55d3036aabcb94616125b643437efcfb0e)
- Fix menus docs [`55992f7`](https://github.com/Cecilapp/Cecil/commit/55992f7b95e9ce1e184886b12c9dba5a385dcc7b)
- Update 2.Content.md [`cf15932`](https://github.com/Cecilapp/Cecil/commit/cf159325750b0d081317f248b402a22ccb324a38)
- Update 2.Content.md [`bd377de`](https://github.com/Cecilapp/Cecil/commit/bd377de7f8919afd814e915740bf78497f66033a)
- Update Build.php [`5e6b959`](https://github.com/Cecilapp/Cecil/commit/5e6b95912c42c11bb2ff4e1990938f72eb44c11f)
- Update 6.Deploy.md [`61464ff`](https://github.com/Cecilapp/Cecil/commit/61464fff425f31f5e45f53f8461e355a017ce4d8)
- Update 3.Templates.md [`648ef84`](https://github.com/Cecilapp/Cecil/commit/648ef843a90bd2430ac138ad047e8c7d98042bb9)
- Update deploy-dist.sh [`a19ae1a`](https://github.com/Cecilapp/Cecil/commit/a19ae1a1660f0b3b949f36a7968605ef8540f065)
- Update 4.Configuration.md [`0ff8e67`](https://github.com/Cecilapp/Cecil/commit/0ff8e67da07924a819439a72abb056af7309edf0)
- Update 4.Configuration.md [`6d25893`](https://github.com/Cecilapp/Cecil/commit/6d25893eed548d1c4b1545d0cf6a3530498ef093)
- Update 1.Quick Start.md [`cebed90`](https://github.com/Cecilapp/Cecil/commit/cebed90da4c7b2deeba8f426dc362067a64387cd)

#### [5.12.0](https://github.com/Cecilapp/Cecil/compare/5.11.1...5.12.0)

> 24 February 2020

- Add feature: Twig filter image resize(width) [`#593`](https://github.com/Cecilapp/Cecil/pull/593)
- Update docs [`520fe1f`](https://github.com/Cecilapp/Cecil/commit/520fe1fcb0d616322887352c0c1ee49411b0c1a1)

#### [5.11.1](https://github.com/Cecilapp/Cecil/compare/5.11.0...5.11.1)

> 24 February 2020

- Fix copy if exclude is null [`#590`](https://github.com/Cecilapp/Cecil/pull/590)
- Clean code [`205d1ce`](https://github.com/Cecilapp/Cecil/commit/205d1ceda516e6fb070c9634e197061ed3db30e6)

#### [5.11.0](https://github.com/Cecilapp/Cecil/compare/5.10.2...5.11.0)

> 24 February 2020

- Add image resize feature [`#587`](https://github.com/Cecilapp/Cecil/pull/587)
- Update docs [`ab21d49`](https://github.com/Cecilapp/Cecil/commit/ab21d4903bd59c0b2cb27e7b7f728f2fb2ccb41d)
- Update 3.Templates.md [`23d357f`](https://github.com/Cecilapp/Cecil/commit/23d357f44ac7ff7baa1f21c008761593c3e1ce33)
- Update docs [`21edf03`](https://github.com/Cecilapp/Cecil/commit/21edf0313ac4305eba030d987d442a16b4bccc53)
- Update docs [`626df84`](https://github.com/Cecilapp/Cecil/commit/626df84017dd6984a6be5f1084166341a41184b3)
- Update 2.Content.md [`66024c7`](https://github.com/Cecilapp/Cecil/commit/66024c7ce1e9549b0463407c451d60b53c38ab8a)
- Update 2.Content.md [`0fee287`](https://github.com/Cecilapp/Cecil/commit/0fee287647880f253ef275b3c504ed2a8863ee0c)
- Fix server router [`97c7935`](https://github.com/Cecilapp/Cecil/commit/97c7935b512604eff0780e460d9b28d22110f142)
- Update 1.Quick Start.md [`6dd0e56`](https://github.com/Cecilapp/Cecil/commit/6dd0e560fbe289b9fa4db2355f6f49c66b7fafeb)
- Update 4.Configuration.md [`16e555e`](https://github.com/Cecilapp/Cecil/commit/16e555e7df77101eb5a32f11cc32c0565238ee1e)
- Update 3.Templates.md [`6d919c6`](https://github.com/Cecilapp/Cecil/commit/6d919c698e2781547949331c3f8e94ecd9779805)
- Update 2.Content.md [`9a6b1a8`](https://github.com/Cecilapp/Cecil/commit/9a6b1a86b37ec8326b9f839be4e88092e92c4896)
- Update fixtures [`55fb5eb`](https://github.com/Cecilapp/Cecil/commit/55fb5eb54d70c5ee208d0bf5b0fcbd88f900b197)
- Update 2.Content.md [`be2ec20`](https://github.com/Cecilapp/Cecil/commit/be2ec20abe4ea90be4115fb39904c1238a8f360e)
- Update 2.Content.md [`4ea1d91`](https://github.com/Cecilapp/Cecil/commit/4ea1d91f5ec0774ff3c831088ad52c141d3ccb09)
- Update 4.Configuration.md [`a1b2869`](https://github.com/Cecilapp/Cecil/commit/a1b286992f31588bc7f68c8772c117d520e62a98)
- Update 2.Content.md [`d753d25`](https://github.com/Cecilapp/Cecil/commit/d753d25502d34116aae9e406958140daf36921ed)
- Update 4.Configuration.md [`db2b104`](https://github.com/Cecilapp/Cecil/commit/db2b104249d12bafce493a3d2f7aba963db9b545)

#### [5.10.2](https://github.com/Cecilapp/Cecil/compare/5.10.1...5.10.2)

> 10 February 2020

- Fix 'show:content' command [`#583`](https://github.com/Cecilapp/Cecil/pull/583)
- Update 4.Configuration.md [`242606d`](https://github.com/Cecilapp/Cecil/commit/242606dccc2d5169f899bd93d5fd58e353e21723)

#### [5.10.1](https://github.com/Cecilapp/Cecil/compare/5.10.0...5.10.1)

> 10 February 2020

- Fix static copy [`#581`](https://github.com/Cecilapp/Cecil/pull/581)
- Update docs [`dc1269c`](https://github.com/Cecilapp/Cecil/commit/dc1269cd03bf93bea4d40d2e9bcd9af2a149db56)
- Update deps [`0d4306c`](https://github.com/Cecilapp/Cecil/commit/0d4306c6db487a7ddfa9a3c51380cd328b13a69a)

#### [5.10.0](https://github.com/Cecilapp/Cecil/compare/5.9.2...5.10.0)

> 10 February 2020

- Config `static: exclude` accepts globs, strings, regexes [`#580`](https://github.com/Cecilapp/Cecil/pull/580)

#### [5.9.2](https://github.com/Cecilapp/Cecil/compare/5.9.1...5.9.2)

> 10 February 2020

- Fix skeleton [`#579`](https://github.com/Cecilapp/Cecil/pull/579)
- Update 4.Configuration.md [`59e5eca`](https://github.com/Cecilapp/Cecil/commit/59e5eca79b7a8b99628890b91a6aad438fb765eb)
- Update 4.Configuration.md [`c2b34b9`](https://github.com/Cecilapp/Cecil/commit/c2b34b9adc57e76b8a811f91e3abca0cf8879c03)

#### [5.9.1](https://github.com/Cecilapp/Cecil/compare/5.9.0...5.9.1)

> 7 February 2020

- Fix Twig deprecated class [`#576`](https://github.com/Cecilapp/Cecil/pull/576)
- Update 4.Configuration.md [`eef7b6c`](https://github.com/Cecilapp/Cecil/commit/eef7b6c1618fc90b72c223ddad935a4263dcab70)

#### [5.9.0](https://github.com/Cecilapp/Cecil/compare/5.8.3...5.9.0)

> 6 February 2020

- Rebuilds output formats configuration structure [`#575`](https://github.com/Cecilapp/Cecil/pull/575)
- Update README.md [`82516da`](https://github.com/Cecilapp/Cecil/commit/82516da269193569324f647a2e2dd479476a5447)

#### [5.8.3](https://github.com/Cecilapp/Cecil/compare/5.8.2...5.8.3)

> 5 February 2020

- Add 'window.location' in redirect template [`#574`](https://github.com/Cecilapp/Cecil/pull/574)

#### [5.8.2](https://github.com/Cecilapp/Cecil/compare/5.8.1...5.8.2)

> 5 February 2020

- Allow dot in slugify pattern [`#573`](https://github.com/Cecilapp/Cecil/pull/573)

#### [5.8.1](https://github.com/Cecilapp/Cecil/compare/5.8.0...5.8.1)

> 4 February 2020

- Fix virtualpages generator [`#572`](https://github.com/Cecilapp/Cecil/pull/572)

#### [5.8.0](https://github.com/Cecilapp/Cecil/compare/5.7.0...5.8.0)

> 4 February 2020

- Rebuilds virtual pages configuration structure [`#571`](https://github.com/Cecilapp/Cecil/pull/571)
- Clean code [`#569`](https://github.com/Cecilapp/Cecil/pull/569)
- Update deps [`0711144`](https://github.com/Cecilapp/Cecil/commit/071114462618a3096ca5f5be9c563d81a78bff14)
- Update Util.php [`a0686c0`](https://github.com/Cecilapp/Cecil/commit/a0686c0d576e670c2ac0dfdbeb193f3f8fe0a85a)

#### [5.7.0](https://github.com/Cecilapp/Cecil/compare/5.6.1...5.7.0)

> 3 February 2020

- Rebuilds languages configuration structure [`#568`](https://github.com/Cecilapp/Cecil/pull/568)

#### [5.6.1](https://github.com/Cecilapp/Cecil/compare/5.6.0...5.6.1)

> 1 February 2020

- Fix menus [`#557`](https://github.com/Cecilapp/Cecil/pull/557)
- Create CODE_OF_CONDUCT.md [`#556`](https://github.com/Cecilapp/Cecil/pull/556)

#### [5.6.0](https://github.com/Cecilapp/Cecil/compare/5.5.0...5.6.0)

> 30 January 2020

- Better menus! [`#555`](https://github.com/Cecilapp/Cecil/pull/555)

#### [5.5.0](https://github.com/Cecilapp/Cecil/compare/5.4.3...5.5.0)

> 29 January 2020

- Enhance data loader [`#553`](https://github.com/Cecilapp/Cecil/pull/553)
- Update Docs [`85a9a1a`](https://github.com/Cecilapp/Cecil/commit/85a9a1af3d65e74befd7cbe7669455018e455beb)
- Update 5.Commands.md [`f2f283a`](https://github.com/Cecilapp/Cecil/commit/f2f283a3c1c468028a3abdecc91449b7913dc045)
- Clean code [`d00c475`](https://github.com/Cecilapp/Cecil/commit/d00c4755a2772a775e430b6cad3c94c7b21b0536)

#### [5.4.3](https://github.com/Cecilapp/Cecil/compare/5.4.2...5.4.3)

> 29 January 2020

- Fix JSON templates [`#551`](https://github.com/Cecilapp/Cecil/pull/551)

#### [5.4.2](https://github.com/Cecilapp/Cecil/compare/5.4.1...5.4.2)

> 28 January 2020

- Fix optimize cmd [`#550`](https://github.com/Cecilapp/Cecil/pull/550)

#### [5.4.1](https://github.com/Cecilapp/Cecil/compare/5.4.0...5.4.1)

> 28 January 2020

- Fix index output file [`#549`](https://github.com/Cecilapp/Cecil/pull/549)
- Update README.md [`9eeb742`](https://github.com/Cecilapp/Cecil/commit/9eeb7427eac3c66cd7db944dbe06699cf0d7714b)

#### [5.4.0](https://github.com/Cecilapp/Cecil/compare/5.3.2...5.4.0)

> 27 January 2020

- Optimization file feature [`#548`](https://github.com/Cecilapp/Cecil/pull/548)

#### [5.3.2](https://github.com/Cecilapp/Cecil/compare/5.3.1...5.3.2)

> 27 January 2020

- Update deps [`20b5fdb`](https://github.com/Cecilapp/Cecil/commit/20b5fdb41b85d24464dda41a5c83616dcddba5bf)

#### [5.3.1](https://github.com/Cecilapp/Cecil/compare/5.3.0...5.3.1)

> 21 January 2020

- Add images extensions for optimization [`#538`](https://github.com/Cecilapp/Cecil/pull/538)

#### [5.3.0](https://github.com/Cecilapp/Cecil/compare/5.2.3...5.3.0)

> 21 January 2020

- Feature images optimization [`#537`](https://github.com/Cecilapp/Cecil/pull/537)

#### [5.2.3](https://github.com/Cecilapp/Cecil/compare/5.2.2...5.2.3)

> 20 January 2020

- Fix scssphp [`#534`](https://github.com/Cecilapp/Cecil/pull/534)

#### [5.2.2](https://github.com/Cecilapp/Cecil/compare/5.2.1...5.2.2)

> 20 January 2020

- Update scssphp [`#532`](https://github.com/Cecilapp/Cecil/pull/532)

#### [5.2.1](https://github.com/Cecilapp/Cecil/compare/5.2.0...5.2.1)

> 16 January 2020

- Fix data sub dir [`#531`](https://github.com/Cecilapp/Cecil/pull/531)
- Update FUNDING.yml [`f2d1ded`](https://github.com/Cecilapp/Cecil/commit/f2d1dedb7f18f31d7bfe20bb505e5042e8bd3dae)

#### [5.2.0](https://github.com/Cecilapp/Cecil/compare/5.1.1...5.2.0)

> 15 January 2020

- Import data from YAML files [`#529`](https://github.com/Cecilapp/Cecil/pull/529)

#### [5.1.1](https://github.com/Cecilapp/Cecil/compare/5.1.0...5.1.1)

> 14 January 2020

- Fix console log output [`#527`](https://github.com/Cecilapp/Cecil/pull/527)

#### [5.1.0](https://github.com/Cecilapp/Cecil/compare/5.0.1...5.1.0)

> 13 January 2020

- Add date prefix to new page [`#525`](https://github.com/Cecilapp/Cecil/pull/525)

#### [5.0.1](https://github.com/Cecilapp/Cecil/compare/5.0.0...5.0.1)

> 13 January 2020

- 5.0.1 [`#524`](https://github.com/Cecilapp/Cecil/pull/524)
- Minor fix [`1cf77de`](https://github.com/Cecilapp/Cecil/commit/1cf77dea2debffcb0dbd44bca1a5e255026dd76c)
- Update composer.lock [`0ad8f64`](https://github.com/Cecilapp/Cecil/commit/0ad8f64cd7ef5437f8a9440025e3a61b2d20c280)
- Add Composer command [`549de64`](https://github.com/Cecilapp/Cecil/commit/549de64f31a56fc300164fa413c26414422edce5)

### [5.0.0](https://github.com/Cecilapp/Cecil/compare/4.31.3...5.0.0)

> 11 January 2020

- Apply fixes from StyleCI [`#523`](https://github.com/Cecilapp/Cecil/pull/523)
- Apply fixes from StyleCI [`#522`](https://github.com/Cecilapp/Cecil/pull/522)
- Apply fixes from StyleCI [`#521`](https://github.com/Cecilapp/Cecil/pull/521)
- Apply fixes from StyleCI [`#520`](https://github.com/Cecilapp/Cecil/pull/520)
- Apply fixes from StyleCI [`#519`](https://github.com/Cecilapp/Cecil/pull/519)
- Apply fixes from StyleCI [`#518`](https://github.com/Cecilapp/Cecil/pull/518)
- Apply fixes from StyleCI [`#517`](https://github.com/Cecilapp/Cecil/pull/517)
- Apply fixes from StyleCI [`#516`](https://github.com/Cecilapp/Cecil/pull/516)
- Apply fixes from StyleCI [`#515`](https://github.com/Cecilapp/Cecil/pull/515)
- Apply fixes from StyleCI [`#514`](https://github.com/Cecilapp/Cecil/pull/514)
- Apply fixes from StyleCI [`#513`](https://github.com/Cecilapp/Cecil/pull/513)
- Apply fixes from StyleCI [`#512`](https://github.com/Cecilapp/Cecil/pull/512)
- Apply fixes from StyleCI [`#491`](https://github.com/Cecilapp/Cecil/pull/491)
- Rename commands [`15dc787`](https://github.com/Cecilapp/Cecil/commit/15dc787694922245049d2fd1a074eed007e86abc)
- WIP [`9880c9c`](https://github.com/Cecilapp/Cecil/commit/9880c9c0b768e8e5a6242f2367fddc2fedd9efaa)
- Update composer.lock [`462bbbe`](https://github.com/Cecilapp/Cecil/commit/462bbbe05096c4ea1d01e9fc3d02e7e0be81f6cb)
- WIP [`c5adef6`](https://github.com/Cecilapp/Cecil/commit/c5adef60264d599d7635daddfe06f01f91b12675)
- Delete AbstractCommand.php [`1e8afb8`](https://github.com/Cecilapp/Cecil/commit/1e8afb8ae6bded54155add369f2df5efc8b3a56f)
- Create CommandServe.php [`7f13a56`](https://github.com/Cecilapp/Cecil/commit/7f13a5689e017a3c87fc66ccd66813000501132d)
- Clean code [`a3a24cf`](https://github.com/Cecilapp/Cecil/commit/a3a24cf22b401060f40e319304623eb0639a519f)
- Create CommandNewPage.php [`d278dba`](https://github.com/Cecilapp/Cecil/commit/d278dbab1b1b3b65b95797d0e933f23a0ddc6d04)
- Delete routes.php [`8a4d2f4`](https://github.com/Cecilapp/Cecil/commit/8a4d2f4ce7b42dec9860bdf0301ef2984303a8bd)
- Create CommandShowContent.php [`6deafab`](https://github.com/Cecilapp/Cecil/commit/6deafabbfe3b33327da98f7fa08d0a924d330bfb)
- Create CommandSelfUpdate.php [`edd59f6`](https://github.com/Cecilapp/Cecil/commit/edd59f6458caf27a31a0b7c3af6f46181bcb606c)
- WIP [`93cb999`](https://github.com/Cecilapp/Cecil/commit/93cb999dd516af1fe57738ff86cd246958d0a4b3)
- Create CommandShowConfig.php [`fd99ece`](https://github.com/Cecilapp/Cecil/commit/fd99ece3b63786df138ea95996f3260818c3624c)
- Create CommandNewSite.php [`31fc54c`](https://github.com/Cecilapp/Cecil/commit/31fc54cfc4ace32749e479cfeec3e80afc4f4a23)
- Create CommandClean.php [`8a801d7`](https://github.com/Cecilapp/Cecil/commit/8a801d78f6897674678d2f6b04de194faed7327a)
- CS [`439ffcd`](https://github.com/Cecilapp/Cecil/commit/439ffcdf2fd2636d0f70ab63e165fee7d3c26c85)
- Clean code [`f34f7f0`](https://github.com/Cecilapp/Cecil/commit/f34f7f001a810300938e57f2a21454de2bb45b81)
- WIP [`5eb48f9`](https://github.com/Cecilapp/Cecil/commit/5eb48f9aa13ba7c7f9a122c128bacb89453a30dc)
- Update Command.php [`4e4ad37`](https://github.com/Cecilapp/Cecil/commit/4e4ad370bb06d982c6b9fefbdbecb2975818a46d)
- Update Command.php [`995583b`](https://github.com/Cecilapp/Cecil/commit/995583b6c48acceaec8ae06370f812605e59689b)
- Update composer.json [`e8fdf1f`](https://github.com/Cecilapp/Cecil/commit/e8fdf1fdd81bfafe997433e4db69c25aaa057bb5)
- Delete CommandTest.php [`a283fff`](https://github.com/Cecilapp/Cecil/commit/a283fffd099d7f1000754637ffd46515777291db)
- Update cecil [`460f0c7`](https://github.com/Cecilapp/Cecil/commit/460f0c75fc214cdf1d272c0f469d9a10072187a0)
- Update Application.php [`f4655c2`](https://github.com/Cecilapp/Cecil/commit/f4655c24b46d5fa4d31ac981ca7fb4f4e6e5fa47)
- Bump yosymfony/resource-watcher from 2.0.0 to 2.0.1 [`3d64f47`](https://github.com/Cecilapp/Cecil/commit/3d64f47fcfe1d0da815ebdf13f033cd6aaad38a4)
- Update Command.php [`3f4922d`](https://github.com/Cecilapp/Cecil/commit/3f4922ddf135f7d736645703c2f70da77f540f92)
- Clean code [`c3b3e5d`](https://github.com/Cecilapp/Cecil/commit/c3b3e5d379311a12b05fe7ba384d1b7fa06a53e1)
- CS [`7a5fb03`](https://github.com/Cecilapp/Cecil/commit/7a5fb03b2c067951f43144300a6761baced48e48)
- Update Command.php [`ba034b4`](https://github.com/Cecilapp/Cecil/commit/ba034b49b866998bd58c493464cb6375a41e0fe7)
- Update CommandBuild.php [`7b06c51`](https://github.com/Cecilapp/Cecil/commit/7b06c51a37ed96d013b2d6f3afb2a1da89596f18)
- Update CommandBuild.php [`81598ec`](https://github.com/Cecilapp/Cecil/commit/81598ec2463d8ef85ac4b9b5348f902b2030f9ec)
- Update Command.php [`82e3b30`](https://github.com/Cecilapp/Cecil/commit/82e3b30dc27ccfe2c5e3d7d7b55f1f9d7d548d6f)
- Update CommandNewSite.php [`7c6660d`](https://github.com/Cecilapp/Cecil/commit/7c6660dc37835c0e47bbe85ffafa1abcf6818623)
- Update Clean.php [`fab7bfa`](https://github.com/Cecilapp/Cecil/commit/fab7bfa54c8613d335c95ff78cf86140e418bcbe)
- Update Command.php [`572e023`](https://github.com/Cecilapp/Cecil/commit/572e023f98a000343b4896e6a323adc0ff069098)
- Update CommandBuild.php [`689f46f`](https://github.com/Cecilapp/Cecil/commit/689f46f67e548082c0633f9b8a4571fa85c05d89)
- Update ShowContent.php [`4dad7e1`](https://github.com/Cecilapp/Cecil/commit/4dad7e1b43aa896e0c2ba0cf5a979c51ae8ea003)
- Update Command.php [`2124009`](https://github.com/Cecilapp/Cecil/commit/2124009dbcc4d06dd2520c474b771aac76c4d6ba)
- Update NewPage.php [`a827316`](https://github.com/Cecilapp/Cecil/commit/a8273165e6267abf54d595b6d34cd50ec828faa0)
- Update Build.php [`03d337f`](https://github.com/Cecilapp/Cecil/commit/03d337f76f90baeee00f82b3e17b945c85caccc4)
- Update CommandBuild.php [`6549b11`](https://github.com/Cecilapp/Cecil/commit/6549b11412c0b2be78cb6a0f6ee8ab976e94e2ef)
- Update Command.php [`a38411f`](https://github.com/Cecilapp/Cecil/commit/a38411f0094569bdb0734513073bb1bfefe62bc2)
- Update Command.php [`be5f046`](https://github.com/Cecilapp/Cecil/commit/be5f046223edcd29d6f4517422f3e0ea25b95c5a)
- Update Builder.php [`63c13e3`](https://github.com/Cecilapp/Cecil/commit/63c13e32abe31e4572fc42f3e750a493c0cf43d9)
- Update ShowConfig.php [`ccd43d3`](https://github.com/Cecilapp/Cecil/commit/ccd43d3080253796ad96818c1e0f0d8ceaa19f0b)
- Update Serve.php [`9c880cb`](https://github.com/Cecilapp/Cecil/commit/9c880cb0e18e081a7e7d727b97a716d2b88fb628)
- Update SelfUpdate.php [`bdf3cc0`](https://github.com/Cecilapp/Cecil/commit/bdf3cc02b4ed021a673b0a865c15f8cecdc59d39)
- Update NewSite.php [`1807c78`](https://github.com/Cecilapp/Cecil/commit/1807c78884c7c0d339fe6668b8fb06a4d8d09c77)
- Update NewPage.php [`a589710`](https://github.com/Cecilapp/Cecil/commit/a5897105f4885c62c354187b3229001ab6c5667c)
- Update Command.php [`749e240`](https://github.com/Cecilapp/Cecil/commit/749e24044165f74f8bb8b05fc604a80f222bfd69)
- Update SelfUpdate.php [`d42e422`](https://github.com/Cecilapp/Cecil/commit/d42e422fdd116d3fa5038ff1742e8cdc262b84ad)
- Update Command.php [`cf8aa3b`](https://github.com/Cecilapp/Cecil/commit/cf8aa3b37679cb55ca9f2e9958ff83663ee81e62)
- Update Application.php [`26a6406`](https://github.com/Cecilapp/Cecil/commit/26a640682e1de1c45e22fe37a66e62511bd04f12)
- Update Command.php [`6fee0b7`](https://github.com/Cecilapp/Cecil/commit/6fee0b71c676a1e3fdf83c8cad3c37ba7d4e4ac3)
- Update 1.Quick Start.md [`aa1ba28`](https://github.com/Cecilapp/Cecil/commit/aa1ba287c31b051d243bc20068d1aeb26d438047)
- Update README.md [`1bcc7a3`](https://github.com/Cecilapp/Cecil/commit/1bcc7a36f92a14185a63d90185601cea4d2a58eb)
- Update CommandSelfUpdate.php [`eed6e93`](https://github.com/Cecilapp/Cecil/commit/eed6e93478975df7165cc4c06ac3dd67ca2a1557)
- Update CommandServe.php [`c2e3c7e`](https://github.com/Cecilapp/Cecil/commit/c2e3c7e3711fe939f1e350a8e7776cca58401b6b)
- Update CommandBuild.php [`da98c57`](https://github.com/Cecilapp/Cecil/commit/da98c57c3222b57b52275540c0a28b1e49bb8703)
- Update Application.php [`a4d361f`](https://github.com/Cecilapp/Cecil/commit/a4d361fed36310892d4845da005c2e5b5649dade)
- Update Application.php [`ca7e609`](https://github.com/Cecilapp/Cecil/commit/ca7e609adc9113d0af7e7106f1a28d6477c14ef1)
- Update Application.php [`575c8e6`](https://github.com/Cecilapp/Cecil/commit/575c8e6a4978e76f1784e8bc9650f094e9b8080e)
- Update CommandSelfUpdate.php [`3fbe37f`](https://github.com/Cecilapp/Cecil/commit/3fbe37f4cfdcbcdfac7216c4a52926ab3a5c1aa1)
- Update CommandBuild.php [`54514be`](https://github.com/Cecilapp/Cecil/commit/54514bef75fb017a06de078f2e307fb94172e985)
- Update Command.php [`42f9952`](https://github.com/Cecilapp/Cecil/commit/42f995286abd8fa2bfb033d9f11305b4fd5c2109)
- Merge pull request #511 from Cecilapp/dependabot/composer/yosymfony/resource-watcher-2.0.1 [`23385bb`](https://github.com/Cecilapp/Cecil/commit/23385bb7f513713b929eac97d8a8d2bae5a4fcc9)

#### [4.31.3](https://github.com/Cecilapp/Cecil/compare/4.31.2...4.31.3)

> 6 January 2020

- Fix empty taxonomy [`#509`](https://github.com/Cecilapp/Cecil/pull/509)

#### [4.31.2](https://github.com/Cecilapp/Cecil/compare/4.31.1...4.31.2)

> 5 January 2020

- Fix Composer lock file... [`#507`](https://github.com/Cecilapp/Cecil/pull/507)

#### [4.31.1](https://github.com/Cecilapp/Cecil/compare/4.31.0...4.31.1)

> 5 January 2020

- Fix Parsedown footnotes [`#506`](https://github.com/Cecilapp/Cecil/pull/506)

#### [4.31.0](https://github.com/Cecilapp/Cecil/compare/4.30.1...4.31.0)

> 5 January 2020

- Create new page with date prefix [`#504`](https://github.com/Cecilapp/Cecil/pull/504)

#### [4.30.1](https://github.com/Cecilapp/Cecil/compare/4.30.0...4.30.1)

> 25 December 2019

- Fix build time calcul [`#499`](https://github.com/Cecilapp/Cecil/pull/499)

#### [4.30.0](https://github.com/Cecilapp/Cecil/compare/4.29.2...4.30.0)

> 25 December 2019

- Enhance serve livereload [`#498`](https://github.com/Cecilapp/Cecil/pull/498)

#### [4.29.2](https://github.com/Cecilapp/Cecil/compare/4.29.1...4.29.2)

> 17 December 2019

- Fix pagination [`#490`](https://github.com/Cecilapp/Cecil/pull/490)

#### [4.29.1](https://github.com/Cecilapp/Cecil/compare/4.29.0...4.29.1)

> 17 December 2019

- Router supports SVG files [`#489`](https://github.com/Cecilapp/Cecil/pull/489)

#### [4.29.0](https://github.com/Cecilapp/Cecil/compare/4.28.3...4.29.0)

> 17 December 2019

- Enhances pagination [`#488`](https://github.com/Cecilapp/Cecil/pull/488)

#### [4.28.3](https://github.com/Cecilapp/Cecil/compare/4.28.2...4.28.3)

> 15 December 2019

- Fix config import [`#486`](https://github.com/Cecilapp/Cecil/pull/486)

#### [4.28.2](https://github.com/Cecilapp/Cecil/compare/4.28.1...4.28.2)

> 12 December 2019

- Fix language [`#485`](https://github.com/Cecilapp/Cecil/pull/485)

#### [4.28.1](https://github.com/Cecilapp/Cecil/compare/4.28.0...4.28.1)

> 12 December 2019

- Fix Markdown link [`66abdba`](https://github.com/Cecilapp/Cecil/commit/66abdba303290388c8fb7a1b00a35c480b5f5aa8)

#### [4.28.0](https://github.com/Cecilapp/Cecil/compare/4.27.0...4.28.0)

> 12 December 2019

- Replace internal link to *.md files with the right URL [`#482`](https://github.com/Cecilapp/Cecil/pull/482)
- Update 2.Content.md [`79e4dbf`](https://github.com/Cecilapp/Cecil/commit/79e4dbffd0e8a677be76c91a5ced677872590c0b)

#### [4.27.0](https://github.com/Cecilapp/Cecil/compare/4.26.0...4.27.0)

> 11 December 2019

- Enhances Internationalization [`#478`](https://github.com/Cecilapp/Cecil/pull/478)
- Update 5.Commands.md [`117d48d`](https://github.com/Cecilapp/Cecil/commit/117d48d36e942fbe7b63cce1fbd5a8c63aa4226a)

#### [4.26.0](https://github.com/Cecilapp/Cecil/compare/4.25.1...4.26.0)

> 10 December 2019

- Add verbose mode for serve command [`#479`](https://github.com/Cecilapp/Cecil/pull/479)
- Create locale-codes.md [`e37dada`](https://github.com/Cecilapp/Cecil/commit/e37dadaff3c486f9b27fea3e1c37e115ea55a35b)
- Update 3.Templates.md [`2223fb2`](https://github.com/Cecilapp/Cecil/commit/2223fb2ec0ddd2822262f97b650e014af994a417)
- Update 3.Templates.md [`8a8ff82`](https://github.com/Cecilapp/Cecil/commit/8a8ff823f0460bbed1caabfc2612088a3c407148)
- Update 3.Templates.md [`fae4e54`](https://github.com/Cecilapp/Cecil/commit/fae4e54cabffba8e818193cc96d9e8665f237df8)
- Update 4.Configuration.md [`6986f12`](https://github.com/Cecilapp/Cecil/commit/6986f121af91b6c60dfd66343f3c764b7794deb7)

#### [4.25.1](https://github.com/Cecilapp/Cecil/compare/4.25.0...4.25.1)

> 5 December 2019

- Fix default templates [`#475`](https://github.com/Cecilapp/Cecil/pull/475)

#### [4.25.0](https://github.com/Cecilapp/Cecil/compare/4.24.2...4.25.0)

> 4 December 2019

- Create metatags template [`#434`](https://github.com/Cecilapp/Cecil/pull/434)

#### [4.24.2](https://github.com/Cecilapp/Cecil/compare/4.24.1...4.24.2)

> 3 December 2019

- Minor fix [`#474`](https://github.com/Cecilapp/Cecil/pull/474)

#### [4.24.1](https://github.com/Cecilapp/Cecil/compare/4.24.0...4.24.1)

> 3 December 2019

- Update VERSION [`770ab1b`](https://github.com/Cecilapp/Cecil/commit/770ab1bd9a4593308b533c7a48215ca91ef84057)
- Fix VERSION [`ba488d4`](https://github.com/Cecilapp/Cecil/commit/ba488d47eeb46c081ea342f8a70b1518c313fac3)

#### [4.24.0](https://github.com/Cecilapp/Cecil/compare/4.23.0...4.24.0)

> 2 December 2019

- Add version number in `generator` meta [`#473`](https://github.com/Cecilapp/Cecil/pull/473)
- Update deps [`c522e86`](https://github.com/Cecilapp/Cecil/commit/c522e867f79c1662b8c47e8d64d2b1065799b4b2)
- Clean comments [`340ace3`](https://github.com/Cecilapp/Cecil/commit/340ace35fddc945388a8e2e7208f48b83c8fd297)

#### [4.23.0](https://github.com/Cecilapp/Cecil/compare/4.22.1...4.23.0)

> 2 December 2019

- Enhance rendering performances [`#467`](https://github.com/Cecilapp/Cecil/pull/467)

#### [4.22.1](https://github.com/Cecilapp/Cecil/compare/4.22.0...4.22.1)

> 2 December 2019

- Fix pagination templates [`#472`](https://github.com/Cecilapp/Cecil/pull/472)
- Update composer.lock [`59dd598`](https://github.com/Cecilapp/Cecil/commit/59dd59896c7869162b12781a2d633150255c828a)
- Fix getenv fixture [`4579f6d`](https://github.com/Cecilapp/Cecil/commit/4579f6d1be1583d00ea9c54b30f0d302cc9a061e)

#### [4.22.0](https://github.com/Cecilapp/Cecil/compare/4.21.2...4.22.0)

> 26 November 2019

- Update .travis.yml [`#461`](https://github.com/Cecilapp/Cecil/pull/461)
- Update deps [`c3c6275`](https://github.com/Cecilapp/Cecil/commit/c3c62754556eec534948a0cf9a5fcc9dc7db93a4)
- Update deps [`392ba1a`](https://github.com/Cecilapp/Cecil/commit/392ba1a4d72d46036aa039e9cda0615255f0649e)
- Bump twig/twig from 2.11.3 to 2.12.1 [`e61c587`](https://github.com/Cecilapp/Cecil/commit/e61c58740d5e5a017f78998ec0893841a48e0c68)
- Bump phpmd/phpmd from 2.6.1 to 2.7.0 [`7cc402c`](https://github.com/Cecilapp/Cecil/commit/7cc402c1a9cfb364a93da14354c4fa962d75c46e)
- Bump zendframework/zend-progressbar from 2.6.0 to 2.7.0 [`a3f291e`](https://github.com/Cecilapp/Cecil/commit/a3f291ead866615eb4c4064701b1ea21e2d84b5a)
- Update README.md [`3191062`](https://github.com/Cecilapp/Cecil/commit/319106210f4b59eca3fa36d11bcbb54af2ac9505)
- Update 2.Content.md [`014634b`](https://github.com/Cecilapp/Cecil/commit/014634ba2975703c82475ebbf1c987872b26a505)
- Update 6.Deploy.md [`80274db`](https://github.com/Cecilapp/Cecil/commit/80274dbda7fad990d94fd8342a50d3ef4e5c1361)
- Update 1.Quick Start.md [`1a6437e`](https://github.com/Cecilapp/Cecil/commit/1a6437e8f79786a67b537e5e5665968a6566f34c)
- Update README.md [`e1f630b`](https://github.com/Cecilapp/Cecil/commit/e1f630b7d6436255c1ff9f2a164a0b2bd9269cf1)
- Update README.md [`1f62352`](https://github.com/Cecilapp/Cecil/commit/1f623524281e5a4cdac8eac6a8cd99a8d6330a62)
- Update FUNDING.yml [`bcdbc78`](https://github.com/Cecilapp/Cecil/commit/bcdbc787aabe02c8157428e270edb58a7aa2149f)
- Fix "alternates" template [`a119cda`](https://github.com/Cecilapp/Cecil/commit/a119cdaa795b4da5fb6f81b677f18c536194ad6e)
- Merge pull request #448 from Cecilapp/dependabot/composer/zendframework/zend-progressbar-2.7.0 [`d1b7183`](https://github.com/Cecilapp/Cecil/commit/d1b71834b17ad4218ec5aa6e83f81b0e8b7b577f)
- Merge pull request #449 from Cecilapp/dependabot/composer/twig/twig-2.12.1 [`5b5b4e5`](https://github.com/Cecilapp/Cecil/commit/5b5b4e5d28eb29a86f8e7820ef6ea7b0e3911aa4)
- Merge pull request #431 from Cecilapp/dependabot/composer/phpmd/phpmd-2.7.0 [`52ee369`](https://github.com/Cecilapp/Cecil/commit/52ee3693b3219a16c0a76ea9c832e65fd231fe6b)

#### [4.21.2](https://github.com/Cecilapp/Cecil/compare/4.21.1...4.21.2)

> 7 August 2019

- Fix config path ("site.") [`#433`](https://github.com/Cecilapp/Cecil/pull/433)
- Update and rename 6.Publish.md to 6.Deploy.md [`47712f9`](https://github.com/Cecilapp/Cecil/commit/47712f9048bde60b9b108fe62e73f1e9564d75cb)
- Update 6.Deploy.md [`bd8c241`](https://github.com/Cecilapp/Cecil/commit/bd8c24145b5e928d060a77464799086690c4387a)
- Update 6.Deploy.md [`835ba7a`](https://github.com/Cecilapp/Cecil/commit/835ba7ac27f1920177091a82ce96d3453a011a83)

#### [4.21.1](https://github.com/Cecilapp/Cecil/compare/4.21.0...4.21.1)

> 5 August 2019

- Fix --open option of New command [`#432`](https://github.com/Cecilapp/Cecil/pull/432)
- Clean documentation [`df32ee6`](https://github.com/Cecilapp/Cecil/commit/df32ee6e443d95bd2b2157fa30f18bdfb707f02c)
- Update 3.Templates.md [`3563d49`](https://github.com/Cecilapp/Cecil/commit/3563d49bc5146bdcc4a03b231757152f166b3185)

#### [4.21.0](https://github.com/Cecilapp/Cecil/compare/4.20.0...4.21.0)

> 31 July 2019

- i18n support! 🎉 [`#428`](https://github.com/Cecilapp/Cecil/pull/428)
- Update deps [`79cee0a`](https://github.com/Cecilapp/Cecil/commit/79cee0ae94c4da40aebc311f8e7472d29675f006)
- Update composer.lock [`4294edf`](https://github.com/Cecilapp/Cecil/commit/4294edf1522ab68d869de1d97173d24a506a748b)
- Update banner [`1a34179`](https://github.com/Cecilapp/Cecil/commit/1a34179ae9a78c47f246b9b68dae9615a155a585)

#### [4.20.0](https://github.com/Cecilapp/Cecil/compare/4.19.2...4.20.0)

> 20 July 2019

- New skeleton based on Primer [`8153251`](https://github.com/Cecilapp/Cecil/commit/81532516883742886add7cb7d678a883bd72eafa)
- Update 4.Configuration.md [`b2a3f5f`](https://github.com/Cecilapp/Cecil/commit/b2a3f5fe3672530e8030ad8b177f2151c10ca21d)
- Update 3.Templates.md [`fcad7b0`](https://github.com/Cecilapp/Cecil/commit/fcad7b0ba3c19d46801ad59626105bab7388ec3d)
- Update deps [`657db2b`](https://github.com/Cecilapp/Cecil/commit/657db2b9b06dd289b54e1e6eec0e9b5cbd95a485)
- Fix skeleton config [`22c90c6`](https://github.com/Cecilapp/Cecil/commit/22c90c6c97eec3e7024e0723d0ad88e99636004d)
- Update README.md [`7accf19`](https://github.com/Cecilapp/Cecil/commit/7accf19998c8b20c42e68f61e7bab43602dc53b3)
- Fix menu entry null weight [`baaee3a`](https://github.com/Cecilapp/Cecil/commit/baaee3a0321bdecf9df45b0a97945b394454ea13)
- Update cecil-demo.png [`db699d6`](https://github.com/Cecilapp/Cecil/commit/db699d6fbc32d7c5b57dc85147a5c1375f540af3)

#### [4.19.2](https://github.com/Cecilapp/Cecil/compare/4.19.1...4.19.2)

> 18 July 2019

- Fix menu item weight [`#420`](https://github.com/Cecilapp/Cecil/pull/420)

#### [4.19.1](https://github.com/Cecilapp/Cecil/compare/4.19.0...4.19.1)

> 18 July 2019

- Fix menu item weight [`#419`](https://github.com/Cecilapp/Cecil/pull/419)

#### [4.19.0](https://github.com/Cecilapp/Cecil/compare/4.18.0...4.19.0)

> 17 July 2019

- Change `config.yml` structure [`#416`](https://github.com/Cecilapp/Cecil/pull/416)

#### [4.18.0](https://github.com/Cecilapp/Cecil/compare/4.17.3...4.18.0)

> 12 July 2019

- Reworking taxonomy logic [`#401`](https://github.com/Cecilapp/Cecil/pull/401)
- Bump phpunit/phpunit from 7.5.12 to 7.5.13 [`373c6ba`](https://github.com/Cecilapp/Cecil/commit/373c6ba61357417e5a9951ce18262c4710a9e36e)
- Bump leafo/scssphp from 0.8.2 to 0.8.4 [`8135d16`](https://github.com/Cecilapp/Cecil/commit/8135d1620c2b3e270a60a86c3dc098f769e447e2)
- Bump twig/twig from 2.11.2 to 2.11.3 [`88bbebe`](https://github.com/Cecilapp/Cecil/commit/88bbebe546c9327adccd72bf204716d52e314a3a)
- Bump symfony/finder from 4.3.1 to 4.3.2 [`3aa56b7`](https://github.com/Cecilapp/Cecil/commit/3aa56b7093979c27a5dc544f987f4aae3b7eb227)
- Bump symfony/process from 4.3.1 to 4.3.2 [`d18e411`](https://github.com/Cecilapp/Cecil/commit/d18e41135678ed65650c213bcac03a3a35c3fa96)
- Bump symfony/yaml from 4.3.1 to 4.3.2 [`112928f`](https://github.com/Cecilapp/Cecil/commit/112928fb97869bc1870659a57d28671dbb9e3966)
- Merge pull request #404 from Cecilapp/dependabot/composer/leafo/scssphp-0.8.4 [`47721ea`](https://github.com/Cecilapp/Cecil/commit/47721ea464806a6bc7f8fec2e9095c02bf6a1f50)
- Merge pull request #405 from Cecilapp/dependabot/composer/phpunit/phpunit-7.5.13 [`3dccad3`](https://github.com/Cecilapp/Cecil/commit/3dccad3f1a2076bb32451a8923218c26152a5733)
- Merge pull request #407 from Cecilapp/dependabot/composer/symfony/yaml-4.3.2 [`84ab233`](https://github.com/Cecilapp/Cecil/commit/84ab2335a6d2dda378f81afd98114dcdcde70fa3)
- Merge pull request #406 from Cecilapp/dependabot/composer/twig/twig-2.11.3 [`d7c7532`](https://github.com/Cecilapp/Cecil/commit/d7c75327431c43b49feca8f3280bcf5d38da56cd)
- Merge pull request #409 from Cecilapp/dependabot/composer/symfony/finder-4.3.2 [`6493b03`](https://github.com/Cecilapp/Cecil/commit/6493b0380f90abd74a9019bcd322eda1ae5e33f4)
- Merge pull request #410 from Cecilapp/dependabot/composer/symfony/process-4.3.2 [`2dff547`](https://github.com/Cecilapp/Cecil/commit/2dff547faf1bb9b2e41c1bd97f25ea4811f59df6)

#### [4.17.3](https://github.com/Cecilapp/Cecil/compare/4.17.2...4.17.3)

> 20 June 2019

- Fix deploy [`#403`](https://github.com/Cecilapp/Cecil/pull/403)
- Deploy to cecil.app [`#402`](https://github.com/Cecilapp/Cecil/pull/402)
- Update composer.lock [`f1469e2`](https://github.com/Cecilapp/Cecil/commit/f1469e20e229a359e637485f85b0db67e9dce7ed)
- Update issue templates [`bb4a566`](https://github.com/Cecilapp/Cecil/commit/bb4a56670a66fafe7a7c428e0b1ceb7dc49d2f54)
- Create config.yml [`78374bf`](https://github.com/Cecilapp/Cecil/commit/78374bf68fbbc8c3ec838fc743c281e546245e7f)
- Bump leafo/scssphp from 0.7.7 to 0.8.2 [`7c6557f`](https://github.com/Cecilapp/Cecil/commit/7c6557f1f514d08c52c08910fe1f196c77bcda10)
- Create stale.yml [`5a9a537`](https://github.com/Cecilapp/Cecil/commit/5a9a537bfb8320f738b53da47d5c0365a6968844)
- Bump twig/twig from 2.11.0 to 2.11.2 [`228a168`](https://github.com/Cecilapp/Cecil/commit/228a1682a7e5bab883801463f5642d2cf5f38dbb)
- Bump symfony/yaml from 4.2.8 to 4.3.1 [`a34c104`](https://github.com/Cecilapp/Cecil/commit/a34c10488272b0884851ebc31e662791768d6012)
- Bump twig/twig from 2.10.0 to 2.11.0 [`75edea0`](https://github.com/Cecilapp/Cecil/commit/75edea0ffd351cb24161f458336caa1845d1cd33)
- Bump symfony/filesystem from 4.2.8 to 4.3.0 [`f662a1f`](https://github.com/Cecilapp/Cecil/commit/f662a1fb3f5cd9c5bb82620ac9057edad980375c)
- Bump symfony/finder from 4.2.8 to 4.3.0 [`a231741`](https://github.com/Cecilapp/Cecil/commit/a231741b2bd23c72a65c85c5f599fd6bad47818e)
- Bump symfony/process from 4.2.8 to 4.3.0 [`5ba56a1`](https://github.com/Cecilapp/Cecil/commit/5ba56a11b85f240e1899a65373baf79f1dc7b9f3)
- Bump symfony/process from 4.3.0 to 4.3.1 [`6d4739a`](https://github.com/Cecilapp/Cecil/commit/6d4739a7d5c9e0cff977b80484951b4cdc09ac83)
- Bump symfony/filesystem from 4.3.0 to 4.3.1 [`83266d5`](https://github.com/Cecilapp/Cecil/commit/83266d554dead533b596823f8796af17e0b045a7)
- Bump phpunit/phpunit from 7.5.11 to 7.5.12 [`9146a9b`](https://github.com/Cecilapp/Cecil/commit/9146a9b3edfc8ba18ae75dca8c9835e64831b140)
- Bump symfony/finder from 4.3.0 to 4.3.1 [`a6fb11a`](https://github.com/Cecilapp/Cecil/commit/a6fb11a6e7382e0e07add10328adfa25c7703ebe)
- Create release-drafter.yml [`17f8cc6`](https://github.com/Cecilapp/Cecil/commit/17f8cc6d6bc2813e61983a02a06b87626edf49cb)
- Update FUNDING.yml [`fd541d4`](https://github.com/Cecilapp/Cecil/commit/fd541d42e2cc5839b58451f291ceb19d66dfb546)
- Create FUNDING.yml [`abb7655`](https://github.com/Cecilapp/Cecil/commit/abb76552523299760f29bffd96fcc30058418990)
- Revert "Update .travis.yml" [`ea2adcc`](https://github.com/Cecilapp/Cecil/commit/ea2adcc3ccfd9a8b732521c294bc914fe3fe1b12)
- Update .travis.yml [`76915f0`](https://github.com/Cecilapp/Cecil/commit/76915f0bc22444774c84b7a6fc00730e5053f94d)
- Update FUNDING.yml [`d8d3e62`](https://github.com/Cecilapp/Cecil/commit/d8d3e621ecdaf2fac830b3b4ba14bbb07d072eaa)
- Merge pull request #399 from Cecilapp/dependabot/composer/twig/twig-2.11.2 [`09f3c16`](https://github.com/Cecilapp/Cecil/commit/09f3c1644e4e740dcffb4c7789eb93587dde5453)
- Merge pull request #396 from Cecilapp/dependabot/composer/symfony/finder-4.3.1 [`cae003c`](https://github.com/Cecilapp/Cecil/commit/cae003c194468bc5b457244bd5f65b777f50bdf1)
- Merge pull request #398 from Cecilapp/dependabot/composer/symfony/process-4.3.1 [`d751b0a`](https://github.com/Cecilapp/Cecil/commit/d751b0a955ad366746f07075c3da0ee9bec75197)
- Merge pull request #397 from Cecilapp/dependabot/composer/symfony/filesystem-4.3.1 [`9e22418`](https://github.com/Cecilapp/Cecil/commit/9e22418da4a7240a118eb053c56bb2b5540ad1cb)
- Merge pull request #400 from Cecilapp/dependabot/composer/symfony/yaml-4.3.1 [`b083aee`](https://github.com/Cecilapp/Cecil/commit/b083aeeaa52874f2df73ca05784a616624560190)
- Merge pull request #392 from Cecilapp/dependabot/composer/twig/twig-2.11.0 [`1fd6b2b`](https://github.com/Cecilapp/Cecil/commit/1fd6b2bf4362ac6242f261ff569800f279de6535)
- Merge pull request #393 from Cecilapp/dependabot/composer/symfony/filesystem-4.3.0 [`ec24dce`](https://github.com/Cecilapp/Cecil/commit/ec24dce2e43bf2eef9742c898ff7f2c32d9a5d3f)
- Merge pull request #391 from Cecilapp/dependabot/composer/symfony/finder-4.3.0 [`f61981b`](https://github.com/Cecilapp/Cecil/commit/f61981b5abe3a124147e3d7e0ef7d8fdb0f7ccc7)
- Merge pull request #395 from Cecilapp/dependabot/composer/symfony/process-4.3.0 [`8589aaf`](https://github.com/Cecilapp/Cecil/commit/8589aaf0335de72467e263002c14d3bd8e3c2ebc)
- Merge pull request #394 from Cecilapp/dependabot/composer/phpunit/phpunit-7.5.12 [`b4d40ec`](https://github.com/Cecilapp/Cecil/commit/b4d40ec32928acad77153675b69eb31e669c6839)
- Merge pull request #390 from Cecilapp/dependabot/composer/leafo/scssphp-0.8.2 [`f3e021c`](https://github.com/Cecilapp/Cecil/commit/f3e021cb0f5737b67822dff6886fb87b076829cb)

#### [4.17.2](https://github.com/Cecilapp/Cecil/compare/4.17.1...4.17.2)

> 20 May 2019

- Fix excerpt break [`#388`](https://github.com/Cecilapp/Cecil/pull/388)
- Bump twig/twig from 2.8.1 to 2.10.0 [`92c593c`](https://github.com/Cecilapp/Cecil/commit/92c593cf1cc388dacba866bda04e8fbd950311e7)
- Bump phpunit/phpunit from 7.5.10 to 7.5.11 [`a442f8b`](https://github.com/Cecilapp/Cecil/commit/a442f8bd41c9e0be9719ee1275a27b2b57340439)
- Merge pull request #387 from Cecilapp/dependabot/composer/twig/twig-2.10.0 [`502cd6d`](https://github.com/Cecilapp/Cecil/commit/502cd6df9f02ffac56ece541641e84916ae65d08)
- Merge pull request #386 from Cecilapp/dependabot/composer/phpunit/phpunit-7.5.11 [`e693977`](https://github.com/Cecilapp/Cecil/commit/e6939779fa37eab4f1524ceb331a2c2de816fa4c)

#### [4.17.1](https://github.com/Cecilapp/Cecil/compare/4.17.0...4.17.1)

> 19 May 2019

- Fix break [`#385`](https://github.com/Cecilapp/Cecil/pull/385)
- Apply fixes from StyleCI [`#384`](https://github.com/Cecilapp/Cecil/pull/384)
- Clean code [`1f9215d`](https://github.com/Cecilapp/Cecil/commit/1f9215dd314751e77c8bdcdc8040179b14d6d543)
- Update composer.lock [`2905708`](https://github.com/Cecilapp/Cecil/commit/290570879145f1ae100b92067679e932837320a2)
- Update Config.php [`cba716c`](https://github.com/Cecilapp/Cecil/commit/cba716caa97e4c4cbe3ced66ede4f67c9a12575d)
- Update config.yml [`cbc3965`](https://github.com/Cecilapp/Cecil/commit/cbc39656078467319b613e5e47be4d18019b91cd)
- Update intl fixture [`ba1e653`](https://github.com/Cecilapp/Cecil/commit/ba1e6530e267e92f69ccefbedda7e1745fb7c83a)

#### [4.17.0](https://github.com/Cecilapp/Cecil/compare/4.16.6...4.17.0)

> 15 May 2019

- Feature config variables [`#383`](https://github.com/Cecilapp/Cecil/pull/383)
- Bump phpunit/phpunit from 7.5.9 to 7.5.10 [`e7f2a44`](https://github.com/Cecilapp/Cecil/commit/e7f2a445df8b17e50e61dc1ded26647d91ec99a1)
- Update config.yml [`ee06897`](https://github.com/Cecilapp/Cecil/commit/ee068979d3c130dacf623f172c2d32569ea64ed9)
- Update intl/locale/language fixtures [`55c0dda`](https://github.com/Cecilapp/Cecil/commit/55c0dda7d5e4ee083115222e2684858b6abc4fb3)
- Update config.yml [`71ab934`](https://github.com/Cecilapp/Cecil/commit/71ab9343b4f685274cef7401de0482fd31ec553f)
- Update config.yml [`3edad9e`](https://github.com/Cecilapp/Cecil/commit/3edad9e93de09d9b0656379d05774079a528f00b)
- Update config.yml [`eea7450`](https://github.com/Cecilapp/Cecil/commit/eea74509d15e09c1163cdafd42439d674169b3e4)
- Update config.yml [`e82ffd5`](https://github.com/Cecilapp/Cecil/commit/e82ffd570cd5f884641d9f531f39e346d3e4acbd)
- Update date-format.md [`1f6d0de`](https://github.com/Cecilapp/Cecil/commit/1f6d0de3d52cf08385d7d7b526f18e8844ace3ba)
- Merge pull request #378 from Cecilapp/dependabot/composer/phpunit/phpunit-7.5.10 [`8d5ea57`](https://github.com/Cecilapp/Cecil/commit/8d5ea57eaed0c2e262e4a21f8dbb4bf18d25081f)

#### [4.16.6](https://github.com/Cecilapp/Cecil/compare/4.16.5...4.16.6)

> 14 May 2019

- Fix language [`#380`](https://github.com/Cecilapp/Cecil/pull/380)

#### [4.16.5](https://github.com/Cecilapp/Cecil/compare/4.16.4...4.16.5)

> 13 May 2019

- Fix Serve baseurl [`#379`](https://github.com/Cecilapp/Cecil/pull/379)

#### [4.16.4](https://github.com/Cecilapp/Cecil/compare/4.16.3...4.16.4)

> 13 May 2019

- Fix internationalization [`#376`](https://github.com/Cecilapp/Cecil/pull/376)

#### [4.16.3](https://github.com/Cecilapp/Cecil/compare/4.16.2...4.16.3)

> 13 May 2019

- Update composer.lock [`721db23`](https://github.com/Cecilapp/Cecil/commit/721db23f83fc670360a928b1e1f635fd4b4f3bb5)
- Fix excerpt|break [`60a4265`](https://github.com/Cecilapp/Cecil/commit/60a42655aa06ee747cea501f81de31b8e1755be2)
- Update VERSION [`3460b52`](https://github.com/Cecilapp/Cecil/commit/3460b5274223b99b0b1b55cbdeef480322a34dd6)

#### [4.16.2](https://github.com/Cecilapp/Cecil/compare/4.16.1...4.16.2)

> 9 May 2019

- Set php version [`#374`](https://github.com/Cecilapp/Cecil/pull/374)

#### [4.16.1](https://github.com/Cecilapp/Cecil/compare/4.16.0...4.16.1)

> 8 May 2019

- Fix Intl dependencies [`#373`](https://github.com/Cecilapp/Cecil/pull/373)

#### [4.16.0](https://github.com/Cecilapp/Cecil/compare/4.15.2...4.16.0)

> 8 May 2019

- Internationalisation (Intl+i18n) [`#372`](https://github.com/Cecilapp/Cecil/pull/372)
- Force roave/better-reflection version [`41ba90f`](https://github.com/Cecilapp/Cecil/commit/41ba90ffa8fbec3870564c3745c9f3d90d825e75)
- Bump myclabs/php-enum from 1.6.6 to 1.7.1 [`d73ecfd`](https://github.com/Cecilapp/Cecil/commit/d73ecfdb53cb1bd4c1c355956cf9cb146f346506)
- Update 6.Publish.md [`082bc18`](https://github.com/Cecilapp/Cecil/commit/082bc18ef1f544a7065185dfe2bf7c314e1775a8)
- Bump symfony/process from 4.2.7 to 4.2.8 [`c2ac855`](https://github.com/Cecilapp/Cecil/commit/c2ac855a530b4493b37db5e1f57ddc8485d9bbfe)
- Bump symfony/filesystem from 4.2.7 to 4.2.8 [`697bad3`](https://github.com/Cecilapp/Cecil/commit/697bad3f7dcda7b56a92706463fec4271e3c3352)
- Bump symfony/finder from 4.2.7 to 4.2.8 [`5575d6c`](https://github.com/Cecilapp/Cecil/commit/5575d6c1b3dec4e388bce2e402d92d1976b8e97f)
- Bump symfony/yaml from 4.2.7 to 4.2.8 [`ee6e081`](https://github.com/Cecilapp/Cecil/commit/ee6e081b13dceedd74578c1b2547ada2b7ea3a5b)
- Merge pull request #370 from Cecilapp/dependabot/composer/myclabs/php-enum-1.7.1 [`ed9c61b`](https://github.com/Cecilapp/Cecil/commit/ed9c61b632d6e72bba6f1edbd816c3a4702ab30e)
- Merge pull request #368 from Cecilapp/dependabot/composer/symfony/filesystem-4.2.8 [`b014777`](https://github.com/Cecilapp/Cecil/commit/b01477741c7b09332c70fbca6c0817d624fa586c)
- Merge pull request #369 from Cecilapp/dependabot/composer/symfony/finder-4.2.8 [`edb8528`](https://github.com/Cecilapp/Cecil/commit/edb8528d20061db46734ec8f43a798ab16316e12)
- Merge pull request #367 from Cecilapp/dependabot/composer/symfony/yaml-4.2.8 [`b3aff6f`](https://github.com/Cecilapp/Cecil/commit/b3aff6f8fb1c499e69463367a17889f311d253a1)
- Merge pull request #366 from Cecilapp/dependabot/composer/symfony/process-4.2.8 [`ee835f3`](https://github.com/Cecilapp/Cecil/commit/ee835f3ca4780a345fffa35d1a240da33e76cfbc)

#### [4.15.2](https://github.com/Cecilapp/Cecil/compare/4.15.1...4.15.2)

> 30 April 2019

- Fix #362 [`#365`](https://github.com/Cecilapp/Cecil/pull/365)
- Fix #362 (#365) [`#362`](https://github.com/Cecilapp/Cecil/issues/362)

#### [4.15.1](https://github.com/Cecilapp/Cecil/compare/4.15.0...4.15.1)

> 30 April 2019

- Fix #363 [`#364`](https://github.com/Cecilapp/Cecil/pull/364)
- Fix #363 (#364) [`#363`](https://github.com/Cecilapp/Cecil/issues/363)

#### [4.15.0](https://github.com/Cecilapp/Cecil/compare/4.14.2...4.15.0)

> 30 April 2019

- Update dependencies [`#361`](https://github.com/Cecilapp/Cecil/pull/361)

#### [4.14.2](https://github.com/Cecilapp/Cecil/compare/4.14.1...4.14.2)

> 29 April 2019

- Fix hashfile function (SRI) [`#360`](https://github.com/Cecilapp/Cecil/pull/360)

#### [4.14.1](https://github.com/Cecilapp/Cecil/compare/4.14.0...4.14.1)

> 24 April 2019

- Fix meta generator [`#357`](https://github.com/Cecilapp/Cecil/pull/357)

#### [4.14.0](https://github.com/Cecilapp/Cecil/compare/4.13.0...4.14.0)

> 24 April 2019

- Add "break" as excerpt [`#356`](https://github.com/Cecilapp/Cecil/pull/356)
- Update 6.Publish.md [`313e821`](https://github.com/Cecilapp/Cecil/commit/313e821d9cb6ec9c476443b0ec4dbf1c2c589dcd)
- Update 2.Content.md [`f88526f`](https://github.com/Cecilapp/Cecil/commit/f88526f1fcd296a59c8bf2629452497bdeeb2487)
- Prefix documentation [`571d66f`](https://github.com/Cecilapp/Cecil/commit/571d66ff15939493b7eb671df4cff992ad26ea12)
- Update 2.Content.md [`3b3b317`](https://github.com/Cecilapp/Cecil/commit/3b3b317ac32a5833fb148796e8bcc638bf45873f)
- Update 2.Content.md [`859d87f`](https://github.com/Cecilapp/Cecil/commit/859d87fe0f4148173563af514976eafcc7e61f69)
- Update 2.Content.md [`cfe6523`](https://github.com/Cecilapp/Cecil/commit/cfe652309649745540be26275c9923525697c676)
- Update 2.Content.md [`d9ca738`](https://github.com/Cecilapp/Cecil/commit/d9ca7380269e309b2553f2ea5a09beb9e2d8a0b4)
- Update 6.Publish.md [`76a170c`](https://github.com/Cecilapp/Cecil/commit/76a170c418b474a94421b8118899c8b973a49772)
- Update 6.Publish.md [`6523a7a`](https://github.com/Cecilapp/Cecil/commit/6523a7aa350a23201cbadc45d1028e2332e8cb3c)
- Update 6.Publish.md [`8f9ed43`](https://github.com/Cecilapp/Cecil/commit/8f9ed43ff9ba43949c6b3695652b2b4336c7e5ae)
- Update 2.Content.md [`1f20be1`](https://github.com/Cecilapp/Cecil/commit/1f20be1b7d593c96e17945385d55d86c9c80db0c)

#### [4.13.0](https://github.com/Cecilapp/Cecil/compare/4.12.3...4.13.0)

> 23 April 2019

- Term taxonomy name support [`#354`](https://github.com/Cecilapp/Cecil/pull/354)

#### [4.12.3](https://github.com/Cecilapp/Cecil/compare/4.12.2...4.12.3)

> 21 April 2019

- Fix prefix [`#348`](https://github.com/Cecilapp/Cecil/pull/348)
- Update 4.Configuration.md [`d81a59a`](https://github.com/Cecilapp/Cecil/commit/d81a59aa3ade39cbb114e1dbef7f175f80a04029)
- Update 2.Content.md [`0552cee`](https://github.com/Cecilapp/Cecil/commit/0552ceec77e7486d6bb4828f2bf8066cb681f6a8)
- Update 5.Commands.md [`a92a8a9`](https://github.com/Cecilapp/Cecil/commit/a92a8a964abe0796eb53d4e81d41c9e0157f6dac)

#### [4.12.2](https://github.com/Cecilapp/Cecil/compare/4.12.1...4.12.2)

> 17 April 2019

- Update deps [`#347`](https://github.com/Cecilapp/Cecil/pull/347)
- Update docs [`#341`](https://github.com/Cecilapp/Cecil/pull/341)
- Update 2.Content.md [`071f251`](https://github.com/Cecilapp/Cecil/commit/071f25151d66c74de2e499a59b1a5044921876f1)
- Update 6.Publish.md [`7499b59`](https://github.com/Cecilapp/Cecil/commit/7499b59a917c6f07062feb1ac8bba895721ef31f)
- Update 2.Content.md [`08b8b48`](https://github.com/Cecilapp/Cecil/commit/08b8b48c749ad346178929fcad3e695251f9fbdc)
- Update 6.Publish.md [`17b146a`](https://github.com/Cecilapp/Cecil/commit/17b146ad003e855f31645c6f67993a8cab0b3b76)
- Update 1.Quick Start.md [`b0ea075`](https://github.com/Cecilapp/Cecil/commit/b0ea0755f4469917b786c1cccd714ccc1c9f5b45)

#### [4.12.1](https://github.com/Cecilapp/Cecil/compare/4.12.0...4.12.1)

> 12 April 2019

- Fix menus and messages [`#340`](https://github.com/Cecilapp/Cecil/pull/340)

#### [4.12.0](https://github.com/Cecilapp/Cecil/compare/4.11.4...4.12.0)

> 12 April 2019

- Enhance menus entries creation [`#337`](https://github.com/Cecilapp/Cecil/pull/337)
- Update docs [`be5722b`](https://github.com/Cecilapp/Cecil/commit/be5722b2dc9595153090787fac9dff82623dcd6a)

#### [4.11.4](https://github.com/Cecilapp/Cecil/compare/4.11.3...4.11.4)

> 11 April 2019

- Fix menu URL [`#334`](https://github.com/Cecilapp/Cecil/pull/334)
- Update composer.lock [`72a1bfb`](https://github.com/Cecilapp/Cecil/commit/72a1bfbc894563d1fa84449ce0e69a11a56254e7)

#### [4.11.3](https://github.com/Cecilapp/Cecil/compare/4.11.2...4.11.3)

> 8 April 2019

- Fix watcher [`#331`](https://github.com/Cecilapp/Cecil/pull/331)

#### [4.11.2](https://github.com/Cecilapp/Cecil/compare/4.11.1...4.11.2)

> 8 April 2019

- Fix watcher [`#330`](https://github.com/Cecilapp/Cecil/pull/330)

#### [4.11.1](https://github.com/Cecilapp/Cecil/compare/4.11.0...4.11.1)

> 7 April 2019

- Fix page parser [`#329`](https://github.com/Cecilapp/Cecil/pull/329)

#### [4.11.0](https://github.com/Cecilapp/Cecil/compare/4.10.2...4.11.0)

> 6 April 2019

- Specify Server host and port [`#328`](https://github.com/Cecilapp/Cecil/pull/328)

#### [4.10.2](https://github.com/Cecilapp/Cecil/compare/4.10.1...4.10.2)

> 5 April 2019

- Update docs [`65c0817`](https://github.com/Cecilapp/Cecil/commit/65c0817af5dc7feac267868507b8f2e439272f2d)
- Update docs [`286a13e`](https://github.com/Cecilapp/Cecil/commit/286a13e547c4f6079e294e32d71df54de5d45f6c)
- Update 3.Templates.md [`ba739c0`](https://github.com/Cecilapp/Cecil/commit/ba739c0e6c69a037d367f4d7db15cf30bfc82f95)
- Create list.html.twig [`096367d`](https://github.com/Cecilapp/Cecil/commit/096367d7125c0975e5ddc8551697de1eb82bbc20)
- Create page.html.twig [`8daec43`](https://github.com/Cecilapp/Cecil/commit/8daec43838bf106f624884c98739e3584c226783)
- Create pagination.html.twig [`8ea4c5d`](https://github.com/Cecilapp/Cecil/commit/8ea4c5de43a81ced63d9540604265af8387ce8db)
- Delete term.html.twig [`f33458f`](https://github.com/Cecilapp/Cecil/commit/f33458f34e7df54d6f2110378e104cd2ae6d7d1e)
- Update skeleton [`c3b5e9c`](https://github.com/Cecilapp/Cecil/commit/c3b5e9ca14886e00e3bbfef72ec1acbd5c0fb693)
- Update list.html.twig [`8686673`](https://github.com/Cecilapp/Cecil/commit/868667302cc546c95764d0db28b84bddd7cda223)

#### [4.10.1](https://github.com/Cecilapp/Cecil/compare/4.10.0...4.10.1)

> 3 April 2019

- Update skeleton [`d0d518e`](https://github.com/Cecilapp/Cecil/commit/d0d518e872e7cc4c5a727bb97991fb3fc5affc2b)
- Update deps [`633c512`](https://github.com/Cecilapp/Cecil/commit/633c5129671c2cdd93f84ed5698ee53f3b3aba18)
- Use 'pagination' in front matter [`7517b67`](https://github.com/Cecilapp/Cecil/commit/7517b672f2e3851ed6d924652b5488b5facabb7c)
- Update docs [`e76cf0c`](https://github.com/Cecilapp/Cecil/commit/e76cf0c813f798573c5368df749cfaf600fb85b9)
- Update VERSION [`1c4e2e0`](https://github.com/Cecilapp/Cecil/commit/1c4e2e046cf9ca57cce0b4f09f48d56845d60396)
- Clean code [`9e99d52`](https://github.com/Cecilapp/Cecil/commit/9e99d520e23242f9258d838e114a37c0d7aa15f4)

#### [4.10.0](https://github.com/Cecilapp/Cecil/compare/4.9.0...4.10.0)

> 2 April 2019

- Enhance collections, taxonomy, pagination and more! \o/ [`#320`](https://github.com/Cecilapp/Cecil/pull/320)

#### [4.9.0](https://github.com/Cecilapp/Cecil/compare/4.8.1...4.9.0)

> 21 March 2019

- New Serve cmd option: --no-watcher [`#308`](https://github.com/Cecilapp/Cecil/pull/308)
- Update deploy-dist.sh [`306966c`](https://github.com/Cecilapp/Cecil/commit/306966c579d8d608ca1df7c923f6aa70c8ca7a79)

#### [4.8.1](https://github.com/Cecilapp/Cecil/compare/4.8.0...4.8.1)

> 20 March 2019

- Fix feed date [`#307`](https://github.com/Cecilapp/Cecil/pull/307)

#### [4.8.0](https://github.com/Cecilapp/Cecil/compare/4.7.2...4.8.0)

> 20 March 2019

- Collection interface and generators optimization [`#306`](https://github.com/Cecilapp/Cecil/pull/306)

#### [4.7.2](https://github.com/Cecilapp/Cecil/compare/4.7.1...4.7.2)

> 20 March 2019

- Fix feeds [`#304`](https://github.com/Cecilapp/Cecil/pull/304)

#### [4.7.1](https://github.com/Cecilapp/Cecil/compare/4.7.0...4.7.1)

> 19 March 2019

- Atom prior + JSON output disabled [`#303`](https://github.com/Cecilapp/Cecil/pull/303)

#### [4.7.0](https://github.com/Cecilapp/Cecil/compare/4.6.6...4.7.0)

> 19 March 2019

- Add Atom format/support [`#302`](https://github.com/Cecilapp/Cecil/pull/302)

#### [4.6.6](https://github.com/Cecilapp/Cecil/compare/4.6.5...4.6.6)

> 19 March 2019

- Enhance JSON templates [`#301`](https://github.com/Cecilapp/Cecil/pull/301)

#### [4.6.5](https://github.com/Cecilapp/Cecil/compare/4.6.4...4.6.5)

> 19 March 2019

- Fix alternates template title [`#299`](https://github.com/Cecilapp/Cecil/pull/299)
- Update deps [`816b751`](https://github.com/Cecilapp/Cecil/commit/816b7512764cca0219ef922026bdf42e51a06dba)
- Update VERSION [`3890415`](https://github.com/Cecilapp/Cecil/commit/3890415c166715f99b32c5b012c559732278207c)

#### [4.6.4](https://github.com/Cecilapp/Cecil/compare/4.6.3...4.6.4)

> 18 March 2019

- 4.6.4 [`#296`](https://github.com/Cecilapp/Cecil/pull/296)

#### [4.6.3](https://github.com/Cecilapp/Cecil/compare/4.6.2...4.6.3)

> 15 March 2019

- Clean ressource templates [`#294`](https://github.com/Cecilapp/Cecil/pull/294)
- Update readme image [`912c6ea`](https://github.com/Cecilapp/Cecil/commit/912c6ea6876dd490f69261b1a9b60f397d240482)

#### [4.6.2](https://github.com/Cecilapp/Cecil/compare/4.6.1...4.6.2)

> 14 March 2019

- Enhance rending error message [`#293`](https://github.com/Cecilapp/Cecil/pull/293)
- Update 2.Content.md [`76a2b17`](https://github.com/Cecilapp/Cecil/commit/76a2b170405cc95964953e9d19b6a5b849ace323)

#### [4.6.1](https://github.com/Cecilapp/Cecil/compare/4.6.0...4.6.1)

> 12 March 2019

- Fix setVariables() error message [`#290`](https://github.com/Cecilapp/Cecil/pull/290)

#### [4.6.0](https://github.com/Cecilapp/Cecil/compare/4.5.4...4.6.0)

> 12 March 2019

- Open new page in configured editor [`#289`](https://github.com/Cecilapp/Cecil/pull/289)

#### [4.5.4](https://github.com/Cecilapp/Cecil/compare/4.5.3...4.5.4)

> 8 March 2019

- Add formats: js, webmanifest [`#286`](https://github.com/Cecilapp/Cecil/pull/286)

#### [4.5.3](https://github.com/Cecilapp/Cecil/compare/4.5.2...4.5.3)

> 8 March 2019

- url option addhash false by default [`#285`](https://github.com/Cecilapp/Cecil/pull/285)
- Clean skeleton [`28c37c5`](https://github.com/Cecilapp/Cecil/commit/28c37c5904547707c8dc8a9c0564f7bbfb215c4e)
- Clean default layouts [`bb0946d`](https://github.com/Cecilapp/Cecil/commit/bb0946dd089e594ad9fec4c7ef106839a6f09c99)
- Delete googleanalytics.js.twig [`7e1cabc`](https://github.com/Cecilapp/Cecil/commit/7e1cabc82a161f0794b732f48e16ac4783a3f454)
- Update deploy-dist.sh [`2dbf1f4`](https://github.com/Cecilapp/Cecil/commit/2dbf1f4dd99c6322efdf59fc6548c1dfb9858173)

#### [4.5.2](https://github.com/Cecilapp/Cecil/compare/4.5.1...4.5.2)

> 8 March 2019

- Clean layouts [`#284`](https://github.com/Cecilapp/Cecil/pull/284)
- Update 3.Templates.md [`6c2e27f`](https://github.com/Cecilapp/Cecil/commit/6c2e27fc60d018b6372347507500434153dff088)
- Update 3.Templates.md [`04b0ef4`](https://github.com/Cecilapp/Cecil/commit/04b0ef4428effd819f1b801cffd0ca29fb5d3375)
- Update 4.Configuration.md [`5a56840`](https://github.com/Cecilapp/Cecil/commit/5a5684028d71f8fd504e20a39b77e7b068fbc1aa)
- Update deploy-dist.sh [`b00a08e`](https://github.com/Cecilapp/Cecil/commit/b00a08e6a2b6efcfce12a8a14c39778285929ddb)
- Update deploy-dist.sh [`440a89d`](https://github.com/Cecilapp/Cecil/commit/440a89dbb37f667790fc1a47253d18824bb98cca)

#### [4.5.1](https://github.com/Cecilapp/Cecil/compare/4.5.0...4.5.1)

> 5 March 2019

- Fix url() backward compatibility [`#282`](https://github.com/Cecilapp/Cecil/pull/282)

#### [4.5.0](https://github.com/Cecilapp/Cecil/compare/4.4.0...4.5.0)

> 5 March 2019

- Output formats [`#244`](https://github.com/Cecilapp/Cecil/pull/244)
- Update README.md [`277dd93`](https://github.com/Cecilapp/Cecil/commit/277dd93cd8e07e794209d361293601a952e8428c)
- Update Build.php [`0d1f447`](https://github.com/Cecilapp/Cecil/commit/0d1f447963b086db1f26475692ac8a09cb5391ae)

#### [4.4.0](https://github.com/Cecilapp/Cecil/compare/4.3.5...4.4.0)

> 17 January 2019

- Add option to disable "page from config" generation [`#234`](https://github.com/Cecilapp/Cecil/pull/234)

#### [4.3.5](https://github.com/Cecilapp/Cecil/compare/4.3.4...4.3.5)

> 16 January 2019

- Enhance code! [`#236`](https://github.com/Cecilapp/Cecil/pull/236)

#### [4.3.4](https://github.com/Cecilapp/Cecil/compare/4.3.3...4.3.4)

> 16 January 2019

- Apply fixes from StyleCI [`#237`](https://github.com/Cecilapp/Cecil/pull/237)
- Update router.php [`#232`](https://github.com/Cecilapp/Cecil/pull/232)
- Update VERSION [`baf9030`](https://github.com/Cecilapp/Cecil/commit/baf9030e074fbb9013d88ffa7210b6baf5ef619f)
- Fix build command exception [`5e8aa99`](https://github.com/Cecilapp/Cecil/commit/5e8aa99b57fffd722fba61be6c8d69e764a70df1)

#### [4.3.3](https://github.com/Cecilapp/Cecil/compare/4.3.2...4.3.3)

> 13 January 2019

- [WIP] Enhance collection(s) [`#230`](https://github.com/Cecilapp/Cecil/pull/230)

#### [4.3.2](https://github.com/Cecilapp/Cecil/compare/4.3.1...4.3.2)

> 11 January 2019

- Pretty code [`#228`](https://github.com/Cecilapp/Cecil/pull/228)

#### [4.3.1](https://github.com/Cecilapp/Cecil/compare/4.3.0...4.3.1)

> 11 January 2019

- [WIP] Fix page id with a useless final '/' [`#225`](https://github.com/Cecilapp/Cecil/pull/225)

#### [4.3.0](https://github.com/Cecilapp/Cecil/compare/4.2.1...4.3.0)

> 10 January 2019

- Enhance taxonomy collection [`#224`](https://github.com/Cecilapp/Cecil/pull/224)

#### [4.2.1](https://github.com/Cecilapp/Cecil/compare/4.2.0...4.2.1)

> 3 January 2019

- Fix 'newsite' command. [`#218`](https://github.com/Cecilapp/Cecil/pull/218)
- Update README.md [`c311537`](https://github.com/Cecilapp/Cecil/commit/c31153777c6b682393aab82e68bd22e4ba9ad75a)
- Update and rename 2.Content Organization.md to 2.Content.md [`aecd851`](https://github.com/Cecilapp/Cecil/commit/aecd8518aef6e2692acc168b79ea66f66f8ca8be)
- Update 3.Templates.md [`2f273c9`](https://github.com/Cecilapp/Cecil/commit/2f273c97a7a266e0aece3ae8e2ca77df53392eb4)

#### [4.2.0](https://github.com/Cecilapp/Cecil/compare/4.1.6...4.2.0)

> 21 December 2018

- Update commands [`#217`](https://github.com/Cecilapp/Cecil/pull/217)

#### [4.1.6](https://github.com/Cecilapp/Cecil/compare/4.1.5...4.1.6)

> 18 December 2018

- Add getenv() function [`#216`](https://github.com/Cecilapp/Cecil/pull/216)

#### [4.1.5](https://github.com/Cecilapp/Cecil/compare/4.1.4...4.1.5)

> 17 December 2018

- Fix RSS target section [`#214`](https://github.com/Cecilapp/Cecil/pull/214)

#### [4.1.4](https://github.com/Cecilapp/Cecil/compare/4.1.3...4.1.4)

> 17 December 2018

- Fix config + documentation [`#212`](https://github.com/Cecilapp/Cecil/pull/212)

#### [4.1.3](https://github.com/Cecilapp/Cecil/compare/4.1.2...4.1.3)

> 10 December 2018

- Fix filterBy [`#199`](https://github.com/Cecilapp/Cecil/pull/199)

#### [4.1.2](https://github.com/Cecilapp/Cecil/compare/4.1.1...4.1.2)

> 6 December 2018

- Fix skeleton SCSS. [`ffccf45`](https://github.com/Cecilapp/Cecil/commit/ffccf45552d6f34d9f85e3a00866079976095cab)

#### [4.1.1](https://github.com/Cecilapp/Cecil/compare/4.1.0...4.1.1)

> 5 December 2018

- Fix `cecil.version` variable. [`#196`](https://github.com/Cecilapp/Cecil/pull/196)
- Update docs. [`2af8550`](https://github.com/Cecilapp/Cecil/commit/2af85506bc5bbe1fe31ef7549572137c7f4ce765)
- Update docs. [`9d96943`](https://github.com/Cecilapp/Cecil/commit/9d969436082143160bf3b495f068765c9fc725b3)
- Update README.md [`7c61324`](https://github.com/Cecilapp/Cecil/commit/7c613242e3922b8c2abfe330f1029e6c07b1f2c4)
- Add Alias test fixture. [`e559ea4`](https://github.com/Cecilapp/Cecil/commit/e559ea48fad654019b7765886a75a6545812e10b)
- Update 2.Content Organization.md [`defe07f`](https://github.com/Cecilapp/Cecil/commit/defe07fa80fa365793966a9f80c71ae95b705124)
- Update .travis.yml [`0c2ce5d`](https://github.com/Cecilapp/Cecil/commit/0c2ce5d5dcdb2d019eb86243e7228140dd3ada88)
- Update .travis.yml [`61c30e8`](https://github.com/Cecilapp/Cecil/commit/61c30e8ca9d54807f0e4c4e55b77fd33fc33104c)

#### [4.1.0](https://github.com/Cecilapp/Cecil/compare/4.0.0...4.1.0)

> 4 December 2018

- 4.1.0 [`#192`](https://github.com/Cecilapp/Cecil/pull/192)
- Add console demo (gif). [`81f81ae`](https://github.com/Cecilapp/Cecil/commit/81f81ae454453e844f954e51d7faf8a51c772166)

### [4.0.0](https://github.com/Cecilapp/Cecil/compare/3.15.0...4.0.0)

> 2 December 2018

- Include the library in the app [`#189`](https://github.com/Cecilapp/Cecil/pull/189)
- Update skeleton. [`#188`](https://github.com/Cecilapp/Cecil/pull/188)
- PHPoole -&gt; Cecil [`#187`](https://github.com/Cecilapp/Cecil/pull/187)
- [WIP] PHPoole to Cecil [`#186`](https://github.com/Cecilapp/Cecil/pull/186)
- Update .travis.yml [`68da9cb`](https://github.com/Cecilapp/Cecil/commit/68da9cbee810be2174aa075bdaefd13fb5f995df)
- Update deploy-dist.sh [`b3109a9`](https://github.com/Cecilapp/Cecil/commit/b3109a95dcdaf577834b4e307968201fa6eff00e)
- Update deploy-dist.sh [`b3e1f5d`](https://github.com/Cecilapp/Cecil/commit/b3e1f5daa5ff08d9b255ababed870d89fece2de3)
- Update deploy-dist.sh [`a5f107b`](https://github.com/Cecilapp/Cecil/commit/a5f107b95e31d292ecc5da8c901fe66b29c516e3)
- Update .travis.yml [`82f7a90`](https://github.com/Cecilapp/Cecil/commit/82f7a90de2f0c7856e06a8c223e1183b8a0c8406)
- Update deploy-dist.sh [`b0b5494`](https://github.com/Cecilapp/Cecil/commit/b0b54941c56cc6f018e951fc458d4bac3e71b191)
- Update deploy-dist.sh [`dc58986`](https://github.com/Cecilapp/Cecil/commit/dc589868023b587cdc94e758ed1de07fc889dd40)
- Update .travis.yml [`fc793cd`](https://github.com/Cecilapp/Cecil/commit/fc793cdac897af383e326103b06a26be217e3a16)
- Update deploy-dist.sh [`8a74668`](https://github.com/Cecilapp/Cecil/commit/8a74668f4e6628b67d49de44e336c41482a66ae7)
- Update Travis scripts. [`bd97a05`](https://github.com/Cecilapp/Cecil/commit/bd97a056610d0a74b86a43ba72139b4b24050e56)
- Update deploy-dist.sh [`e34bc96`](https://github.com/Cecilapp/Cecil/commit/e34bc96cd9d65d43f4512c46c67c185066769920)
- Update deploy-dist.sh [`b53abb2`](https://github.com/Cecilapp/Cecil/commit/b53abb2433a5d375debbc35645befcf59d87e1aa)

#### [3.15.0](https://github.com/Cecilapp/Cecil/compare/3.14.2...3.15.0)

> 19 November 2018

- Dedicated 'clean' command. [`#185`](https://github.com/Cecilapp/Cecil/pull/185)

#### [3.14.2](https://github.com/Cecilapp/Cecil/compare/3.14.1...3.14.2)

> 16 November 2018

- phpoole/library 2.10.3 [`9500b3d`](https://github.com/Cecilapp/Cecil/commit/9500b3d07ab7589d0e489a724827be5907f5549b)

#### [3.14.1](https://github.com/Cecilapp/Cecil/compare/3.14.0...3.14.1)

> 16 November 2018

- phpoole/library 2.10.2 [`992980e`](https://github.com/Cecilapp/Cecil/commit/992980e1cfc381c547c336842cdcd168c27835c4)

#### [3.14.0](https://github.com/Cecilapp/Cecil/compare/3.13.0...3.14.0)

> 15 November 2018

- [WIP] Archetypes feature. [`#178`](https://github.com/Cecilapp/Cecil/pull/178)

#### [3.13.0](https://github.com/Cecilapp/Cecil/compare/3.12.0...3.13.0)

> 14 November 2018

- phpoole/library 2.10.1 [`9d06cd6`](https://github.com/Cecilapp/Cecil/commit/9d06cd6b492f68143fe6245a2fc62cd568b0c496)

#### [3.12.0](https://github.com/Cecilapp/Cecil/compare/3.11.2...3.12.0)

> 9 November 2018

- phpoole/library 2.9.1 [`163e5e1`](https://github.com/Cecilapp/Cecil/commit/163e5e1f57556f59db8cb503ed609afb6a41ee77)

#### [3.11.2](https://github.com/Cecilapp/Cecil/compare/3.11.1...3.11.2)

> 8 November 2018

- phpoole/library 2.8.2 [`638f8cf`](https://github.com/Cecilapp/Cecil/commit/638f8cf046cb49edc124471a0bdbf42df97a8355)

#### [3.11.1](https://github.com/Cecilapp/Cecil/compare/3.11.0...3.11.1)

> 3 November 2018

- phpoole/library 2.8.1 [`8c56628`](https://github.com/Cecilapp/Cecil/commit/8c566285df14d17723296b82863d47b8ec7b3ae7)

#### [3.11.0](https://github.com/Cecilapp/Cecil/compare/3.10.0...3.11.0)

> 2 November 2018

- phpoole/library 2.8.0 [`913feb2`](https://github.com/Cecilapp/Cecil/commit/913feb216b24c84eb2f5455738707885f139b03a)

#### [3.10.0](https://github.com/Cecilapp/Cecil/compare/3.9.1...3.10.0)

> 29 October 2018

- phpoole/library 2.7.0 [`73ff2e0`](https://github.com/Cecilapp/Cecil/commit/73ff2e0a1b7d01e649f304fd0933786853b8b628)
- Update head.html.twig [`32ce4f3`](https://github.com/Cecilapp/Cecil/commit/32ce4f340919766ae12be00e84e3915a68ec9ff1)

#### [3.9.1](https://github.com/Cecilapp/Cecil/compare/3.9.0...3.9.1)

> 26 October 2018

- phpoole/library 2.6.2 [`a969932`](https://github.com/Cecilapp/Cecil/commit/a969932450dabd22b0a5594b5a0fd432a9ac8f28)

#### [3.9.0](https://github.com/Cecilapp/Cecil/compare/3.8.1...3.9.0)

> 26 October 2018

- Docs: Quick Start content review [`#169`](https://github.com/Cecilapp/Cecil/pull/169)
- Docs [`#168`](https://github.com/Cecilapp/Cecil/pull/168)
- Update docs. [`#167`](https://github.com/Cecilapp/Cecil/pull/167)
- phpoole/library 2.6.1 [`2e7176f`](https://github.com/Cecilapp/Cecil/commit/2e7176f6f45dcc63c3ca9ed2ea35ae73b1a429af)
- Revamp Quick-Start page. [`1ec82e9`](https://github.com/Cecilapp/Cecil/commit/1ec82e93360949c57a0db67e0cf0ed60a7302c34)
- Fix docs. [`1aa72c7`](https://github.com/Cecilapp/Cecil/commit/1aa72c767103ed0e0617485b2e34ec02e2cff253)
- Update 2.Pages.md [`0186945`](https://github.com/Cecilapp/Cecil/commit/0186945657a16848dcf4b8249b2f9c896c793bc2)
- Update 2.Pages.md [`6fe0ede`](https://github.com/Cecilapp/Cecil/commit/6fe0ede0e316bc92654369f7fe8a79a9408d2d2f)

#### [3.8.1](https://github.com/Cecilapp/Cecil/compare/3.8.0...3.8.1)

> 20 September 2018

- phpoole/library 2.4.1 [`b06c8b2`](https://github.com/Cecilapp/Cecil/commit/b06c8b27430ae9dccd6391d9d5e2eb020c2d596d)

#### [3.8.0](https://github.com/Cecilapp/Cecil/compare/3.7.9...3.8.0)

> 18 September 2018

- Add/Update build options [`#160`](https://github.com/Cecilapp/Cecil/pull/160)

#### [3.7.9](https://github.com/Cecilapp/Cecil/compare/3.7.8...3.7.9)

> 30 August 2018

- Enhance documentation. [`#155`](https://github.com/Cecilapp/Cecil/pull/155)
- phpoole/library 2.3.7 [`3171590`](https://github.com/Cecilapp/Cecil/commit/317159057f00b9b5da05f02ddb54e6578935a080)
- Update 3.Layouts.md [`2bed032`](https://github.com/Cecilapp/Cecil/commit/2bed032c68ab344f15300a020669eaa1f4bc2950)

#### [3.7.8](https://github.com/Cecilapp/Cecil/compare/3.7.7...3.7.8)

> 26 August 2018

- Fix composer.lock [`4e19bcd`](https://github.com/Cecilapp/Cecil/commit/4e19bcdb1629bb6a6b1141367601301a7a093a1d)
- phpoole/library 2.3.6 [`1213efc`](https://github.com/Cecilapp/Cecil/commit/1213efc5d552629ca90376e57fc3ee34a0b5b37b)

#### [3.7.7](https://github.com/Cecilapp/Cecil/compare/3.7.6...3.7.7)

> 25 August 2018

- phpoole/library 2.3.4 [`2e1caca`](https://github.com/Cecilapp/Cecil/commit/2e1cacacbfbf04bf867d45910800efcbab01cf39)
- phpoole/library 2.3.5 [`864de1e`](https://github.com/Cecilapp/Cecil/commit/864de1e72a132964a3e5887ae20e115927eccf42)

#### [3.7.6](https://github.com/Cecilapp/Cecil/compare/3.7.5...3.7.6)

> 23 August 2018

- Fix PHPoole instance! [`3ddabb2`](https://github.com/Cecilapp/Cecil/commit/3ddabb220d7e8406b1137a07d955310f7f2a3a14)

#### [3.7.5](https://github.com/Cecilapp/Cecil/compare/3.7.4...3.7.5)

> 23 August 2018

- Apply fixes from StyleCI [`#151`](https://github.com/Cecilapp/Cecil/pull/151)
- phpoole/library 2.3.3 [`3601491`](https://github.com/Cecilapp/Cecil/commit/36014913d332c002eb204a45f58559a3738c358d)

#### [3.7.4](https://github.com/Cecilapp/Cecil/compare/3.7.3...3.7.4)

> 22 August 2018

- phpoole/library 2.3.2 [`65061f6`](https://github.com/Cecilapp/Cecil/commit/65061f6ea35079f69588988507044af5e79a272f)
- Clean comment. [`f35945e`](https://github.com/Cecilapp/Cecil/commit/f35945ee939b1ca085d6bb4c541e47432b238e22)
- Add etag to router. [`ab225ee`](https://github.com/Cecilapp/Cecil/commit/ab225ee65a47cd30cf76b9c9673ea5a00633632f)

#### [3.7.3](https://github.com/Cecilapp/Cecil/compare/3.7.2...3.7.3)

> 22 August 2018

- Revert "Fix self-update." [`5b22618`](https://github.com/Cecilapp/Cecil/commit/5b2261887a552cc3d3640179d6458ae1707c6009)

#### [3.7.2](https://github.com/Cecilapp/Cecil/compare/3.7.1...3.7.2)

> 22 August 2018

- Fix self-update. [`059ca4f`](https://github.com/Cecilapp/Cecil/commit/059ca4f8abe4357a04678ceba90946dd4db530a5)

#### [3.7.1](https://github.com/Cecilapp/Cecil/compare/3.7.0...3.7.1)

> 22 August 2018

- Fix self-update. [`724d1f6`](https://github.com/Cecilapp/Cecil/commit/724d1f6f4c298493645398fe5f123ad0e135dfed)

#### [3.7.0](https://github.com/Cecilapp/Cecil/compare/3.6.1...3.7.0)

> 22 August 2018

- Create dir if not exist. [`#149`](https://github.com/Cecilapp/Cecil/pull/149)

#### [3.6.1](https://github.com/Cecilapp/Cecil/compare/3.6.0...3.6.1)

> 22 August 2018

- Fix config cmd. [`#150`](https://github.com/Cecilapp/Cecil/pull/150)
- Update 1.Quick Start.md [`a062dcf`](https://github.com/Cecilapp/Cecil/commit/a062dcfd871471e2728986e4dc89ad13d3f5bb4b)

#### [3.6.0](https://github.com/Cecilapp/Cecil/compare/3.5.1...3.6.0)

> 21 August 2018

- New commands! \o/ [`#147`](https://github.com/Cecilapp/Cecil/pull/147)
- Update docs. [`68d2f4c`](https://github.com/Cecilapp/Cecil/commit/68d2f4c4de14d369c7c720f40d1816c8d7672d24)

#### [3.5.1](https://github.com/Cecilapp/Cecil/compare/3.5.0...3.5.1)

> 14 August 2018

- phpoole/library 2.3.1 [`3cab5f3`](https://github.com/Cecilapp/Cecil/commit/3cab5f35dde77e3a971f4a3f6797a1155fdc74fc)
- Fix Progress Bar. [`3d6dfb4`](https://github.com/Cecilapp/Cecil/commit/3d6dfb4be0428fa791a03928a1ba60430954dfbc)
- Fix "time" message. [`738fffd`](https://github.com/Cecilapp/Cecil/commit/738fffd0011dab951b2a3a26ad3e3d4672a7ad72)
- Create codecov.yml [`6acfc5c`](https://github.com/Cecilapp/Cecil/commit/6acfc5c7cc60f08f170f6fbbf5c64f974ead8cdd)

#### [3.5.0](https://github.com/Cecilapp/Cecil/compare/3.4.0...3.5.0)

> 12 August 2018

- Quiet mode. [`#146`](https://github.com/Cecilapp/Cecil/pull/146)

#### [3.4.0](https://github.com/Cecilapp/Cecil/compare/3.3.1...3.4.0)

> 9 August 2018

- Add progress bar [`#142`](https://github.com/Cecilapp/Cecil/pull/142)

#### [3.3.1](https://github.com/Cecilapp/Cecil/compare/3.3.0...3.3.1)

> 9 August 2018

- phpoole/library 2.2.1 [`cfc9aaf`](https://github.com/Cecilapp/Cecil/commit/cfc9aafa1c2586cb4ab2b517e8e8214d4e850b18)

#### [3.3.0](https://github.com/Cecilapp/Cecil/compare/3.2.5...3.3.0)

> 6 August 2018

- Improvements [`#134`](https://github.com/Cecilapp/Cecil/pull/134)

#### [3.2.5](https://github.com/Cecilapp/Cecil/compare/3.2.4...3.2.5)

> 2 August 2018

- Fix watcher. [`e87913a`](https://github.com/Cecilapp/Cecil/commit/e87913ac5acd283670e4950879f939a6129cc349)

#### [3.2.4](https://github.com/Cecilapp/Cecil/compare/3.2.3...3.2.4)

> 2 August 2018

- phpoole/library 2.0.3 [`a1d7081`](https://github.com/Cecilapp/Cecil/commit/a1d70814484469d733745c07ad2d55fdb31b5c5b)

#### [3.2.3](https://github.com/Cecilapp/Cecil/compare/3.2.2...3.2.3)

> 2 August 2018

- Update watcher [`75409fe`](https://github.com/Cecilapp/Cecil/commit/75409fe9efdb4b3ac533d964441247d432ab10bf)

#### [3.2.2](https://github.com/Cecilapp/Cecil/compare/3.2.1...3.2.2)

> 31 July 2018

- phpoole/library 2.0.2 [`f4f0f84`](https://github.com/Cecilapp/Cecil/commit/f4f0f84ad2258fc7cdcf635a46145318c155a7c8)
- Update docs. [`4177edb`](https://github.com/Cecilapp/Cecil/commit/4177edb67f21228538c418918b74ff74d3c3823e)
- Update 1.Quick Start.md [`7ed0de7`](https://github.com/Cecilapp/Cecil/commit/7ed0de73e675bdfc5d739b0335cdf3df307fc318)
- Quick Start [`ab80df9`](https://github.com/Cecilapp/Cecil/commit/ab80df97f1759801ee63f274673c460ab6debc4f)

#### [3.2.1](https://github.com/Cecilapp/Cecil/compare/3.2.0...3.2.1)

> 30 July 2018

- Add exception handler. [`b4f009e`](https://github.com/Cecilapp/Cecil/commit/b4f009e413cdbca91f3af15e1d547b3ebc6e78f9)

#### [3.2.0](https://github.com/Cecilapp/Cecil/compare/3.1.0...3.2.0)

> 30 July 2018

- Revamp commands and documentation. [`#131`](https://github.com/Cecilapp/Cecil/pull/131)
- Fix editorconfig. [`94f3507`](https://github.com/Cecilapp/Cecil/commit/94f35076ffae6c110a5a6cde522aa2fabf987e37)
- Fix skeleton index page. [`47d7462`](https://github.com/Cecilapp/Cecil/commit/47d7462810ba33b02873445a14ff077998bcaafd)
- Fix readme. [`4cea354`](https://github.com/Cecilapp/Cecil/commit/4cea3548cf53d36e6538bf4eeda0e8de7f56e629)

#### [3.1.0](https://github.com/Cecilapp/Cecil/compare/3.0.2...3.1.0)

> 29 July 2018

- Fix issues. [`#129`](https://github.com/Cecilapp/Cecil/pull/129)
- Fix issues. (#129) [`#126`](https://github.com/Cecilapp/Cecil/issues/126) [`#127`](https://github.com/Cecilapp/Cecil/issues/127) [`#128`](https://github.com/Cecilapp/Cecil/issues/128) [`#105`](https://github.com/Cecilapp/Cecil/issues/105)

#### [3.0.2](https://github.com/Cecilapp/Cecil/compare/3.0.1...3.0.2)

> 29 July 2018

- Fix PHP version in bin file. [`040fe12`](https://github.com/Cecilapp/Cecil/commit/040fe129d2d2409d2d848f5173adfa96d5de52d8)

#### [3.0.1](https://github.com/Cecilapp/Cecil/compare/3.0.0...3.0.1)

> 26 July 2018

- phpoole/library 2.0.1 [`e191e1b`](https://github.com/Cecilapp/Cecil/commit/e191e1b0dc7dd7e25f589ddcd21d063c14916db8)

### [3.0.0](https://github.com/Cecilapp/Cecil/compare/2.3.5...3.0.0)

> 26 July 2018

- Support PHP 7.1+ only. [`#125`](https://github.com/Cecilapp/Cecil/pull/125)

#### [2.3.5](https://github.com/Cecilapp/Cecil/compare/2.3.4...2.3.5)

> 25 July 2018

- Update composer.json [`ca693ce`](https://github.com/Cecilapp/Cecil/commit/ca693cec77ad94d8ded8a7eba089a803c630d920)

#### [2.3.4](https://github.com/Cecilapp/Cecil/compare/2.3.3...2.3.4)

> 25 July 2018

- Update composer.json [`3ebeab1`](https://github.com/Cecilapp/Cecil/commit/3ebeab120e6ec6e2ebf6e9c0f8ff6317a77e57f9)

#### [2.3.3](https://github.com/Cecilapp/Cecil/compare/2.3.2...2.3.3)

> 25 July 2018

- Update composer.json [`819f964`](https://github.com/Cecilapp/Cecil/commit/819f9643ed4e4473c0113e5b8c8baf4c270d0c3c)

#### [2.3.2](https://github.com/Cecilapp/Cecil/compare/2.3.1...2.3.2)

> 24 July 2018

- Update .travis.yml [`#120`](https://github.com/Cecilapp/Cecil/pull/120)
- Delete composer.lock [`3749fa7`](https://github.com/Cecilapp/Cecil/commit/3749fa7305928a165f47ab0a55d06e2a75e730f3)
- Update README.md [`ca10eed`](https://github.com/Cecilapp/Cecil/commit/ca10eed532210aae219efa51df2d94716b84ca88)
- Update README.md [`df5765e`](https://github.com/Cecilapp/Cecil/commit/df5765e2143c92820ff4c55e8059d1e23ac9b6ba)
- PHPoole/library 1.11.1 [`8dd92d1`](https://github.com/Cecilapp/Cecil/commit/8dd92d1b7f723e8cd7e9e3c10adf083c9fd1532d)
- Update LICENSE [`9ec8b1f`](https://github.com/Cecilapp/Cecil/commit/9ec8b1f69df3cbc2724d35b58a1cd6a69020761f)
- Update README.md [`bf6c3d5`](https://github.com/Cecilapp/Cecil/commit/bf6c3d58d8453f8cbe76cca5a85a3a309f81db7d)

#### [2.3.1](https://github.com/Cecilapp/Cecil/compare/2.3.0...2.3.1)

> 19 June 2018

- Bump dependencies [`#117`](https://github.com/Cecilapp/Cecil/pull/117)
- Delete composer.lock [`5000cdd`](https://github.com/Cecilapp/Cecil/commit/5000cddab4c0ba507be6fc13cffe244a0e351632)
- Temp package name rollback [`c46dca6`](https://github.com/Cecilapp/Cecil/commit/c46dca69e7462e3356aa3989bc9ec716e85f478b)
- Update 3.Layouts.md [`94c4c79`](https://github.com/Cecilapp/Cecil/commit/94c4c79601ea909cf657d35679692c3ffba68bc2)
- Fix composer.lock [`f5bcafa`](https://github.com/Cecilapp/Cecil/commit/f5bcafa8bbec7b80c372394ce5d1a70257ca940b)
- phpoole/phpoole [`6140533`](https://github.com/Cecilapp/Cecil/commit/6140533d9998e2732059930ab64195eef7119f64)
- Update README.md [`be8d331`](https://github.com/Cecilapp/Cecil/commit/be8d331df822389b066cd85f8cb68b028cb6996a)

#### [2.3.0](https://github.com/Cecilapp/Cecil/compare/2.2.0...2.3.0)

> 16 January 2018

- Apply fixes from StyleCI [`#110`](https://github.com/Cecilapp/Cecil/pull/110)
- Update Docs description [`#109`](https://github.com/Cecilapp/Cecil/pull/109)
- Update docs page [`#108`](https://github.com/Cecilapp/Cecil/pull/108)
- Rename package and update deps. [`1d571ef`](https://github.com/Cecilapp/Cecil/commit/1d571ef6b7534b4e9ef225ab12634aace4e3065b)

#### [2.2.0](https://github.com/Cecilapp/Cecil/compare/2.1.0...2.2.0)

> 3 January 2018

- Update deps [`#106`](https://github.com/Cecilapp/Cecil/pull/106)
- Update docs (for v2) [`#103`](https://github.com/Cecilapp/Cecil/pull/103)
- Fix PHP version for deploy... [`9052b93`](https://github.com/Cecilapp/Cecil/commit/9052b935d65c1669ec798e1ab0e36794fff24259)
- Update tty gif. [`428e173`](https://github.com/Cecilapp/Cecil/commit/428e17340ad818241457ec429ed0ca08fc184342)

#### [2.1.0](https://github.com/Cecilapp/Cecil/compare/2.0.0...2.1.0)

> 17 November 2017

- New skeleton [`#104`](https://github.com/Cecilapp/Cecil/pull/104)

### [2.0.0](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.27...2.0.0)

> 13 November 2017

- Update deploy scripts. [`#102`](https://github.com/Cecilapp/Cecil/pull/102)
- Update deploy [`#101`](https://github.com/Cecilapp/Cecil/pull/101)
- Fix deploy script. [`1516b26`](https://github.com/Cecilapp/Cecil/commit/1516b264843c43b52b1e761e754cfd78bddaaedd)
- Fix deploy script. [`fdb1a93`](https://github.com/Cecilapp/Cecil/commit/fdb1a9373d991dea28395cca1b249ad6f2d4a8ca)
- Update dependencies. [`b580fee`](https://github.com/Cecilapp/Cecil/commit/b580fee2cec34b64301ed122bc482609f5f67eb8)
- Add 'VERSION' file. [`49e3851`](https://github.com/Cecilapp/Cecil/commit/49e3851bf8038d7a31d291339b3d17c0587f2770)
- Check git status [`9cd48ff`](https://github.com/Cecilapp/Cecil/commit/9cd48ff2fe589e918072f55398708682da626ddb)
- Fix rm files. [`c95e308`](https://github.com/Cecilapp/Cecil/commit/c95e30865c0916d196842e4ee3de96b2796e896c)
- Fix docs deploy script? [`fcfb43b`](https://github.com/Cecilapp/Cecil/commit/fcfb43b3dd89e2021c991152920db3babc6600b5)
- Say if nothing [`8520ceb`](https://github.com/Cecilapp/Cecil/commit/8520cebfe864ac09f2fef7ab9f2f8996a358f560)
- Update EditorConfig. [`9b6cdac`](https://github.com/Cecilapp/Cecil/commit/9b6cdac89f8513b2a5705b634cb0c0d2921c68e9)
- Fix file checksum [`d3468c1`](https://github.com/Cecilapp/Cecil/commit/d3468c15e2ccc86cf15c060f44d6ea429a1345ca)
- Fix VERSION file again. [`fba80b4`](https://github.com/Cecilapp/Cecil/commit/fba80b4487363ab30213af770ea2e20bfe3396a0)
- Fix VERSION file. [`58b5c38`](https://github.com/Cecilapp/Cecil/commit/58b5c383f2efa72aae7b06492ae474ecfda95e76)

#### [2.0.0-rc.27](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.26...2.0.0-rc.27)

> 11 November 2017

- Update deps + lib 1.8.1 [`ed23fdd`](https://github.com/Cecilapp/Cecil/commit/ed23fdd4392a886078282fa9a4e6d8df9f566000)
- Update deploy-dist.sh [`0576656`](https://github.com/Cecilapp/Cecil/commit/0576656f23eeb51ea2bd56c84129f97de042faf5)
- Update deploy-dist.sh [`f9bb6bd`](https://github.com/Cecilapp/Cecil/commit/f9bb6bdcf224749b34e4e38cff0fe85d384d7b4f)
- Update deploy-dist.sh [`625efa0`](https://github.com/Cecilapp/Cecil/commit/625efa05bea290d4b562ef4979639fc78dc273b5)
- Update deploy-dist.sh [`0e7a438`](https://github.com/Cecilapp/Cecil/commit/0e7a4383ed2f567616a01b3df4ec33daaae27412)
- Update deploy-dist.sh [`9791488`](https://github.com/Cecilapp/Cecil/commit/9791488723fbf7135462d49dbf21d4cdd9f5ed23)
- Update deploy-dist.sh [`633f76f`](https://github.com/Cecilapp/Cecil/commit/633f76f2225e84647faca865da182df64198d3af)

#### [2.0.0-rc.26](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.25...2.0.0-rc.26)

> 5 November 2017

- Add "--baseurl" option. Fix #65. [`#65`](https://github.com/Cecilapp/Cecil/issues/65)

#### [2.0.0-rc.25](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.24...2.0.0-rc.25)

> 5 November 2017

- Fix #100. [`#100`](https://github.com/Cecilapp/Cecil/issues/100)

#### [2.0.0-rc.24](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.23...2.0.0-rc.24)

> 4 November 2017

- Trying to implement EventSource. [`#97`](https://github.com/Cecilapp/Cecil/pull/97)

#### [2.0.0-rc.23](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.22...2.0.0-rc.23)

> 3 November 2017

- Add param to build site with drafts [`#95`](https://github.com/Cecilapp/Cecil/pull/95)
- Apply fixes from StyleCI [`#94`](https://github.com/Cecilapp/Cecil/pull/94)
- Add docs alias [`#90`](https://github.com/Cecilapp/Cecil/pull/90)
- Update PHPUnit. [`6b12000`](https://github.com/Cecilapp/Cecil/commit/6b12000ee6c4e8ede2a5f46ca1784b40d505a39d)
- "getMock" is deprecated? [`c643e25`](https://github.com/Cecilapp/Cecil/commit/c643e25f8fc4c0c82eed6937a90ca57ecb4a3b9d)

#### [2.0.0-rc.22](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.21...2.0.0-rc.22)

> 27 October 2017

- Update docs [`#88`](https://github.com/Cecilapp/Cecil/pull/88)
- Update docs [`#87`](https://github.com/Cecilapp/Cecil/pull/87)
- Update lib to 1.7.15. [`bf3c6bb`](https://github.com/Cecilapp/Cecil/commit/bf3c6bb077a4acb4d71b82def16def24cb54ce2a)

#### [2.0.0-rc.21](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.20...2.0.0-rc.21)

> 16 October 2017

- Switch to lib 1.7.4. [`c0ce39b`](https://github.com/Cecilapp/Cecil/commit/c0ce39b8adcb0d7108422c126343416a200c3adc)

#### [2.0.0-rc.20](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.19...2.0.0-rc.20)

> 15 October 2017

- Switch to lib 1.7.3. [`465c997`](https://github.com/Cecilapp/Cecil/commit/465c997b7bda5f4aafc6dd21001cea47064eae02)

#### [2.0.0-rc.19](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.18...2.0.0-rc.19)

> 14 October 2017

- Switch to lib 1.7.1. [`bd2123b`](https://github.com/Cecilapp/Cecil/commit/bd2123b6a7ed1898ebfb3b12604800b66963af8a)

#### [2.0.0-rc.18](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.17...2.0.0-rc.18)

> 13 October 2017

- Switch to library 1.6.6. [`9f8a2ba`](https://github.com/Cecilapp/Cecil/commit/9f8a2ba8c975b44ec44e54d453d263479a94a4dc)

#### [2.0.0-rc.17](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.16...2.0.0-rc.17)

> 12 October 2017

- Update padraic/humbug_get_contents from 1.0.5 to 1.1.1 [`#79`](https://github.com/Cecilapp/Cecil/pull/79)
- Add dependencies.yml for dependencies.io [`#73`](https://github.com/Cecilapp/Cecil/pull/73)
- Updates dps. [`a63b9c1`](https://github.com/Cecilapp/Cecil/commit/a63b9c174e615b7e4e413f56275e67dbb9c05834)
- Updates deps. [`758061f`](https://github.com/Cecilapp/Cecil/commit/758061f19f88c16c960f039d2266eaa879bef07d)
- Switch to library 1.6.5. [`b44f5f3`](https://github.com/Cecilapp/Cecil/commit/b44f5f3fcbb6b38a2750a7bb532a28ec8d548a32)
- Create initial dependencies.yml config [`77ac61d`](https://github.com/Cecilapp/Cecil/commit/77ac61d927b46fdc44e2fe48888c0fad91c1e526)
- Update dependencies.yml [`0f86947`](https://github.com/Cecilapp/Cecil/commit/0f8694779b9591ce941d4e51bdeb8d3ff7bac3fa)
- Update dependencies.yml [`ebfb634`](https://github.com/Cecilapp/Cecil/commit/ebfb6342fa848d255ebf15401b3480e1eb1f34bb)

#### [2.0.0-rc.16](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.15...2.0.0-rc.16)

> 20 September 2017

- Update box.json [`#72`](https://github.com/Cecilapp/Cecil/pull/72)

#### [2.0.0-rc.15](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.14...2.0.0-rc.15)

> 20 September 2017

- Switch to phpoole-library 1.6 [`#70`](https://github.com/Cecilapp/Cecil/pull/70)
- Fix #64 [`#68`](https://github.com/Cecilapp/Cecil/pull/68)
- Update docs [`#66`](https://github.com/Cecilapp/Cecil/pull/66)
- Fix #64 (#68) [`#64`](https://github.com/Cecilapp/Cecil/issues/64) [`#64`](https://github.com/Cecilapp/Cecil/issues/64)
- Update 4.Configuration.md [`f184882`](https://github.com/Cecilapp/Cecil/commit/f1848822bb2479d85985f40694e10437f9be6474)
- Update 4.Configuration.md [`d3a7904`](https://github.com/Cecilapp/Cecil/commit/d3a790497a8316b35fde9ed59fcca6ac46a271da)
- Update README.md [`fb14c84`](https://github.com/Cecilapp/Cecil/commit/fb14c8489858f7e5f70068804d20df9430d01451)

#### [2.0.0-rc.14](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.13...2.0.0-rc.14)

> 13 March 2017

- PHP 5.5 is back! [`d6b8769`](https://github.com/Cecilapp/Cecil/commit/d6b8769e2719751890ed2b36d13de5abb73bfb23)
- Add editorconfig file. [`d135636`](https://github.com/Cecilapp/Cecil/commit/d1356363d28a6f200ba45f763187d14809583999)
- Nop, bad idea for PHP 5.5. [`58823fd`](https://github.com/Cecilapp/Cecil/commit/58823fd36f28b39f77728e7b67181985285c4d35)
- Fix serve router. [`116b276`](https://github.com/Cecilapp/Cecil/commit/116b2769cef19205273e537037acb2f8fd62d03c)
- Update README.md [`31467d9`](https://github.com/Cecilapp/Cecil/commit/31467d9496e718c0de74b408db4ac7ef400f54a3)
- Update README.md [`a5412cd`](https://github.com/Cecilapp/Cecil/commit/a5412cdd254a8787440870da13c2234ed9ab6b8c)

#### [2.0.0-rc.13](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.12...2.0.0-rc.13)

> 26 February 2017

- Updates core lib version. [`d1f711e`](https://github.com/Cecilapp/Cecil/commit/d1f711ed86834bdd1be57cf0e7442fd5560ad0e2)

#### [2.0.0-rc.12](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.11...2.0.0-rc.12)

> 26 February 2017

- Update SelfUpdate.php [`#63`](https://github.com/Cecilapp/Cecil/pull/63)
- Update box.json [`#62`](https://github.com/Cecilapp/Cecil/pull/62)
- Delete "layout" variable from docs pages. [`#59`](https://github.com/Cecilapp/Cecil/pull/59)
- Update docs [`#58`](https://github.com/Cecilapp/Cecil/pull/58)
- Update SelfUpdate.php (#63) [`#60`](https://github.com/Cecilapp/Cecil/issues/60)
- Update 3.Layouts.md [`fc7efa5`](https://github.com/Cecilapp/Cecil/commit/fc7efa508d9e3dae64c1ecf0a3918bbf89f06a1e)
- Update 1.Overview.md [`1547e28`](https://github.com/Cecilapp/Cecil/commit/1547e2816c71d3e16e6b96388b7259837f7061cb)
- Add next link in documentation pages. [`da05aef`](https://github.com/Cecilapp/Cecil/commit/da05aef5f3b011fcb39d054f5b8db4ff7a2a783b)
- Update 4.Configuration.md [`b5934b1`](https://github.com/Cecilapp/Cecil/commit/b5934b1b0df3c7088733d84377dc08788473c951)
- Update 4.Configuration.md [`b6ba0c5`](https://github.com/Cecilapp/Cecil/commit/b6ba0c507160a40e6a44ca08e623372fa8b0ad9f)

#### [2.0.0-rc.11](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.10...2.0.0-rc.11)

> 15 February 2017

- Fix #49 #50. [`#49`](https://github.com/Cecilapp/Cecil/issues/49)
- Fix template files extension to watch. [`8338c91`](https://github.com/Cecilapp/Cecil/commit/8338c91f478bb13d0060fd5c0faca797ba0c2d79)

#### [2.0.0-rc.10](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.9...2.0.0-rc.10)

> 15 February 2017

- Docs repo [`#56`](https://github.com/Cecilapp/Cecil/pull/56)
- Documentation [`#55`](https://github.com/Cecilapp/Cecil/pull/55)
- Move to org [`#54`](https://github.com/Cecilapp/Cecil/pull/54)
- Updates deps. [`6ac4f06`](https://github.com/Cecilapp/Cecil/commit/6ac4f06ef2deeefc024c91c783128628c939af6c)
- Fix "getConfig()". [`eb65629`](https://github.com/Cecilapp/Cecil/commit/eb65629d1163cfb1089721efbd8dec69780dce9c)
- Fix "getConfig()". [`348f133`](https://github.com/Cecilapp/Cecil/commit/348f13324c6462df7ef03c1a08533c0f5bcc4cbe)
- Update composer.json [`f573726`](https://github.com/Cecilapp/Cecil/commit/f573726c218a5ba4c4d5f2e36381aa7429bba48a)
- Update 1.Overview.md [`31c69ed`](https://github.com/Cecilapp/Cecil/commit/31c69edfe74b23a85a4353f6cb93d19b9aa276c9)
- Add files via upload [`64594f0`](https://github.com/Cecilapp/Cecil/commit/64594f099168bdefd497d81eae84865642b8b37f)
- Add files via upload [`64cf9e1`](https://github.com/Cecilapp/Cecil/commit/64cf9e13e828ad82758acacd31ea1774b484b4f5)
- Delete phpoole.gif [`b36dca9`](https://github.com/Cecilapp/Cecil/commit/b36dca99d2bcb7ec48e058c272de5f00b4b0b39b)

#### [2.0.0-rc.9](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.8...2.0.0-rc.9)

> 9 February 2017

- Release 2.0.0 rc.9 [`#53`](https://github.com/Cecilapp/Cecil/pull/53)
- Update deploy.sh [`#52`](https://github.com/Cecilapp/Cecil/issues/52)
- Update to lib v1.4. [`d12fd8c`](https://github.com/Cecilapp/Cecil/commit/d12fd8c8977870739a3c0c7df9e4d240914ca8c9)
- Update deploy.sh [`87ea060`](https://github.com/Cecilapp/Cecil/commit/87ea0601002d8024b95d14c6100ffe2a0f7c3c19)
- Update LICENSE [`8f80629`](https://github.com/Cecilapp/Cecil/commit/8f80629d62fc0d011686d0731bcf06d2420722ce)
- Update deploy.sh [`aa16f2b`](https://github.com/Cecilapp/Cecil/commit/aa16f2bd6d0954480b59c39a66b092b5b99a365b)
- Update index.md [`43049db`](https://github.com/Cecilapp/Cecil/commit/43049db13dccbb0c95cffd4587cbb66b7e3ad428)
- Updates link to documentation. [`190c1fe`](https://github.com/Cecilapp/Cecil/commit/190c1fe168a0c9962268cdccbdd576044c846fa0)
- Update index.html.twig [`9c7b5d8`](https://github.com/Cecilapp/Cecil/commit/9c7b5d8d6cd615c17a000b2159aa80d9f8c7b8aa)

#### [2.0.0-rc.8](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.7...2.0.0-rc.8)

> 10 August 2016

- Updating core lib and deps. [`7a09921`](https://github.com/Cecilapp/Cecil/commit/7a09921687e1d24f4a40b40bbf71ae1ba44058cf)

#### [2.0.0-rc.7](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.6...2.0.0-rc.7)

> 9 August 2016

- Fixing default template extension. [`21f5332`](https://github.com/Cecilapp/Cecil/commit/21f53325ebb4beaf03d02cab773f653a3dc5f150)

#### [2.0.0-rc.6](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.5...2.0.0-rc.6)

> 9 August 2016

- Updating core lib and deps. [`a5647d5`](https://github.com/Cecilapp/Cecil/commit/a5647d587df4fd0770dd8ed331f0d009f5b9b2cc)
- Updating core lib and deps. [`cd309f0`](https://github.com/Cecilapp/Cecil/commit/cd309f04f2c20c460b1fc803ddfeaed178284a04)
- Updates gitignore. [`78472f5`](https://github.com/Cecilapp/Cecil/commit/78472f58998f0b63af12016e767503447603ee45)

#### [2.0.0-rc.5](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.4...2.0.0-rc.5)

> 3 August 2016

- Fixing openBrowser method (for Windows). [`0f288a5`](https://github.com/Cecilapp/Cecil/commit/0f288a57c2b6ddb58cb86aef786be9d695a29be3)
- Includes live reload script if necessary. [`91cebdc`](https://github.com/Cecilapp/Cecil/commit/91cebdce562943d30e2120a86a54daa7bbcb08e5)

#### [2.0.0-rc.4](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.3...2.0.0-rc.4)

> 1 August 2016

- Applied fixes from StyleCI [`#48`](https://github.com/Cecilapp/Cecil/pull/48)
- Updates packages. [`62befbd`](https://github.com/Cecilapp/Cecil/commit/62befbd3938f9a7b68a4e6ff3adec0c8837aa620)
- Updates dependencies. [`5d73be9`](https://github.com/Cecilapp/Cecil/commit/5d73be998fda232390f5dbb4ca85fccec2b393ad)
- Fixing openBrowser (Windows case). [`4158fc5`](https://github.com/Cecilapp/Cecil/commit/4158fc5a4c0b4f910c0816a1ac555742e84b0010)

#### [2.0.0-rc.3](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.2...2.0.0-rc.3)

> 21 July 2016

- Update README.md [`1e5db31`](https://github.com/Cecilapp/Cecil/commit/1e5db31e4fd479cede3b222c9ca0c9795b54c572)
- Fetch version from git repo (in case of Phar file). [`95ce8d5`](https://github.com/Cecilapp/Cecil/commit/95ce8d5d3d5a9c1202b05bced599edfe8e119c82)
- Updates header comment. [`b0c8b97`](https://github.com/Cecilapp/Cecil/commit/b0c8b9769cd3751c57f21424aaec8500815631c6)

#### [2.0.0-rc.2](https://github.com/Cecilapp/Cecil/compare/2.0.0-rc.1...2.0.0-rc.2)

> 20 July 2016

- Applied fixes from StyleCI [`#47`](https://github.com/Cecilapp/Cecil/pull/47)
- Applied fixes from StyleCI [`#46`](https://github.com/Cecilapp/Cecil/pull/46)
- Applied fixes from StyleCI [`#45`](https://github.com/Cecilapp/Cecil/pull/45)
- Updates composer.lock. [`01463c8`](https://github.com/Cecilapp/Cecil/commit/01463c82e85794a452c988837a3e1412d7b351f4)
- Code cleaning (Codacy). [`61b3087`](https://github.com/Cecilapp/Cecil/commit/61b3087e0f2f8ca98bc0af010e14a553576b890f)
- Reoganizes Utils. [`f4c3fb5`](https://github.com/Cecilapp/Cecil/commit/f4c3fb5ce18aef27d31118fda15214daedca6d9c)
- Updates packages. [`4ea4f63`](https://github.com/Cecilapp/Cecil/commit/4ea4f638efd0a5743aa63bb44172c739e87360b3)
- Open browser on "serve" command. [`b07b38a`](https://github.com/Cecilapp/Cecil/commit/b07b38a1b82f45992d95ae1970982a9a5672a201)
- Update .gitattributes [`134456c`](https://github.com/Cecilapp/Cecil/commit/134456c5b1f129aecf3920323d93970ae528cfa7)
- Update deploy.sh [`541f3a8`](https://github.com/Cecilapp/Cecil/commit/541f3a8acd142f92ce0efd3a3348f98fba348546)
- Removes Coveralls. [`278225b`](https://github.com/Cecilapp/Cecil/commit/278225b9d6cd78ddaca30c72ca6e9f69559280b7)
- RC2 [`bc908dd`](https://github.com/Cecilapp/Cecil/commit/bc908dd6d07f933f0ee439afbe1c7a853ccd766a)
- Disable banner for user commands. [`f0f9e6e`](https://github.com/Cecilapp/Cecil/commit/f0f9e6e53539422252e84c1fb9c0687f45e1267c)

#### [2.0.0-rc.1](https://github.com/Cecilapp/Cecil/compare/2.0.0-beta.5...2.0.0-rc.1)

> 7 July 2016

- Fixes #40. [`#40`](https://github.com/Cecilapp/Cecil/issues/40)
- Should fixes #41. [`#41`](https://github.com/Cecilapp/Cecil/issues/41)
- Update README.md [`26ce53e`](https://github.com/Cecilapp/Cecil/commit/26ce53efca73e958531cd1bd3c281f506b1d6d5c)
- Prepares RC1. [`20445d4`](https://github.com/Cecilapp/Cecil/commit/20445d49939c690955b5af4bebbd55fc4c0ee484)

#### [2.0.0-beta.5](https://github.com/Cecilapp/Cecil/compare/2.0.0-beta.4...2.0.0-beta.5)

> 4 July 2016

- Applied fixes from StyleCI [`#39`](https://github.com/Cecilapp/Cecil/pull/39)
- Applied fixes from StyleCI [`#38`](https://github.com/Cecilapp/Cecil/pull/38)
- Applied fixes from StyleCI [`#36`](https://github.com/Cecilapp/Cecil/pull/36)
- Coveralls dependecy. [`2087b29`](https://github.com/Cecilapp/Cecil/commit/2087b29818159fb1c461cf591d47f7b6b2ba5d15)
- Bump version. [`6a6284a`](https://github.com/Cecilapp/Cecil/commit/6a6284aa2415ad5260c43513d87fcd02b76b5c39)
- Unit tests? [`27f0934`](https://github.com/Cecilapp/Cecil/commit/27f09348cc69f1673b32e793ddbabd1ec60f5cf0)
- Revamps Server command. [`d842d01`](https://github.com/Cecilapp/Cecil/commit/d842d01f3094a3aae1840f36f53f6998e153ed15)
- Auto deploy phar file? [`99816bb`](https://github.com/Cecilapp/Cecil/commit/99816bb0d9a48ba4ce93492709d4cd16b9bf92db)
- Update .scrutinizer.yml [`cc7cc65`](https://github.com/Cecilapp/Cecil/commit/cc7cc65236bf0f1530529c6966c0d406b2a1c659)
- Rollback handling of router and livereload script [`5d2d029`](https://github.com/Cecilapp/Cecil/commit/5d2d029b6baa5c1414fb9a9bd02c784fb67f5e00)
- Create release with Travis? [`3b4d4a5`](https://github.com/Cecilapp/Cecil/commit/3b4d4a5f100827297c03953fd69f3b024366caa4)
- Last updates? [`131d1f7`](https://github.com/Cecilapp/Cecil/commit/131d1f7bed6bccc64ebc2c1065968a92bb0f8cb5)
- Testing travis post deploy. [`79b8a6a`](https://github.com/Cecilapp/Cecil/commit/79b8a6a88c4c048ddbf2474d563ffcfb96d3ff95)
- Updates packages. [`bcaab82`](https://github.com/Cecilapp/Cecil/commit/bcaab82a4593a012fdb0d243232070d734b0f8e6)
- Cleaning skeleton. [`3a9c5fa`](https://github.com/Cecilapp/Cecil/commit/3a9c5fae7a4f4b76788c2f92a4736bcfb02977a9)
- Update deploy.sh [`dbd1656`](https://github.com/Cecilapp/Cecil/commit/dbd165662b0664ad47dbfff8cb7a892ef8c72268)
- Cleaning Travis config (last test?). [`56f82d5`](https://github.com/Cecilapp/Cecil/commit/56f82d5d248c61336a8d67d3de0072e98c59ae2d)
- fixing deploy script. [`751049d`](https://github.com/Cecilapp/Cecil/commit/751049d3fbf4e0fe2028d7cdc8963eddcb4d5ecb)
- Box Phar compactor. [`73a4bdb`](https://github.com/Cecilapp/Cecil/commit/73a4bdbfa418a9948677e03a9b6b9e5ad19a0acb)
- Changing isPhar function. [`ded852b`](https://github.com/Cecilapp/Cecil/commit/ded852b65092371a8380ce1bbe2b7533ca1f0f17)
- Fixing Phar path. [`f8f9829`](https://github.com/Cecilapp/Cecil/commit/f8f9829e444055ddf00403701b138d0258a0e5c9)
- Updates Box config. [`708b636`](https://github.com/Cecilapp/Cecil/commit/708b636baf4b01ff26fe7271d3d9263be17c835f)
- Update .travis.yml [`32f1198`](https://github.com/Cecilapp/Cecil/commit/32f1198ffcdeaf308224f4810491372331e6fdbc)
- Update .travis.yml [`1236fff`](https://github.com/Cecilapp/Cecil/commit/1236fff36ce31934675a5c50ba927a57feab7a30)
- Update deploy.sh [`3cc0dba`](https://github.com/Cecilapp/Cecil/commit/3cc0dbae1139fdb3ba33c1c0f5567949c2137578)
- Test bis. [`c9eb2f0`](https://github.com/Cecilapp/Cecil/commit/c9eb2f050408128e74a7036fed903f7cccdcfc5d)
- Deploy on tag only. [`7ea9264`](https://github.com/Cecilapp/Cecil/commit/7ea9264f4a1d6100800583a11599bd2f5467dea0)
- Fixing PHP min version. [`b529463`](https://github.com/Cecilapp/Cecil/commit/b5294639771a468b413fc2a990d46b950e433a6c)
- Updates link to download Phar file. [`173bbee`](https://github.com/Cecilapp/Cecil/commit/173bbeeb3c87b37363d9804169f8b372adc6533e)
- Updates Box config. [`3eb3a62`](https://github.com/Cecilapp/Cecil/commit/3eb3a621312b7253198610110a5de4963646bc69)
- Fixing router. [`b82347b`](https://github.com/Cecilapp/Cecil/commit/b82347b7ad9ebeb5176f4bd1ef85fb1cf9bfb3f9)
- Updates link to the documentation. [`e841388`](https://github.com/Cecilapp/Cecil/commit/e8413883377e0d5fef27dab6ee980f32eb3a7504)
- Bump version. [`495b92d`](https://github.com/Cecilapp/Cecil/commit/495b92df3470f660282e65536cf15622c8c0c58f)
- Update deploy.sh [`217b636`](https://github.com/Cecilapp/Cecil/commit/217b636562285d95fe50dcf6a4ac5a2749c07c6c)
- Bump version. [`81900b2`](https://github.com/Cecilapp/Cecil/commit/81900b23f5a427131bd28f0f2ff705991f0ff7d5)
- Delete .coveralls.yml [`b9922d7`](https://github.com/Cecilapp/Cecil/commit/b9922d7d973cbdc2986962a1f866022988395041)
- Deletes the Coveralls badge... [`89f9fbf`](https://github.com/Cecilapp/Cecil/commit/89f9fbf215d7bb71e39f6ea4761971f9eb66172b)
- Deploy only on PHP 5.6. [`3c5630f`](https://github.com/Cecilapp/Cecil/commit/3c5630fbe139e6597cd64d67ce9ef7db6d44667f)
- Travis: deleting Xdebug. [`4fd8f3d`](https://github.com/Cecilapp/Cecil/commit/4fd8f3d80de1daae047bad9e267b2876a7111e53)
- Adds version (SHA1). [`eed5820`](https://github.com/Cecilapp/Cecil/commit/eed58206cbeed1f98bb64d7807b1b67057655813)
- Delete HHVM support. [`dedbc12`](https://github.com/Cecilapp/Cecil/commit/dedbc126b9f1799c56a34372e5f378a3e6320178)

#### [2.0.0-beta.4](https://github.com/Cecilapp/Cecil/compare/2.0.0-beta.3...2.0.0-beta.4)

> 30 June 2016

- Applied fixes from StyleCI [`#35`](https://github.com/Cecilapp/Cecil/pull/35)
- Adds self-update command (requires PHP 5.6). [`c75dfe0`](https://github.com/Cecilapp/Cecil/commit/c75dfe0a576f49264fb70b960a5133458d37cfcd)
- Updates packages. [`2a6147e`](https://github.com/Cecilapp/Cecil/commit/2a6147e774e0fa59dcd44115fe1b8394dccc6dd0)
- Updated README.md [`343def1`](https://github.com/Cecilapp/Cecil/commit/343def15e5068438b1847fe9ba0da1a26f022f59)
- Update LICENSE [`ed500a0`](https://github.com/Cecilapp/Cecil/commit/ed500a05a8a05478c5b4ac650dfd7c5d2540e83a)
- Update README.md [`4196a33`](https://github.com/Cecilapp/Cecil/commit/4196a335c7ca2fe4cb2f89b60771468ba21b84ff)
- Create a release of my fork of humbug_get_contents. [`e0c5a1c`](https://github.com/Cecilapp/Cecil/commit/e0c5a1c1d3fca2c950aa1675bc464e01a260ec48)
- "Website" -&gt; "website." [`328aac2`](https://github.com/Cecilapp/Cecil/commit/328aac28d128a8d127bb8c82a18957351dcccdf4)
- Updates Packages. [`d9f0f21`](https://github.com/Cecilapp/Cecil/commit/d9f0f21ae8103d35b170113260949e47ca3917a7)
- Updates description. [`779f1d8`](https://github.com/Cecilapp/Cecil/commit/779f1d82f1521e6a74535c67dd54dea497828401)
- Updates baseline. [`0ffba08`](https://github.com/Cecilapp/Cecil/commit/0ffba08a1a30233df42fda336f632123fd21d386)
- Update README.md [`57bdc49`](https://github.com/Cecilapp/Cecil/commit/57bdc49bb64d17b364c66e72dc56633315919d3e)
- Update README.md [`d60ec6e`](https://github.com/Cecilapp/Cecil/commit/d60ec6eff1355e23b2b03d2ab6bfc9a688a7a106)
- Adding command line demo (GIF). [`414137a`](https://github.com/Cecilapp/Cecil/commit/414137a14ccc6c13f907d68cd97848861268af3c)
- Update README.md [`5492c5c`](https://github.com/Cecilapp/Cecil/commit/5492c5ce2d69a4dbb4dfadb2d2f3ac0524466273)
- Update LICENSE [`7384224`](https://github.com/Cecilapp/Cecil/commit/738422424f4bbef9e674a5de94ccf90ef839b202)
- Bye bye PHP 5.5! o/ [`7f370fb`](https://github.com/Cecilapp/Cecil/commit/7f370fb8a7bd6de5eb95b7173eca12870b688214)
- Replaces phpoole.gif. [`198315b`](https://github.com/Cecilapp/Cecil/commit/198315bbeec3beb9518f93ee3bf7e6107478c709)

#### [2.0.0-beta.3](https://github.com/Cecilapp/Cecil/compare/2.0.0-beta.2...2.0.0-beta.3)

> 13 June 2016

- Fixes #33. [`#33`](https://github.com/Cecilapp/Cecil/issues/33)
- Reduces method size. [`b2e9afb`](https://github.com/Cecilapp/Cecil/commit/b2e9afb12a914a555c4b394c89c91150e052d8a2)

#### [2.0.0-beta.2](https://github.com/Cecilapp/Cecil/compare/2.0.0-beta.1...2.0.0-beta.2)

> 11 June 2016

- Fixes #33. [`#33`](https://github.com/Cecilapp/Cecil/issues/33)
- Trying to fixes #33. [`#33`](https://github.com/Cecilapp/Cecil/issues/33)
- Fixes #32. [`#32`](https://github.com/Cecilapp/Cecil/issues/32)
- Update README.md [`dcd8344`](https://github.com/Cecilapp/Cecil/commit/dcd834405eacba1058e0a3da435055c42397f74a)
- Update .gitignore [`8466003`](https://github.com/Cecilapp/Cecil/commit/8466003fe764ef01ec958abd713975a91c5eabf1)
- Delete phpoole-va3f0054.phar [`a620455`](https://github.com/Cecilapp/Cecil/commit/a62045539de74bbe57edf292e859ce1831fcd258)
- Delete phpoole-v85f7f24.phar [`3a85870`](https://github.com/Cecilapp/Cecil/commit/3a8587049319b2e554a50270f678f7aacf467328)

#### [2.0.0-beta.1](https://github.com/Cecilapp/Cecil/compare/1.0.0-alpha.2...2.0.0-beta.1)

> 10 June 2016

- Applied fixes from StyleCI [`#30`](https://github.com/Cecilapp/Cecil/pull/30)
- Applied fixes from StyleCI [`#21`](https://github.com/Cecilapp/Cecil/pull/21)
- Applied fixes from StyleCI [`#18`](https://github.com/Cecilapp/Cecil/pull/18)
- Fixes #28? [`#28`](https://github.com/Cecilapp/Cecil/issues/28)
- Fixes #29. [`#29`](https://github.com/Cecilapp/Cecil/issues/29)
- Fixes #26. [`#26`](https://github.com/Cecilapp/Cecil/issues/26)
- Fixes #24. [`#24`](https://github.com/Cecilapp/Cecil/issues/24)
- Fixes #23. [`#23`](https://github.com/Cecilapp/Cecil/issues/23)
- Fixes #25. [`#25`](https://github.com/Cecilapp/Cecil/issues/25)
- Fixes #22. [`#22`](https://github.com/Cecilapp/Cecil/issues/22)
- v2 first commit! \o/ [`7dc108d`](https://github.com/Cecilapp/Cecil/commit/7dc108d3fe8ace47950fc6c113b29856b0072571)
- Updates dependencies. [`76014ee`](https://github.com/Cecilapp/Cecil/commit/76014ee6149cc89060379596dd1dc3e86a7204e9)
- Deletes test website. [`05acdfb`](https://github.com/Cecilapp/Cecil/commit/05acdfb2f58cf95291b692b13e123b1bb535688b)
- Cleaning code. [`2777edc`](https://github.com/Cecilapp/Cecil/commit/2777edc5e3e32a56d8f5e7f2daefa3115cf32044)
- Fixing Commands. [`2c7128b`](https://github.com/Cecilapp/Cecil/commit/2c7128b863145868a892811637017ac07c92111f)
- Updates packages. [`d6cf071`](https://github.com/Cecilapp/Cecil/commit/d6cf0710c320dd64afb3fecbc7775d68605d5d23)
- Adds command: "new" (create a default website). [`a14e867`](https://github.com/Cecilapp/Cecil/commit/a14e867b2e1b4cfad4bbf6fb4b6bb05a02d67b4d)
- Rewrites bin file. [`6efa866`](https://github.com/Cecilapp/Cecil/commit/6efa8666fc4276722b063c46e2b9cc0b1d7fae2b)
- New skeleton based on simple (https://siimple.github.io) [`b16ed23`](https://github.com/Cecilapp/Cecil/commit/b16ed23b9b8f9bb4bf1538d0068551e34a018cb9)
- Update .travis.yml [`46cf4f9`](https://github.com/Cecilapp/Cecil/commit/46cf4f95a987a455bcab324a0cee817a04e87b69)
- Filters Markdown files. [`6bec91a`](https://github.com/Cecilapp/Cecil/commit/6bec91a94c9023589181b93b6b75614dee0f4dea)
- Rewrites bin script (again :-)) [`18d78fe`](https://github.com/Cecilapp/Cecil/commit/18d78fe4793ed1a5f2cfde64c186203cc722af04)
- Updates packages. [`4d7bf12`](https://github.com/Cecilapp/Cecil/commit/4d7bf1276d3d1140f708fd43f1fa24c1c819c66e)
- Adds specific messages callback. [`fac428a`](https://github.com/Cecilapp/Cecil/commit/fac428a109d2161e6cdc3bdaa03b0979a9072d37)
- Prepares test suite. [`89b422c`](https://github.com/Cecilapp/Cecil/commit/89b422c9633e2bf6afaaacbeef68f1857014498c)
- Filtering content files correctly. [`bea08ec`](https://github.com/Cecilapp/Cecil/commit/bea08ecfe4e56d99a4dd26a23bf1a9fde6103889)
- Updates packages dependencies. [`a47d990`](https://github.com/Cecilapp/Cecil/commit/a47d990234d25f76e2205038d990f90a6739f396)
- Create .travis.yml [`7cb9a78`](https://github.com/Cecilapp/Cecil/commit/7cb9a788df0ac7ea6ed91dd685917cc1c6392354)
- Cleaning routes config. [`ddc60d1`](https://github.com/Cecilapp/Cecil/commit/ddc60d1c61968df6a278f6d875c0b233b6ce0dda)
- Updates Phar package distribution. [`104be33`](https://github.com/Cecilapp/Cecil/commit/104be339bc9ef0a12608a249e10c5c7ae780ff09)
- Updates dependencies versions. [`ef9e1fd`](https://github.com/Cecilapp/Cecil/commit/ef9e1fde3c20900b55d83e9fdcbbc643962dec6f)
- Create .scrutinizer.yml [`1d874bf`](https://github.com/Cecilapp/Cecil/commit/1d874bf8ee317b0969d01f43f3fc50e6eefa729f)
- Update README.md [`035e4a9`](https://github.com/Cecilapp/Cecil/commit/035e4a97288c5dc1939c00231810e96fc2709273)
- Updates packages (phpoole-lib beta1). [`a3f0054`](https://github.com/Cecilapp/Cecil/commit/a3f0054799412c4e966250bc6511a02df6040695)
- Update README.md [`0b1f870`](https://github.com/Cecilapp/Cecil/commit/0b1f8700946d21f3f1d1f76a1d0e1f4a9ee0d8b6)
- Update README.md [`ddc08b9`](https://github.com/Cecilapp/Cecil/commit/ddc08b996e13f5682d60238fbfeb70123dd48944)
- Update README.md [`640565a`](https://github.com/Cecilapp/Cecil/commit/640565a17b6ce2288aed4de90d40fd569f856e8e)
- Update README.md [`faa5876`](https://github.com/Cecilapp/Cecil/commit/faa5876162ec590c1a4e9cda9597e949a28caf2c)
- Update README.md [`fc0f6ff`](https://github.com/Cecilapp/Cecil/commit/fc0f6ff9201ef002aeb79cd8632979c90f65b957)
- Update composer.json [`29547ff`](https://github.com/Cecilapp/Cecil/commit/29547ffc6b23aaf8fe709eb3529a3642da8899ef)
- Update .gitattributes [`6918d91`](https://github.com/Cecilapp/Cecil/commit/6918d91e4e23e8f7ea69e63e87475f8c36c9c543)
- Updates packages. [`1286ccb`](https://github.com/Cecilapp/Cecil/commit/1286ccbbb740172da7d9308353896909908fb6b8)
- Updates composer.json. [`52192a6`](https://github.com/Cecilapp/Cecil/commit/52192a65b6ba91edea129d80093556fbdfd0a7a9)
- Adds usage! :-) [`113f9ea`](https://github.com/Cecilapp/Cecil/commit/113f9eaf17ad2328001aa33a7ca0d8a558a84896)
- Update composer.json [`114feb1`](https://github.com/Cecilapp/Cecil/commit/114feb127cadff3a74f9a16e15bb31318eb8ed5a)
- Fixes "Text files should end with a newline character". [`3606fde`](https://github.com/Cecilapp/Cecil/commit/3606fde8fda974aeff397b6d8ce483a61ed08a86)
- Update composer.json [`c2e6cbf`](https://github.com/Cecilapp/Cecil/commit/c2e6cbfd76a8b5dbbe4a8b9d907084313eb8146c)
- Updates callback messages. [`7fc3423`](https://github.com/Cecilapp/Cecil/commit/7fc3423b0d7f484254bdae339a4054b930d585a3)
- Adds .bat for Windows users. [`a2cfa91`](https://github.com/Cecilapp/Cecil/commit/a2cfa91de5fbe934b817cf5717569b18134546da)
- Updating gitignore files. [`5dbfa75`](https://github.com/Cecilapp/Cecil/commit/5dbfa75edf27cac40520a6c49eef06715ecd700d)
- Update README.md [`8d23a68`](https://github.com/Cecilapp/Cecil/commit/8d23a68045074d8be9e85c44ae46f8902581b11a)
- Fixes version. [`de7734e`](https://github.com/Cecilapp/Cecil/commit/de7734e49211b19163bc2e8bd130e7327cbd6ac6)
- Update README.md [`87f0cc2`](https://github.com/Cecilapp/Cecil/commit/87f0cc23c4a64725597eaa7025a2a3db86c10cb3)
- Update README.md [`85f7f24`](https://github.com/Cecilapp/Cecil/commit/85f7f2472d83862944e9d83042ccaaaba31ab781)
- Updates PHP dependence version. [`16257eb`](https://github.com/Cecilapp/Cecil/commit/16257eb628b3057cca474955223fcf545e500e60)
- Fixes 27. [`9a8efb4`](https://github.com/Cecilapp/Cecil/commit/9a8efb490693b97e86fb327c279158687fa34dee)
- Update composer.json [`353db28`](https://github.com/Cecilapp/Cecil/commit/353db28cf6634fad89e419d679723bbe8dd08b40)
- Adds StyleCI badge. [`f6b52cc`](https://github.com/Cecilapp/Cecil/commit/f6b52ccebf24b5b13a1fdbae72164edf61c7ca0f)
- Updating composer with PHPUnit. [`347a755`](https://github.com/Cecilapp/Cecil/commit/347a755fd7c3f47c572790a8a72c0f0756f073b4)
- Adds beta1 Phar file. [`1a594bd`](https://github.com/Cecilapp/Cecil/commit/1a594bda3ab6d3624df8badca9341cd98266da20)
- Adds a first Phar in dist/. [`5fd33b9`](https://github.com/Cecilapp/Cecil/commit/5fd33b99160a26299b77057502f04a83a0adc915)

#### [1.0.0-alpha.2](https://github.com/Cecilapp/Cecil/compare/1.0.0-alpha.1...1.0.0-alpha.2)

> 24 February 2014

- Add a Bitdeli Badge to README [`#5`](https://github.com/Cecilapp/Cecil/pull/5)
- Enhance code and put gallery feature in a plugin [`2eec44e`](https://github.com/Cecilapp/Cecil/commit/2eec44e38702c030de1151bfb1e57d3a6f7304e0)
- Update composer.lock [`6cec108`](https://github.com/Cecilapp/Cecil/commit/6cec108c12d96e2e31291c8e1ad597c73fef6b86)
- Package names are required to be lowercase. [`8b11e0f`](https://github.com/Cecilapp/Cecil/commit/8b11e0f2d8f30a31c9eac8eefd6bd475250a822a)
- Code cleaning and introduce gallery capabilities [`77e3ecf`](https://github.com/Cecilapp/Cecil/commit/77e3ecf8b3f7a200febd1457eb3a1fc7d45a905a)
- Adds Box config file (phar builder) [`8428894`](https://github.com/Cecilapp/Cecil/commit/842889478eca356ca55a5b9bd34d728cc5a4016c)
- Change method to fetch part of pages tree [`586394a`](https://github.com/Cecilapp/Cecil/commit/586394a32c244f52307e36f8b02556b0dbcae886)
- Support current directory as phpoole website [`ff4635a`](https://github.com/Cecilapp/Cecil/commit/ff4635a7b5bb14ca4493c76efabef6f043dcd80c)
- Disable default layout and content file creation [`c827101`](https://github.com/Cecilapp/Cecil/commit/c827101ab2c97a9916869e0deb21b410cab23a83)
- Layout subpath config [`fb1285a`](https://github.com/Cecilapp/Cecil/commit/fb1285af1a602f8b5dd98c059d153cb611c2f47e)
- Update composer.json [`3f5b374`](https://github.com/Cecilapp/Cecil/commit/3f5b374221913b36ddedd0ca29cdbfcfee922865)
- Update README.md [`ed9ee01`](https://github.com/Cecilapp/Cecil/commit/ed9ee012e2c441867f754c1fcf2d4344863d2213)
- Update composer.json [`b740863`](https://github.com/Cecilapp/Cecil/commit/b74086389b9711ae9cd5228574637be10ae99fd4)
- Update composer.json [`86e5974`](https://github.com/Cecilapp/Cecil/commit/86e59743cfb30adc1e4cf85d80c91d63bdbac742)
- Fix autoload in case of phar [`b047840`](https://github.com/Cecilapp/Cecil/commit/b047840f31373564d1902f6e6c5669235ee83175)
- Add a Bitdeli badge to README [`9dfea5c`](https://github.com/Cecilapp/Cecil/commit/9dfea5c3751e4841984605b5a63ada3e89cdb2cb)
- Update composer.json [`1e9a6d1`](https://github.com/Cecilapp/Cecil/commit/1e9a6d12b8bb97cdd062a4bd5aa6ed3ea25914e6)
- Update composer.json [`025e475`](https://github.com/Cecilapp/Cecil/commit/025e475130a393214dea60521a4f9497ccb1a93a)
- Update composer.json [`eb74d3d`](https://github.com/Cecilapp/Cecil/commit/eb74d3ded83235f5aeacd55a01f74379b43e921c)
- Update composer.json [`4c4185e`](https://github.com/Cecilapp/Cecil/commit/4c4185e1cc4a5f5f30b2c50ea188dc33554d7499)
- Package names are required to be lowercase. [`04f0c93`](https://github.com/Cecilapp/Cecil/commit/04f0c93925f5e589ce96091a77000ef27f48449b)
- Update README.md [`4c1764c`](https://github.com/Cecilapp/Cecil/commit/4c1764cfc4cec97cb2df45240e4e5283728b6e57)
- Update README.md [`3a2f1c1`](https://github.com/Cecilapp/Cecil/commit/3a2f1c172858d581a98aeed41552dce712ed9c7c)
- Update composer.lock [`b97518e`](https://github.com/Cecilapp/Cecil/commit/b97518e91d8a87e62086f55faf06071bae9d8ee3)
- Set a default timezone (UTC) [`5b1a7de`](https://github.com/Cecilapp/Cecil/commit/5b1a7defc6244b2aed49454b743ae24b43f4ba3f)

#### 1.0.0-alpha.1

> 20 October 2013

- Namespaces [`a8a685a`](https://github.com/Cecilapp/Cecil/commit/a8a685ade319cbc58341e142d3c7de7306059c9f)
- Auto detect text files and perform LF normalization [`f854ec5`](https://github.com/Cecilapp/Cecil/commit/f854ec569a4cc384c7798f9c846902a306f4acc3)
- Revamp arguments/options/flags handling [`4c089e0`](https://github.com/Cecilapp/Cecil/commit/4c089e0eb0619dd728f24e1421ecf693721cc2c8)
- Big code refactoring to gain in scalability [`a4a5805`](https://github.com/Cecilapp/Cecil/commit/a4a5805cc7c0f08c630d1b3176f45f7083b20e31)
- Code cleaning + errors catching [`0fa45e8`](https://github.com/Cecilapp/Cecil/commit/0fa45e8a63ca08574f2c5843016753519ebd5cf4)
- Revamp generate method + introduce pagination [`7704f73`](https://github.com/Cecilapp/Cecil/commit/7704f73bbafbacd8489526b1bc4afd766f54c861)
- Move Twitter Bootstrap to a default plugin. [`e58423b`](https://github.com/Cecilapp/Cecil/commit/e58423b9dd4ea9fcfce7650e49539350c074c81d)
- Code refactoring [`08ce889`](https://github.com/Cecilapp/Cecil/commit/08ce88997fbfce32b88048d2bc242e8807f0d637)
- Changes on plugins loading process [`da9ea6b`](https://github.com/Cecilapp/Cecil/commit/da9ea6b9fa707fccdc71ef047c19337cb5c1dd48)
- Cleaning code, and more... [`a12ee23`](https://github.com/Cecilapp/Cecil/commit/a12ee23d8736826dcb981d330a50a1e8a8032c7c)
- First Zend\Console  tests [`6ab57ae`](https://github.com/Cecilapp/Cecil/commit/6ab57ae168555237251807ec5882ea3d2041a291)
- PHP 5.4+ required, code cleaning [`ca28cee`](https://github.com/Cecilapp/Cecil/commit/ca28cee91a57044e3d45c7ea3665aa1096a9ccc1)
- Cleaning code + serve option works [`ffa2134`](https://github.com/Cecilapp/Cecil/commit/ffa21341950297bb32c40e48d0474209bb1a48a8)
- Revamps autoloading and first generating test [`58cd48b`](https://github.com/Cecilapp/Cecil/commit/58cd48bcc72baa7636ffdd0520d26c2847130537)
- Delete posts, add pages collection [`4da8391`](https://github.com/Cecilapp/Cecil/commit/4da8391c4896ad4b2cde5a1cf9d49957e134a482)
- Load config.ini + deploy option + copy assets [`2e48307`](https://github.com/Cecilapp/Cecil/commit/2e48307b1164684b505a5fc2a2bd00d9566e3261)
- Update README.md [`8e8855e`](https://github.com/Cecilapp/Cecil/commit/8e8855e953a1d08d78c0a6dc493833e038e677ec)
- Changes default layout building and MD parsing [`aa2030c`](https://github.com/Cecilapp/Cecil/commit/aa2030c0d53db620ad930b419cf4f867802576f9)
- Code cleaning and plugin system improvment [`bb45e13`](https://github.com/Cecilapp/Cecil/commit/bb45e13ad5b16a921baeab4c0abe1430949c49f8)
- PHPoole API in progress [`82e2c49`](https://github.com/Cecilapp/Cecil/commit/82e2c495a176474d531430b7bcfb8a985bf4e52a)
- Update README.md [`842b9a2`](https://github.com/Cecilapp/Cecil/commit/842b9a2d6876835161d1af286cb7ba50b6a24d31)
- Try to implement plugin system (based on events) [`7fa81fc`](https://github.com/Cecilapp/Cecil/commit/7fa81fc4ffddbbfef77379f75a0cc72fd18e5d5c)
- Fixes the deploy option + some improvements [`e80126c`](https://github.com/Cecilapp/Cecil/commit/e80126cc2aca1cd5eacd924566ea0cdca11210be)
- Enhances console messages and cURL errors handling [`e639d0e`](https://github.com/Cecilapp/Cecil/commit/e639d0e7ab0dd7e0d20bf6d4cc677d2cbb9d64da)
- Adds a menu system, refactors generate process [`defb27b`](https://github.com/Cecilapp/Cecil/commit/defb27bdb70a85fc660f5009dd61a363fd4a4af0)
- Markdown support + content front matter test [`4c5cdd6`](https://github.com/Cecilapp/Cecil/commit/4c5cdd69b92b2b4ec15de8fb81343ad9243ffc53)
- Try Twitter Bootstrap as default layout [`227044b`](https://github.com/Cecilapp/Cecil/commit/227044b48778154c5eaadddcd67e1c4780f224c5)
- Update README.md [`afd029e`](https://github.com/Cecilapp/Cecil/commit/afd029ed83c401cd4ca1d02e9676dac1cd812aa3)
- Update README.md [`02cf759`](https://github.com/Cecilapp/Cecil/commit/02cf759e9da991f017eecdb4ebdf42506529e200)
- Update README.md [`0e9ad3f`](https://github.com/Cecilapp/Cecil/commit/0e9ad3ffe6246f8834632745f33da63664d89315)
- Try to implement "nav" menu [`bf5c632`](https://github.com/Cecilapp/Cecil/commit/bf5c632c7de43079cff9bbd4d1372ed2d337455a)
- List pages as tree, sort nav menu [`5dd63d7`](https://github.com/Cecilapp/Cecil/commit/5dd63d7c2b510f822d875fa4b19b36f5c527c999)
- Try Zend Console write line [`c74cca9`](https://github.com/Cecilapp/Cecil/commit/c74cca9a2b3011c21634e9d0964f536ed6c5e347)
- Update README.md [`dd918b7`](https://github.com/Cecilapp/Cecil/commit/dd918b7b86b4ca08445f9242ab50f3e394cb6a02)
- PHP built-in server router test [`a103266`](https://github.com/Cecilapp/Cecil/commit/a1032662226f5852e9d4aceb819e402042320a5d)
- Fixe namespaces problems and plugins loading [`baeeb5e`](https://github.com/Cecilapp/Cecil/commit/baeeb5e6b3c44bc43a927f1d67af227eb0856ae4)
- Option to list content pages [`ff977a4`](https://github.com/Cecilapp/Cecil/commit/ff977a4b4955e318ffaae6a1c74b9b222333cf38)
- Update README.md [`6231748`](https://github.com/Cecilapp/Cecil/commit/62317482bb65a90955d18278548bf31025de61e8)
- Update README.md [`902a2e5`](https://github.com/Cecilapp/Cecil/commit/902a2e59c1bdf4f756e80cb90d9a6cc76cec2142)
- Delete Zend Loader dependencies [`752a295`](https://github.com/Cecilapp/Cecil/commit/752a295fac031afd04403ffad8ee905d6048a2ad)
- Update README.md [`d0b0460`](https://github.com/Cecilapp/Cecil/commit/d0b04605d3f80f5b541ab4c106561f5036f9fa75)
- Cleaning code and default layout [`26b5a12`](https://github.com/Cecilapp/Cecil/commit/26b5a12ad8faa942165c87f5a9e8ed66c46f0419)
- Update README.md [`e9ae175`](https://github.com/Cecilapp/Cecil/commit/e9ae1755af6a768d6772f4348479ed2b81c45dbd)
- PHP built-in server POC (on Windows) [`05dfa1a`](https://github.com/Cecilapp/Cecil/commit/05dfa1a0a3bf137ab2b20558d9c9501bc7c3b173)
- Some fixes [`90140b7`](https://github.com/Cecilapp/Cecil/commit/90140b791d64de0e314afcdd8c60b657e92836fa)
- Support file tree in content/pages [`79394b5`](https://github.com/Cecilapp/Cecil/commit/79394b571d73da6644e2262ee731638377314863)
- New getPages method [`8b00c6a`](https://github.com/Cecilapp/Cecil/commit/8b00c6a387b583d84ad8a482aa6a86f5aef32ea0)
- Initial commit [`d599875`](https://github.com/Cecilapp/Cecil/commit/d59987540dd507160f49f69e68dbcc0396c72836)
- Some OOP! :-P [`8827ede`](https://github.com/Cecilapp/Cecil/commit/8827ede3a734fc9767dc6b7364a0457778c3a799)
- Create composer.json [`9567323`](https://github.com/Cecilapp/Cecil/commit/956732338a0144dc1e4dc24b214b22e06369fa4c)
- Update README.md [`461568c`](https://github.com/Cecilapp/Cecil/commit/461568ce7ecf3c95794014bd5319de1eb45aa460)
- Update README.md [`3a88024`](https://github.com/Cecilapp/Cecil/commit/3a880245e771ffc2523699408287fa54dcca8b43)
- Fixe config function [`5d86c7d`](https://github.com/Cecilapp/Cecil/commit/5d86c7d3db2cd83426a49be456094c3954908087)
- Update README.md [`59f3630`](https://github.com/Cecilapp/Cecil/commit/59f3630c9e6294cbf9c78c4b7dab6a9acdb3c3c2)
- Update composer.lock [`b2d1589`](https://github.com/Cecilapp/Cecil/commit/b2d15896faa34d943a634507867eddd19221f89b)
- Minors changes [`05b6219`](https://github.com/Cecilapp/Cecil/commit/05b621906024c73e3f4c94ce4e3205a9fcbc35de)
- Introduce content "source" option [`0d8457a`](https://github.com/Cecilapp/Cecil/commit/0d8457aff8b163d5256629f2913a30af4856f572)
- Some little fixes [`5a0916c`](https://github.com/Cecilapp/Cecil/commit/5a0916c83dddb4dcaaeafae890363f92ea9d8f22)
- Update README.md [`73bcc4d`](https://github.com/Cecilapp/Cecil/commit/73bcc4d2772afeeccdc7f13b0a998c5fe30e4a21)
- Update README.md [`38f8059`](https://github.com/Cecilapp/Cecil/commit/38f805978c5528dd7f5780dba79a9ab1ba17d053)
- Update README.md [`3d1a1b2`](https://github.com/Cecilapp/Cecil/commit/3d1a1b26b448b69ccdc9bdc10fc73805e388948c)
- Update composer.lock [`a89b439`](https://github.com/Cecilapp/Cecil/commit/a89b4396a08107b26e3abb183fec6e737bbfaa28)
- Update README.md [`31faa0d`](https://github.com/Cecilapp/Cecil/commit/31faa0dd82f1aec1d8bdd46ce6d90bc33913ff82)
- Adds base_url in Mardown predefs urls [`0695566`](https://github.com/Cecilapp/Cecil/commit/0695566370016040b6d9090b2a8e637396a31365)
- Update .gitignore [`91f0300`](https://github.com/Cecilapp/Cecil/commit/91f0300678b27a69286a08ce41aa36bc3870fdcb)
- Fixe config merging and assets dir copy [`7601101`](https://github.com/Cecilapp/Cecil/commit/760110121d4e542e717caa9ee9980692aa630d44)
- Fixes default layout [`67504f7`](https://github.com/Cecilapp/Cecil/commit/67504f76dd0fcfe6039ed7dcadfbe6796295915d)
- Update README.md [`01a0dba`](https://github.com/Cecilapp/Cecil/commit/01a0dbabe4b1a0d106d29d9c8757b16a64f2d41d)
- Update README.md [`85db076`](https://github.com/Cecilapp/Cecil/commit/85db076eab181941a7f1278ef31ec079d7800266)
- Update README.md [`60fc3fd`](https://github.com/Cecilapp/Cecil/commit/60fc3fd5cfdca0dadbf1a479e93ff2f04ed2dba7)
- Update README.md [`8c3787a`](https://github.com/Cecilapp/Cecil/commit/8c3787ae6a3dc4956b811b30bb36297d913013ed)
- Update README.md [`40ee29c`](https://github.com/Cecilapp/Cecil/commit/40ee29cbc6d136375ef0da885f2ccd23c2516ab4)
- Update README.md [`9a65596`](https://github.com/Cecilapp/Cecil/commit/9a655966e74e2f766b14c784320944e462e65773)
- Update composer.json [`3beeb83`](https://github.com/Cecilapp/Cecil/commit/3beeb83bdff923fb872c98e0746973c30f1b223b)
- Update README.md [`f2da493`](https://github.com/Cecilapp/Cecil/commit/f2da4932560b7ed52252f43b862bb7104a7c9165)
- Update README.md [`80b4e1c`](https://github.com/Cecilapp/Cecil/commit/80b4e1c7e2248fbcbeccaad027e920990e14ade2)
- Update README.md [`5c66604`](https://github.com/Cecilapp/Cecil/commit/5c6660453a7a17ed69f0166b9824992990498c4f)
- Exclude websites/* from repo [`dab3194`](https://github.com/Cecilapp/Cecil/commit/dab3194562ad9f1d07fa1a02d2a118b28edcaec4)
