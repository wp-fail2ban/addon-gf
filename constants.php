<?php declare(strict_types=1);
/**
 * Constants
 *
 * @package wp-fail2ban-addon-gravity-forms
 * @since   1.1.0
 * 
 * @phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedNamespaceFound -- Namespace predates PCP.
 */

namespace WP_fail2ban\Addon\GravityForms;

defined('ABSPATH') or exit;

// @codeCoverageIgnoreStart

if (!defined('WP_FAIL2BAN_ADDON_GRAVITY_FORMS_VER')) {
    define('WP_FAIL2BAN_ADDON_GRAVITY_FORMS_VER', '3.0.0');
}
if (!defined('WP_FAIL2BAN_ADDON_GRAVITY_FORMS_VER_SHORT')) {
    define('WP_FAIL2BAN_ADDON_GRAVITY_FORMS_VER_SHORT', '3');
}
if (!defined('WP_FAIL2BAN_ADDON_GRAVITY_FORMS_VER_MEDIUM')) {
    define('WP_FAIL2BAN_ADDON_GRAVITY_FORMS_VER_MEDIUM', '3.0');
}
if (!defined('WP_FAIL2BAN_ADDON_GRAVITY_FORMS_DIR')) {
    define('WP_FAIL2BAN_ADDON_GRAVITY_FORMS_DIR', __DIR__);
}
if (!defined('WP_FAIL2BAN_ADDON_GRAVITY_FORMS_FILE')) {
    define('WP_FAIL2BAN_ADDON_GRAVITY_FORMS_FILE', __DIR__.'/addon.php');
}
if (!defined('WP_FAIL2BAN_ADDON_GRAVITY_FORMS_NS')) {
    define('WP_FAIL2BAN_ADDON_GRAVITY_FORMS_NS', __NAMESPACE__);
}
if (!defined('WP_FAIL2BAN_ADDON_GRAVITY_FORMS_PLUGIN_SLUG')) {
    define('WP_FAIL2BAN_ADDON_GRAVITY_FORMS_PLUGIN_SLUG', 'WPf2b++/gravityforms');
}
if (!defined('WP_FAIL2BAN_ADDON_GRAVITY_FORMS_OPTION_ENABLED')) {
    define('WP_FAIL2BAN_ADDON_GRAVITY_FORMS_OPTION_ENABLED', 'wpf2b_addon_gf_enabled');
}

// @codeCoverageIgnoreEnd
