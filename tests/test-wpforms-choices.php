<?php

define( 'WPINC', 'wp-includes' );
define( 'ABSPATH', __DIR__ . '/' );

$filters = [];
$selected_groups = [ 1 ];

function plugin_dir_path( $file ) {
    return dirname( $file ) . '/';
}
function plugin_dir_url( $file ) {
    return 'https://example.test/plugin/';
}
function is_admin() {
    return false;
}
function add_filter( $hook, $callback, $priority = 10 ) {
    global $filters;
    $filters[ $hook ][ $priority ][] = $callback;
}
function apply_test_filters( $hook, $value ) {
    global $filters;
    ksort( $filters[ $hook ] );
    foreach ( $filters[ $hook ] as $callbacks ) {
        foreach ( $callbacks as $callback ) {
            $value = $callback( $value );
        }
    }
    return $value;
}
function get_option( $key, $default = false ) {
    global $selected_groups;
    if ( $key === 'wpf_dogbreed_fill_selected_groups' ) {
        return $selected_groups;
    }
    return $key === 'wpf_dogbreed_fill_language' ? 'nl' : $default;
}
function absint( $value ) {
    return abs( (int) $value );
}
function check( $condition, $message ) {
    if ( ! $condition ) {
        throw new RuntimeException( $message );
    }
}

require dirname( __DIR__ ) . '/wpforms_dogbreed_fill/wpforms_dogbreed_fill.php';

$original_choices = [ [ 'label' => 'Original', 'value' => 'original' ] ];
$form = [
    'fields' => [
        1 => [ 'id' => 1, 'type' => 'radio', 'label' => 'dogbreed', 'choices' => $original_choices ],
        2 => [ 'id' => 2, 'type' => 'checkbox', 'label' => 'hondenras', 'choices' => $original_choices ],
        3 => [ 'id' => 3, 'type' => 'select', 'label' => 'breed', 'choices' => $original_choices, 'show_values' => '1', 'dynamic_choices' => 'taxonomy' ],
        4 => [ 'id' => 4, 'type' => 'select', 'label' => 'Country', 'choices' => $original_choices ],
        5 => [ 'id' => 5, 'type' => 'text', 'label' => 'dogbreed', 'choices' => $original_choices ],
    ],
];

$rendered = apply_test_filters( 'wpforms_frontend_form_data', $form );
$processed = apply_test_filters( 'wpforms_process_before_form_data', $form );
check( $rendered === $processed, 'Rendering and submission must use identical choices.' );
foreach ( [ 1, 2, 3 ] as $id ) {
    $choices = $rendered['fields'][ $id ]['choices'];
    check( count( $choices ) > 1, 'The breed field must be populated.' );
    check( $choices[0]['label'] !== '' && $choices[0]['value'] === $choices[0]['label'], 'A submitted value must be the breed name.' );
}
check( ! isset( $rendered['fields'][3]['dynamic_choices'] ), 'The breed list must replace built-in dynamic choices for matched fields.' );
check( $rendered['fields'][4] === $form['fields'][4] && $rendered['fields'][5] === $form['fields'][5], 'Unrelated fields must be unchanged.' );

$selected_groups = [ 999 ];
check( apply_test_filters( 'wpforms_frontend_form_data', $form ) === $form, 'Missing breed data must retain the configured field choices.' );

echo "WPForms breed choice tests passed.\n";
