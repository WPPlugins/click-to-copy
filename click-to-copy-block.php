<?php
/**
 * Plugin Name: Click to Copy
 * Description: The Click To Copy Block plugin offers a seamless Gutenberg block for one-click content copying.
 * Version: 1.0.3
 * Author: bPlugins
 * Author URI: http://bplugins.com
 * License: GPLv3
 * License URI: https://www.gnu.org/licenses/gpl-3.0.txt
 * Text Domain: clipboard
 */

// ABS PATH
if (!defined('ABSPATH')) {exit;}

// Constant
define('CTCB_PLUGIN_VERSION', 'localhost' === $_SERVER['HTTP_HOST'] ? time() : '1.0.3');
define('CTCB_DIR', plugin_dir_url(__FILE__));
define('CTCB_ASSETS_DIR', plugin_dir_url(__FILE__) . 'assets/');

// Block Directory
class CTCBClickToCopy
{
    public function __construct()
    {
        add_action('init', [$this, 'onInit']);
    }
    
    public function onInit(){
		register_block_type( __DIR__ . '/build' );
	}

}
new CTCBClickToCopy();