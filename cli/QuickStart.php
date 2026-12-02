<?php
/**
 * Quick Start CLI toggle registration.
 *
 * @package wp-fail2ban-addon-gravity-forms/cli
 * @since   3.0.0
 */
declare(strict_types=1);

namespace WP_fail2ban\Addon\GravityForms\cli;

use WP_fail2ban\Addon\GravityForms\lib\Enabled;

defined('ABSPATH') or defined('WP_CLI') or exit; // @codeCoverageIgnore

/**
 * Advertise Gravity Forms for `wp fail2ban quickstart`.
 *
 * @since 3.0.0
 *
 * @phpstan-import-type QuickStartCliToggleMapType from \WP_fail2ban\Types\cli\QuickStart
 */
final class QuickStart
{
    /**
     * Register the Gravity Forms Quick Start CLI toggle handler.
     *
     * @since  3.0.0
     *
     * @param  QuickStartCliToggleMapType $handlers
     * @throws void
     * @return QuickStartCliToggleMapType
     */
    public static function quickstart_cli_toggles(array $handlers): array
    {
        $handlers['gravity-forms'] = [
            'enabled_class'   => Enabled::class,
            'option_constant' => 'WP_FAIL2BAN_ADDON_GRAVITY_FORMS_OPTION_ENABLED',
            'title'           => 'Gravity Forms',
        ];

        return $handlers;
    }
}
