<?php declare(strict_types=1);
/**
 * WPf2b 4.x / 5.x parent port
 *
 * @package wp-fail2ban-addon-gravity-forms
 * @since   3.0.0
 */

namespace WP_fail2ban\Addon\GravityForms\wpf2b\legacy;

use WP_fail2ban\Addon\GravityForms\wpf2b\PortInterface;

use function org\lecklider\charles\wordpress\wp_fail2ban\add_wpf2b_addon_page;
use function org\lecklider\charles\wordpress\wp_fail2ban\readme;

defined('ABSPATH') or exit; // @codeCoverageIgnore


/**
 * @since  3.0.0
 */
class Port implements PortInterface
{
    /**
     * {@inheritDoc}
     */
    public function readme(string $verShort, string $path): void
    {
        if (\function_exists('org\\lecklider\\charles\\wordpress\\wp_fail2ban\\readme')) {
            readme($verShort, $path);
        }
    }

    /**
     * {@inheritDoc}
     */
    public function addAddonPage(string $page_title, ?string $capability, string $menu_slug, $function)
    {
        if (!\function_exists('org\\lecklider\\charles\\wordpress\\wp_fail2ban\\add_wpf2b_addon_page')) {
            return false;
        }

        return add_wpf2b_addon_page($page_title, $capability, $menu_slug, $function);
    }

    /**
     * {@inheritDoc}
     */
    public function settingsTabsFilter(): string
    {
        return 'org\\lecklider\\charles\\wordpress\\wp_fail2ban\\settings.tabs';
    }

    /**
     * {@inheritDoc}
     */
    public function createSettingsTab(): void
    {
        // No Quick Start / settings tab before parent 6.3.
    }

    /**
     * {@inheritDoc}
     */
    public function supportsQuickStartCard(): bool
    {
        return false;
    }

    /**
     * {@inheritDoc}
     */
    public function supportsSettingsTab(): bool
    {
        return false;
    }
}
