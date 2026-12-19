<?php
/**
 * Widget sidebar column.
 */
if ( ! is_active_sidebar( 'sidebar_tool' ) ) {
	return;
}
?>
<aside id="kratos-widget-area" class="col-md-4 hidden-xs hidden-sm scrollspy" role="complementary">
	<div id="sidebar" class="affix-top">
		<?php dynamic_sidebar( 'sidebar_tool' ); ?>
	</div>
</aside>
