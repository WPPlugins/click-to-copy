<?php


if ( !defined( 'ABSPATH' ) ) { exit; } 

class BPCTCMenu {
	public function __construct() {
		add_action( 'admin_menu', [ $this, 'adminMenu' ] );
		add_action( 'admin_enqueue_scripts', [$this, 'adminEnqueueScripts'] );
	}

	
	public function adminMenu(){
			$icon = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
				<path d="M20.2 8v11c0 .7-.6 1.2-1.2 1.2H6v1.5h13c1.5 0 2.7-1.2 2.7-2.8V8zM18 16.4V4.6c0-.9-.7-1.6-1.6-1.6H4.6C3.7 3 3 3.7 3 4.6v11.8c0 .9.7 1.6 1.6 1.6h11.8c.9 0 1.6-.7 1.6-1.6zm-13.5 0V4.6c0-.1.1-.1.1-.1h11.8c.1 0 .1.1.1.1v11.8c0 .1-.1.1-.1.1H4.6l-.1-.1z" fill="none"></path>
				</svg>';

	
		add_menu_page(
			__('Click To Copy - bPlugins', 'click-to-copy'),
			__('Click To Copy', 'click-to-copy'),
			'manage_options',
			'click-to-copy-dashboard',
			'',
			'data:image/svg+xml;base64,' . base64_encode( $icon ),
			20
		);
		add_submenu_page(
			'click-to-copy-dashboard',
			__('Help - bPlugins', 'click-to-copy'),
			__('Help', 'click-to-copy'),
			'manage_options',
			'click-to-copy-dashboard',
			[$this, 'renderDashboardPage'],
			2
		);
	} 


	public function renderDashboardPage(){ ?>
		<div
			id='CTCBClickToCopy'
			data-info='<?php echo esc_attr( wp_json_encode( [
				'version' => CTC_PLUGIN_VERSION,
				'isPremium' => bpctcPremiumChecker(),
				'hasPro' => CTC_HAS_PRO
			] ) ); ?>'
		></div>
	<?php }

	function adminEnqueueScripts( $hook ) {
		if( strpos( $hook, 'click-to-copy-dashboard' ) ){
			wp_enqueue_style( 'ctc-admin-dashboard', CTC_DIR_URL . 'build/admin-dashboard.css', [], CTC_PLUGIN_VERSION );
			wp_enqueue_script( 'ctc-admin-dashboard', CTC_DIR_URL . 'build/admin-dashboard.js', [ 'react', 'react-dom' ], CTC_PLUGIN_VERSION, true );
			wp_set_script_translations( 'ctc-admin-dashboard', 'click-to-copy', CTC_DIR_PATH . 'languages' );
				
		}
		wp_enqueue_style( 'apb-admin-post', CTC_DIR_URL . 'build/admin-post.css', [], CTC_PLUGIN_VERSION );
			wp_enqueue_script( 'apb-admin-post', CTC_DIR_URL . 'build/admin-post.js', [], CTC_PLUGIN_VERSION, true );
			wp_set_script_translations( 'apb-admin-post', 'click-to-copy', CTC_DIR_PATH . 'languages' );
	}
}
new BPCTCMenu();
