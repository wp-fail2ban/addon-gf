=== WP fail2ban - Gravity Forms ===
Contributors: invisnet
Donate link: https://paypal.me/invisnet/
Author URI: https://charles.lecklider.org/
Plugin URI: https://wp-fail2ban.com/add-ons/gravity-forms/
Tags: fail2ban, security, spam, gravity forms, brute force, protection, classicpress
Requires at least: 4.9
Tested up to: 5.4
Stable tag: 1.0.2
Requires PHP: 5.3
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Integration with Gravity Forms: log spam form submissions.

== Description ==

No matter how good your anti-spam measures, some will get past. This add-on logs spam form submissions via *WP fail2ban*, and provides a new filter for `fail2ban`.

== Installation ==

1. Ensure [*WP fail2ban*](https://wordpress.org/plugins/wp-fail2ban/) is installed.
1. Install via the Plugin Directory, or upload to your plugins directory.
1. Activate the plugin through the 'Plugins' menu in WordPress.
1. Add `wordpress-gravityforms-extra.conf` to your `fail2ban` configuration.

== Changelog ==

= 1.0.2 =
* Use correct activation landing page.

= 1.0.1 =
* Fix Freemius slug.

= 1.0 =
* Initial release.

== Upgrade Notice ==

= 1.0.2 =
This is a cosmetic bugfix. You do not need to update your filters.

