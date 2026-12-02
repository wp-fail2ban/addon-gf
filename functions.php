<?php declare(strict_types=1);
/**
 * Functions
 *
 * @package wp-fail2ban-addon-gravity-forms
 * @since   1.0.0
 */

namespace WP_fail2ban\Addon\GravityForms;

defined('ABSPATH') or exit; // @codeCoverageIgnore


/**
 * Register plugin messages with WP fail2ban
 *
 * @since  1.0.0
 *
 * @throws void
 * @return void
 *
 * @wp-f2b-extra \(WPf2b\+\+/gravityforms\) Spam form submission
 */
function wp_fail2ban_register_plugin(): void
{
    do_action('wp_fail2ban_register_plugin', WP_FAIL2BAN_ADDON_GRAVITY_FORMS_PLUGIN_SLUG, '<b>WPf2b++</b> | Gravity Forms');
    do_action('wp_fail2ban_register_message', WP_FAIL2BAN_ADDON_GRAVITY_FORMS_PLUGIN_SLUG, [
        'slug'        => 'gform_spam',
        'fail'        => 'soft',
        'priority'    => LOG_NOTICE,
        'event_class' => 'Spam',
        'event_desc'  => __('Spam form', 'wp-fail2ban-addon-gravity-forms'),
        'event_id'    => 0x0001,
        'message'     => 'Spam form submission',
        'vars'        => [],
    ]);
}

/**
 * Fired after an entry is created
 *
 * @since  1.0.0
 *
 * @param  array<string, mixed> $lead The Entry object
 * @param  array<string, mixed> $_form The Form object
 * @throws void
 * @return void
 */
function gform_entry_created($lead, $_form): void
{
    unset($_form);

    if (isset($lead['status']) && 'spam' === $lead['status']) {
        try {
            do_action('wp_fail2ban_log_message', WP_FAIL2BAN_ADDON_GRAVITY_FORMS_PLUGIN_SLUG, 'gform_spam', []);
        } catch (\InvalidArgumentException $e) { // @phpstan-ignore catch.neverThrown (parent registrar throws; WP stubs do not)
            // failed to register previously
        }
    }
}
