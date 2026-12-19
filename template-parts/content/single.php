<?php
/**
 * A full post (standard format).
 */
$kratos_animate = ! kratos_is_bibo() && kratos_option( 'animal_load' );
?>
<article id="post-<?php the_ID(); ?>" <?php kratos_post_class( kratos_is_bibo() ? 'post' : '' ); ?>>
	<div class="kratos-hentry kratos-post-inner clearfix">
		<header class="kratos-entry-header">
			<h1 class="kratos-entry-title text-center<?php echo $kratos_animate ? ' wow shake' : ''; ?>"><?php the_title(); ?></h1>
			<div<?php echo $kratos_animate ? ' class="wow lightSpeedIn"' : ''; ?>>
				<?php get_template_part( 'template-parts/content/post-meta' ); ?>
			</div>
		</header>
		<div class="kratos-post-content">
			<?php
			the_content();
			wp_link_pages(
				array(
					'before' => '<nav class="page-links">' . esc_html__( 'Pages:', 'kratos' ),
					'after'  => '</nav>',
				)
			);
			?>
		</div>
		<?php
		if ( kratos_option( 'post_cc' ) ) {
			get_template_part( 'template-parts/content/license' );
		}
		?>
		<footer class="kratos-entry-footer clearfix">
			<?php
			get_template_part(
				'template-parts/content/actions',
				null,
				array(
					'like'   => true,
					'donate' => (bool) kratos_option( 'post_like_donate' ),
					'share'  => (bool) kratos_option( 'post_share' ),
				)
			);
			?>
			<div class="footer-tag clearfix">
				<div class="pull-left">
					<i class="fa fa-tags" aria-hidden="true"></i>
					<?php
					if ( get_the_tags() ) {
						the_tags( '', ' ', '' );
					} else {
						echo '<a>' . esc_html__( 'No Tag', 'kratos' ) . '</a>';
					}
					?>
				</div>
				<div class="pull-date">
					<span><?php esc_html_e( 'Last edited:', 'kratos' ); ?> <?php the_modified_date(); ?></span>
				</div>
			</div>
		</footer>
	</div>
	<?php
	get_template_part( 'template-parts/content/post-navigation' );
	comments_template();
	?>
</article>
