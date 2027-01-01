# Contributing to NUTS WCP

Thank you for your interest in improving NUTS WCP! Issues and focused pull requests are welcome.

## Report issues

Use [GitHub Issues](https://github.com/Leonrdo1/NUTS-WCP/issues) for ordinary bugs and feature requests. Include the plugin, WordPress and PHP versions, relevant theme/plugin details, reproduction steps and expected/actual behavior. Please remove credentials, tokens, private URLs, personal data and production database contents.

For security vulnerabilities, use GitHub's private vulnerability reporting if available; otherwise contact the maintainer privately through the studio's official contact channel: https://nuts.studio. Avoid publishing exploit details or sensitive information in public issues.

## Development

- Use a staging WordPress installation with WordPress 6.6+ and PHP 8.0+.
- Keep changes inside `nuts-admin/`. Never modify WordPress core or third-party files.
- Keep the plugin slug and standard update mechanism intact.
- Enforce capabilities and REST permissions; UI visibility is not an authorization check.
- Validate and sanitize input, escape output, and preserve native authentication and nonces.
- Do not overwrite existing content, settings, themes, users or files as part of installation.
- Use WordPress-provided `wp.element` and `wp.apiFetch` rather than bundling React again.
- Keep the PHP plugin header version and `NutsCMS\VERSION` synchronized when changing the executable release version. Documentation-only changes do not require a version bump.

## Verification

Run syntax checks on modified PHP and JavaScript files. Test the affected workflow on staging. For changes to authorization, updates, or installation, verify administrator/editor access, native admin access, login/logout, public site behavior and preservation of existing data. Include results and known limitations in your pull request.

## Submitting a change

Create a branch, keep the scope focused, update relevant documentation and describe the motivation and testing. Do not claim compatibility or security guarantees without evidence.

Source code contributions should be compatible with the project's declared GPL-2.0-or-later license. Respect third-party licenses and do not submit material you lack permission to contribute.
