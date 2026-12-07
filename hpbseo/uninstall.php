<?php
// WordPressのアンインストール処理以外からの実行を禁止
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

require_once( __DIR__ . '/hpbseo.php' );

	delete_option(hpbseoClass::field_prefix . 'global_setting');

	$allposts = get_posts( 'numberposts=0&post_type=any&post_status=' );
	foreach( $allposts as $postinfo ) {
		delete_post_meta( $postinfo->ID, hpbseoClass::field_prefix . 'meta' );
	}

?>
