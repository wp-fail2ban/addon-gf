<?php declare(strict_types=1);
/**
 * Addon menu helper
 *
 * @package wp-fail2ban-addon-gravity-forms
 * @since   3.0.0
 */

namespace WP_fail2ban\Addon\GravityForms\admin\menu;

use WP_fail2ban\Addon\GravityForms\wpf2b\Port;

defined('ABSPATH') or exit; // @codeCoverageIgnore


/**
 * @since  3.0.0
 */
class Addon
{
    /**
     * Add a page to the admin menu via the installed port.
     *
     * @since  3.0.0
     *
     * @param  string      $page_title
     * @param  string|null $capability
     * @param  string      $menu_slug
     * @param  callable    $function
     * @throws void
     * @return false|null|string
     */
    public static function add_page(string $page_title, ?string $capability, string $menu_slug, $function)
    {
        $port = Port::tryGet();

        return null === $port
            ? false
            : $port->addAddonPage($page_title, $capability, $menu_slug, $function);
    }
}
