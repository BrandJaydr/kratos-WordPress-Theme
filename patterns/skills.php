<?php
/**
 * Title: Skill bars
 * Slug: kratos/skills
 * Categories: kratos, about
 * Keywords: progress, skills, percent
 * Description: A titled list of progress bars, for an About page or project status.
 *
 * @package Kratos
 */

?>
<!-- wp:heading {"className":"is-style-kratos-title"} -->
<h2 class="wp-block-heading is-style-kratos-title"><?php esc_html_e( 'Skills', 'kratos' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:kratos/progress 
<?php
echo wp_json_encode(
	array(
		'value' => 90,
		'label' => __( 'Writing', 'kratos' ),
	)
);
?>
/-->

<!-- wp:kratos/progress 
<?php
echo wp_json_encode(
	array(
		'value' => 75,
		'label' => __( 'Photography', 'kratos' ),
	)
);
?>
/-->

<!-- wp:kratos/progress 
<?php
echo wp_json_encode(
	array(
		'value' => 60,
		'label' => __( 'Drawing', 'kratos' ),
	)
);
?>
/-->
