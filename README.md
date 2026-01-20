```
Howdy stranger, it's been too long. Vanilla has been hard-forked by Lincoln, one of the original developers.
This is not intended as an ongoing effort, but rather as "one last release" to get you by for a while longer.
Every locale, plugin, & theme Lincoln could find is bundled herein, and it is all now under the AGPLv3.
Do NOT update to this version if you run a hosting service, because ALL code that touches it must be released.
Yes, even your cloud-only plugins. I must do the same if I ever use it that way — no more "cloud-only" here.

This release:

* Strips the Higher Logic logos, replacing it with the now-abandoned original Vanilla logo.
* Defaults new installs to the Keystone theme and legacy layouts, bypassing the entire Typescript/SPA stack.
* Strips all references to cloud and fixes a number of errors & notices to make it compatible with modern PHP.

Notes:

* I'm working on getting a bundld release together. Today, Docker install works on localhost as-documented.
* I am happy to accept pull requests. Please no compatibility breaks or major features.
* This bundle is MUCH larger than previously (TONS of cloud cruft + I bundled everything I could find).

Old README, lightly edited, follows.
Stay safe, kindle hope, & organize.
-Linc, MLK day 2026
```

<img src="https://user-images.githubusercontent.com/1770056/51494323-414e8980-1d86-11e9-933c-e647b5ea49f4.png" alt="Vanilla Repo Logo" width=500/>

## Howdy, Stranger!

Vanilla was born out of the desire to create flexible, customizable, and downright entertaining
community solutions. Vanilla has been used to power tens of thousands of community forums around the world
and we couldn't be happier if you've decided to use Vanilla to grow yours.

| Forum                                                                                                         | Rich Editor                                                                                                   | Dashboard                                                                                                     |
| ------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------- |
| ![image](https://user-images.githubusercontent.com/1770056/51584623-2a9e5480-1ea4-11e9-9650-b37b0d6da609.png) | ![image](https://user-images.githubusercontent.com/1770056/51584966-8fa67a00-1ea5-11e9-8fe2-1b110035a025.png) | ![image](https://user-images.githubusercontent.com/1770056/51422470-00cfef80-1b7d-11e9-9d3f-25ada61cecea.png) |

Every community is unique. Vanilla is a finely-crafted platform on which designers and developers
can build a custom-tailored environment that meets your community's particular needs.

## 5 reasons Vanilla is the sweetest forum

1. We've reimagined traditional forums for mass-appeal.
1. Our theming flexibility is second-to-none.
1. Impossibly good integration options with single sign-ons and embedding.
1. The best tools available for community management.
1. Curated features with great plugin options, not the kitchen sink.

## Installation

The current version of Vanilla requires PHP 8.0+ and MySQL 5.7+. The following PHP extensions are also required: cURL, DOM, Fileinfo, GD, intl, JSON, libxml, PDO

-   [Local Installation](https://github.com/prosembler/vanilla-docker)
-   [The Basics of Self Hosting ]()

_Upgrading from an earlier version of Vanilla? See [our upgrade notes]()._

## Changes to Fulltext Indexing

Full-text index support has been disabled by default as of Vanilla 4. To enable full-text index support, add a `FullTextIndexing` key under the `Database` section of your site config and set its value to `true`. **Failure to add this config value will result in full-text indexes being removed from Vanilla's database tables.**

## Contributing

-   Local Development - [Environment](https://github.com/vanilla/vanilla-docker), [Configuration & Debugging](https://docs.vanillaforums.com/developer/tools/environment/) & [Build Tools](https://docs.vanillaforums.com/developer/tools/building-frontend/).
-   [Running Unit tests](https://github.com/vanilla/vanilla/blob/master/tests/README.md).

## Getting Help

-   [File a detailed bug report](https://github.com/vanilla/vanilla/issues/new?template=bug_report.md)

## Building Releases

Vanilla releases are built using [Phing](https://www.phing.info/) to create a pre-built deploy-ready copies of Vanilla. To build these run the following in the root of the repository.

```
./bin/release
```

The following dependencies are all required for building a release.

-   `node`
-   `yarn`
-   `php`
-   `composer`

## License & Legal Stuff

Code committed prior to 2026 is copyright 2009-2021 Vanilla Forums Inc. & 2021-2025 Higher Logic Inc.
Code committed after that date is copyright its respective authors, including newly-added plugins.
Code herein now published under the GNU AGPLv3 (only), as allowed & affirmed by its previous license notice:

> Vanilla Forums is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License
> as published by the Free Software Foundation, either version 2 of the License, or (at your option) any later version.
>
> Vanilla Forums is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY;
> without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
>
> See the GNU General Public License for more details. You should have received a copy of the GNU General Public License
> along with Vanilla Forums.
>
> If not, see <http://www.gnu.org/licenses/>.

Per the terms of the GNU AGPLv3, no code herein may be used in a cloud service without publishing ALL related source code
regardless of whether they are plugins, customizations, hacks, or any other type of code-level connector or change.

## Bonk!

Just kidding, everything's awesome. ![dance](http://images.v-cdn.net/dance.gif)
