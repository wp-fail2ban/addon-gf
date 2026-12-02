<?php declare(strict_types=1);
/**
 * Init Interface
 *
 * @package wp-fail2ban-addon-gravity-forms
 * @since   3.0.0
 */

namespace WP_fail2ban\Addon\GravityForms;

/**
 * @since 3.0.0
 */
interface InitInterface
{
    public function plugins_loaded__early(): void;

    public function plugins_loaded(): void;

    public function init(): void;
}
