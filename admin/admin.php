<?php
/**
 * Admin
 *
 * @package wp-fail2ban-addon-gravity-forms
 * @since   1.1.0
 */
namespace com\wp_fail2ban\addons\GravityForms;

use function org\lecklider\charles\wordpress\wp_fail2ban\add_wpf2b_addon_page;
use function org\lecklider\charles\wordpress\wp_fail2ban\wf_fs;

defined('ABSPATH') or exit;

/**
 * Hook: admin_menu
 *
 * @since   1.2.0   Refactor to support WPf2b/4.3.4
 * @since   1.1.0
 *
 * @return  void
 */
function admin_menu()
{
    if (!wf_fs()->is_activation_mode() && (!is_multisite() || is_network_admin())) {
        $title  = 'Gravity Forms';
        $slug   = 'wp-fail2ban_addon_gravityforms';

        if (function_exists(WP_FAIL2BAN_NS.'\add_wpf2b_addon_page')) {
            $hook = add_wpf2b_addon_page($title, null, $slug, __NAMESPACE__.'\splash');

        } else {
            global $submenu;

            $top_menu = (version_compare(WP_FAIL2BAN_VER_SHORT, '4.3', '>='))
                ? 'wp-fail2ban-menu'
                : 'wp-fail2ban';
            $capability = (is_multisite())
                ? 'manage_network_options'
                : 'manage_options';

            foreach ($submenu as $id => &$menu) {
                if (isset($menu[0]) && $menu[0][2] == $top_menu) {
                    $pricing = array_pop($menu);

                    $hook = add_submenu_page($top_menu, $title, ' - '.$title, $capability, $slug, __NAMESPACE__.'\splash');

                    $menu[] = $pricing;

                    break;
                }
            }
        }

        if ($hook) {
            add_action("load-$hook", function () {
                require_once __DIR__.'/splash.php';
            });
        }
    }
}
add_action('admin_menu', __NAMESPACE__.'\admin_menu', PHP_INT_MAX);
add_action('network_admin_menu', __NAMESPACE__.'\admin_menu', PHP_INT_MAX);

