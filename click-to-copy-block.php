<?php

/**
 * Plugin Name:       Click to Copy
 * Description:       The Click To Copy Block plugin offers a seamless Gutenberg block for one-click content copying.
 * Version:           2.0.7
 * Author:            bPlugins
 * Author URI:        http://bplugins.com
 * License:           GPLv3
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.txt
 * Plugin URI: https://wordpress.org/plugins/click-to-copy/
 * Text Domain:       click-to-copy
 * @fs_free_only      /vendor/freemius-lite
 */
if (!defined('ABSPATH')) {
    exit;
}

if (function_exists('ctc_fs')) {
    ctc_fs()->set_basename( true, __FILE__ );
} else {

    // Defined Constant
    define('CTC_PLUGIN_VERSION', isset($_SERVER['HTTP_HOST']) && 'localhost' === sanitize_text_field($_SERVER['HTTP_HOST']) ? time() : '2.0.7');
    define('CTC_DIR_URL', plugin_dir_url(__FILE__));
    define('CTC_ASSETS_DIR', plugin_dir_url(__FILE__) . 'assets/');
    define('CTC_DIR_PATH', plugin_dir_path(__FILE__));
    define('CTC_HAS_FREE', 'click-to-copy/click-to-copy-block.php' === plugin_basename(__FILE__));

    // Freemius Code
    if (!function_exists('ctc_fs')) {
        // Create a helper function for easy SDK access.
        function ctc_fs() {
            global $ctc_fs;

            if (! isset($ctc_fs)) {
                
                $bSDKInitPath = dirname(__FILE__) . '/vendor/freemius-lite/start.php';


              
                    require_once $bSDKInitPath;
                

                $bptbConfig = [
                    'id'                  => '20412',
                    'slug'                => 'click-to-copy',
                    'premium_slug'        => 'click-to-copy-pro',
                    'type'                => 'plugin',
                    'public_key'          => 'pk_06363f5cbf7f2bdba1337af3d5f8d',
                    'is_premium'          => false,
                    'premium_suffix'      => 'Pro',
                    'has_premium_version' => true,
                    'has_addons'          => false,
                    'has_paid_plans'      => true,
                    'trial'               => [
                        'days'               => 7,
                        'is_require_payment' => false,
                    ],
                     'menu' =>  array(
                        'slug'           => 'click-to-copy-dashboard',
                        'first-path'     => 'admin.php?page=click-to-copy-dashboard#/welcome',
                        'support'        => false,
                        'parent'         => array(
                            'slug' => 'admin.php',
                        ),
                    ),
                ];


                $ctc_fs = fs_lite_dynamic_init($bptbConfig);
            }

            return $ctc_fs;
        }

        // Init Freemius.
        ctc_fs();
        // Signal that SDK was initiated.
        do_action('ctc_fs_loaded');
    }

    // Main Plugin Logic...
  


        require_once CTC_DIR_PATH . '/inc/AdminMenu.php';
        require_once CTC_DIR_PATH . '/inc/ShortCode.php';
        require_once CTC_DIR_PATH . 'inc/class-ctc-promo-banner.php';
        require_once CTC_DIR_PATH . 'includes/admin/Deal.php';

    




    if(!class_exists("CTCBClickToCopy")) {
        class CTCBClickToCopy {

            public function __construct() {
                add_action('init', [$this, 'onInit']);
                add_action('admin_init', [$this, 'registerSettings']);
                add_action('rest_api_init', [$this, 'registerSettings']);
                add_action( 'wp_ajax_ctcSaveUninstallOption', [$this, 'ctcSaveUninstallOption'] );
                add_filter( 'default_title', [$this, 'defaultTitle'], 10, 2 );
			  add_filter( 'default_content', [$this, 'defaultContent'], 10, 2 );
                
            }

            // Initialize Gutenberg block & translations
            public function onInit() {
                load_plugin_textdomain( 'click-to-copy', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );

                register_block_type(__DIR__ . '/build');

                wp_set_script_translations(
                    'ctcb-click-to-copy-editor-script',
                    'click-to-copy',
                    plugin_dir_path(__FILE__) . 'languages'
                );

                wp_set_script_translations(
                    'ctcb-click-to-copy-view-script',
                    'click-to-copy',
                    plugin_dir_path(__FILE__) . 'languages'
                );
            }

         
         
            // Register plugin settings
            public function registerSettings() {
                register_setting('bpctcUtils', 'bpctcUtils', [
                    'show_in_rest'      => [
                        'name'   => 'bpctcUtils',
                        'schema' => ['type' => 'string']
                    ],
                    'type'              => 'string',
                    'default'           => wp_json_encode(['nonce' => wp_create_nonce('wp_ajax')]),
                    'sanitize_callback' => 'sanitize_text_field'
                ]);
            }
             function defaultTitle( $title, $post ) {
			if ( 'page' === $post->post_type && isset( $_GET['title'] ) ) {
				return sanitize_text_field( wp_unslash( $_GET['title'] ) );
			}
			return $title;
		}

		function defaultContent( $content, $post ) {
			if ( 'page' === $post->post_type && isset( $_GET['content'] ) ) {
				return wp_unslash( $_GET['content'] );
			}
			return $content;
		}

			// Persist the dashboard "delete data on uninstall" toggle.
			// Contract matches bpl-tools/Admin/Settings: reads $_POST['nonce'] and $_POST['enabled'].
			public function ctcSaveUninstallOption() {
				$nonce = sanitize_text_field( wp_unslash( $_POST['nonce'] ?? '' ) );

				if ( ! wp_verify_nonce( $nonce, 'ctc_save_uninstall_option' ) ) {
					wp_send_json_error( [ 'message' => __( 'Invalid security token.', 'click-to-copy' ) ], 403 );
				}

				if ( ! current_user_can( 'manage_options' ) ) {
					wp_send_json_error( [ 'message' => __( 'You do not have permission to perform this action.', 'click-to-copy' ) ], 403 );
				}

				$raw_enabled = isset( $_POST['enabled'] ) ? sanitize_text_field( wp_unslash( $_POST['enabled'] ) ) : '';
				$enabled     = ( 'true' === $raw_enabled || '1' === $raw_enabled );

				update_option( 'ctcDeleteDataOnUninstall', $enabled );

				wp_send_json_success( [
					'enabled' => $enabled,
					'message' => $enabled
						? __( 'Data deletion enabled.', 'click-to-copy' )
						: __( 'Data will be preserved on uninstall.', 'click-to-copy' ),
				] );
			}


        }

        new CTCBClickToCopy;
    }

    function ctcPluginActionLinks( $links, $file ) {
        if ( plugin_basename( __FILE__ ) === $file ) {
            if ( \CTC\Admin\Deal::isActive() ) {
                $links['help-and-demos'] = sprintf(
                    '<a href="%s" style="%s">%s</a>',
                    esc_url( \CTC\Admin\Deal::url() ),
                    'color: #dc2626; font-weight: 700;',
                    sprintf(
                        /* translators: %s: The discount, e.g. "45%" or "up to 60%". */
                        __( 'Get Pro Now and Save %s in this BFCM!', 'click-to-copy' ),
                        \CTC\Admin\Deal::offText()
                    )
                );
            } else {
                $goProLink = 'https://bplugins.com/products/click-to-copy/pricing/?utm_source=admin&utm_medium=plugins&utm_campaign=bfcm2026';

                $links['help-and-demos'] = sprintf(
                    '<a href="%s" target="_blank" rel="noopener noreferrer" style="%s">%s</a>',
                    esc_url( $goProLink ),
                    'color:#d63638;font-weight:bold;',
                    __( 'Upgrade to Pro', 'click-to-copy' )
                );
            }
        }

        return $links;
    }

    add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'ctcPluginActionLinks', 10, 2 );

    
}


