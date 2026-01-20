<?php get_header(); ?>

<main class="site-content">
    <h1>Welcome to Kid Theme</h1>

    <p>This message is coming from the plugin:</p>

    <?php
        if ( shortcode_exists( 'kid_message' ) ) {
            echo do_shortcode( '[kid_message]' );
        } else {
            echo '<p>Plugin not active</p>';
        }
    ?>
</main>

<?php get_footer(); ?>
