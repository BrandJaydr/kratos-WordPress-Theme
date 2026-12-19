<?php
/**
 * Site footer, shared by the standard and Bibo layouts.
 *
 * Scripts (Live2D, analytics, custom JS, click effects) are enqueued in
 * inc/assets.php.
 */
$kratos_snow = kratos_option( 'site_snow' ) && ( ! wp_is_mobile() || kratos_option( 'snow_xb2016_mobile' ) );
kratos_block_part( 'before-footer' );
?>
<footer>
	<div id="footer">
		<div class="container">
			<div class="row">
				<div class="col-md-6 col-md-offset-3 footer-list text-center">
					<?php get_template_part( 'template-parts/footer/social' ); ?>
					<p>
						&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>. <?php esc_html_e( 'All Rights Reserved.', 'kratos' ); ?>
						<?php if ( kratos_option( 'createtime' ) ) : ?>
							<br><?php esc_html_e( 'Site has been running for', 'kratos' ); ?> <span id="span_dt_dt"><?php esc_html_e( 'Loading...', 'kratos' ); ?></span>
						<?php endif; ?>
						<br><?php
						printf(
							/* translators: 1: theme link, 2: original author link, 3: modifier link. */
							esc_html__( 'Theme %1$s made by %2$s, modified by %3$s', 'kratos' ),
							'<a href="https://github.com/BrandJaydr/kratos-WordPress-Theme" target="_blank" rel="nofollow noopener">Kratos</a>',
							'<a href="https://www.fczbl.vip" target="_blank" rel="nofollow noopener">moedog</a>',
							'<a href="https://xiaoyou66.com" target="_blank" rel="nofollow noopener">XiaoYou</a>'
						);
						if ( kratos_option( 'sitemap' ) ) {
							echo '<br><a href="' . esc_url( kratos_sitemap_url() ) . '" target="_blank">' . esc_html__( 'Sitemap', 'kratos' ) . '</a>';
						}
						if ( kratos_option( 'icp_num' ) ) {
							echo '<br><a href="https://beian.miit.gov.cn/" rel="external nofollow noopener" target="_blank">' . esc_html( kratos_option( 'icp_num' ) ) . '</a>';
						}
						if ( kratos_option( 'gov_num' ) ) {
							echo '<br><a href="' . esc_url( kratos_option( 'gov_link' ) ) . '" rel="external nofollow noopener" target="_blank"><i class="govimg"></i>' . esc_html( kratos_option( 'gov_num' ) ) . '</a>';
						}
						?>
					</p>
				</div>
			</div>
		</div>
		<?php get_template_part( 'template-parts/footer/tools' ); ?>
		<?php if ( $kratos_snow ) : ?>
			<div class="xb-snow">
				<canvas id="Snow"
					data-count="<?php echo esc_attr( kratos_option( 'snow_xb2016_flakecount' ) ); ?>"
					data-dist="<?php echo esc_attr( kratos_option( 'snow_xb2016_mindist' ) ); ?>"
					data-color="<?php echo esc_attr( kratos_option( 'snow_xb2016_snowcolor' ) ); ?>"
					data-size="<?php echo esc_attr( kratos_option( 'snow_xb2016_size' ) ); ?>"
					data-speed="<?php echo esc_attr( kratos_option( 'snow_xb2016_speed' ) ); ?>"
					data-opacity="<?php echo esc_attr( kratos_option( 'snow_xb2016_opacity' ) ); ?>"
					data-step="<?php echo esc_attr( kratos_option( 'snow_xb2016_stepsize' ) ); ?>"></canvas>
			</div>
		<?php endif; ?>
	</div>
</footer>
	</div><!-- #kratos-page -->
</div><!-- #kratos-wrapper -->
<?php
if ( kratos_live2d_enabled() ) {
	get_template_part( 'template-parts/footer/live2d' );
}
wp_footer();
?>
</body>
</html>
