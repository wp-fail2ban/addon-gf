<?php declare(strict_types=1);
/**
 * Parent port registry
 *
 * @package wp-fail2ban-addon-gravity-forms
 * @since   3.0.0
 */

namespace WP_fail2ban\Addon\GravityForms\wpf2b;

defined('ABSPATH') or exit; // @codeCoverageIgnore


/**
 * Holds the installed parent port for the running request.
 *
 * @since  3.0.0
 */
abstract class Port
{
    /**
     * @var PortInterface|null
     */
    private static $instance = null;

    /**
     * @since  3.0.0
     *
     * @param  PortInterface $port
     * @throws void
     * @return void
     */
    public static function set(PortInterface $port): void
    {
        self::$instance = $port;
    }

    /**
     * Clear or restore the installed port (tests).
     *
     * @since  3.0.0
     *
     * @param  PortInterface|null $port
     * @throws void
     * @return void
     */
    public static function reset(?PortInterface $port = null): void
    {
        self::$instance = $port;
    }

    /**
     * @since  3.0.0
     *
     * @throws \RuntimeException
     * @return PortInterface
     */
    public static function get(): PortInterface
    {
        if (null === self::$instance) {
            throw new \RuntimeException('Parent port not installed');
        }

        return self::$instance;
    }

    /**
     * Soft lookup for callers that can proceed without a parent port.
     *
     * @since  3.0.0
     *
     * @throws void
     * @return PortInterface|null
     */
    public static function tryGet(): ?PortInterface
    {
        return self::$instance;
    }

    /**
     * @since  3.0.0
     *
     * @throws void
     * @return bool
     */
    public static function isInstalled(): bool
    {
        return null !== self::$instance;
    }
}
