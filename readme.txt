=== WP fail2ban Add-on for Gravity Forms ===
Contributors: invisnet
Author URI: https://invis.net/?utm_source=wordpress.org&utm_medium=readme&utm_campaign=wp-fail2ban-addon-gravity-forms-3.0.0
Plugin URI: https://addons.wp-fail2ban.com/gravity-forms/?utm_source=wordpress.org&utm_medium=readme&utm_campaign=wp-fail2ban-addon-gravity-forms-3.0.0
Tags: fail2ban, security, spam, gravity forms
Requires at least: 4.9
Tested up to: 7.1
Stable tag: 3.0.0
Requires PHP: 7.4
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Stop the spammer, not just the spam. Connect Gravity Forms to WP fail2ban and let your server firewall block repeat offenders.

== Description ==

Gravity Forms uses built-in and third-party spam detection to identify unwanted submissions.

This add-on logs those submissions through [*WP fail2ban*](https://wordpress.org/plugins/wp-fail2ban/), allowing fail2ban to identify repeat offenders and block them at the firewall. A dedicated filter is included.

With WP fail2ban 6.3 or later, the integration can be enabled or disabled through Quick Start or Settings. A PHP constant can lock that choice.

== Installation ==

1. Ensure [*WP fail2ban*](https://wordpress.org/plugins/wp-fail2ban/) is installed.
1. Install via the Plugin Directory, or upload to your plugins directory.
1. Activate the plugin through the 'Plugins' menu in WordPress.
1. Add `wordpress-gravityforms-extra.conf` to your `fail2ban` configuration.

= WP-CLI =

WP fail2ban can be managed from the command line with `wp‑fail2ban‑cli`.

If you use WP-CLI to manage WordPress, see the [WP fail2ban WP-CLI documentation](https://docs.wp-fail2ban.com/en/3.0/operating/wp-cli.html) for installation and available commands.

== Changelog ==

= 3.0.0 =
* Update compatibility with WP fail2ban 4.x, 5.x, and 6.x.
* Add an enable/disable switch to Quick Start and Settings (WP fail2ban 6.3+).
* Add WP-CLI support (requires WP fail2ban 5.6+ or 6.3+).
* Add [Canonical release](https://github.com/wp-fail2ban/addon-gf).

= 2.0.0 =
* Update support links.
* Compatibility changes for upcoming `WPf2b` release.

= 1.3.1 =
* Fix type error with 4.4.0 (h/t @Clemens).

= 1.3.0 =
* Compatibility changes for latest `WPf2b` release.
* Bump minimum PHP version to 7.4.

= 1.2.0 =
* Compatibility changes for upcoming `WPf2b` release.

= 1.1.0 =
* Bump minimum PHP version to 7.3.
* Multisite: change to network-only activation.
* Complete refactoring.

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 3.0.0 =
Feature release. You must update your `fail2ban` filters if you have enabled "Inline Host" in `WPf2b`.

= 2.0.0 =
Compatibility release. You do not need to update your `fail2ban` filters.

= 1.3.1 =
Important (not security) bug-fix release. You do not need to update your `fail2ban` filters.

= 1.3.0 =
Compatibility release; requires *WP fail2ban* **4.4.0** or later. You do not need to update your `fail2ban` filters.

= 1.2.0 =
Compatibility release. You do not need to update your `fail2ban` filters.

= 1.1.0 =
You will need to re-activate the plugin after upgrading. You do not need to update your `fail2ban` filters.

