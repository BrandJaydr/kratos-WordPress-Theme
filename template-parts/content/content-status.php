<?php
/**
 * A "status" format post in a list.
 */
?>
<div id="primary-new" class="list<?php echo kratos_option( 'animal_load' ) ? ' wow bounceInLeft' : ''; ?>">
	<article id="post-<?php the_ID(); ?>" <?php kratos_post_class( 'post kratos-status' ); ?>>
		<?php get_template_part( 'template-parts/content/status-card' ); ?>
	</article>
</div>
