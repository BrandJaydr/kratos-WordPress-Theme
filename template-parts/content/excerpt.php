<?php
/**
 * Excerpt for post cards: the manual excerpt, or a summary of the content.
 */
if ( has_excerpt() ) {
	echo esc_html( get_the_excerpt() );
} else {
	echo showSummary( get_the_content() ); // Escaped in showSummary().
}
