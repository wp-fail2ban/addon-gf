<?php declare(strict_types=1);
/**
 * Freemius integration.
 *
 * @package wp-fail2ban-addon-gravity-forms
 * @since   1.1.0
 */
namespace WP_fail2ban\Addon\GravityForms\Freemius;

use WP_fail2ban\Addon\GravityForms\Canonical;
use WP_fail2ban\Addon\GravityForms\Init;
use WP_fail2ban\Addon\GravityForms\InitInterface;
use WP_fail2ban\Addon\GravityForms\wpf2b\Port as PortRegistry;
use WP_fail2ban\Addon\GravityForms\wpf2b\Ports;
use WP_fail2ban\Lib\Activation\VersionTest;

// @codeCoverageIgnoreStart

defined('ABSPATH') or exit;

require_once __DIR__.'/functions.php';

if (! function_exists(__NAMESPACE__.'\\wpf2b_addon_gform_fs')) {
    /**
     * Create a helper function for easy SDK access.
     *
     * @since  1.0.0
     *
     * @return \Freemius|null
     */
    function wpf2b_addon_gform_fs(): ?\Freemius
    {
        global $wpf2b_addon_gform_fs;

        if (! isset($wpf2b_addon_gform_fs)) {
            if (! defined('WP_FS__PRODUCT_3565_MULTISITE')) {
                define('WP_FS__PRODUCT_3565_MULTISITE', true);
            }

            if (file_exists(dirname(__DIR__).'/wp-fail2ban/vendor/freemius/wordpress-sdk/start.php')) {
                require_once dirname(__DIR__).'/wp-fail2ban/vendor/freemius/wordpress-sdk/start.php';
            } elseif (file_exists(dirname(__DIR__).'/wp-fail2ban-premium/vendor/freemius/wordpress-sdk/start.php')) {
                require_once dirname(__DIR__).'/wp-fail2ban-premium/vendor/freemius/wordpress-sdk/start.php';
            } else {
                return null;
            }

            try {
                $wpf2b_addon_gform_fs = fs_dynamic_init([
                    'id'             => '3565',
                    'slug'           => 'wp-fail2ban-addon-gravity-forms',
                    'premium_slug'   => 'wp-fail2ban-addon-gravity-forms-premium',
                    'type'           => 'plugin',
                    'public_key'     => 'pk_8c5d4d69296f78a9827a02d66732b',
                    'is_premium'     => false,
                    'has_paid_plans' => false,
                    'parent'         => [
                        'id'         => '3072',
                        'slug'       => 'wp-fail2ban',
                        'public_key' => 'pk_146d2c2a5bee3b157e43501ef8682',
                        'name'       => 'WP fail2ban',
                    ],
                    'menu'           => [
                        'first-path' => 'admin.php?page=wp-fail2ban_addon_gravityforms',
                        'account'    => false,
                        'support'    => false,
                    ],
                    'is_live'        => true,
                ]);
            } catch (\Freemius_Exception $e) {
                return null;
            }
        }

        return $wpf2b_addon_gform_fs;
    }
}

/**
 * @since  1.0.0
 * @return bool
 */
function wpf2b_addon_gform_fs_is_parent_active_and_loaded(): bool
{
    return function_exists('WP_fail2ban\\Plugin\\Freemius\\wf_fs')
        || function_exists('org\\lecklider\\charles\\wordpress\\wp_fail2ban\\wf_fs');
}

/**
 * @since  1.0.0
 * @return bool
 */
function wpf2b_addon_gform_fs_is_parent_active(): bool
{
    /** @var array<string> */
    $active_plugins = get_option('active_plugins', []);

    if (is_multisite()) {
        /** @var array<string, mixed> */
        $network_active_plugins = get_site_option('active_sitewide_plugins', []);
        $active_plugins         = array_merge($active_plugins, array_keys($network_active_plugins));
    }

    foreach ($active_plugins as $basename) {
        if (0 === strpos($basename, 'wp-fail2ban/')
            || 0 === strpos($basename, 'wp-fail2ban-premium/')
        ) {
            return true;
        }
    }

    return false;
}

/**
 * Install the Port for the loaded parent major, then return Init.
 *
 * @since  3.0.0
 *
 * @throws \RuntimeException
 * @return InitInterface
 */
function get_init_class(): InitInterface
{
    if (!PortRegistry::isInstalled()) {
        Ports::install();
    }

    return Init::getInstance();
}

/**
 * Whether the loaded parent is a supported major.
 *
 * @since  3.0.0
 *
 * @return bool
 */
function wpf2b_addon_gform_parent_supported(): bool
{
    try {
        return Ports::supports(Ports::resolveMajor());
    } catch (\RuntimeException $e) {
        return false;
    }
}

/**
 * Freemius init
 *
 * @since  1.0.0
 *
 * @throws \RuntimeException
 * @return void
 */
function wpf2b_addon_gform_fs_init(): void
{
    if (wpf2b_addon_gform_fs_is_parent_active_and_loaded()) {
        if (!VersionTest::test_row(['4.3.0.9', '4.4.0'], 'Add-on for Gravity Forms', WP_FAIL2BAN_ADDON_GRAVITY_FORMS_FILE)) {
            return;
        }

        if (!wpf2b_addon_gform_parent_supported()) {
            return;
        }

        if (null === ($fs = wpf2b_addon_gform_fs())) {
            return;
        }

        $fs->add_filter('redirect_on_activation', function ($true) {
            assert($true);
            fs_redirect(network_admin_url('admin.php?page=wp-fail2ban_addon_gravityforms'));
        });

        do_action('wpf2b_addon_gform_fs_loaded');

        add_action('plugins_loaded', [get_init_class(), 'plugins_loaded__early'], 7);
    }
}

if (wpf2b_addon_gform_fs_is_parent_active_and_loaded()) {
    wpf2b_addon_gform_fs_init();
} elseif (wpf2b_addon_gform_fs_is_parent_active()) {
    add_action('wf_fs_loaded', __NAMESPACE__.'\\wpf2b_addon_gform_fs_init');
} else {
    wpf2b_addon_gform_fs_init();
}

Canonical::getInstance();

// @codeCoverageIgnoreEnd
