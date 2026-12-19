<?php
/**
 * Body of a "status" format post card, used in lists and on its own page.
 */
?>
<div class="entry-header pull-left"><?php echo get_avatar( get_the_author_meta( 'ID' ) ); ?></div>
<div class="entry-content">
	<div class="meta">
		<div class="author">
			<span class="author-name"><?php the_author(); ?></span>
			<span class="is-author icon" aria-label="<?php esc_attr_e( 'Site author', 'kratos' ); ?>">M</span>
		</div>
		<time class="author-time" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() . get_the_date( ' H:i' ) ); ?></time>
	</div>
	<?php if ( is_singular() ) : ?>
		<div class="summary"><?php the_content(); ?></div>
	<?php else : ?>
		<a href="<?php the_permalink(); ?>"><div class="summary"><?php the_content(); ?></div></a>
	<?php endif; ?>
</div>
<div class="status-webo">
	<ul class="items state">
		<li class="item-diary fa fa-comment-o"><?php echo esc_html( get_comments_number() ); ?> <?php esc_html_e( 'comments', 'kratos' ); ?></li>
		<li class="item-diary fa fa-eye"><?php echo esc_html( kratos_get_post_views() ); ?> <?php esc_html_e( 'views', 'kratos' ); ?></li>
	</ul>
</div>
