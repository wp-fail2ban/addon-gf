<?php
/**
 * Register Gravity Forms CLI hooks.
 *
 * Loaded only from the early-boot `cli_init` callback when WP_CLI exists.
 *
 * @package wp-fail2ban-addon-gravity-forms/cli
 * @since   3.0.0
 */
declare(strict_types=1);

namespace WP_fail2ban\Addon\GravityForms\cli;

defined('ABSPATH') or defined('WP_CLI') or exit; // @codeCoverageIgnore

if (!class_exists(QuickStart::class, false)) {
    require_once __DIR__.'/QuickStart.php';
}

add_filter('wp_fail2ban_quickstart_cli_toggles', [QuickStart::class, 'quickstart_cli_toggles']);
