<?php declare(strict_types=1);
/**
 * Gravity Forms settings tab
 *
 * @package wp-fail2ban-addon-gravity-forms
 * @since   3.0.0
 */

namespace WP_fail2ban\Addon\GravityForms\wpf2b\v6\admin\settings;

use WP_fail2ban\Addon\GravityForms\lib\Enablement;
use WP_fail2ban\Plugin\admin\settings\TabBase;

defined('ABSPATH') or exit; // @codeCoverageIgnore


/**
 * One-field settings tab for the advanced UI.
 *
 * @template TSanitizeInput of array|null
 * @extends TabBase<TSanitizeInput>
 *
 * @since  3.0.0
 */
class TabGravityForms extends TabBase
{
    use autogen\TabGravityFormsTrait;

    /**
     * {@inheritDoc}
     */
    protected const HELP_LINK_SUPPORT = 'https://wp-fail2ban.com/support/';

    /**
     * Help sidebar reference link.
     *
     * @since  3.0.0
     * @throws void
     * @return string
     */
    protected function helpLinkReference(): string
    {
        return autogen\Linker::DOCS_LINK_BASE;
    }

    /**
     * Field: Enabled
     *
     * Posts the add-on option directly so the free edition can save it.
     *
     * @since  3.0.0
     * @throws void
     * @return void
     */
    public function field_enabled(): void
    {
        $option = WP_FAIL2BAN_ADDON_GRAVITY_FORMS_OPTION_ENABLED;
        $locked = Enablement::isLocked();
        printf(
            '<input type="hidden" name="%1$s" value="0">'.
            '<label><input class="wppd-ui-toggle" type="checkbox" name="%1$s" id="%1$s" value="1" %2$s %3$s> %4$s</label>',
            esc_attr($option),
            checked(Enablement::isEnabled(), true, false),
            disabled($locked, true, false),
            esc_html__('Log Gravity Forms spam submissions through WP fail2ban', 'wp-fail2ban-addon-gravity-forms')
        );
        if ($locked) {
            printf(
                '<p class="description">%s</p>',
                esc_html__('This control is locked by WP_FAIL2BAN_ADDON_GRAVITY_FORMS_ENABLED in wp-config.php.', 'wp-fail2ban-addon-gravity-forms')
            );
        }
    }
}
