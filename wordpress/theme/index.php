<?php
/** Pages (and anything else WordPress shows): the content is made of blocks, so there is nothing around it. */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) {
	the_post();
	if ( ! has_blocks() || ! is_page() ) {
		$a = array( 'overline' => '', 'title' => get_the_title(), 'lead' => '', 'image' => array() );
		include PT_DIR . '/blocks/page-header.php';
		echo '<section class="py-[clamp(4rem,3rem+5vw,8rem)]"><div class="frame"><div class="richtext max-w-[68ch]">';
		the_content();
		echo '</div></div></section>';
	} else {
		the_content();
	}
}
get_footer();
