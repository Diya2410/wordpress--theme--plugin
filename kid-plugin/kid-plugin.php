<?php
/*
Plugin Name: Kid Plugin
Description: Simple custom plugin with admin setting and shortcode
Author: Diya
Version: 1.0
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* add admin menu */
add_action( 'admin_menu', 'kid_add_admin_menu' );

function kid_add_admin_menu() {
    add_options_page(
        'Kid Plugin Settings',
        'Kid Plugin',
        'manage_options',
        'kid-plugin',
        'kid_settings_page'
    );
}

/* register settings */
add_action( 'admin_init', 'kid_register_settings' );

function kid_register_settings() {

    register_setting(
        'kid_plugin_group',
        'kid_message',
        'sanitize_text_field'
    );

    add_settings_section(
        'kid_plugin_section',
        'Message Settings',
        null,
        'kid-plugin'
    );

    add_settings_field(
        'kid_message_field',
        'Message Text',
        'kid_message_field_callback',
        'kid-plugin',
        'kid_plugin_section'
    );
}

/* input field */
function kid_message_field_callback() {
    $value = get_option( 'kid_message', 'Hello Guest' );
    echo '<input type="text" name="kid_message" value="' . esc_attr( $value ) . '" class="regular-text">';
}

/* settings page */
function kid_settings_page() {
    ?>
    <div class="wrap">
        <h1>Kid Plugin Settings</h1>

        <form method="post" action="options.php">
            <?php
            settings_fields( 'kid_plugin_group' );
            do_settings_sections( 'kid-plugin' );
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

/* shortcode */
add_shortcode( 'kid_message', 'kid_message_shortcode' );

function kid_message_shortcode() {
    $message = get_option( 'kid_message', 'Hello Guest' );
    return '<h3>' . esc_html( $message ) . '</h3>';
}
