# NUTS WCP — Website Control Panel

[English](README.md) · [Русский](README.ru.md) · [简体中文](README.zh-CN.md)

**English.** NUTS WCP is a WordPress dashboard for small businesses, with built-in tools for service catalogs, SEO, and contact forms.

**Русский.** NUTS WCP — панель управления сайтами на WordPress для малого бизнеса. В неё встроены каталог услуг, SEO-инструменты и формы обратной связи.

**简体中文。** NUTS WCP 是面向小型企业的 WordPress 网站管理面板，内置服务目录、SEO 工具和联系表单。

NUTS WCP (Website Control Panel) is an open-source management layer for WordPress developed by [NUTS.studio](https://nuts.studio). It is designed primarily for small businesses, entrepreneurs, website owners and web agencies that want to work with websites more independently, without having to involve a developer in every everyday task.

Instead of navigating a complex technical dashboard and assembling numerous separate plugins for common tasks, users get a modern, intuitive workspace with built-in catalog management, design and site settings, SEO tools, feedback forms, redirects and other everyday utilities. The project aims to reduce unnecessary functionality and dependencies while keeping the public website lightweight; actual resource usage depends on the installation.

NUTS WCP retains the original WordPress core, its authentication, security mechanisms, user roles, themes, REST API and standard update infrastructure. The plugin extends WordPress rather than replacing or modifying its core.

**Current documented version:** 1.9.0 · **License:** GPL-2.0-or-later · **Requirements:** WordPress 6.6+, PHP 8.0+

[Download releases](https://github.com/Leonrdo1/NUTS-WCP/releases) · [Changelog](CHANGELOG.md) · [Report an issue](https://github.com/Leonrdo1/NUTS-WCP/issues)

## Built for business, not just developers

A business can have its website built by an agency, a developer or with the help of AI tools, and then use NUTS WCP to manage the content independently. The goal is to make the handover from website creation to daily business operations straightforward.

- **User mode:** a focused interface for content managers and business owners, so routine edits do not require navigating engineering settings.
- **Developer mode:** broader administration and technical tools for building, configuring and maintaining the site.
- **WordPress permissions:** access must be configured using native roles and capabilities. The interface switch simplifies navigation; it does not itself grant or restrict permissions.
- **Built-in functionality:** common tools in one place, reducing the need for separate plugins where existing functionality meets the site's requirements.
- **Native updates:** the WordPress core and plugin can receive updates through their standard mechanisms, including eligible security patches automatically when configured. NUTS WCP does not modify the core, helping preserve normal upgrade paths. Backups and staging checks remain important because compatibility cannot be guaranteed.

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

## Security by design

NUTS WCP provides a separate login interface and redirects ordinary requests for the standard WordPress login page to the custom entry point. This changes the default visitor-facing login workflow and can help reduce noise from basic automated scripts that expect a standard interface. Native authentication, password recovery, sessions and role-based permissions are retained.

The project also aims to reduce unnecessary exposure of technical functionality and dependencies. A custom URL alone is not an access-control mechanism or a guarantee against automated attacks; supported native authentication flows remain available. No claim is made that the plugin closes specific vulnerabilities or prevents all attacks without verification. Keep WordPress, plugins and themes updated and use appropriate hosting and account protections.

## Compatibility and current scope

- WordPress core files are not modified; existing themes and plugins are not intentionally overwritten.
- The built-in catalog is not a full e-commerce system: checkout, payment and order processing are not included. WooCommerce is handled separately when installed.
- Some third-party admin screens may need adaptation; universal plugin/hosting compatibility has not been established.
- The visual page builder, Figma import, block collections and connectors are not part of the current release.
- Diagnostics depend on available server data. Notifications are not a full monitoring system.
- There is no built-in automated backup, rollback or guaranteed post-update verification.

## Development roadmap

Future updates are planned to extend NUTS WCP as a business-oriented platform, with additional integrations, more automation and improved workflows for website owners and administrators.

A key direction is making AI-assisted website creation easier to connect with everyday WordPress management, so businesses can build a website with appropriate tools and later maintain content themselves or delegate it to their staff. Additional business-oriented tools, integrations, design capabilities and usability improvements are being considered. These are development goals, not features of version 1.9.0; specific integrations and release dates have not yet been confirmed.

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

