<?php declare(strict_types=1);
/**
 * Gravity Forms QuickStart card
 *
 * @package wp-fail2ban-addon-gravity-forms
 * @since   3.0.0
 */

namespace WP_fail2ban\Addon\GravityForms\wpf2b\v6\admin\settings\cards;

use WP_fail2ban\Addon\GravityForms\lib\Enablement;
use WP_fail2ban\Plugin\admin\settings\cards\AbstractCard;
use WP_fail2ban\Plugin\lib\QuickStart;

defined('ABSPATH') or exit; // @codeCoverageIgnore


/**
 * Toggleable Quick Start card backed by the add-on enable option.
 *
 * @since  3.0.0
 */
class GravityFormsCard extends AbstractCard
{
    /**
     * Whether the input name has been retrieved.
     *
     * @since  3.0.0
     *
     * @var bool
     */
    protected bool $gotInputName = false;

    /**
     * {@inheritDoc}
     *
     * @since  3.0.0
     */
    public function __construct()
    {
        parent::__construct(
            __('Gravity Forms Integration', 'wp-fail2ban-addon-gravity-forms'),
            __('Help fail2ban stop repeat form spammers.', 'wp-fail2ban-addon-gravity-forms'),
            '<p>'.__(
                'When Gravity Forms identifies a spam submission, WP fail2ban logs the source IP. With a matching jail configured, fail2ban can ban repeat offenders.',
                'wp-fail2ban-addon-gravity-forms'
            ).'</p>',
            'gravity-forms'
        );

        if (Enablement::parentSwitchExists()) {
            $this->helpContent = [
                __(
                    'This card turns the add-on on or off. When it is off, the add-on registers no messages and does not hook Gravity Forms.',
                    'wp-fail2ban-addon-gravity-forms'
                ),
                __(
                    'The same control appears on the Gravity Forms settings tab while advanced settings are enabled.',
                    'wp-fail2ban-addon-gravity-forms'
                ),
            ];
        } else {
            $this->helpContent = [
                __(
                    'Gravity Forms logging is on. This version of WP fail2ban locks the Quick Start switch on.',
                    'wp-fail2ban-addon-gravity-forms'
                ),
                __(
                    'Define WP_FAIL2BAN_ADDON_GRAVITY_FORMS_ENABLED as false in wp-config.php to turn the add-on off.',
                    'wp-fail2ban-addon-gravity-forms'
                ),
            ];
        }

        // Match AddonGravityFormsBaseWidget: only recommend when GF is loaded.
        $this->recommended = defined('GF_VERSION');
        $this->checked = Enablement::isEnabled();
        $this->checkboxDisabled = Enablement::isLocked();
    }

    /**
     * {@inheritDoc}
     *
     * @since  3.0.0
     */
    public function isChecked(): bool
    {
        return Enablement::isEnabled();
    }

    /**
     * {@inheritDoc}
     *
     * @since  3.0.0
     */
    public function setChecked(bool $checked): void
    {
        // State comes from the add-on option / constant, not Quick Start storage.
    }

    /**
     * {@inheritDoc}
     *
     * @since  3.0.0
     */
    public function isCheckboxDisabled(): bool
    {
        return !$this->gotInputName || Enablement::isLocked();
    }

    /**
     * Get the name of the input field for the checkbox.
     *
     * @since  3.0.0
     *
     * @throws void
     * @return string
     */
    protected function getInputName(): string
    {
        $this->gotInputName = true;

        return WP_FAIL2BAN_ADDON_GRAVITY_FORMS_OPTION_ENABLED;
    }

    /**
     * {@inheritDoc}
     *
     * @since  3.0.0
     */
    public function render(): void
    {
        echo '<div class="'.esc_attr($this->getCardClass()).'">'."\n";
        $this->renderHeader();
        $this->renderDescription();
        $this->renderFooter();
        echo "</div>\n";
    }

    /**
     * {@inheritDoc}
     *
     * @since  3.0.0
     */
    protected function renderLeftBadge(): void
    {
        echo '<span class="addon">'.esc_html__('Add-on', 'wp-fail2ban-addon-gravity-forms').'</span>';
    }
}
