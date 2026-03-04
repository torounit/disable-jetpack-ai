<?php
/**
 * Plugin Name: Disable Jetpack AI
 * Description: Disable Jetpack AI.
 * Version: 0.0.1
 * GitHub Plugin URI: https://github.com/torounit/disable-jetpack-ai
 */

add_action(
	'init',
	function () {
		add_filter( 'jetpack_ai_enabled', '__return_false' );
	}
);
