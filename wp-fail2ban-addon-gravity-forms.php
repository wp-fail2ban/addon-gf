<?php

/*
 * Plugin Name: WP fail2ban - Gravity Forms
 * Plugin URI: https://wp-fail2ban.com/add-ons/gravity-forms/
 * Description: Integration with Gravity Forms - log spam form submissions.
 * Version: 1.0.1
 * Author: Charles Lecklider
 * Author URI: https://charles.lecklider.org/
 * License: GPLv2
 * SPDX-License-Identifier: GPL-2.0
 * Requires PHP: 5.3
 */
/*
 *  Copyright 2019  Charles Lecklider  (email : wordpress@charles.lecklider.org)
 *
 *  This program is free software; you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License, version 2, as
 *  published by the Free Software Foundation.
 *
 *	This program is distributed in the hope that it will be useful,
 *	but WITHOUT ANY WARRANTY; without even the implied warranty of
 *	MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *	GNU General Public License for more details.
 *
 *	You should have received a copy of the GNU General Public License
 *	along with this program; if not, write to the Free Software
 *	Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA  02110-1301, USA.
 */
namespace org\lecklider\charles\wordpress\wp_fail2ban\addons\gravity_forms;

if ( !function_exists( __NAMESPACE__ . '\\wpf2b_addon_gform_fs' ) ) {
    // Create a helper function for easy SDK access.
    function wpf2b_addon_gform_fs()
    {
        global  $wpf2b_addon_gform_fs ;
        
        if ( !isset( $wpf2b_addon_gform_fs ) ) {
            // Include Freemius SDK.
            
            if ( file_exists( dirname( dirname( __FILE__ ) ) . '/wp-fail2ban/vendor/freemius/wordpress-sdk/start.php' ) ) {
                // Try to load SDK from parent plugin folder.
                require_once dirname( dirname( __FILE__ ) ) . '/wp-fail2ban/vendor/freemius/wordpress-sdk/start.php';
            } else {
                
                if ( file_exists( dirname( dirname( __FILE__ ) ) . '/wp-fail2ban-premium/vendor/freemius/wordpress-sdk/start.php' ) ) {
                    // Try to load SDK from premium parent plugin folder.
                    require_once dirname( dirname( __FILE__ ) ) . '/wp-fail2ban-premium/vendor/freemius/wordpress-sdk/start.php';
                } else {
                    return false;
                }
            
            }
            
            $wpf2b_addon_gform_fs = fs_dynamic_init( array(
                'id'               => '3565',
                'slug'             => 'wp-fail2ban-addon-gravity-forms',
                'premium_slug'     => 'wp-fail2ban-premium',
                'type'             => 'plugin',
                'public_key'       => 'pk_8c5d4d69296f78a9827a02d66732b',
                'is_premium'       => false,
                'has_paid_plans'   => false,
                'is_org_compliant' => false,
                'parent'           => array(
                'id'         => '3072',
                'slug'       => 'wp-fail2ban',
                'public_key' => 'pk_146d2c2a5bee3b157e43501ef8682',
                'name'       => 'WP fail2ban',
            ),
                'menu'             => array(
                'first-path' => 'admin.php?page=wp-fail2ban-settings&tab=welcome',
                'support'    => false,
            ),
                'is_live'          => true,
            ) );
        }
        
        return $wpf2b_addon_gform_fs;
    }

}
function wpf2b_addon_gform_fs_is_parent_active_and_loaded()
{
    // Check if the parent's init SDK method exists.
    return function_exists( 'org\\lecklider\\charles\\wordpress\\wp_fail2ban\\wf_fs' );
}

function wpf2b_addon_gform_fs_is_parent_active()
{
    $active_plugins = get_option( 'active_plugins', array() );
    
    if ( is_multisite() ) {
        $network_active_plugins = get_site_option( 'active_sitewide_plugins', array() );
        $active_plugins = array_merge( $active_plugins, array_keys( $network_active_plugins ) );
    }
    
    foreach ( $active_plugins as $basename ) {
        if ( 0 === strpos( $basename, 'wp-fail2ban/' ) || 0 === strpos( $basename, 'wp-fail2ban-premium/' ) ) {
            return true;
        }
    }
    return false;
}

function wpf2b_addon_gform_fs_init()
{
    
    if ( wpf2b_addon_gform_fs_is_parent_active_and_loaded() ) {
        // Init Freemius.
        wpf2b_addon_gform_fs();
        /**
         * @since 1.0.0
         *
         * @wp-f2b-extra \(WPf2b\+\+/gravityforms\) Spam form submission
         */
        function register()
        {
            try {
                do_action( 'wp_fail2ban_register_plugin', 'WPf2b++/gravityforms', '<b>WPf2b++</b> | Gravity Forms' );
                do_action( 'wp_fail2ban_register_message', 'WPf2b++/gravityforms', [
                    'slug'        => 'gform_spam',
                    'fail'        => 'soft',
                    'priority'    => LOG_NOTICE,
                    'event_class' => 'Spam',
                    'event_id'    => 0x1,
                    'message'     => 'Spam form submission',
                    'vars'        => [],
                ] );
            } catch ( \RuntimeException $e ) {
                // TODO: decide what to do
            }
        }
        
        add_action( 'wp_fail2ban_register', __NAMESPACE__ . '\\register' );
        /**
         * Fired after an entry is created
         *
         * @since 1.0.0
         *
         * @param array $lead The Entry object
         * @param array $form The Form object
         */
        function gform_entry_created( $lead, $form )
        {
            if ( 'spam' == $lead['status'] ) {
                try {
                    do_action( 'wp_fail2ban_log_message', 'gform_spam', [] );
                } catch ( \InvalidArgumentException $e ) {
                    // failed to register previously
                }
            }
            return $spam;
        }
        
        add_filter( 'gform_entry_created', __NAMESPACE__ . '\\gform_entry_created', 999 );
    } else {
        // Parent is inactive, add your error handling here.
    }

}


if ( wpf2b_addon_gform_fs_is_parent_active_and_loaded() ) {
    // If parent already included, init add-on.
    wpf2b_addon_gform_fs_init();
} else {
    
    if ( wpf2b_addon_gform_fs_is_parent_active() ) {
        // Init add-on only after the parent is loaded.
        add_action( 'wf_fs_loaded', __NAMESPACE__ . '\\wpf2b_addon_gform_fs_init' );
    } else {
        // Even though the parent is not activated, execute add-on for activation / uninstall hooks.
        wpf2b_addon_gform_fs_init();
    }

}
