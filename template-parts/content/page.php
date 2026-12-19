<?php
/**
 * A page's article: optional title, content, license, buttons, comments.
 *
 * @param array $args { show_title: bool }
 */
$args = wp_parse_args( $args ?? array(), array( 'show_title' => true ) );
?>
<article id="post-<?php the_ID(); ?>" <?php kratos_post_class(); ?>>
	<div class="kratos-hentry kratos-post-inner clearfix">
		<?php if ( $args['show_title'] ) : ?>
			<header class="kratos-entry-header">
				<h1 class="kratos-entry-title text-center"><?php the_title(); ?></h1>
			</header>
		<?php endif; ?>
		<div class="kratos-post-content">
			<?php
			if ( ! empty( $args['before_content'] ) && is_callable( $args['before_content'] ) ) {
				call_user_func( $args['before_content'] );
			}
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
		if ( kratos_option( 'page_cc' ) ) {
			get_template_part( 'template-parts/content/license' );
		}
		if ( kratos_option( 'page_like_donate' ) || kratos_option( 'page_share' ) ) {
			echo '<footer class="kratos-entry-footer clearfix">';
			get_template_part(
				'template-parts/content/actions',
				null,
				array(
					'donate' => (bool) kratos_option( 'page_like_donate' ),
					'share'  => (bool) kratos_option( 'page_share' ),
				)
			);
			echo '</footer>';
		}
		?>
	</div>
	<?php comments_template(); ?>
</article>
