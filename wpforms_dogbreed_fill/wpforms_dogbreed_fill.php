<?php
/*
 * Plugin Name: WPF Dog Breed Fill
 * Plugin URI:        https://github.com/stichtingzino/wpforms_dogbreed_fill
 * GitHub Plugin URI: https://github.com/stichtingzino/wpforms_dogbreed_fill
 * GitHub Updater Source: release
 * Primary Branch: main
 * Requires at least: 6.2
 * Requires PHP: 8.1
 * Tested up to: 6.8.9
 * Description: A plugin to fill dog breed options in WPForms.
 * Version: 0.1.6
 * Author: Mark Blom
 * License: GPL-3.0+
 * License URI: http://www.gnu.org/licenses/gpl-3.0.txt
 */

if ( ! defined( 'WPINC' ) ) {
    die;
}

define( 'wpf_dogbreed_fill_VERSION', '0.1.6' );
define( 'WPFORMS_DOGBREED_FILL_DIR', plugin_dir_path( __FILE__ ) );
define( 'WPFORMS_DOGBREED_FILL_URL', plugin_dir_url( __FILE__ ) );

require_once WPFORMS_DOGBREED_FILL_DIR . 'includes/functions.php';

function wpf_dogbreed_fill_form_choices( $form_data ) {
    if ( ! isset( $form_data['fields'] ) || ! is_array( $form_data['fields'] ) ) {
        return $form_data;
    }

    $choices = null;
    foreach ( $form_data['fields'] as &$field ) {
        if ( ! is_array( $field ) || ! in_array( $field['type'] ?? '', [ 'radio', 'checkbox', 'select' ], true )
            || ! isset( $field['label'] ) || ! is_string( $field['label'] )
            || ( ! str_contains( $field['label'], 'ras' ) && ! str_contains( $field['label'], 'breed' ) ) ) {
            continue;
        }

        if ( $choices === null ) {
            $choices = [];
            foreach ( wpf_dogbreed_fill_get_selected_group_breeds() as $breed ) {
                if ( is_string( $breed ) && trim( $breed ) !== '' ) {
                    $choices[] = [ 'label' => $breed, 'value' => $breed ];
                }
            }
        }

        if ( $choices ) {
            $field['choices'] = $choices;
            unset( $field['dynamic_choices'] );
        }
    }
    unset( $field );

    return $form_data;
}

if ( is_admin() ) {
    require_once plugin_dir_path( __FILE__ ) . 'admin/wpforms_dogbreed_fill_admin.php';
}

add_filter( 'wpforms_frontend_form_data', 'wpf_dogbreed_fill_form_choices', 5 );
add_filter( 'wpforms_process_before_form_data', 'wpf_dogbreed_fill_form_choices', 5 );
