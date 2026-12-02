<?php declare(strict_types=1);
/**
 * Parent major → Port class map
 *
 * @package wp-fail2ban-addon-gravity-forms
 * @since   3.0.0
 */

namespace WP_fail2ban\Addon\GravityForms\wpf2b;

defined('ABSPATH') or exit; // @codeCoverageIgnore


/**
 * @since  3.0.0
 */
final class Ports
{
    /**
     * PHP stores numeric string keys as ints; callers still pass major as string.
     *
     * @var array<int|string, class-string<PortInterface>>
     */
    public const MAP = [
        '4' => legacy\Port::class,
        '5' => legacy\Port::class,
        '6' => v6\Port::class,
    ];

    /**
     * @since  3.0.0
     * @param  string $major
     * @throws void
     * @return bool
     */
    public static function supports(string $major): bool
    {
        return isset(self::MAP[$major]);
    }

    /**
     * Resolve the parent major for port selection.
     *
     * Prefer WP_FAIL2BAN_VER_MAJOR when it is numeric; otherwise take the
     * leading component of WP_FAIL2BAN_VER so a 4.4 build without the major
     * constant still selects the legacy port.
     *
     * @since  3.0.0
     *
     * @throws \RuntimeException
     * @return string
     */
    public static function resolveMajor(): string
    {
        if (defined('WP_FAIL2BAN_VER_MAJOR')) {
            $major = (string) constant('WP_FAIL2BAN_VER_MAJOR');
            if ('' !== $major && ctype_digit($major)) {
                return $major;
            }
        }

        if (defined('WP_FAIL2BAN_VER')) {
            $ver = (string) constant('WP_FAIL2BAN_VER');
            if ('' !== $ver && '__VERSION__' !== $ver) {
                $parts = explode('.', $ver);

                return $parts[0];
            }
        }

        throw new \RuntimeException('Unsupported WP fail2ban version');
    }

    /**
     * @since  3.0.0
     *
     * @param  string|null $major
     * @throws \RuntimeException
     * @return void
     */
    public static function install(?string $major = null): void
    {
        $major = $major ?? self::resolveMajor();
        if (!self::supports($major)) {
            throw new \RuntimeException('Unsupported WP fail2ban version');
        }

        $class = self::MAP[$major];
        Port::set(new $class());
    }
}
