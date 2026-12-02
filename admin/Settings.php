<?php
/**
 * Admin settings registration
 *
 * @package wp-fail2ban-addon-gravity-forms
 * @since   3.0.0
 */
declare(strict_types=1);

namespace WP_fail2ban\Addon\GravityForms\admin;

use WP_fail2ban\Addon\GravityForms\lib\Enablement;
use WP_fail2ban\Addon\GravityForms\lib\SingletonTrait;
use WP_fail2ban\Addon\GravityForms\wpf2b\Port;

defined('ABSPATH') or exit; // @codeCoverageIgnore


/**
 * @since  3.0.0
 */
class Settings
{
    use SingletonTrait;

    /**
     * {@inheritDoc}
     */
    protected function initialize(): void
    {
        // Shared Enabled exists on 6.x only. 5.5 / 5.6 must not load the thin class.
        if (Enablement::parentSwitchExists()) {
            add_action('admin_init', [Enablement::class, 'registerSetting']);
        }

        $port = Port::tryGet();
        if (null !== $port && $port->supportsSettingsTab()) {
            add_filter('wp_fail2ban_init_tabs', [$this, 'init_tabs']);
            add_filter($port->settingsTabsFilter(), [$this, 'settings'], 100);
        }
    }

    /**
     * Init tabs
     *
     * @since  3.0.0
     *
     * @param  bool $init
     * @throws void
     * @return bool
     */
    public function init_tabs(bool $init): bool
    {
        $port = Port::tryGet();
        if (null !== $port) {
            $port->createSettingsTab();
        }

        return $init;
    }

    /**
     * Append this add-on's tab slug.
     *
     * @since  3.0.0
     *
     * @param  list<string> $tabs
     * @throws void
     * @return list<string>
     */
    public function settings(array $tabs): array
    {
        $tabs[] = 'addon-gravity-forms';

        return $tabs;
    }
}
