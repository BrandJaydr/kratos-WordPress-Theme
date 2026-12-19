<?php
/**
 * Template Name: Bilibili Anime Tracking Template
 *
 * The anime the site owner follows on Bilibili, with watch progress.
 */
require_once get_template_directory() . '/pages/bilibili/bilibiliAnime.php';

$kratos_anime = new bilibiliAnime( kratos_option( 'bilibili_uid' ), kratos_option( 'bilibili_cookie' ) );

get_header();
?>
<div id="kratos-blog-post">
	<div id="container" class="container">
		<div class="page-header">
			<h1><?php the_title(); ?>
				<small>
				<?php
				printf(
					/* translators: %s: number of series. */
					esc_html( _n( 'Currently following %s series, keep it up!', 'Currently following %s series, keep it up!', $kratos_anime->sum, 'kratos' ) ),
					esc_html( number_format_i18n( $kratos_anime->sum ) )
				);
				?>
				</small>
			</h1>
		</div>
		<div class="bilibili">
			<?php foreach ( $kratos_anime->items as $item ) : ?>
				<?php
				$percent  = bilibiliAnime::percent( $item );
				$progress = 'done' === $item['progress'] ? __( 'Finished', 'kratos' ) : ( '' === $item['progress'] ? __( 'Not started', 'kratos' ) : $item['progress'] . ' / ' . $item['total'] );
				?>
				<a class="bgm-item" href="<?php echo esc_url( 'https://www.bilibili.com/bangumi/play/ss' . $item['season_id'] . '/' ); ?>" target="_blank" rel="noopener">
					<div class="bgm-item-thumb" style="background-image:url(<?php echo esc_url( $item['cover'] ); ?>)"></div>
					<div class="bgm-item-info">
						<span class="bgm-item-titlemain"><?php echo esc_html( $item['title'] ); ?></span>
						<span class="bgm-item-title"><?php echo esc_html( $item['evaluate'] ); ?></span>
					</div>
					<div class="bgm-item-statusBar-container">
						<div class="bgm-item-statusBar" style="width:<?php echo (int) $percent; ?>%"></div>
						<?php echo esc_html( sprintf( __( 'Progress %s', 'kratos' ), $progress ) ); ?>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</div>
<?php
get_footer();
