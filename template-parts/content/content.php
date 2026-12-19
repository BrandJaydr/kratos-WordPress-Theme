<?php
/**
 * A post card in a list (standard format).
 *
 * Three looks: the Bibo microblog card, the classic thumbnail card
 * ("old_layout") and the default image card.
 */
$kratos_category = get_the_category();
$kratos_category = $kratos_category ? $kratos_category[0] : null;
$kratos_wow      = kratos_option( 'animal_load' ) ? ' wow bounceInUp' : '';
$kratos_love     = sprintf(
	'<a href="#" role="button" data-action="love" data-id="%1$d" class="Love%2$s"><i class="fa fa-thumbs-o-up" aria-hidden="true"></i> %3$s %4$s</a>',
	get_the_ID(),
	kratos_has_loved( get_the_ID() ) ? ' done' : '',
	esc_html( kratos_get_love_count( get_the_ID() ) ),
	esc_html__( 'likes', 'kratos' )
);
$kratos_author   = sprintf( '<a href="%s"><i class="fa fa-user" aria-hidden="true"></i> %s</a>', esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ), esc_html( get_the_author() ) );
$kratos_comments = sprintf( '<a href="%s#comments"><i class="fa fa-commenting-o" aria-hidden="true"></i> %s %s</a>', esc_url( get_permalink() ), esc_html( get_comments_number() ), esc_html__( 'comments', 'kratos' ) );
$kratos_views    = sprintf( '<a href="%s"><i class="fa fa-eye" aria-hidden="true"></i> %s %s</a>', esc_url( get_permalink() ), esc_html( kratos_get_post_views() ), esc_html__( 'views', 'kratos' ) );
$kratos_date     = sprintf( '<a><i class="fa fa-calendar" aria-hidden="true"></i> %s</a>', esc_html( get_the_date() ) );

if ( kratos_is_bibo() ) :
	?>
	<div id="primary" class="list<?php echo esc_attr( $kratos_wow ); ?>">
		<article id="post-<?php the_ID(); ?>" <?php kratos_post_class( 'post' ); ?>>
			<div class="entry-header pull-left"><?php echo get_avatar( get_the_author_meta( 'ID' ) ); ?></div>
			<div class="entry-content">
				<div class="meta">
					<div class="author">
						<span class="author-name"><?php the_author(); ?></span>
						<span class="is-author icon" aria-label="<?php esc_attr_e( 'Site author', 'kratos' ); ?>">M</span>
					</div>
					<time class="author-time" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				</div>
				<h2 class="title-index"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<a href="<?php the_permalink(); ?>"><div class="summary"><?php get_template_part( 'template-parts/content/excerpt' ); ?></div></a>
			</div>
			<div class="status-webo">
				<ul class="state">
					<li class="item fa fa-calendar"> <?php echo esc_html( get_the_date() ); ?></li>
					<li class="item fa fa-eye"> <?php echo esc_html( kratos_get_post_views() ); ?> <?php esc_html_e( 'views', 'kratos' ); ?></li>
					<li class="item fa fa-commenting-o"> <?php echo esc_html( get_comments_number() ); ?> <?php esc_html_e( 'comments', 'kratos' ); ?></li>
					<li class="item fa fa-thumbs-o-up kratos-last"> <?php echo esc_html( kratos_get_love_count( get_the_ID() ) ); ?> <?php esc_html_e( 'likes', 'kratos' ); ?></li>
				</ul>
			</div>
		</article>
	</div>
	<?php
	return;
endif;
?>
<article id="post-<?php the_ID(); ?>" <?php kratos_post_class( 'kratos-hentry clearfix' . $kratos_wow ); ?>>
<?php if ( 'old_layout' === kratos_option( 'list_layout' ) ) : ?>
	<div class="kratos-entry-thumb"><?php kratos_blog_thumbnail(); ?></div>
	<div class="kratos-post-inner">
		<header class="kratos-entry-header clearfix">
			<h2 class="kratos-entry-title"><a href="<?php the_permalink(); ?>"><?php if ( is_sticky() ) : ?><span class="kratos-sticky-label">[<?php esc_html_e( 'TOP', 'kratos' ); ?>]</span> <?php endif; ?><?php the_title(); ?></a></h2>
			<div class="kratos-post-meta">
				<span class="pull-left"><?php echo $kratos_date; ?></span>
				<span class="visible-lg visible-md visible-sm pull-left">
					<?php if ( $kratos_category ) : ?>
						<a href="<?php echo esc_url( get_category_link( $kratos_category ) ); ?>"><i class="fa fa-folder-open-o" aria-hidden="true"></i> <?php echo esc_html( $kratos_category->name ); ?></a>
					<?php endif; ?>
					<?php echo $kratos_comments; ?>
				</span>
				<span class="pull-left"><?php echo $kratos_views . $kratos_love . $kratos_author; ?></span>
			</div>
		</header>
		<div class="kratos-entry-content clearfix"><p><?php get_template_part( 'template-parts/content/excerpt' ); ?></p></div>
	</div>
<?php else : ?>
	<div class="kratos-entry-border-new clearfix">
		<?php if ( is_sticky() ) : ?>
			<img class="stickyimg" src="<?php echo esc_url( get_template_directory_uri() . '/static/images/sticky.png' ); ?>" alt="<?php esc_attr_e( 'Sticky', 'kratos' ); ?>">
		<?php endif; ?>
		<div class="kratos-post-inner-new" style="background-image:url('<?php echo esc_url( kratos_blog_thumbnail_new() ); ?>');">
			<div class="kratos-entry-content-new">
				<header class="kratos-entry-header-new">
					<?php if ( $kratos_category ) : ?>
						<a class="label" href="<?php echo esc_url( get_category_link( $kratos_category ) ); ?>"><?php echo esc_html( $kratos_category->name ); ?></a>
					<?php endif; ?>
					<h2 class="kratos-entry-title-new"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				</header>
				<p><?php get_template_part( 'template-parts/content/excerpt' ); ?></p>
			</div>
		</div>
		<div class="kratos-post-meta-new">
			<span class="pull-left"><?php echo $kratos_date . $kratos_comments; ?></span>
			<span class="visible-lg visible-md visible-sm pull-left"><?php echo $kratos_views . $kratos_love . $kratos_author; ?></span>
			<span class="pull-right">
				<a class="read-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read More', 'kratos' ); ?> <i class="fa fa-chevron-circle-right" aria-hidden="true"></i></a>
			</span>
		</div>
	</div>
<?php endif; ?>
</article>
