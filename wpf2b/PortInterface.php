<?php declare(strict_types=1);
/**
 * Parent plugin port
 *
 * @package wp-fail2ban-addon-gravity-forms
 * @since   3.0.0
 */

namespace WP_fail2ban\Addon\GravityForms\wpf2b;

defined('ABSPATH') or exit; // @codeCoverageIgnore


/**
 * Version-specific access to the parent WP fail2ban plugin.
 *
 * @since  3.0.0
 */
interface PortInterface
{
    /**
     * @since  3.0.0
     *
     * @param  string $verShort
     * @param  string $path
     * @throws void
     * @return void
     */
    public function readme(string $verShort, string $path): void;

    /**
     * @since  3.0.0
     *
     * @param  string      $page_title
     * @param  string|null $capability
     * @param  string      $menu_slug
     * @param  callable    $function
     * @throws void
     * @return false|string
     */
    public function addAddonPage(string $page_title, ?string $capability, string $menu_slug, $function);

    /**
     * Filter name that receives addon tab slugs.
     *
     * @since  3.0.0
     * @throws void
     * @return string
     */
    public function settingsTabsFilter(): string;

    /**
     * Construct the settings tab when the parent is new enough.
     *
     * @since  3.0.0
     * @throws void
     * @return void
     */
    public function createSettingsTab(): void;

    /**
     * Whether this parent exposes a Quick Start card API (6.3+).
     *
     * @since  3.0.0
     * @throws void
     * @return bool
     */
    public function supportsQuickStartCard(): bool;

    /**
     * Whether this parent exposes the advanced settings tab API (6.3+).
     *
     * @since  3.0.0
     * @throws void
     * @return bool
     */
    public function supportsSettingsTab(): bool;
}
