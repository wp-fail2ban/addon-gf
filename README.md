# WP fail2ban Add-on for Gravity Forms

[![Release line](https://img.shields.io/badge/Canonical-3.x-blue?logo=github)](https://github.com/wp-fail2ban/addon-gf/releases)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)](https://docs.wp-fail2ban.com/projects/wp-fail2ban-addon-gravity-forms/en/3.0/installation.html)
[![Composer](https://img.shields.io/badge/Composer-available-885630?logo=composer)](https://packagist.org/packages/wp-fail2ban/addon-gf)
[![License](https://img.shields.io/badge/licence-GPL--3.0--or--later-blue)](https://www.gnu.org/licenses/gpl-3.0.html)
[![Documentation](https://img.shields.io/badge/docs-manual-blue)](https://docs.wp-fail2ban.com/projects/wp-fail2ban-addon-gravity-forms/en/3.0/)

[![Signed tags](https://img.shields.io/badge/git%20tags-GPG%20signed-2e7d32?logo=git&logoColor=white)](https://github.com/wp-fail2ban/addon-gf/tags)
[![Signed archives](https://img.shields.io/badge/release%20archives-GPG%20signed-2e7d32?logo=gnuprivacyguard&logoColor=white)](https://github.com/wp-fail2ban/addon-gf/releases)
[![SBOM](https://img.shields.io/badge/SBOM-included-blue)](assets/bom.json)

Stop the spammer, not just the spam. Connect Gravity Forms to WP fail2ban and let your server firewall block repeat offenders.

This is the release repository for the **Canonical** edition of the Gravity Forms add-on. It requires [WP fail2ban](https://github.com/wp-fail2ban/wp-fail2ban) and Gravity Forms.

## Installation

The Gravity Forms add-on 3.0 requires PHP 7.4 or later and WP fail2ban.

Download the signed archive for the latest stable release from [GitHub Releases](https://github.com/wp-fail2ban/addon-gf/releases) and install it in WordPress, or, for a Composer-managed site:

```sh
composer require wp-fail2ban/addon-gf:^3.0
```

Activate the add-on, install `filters.d/wordpress-gravityforms-extra.conf` into fail2ban's `filter.d/` directory, and configure the corresponding jail.

See the [installation guide](https://docs.wp-fail2ban.com/projects/wp-fail2ban-addon-gravity-forms/en/3.0/installation.html) for full instructions.

## Release integrity

Canonical releases have GPG-signed Git tags and detached GPG signatures for the release archives. The software bill of materials (SBOM) is included in the distribution at [`assets/bom.json`](assets/bom.json).

To verify a Git tag or a downloaded release archive, respectively:

```sh
git verify-tag <tag>
gpg --verify <signature-file> <archive-file>
```

Verify the signing key's fingerprint against a trusted source before relying on a signature.

See [GitHub Releases](https://github.com/wp-fail2ban/addon-gf/releases) for the release archives and their signatures.

## Editions

| Edition | Where to get it |
| --- | --- |
| **Free** | [WordPress Plugin Directory](https://wordpress.org/plugins/wp-fail2ban-addon-gravity-forms/) |
| **Canonical** | [GitHub Releases](https://github.com/wp-fail2ban/addon-gf/releases) / [Composer](https://packagist.org/packages/wp-fail2ban/addon-gf) |

The `master` branch contains the current Canonical release.

## Documentation and support

- [Gravity Forms add-on manual](https://docs.wp-fail2ban.com/projects/wp-fail2ban-addon-gravity-forms/en/3.0/)
- [Release notes and downloads](https://github.com/wp-fail2ban/addon-gf/releases)
- [Website](https://addons.wp-fail2ban.com/gravity-forms/)
- [Support](https://wp-fail2ban.com/support/)

This is the release repository for the Gravity Forms add-on, rather than the development repository. For support, please use the channels listed on the support page.

For reporting security vulnerabilities, see the [security policy](SECURITY.md).

## Licence

WP fail2ban Add-on for Gravity Forms Canonical is licensed under the [GNU General Public License, version 3](https://www.gnu.org/licenses/gpl-3.0.html) or later (GPL-3.0-or-later).
