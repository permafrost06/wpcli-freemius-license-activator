<?php
/**
 * Plugin Name: Freemius License CLI
 * Description: Adds a WP-CLI command to auto-activate Freemius licenses.
 * Version: 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {

	class Freemius_License_CLI_Command {

		/**
		 * Run Freemius license key auto-activation.
		 *
		 * ## OPTIONS
		 *
		 * <shortcode>
		 * : The Freemius SDK shortcode (e.g., tp_fs).
		 *
		 * <key>
		 * : The license key to activate.
		 *
		 * ## EXAMPLES
		 *
		 *     wp freemius-license activate tp_fs sk_test_xxxxx
		 *
		 * @when after_wp_load
		 */
		public function activate( $args, $assoc_args ) {
			list( $shortcode, $key ) = $args;

			if ( empty( $shortcode ) || empty( $key ) ) {
				WP_CLI::error( 'Shortcode and key are required.' );
				return;
			}

            $fs = false;
            echo "license_key_auto_activation function started\n";

            if ( function_exists( $shortcode ) ) {
                $fs = ( $shortcode )();
            } else {
                echo "cannot find shortcode function, using global\n";
                global ${$shortcode};
                $fs = ${$shortcode};
            }

            if ( empty( $fs ) ) {
                echo "fs is empty \n";
                return;
            }

            if ( false === $fs->has_api_connectivity() ) {
                echo "Error: no API connectivity\n";
                return;
            }

            if ( $fs->is_registered() ) {
                echo "Notice: The user already opted-in to Freemius\n";
            }

            $option_key = "{$shortcode}_auto_license_activation";
            echo "$option_key \n";

            $next_page = $fs->activate_migrated_license( $key );

            if ( $fs->can_use_premium_code() ) {
                update_option( $option_key, 'done' );
                echo "Success: license key install is done.\n";

                if ( is_string( $next_page ) ) {
                    fs_redirect( $next_page );
                }
            } else {
                echo "Error: license key install failed \n";
                update_option( $option_key, 'failed' );
            }

			WP_CLI::success( "License activation attempt finished for shortcode: {$shortcode}" );
		}
	}

	WP_CLI::add_command( 'freemius-license', 'Freemius_License_CLI_Command' );
}

