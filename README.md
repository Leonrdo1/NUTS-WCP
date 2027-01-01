# NUTS WCP — Website Control Panel

[English](README.md) · [Русский](README.ru.md) · [简体中文](README.zh-CN.md)

**A modern website management layer for WordPress, built for site owners, content teams, developers and web agencies.**

NUTS WCP (NUTS ПУС) is an open-source WordPress plugin developed by [NUTS.studio](https://nuts.studio). It consolidates everyday website administration into a dedicated workspace while retaining the standard WordPress core, authentication, user roles, REST API, themes and update mechanism. It is not a fork or a replacement for the WordPress core.

**Current documented version:** 1.9.0 · **License:** GPL-2.0-or-later · **Requirements:** WordPress 6.6+, PHP 8.0+

[Download releases](https://github.com/Leonrdo1/NUTS-WCP/releases) · [Changelog](CHANGELOG.md) · [Report an issue](https://github.com/Leonrdo1/NUTS-WCP/issues)

## Why NUTS WCP?

Managing a WordPress website often involves navigating numerous settings, plugins and screens. NUTS WCP aims to simplify this workflow, bring common tools into one interface and make technical settings easier to separate from daily content management.

- A unified workspace for content, design and site administration.
- Two interface modes: **User** for daily work and **Developer** for technical tools.
- Built-in utilities that can reduce the need for separate plugins in supported workflows.
- Standard WordPress functionality remains accessible, including the native admin interface.
- Self-hosted installation: the plugin runs within your WordPress site.

## Features

| Area | Available capabilities |
| --- | --- |
| Dashboard | Website overview, counters, events, feedback and launch checklist |
| Content | Pages, draft creation, renaming, access to standard editors and media library |
| Catalog | Products, services, offer bundles and custom catalog sections with categories |
| Site settings | Site identity, homepage, comments, contact details and favicon |
| Appearance | Admin color palette, design-system examples and links to native theme editors |
| SEO | Basic titles and meta descriptions for the homepage and content |
| Redirects | Management of HTTP 301, 302, 307 and 308 redirects |
| Maintenance | A configurable HTTP 503 maintenance page for guests |
| Feedback | Feedback form, submission log and email copy |
| Media tools | File replacement, potentially unused image list and local user avatars |
| Access | Custom login route at `/cabinet/`, native WordPress roles and permissions |
| Administration | Settings export/import, diagnostics, limited error log, notifications |
| Deployment | Generator for a single-file starter installation on an empty hosting environment |
| Updates | GitHub Releases integration through the native WordPress update mechanism |

Contact information can be displayed via `[nuts_contacts]`; the feedback form uses `[nuts_form]`.

## Installation

1. Back up your website files and database. Test on a staging installation first.
2. Download the latest plugin archive `NUTS-PUS-Nx.y.z.zip` from [Releases](https://github.com/Leonrdo1/NUTS-WCP/releases).
3. Open **Plugins → Add New → Upload Plugin** in WordPress, upload the plugin ZIP and activate it.
4. Open `/wp-admin/admin.php?page=nuts-cms`. Use your existing WordPress account.
5. The custom user login page is available at `/cabinet/`. Verify login, permissions, the native admin interface and the public site before production deployment.

Alternatively, extract the `nuts-admin/` folder into `wp-content/plugins/` and activate it normally. Keep your existing theme and content. Do not upload a distribution bundle containing multiple components as a plugin.

## Updates

Go to the panel's administration/update section to check for releases. Automatic plugin updates can be enabled using the existing WordPress update mechanism. Hosting permissions, network access and scheduled tasks must support updates. Back up before upgrades; automatic rollback is not provided.

## Architecture

The plugin lives in `nuts-admin/` and uses PHP and JavaScript. It uses WordPress's own React integration (`wp.element`) and `wp.apiFetch`; its JavaScript does not require a separate npm build. The custom REST namespace is `nuts/v1`. Standard WordPress screens can be embedded in a same-origin frame; the native admin interface stays available.

| Path | Responsibility |
| --- | --- |
| `nuts-admin/nuts-admin.php` | Bootstrap, configuration, admin entry point and module registration |
| `nuts-admin/includes/` | PHP modules: catalog, settings, authentication, media, SEO, updates and others |
| `nuts-admin/assets/` | JavaScript workspace, styles, icons and interface resources |

The design preserves native authentication and capability checks rather than relying on hiding screens. The User/Developer switch is an interface preference, not a permission boundary.

## Compatibility and current scope

- WordPress core files are not modified; existing themes and plugins are not intentionally overwritten.
- The built-in catalog is not a full e-commerce system: checkout, payment and order processing are not included. WooCommerce is handled separately when installed.
- Some third-party admin screens may need adaptation; universal plugin/hosting compatibility has not been established.
- The visual page builder, Figma import, block collections and connectors are not part of the current release.
- Diagnostics depend on available server data. Notifications are not a full monitoring system.
- There is no built-in automated backup, rollback or guaranteed post-update verification.

## Development and contribution

Keep changes in the plugin, not WordPress core or third-party files. Maintain native permission checks, REST nonces, input validation and output escaping. Preserve the `nuts-admin` slug and keep the plugin header version and `NutsCMS\VERSION` in sync.

For bug reports, provide WordPress/PHP versions, reproduction steps and expected versus actual behavior, without passwords, tokens or personal data. Pull requests should be focused and include relevant tests or manual verification steps.

See [CONTRIBUTING.md](CONTRIBUTING.md) and [CHANGELOG.md](CHANGELOG.md).

## License

NUTS WCP is declared GPL-2.0-or-later in the plugin header. See [LICENSE](LICENSE) for GPL version 2. WordPress and third-party components retain their applicable licenses.

## Links

- Repository: [Leonrdo1/NUTS-WCP](https://github.com/Leonrdo1/NUTS-WCP)
- Studio: [NUTS.studio](https://nuts.studio)

NUTS WCP is an independent project and is not an official WordPress product.
