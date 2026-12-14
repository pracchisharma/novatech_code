<?php
/**
 * Plugin Name: Tunnel URL Adapter
 * Description: Rewrites hardcoded localhost/wordpress URLs when accessed through a public tunnel host.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Rewrites hardcoded localhost WordPress URLs in rendered HTML and JSON strings
 * when WP_HOME is dynamically overridden for a non-localhost host.
 *
 * @param string $content Rendered response content.
 * @return string
 */
function tunnel_adapter_rewrite_urls( $content ) {
	if ( ! defined( 'WP_HOME' ) || ! is_string( $content ) || '' === $content ) {
		return $content;
	}

	$target = untrailingslashit( WP_HOME );
	$escaped_target = str_replace( '/', '\\/', $target );

	return str_replace(
		array(
			'http://localhost/wordpress',
			'https://localhost/wordpress',
			'http:\\/\\/localhost\\/wordpress',
			'https:\\/\\/localhost\\/wordpress',
		),
		array(
			$target,
			$target,
			$escaped_target,
			$escaped_target,
		),
		$content
	);
}

add_filter( 'wp_get_attachment_url', 'tunnel_adapter_rewrite_urls', 99 );
add_filter( 'the_content', 'tunnel_adapter_rewrite_urls', 99 );

add_action(
	'template_redirect',
	function () {
		if ( defined( 'WP_HOME' ) && ! is_admin() ) {
			ob_start( 'tunnel_adapter_rewrite_urls' );
		}
	},
	1
);

