<?php
/**
 * Date, views, words, comments, likes and author of the current post.
 */
?>
<div class="kratos-post-meta text-center">
	<span>
		<i class="fa fa-calendar" aria-hidden="true"></i> <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
		<i class="fa fa-eye" aria-hidden="true"></i> <?php echo esc_html( kratos_get_post_views() ); ?> <?php esc_html_e( 'views', 'kratos' ); ?>
		<i class="fa fa-bar-chart" aria-hidden="true"></i><?php echo esc_html( count_words() ); ?>
		<span class="hd">
			<i class="fa fa-commenting-o" aria-hidden="true"></i> <?php echo esc_html( get_comments_number() ); ?> <?php esc_html_e( 'comments', 'kratos' ); ?>
			<i class="fa fa-thumbs-o-up" aria-hidden="true"></i> <?php echo esc_html( kratos_get_love_count( get_the_ID() ) ); ?> <?php esc_html_e( 'likes', 'kratos' ); ?>
			<i class="fa fa-user" aria-hidden="true"></i> <?php the_author_posts_link(); ?>
		</span>
	</span>
</div>
