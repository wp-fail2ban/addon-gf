<?php declare(strict_types=1);
/**
 * Admin
 *
 * @package wp-fail2ban-addon-gravity-forms
 * @since   1.1.0
 */

namespace WP_fail2ban\Addon\GravityForms\admin;

use WP_fail2ban\Addon\GravityForms\admin\menu\Addon;
use WP_fail2ban\Addon\GravityForms\lib\SingletonTrait;
use WP_fail2ban\Addon\GravityForms\wpf2b\Port;
use WP_fail2ban\Lib\LogoBox\LogoBox;

use function WP_fail2ban\Addon\GravityForms\Freemius\wpf2b_addon_gform_fs;

defined('ABSPATH') or exit; // @codeCoverageIgnore


/**
 * @phpstan-import-type LogoBoxType from \WP_fail2ban\Lib\LogoBox\Types\LogoBox
 */
class Admin
{
    use SingletonTrait;

    /**
     * {@inheritDoc}
     */
    protected function initialize(): void
    {
        // phpcs:disable Generic.Functions.FunctionCallArgumentSpacing
        add_action('admin_menu',         [$this, 'admin_menu'], PHP_INT_MAX);
        add_action('network_admin_menu', [$this, 'admin_menu'], PHP_INT_MAX);
        // phpcs:enable

        Settings::getInstance();
    }

    /**
     * Hook: admin_menu
     *
     * @since  1.1.0
     *
     * @throws void
     * @return void
     */
    public function admin_menu(): void
    {
        $fs = wpf2b_addon_gform_fs();
        if (null !== $fs && $fs->is_activation_mode()) {
            return;
        }

        if (!is_multisite() || is_network_admin()) {
            if (is_string($hook = Addon::add_page(
                'Gravity Forms',
                null,
                'wp-fail2ban_addon_gravityforms',
                [$this, 'splash']
            ))) {
                add_action("load-$hook", function (): void {
                    wp_enqueue_style(
                        'wpf2b-admin',
                        plugins_url('admin/css/admin.css', WP_FAIL2BAN_FILE),
                        [],
                        WP_FAIL2BAN_ADDON_GRAVITY_FORMS_VER
                    );
                    wp_enqueue_style(
                        'wp-fail2ban-logobox',
                        plugins_url('admin/css/logobox.css', WP_FAIL2BAN_ADDON_GRAVITY_FORMS_FILE),
                        [],
                        WP_FAIL2BAN_ADDON_GRAVITY_FORMS_VER
                    );
                });
            }
        }
    }

    /**
     * Splash page
     *
     * @since  1.1.0
     *
     * @throws void
     * @return void
     */
    public function splash(): void
    {
        $utm = '?utm_source=addon-gravity-forms&utm_medium=about&utm_campaign='.WP_FAIL2BAN_ADDON_GRAVITY_FORMS_VER;

        $logo_box = [
            'title'   => 'WP fail2ban add-on<br>for Gravity Forms',
            'logo'    => plugins_url('assets/icon.svg', WP_FAIL2BAN_ADDON_GRAVITY_FORMS_FILE),
            'version' => WP_FAIL2BAN_ADDON_GRAVITY_FORMS_VER,
            'links'   => [
                'Blog'    => "https://addons.wp-fail2ban.com/blog/{$utm}",
//                'Guide'   => "https://life-with.wp-fail2ban.com/add-ons/gravity-forms/{$utm}",
                'Reference' => 'https://docs.wp-fail2ban.com/projects/wp-fail2ban-addon-gravity-forms/en/'.WP_FAIL2BAN_ADDON_GRAVITY_FORMS_VER_MEDIUM."/{$utm}",
                'Support' => "https://wp-fail2ban.com/support/{$utm}"
            ],
        ];
        ?>
<div class="wrap" id="wp-fail2ban">
  <div id="poststuff">
    <div id="post-body" class="metabox-holder columns-2">
      <div id="post-body-content">
        <div class="meta-box-sortables ui-sortable">
          <div class="postbox">
            <h2>Version <?=esc_html(WP_FAIL2BAN_ADDON_GRAVITY_FORMS_VER)?></h2>
            <div class="inside">
              <section>
                <h3>Questions? Suggestions? Need Help?</h3>
                <p>The <a href="<?=esc_url($logo_box['links']['Reference'])?>" rel="noopener" target="_blank">reference documentation</a> covers installation, configuration, and troubleshooting.</p>
                <p>For help with a specific issue, to report a bug, or to suggest an improvement, visit our <a href="<?=esc_url($logo_box['links']['Support'])?>" rel="noopener" target="_blank">Support</a> page.</p>
                <h6>Thanks for using WP fail2ban!</h6>
              </section>
              <hr>
              <section>
        <?php
        $port = Port::tryGet();
        if (null !== $port) {
            $port->readme(WP_FAIL2BAN_ADDON_GRAVITY_FORMS_VER_SHORT, WP_FAIL2BAN_ADDON_GRAVITY_FORMS_DIR.'/readme.txt');
        } else {
            echo '<h1>Please upgrade to the latest version of <em>WP fail2ban</em>.</h1>';
        }
        ?>
              </section>
            </div>
          </div>
        </div>
      </div>
      <div id="postbox-container-1" class="postbox-container">
        <div class="meta-box-sortables">
          <?php self::renderLogoBox($logo_box); ?>
        </div>
      </div>
    </div>
  </div>
</div>
        <?php
    }

    /**
     * Require and render this add-on's shipped logo box.
     *
     * @since  3.0.0
     *
     * @param  LogoBoxType $box
     * @throws void
     * @return void
     */
    protected static function renderLogoBox(array $box): void
    {
        if (!class_exists(LogoBox::class, false)) {
            $path = WP_FAIL2BAN_ADDON_GRAVITY_FORMS_DIR.'/vendor/wp-fail2ban/lib-logobox/src/LogoBox.php';
            if (is_file($path)) {
                require_once $path;
            }
        }
        if (class_exists(LogoBox::class, false)) {
            LogoBox::render($box);
        }
    }
}
