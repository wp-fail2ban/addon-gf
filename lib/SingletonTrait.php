<?php declare(strict_types=1);
/**
 * Singleton Trait
 *
 * @package wp-fail2ban-addon-gravity-forms
 * @since   3.0.0
 */
namespace WP_fail2ban\Addon\GravityForms\lib;

trait SingletonTrait
{
    /**
     * @since  3.0.0
     * @var static|null
     */
    protected static $instance = null;

    /**
     * Get instance
     *
     * @since  3.0.0
     *
     * @param  static|null $instance
     * @throws void
     * @return static
     */
    public static function getInstance($instance = null)
    {
        if (null === self::$instance) {
            if (null === $instance) {
                self::$instance = new static(); // @phpstan-ignore new.static
                self::$instance->initialize();
            } else {
                self::$instance = $instance;
            }
        }
        return self::$instance;
    }

    /**
     * Initialize
     *
     * @since  3.0.0
     *
     * @return void
     */
    protected function initialize(): void
    {
    }
}
