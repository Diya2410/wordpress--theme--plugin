<?php
/*
Plugin Name: Kid Plugin
Description: Custom plugin with shortcode and admin settings
Author: Diya
*/

// Add admin menu
add_action('admin_menu', 'kid_add_admin_menu');

function kid_add_admin_menu() {
  add_options_page(
    'Kid Plugin Settings',
    'Kid Plugin',
    'manage_options',
    'kid-plugin',
    'kid_settings_page'
  );
}

// Settings page HTML
function kid_settings_page() {

  if (isset($_POST['kid_message'])) {
    update_option('kid_message', sanitize_text_field($_POST['kid_message']));
    echo '<div class="updated"><p>Settings saved</p></div>';
  }

  $message = get_option('kid_message', 'Hello Guest');
  ?>
  <div class="wrap">
    <h2>Kid Plugin Settings</h2>
    <form method="post">
      <label>Message Text:</label><br><br>
      <input type="text" name="kid_message" value="<?php echo esc_attr($message); ?>" />
      <br><br>
      <input type="submit" value="Save" class="button button-primary">
    </form>
  </div>
  <?php
}

// Shortcode
add_shortcode('kid_message', 'kid_message_shortcode');

function kid_message_shortcode() {
  $message = get_option('kid_message', 'Hello Guest');
  return "<h3>" . esc_html($message) . "</h3>";
}
