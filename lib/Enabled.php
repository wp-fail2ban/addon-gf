<?php
/**
 * Enable / disable switch
 *
 * @package wp-fail2ban-addon-gravity-forms
 * @since   3.0.0
 */
declare(strict_types=1);

namespace WP_fail2ban\Addon\GravityForms\lib;

defined('ABSPATH') or exit; // @codeCoverageIgnore

/**
 * Thin Gravity Forms binder for the shared parent enable switch.
 *
 * Lock constant and option key stay here; behaviour lives on the plugin abstract.
 *
 * @since  3.0.0
 */
abstract class Enabled extends \WP_fail2ban\Plugin\lib\Enabled
{
    /**
     * wp-config.php constant that locks the switch.
     *
     * @since  3.0.0
     */
    public const CONSTANT = 'WP_FAIL2BAN_ADDON_GRAVITY_FORMS_ENABLED';

    /**
     * @since  3.0.0
     * @throws void
     */
    public static function optionName(): string
    {
        return WP_FAIL2BAN_ADDON_GRAVITY_FORMS_OPTION_ENABLED;
    }
}
