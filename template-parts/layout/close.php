<?php
/**
 * Closes the content area opened by template-parts/layout/open.php.
 */
$context = $args['context'] ?? 'home';

if ( kratos_is_bibo() ) :
	?>
						</main>
					</div><!-- #loop -->
				</section>
			</div><!-- #container -->
		</div><!-- #kratos-blog-post -->
	</div><!-- #wrapper -->
	<?php
	get_template_part( 'template-parts/layout/edit-link' );
	return;
endif;

$layout = kratos_layout( $context );
?>
			</main>
			<?php
			if ( 'right_side' === $layout ) {
				get_template_part( 'template-parts/layout/sidebar' );
			}
			?>
		</div><!-- .row -->
		<?php get_template_part( 'template-parts/layout/edit-link' ); ?>
	</div><!-- #container -->
</div><!-- #kratos-blog-post -->
