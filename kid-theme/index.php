<?php get_header(); ?>

<?php
$args = array(
  'post_type' => 'post',
  'posts_per_page' => 3
);

$query = new WP_Query($args);

if($query->have_posts()){

  while($query->have_posts()){
    $query->the_post();
    ?>
    <h2><?php the_title(); ?></h2>
    <p><?php the_excerpt(); ?></p>
    <?php
  }

  wp_reset_postdata();

}else{
  echo "<p>No posts found</p>";
}
?>

<?php get_footer(); ?>
