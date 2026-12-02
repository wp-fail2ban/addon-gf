<?php declare(strict_types=1);
/**
 * WPf2b 6.x parent port
 *
 * @package wp-fail2ban-addon-gravity-forms
 * @since   3.0.0
 */

namespace WP_fail2ban\Addon\GravityForms\wpf2b\v6;

use WP_fail2ban\Addon\GravityForms\wpf2b\PortInterface;
use WP_fail2ban\Addon\GravityForms\wpf2b\v6\admin\settings\TabGravityForms;
use WP_fail2ban\Addon\GravityForms\wpf2b\v6\admin\settings\cards\GravityFormsCard;
use WP_fail2ban\Plugin\admin\lib\about\About;
use WP_fail2ban\Plugin\admin\menu\Addon as MenuAddon;
use WP_fail2ban\Plugin\admin\settings\cards\AbstractCard;
use WP_fail2ban\Plugin\admin\settings\cards\CardInterface;

defined('ABSPATH') or exit; // @codeCoverageIgnore


/**
 * @since  3.0.0
 */
class Port implements PortInterface
{
    /**
     * Register the Quick Start card when the parent is 6.2+.
     *
     * @since  3.0.0
     * @throws void
     */
    public function __construct()
    {
        if (\function_exists('is_admin') && is_admin()
            && \function_exists('add_filter')
            && $this->supportsQuickStartCard()
        ) {
            add_filter('wp_fail2ban_quickstart_cards', [$this, 'registerQuickStartCard']);
        }
    }

    /**
     * Whether a parent version string is at least $minimum.
     *
     * A non-numeric placeholder such as __VERSION__ counts as new enough.
     *
     * @since  3.0.0
     * @throws void
     */
    public static function versionIsAtLeast(string $ver, string $minimum): bool
    {
        if ('' === $ver || 1 !== preg_match('/^[0-9]/', $ver)) {
            return true;
        }

        return version_compare($ver, $minimum, '>=');
    }

    /**
     * Running parent version, or an empty string when the constant is absent.
     *
     * @since  3.0.0
     * @throws void
     */
    protected static function runningParentVersion(): string
    {
        if (!defined('WP_FAIL2BAN_VER')) {
            return '';
        }

        $constants = get_defined_constants(false);
        $raw = $constants['WP_FAIL2BAN_VER'] ?? null;
        if (!is_scalar($raw) && null !== $raw) {
            return '';
        }

        return null === $raw ? '' : (string) $raw;
    }

    /**
     * Whether the loaded parent is at least $minimum.
     *
     * @since  3.0.0
     * @throws void
     */
    public static function parentIsAtLeast(string $minimum): bool
    {
        if (!defined('WP_FAIL2BAN_VER')) {
            return false;
        }

        return static::versionIsAtLeast(static::runningParentVersion(), $minimum);
    }

    /**
     * Whether the loaded parent version is at least 6.3.0.
     *
     * A non-numeric placeholder such as __VERSION__ counts as new enough.
     *
     * @since  3.0.0
     * @throws void
     * @return bool
     */
    public static function parentIsAtLeast63(): bool
    {
        return static::parentIsAtLeast('6.3.0');
    }

    /**
     * {@inheritDoc}
     */
    public function supportsQuickStartCard(): bool
    {
        return static::parentIsAtLeast('6.2.0') && \class_exists(AbstractCard::class);
    }

    /**
     * {@inheritDoc}
     */
    public function supportsSettingsTab(): bool
    {
        return static::parentIsAtLeast63();
    }

    /**
     * Append the Gravity Forms card to Quick Start.
     *
     * @since  3.0.0
     *
     * @param  array<string, CardInterface> $cards
     * @throws void
     * @return array<string, CardInterface>
     */
    public function registerQuickStartCard(array $cards): array
    {
        if (!$this->supportsQuickStartCard()) {
            return $cards;
        }

        $cards['gravity-forms'] = new GravityFormsCard();

        return $cards;
    }

    /**
     * {@inheritDoc}
     */
    public function readme(string $verShort, string $path): void
    {
        About::readme($verShort, $path);
    }

    /**
     * {@inheritDoc}
     */
    public function addAddonPage(string $page_title, ?string $capability, string $menu_slug, $function)
    {
        return MenuAddon::add_page($page_title, $capability, $menu_slug, $function);
    }

    /**
     * {@inheritDoc}
     */
    public function settingsTabsFilter(): string
    {
        return 'WP_fail2ban.admin.Settings:settings#tabs';
    }

    /**
     * {@inheritDoc}
     */
    public function createSettingsTab(): void
    {
        if ($this->supportsSettingsTab()) {
            new TabGravityForms();
        }
    }
}
