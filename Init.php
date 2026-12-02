<?php
/**
 * Init
 *
 * @package wp-fail2ban-addon-gravity-forms
 * @since   1.0.0
 */
declare(strict_types=1);

namespace WP_fail2ban\Addon\GravityForms;

use WP_fail2ban\Addon\GravityForms\admin\Admin;
use WP_fail2ban\Addon\GravityForms\lib\Enablement;
use WP_fail2ban\Addon\GravityForms\lib\SingletonTrait;

defined('ABSPATH') or exit; // @codeCoverageIgnore


/**
 * Shared addon lifecycle.
 *
 * @since  3.0.0
 */
class Init implements InitInterface
{
    use SingletonTrait;

    /**
     * Hook: plugins_loaded (priority 7)
     *
     * @since  3.0.0
     *
     * @throws void
     * @return void
     */
    public function plugins_loaded__early(): void
    {
        // CLI tree + Quick Start toggle: WP-CLI and a 6.x parent with shared Enabled.
        // 5.5 / 5.6 have no Quick Start and must not load the thin Enabled class.
        if (class_exists('WP_CLI', false) &&
            class_exists(\WP_fail2ban\Plugin\lib\Enabled::class)
        ) {
            add_action('cli_init', static function (): void {
                require_once __DIR__.'/cli/register.php';
            });
        }

        add_action('plugins_loaded', [$this, 'plugins_loaded']);
        add_action('init', [$this, 'init']);
    }

    /**
     * Hook: plugins_loaded
     *
     * Register spam hooks only while the add-on is enabled. Without the shared
     * switch the add-on stays on unless its constant is defined and false.
     * Admin stays available either way so the switch can be turned back on.
     *
     * @since  3.0.0
     *
     * @throws void
     * @return void
     */
    public function plugins_loaded(): void
    {
        if ($this->isRuntimeEnabled()) {
            add_action('wp_fail2ban_register', __NAMESPACE__.'\\wp_fail2ban_register_plugin');
            add_action('gform_entry_created', __NAMESPACE__.'\\gform_entry_created', 999, 2);
        }
    }

    /**
     * Whether spam / message hooks should run.
     *
     * @since  3.0.0
     *
     * @throws void
     * @return bool
     */
    protected function isRuntimeEnabled(): bool
    {
        return Enablement::isEnabled();
    }

    /**
     * Hook: init
     *
     * @since  3.0.0
     *
     * @throws void
     * @return void
     */
    public function init(): void
    {
        if (is_admin()) {
            Admin::getInstance();
        }
    }
}
